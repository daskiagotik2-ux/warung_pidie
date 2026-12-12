@extends('layouts.app')
@section('title', isset($store) ? 'Edit Profil Toko' : 'Tambah Toko UMKM')
@php($isAdmin = $isAdmin ?? false)
@push('styles')
<style>
    .store-profile-section{min-height:70vh;padding:64px 20px 82px;background:#fff}
    .store-profile-card{max-width:900px;margin:0 auto;padding:clamp(24px,5vw,48px);border:1px solid #e5edf5;border-radius:22px;background:#fff;box-shadow:0 18px 55px rgba(20,46,80,.09)}
    .store-profile-heading{max-width:600px;margin:0 auto 30px;text-align:center}
    .store-profile-heading-icon{display:grid;width:54px;height:54px;margin:0 auto 15px;place-items:center;border:1px solid #f1dfb5;border-radius:17px;background:#fffaf0;color:#142e50;font-size:23px}
    .store-profile-eyebrow{color:#b4892b;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
    .store-profile-heading h1{margin:8px 0;color:#142e50;font-size:clamp(26px,4vw,36px);letter-spacing:-.04em}
    .store-profile-heading p{margin:0;color:#748194;font-size:13px;line-height:1.7}
    .store-profile-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:19px 20px}
    .store-profile-field{display:flex;min-width:0;flex-direction:column;gap:7px;color:#263b52;font-size:11px;font-weight:700}
    .store-profile-field>label{margin:0}
    .store-profile-field span small{color:#8e99a7;font-size:10px;font-weight:500}
    .store-profile-field input:not([type=file]),.store-profile-field select,.store-profile-field textarea{width:100%;min-height:44px;padding:11px 13px;border:1px solid #dfe7ef;border-radius:10px;outline:none;background:#fff;color:#233b55;font:500 12px 'DM Sans',sans-serif;transition:border-color .2s ease,box-shadow .2s ease}
    .store-profile-field textarea{min-height:112px;resize:vertical}
    .store-profile-field input:focus,.store-profile-field select:focus,.store-profile-field textarea:focus{border-color:#6e88a5;box-shadow:0 0 0 3px #142e5010}
    .store-profile-field-full{grid-column:1/-1}
    .store-profile-error{color:#b42318;font-size:10px;font-weight:600}
    .store-upload-box{position:relative;display:flex;min-height:142px;align-items:center;justify-content:center;gap:13px;overflow:hidden;padding:13px;border:1px dashed #cbd9e8;border-radius:12px;background:#f8fafd}
    .store-upload-box>img{width:145px;height:108px;border-radius:8px;object-fit:cover}
    .store-upload-box-logo>img{width:80px;height:80px;border:1px solid #e5edf5;border-radius:50%;background:#fff;object-fit:contain}
    .store-upload-box input[type=file]{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;clip-path:inset(50%)}
    .store-upload-trigger{display:inline-flex;align-items:center;gap:7px;padding:10px 12px;border:1px solid #dbe5ef;border-radius:8px;background:#fff;color:#142e50;font-size:10px;font-weight:700;cursor:pointer;transition:border-color .2s ease,background .2s ease}
    .store-upload-trigger:hover{border-color:#eab638;background:#fffaf0}
    .store-upload-trigger i{color:#c09124;font-size:14px}
    .store-profile-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:27px;padding-top:20px;border-top:1px solid #edf1f5}
    .store-profile-cancel,.store-profile-submit{display:inline-flex;min-height:44px;align-items:center;justify-content:center;gap:10px;padding:0 19px;border:1px solid #dbe3eb;border-radius:999px;background:#fff;color:#142e50;font-size:11px;font-weight:800;transition:background .2s ease,border-color .2s ease,color .2s ease,transform .2s ease}
    .store-profile-cancel:hover{border-color:#c3d0de;background:#f8fafd;color:#142e50}
    .store-profile-submit{border-color:#142e50;background:#142e50;color:#fff}
    .store-profile-submit i{color:#eab638}
    .store-profile-submit:hover{transform:translateY(-2px);border-color:#eab638;background:#eab638;color:#142e50}
    .store-profile-submit:hover i{color:#142e50}
    @media(max-width:600px){.store-profile-section{padding:35px 13px 55px}.store-profile-card{padding:23px 17px;border-radius:17px}.store-profile-fields{grid-template-columns:1fr;gap:15px}.store-profile-field-full{grid-column:auto}.store-upload-box{min-height:124px;gap:9px;padding:9px}.store-upload-box>img{width:115px;height:88px}.store-upload-box-logo>img{width:70px;height:70px}.store-upload-trigger{padding:9px;font-size:9px}.store-profile-actions{justify-content:stretch}.store-profile-actions>*{flex:1;padding:0 10px}}
    @media(prefers-reduced-motion:reduce){.store-profile-field input,.store-profile-field select,.store-profile-field textarea,.store-upload-trigger,.store-profile-cancel,.store-profile-submit{transition:none}}
</style>
@endpush
@push('styles')
<style>
    html[data-theme=dark] .store-profile-section{background:var(--color-background)}
    html[data-theme=dark] .store-profile-card{border-color:var(--border);background:var(--surface)}
    html[data-theme=dark] .store-profile-heading-icon{border-color:var(--border);background:var(--active-surface);color:var(--text-accent)}
    html[data-theme=dark] .store-profile-heading h1,
    html[data-theme=dark] .store-profile-field,
    html[data-theme=dark] .store-upload-trigger,
    html[data-theme=dark] .store-profile-cancel{color:var(--text-primary)}
    html[data-theme=dark] .store-profile-heading p,
    html[data-theme=dark] .store-profile-field span small{color:var(--text-secondary)}
    html[data-theme=dark] .store-profile-eyebrow,
    html[data-theme=dark] .store-upload-trigger i{color:var(--text-accent)}
    html[data-theme=dark] .store-profile-field input:not([type=file]),
    html[data-theme=dark] .store-profile-field select,
    html[data-theme=dark] .store-profile-field textarea,
    html[data-theme=dark] .store-upload-trigger,
    html[data-theme=dark] .store-profile-cancel{border-color:var(--border);background:var(--surface-raised);color:var(--text-primary)}
    html[data-theme=dark] .store-upload-box{border-color:var(--border);background:var(--surface-raised)}
    html[data-theme=dark] .store-upload-box-logo>img{border-color:var(--border);background:#fff}
    html[data-theme=dark] .store-profile-actions{border-color:var(--border)}
    html[data-theme=dark] .store-profile-submit{border-color:var(--gold);background:var(--gold);color:var(--text-on-action)}
    html[data-theme=dark] .store-profile-submit i{color:var(--text-on-action)}
</style>
@endpush
@section('content')
<section class="store-profile-section">
    <div class="store-profile-card">
        <div class="store-profile-heading">
            <span class="store-profile-heading-icon"><i class="bi bi-shop-window"></i></span>
            <span class="store-profile-eyebrow">{{ isset($store) ? 'Profil usaha' : 'Ruang usaha lokal' }}</span>
            <h1>{{ isset($store) ? 'Kelola profil toko.' : 'Tambah Toko UMKM Baru' }}</h1>
            <p>Daftarkan toko Anda dan perkenalkan produk unggulan Pidie.</p>
        </div>
        <form action="{{ $isAdmin ? route('admin.stores.update', $store) : (isset($store) ? route('seller.store.update') : route('seller.store.create')) }}" method="POST" enctype="multipart/form-data" class="store-profile-form">
            @csrf
            @if(isset($store)) @method('PUT') @endif
            <div class="store-profile-fields">
                <label class="store-profile-field">
                    <span>Nama Toko</span>
                    <input type="text" name="name" value="{{ old('name', $store->name ?? '') }}" required maxlength="120" placeholder="Contoh: Kopi Tangse Seulawah">
                    @error('name')<small class="store-profile-error">{{ $message }}</small>@enderror
                </label>
                <label class="store-profile-field">
                    <span>Nama Pemilik atau Pelaku UMKM</span>
                    <input type="text" name="owner_name" value="{{ old('owner_name', $store->owner_name ?? auth()->user()->name) }}" maxlength="120" required>
                    @error('owner_name')<small class="store-profile-error">{{ $message }}</small>@enderror
                </label>
                <label class="store-profile-field">
                    <span>Lokasi Toko</span>
                    <select name="district" required>
                        <option value="">Pilih daerah</option>
                        @foreach($districts as $district)
                            <option value="{{ $district }}" @selected(old('district', $store->district ?? '') === $district)>{{ $district }}</option>
                        @endforeach
                    </select>
                    @error('district')<small class="store-profile-error">{{ $message }}</small>@enderror
                </label>
                <label class="store-profile-field">
                    <span>Nomor WhatsApp</span>
                    <input type="tel" name="whatsapp" value="{{ old('whatsapp', $store->whatsapp ?? auth()->user()->phone) }}" maxlength="30" placeholder="08xx xxxx xxxx">
                    @error('whatsapp')<small class="store-profile-error">{{ $message }}</small>@enderror
                </label>
                <label class="store-profile-field">
                    <span>Email <small>(opsional)</small></span>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $store->contact_email ?? auth()->user()->email) }}" maxlength="255" placeholder="nama@email.com">
                    @error('contact_email')<small class="store-profile-error">{{ $message }}</small>@enderror
                </label>
                <label class="store-profile-field store-profile-field-full">
                    <span>Deskripsi Toko</span>
                    <textarea name="description" rows="4" required maxlength="1000" placeholder="Ceritakan produk dan keunikan usaha Anda...">{{ old('description', $store->description ?? '') }}</textarea>
                    @error('description')<small class="store-profile-error">{{ $message }}</small>@enderror
                </label>
                <div class="store-profile-field">
                    <label for="store-banner"><span>Foto atau Banner Toko</span></label>
                    <div class="store-upload-box">
                        <img data-store-preview="store-banner" src="{{ isset($store) && $store->banner_url ? $store->banner_url : asset('images/umkm-local-optimized.jpg') }}" alt="Pratinjau banner toko">
                        <label class="store-upload-trigger" for="store-banner"><i class="bi bi-cloud-arrow-up"></i> Pilih foto banner</label>
                        <input id="store-banner" type="file" name="banner" accept="image/*" data-preview-target="store-banner">
                    </div>
                    @error('banner')<small class="store-profile-error">{{ $message }}</small>@enderror
                </div>
                <div class="store-profile-field">
                    <label for="store-logo"><span>Logo Toko <small>(opsional)</small></span></label>
                    <div class="store-upload-box store-upload-box-logo">
                        <img data-store-preview="store-logo" src="{{ isset($store) && $store->logo_url ? $store->logo_url : asset('images/product-placeholder.svg') }}" alt="Pratinjau logo toko">
                        <label class="store-upload-trigger" for="store-logo"><i class="bi bi-cloud-arrow-up"></i> Pilih logo toko</label>
                        <input id="store-logo" type="file" name="logo" accept="image/*" data-preview-target="store-logo">
                    </div>
                    @error('logo')<small class="store-profile-error">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="store-profile-actions">
                <a class="store-profile-cancel" href="{{ $isAdmin ? route('admin.stores') : route('dashboard') }}">Batal</a>
                <button class="store-profile-submit" type="submit">{{ isset($store) ? 'Simpan Perubahan' : 'Simpan Toko' }} <i class="bi bi-arrow-right"></i></button>
            </div>
        </form>
    </div>
</section>
@endsection
@push('scripts')
<script>
    document.querySelectorAll('[data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) return;
            const preview = document.querySelector(`[data-store-preview="${input.dataset.previewTarget}"]`);
            if (preview) preview.src = URL.createObjectURL(file);
        });
    });
</script>
@endpush
