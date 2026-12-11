@extends('layouts.app')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('content')
<section class="section-space"><div class="container narrow-container"><a href="{{ route('seller.products.index') }}" class="text-link mb-4 d-inline-flex"><i class="bi bi-arrow-left"></i> Kembali ke produk</a><div class="checkout-card"><span class="section-kicker">Katalog tokomu</span><h1>{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1><p class="text-muted">Berikan informasi produk yang jelas agar mudah ditemukan pembeli.</p>
<form action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="form-stack mt-4">@csrf @if($product->exists) @method('PUT') @endif
    <label>Nama produk<input name="name" value="{{ old('name', $product->name) }}" required maxlength="160"></label>
    <label>Kategori<select name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></label>
    <label>Deskripsi<textarea name="description" rows="5" required maxlength="5000">{{ old('description', $product->description) }}</textarea></label>
    <div class="row g-3"><div class="col-md-6"><label>Harga (Rupiah)<input type="text" inputmode="numeric" pattern="[0-9.,]*" name="price" value="{{ old('price', $product->price) }}" min="1" required></label></div><div class="col-md-6"><label>Stok tersedia<input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required></label></div></div>
    <label>Foto produk <small class="text-muted">(JPG/PNG, maksimal 3 MB)</small><input type="file" name="image" accept="image/*" {{ $product->exists ? '' : 'required' }}></label>
    @if($product->image_url)
        <img src="{{ $product->image_url }}" alt="Foto {{ $product->name }}" data-fallback-src="{{ asset('images/product-placeholder.svg') }}" style="width: 180px; max-height: 180px; object-fit: cover; border-radius: 12px;">
    @endif
    <button class="btn btn-gold btn-lg">{{ $product->exists ? 'Simpan Perubahan' : 'Terbitkan Produk' }} <i class="bi bi-arrow-right ms-2"></i></button>
</form></div></div></section>
@endsection
