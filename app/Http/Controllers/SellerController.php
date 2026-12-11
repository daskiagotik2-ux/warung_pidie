<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class SellerController extends Controller
{
    public function storeForm(Request $request)
    {
        if ($request->user()->store()->exists()) {
            return redirect()->route('seller.store.edit');
        }

        return view('seller.store-form', ['districts' => HomeController::districts()]);
    }

    public function storeEdit(Request $request)
    {
        $store = $request->user()->store()->first();
        if (! $store) {
            return redirect()->route('seller.store.form');
        }

        return view('seller.store-form', [
            'store' => $store,
            'districts' => HomeController::districts(),
        ]);
    }

    public function storeCreate(Request $request)
    {
        abort_if($request->user()->store()->exists(), 403, 'Toko Anda sudah terdaftar.');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'district' => ['required', 'string', 'max:100'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'banner' => ['nullable', 'image', 'max:5120'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        for ($suffix = 2; Store::where('slug', $slug)->exists(); $suffix++) {
            $slug = $baseSlug.'-'.$suffix;
        }

        $request->user()->store()->create([
            ...$data,
            'slug' => $slug,
            'owner_name' => $data['owner_name'] ?? $request->user()->name,
            'banner' => $request->file('banner')?->store('stores/banners', config('filesystems.upload_disk', 'public')),
            'logo' => $request->file('logo')?->store('stores/logos', config('filesystems.upload_disk', 'public')),
        ]);

        return redirect()->route('dashboard')->with('success', 'Toko berhasil dibuat. Tambahkan produk pertama Anda!');
    }

    public function storeUpdate(Request $request)
    {
        $store = $request->user()->store()->first();
        abort_unless($store, 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'district' => ['required', 'string', 'max:100'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'banner' => ['nullable', 'image', 'max:5120'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('stores/banners', config('filesystems.upload_disk', 'public'));
        } else {
            unset($data['banner']);
        }
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('stores/logos', config('filesystems.upload_disk', 'public'));
        } else {
            unset($data['logo']);
        }
        $data['owner_name'] = $data['owner_name'] ?? $request->user()->name;
        if ($data['name'] !== $store->name) {
            $baseSlug = Str::slug($data['name']);
            $slug = $baseSlug;
            for ($suffix = 2; Store::where('slug', $slug)->whereKeyNot($store->id)->exists(); $suffix++) {
                $slug = $baseSlug.'-'.$suffix;
            }
            $data['slug'] = $slug;
        }
        $store->update($data);

        return redirect()->route('dashboard')->with('success', 'Informasi toko berhasil diperbarui.');
    }

    public function products(Request $request)
    {
        if (! $request->user()->store) {
            return redirect()->route('seller.store.form');
        }
        $products = $request->user()->store->products()->with('category')->latest()->paginate(12);

        return view('seller.products.index', compact('products'));
    }

    public function create(Request $request)
    {
        if (! $request->user()->store) {
            return redirect()->route('seller.store.form');
        }

        return view('seller.products.form', ['product' => new Product(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function storeProduct(Request $request)
    {
        if (! $request->user()->store) {
            return redirect()->route('seller.store.form');
        }
        $data = $this->validatedProduct($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $request->file('image')?->store('products', config('filesystems.upload_disk', 'public'));
        $request->user()->store->products()->create($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product)
    {
        $this->authorizeProduct($request, $product);

        return view('seller.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($request, $product);
        $data = $this->validatedProduct($request);
        if (! $request->hasFile('image')) {
            unset($data['image']);
        }
        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', config('filesystems.upload_disk', 'public'));
        }
        $product->update($data);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product)
    {
        $this->authorizeProduct($request, $product);
        $deleted = DB::transaction(function () use ($product) {
            $product = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            if ($product->orderItems()->exists()) {
                return false;
            }

            $product->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors(['product' => 'Produk yang memiliki riwayat pesanan tidak dapat dihapus.']);
        }

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function updateOrderItem(Request $request, OrderItem $item)
    {
        $data = $request->validate([
            'status' => ['required', 'in:processing,shipped,completed'],
            'courier_name' => ['required_if:status,shipped', 'nullable', 'string', 'max:120'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
            'shipping_proof' => ['required_if:status,shipped', 'image', 'max:5120'],
        ], [
            'courier_name.required_if' => 'Nama kurir atau pengantar wajib diisi saat pesanan dikirim.',
            'shipping_proof.required_if' => 'Foto bukti pengiriman wajib diunggah saat pesanan dikirim.',
            'shipping_proof.image' => 'Bukti pengiriman harus berupa gambar.',
            'shipping_proof.max' => 'Ukuran bukti pengiriman maksimal 5 MB.',
        ]);
        abort_unless($item->product && $item->product->store_id === $request->user()->store?->id, 403);
        $proofDisk = config('filesystems.shipping_proof_disk') ?: config('filesystems.upload_disk', 'public');
        $newProofPath = null;
        $oldProofPath = null;
        try {
            DB::transaction(function () use ($request, $item, $data, $proofDisk, &$newProofPath, &$oldProofPath) {
                $order = Order::whereKey($item->order_id)->lockForUpdate()->firstOrFail();
                $orderItem = OrderItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
                abort_if(in_array($order->status, ['cancelled', 'completed'], true), 422, 'Pesanan ini tidak dapat diproses kembali.');
                $nextStatuses = match ($orderItem->status) {
                    'pending' => ['processing'],
                    'processing' => ['processing', 'shipped'],
                    'shipped' => ['shipped', 'completed'],
                    default => [],
                };
                abort_unless(in_array($data['status'], $nextStatuses, true), 422, 'Status pemenuhan tidak dapat dimundurkan.');

                $itemData = ['status' => $data['status']];
                if ($data['status'] === 'shipped') {
                    $newProofPath = $request->file('shipping_proof')->store('shipping-proofs', [
                        'disk' => $proofDisk,
                        'visibility' => 'private',
                    ]);
                    if (! $newProofPath) {
                        throw new RuntimeException('Bukti pengiriman tidak dapat disimpan.');
                    }

                    $oldProofPath = $orderItem->shipping_proof_path;
                    $itemData += [
                        'courier_name' => $data['courier_name'],
                        'tracking_number' => $data['tracking_number'] ?? null,
                        'shipping_proof_path' => $newProofPath,
                        'shipped_at' => $orderItem->shipped_at ?? now(),
                    ];
                }
                $orderItem->update($itemData);

                $statuses = $order->items()->pluck('status');
                if ($statuses->every(fn ($status) => $status === 'completed')) {
                    $order->update(['status' => 'completed']);
                } elseif ($statuses->every(fn ($status) => in_array($status, ['shipped', 'completed'], true))) {
                    $order->update(['status' => 'shipped']);
                } elseif ($order->status === 'pending' && $statuses->contains(fn ($status) => in_array($status, ['processing', 'shipped', 'completed'], true))) {
                    $order->update(['status' => 'processing']);
                }
            });
        } catch (Throwable $exception) {
            if ($newProofPath) {
                Storage::disk($proofDisk)->delete($newProofPath);
            }
            throw $exception;
        }

        if ($oldProofPath && $oldProofPath !== $newProofPath) {
            Storage::disk($proofDisk)->delete($oldProofPath);
        }

        return back()->with('success', 'Status pemenuhan produk diperbarui.');
    }

    private function validatedProduct(Request $request): array
    {
        $request->merge([
            'price' => $this->normalizeIntegerInput($request->input('price')),
            'stock' => $this->normalizeIntegerInput($request->input('stock')),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:3072'],
        ]);
    }

    private function normalizeIntegerInput(mixed $value): mixed
    {
        if (is_null($value)) {
            return null;
        }

        if (is_int($value)) {
            return $value;
        }

        if (! is_string($value) && ! is_numeric($value)) {
            return $value;
        }

        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        $value = str_replace([' ', 'Rp', 'rp'], '', $value);
        $value = preg_replace('/[^0-9.,]/', '', $value);

        if ($value === '') {
            return null;
        }

        if (str_contains($value, '.') || str_contains($value, ',')) {
            $value = str_replace(['.', ','], '', $value);
        }

        return (int) $value;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        for ($suffix = 2; Product::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists(); $suffix++) {
            $slug = $baseSlug.'-'.$suffix;
        }

        return $slug;
    }

    private function authorizeProduct(Request $request, Product $product): void
    {
        abort_unless($request->user()->store?->id === $product->store_id, 403);
    }
}
