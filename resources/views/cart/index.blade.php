@extends('layouts.app')
@section('title', 'Keranjang Belanja')
@section('content')
<section class="section-space cart-page"><div class="container"><div class="section-heading"><div><span class="section-kicker">Belanja pilihanmu</span><h1>Keranjang Belanja</h1><p>Produk lokal pilihanmu, siap dikirim ke rumah.</p></div></div>
@if($cart && $cart->items->isNotEmpty())
    @php($subtotal = $cart->items->sum(fn ($item) => $item->product->price * $item->quantity))
    <div class="row g-4"><div class="col-lg-8"><div class="cart-items">
        @foreach($cart->items as $item)
            <div class="cart-item"><a href="{{ route('products.show', $item->product) }}" class="cart-item-image"><img src="{{ $item->product->image_url ?: asset('images/product-placeholder.svg') }}" alt="{{ $item->product->name }}" data-fallback-src="{{ asset('images/product-placeholder.svg') }}"></a><div class="cart-item-details"><a href="{{ route('products.show', $item->product) }}" class="cart-item-name">{{ $item->product->name }}</a><small>{{ $item->product->store->name }} · {{ $item->product->store->district }}</small><b>Rp{{ number_format($item->product->price, 0, ',', '.') }}</b></div><form action="{{ route('cart.update', $item) }}" method="POST" class="cart-quantity">@csrf @method('PATCH')<input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ min(99, $item->product->stock) }}" aria-label="Jumlah {{ $item->product->name }}"><button aria-label="Perbarui jumlah"><i class="bi bi-check2"></i></button></form><form action="{{ route('cart.destroy', $item) }}" method="POST">@csrf @method('DELETE')<button class="remove-item" aria-label="Hapus produk"><i class="bi bi-trash3"></i></button></form></div>
        @endforeach
        <a href="{{ route('products.index') }}" class="text-link mt-3 d-inline-flex"><i class="bi bi-arrow-left"></i> Lanjut belanja</a>
    </div></div><div class="col-lg-4"><aside class="summary-card"><h2>Ringkasan Pesanan</h2><div class="summary-row"><span>Subtotal ({{ $cart->items->sum('quantity') }} produk)</span><b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b></div><div class="summary-row"><span>Ongkos kirim</span><span>Dihitung saat checkout</span></div><hr><div class="summary-row summary-total"><span>Total sementara</span><b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b></div><a href="{{ route('checkout.index') }}" class="btn btn-gold btn-lg w-100 mt-3">Lanjut ke Checkout <i class="bi bi-arrow-right ms-2"></i></a><p class="secure-note"><i class="bi bi-shield-check"></i> Pesanan diproses dengan aman.</p></aside></div></div>
@else
    <div class="empty-state"><span class="empty-icon"><i class="bi bi-bag"></i></span><h2>Keranjangmu masih kosong</h2><p>Temukan produk lokal istimewa dari UMKM Pidie.</p><a href="{{ route('products.index') }}" class="btn btn-gold">Jelajahi Produk <i class="bi bi-arrow-right ms-2"></i></a></div>
@endif
</div></section>
@endsection
