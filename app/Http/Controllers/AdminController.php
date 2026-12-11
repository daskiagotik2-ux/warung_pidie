<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\ShippingRate;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private const ORDER_STATUS_TRANSITIONS = [
        'pending' => ['pending', 'processing', 'shipped', 'completed', 'cancelled'],
        'processing' => ['processing', 'shipped', 'completed', 'cancelled'],
        'shipped' => ['shipped', 'completed'],
        'completed' => ['completed'],
        'cancelled' => ['cancelled', 'pending'],
    ];

    public function users()
    {
        return $this->listing('Pengguna', 'users', User::latest()->paginate(20));
    }

    public function updateUser(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'Anda tidak dapat mengubah peran akun sendiri.');
        $data = $request->validate(['role' => ['required', 'in:buyer,seller,admin']]);
        $user->update($data);

        return back()->with('success', 'Peran pengguna berhasil diperbarui.');
    }

    public function destroyUser(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'Anda tidak dapat menghapus akun sendiri.');
        if ($user->orders()->exists()) {
            return back()->withErrors(['user' => 'Pengguna memiliki riwayat pesanan dan tidak dapat dihapus.']);
        }
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function categories()
    {
        return $this->listing('Kategori', 'categories', Category::withCount('products')->orderBy('name')->paginate(20));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon' => ['required', 'string', 'max:50'],
        ]);
        Category::create([...$data, 'slug' => $this->uniqueCategorySlug($data['name'])]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon' => ['required', 'string', 'max:50'],
        ]);
        if ($data['name'] !== $category->name) {
            $data['slug'] = $this->uniqueCategorySlug($data['name'], $category->id);
        }
        $category->update($data);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih digunakan oleh produk dan tidak dapat dihapus.']);
        }
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function products()
    {
        return $this->listing('Produk', 'products', Product::with(['store', 'category'])->latest()->paginate(20));
    }

    public function destroyProduct(Product $product)
    {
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

    public function stores()
    {
        return $this->listing('Toko UMKM', 'stores', Store::with('user')->withCount('products')->latest()->paginate(20));
    }

    public function shippingRates()
    {
        return $this->listing('Tarif Pengiriman', 'shipping-rates', ShippingRate::orderBy('district')->paginate(20));
    }

    public function updateShippingRate(Request $request, ShippingRate $shippingRate)
    {
        $data = $request->validate([
            'cost' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ]);
        $shippingRate->update($data);

        return back()->with('success', "Tarif pengiriman {$shippingRate->district} berhasil diperbarui.");
    }

    public function editStore(Store $store)
    {
        return view('seller.store-form', [
            'store' => $store,
            'districts' => HomeController::districts(),
            'isAdmin' => true,
        ]);
    }

    public function updateStore(Request $request, Store $store)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'district' => ['required', 'string', 'max:100'],
            'owner_name' => ['required', 'string', 'max:120'],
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
        if ($data['name'] !== $store->name) {
            $baseSlug = Str::slug($data['name']);
            $slug = $baseSlug;
            for ($suffix = 2; Store::where('slug', $slug)->whereKeyNot($store->id)->exists(); $suffix++) {
                $slug = $baseSlug.'-'.$suffix;
            }
            $data['slug'] = $slug;
        }
        $store->update($data);

        return redirect()->route('admin.stores')->with('success', 'Informasi toko berhasil diperbarui.');
    }

    public function destroyStore(Store $store)
    {
        $deleted = DB::transaction(function () use ($store) {
            $store = Store::whereKey($store->id)->firstOrFail();
            $store->products()->orderBy('id')->lockForUpdate()->get();

            if ($store->products()->whereHas('orderItems')->exists()) {
                return false;
            }

            $store->delete();

            return true;
        });

        if (! $deleted) {
            return back()->withErrors(['store' => 'Toko yang memiliki produk dengan riwayat pesanan tidak dapat dihapus.']);
        }

        return back()->with('success', 'Toko dan katalog produknya berhasil dihapus.');
    }

    public function orders()
    {
        $orders = Order::with(['user', 'payment'])->latest()->paginate(20);
        $orders->getCollection()->each(
            fn (Order $order) => $order->setAttribute(
                'available_statuses',
                self::ORDER_STATUS_TRANSITIONS[$order->status] ?? [$order->status]
            )
        );

        return $this->listing('Pesanan', 'orders', $orders);
    }

    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,completed,cancelled'],
            'payment_status' => ['required', 'in:pending,paid,failed'],
        ]);
        DB::transaction(function () use ($order, $data) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $order->load('items');
            $allowedStatuses = self::ORDER_STATUS_TRANSITIONS[$order->status] ?? [];
            abort_unless(
                in_array($data['status'], $allowedStatuses, true),
                422,
                'Status pesanan tidak dapat diubah ke status tersebut.'
            );
            if ($order->status !== 'cancelled' && $data['status'] === 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                        if ($product) {
                            $product->increment('stock', $item->quantity);
                            Product::whereKey($product->id)->where('sold_count', '>=', $item->quantity)->decrement('sold_count', $item->quantity);
                        }
                    }
                }
            } elseif ($order->status === 'cancelled' && $data['status'] !== 'cancelled') {
                foreach ($order->items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                    abort_if($product->stock < $item->quantity, 422, "Stok {$product->name} tidak mencukupi untuk membuka kembali pesanan.");
                    $product->decrement('stock', $item->quantity);
                    $product->increment('sold_count', $item->quantity);
                }
                $order->items()->update(['status' => 'pending']);
            }
            $order->update(['status' => $data['status']]);
            $order->items()->update(['status' => $data['status']]);
            $order->payment()->update(['status' => $data['payment_status']]);
        });

        return back()->with('success', 'Status pesanan dan pembayaran berhasil diperbarui.');
    }

    public function reviews()
    {
        return $this->listing('Ulasan', 'reviews', Review::with(['user', 'product'])->latest()->paginate(20));
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    private function listing(string $title, string $type, $rows)
    {
        return view('admin.index', compact('title', 'type', 'rows'));
    }

    private function uniqueCategorySlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        for ($suffix = 2; Category::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists(); $suffix++) {
            $slug = $baseSlug.'-'.$suffix;
        }

        return $slug;
    }
}
