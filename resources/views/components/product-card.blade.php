@php
    $image = $product->image_url ?: asset('images/product-placeholder.svg');
@endphp
<article class="product-card">
    <a class="product-image" href="{{ route('products.show', $product) }}">
        <img src="{{ $image }}" alt="{{ $product->name }}" loading="lazy" decoding="async" data-fallback-src="{{ asset('images/product-placeholder.svg') }}">
        @if($product->is_featured)<span class="product-tag">Pilihan UMKM</span>@elseif($product->sold_count > 50)<span class="product-tag tag-red">Terlaris</span>@endif
        <span class="product-quick"><i class="bi bi-arrow-up-right"></i></span>
    </a>
    <div class="product-info">
        <div class="product-category">{{ $product->category->name }}</div>
        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <div class="product-location"><i class="bi bi-geo-alt"></i> {{ $product->store->district }}</div>
        <div class="product-card-bottom"><div><strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong><small>@if($product->reviews_count > 0)<i class="bi bi-star-fill"></i> {{ number_format($product->average_rating, 1) }}@else Belum ada ulasan @endif <span>· {{ $product->sold_count }} terjual</span></small></div>
            @auth
                @if(auth()->user()->role !== 'admin')
                    <form method="POST" action="{{ route('cart.store', $product) }}">@csrf<button type="submit" class="add-cart" aria-label="Tambah {{ $product->name }} ke keranjang"><i class="bi bi-bag-plus"></i></button></form>
                @endif
            @else
                <a class="add-cart" href="{{ route('login') }}" aria-label="Masuk untuk berbelanja"><i class="bi bi-bag-plus"></i></a>
            @endauth
        </div>
    </div>
</article>
