<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\ShippingRate;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
beforeEach(function () {
    $this->category = Category::create(['name' => 'Kopi & Teh', 'slug' => 'kopi-teh', 'icon' => 'bi-cup']);
    $this->seller = User::factory()->create(['role' => 'seller']);
    $this->store = Store::create([
        'user_id' => $this->seller->id,
        'name' => 'Kopi Tangse',
        'slug' => 'kopi-tangse',
        'owner_name' => $this->seller->name,
        'description' => 'Kopi pilihan dari dataran tinggi Pidie.',
        'district' => 'Tangse',
    ]);
    $this->product = Product::create([
        'store_id' => $this->store->id,
        'category_id' => $this->category->id,
        'name' => 'Kopi Arabika Tangse',
        'slug' => 'kopi-arabika-tangse',
        'description' => 'Kopi lokal pilihan.',
        'price' => 85000,
        'stock' => 5,
    ]);
});

it('renders the marketplace home and filters products', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Warung Digital Pidie')
        ->assertSee('Produk Lokal Pidie')
        ->assertSee('Jelajahi Produk')
        ->assertSee('Mulai Berjualan')
        ->assertSee('Membangun ekonomi lokal melalui')
        ->assertSee('Memberdayakan UMKM menuju pasar digital')
        ->assertSee('Kenalkan produk lokal ke pasar yang lebih luas')
        ->assertSee('data-about-slide', false)
        ->assertSee('about-produk-lokal.jpg')
        ->assertSee('1 UMKM')
        ->assertSee('di 1 kecamatan')
        ->assertDontSee('XX UMKM')
        ->assertSee('name="q"', false)
        ->assertSee('name="district"', false)
        ->assertSee('name="category"', false);
    $this->get(route('products.show', $this->product))->assertOk()->assertSee('Kopi Arabika Tangse');
    $this->get(route('stores.show', $this->store))->assertOk()->assertSee('Kopi Tangse');
    $this->get(route('products.index', ['q' => 'Arabika', 'district' => 'Tangse']))
        ->assertOk()
        ->assertSee('Kopi Arabika Tangse');
    $this->get(route('products.index', ['q' => 'tidak-ada']))
        ->assertOk()
        ->assertSee('Produk belum ditemukan');
});

it('shows account identity controls to signed-in users and guest actions to visitors', function () {
    $buyer = User::factory()->create(['name' => 'Ahmad Rizki']);

    $this->actingAs($buyer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('AR')
        ->assertSee('Halo,')
        ->assertSee('Ahmad')
        ->assertSee('aria-haspopup="menu"', false)
        ->assertSee('aria-expanded="false"', false)
        ->assertSee('Akun Pribadi')
        ->assertSee('Ringkasan')
        ->assertSee('Profil Saya')
        ->assertSee('Pesanan Saya')
        ->assertSee('Wishlist')
        ->assertSee('action="'.route('logout').'"', false);

    auth()->logout();
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Masuk')
        ->assertSee('Daftar')
        ->assertDontSee('nav-account-dropdown', false);
});

it('shows admin navigation and dashboard controls without buyer shopping links', function () {
    $admin = User::factory()->create(['name' => 'Admin Pidie', 'role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Admin')
        ->assertSee('Selamat datang, Admin Pidie.')
        ->assertSee('Administrator')
        ->assertSee('Kelola Produk')
        ->assertSee('Tambah Kategori')
        ->assertSee('Pesanan Terbaru')
        ->assertSee('data-admin-navigation-trigger', false)
        ->assertDontSee('navProductSearch', false)
        ->assertDontSee(route('cart.index'))
        ->assertDontSee(route('wishlist.index'))
        ->assertSee('Fitur persetujuan atau penolakan toko belum tersedia.');

    $this->get(route('admin.categories'))
        ->assertOk()
        ->assertSee('id="create-category"', false)
        ->assertSee('Ringkasan')
        ->assertSee('Pengaturan');

    $this->get(route('products.show', $this->product))
        ->assertOk()
        ->assertDontSee(route('cart.store', $this->product))
        ->assertDontSee(route('wishlist.store', $this->product));
});

it('provides buyer and seller entry choices on the shared login form', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Pilih jalur masuk')
        ->assertSee('id="login-path-buyer"', false)
        ->assertSee('id="login-path-seller"', false)
        ->assertSee('aria-selected="true"', false)
        ->assertSee('aria-selected="false"', false)
        ->assertSee('Jenis akun dikenali otomatis setelah masuk.')
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertDontSee('name="role"', false);
});

it('enforces authentication and role boundaries for protected route groups', function () {
    foreach ([
        route('dashboard'),
        route('account.edit'),
        route('cart.index'),
        route('checkout.index'),
        route('orders.index'),
        route('wishlist.index'),
        route('seller.products.index'),
        route('admin.users'),
    ] as $url) {
        $this->get($url)->assertRedirect(route('login'));
    }

    $buyer = User::factory()->create(['role' => 'buyer']);
    $seller = $this->seller;
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($buyer)
        ->get(route('seller.products.index'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('access');
    $this->get(route('admin.users'))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('info', 'Bagian tersebut hanya dapat diakses oleh administrator.');

    $this->actingAs($seller)
        ->get(route('admin.users'))
        ->assertRedirect(route('seller.dashboard'))
        ->assertSessionHas('info', 'Bagian tersebut hanya dapat diakses oleh administrator.');

    $this->actingAs($admin)
        ->get(route('seller.products.index'))
        ->assertForbidden();
});

it('redirects sellers to their seller dashboard after login while keeping buyer redirects unchanged', function () {
    $seller = $this->seller;

    $this->post(route('login.submit'), [
        'email' => $seller->email,
        'password' => 'password',
    ])->assertRedirect(route('seller.dashboard'));
    $this->assertAuthenticatedAs($seller);
    $this->get(route('login'))->assertRedirect(route('seller.dashboard'));

    $this->get(route('seller.dashboard'))
        ->assertOk()
        ->assertSee('Kopi Tangse')
        ->assertSee('Produk Toko');
    $this->get(route('dashboard'))->assertOk()->assertSee('Kopi Tangse');

    auth()->logout();
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->post(route('login.submit'), [
        'email' => $buyer->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));
    $this->get(route('login'))->assertRedirect(route('dashboard'));
});

it('shows seller-specific navigation links without buyer-only menu entries', function () {
    $seller = $this->seller;

    $this->actingAs($seller)
        ->get(route('seller.dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Penjual')
        ->assertSee('Produk Saya')
        ->assertSee('Pesanan Masuk')
        ->assertSee('Profil Toko')
        ->assertSee('href="'.route('seller.products.index').'" role="menuitem"', false)
        ->assertSee('href="'.route('seller.store.edit').'" role="menuitem"', false)
        ->assertSee('href="'.route('seller.dashboard').'#pesanan" role="menuitem"', false)
        ->assertDontSee('href="'.route('wishlist.index').'" role="menuitem"', false)
        ->assertDontSee('href="'.route('orders.index').'" role="menuitem"', false);
});

it('prevents users and sellers from accessing another users or stores data', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $otherSeller = User::factory()->create(['role' => 'seller']);
    $otherStore = Store::create([
        'user_id' => $otherSeller->id,
        'name' => 'Toko Lain',
        'slug' => 'toko-lain',
        'owner_name' => $otherSeller->name,
        'description' => 'Toko lokal lainnya.',
        'district' => 'Delima',
    ]);

    $this->actingAs($buyer)->post(route('cart.store', $this->product));
    $cartItem = $buyer->cart->items()->firstOrFail();
    $this->actingAs($otherBuyer)
        ->patch(route('cart.update', $cartItem), ['quantity' => 2])
        ->assertForbidden();
    $this->delete(route('cart.destroy', $cartItem))->assertForbidden();
    $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id, 'quantity' => 1]);

    $this->actingAs($otherSeller)
        ->get(route('seller.products.edit', $this->product))
        ->assertForbidden();
    $this->put(route('seller.products.update', $this->product), [
        'name' => 'Produk Diambil Alih',
        'category_id' => $this->category->id,
        'description' => 'Perubahan tidak sah.',
        'price' => 1,
        'stock' => 1,
    ])->assertForbidden();
    $this->delete(route('seller.products.destroy', $this->product))->assertForbidden();
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'store_id' => $this->store->id]);
    $this->assertDatabaseHas('stores', ['id' => $otherStore->id]);
    $this->actingAs($buyer)
        ->get(route('seller.products.edit', $this->product))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('access');

    $this->actingAs($buyer)->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertRedirect();
    $order = $buyer->orders()->firstOrFail();
    $orderItem = $order->items()->firstOrFail();

    $this->actingAs($otherBuyer)->get(route('orders.show', $order))->assertForbidden();
    $this->actingAs($otherSeller)
        ->get(route('orders.show', $order))
        ->assertForbidden();
    $this->patch(route('seller.orders.items.update', $orderItem), ['status' => 'processing'])
        ->assertForbidden();
    $this->assertDatabaseHas('order_items', ['id' => $orderItem->id, 'status' => 'pending']);
});

it('allows a user to sign in and manage their cart and favorites', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);

    $this->post(route('login.submit'), [
        'email' => $buyer->email,
        'password' => 'incorrect-password',
    ])->assertSessionHasErrors('email');
    $this->post(route('login.submit'), [
        'email' => $buyer->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($buyer);

    $this->post(route('cart.store', $this->product), ['quantity' => 1])->assertRedirect();
    $cartItem = $buyer->cart->items()->firstOrFail();
    $this->patch(route('cart.update', $cartItem), ['quantity' => 2])->assertRedirect();
    $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id, 'quantity' => 2]);
    $this->delete(route('cart.destroy', $cartItem))->assertRedirect();
    $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);

    $this->post(route('wishlist.store', $this->product))->assertRedirect();
    $this->assertDatabaseHas('wishlists', ['user_id' => $buyer->id, 'product_id' => $this->product->id]);
    $this->delete(route('wishlist.destroy', $this->product))->assertRedirect();
    $this->assertDatabaseMissing('wishlists', ['user_id' => $buyer->id, 'product_id' => $this->product->id]);
});

it('requires a buyer to sign in and creates an order while decrementing stock', function () {
    $buyer = User::factory()->create(['role' => 'buyer', 'phone' => '08123456789']);
    $this->post(route('cart.store', $this->product))->assertRedirect(route('login'));

    $this->actingAs($buyer)
        ->post(route('cart.store', $this->product), ['quantity' => 2])
        ->assertRedirect();
    $this->get(route('checkout.index'))
        ->assertOk()
        ->assertSee('checkout_token', false)
        ->assertSee('Ringkasan Pesanan')
        ->assertSee('Kopi Tangse')
        ->assertSee('Biaya pengiriman')
        ->assertSee('data-shipping-rates=', false);
    $checkoutToken = session('checkout_token');
    $this->post(route('checkout.store'), [
        'checkout_token' => $checkoutToken,
        'recipient' => 'Pembeli Pidie',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka No. 1',
        'district' => 'Sigli',
        'postal_code' => '24112',
        'payment_method' => 'cash_on_delivery',
        'subtotal' => 1,
        'shipping_cost' => 0,
        'total' => 1,
    ])->assertRedirect();

    $this->assertDatabaseHas('orders', ['user_id' => $buyer->id, 'subtotal' => 170000, 'total' => 185000]);
    $this->assertDatabaseHas('order_items', ['product_id' => $this->product->id, 'quantity' => 2]);
    $this->assertDatabaseHas('payments', ['method' => 'cash_on_delivery', 'status' => 'pending']);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 3, 'sold_count' => 2]);
    $this->assertDatabaseCount('cart_items', 0);
});

it('allows a buyer to checkout one product directly without changing their cart', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $otherProduct = Product::create([
        'store_id' => $this->store->id,
        'category_id' => $this->category->id,
        'name' => 'Teh Tangse',
        'slug' => 'teh-tangse',
        'description' => 'Teh lokal dari Tangse.',
        'price' => 25000,
        'stock' => 10,
    ]);

    $this->actingAs($buyer)->post(route('cart.store', $otherProduct), ['quantity' => 3]);
    $cartItem = $buyer->cart->items()->firstOrFail();

    $this->post(route('checkout.direct.begin', $this->product), ['quantity' => 2])
        ->assertRedirect(route('checkout.direct'));
    $this->get(route('checkout.direct'))
        ->assertOk()
        ->assertSee('Kopi Arabika Tangse')
        ->assertDontSee('Teh Tangse');

    $checkoutToken = session('checkout_token');
    $this->post(route('checkout.store'), [
        'checkout_token' => $checkoutToken,
        'recipient' => 'Pembeli Pidie',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertRedirect();

    $order = $buyer->orders()->firstOrFail();
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $this->product->id,
        'quantity' => 2,
    ]);
    $this->assertDatabaseMissing('order_items', [
        'order_id' => $order->id,
        'product_id' => $otherProduct->id,
    ]);
    $this->assertDatabaseHas('cart_items', ['id' => $cartItem->id, 'quantity' => 3]);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 3, 'sold_count' => 2]);
});

it('does not create duplicate orders when checkout is submitted again', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product), ['quantity' => 2]);
    $this->get(route('checkout.index'))->assertOk();
    $checkoutToken = session('checkout_token');
    $checkoutData = [
        'checkout_token' => $checkoutToken,
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka No. 1',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ];

    $firstResponse = $this->post(route('checkout.store'), $checkoutData);
    $order = $buyer->orders()->firstOrFail();
    $firstResponse->assertRedirect(route('orders.show', $order));
    $this->post(route('checkout.store'), $checkoutData)->assertRedirect(route('orders.show', $order));

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('payments', 1);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 3, 'sold_count' => 2]);
});

it('uses admin-managed district rates once for a checkout with products from multiple stores', function () {
    $rate = ShippingRate::where('district', 'Sigli')->firstOrFail();
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->get(route('admin.shipping-rates'))->assertOk()->assertSee('Sigli');
    $this->patch(route('admin.shipping-rates.update', $rate), ['cost' => 22000])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $secondSeller = User::factory()->create(['role' => 'seller']);
    $secondStore = Store::create([
        'user_id' => $secondSeller->id,
        'name' => 'Anyaman Delima',
        'slug' => 'anyaman-delima',
        'owner_name' => $secondSeller->name,
        'description' => 'Kerajinan lokal.',
        'district' => 'Delima',
    ]);
    $secondProduct = Product::create([
        'store_id' => $secondStore->id,
        'category_id' => $this->category->id,
        'name' => 'Anyaman Rotan',
        'slug' => 'anyaman-rotan',
        'description' => 'Anyaman lokal.',
        'price' => 10000,
        'stock' => 4,
    ]);
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product), ['quantity' => 1]);
    $this->post(route('cart.store', $secondProduct), ['quantity' => 1]);
    $this->get(route('checkout.index'))->assertOk()->assertSee('Anyaman Delima');

    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
        'shipping_cost' => 0,
        'total' => 1,
    ])->assertRedirect();

    $this->assertDatabaseHas('orders', [
        'user_id' => $buyer->id,
        'subtotal' => 95000,
        'shipping_cost' => 22000,
        'total' => 117000,
    ]);
    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 2);
});

it('rejects invalid shipping rates from the admin panel', function () {
    $rate = ShippingRate::where('district', 'Sigli')->firstOrFail();
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->patch(route('admin.shipping-rates.update', $rate), ['cost' => -1])
        ->assertSessionHasErrors('cost');

    $this->assertDatabaseHas('shipping_rates', ['id' => $rate->id, 'cost' => 15000]);
});

it('validates Indonesian phone numbers and keeps the cart when checkout is invalid', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product));
    $this->get(route('checkout.index'))->assertOk();

    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => 'not-a-phone-number',
        'address' => 'Jalan Merdeka No. 1',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertSessionHasErrors('phone');

    $this->assertDatabaseCount('orders', 0);
    $this->assertDatabaseCount('cart_items', 1);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 5]);
});

it('prevents ordering more than the available stock', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product), ['quantity' => 6])->assertStatus(422);
    $this->assertDatabaseCount('cart_items', 0);
});

it('allows a seller to create, edit, and remove only their own products', function () {
    $seller = $this->seller;
    $this->actingAs($seller)->get(route('seller.products.index'))->assertOk();
    $this->post(route('seller.products.store'), [
        'name' => 'Teh Daun Lokal',
        'category_id' => $this->category->id,
        'description' => 'Teh dari kebun Pidie.',
        'price' => 42000,
        'stock' => 12,
    ])->assertRedirect(route('seller.products.index'));

    $created = Product::where('name', 'Teh Daun Lokal')->firstOrFail();
    $this->get(route('dashboard'))->assertOk()->assertSee('Kopi Tangse');
    $this->put(route('seller.products.update', $created), [
        'name' => 'Teh Daun Tangse',
        'category_id' => $this->category->id,
        'description' => 'Teh pilihan dari kebun Tangse.',
        'price' => 45000,
        'stock' => 10,
    ])->assertRedirect(route('seller.products.index'));
    $this->assertDatabaseHas('products', ['id' => $created->id, 'name' => 'Teh Daun Tangse', 'price' => 45000]);
    $this->delete(route('seller.products.destroy', $created))->assertRedirect();
    $this->assertDatabaseMissing('products', ['id' => $created->id]);
});

it('stores product photos on the configured disk and renders the disk URL', function () {
    Storage::fake('s3');
    config(['filesystems.upload_disk' => 's3']);

    $this->actingAs($this->seller)->post(route('seller.products.store'), [
        'name' => 'Kopi Bergambar',
        'category_id' => $this->category->id,
        'description' => 'Kopi lokal dengan foto produk.',
        'price' => 50000,
        'stock' => 4,
        'image' => UploadedFile::fake()->create('kopi.jpg', 10, 'image/jpeg'),
    ])->assertRedirect(route('seller.products.index'));

    $product = Product::where('name', 'Kopi Bergambar')->firstOrFail();
    Storage::disk('s3')->assertExists($product->image);

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee(Storage::disk('s3')->url($product->image), false);
});

it('keeps local product photo URLs relative to the current host', function () {
    config([
        'filesystems.upload_disk' => 'public',
        'filesystems.disks.public.url' => '/storage',
    ]);

    $product = new Product(['image' => 'products/kopi.jpg']);

    expect($product->image_url)->toBe('/storage/products/kopi.jpg');
});

it('serves public uploads without exposing shipping proofs', function () {
    config(['filesystems.upload_disk' => 'public']);
    Storage::fake('public');
    Storage::disk('public')->put('products/sample.jpg', 'public image');
    Storage::disk('public')->put('shipping-proofs/private.jpg', 'private proof');

    $this->get('/storage/products/sample.jpg')
        ->assertOk()
        ->assertStreamedContent('public image');
    $this->get('/storage/shipping-proofs/private.jpg')->assertNotFound();
});

it('preserves products and stores referenced by order history', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product), ['quantity' => 1]);
    $this->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertRedirect();

    $this->actingAs($this->seller)
        ->delete(route('seller.products.destroy', $this->product))
        ->assertRedirect()
        ->assertSessionHasErrors('product');
    $this->assertDatabaseHas('order_items', ['product_id' => $this->product->id]);

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->delete(route('admin.products.destroy', $this->product))
        ->assertRedirect()
        ->assertSessionHasErrors('product');
    $this->delete(route('admin.stores.destroy', $this->store))
        ->assertRedirect()
        ->assertSessionHasErrors('store');

    $this->assertDatabaseHas('products', ['id' => $this->product->id]);
    $this->assertDatabaseHas('stores', ['id' => $this->store->id]);
    $this->assertDatabaseHas('order_items', ['product_id' => $this->product->id]);
});

it('registers a seller and guides them through opening a store', function () {
    $this->post(route('register.submit'), [
        'name' => 'Penjual Tangse',
        'email' => 'penjual.tangse@example.test',
        'phone' => '08123456789',
        'role' => 'seller',
        'password' => 'password-lokal',
        'password_confirmation' => 'password-lokal',
    ])->assertRedirect(route('seller.dashboard'));

    $seller = User::where('email', 'penjual.tangse@example.test')->firstOrFail();
    $this->assertAuthenticatedAs($seller);
    $this->get(route('seller.dashboard'))->assertRedirect(route('seller.store.form'));
    $this->post(route('seller.store.create'), [
        'name' => 'Produk Tangse Sejahtera',
        'description' => 'Usaha produk lokal dari Tangse.',
        'district' => 'Tangse',
    ])->assertRedirect(route('dashboard'));

    $this->assertDatabaseHas('stores', ['user_id' => $seller->id, 'slug' => 'produk-tangse-sejahtera']);
    $this->get(route('seller.store.edit'))->assertOk();
    $this->put(route('seller.store.update'), [
        'name' => 'Produk Tangse Sejahtera Baru',
        'description' => 'Usaha produk lokal unggulan dari Tangse.',
        'district' => 'Tangse',
    ])->assertRedirect(route('dashboard'));
    $this->assertDatabaseHas('stores', ['user_id' => $seller->id, 'slug' => 'produk-tangse-sejahtera-baru']);
});

it('stores shop profile images and lets admins edit store details', function () {
    \Illuminate\Support\Facades\Storage::fake('s3');
    config(['filesystems.upload_disk' => 's3']);
    $seller = User::factory()->create(['role' => 'seller']);
    $this->actingAs($seller)->post(route('seller.store.create'), [
        'name' => 'Anyaman Pidie',
        'owner_name' => 'Usaha Keluarga Pidie',
        'description' => 'Kerajinan anyaman khas Pidie.',
        'district' => 'Delima',
        'whatsapp' => '081234567890',
        'contact_email' => 'anyaman@example.test',
        'banner' => \Illuminate\Http\UploadedFile::fake()->create('banner.jpg', 100, 'image/jpeg'),
        'logo' => \Illuminate\Http\UploadedFile::fake()->create('logo.jpg', 100, 'image/jpeg'),
    ])->assertRedirect(route('dashboard'));

    $store = $seller->fresh()->store;
    expect($store->banner)->not->toBeNull()
        ->and($store->logo)->not->toBeNull();
    \Illuminate\Support\Facades\Storage::disk('s3')->assertExists($store->banner);
    \Illuminate\Support\Facades\Storage::disk('s3')->assertExists($store->logo);
    expect($store->banner_url)->toBe(\Illuminate\Support\Facades\Storage::disk('s3')->url($store->banner))
        ->and($store->logo_url)->toBe(\Illuminate\Support\Facades\Storage::disk('s3')->url($store->logo));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Anyaman Pidie')
        ->assertSee('Usaha Keluarga Pidie')
        ->assertSee($store->banner_url, false)
        ->assertSee($store->logo_url, false);

    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)
        ->get(route('admin.stores.edit', $store))
        ->assertOk()
        ->assertSee('Usaha Keluarga Pidie');
    $this->put(route('admin.stores.update', $store), [
        'name' => 'Anyaman Pidie Utama',
        'owner_name' => 'Pemilik Anyaman Pidie',
        'description' => 'Kerajinan anyaman pilihan dari Delima.',
        'district' => 'Delima',
        'whatsapp' => '081234567890',
        'contact_email' => 'anyaman@example.test',
    ])->assertRedirect(route('admin.stores'));
    $this->assertDatabaseHas('stores', [
        'id' => $store->id,
        'name' => 'Anyaman Pidie Utama',
        'owner_name' => 'Pemilik Anyaman Pidie',
        'banner' => $store->banner,
        'logo' => $store->logo,
    ]);
});

it('allows users to update their profile', function () {
    $buyer = User::factory()->create(['name' => 'Pembeli Awal']);
    $this->actingAs($buyer)->get(route('account.edit'))
        ->assertOk()
        ->assertSee('Profil Saya')
        ->assertSee('Tanggal lahir')
        ->assertSee('Jenis kelamin')
        ->assertSee('Ganti foto');
    $this->get('/profil')->assertRedirect(route('account.edit'));
    $this->get(route('dashboard'))->assertOk()->assertSee('Produk Favorit');
    $this->patch(route('account.update'), [
        'name' => 'Pembeli Pidie',
        'email' => $buyer->email,
        'phone' => '08111111111',
        'date_of_birth' => '1995-03-10',
        'gender' => 'female',
    ])->assertRedirect();
    $this->assertDatabaseHas('users', [
        'id' => $buyer->id,
        'name' => 'Pembeli Pidie',
        'phone' => '08111111111',
        'gender' => 'female',
    ]);
    expect($buyer->fresh()->date_of_birth->format('Y-m-d'))->toBe('1995-03-10');
});

it('lets admins manage marketplace data and restore stock for cancelled orders', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product), ['quantity' => 2]);
    $this->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertRedirect();
    $order = $buyer->orders()->firstOrFail();
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get(route('dashboard'))->assertOk()->assertSee('Dashboard Admin');
    $this->get(route('admin.users'))->assertOk();
    $this->get(route('admin.products'))->assertOk();
    $this->get(route('admin.categories'))->assertOk();
    $this->get(route('admin.stores'))->assertOk();
    $this->get(route('admin.shipping-rates'))->assertOk();
    $this->get(route('admin.orders'))->assertOk();
    $this->get(route('admin.reviews'))->assertOk();
    $this->post(route('admin.categories.store'), ['name' => 'Bumbu Lokal', 'icon' => 'bi-flower1'])
        ->assertRedirect();
    $this->assertDatabaseHas('categories', ['slug' => 'bumbu-lokal']);
    $this->patch(route('admin.orders.update', $order), [
        'status' => 'cancelled',
        'payment_status' => 'failed',
    ])->assertRedirect();

    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
    $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'failed']);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 5, 'sold_count' => 0]);

    $this->patch(route('admin.orders.update', $order), [
        'status' => 'pending',
        'payment_status' => 'pending',
    ])->assertRedirect();
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 3, 'sold_count' => 2]);

    $this->patch(route('admin.orders.update', $order), [
        'status' => 'completed',
        'payment_status' => 'paid',
    ])->assertRedirect();
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'completed']);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 3, 'sold_count' => 2]);

    $this->patch(route('admin.orders.update', $order), [
        'status' => 'cancelled',
        'payment_status' => 'failed',
    ])->assertStatus(422);
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'completed']);
    $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'status' => 'completed']);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 3, 'sold_count' => 2]);
});

it('allows admins to manage users, categories, unused products, stores, and reviews', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'buyer']);
    $buyer = User::factory()->create(['role' => 'buyer']);
    $review = Review::create([
        'user_id' => $buyer->id,
        'product_id' => $this->product->id,
        'rating' => 4,
        'comment' => 'Produk baik.',
    ]);

    $this->actingAs($admin);
    $this->patch(route('admin.users.update', $user), ['role' => 'seller'])->assertRedirect();
    $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'seller']);
    $this->delete(route('admin.users.destroy', $user))->assertRedirect();
    $this->assertDatabaseMissing('users', ['id' => $user->id]);

    $this->post(route('admin.categories.store'), ['name' => 'Kategori Uji', 'icon' => 'bi-bag'])
        ->assertRedirect();
    $category = Category::where('name', 'Kategori Uji')->firstOrFail();
    $this->patch(route('admin.categories.update', $category), [
        'name' => 'Kategori Uji Baru',
        'icon' => 'bi-box',
    ])->assertRedirect();
    $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'kategori-uji-baru']);
    $this->delete(route('admin.categories.destroy', $category))->assertRedirect();
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);

    $this->delete(route('admin.reviews.destroy', $review))->assertRedirect();
    $this->assertDatabaseMissing('reviews', ['id' => $review->id]);

    $this->delete(route('admin.products.destroy', $this->product))->assertRedirect();
    $this->assertDatabaseMissing('products', ['id' => $this->product->id]);
    $this->delete(route('admin.stores.destroy', $this->store))->assertRedirect();
    $this->assertDatabaseMissing('stores', ['id' => $this->store->id]);
});

it('lets buyers save favorites and review purchased products after completion', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('wishlist.store', $this->product))->assertRedirect();
    $this->get(route('wishlist.index'))->assertOk()->assertSee('Kopi Arabika Tangse');
    $this->post(route('reviews.store', $this->product), ['rating' => 5, 'comment' => 'Bagus'])
        ->assertForbidden();

    $this->post(route('cart.store', $this->product), ['quantity' => 1]);
    $this->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertRedirect();
    $order = $buyer->orders()->firstOrFail();
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
        'status' => 'completed',
        'payment_status' => 'paid',
    ]);

    $this->actingAs($buyer)->post(route('reviews.store', $this->product), [
        'rating' => 5,
        'comment' => 'Produk sesuai deskripsi.',
    ])->assertRedirect(route('products.show', $this->product));
    $this->assertDatabaseHas('reviews', [
        'user_id' => $buyer->id,
        'product_id' => $this->product->id,
        'rating' => 5,
    ]);
});

it('allows a seller to progress fulfillment for their order items', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product), ['quantity' => 1]);
    $this->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ]);
    $item = $buyer->orders()->firstOrFail()->items()->firstOrFail();

    $this->actingAs($this->seller)->patch(route('seller.orders.items.update', $item), ['status' => 'processing'])
        ->assertRedirect();
    $this->get(route('orders.show', $item->order_id))->assertOk()->assertSee('Rincian pengiriman');
    \Illuminate\Support\Facades\Storage::fake('s3');
    \Illuminate\Support\Facades\Storage::fake('shipping-proofs');
    config([
        'filesystems.upload_disk' => 's3',
        'filesystems.shipping_proof_disk' => 'shipping-proofs',
    ]);
    $this->patch(route('seller.orders.items.update', $item), ['status' => 'shipped'])
        ->assertSessionHasErrors(['courier_name', 'shipping_proof']);
    $this->patch(route('seller.orders.items.update', $item), [
        'status' => 'shipped',
        'courier_name' => 'Kurir Toko',
        'tracking_number' => 'RESI123',
        'shipping_proof' => \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'bukti.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l2cAAAAASUVORK5CYII=')
        ),
    ])->assertRedirect();
    $item->refresh();
    $this->assertSame('Kurir Toko', $item->courier_name);
    $this->assertSame('RESI123', $item->tracking_number);
    $this->assertNotNull($item->shipped_at);
    \Illuminate\Support\Facades\Storage::disk('shipping-proofs')->assertExists($item->shipping_proof_path);
    $this->assertDatabaseHas('orders', ['id' => $item->order_id, 'status' => 'shipped']);
    $this->actingAs($buyer)
        ->get(route('orders.show', $item->order_id))
        ->assertOk()
        ->assertSee('Kurir Toko')
        ->assertSee('RESI123')
        ->assertSee('Lihat bukti pengiriman');
    $this->get(route('orders.items.shipping-proof', $item))->assertOk();
    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($otherBuyer)->get(route('orders.items.shipping-proof', $item))->assertForbidden();
});

it('lets buyers manage their own addresses and keep one primary address', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer);
    $addressData = [
        'recipient' => 'Pembeli Pidie',
        'phone' => '08123456789',
        'province' => 'Aceh',
        'city' => 'Pidie',
        'district' => 'Sigli',
        'address' => 'Jalan Merdeka No. 1',
        'postal_code' => '24112',
    ];

    $this->get(route('addresses.index'))->assertOk()->assertSee('Belum ada alamat');
    $this->get(route('addresses.create'))->assertOk()->assertSee('Tambah Alamat');
    $this->post(route('addresses.store'), $addressData)->assertRedirect(route('addresses.index'));
    $primary = $buyer->addresses()->firstOrFail();
    $this->get(route('addresses.edit', $primary))->assertOk()->assertSee('Ubah Alamat');
    $this->assertTrue($primary->is_default);
    $this->post(route('addresses.store'), $addressData + ['is_default' => 1])->assertRedirect();
    $newPrimary = $buyer->addresses()->latest('id')->firstOrFail();
    $this->assertTrue($newPrimary->is_default);
    $this->assertFalse($primary->fresh()->is_default);

    $this->actingAs($otherBuyer)
        ->put(route('addresses.update', $newPrimary), $addressData)
        ->assertNotFound();
    $this->assertDatabaseHas('addresses', ['id' => $newPrimary->id, 'user_id' => $buyer->id]);
    $this->actingAs($buyer)->patch(route('addresses.default', $primary))->assertRedirect();
    $this->delete(route('addresses.destroy', $primary))->assertRedirect();
    $this->assertTrue($newPrimary->fresh()->is_default);
});

it('lets buyers update profile photos and change passwords using the current password', function () {
    \Illuminate\Support\Facades\Storage::fake('s3');
    config(['filesystems.upload_disk' => 's3']);
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->patch(route('account.update'), [
        'name' => $buyer->name,
        'email' => $buyer->email,
        'phone' => '08123456789',
        'profile_photo' => \Illuminate\Http\UploadedFile::fake()->createWithContent('profile.png', 'fake png content'),
    ])->assertRedirect()->assertSessionHasNoErrors();

    $photoPath = $buyer->fresh()->profile_photo_path;
    expect($photoPath)->not->toBeNull();
    \Illuminate\Support\Facades\Storage::disk('s3')->assertExists($photoPath);
    expect($buyer->fresh()->profile_photo_url)
        ->toBe(\Illuminate\Support\Facades\Storage::disk('s3')->url($photoPath));
    $this->get(route('account.edit'))
        ->assertOk()
        ->assertSee($buyer->fresh()->profile_photo_url, false);

    $this->patch(route('account.password.update'), [
        'current_password' => 'password',
        'password' => 'kata-sandi-baru',
        'password_confirmation' => 'kata-sandi-baru',
    ])->assertRedirect()->assertSessionHasNoErrors();
    $this->assertTrue(\Illuminate\Support\Facades\Hash::check('kata-sandi-baru', $buyer->fresh()->password));

    $this->patch(route('account.password.update'), [
        'current_password' => 'salah',
        'password' => 'password-lain',
        'password_confirmation' => 'password-lain',
    ])->assertSessionHasErrors('current_password');
});

it('lets buyers cancel pending orders and confirm shipped orders', function () {
    $buyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($buyer)->post(route('cart.store', $this->product), ['quantity' => 2]);
    $this->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertRedirect();
    $order = $buyer->orders()->firstOrFail();

    $otherBuyer = User::factory()->create(['role' => 'buyer']);
    $this->actingAs($otherBuyer)->patch(route('orders.cancel', $order))->assertForbidden();
    $this->actingAs($buyer);
    $this->patch(route('orders.cancel', $order))->assertRedirect()->assertSessionHasNoErrors();
    $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
    $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'status' => 'cancelled']);
    $this->assertDatabaseHas('payments', ['order_id' => $order->id, 'status' => 'failed']);
    $this->assertDatabaseHas('products', ['id' => $this->product->id, 'stock' => 5, 'sold_count' => 0]);

    $this->post(route('cart.store', $this->product), ['quantity' => 1]);
    $this->get(route('checkout.index'))->assertOk();
    $this->post(route('checkout.store'), [
        'checkout_token' => session('checkout_token'),
        'recipient' => 'Pembeli',
        'phone' => '08123456789',
        'address' => 'Jalan Merdeka',
        'district' => 'Sigli',
        'payment_method' => 'cash_on_delivery',
    ])->assertRedirect();
    $shippedOrder = $buyer->orders()->latest('id')->firstOrFail();
    $shippedOrder->update(['status' => 'shipped']);
    $shippedOrder->items()->update(['status' => 'shipped']);

    $this->patch(route('orders.confirm', $shippedOrder))->assertRedirect()->assertSessionHasNoErrors();
    $this->assertDatabaseHas('orders', ['id' => $shippedOrder->id, 'status' => 'completed']);
    $this->assertDatabaseHas('order_items', ['order_id' => $shippedOrder->id, 'status' => 'completed']);
    $this->assertDatabaseHas('payments', ['order_id' => $shippedOrder->id, 'status' => 'paid']);
    $this->get(route('orders.index', ['status' => 'completed']))->assertOk()->assertSee($shippedOrder->order_number);
});

it('provides a generic password reset response for existing and unknown emails', function () {
    \Illuminate\Support\Facades\Notification::fake();
    $buyer = User::factory()->create(['role' => 'buyer']);

    $this->get(route('password.request'))->assertOk()->assertSee('Lupa Kata Sandi?');
    $existingResponse = $this->post(route('password.email'), ['email' => $buyer->email]);
    $unknownResponse = $this->post(route('password.email'), ['email' => 'unknown@example.test']);
    $existingResponse->assertRedirect()->assertSessionHas('status', 'Jika email terdaftar, tautan untuk mengatur ulang kata sandi akan dikirim.');
    $unknownResponse->assertRedirect()->assertSessionHas('status', 'Jika email terdaftar, tautan untuk mengatur ulang kata sandi akan dikirim.');
    \Illuminate\Support\Facades\Notification::assertSentTo($buyer, \Illuminate\Auth\Notifications\ResetPassword::class);

    $token = \Illuminate\Support\Facades\Password::createToken($buyer);
    $this->get(route('password.reset', ['token' => $token, 'email' => $buyer->email]))
        ->assertOk()
        ->assertSee('Atur Ulang Kata Sandi');
    $this->post(route('password.update'), [
        'token' => $token,
        'email' => $buyer->email,
        'password' => 'kata-sandi-baru',
        'password_confirmation' => 'kata-sandi-baru',
    ])->assertRedirect(route('login'))->assertSessionHasNoErrors();
    $this->assertTrue(\Illuminate\Support\Facades\Hash::check('kata-sandi-baru', $buyer->fresh()->password));
});

it('seeds a default example address for buyers without addresses', function () {
    $buyer = User::factory()->create(['role' => 'buyer', 'phone' => '08123456789']);

    $this->seed(\Database\Seeders\AddressSeeder::class);

    $this->assertDatabaseHas('addresses', [
        'user_id' => $buyer->id,
        'recipient' => $buyer->name,
        'district' => 'Sigli',
        'is_default' => true,
    ]);
});
