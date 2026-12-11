<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/toko/{store:slug}', [ProductController::class, 'store'])->name('stores.show');
Route::post('/produk/{product}/ulasan', [ReviewController::class, 'store'])->middleware('auth')->name('reviews.store');
Route::get('/storage/{path}', function (string $path) {
    $isPublicMedia = preg_match('#\A(?:products|profile-photos|stores/(?:logos|banners))/[\w.-]+(?:/[\w.-]+)*\z#', $path) === 1
        && ! in_array('..', explode('/', $path), true);

    abort_unless($isPublicMedia, 404);

    $disk = Storage::disk(config('filesystems.upload_disk', 'public'));
    abort_unless($disk->exists($path), 404);

    return $disk->response($path, null, [
        'Cache-Control' => 'public, max-age=86400',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->where('path', '.*')->name('storage.public');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/lupa-kata-sandi', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/lupa-kata-sandi', [PasswordResetController::class, 'sendLink'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/atur-ulang-kata-sandi/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/atur-ulang-kata-sandi', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard/profil', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('/dashboard/profil', [AccountController::class, 'update'])->name('account.update');
    Route::get('/profil', fn () => redirect()->route('account.edit'));
    Route::patch('/profil', [AccountController::class, 'update'])->name('account.update.legacy');
    Route::patch('/profil/kata-sandi', [AccountController::class, 'updatePassword'])->name('account.password.update');
    Route::get('/alamat', [AddressController::class, 'index'])->name('addresses.index');
    Route::get('/alamat/tambah', [AddressController::class, 'create'])->name('addresses.create');
    Route::post('/alamat', [AddressController::class, 'store'])->name('addresses.store');
    Route::get('/alamat/{address}/ubah', [AddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/alamat/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/alamat/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('/alamat/{address}/utama', [AddressController::class, 'makeDefault'])->name('addresses.default');
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/beli-sekarang/{product}', [CheckoutController::class, 'beginDirect'])->name('checkout.direct.begin');
    Route::get('/checkout/langsung', [CheckoutController::class, 'directIndex'])->name('checkout.direct');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pesanan', [CheckoutController::class, 'orders'])->name('orders.index');
    Route::patch('/pesanan/{order}/batalkan', [CheckoutController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/pesanan/{order}/konfirmasi-diterima', [CheckoutController::class, 'confirmReceived'])->name('orders.confirm');
    Route::get('/pesanan/{order}', [CheckoutController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/item/{item}/bukti-pengiriman', [CheckoutController::class, 'shippingProof'])->name('orders.items.shipping-proof');
    Route::get('/favorit', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/favorit/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/favorit/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

Route::prefix('penjual')->name('seller.')->middleware(['auth', 'seller'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/toko', [SellerController::class, 'storeForm'])->name('store.form');
    Route::post('/toko', [SellerController::class, 'storeCreate'])->name('store.create');
    Route::get('/toko/edit', [SellerController::class, 'storeEdit'])->name('store.edit');
    Route::put('/toko', [SellerController::class, 'storeUpdate'])->name('store.update');
    Route::get('/produk', [SellerController::class, 'products'])->name('products.index');
    Route::get('/produk/tambah', [SellerController::class, 'create'])->name('products.create');
    Route::post('/produk', [SellerController::class, 'storeProduct'])->name('products.store');
    Route::get('/produk/{product}/edit', [SellerController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [SellerController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}', [SellerController::class, 'destroy'])->name('products.destroy');
    Route::patch('/pesanan/item/{item}', [SellerController::class, 'updateOrderItem'])->name('orders.items.update');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
    Route::patch('/pengguna/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/pengguna/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/kategori', [AdminController::class, 'categories'])->name('categories');
    Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::patch('/kategori/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::get('/produk', [AdminController::class, 'products'])->name('products');
    Route::delete('/produk/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');
    Route::get('/toko', [AdminController::class, 'stores'])->name('stores');
    Route::get('/toko/{store}/edit', [AdminController::class, 'editStore'])->name('stores.edit');
    Route::put('/toko/{store}', [AdminController::class, 'updateStore'])->name('stores.update');
    Route::delete('/toko/{store}', [AdminController::class, 'destroyStore'])->name('stores.destroy');
    Route::get('/ongkir', [AdminController::class, 'shippingRates'])->name('shipping-rates');
    Route::patch('/ongkir/{shippingRate}', [AdminController::class, 'updateShippingRate'])->name('shipping-rates.update');
    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/pesanan/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::get('/ulasan', [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('/ulasan/{review}', [AdminController::class, 'destroyReview'])->name('reviews.destroy');
});
