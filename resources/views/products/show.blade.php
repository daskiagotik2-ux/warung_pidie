@extends('layouts.app')
@section('title', $product->name)
@section('content')
<section class="section-space"><div class="container"><div class="breadcrumbs"><a href="{{ route('home') }}">Beranda</a><i class="bi bi-chevron-right"></i><a href="{{ route('products.index') }}">Produk</a><i class="bi bi-chevron-right"></i><span>{{ $product->name }}</span></div>
<div class="row g-5 product-detail"><div class="col-lg-6"><div class="detail-image"><img src="{{ $product->image_url ?: asset('images/product-placeholder.svg') }}" alt="{{ $product->name }}" data-fallback-src="{{ asset('images/product-placeholder.svg') }}"></div></div>
<div class="col-lg-6 detail-copy"><span class="section-kicker">{{ $product->category->name }}</span><h1>{{ $product->name }}</h1><div class="detail-rating">@if($product->reviews->isNotEmpty())<i class="bi bi-star-fill"></i> {{ number_format($product->average_rating, 1) }}@else Belum ada ulasan @endif <span>({{ $product->reviews->count() }} ulasan)</span><span>· {{ $product->sold_count }} terjual</span></div><div class="detail-price">Rp{{ number_format($product->price, 0, ',', '.') }}</div><p>{{ $product->description }}</p>
<div class="detail-stock"><span><i class="bi bi-box-seam"></i> Stok tersedia</span><b>{{ $product->stock }} unit</b></div>
<a href="{{ route('stores.show', $product->store) }}" class="seller-info"><span class="seller-avatar">{{ mb_substr($product->store->name, 0, 1) }}</span><span><b>{{ $product->store->name }}</b><small><i class="bi bi-geo-alt"></i> {{ $product->store->district }}, Pidie</small></span><i class="bi bi-chevron-right ms-auto"></i></a>
@if($product->stock > 0)
    @auth
        @if(auth()->user()->role !== 'admin')
            <form action="{{ route('cart.store', $product) }}" method="POST" class="detail-actions">@csrf<label for="quantity">Jumlah</label><input id="quantity" name="quantity" type="number" min="1" max="{{ min($product->stock, 99) }}" value="1"><button class="btn btn-outline-navy btn-lg detail-cart-button"><i class="bi bi-bag-plus me-2"></i>Tambah ke Keranjang</button><button class="btn btn-gold btn-lg detail-buy-button" type="submit" formaction="{{ route('checkout.direct.begin', $product) }}"><i class="bi bi-lightning-charge-fill me-2"></i>Beli Sekarang</button></form>
            <form action="{{ route($isFavorite ? 'wishlist.destroy' : 'wishlist.store', $product) }}" method="POST" class="mt-2">@csrf @if($isFavorite) @method('DELETE') @endif<button class="btn btn-outline-navy w-100"><i class="bi bi-heart{{ $isFavorite ? '-fill' : '' }} me-2"></i>{{ $isFavorite ? 'Hapus dari Favorit' : 'Simpan ke Favorit' }}</button></form>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-gold btn-lg w-100 mt-3"><i class="bi bi-bag-plus me-2"></i>Masuk untuk Berbelanja</a>
    @endauth
@else<div class="alert alert-secondary mt-4">Stok produk sedang habis.</div>@endif
<div class="purchase-assurance"><span><i class="bi bi-shield-check"></i> Produk UMKM lokal</span><span><i class="bi bi-truck"></i> Pengiriman tersedia</span></div></div></div>
<div class="detail-description mt-5"><h2>Ulasan Pembeli</h2>
    @forelse($product->reviews as $review)<div class="review-item"><b>{{ $review->user->name }}</b><span class="review-stars">{{ str_repeat('★', $review->rating) }}</span><p>{{ $review->comment }}</p></div>@empty<p class="text-muted">Belum ada ulasan untuk produk ini.</p>@endforelse
    @if($canReview)
        <form action="{{ route('reviews.store', $product) }}" method="POST" class="review-form mt-4">@csrf<h3>{{ $userReview ? 'Perbarui ulasan Anda' : 'Bagikan pengalaman belanja' }}</h3><label>Rating<select name="rating" required>@foreach(range(5, 1) as $rating)<option value="{{ $rating }}" @selected(old('rating', $userReview?->rating) == $rating)>{{ $rating }} dari 5 bintang</option>@endforeach</select></label><label>Ulasan<textarea name="comment" rows="3" maxlength="1000" placeholder="Ceritakan pengalamanmu...">{{ old('comment', $userReview?->comment) }}</textarea></label><button class="btn btn-gold">Kirim Ulasan</button></form>
    @endif
</div>
@if($related->isNotEmpty())<div class="section-heading mt-5"><div><span class="section-kicker">Pilihan lainnya</span><h2>Produk Serupa</h2></div></div><div class="row g-4">@foreach($related as $relatedProduct)<div class="col-6 col-lg-3">@include('components.product-card', ['product' => $relatedProduct])</div>@endforeach</div>@endif
</div></section>
@endsection
