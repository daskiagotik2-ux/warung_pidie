<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->with('items.product.store')->firstOrFail();
        abort_if($cart->items->isEmpty(), 404, 'Keranjang Anda masih kosong.');
        $checkoutToken = (string) Str::uuid();
        $request->session()->put('checkout_token', $checkoutToken);
        $request->session()->forget('direct_checkout');

        return $this->checkoutView($request, $cart, $checkoutToken);
    }

    public function beginDirect(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        abort_if($product->stock < $data['quantity'], 422, 'Stok produk tidak mencukupi.');

        $checkoutToken = (string) Str::uuid();
        $request->session()->put('checkout_token', $checkoutToken);
        $request->session()->put('direct_checkout', [
            'token' => $checkoutToken,
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
        ]);

        return redirect()->route('checkout.direct');
    }

    public function directIndex(Request $request)
    {
        $directCheckout = $request->session()->get('direct_checkout');
        $checkoutToken = $request->session()->get('checkout_token');
        abort_unless(
            is_array($directCheckout)
                && isset($directCheckout['token'], $directCheckout['product_id'], $directCheckout['quantity'])
                && $directCheckout['token'] === $checkoutToken,
            404
        );

        $product = Product::with('store')->findOrFail($directCheckout['product_id']);
        abort_if($product->stock < $directCheckout['quantity'], 422, 'Stok produk tidak mencukupi.');
        $cart = (object) [
            'items' => collect([(object) [
                'product' => $product,
                'quantity' => $directCheckout['quantity'],
            ]]),
        ];

        return $this->checkoutView($request, $cart, $checkoutToken);
    }

    private function checkoutView(Request $request, object $cart, string $checkoutToken)
    {
        $shippingRates = ShippingRate::orderBy('district')->pluck('cost', 'district');
        $defaultAddress = $request->user()->addresses()->where('is_default', true)->first();
        $shippingCost = $shippingRates->get(old('district', $defaultAddress?->district));

        return view('checkout.index', [
            'cart' => $cart,
            'subtotal' => $cart->items->sum(fn ($item) => $item->product->price * $item->quantity),
            'shippingCost' => $shippingCost,
            'shippingRates' => $shippingRates,
            'checkoutToken' => $checkoutToken,
            'districts' => HomeController::districts(),
            'defaultAddress' => $defaultAddress,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^(?:\+62|0)[0-9]{8,12}$/'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'district' => ['required', 'string', Rule::in(HomeController::districts())],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'payment_method' => ['required', 'in:cash_on_delivery,bank_transfer,e_wallet'],
            'checkout_token' => ['required', 'uuid'],
        ], [
            'recipient.required' => 'Nama penerima wajib diisi.',
            'recipient.string' => 'Nama penerima harus berupa teks.',
            'recipient.max' => 'Nama penerima maksimal 120 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
            'phone.regex' => 'Gunakan nomor telepon Indonesia yang valid.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.string' => 'Alamat lengkap harus berupa teks.',
            'address.max' => 'Alamat lengkap maksimal 1.000 karakter.',
            'district.required' => 'Kecamatan wajib dipilih.',
            'district.in' => 'Kecamatan yang dipilih tidak tersedia.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak valid.',
            'checkout_token.required' => 'Sesi checkout kedaluwarsa. Silakan muat ulang halaman.',
            'checkout_token.uuid' => 'Sesi checkout tidak valid. Silakan muat ulang halaman.',
        ]);

        $directCheckout = $request->session()->get('direct_checkout');
        $isDirectCheckout = is_array($directCheckout)
            && isset($directCheckout['token'], $directCheckout['product_id'], $directCheckout['quantity'])
            && $directCheckout['token'] === $data['checkout_token']
            && $request->session()->get('checkout_token') === $data['checkout_token'];

        $order = DB::transaction(function () use ($request, $data, $directCheckout, $isDirectCheckout) {
            $existingOrder = Order::where('checkout_token', $data['checkout_token'])->first();
            if ($existingOrder) {
                abort_unless($existingOrder->user_id === $request->user()->id, 403);

                return $existingOrder;
            }

            if ($isDirectCheckout) {
                $product = Product::whereKey($directCheckout['product_id'])->lockForUpdate()->firstOrFail();
                $lineItems = [[
                    'product' => $product,
                    'quantity' => (int) $directCheckout['quantity'],
                ]];
                $cart = null;
            } else {
                $cart = $request->user()->cart()->with('items.product')->lockForUpdate()->firstOrFail();
                abort_if($cart->items->isEmpty(), 422, 'Keranjang Anda masih kosong.');
                $lineItems = $cart->items->map(fn ($item) => [
                    'product' => $item->product,
                    'quantity' => $item->quantity,
                ])->all();
            }

            $shippingRate = ShippingRate::where('district', $data['district'])->lockForUpdate()->first();
            abort_if(! $shippingRate, 422, 'Tarif pengiriman untuk daerah ini belum tersedia.');

            $subtotal = 0;
            foreach ($lineItems as &$lineItem) {
                if (! $isDirectCheckout) {
                    $lineItem['product'] = Product::whereKey($lineItem['product']->id)->lockForUpdate()->firstOrFail();
                }
                abort_if($lineItem['product']->stock < $lineItem['quantity'], 422, "Stok {$lineItem['product']->name} tidak mencukupi.");
                $subtotal += $lineItem['product']->price * $lineItem['quantity'];
            }
            unset($lineItem);

            $order = Order::create([
                'order_number' => 'WDP-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'checkout_token' => $data['checkout_token'],
                'user_id' => $request->user()->id,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingRate->cost,
                'total' => $subtotal + $shippingRate->cost,
                'recipient' => $data['recipient'],
                'phone' => $data['phone'],
                'shipping_address' => $data['address'],
                'province' => $data['province'] ?? 'Aceh',
                'city' => $data['city'] ?? 'Pidie',
                'district' => $data['district'],
            ]);

            foreach ($lineItems as $lineItem) {
                $product = $lineItem['product'];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $lineItem['quantity'],
                ]);
                $product->decrement('stock', $lineItem['quantity']);
                $product->increment('sold_count', $lineItem['quantity']);
            }

            $order->payment()->create([
                'method' => $data['payment_method'],
                'status' => 'pending',
                'amount' => $order->total,
            ]);
            Address::create([
                'user_id' => $request->user()->id,
                'recipient' => $data['recipient'],
                'phone' => $data['phone'],
                'province' => $data['province'] ?? 'Aceh',
                'city' => $data['city'] ?? 'Pidie',
                'address' => $data['address'],
                'district' => $data['district'],
                'postal_code' => $data['postal_code'] ?? null,
                'is_default' => ! $request->user()->addresses()->where('is_default', true)->exists(),
            ]);
            if ($cart) {
                $cart->items()->delete();
            }

            return $order;
        });

        if ($isDirectCheckout) {
            $request->session()->forget('direct_checkout');
        }

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat. Pembayaran akan dikonfirmasi secara manual.');
    }

    public function orders(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'processing', 'shipped', 'completed', 'cancelled'])],
        ], [
            'status.in' => 'Status pesanan yang dipilih tidak valid.',
        ]);
        $orders = $request->user()->orders()->with('items')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($request->user()->role === 'buyer', 403);
        abort_unless($order->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless($order->status === 'pending', 422, 'Pesanan hanya dapat dibatalkan sebelum diproses.');
            abort_if($order->payment()->value('status') === 'paid', 422, 'Pembayaran sudah diterima. Hubungi admin untuk bantuan pembatalan.');

            foreach ($order->items()->orderBy('id')->lockForUpdate()->get() as $item) {
                if (! $item->product_id) {
                    continue;
                }

                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if ($product) {
                    $product->increment('stock', $item->quantity);
                    Product::whereKey($product->id)
                        ->where('sold_count', '>=', $item->quantity)
                        ->decrement('sold_count', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);
            $order->items()->update(['status' => 'cancelled']);
            $order->payment()->where('status', 'pending')->update(['status' => 'failed']);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function confirmReceived(Request $request, Order $order)
    {
        abort_unless($request->user()->role === 'buyer', 403);
        abort_unless($order->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            abort_unless($order->status === 'shipped', 422, 'Pesanan hanya dapat dikonfirmasi setelah dikirim.');

            $order->update(['status' => 'completed']);
            $order->items()->update(['status' => 'completed']);
            $payment = $order->payment()->lockForUpdate()->first();
            if ($payment?->method === 'cash_on_delivery' && $payment->status === 'pending') {
                $payment->update(['status' => 'paid']);
            }
        });

        return back()->with('success', 'Pesanan diterima. Terima kasih telah berbelanja produk lokal!');
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();
        $isSellerOrder = $user->role === 'seller'
            && $user->store
            && $order->items()->whereHas('product', fn ($query) => $query->where('store_id', $user->store->id))->exists();
        abort_unless($order->user_id === $user->id || $user->role === 'admin' || $isSellerOrder, 403);
        $order->load(['items.product.store', 'payment']);
        if ($isSellerOrder) {
            $order->setRelation('items', $order->items->filter(
                fn ($item) => $item->product?->store_id === $user->store->id
            ));
        }

        return view('orders.show', compact('order'));
    }

    public function shippingProof(Request $request, OrderItem $item)
    {
        $item->loadMissing(['order', 'product']);
        $user = $request->user();
        $isSellerItem = $user->role === 'seller'
            && $item->product
            && $item->product->store_id === $user->store?->id;

        abort_unless(
            $user->role === 'admin' || $item->order->user_id === $user->id || $isSellerItem,
            403
        );
        $proofDisk = config('filesystems.shipping_proof_disk') ?: config('filesystems.upload_disk', 'public');
        $disk = Storage::disk($proofDisk);
        abort_unless($item->shipping_proof_path && $disk->exists($item->shipping_proof_path), 404);

        return $disk->response($item->shipping_proof_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }
}
