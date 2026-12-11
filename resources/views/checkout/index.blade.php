@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<section class="section-space">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-kicker">Satu langkah lagi</span>
                <h1>Checkout</h1>
                <p>Periksa produk dan lengkapi alamat pengiriman pesananmu.</p>
            </div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="row g-4" data-shipping-rates="{{ json_encode($shippingRates) }}" data-subtotal="{{ $subtotal }}">
            @csrf
            <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">

            <div class="col-lg-7">
                <div class="checkout-card">
                    <h2><span>01</span> Informasi Penerima</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="field-label" for="recipient">Nama penerima</label>
                            <input id="recipient" class="form-control @error('recipient') is-invalid @enderror" name="recipient" value="{{ old('recipient', $defaultAddress?->recipient ?? auth()->user()->name) }}" autocomplete="name" maxlength="120" required>
                            @error('recipient')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="field-label" for="phone">Nomor telepon</label>
                            <input id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" type="tel" inputmode="tel" placeholder="08xxxxxxxxxx" value="{{ old('phone', $defaultAddress?->phone ?? auth()->user()->phone) }}" autocomplete="tel" maxlength="30" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="form-text">Gunakan nomor Indonesia, contoh 081234567890 atau +6281234567890.</small>
                        </div>
                        <div class="col-12">
                            <label class="field-label" for="address">Alamat lengkap</label>
                            <textarea id="address" class="form-control @error('address') is-invalid @enderror" name="address" rows="3" maxlength="1000" autocomplete="street-address" placeholder="Nama jalan, nomor rumah, dan patokan" required>{{ old('address', $defaultAddress?->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="field-label" for="district">Kecamatan / daerah</label>
                            <select id="district" class="form-select @error('district') is-invalid @enderror" name="district" autocomplete="address-level3" required>
                                <option value="">Pilih daerah</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district }}" @selected(old('district', $defaultAddress?->district) === $district)>{{ $district }}</option>
                                @endforeach
                            </select>
                            @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="field-label" for="postal_code">Kode pos</label>
                            <input id="postal_code" class="form-control @error('postal_code') is-invalid @enderror" name="postal_code" value="{{ old('postal_code', $defaultAddress?->postal_code) }}" autocomplete="postal-code" maxlength="10" inputmode="numeric">
                            @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="field-label" for="city">Kabupaten / Provinsi</label>
                            <input id="city" class="form-control" value="{{ old('city', $defaultAddress?->city ?? 'Pidie') }} / {{ old('province', $defaultAddress?->province ?? 'Aceh') }}" readonly aria-label="Kabupaten dan provinsi tujuan">
                            <input type="hidden" name="city" value="{{ old('city', $defaultAddress?->city ?? 'Pidie') }}">
                            <input type="hidden" name="province" value="{{ old('province', $defaultAddress?->province ?? 'Aceh') }}">
                        </div>
                    </div>
                </div>

                <div class="checkout-card mt-4">
                    <h2><span>02</span> Metode Pembayaran</h2>
                    <div class="payment-options">
                        <label>
                            <input type="radio" name="payment_method" value="cash_on_delivery" @checked(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')>
                            <span><i class="bi bi-truck"></i><b>Bayar di tempat</b><small>Bayar saat pesanan diterima.</small></span>
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')>
                            <span><i class="bi bi-bank"></i><b>Transfer bank</b><small>Konfirmasi pembayaran dilakukan secara manual.</small></span>
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="e_wallet" @checked(old('payment_method') === 'e_wallet')>
                            <span><i class="bi bi-phone"></i><b>Dompet digital</b><small>Pembayaran dicatat untuk konfirmasi manual.</small></span>
                        </label>
                    </div>
                    <p class="payment-disclaimer"><i class="bi bi-info-circle"></i> Pembayaran online belum terhubung ke penyedia pembayaran. Status pembayaran menunggu konfirmasi manual.</p>
                </div>
            </div>

            <div class="col-lg-5">
                <aside class="summary-card checkout-summary">
                    <h2>Ringkasan Pesanan</h2>
                    @foreach($cart->items as $item)
                        <div class="checkout-product">
                            <img src="{{ $item->product->image_url ?: asset('images/product-placeholder.svg') }}" alt="{{ $item->product->name }}" loading="lazy" decoding="async" data-fallback-src="{{ asset('images/product-placeholder.svg') }}">
                            <div class="checkout-product-info">
                                <b>{{ $item->product->name }}</b>
                                <small>{{ $item->product->store->name }}</small>
                                <small>{{ $item->quantity }} × Rp{{ number_format($item->product->price, 0, ',', '.') }}</small>
                            </div>
                            <strong>Rp{{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                    <hr>
                    <div class="summary-row"><span>Subtotal produk</span><b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b></div>
                    <div class="summary-row"><span>Biaya pengiriman</span><b data-shipping-cost>{{ $shippingCost !== null ? 'Rp'.number_format($shippingCost, 0, ',', '.') : 'Pilih kecamatan' }}</b></div>
                    <p class="shipping-note">Tarif mengikuti kecamatan tujuan dan dihitung satu kali per checkout, termasuk untuk keranjang dari beberapa toko.</p>
                    <hr>
                    <div class="summary-row summary-total"><span>Total pembayaran</span><b data-shipping-total>{{ $shippingCost !== null ? 'Rp'.number_format($subtotal + $shippingCost, 0, ',', '.') : 'Pilih kecamatan' }}</b></div>
                    <button class="btn btn-gold btn-lg w-100 mt-3">Buat Pesanan <i class="bi bi-arrow-right ms-2"></i></button>
                    <p class="secure-note"><i class="bi bi-shield-check"></i> Harga dan stok diperiksa kembali saat pesanan dibuat.</p>
                </aside>
            </div>
        </form>
    </div>
</section>
@endsection
