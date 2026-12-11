@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<section class="section-space account-page">
    <div class="container">
        <div class="account-layout">
            <x-account-navigation active="profile" />

            <main class="account-content">
                <header class="account-page-heading">
                    <span class="section-kicker">Akun Saya</span>
                    <h1>Profil Saya</h1>
                    <p>Kelola informasi pribadi untuk pengalaman belanja yang lebih nyaman.</p>
                </header>

                <section class="profile-summary-card" aria-labelledby="profile-summary-title">
                    <div class="profile-avatar-wrap">
                        @if($user->profile_photo_url)
                            <img class="profile-avatar" src="{{ $user->profile_photo_url }}" alt="Foto profil {{ $user->name }}" data-profile-photo-preview>
                            <span class="profile-avatar-initials d-none" data-profile-initials>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        @else
                            <img class="profile-avatar d-none" src="" alt="Pratinjau foto profil" data-profile-photo-preview>
                            <span class="profile-avatar-initials" data-profile-initials>{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        @endif
                        <span class="profile-avatar-mark"><i class="bi bi-stars"></i></span>
                    </div>
                    <div class="profile-summary-copy">
                        <span class="profile-summary-label">Profil pembeli</span>
                        <h2 id="profile-summary-title">{{ $user->name }}</h2>
                        <p>{{ $user->email }}</p>
                    </div>
                    <label class="btn btn-outline-navy profile-photo-button" for="profile-photo">
                        <i class="bi bi-camera me-2"></i>Ganti foto
                    </label>
                </section>

                <section class="profile-form-card" aria-labelledby="profile-form-title">
                    <div class="account-card-heading">
                        <span class="account-card-icon"><i class="bi bi-person-vcard"></i></span>
                        <div>
                            <h2 id="profile-form-title">Informasi Pribadi</h2>
                            <p>Pastikan informasi kontakmu selalu terbaru.</p>
                        </div>
                    </div>

                    <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
                        @csrf
                        @method('PATCH')
                        <input id="profile-photo" class="visually-hidden" type="file" name="profile_photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-profile-photo-input>
                        @error('profile_photo')
                            <div class="profile-field-error">{{ $message }}</div>
                        @enderror
                        <p class="profile-photo-hint">Format JPG atau PNG, ukuran maksimal 2 MB.</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="profile-field-label" for="profile-name">Nama lengkap</label>
                                <div class="profile-input-wrap">
                                    <i class="bi bi-person" aria-hidden="true"></i>
                                    <input id="profile-name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required maxlength="120" autocomplete="name">
                                </div>
                                @error('name')<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="profile-field-label" for="profile-email">Email</label>
                                <div class="profile-input-wrap">
                                    <i class="bi bi-envelope" aria-hidden="true"></i>
                                    <input id="profile-email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
                                </div>
                                @error('email')<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="profile-field-label" for="profile-phone">Nomor HP</label>
                                <div class="profile-input-wrap">
                                    <i class="bi bi-telephone" aria-hidden="true"></i>
                                    <input id="profile-phone" class="form-control @error('phone') is-invalid @enderror" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" autocomplete="tel" placeholder="08xxxxxxxxxx">
                                </div>
                                @error('phone')<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="profile-field-label" for="profile-birth-date">Tanggal lahir</label>
                                <div class="profile-input-wrap">
                                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                                    <input id="profile-birth-date" class="form-control @error('date_of_birth') is-invalid @enderror" type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}">
                                </div>
                                @error('date_of_birth')<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="profile-field-label" for="profile-gender">Jenis kelamin</label>
                                <div class="profile-input-wrap profile-select-wrap">
                                    <i class="bi bi-person-hearts" aria-hidden="true"></i>
                                    <select id="profile-gender" class="form-select @error('gender') is-invalid @enderror" name="gender">
                                        <option value="">Pilih jenis kelamin</option>
                                        <option value="female" @selected(old('gender', $user->gender) === 'female')>Perempuan</option>
                                        <option value="male" @selected(old('gender', $user->gender) === 'male')>Laki-laki</option>
                                        <option value="prefer_not_to_say" @selected(old('gender', $user->gender) === 'prefer_not_to_say')>Tidak ingin menyebutkan</option>
                                    </select>
                                </div>
                                @error('gender')<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="profile-form-footer">
                            <span><i class="bi bi-shield-check"></i> Informasi akunmu tersimpan dengan aman.</span>
                            <button class="btn btn-navy"><i class="bi bi-check2 me-2"></i>Simpan Perubahan</button>
                        </div>
                    </form>
                </section>

                <section class="profile-form-card profile-security-card" id="ubah-password" aria-labelledby="profile-security-title">
                    <div class="account-card-heading">
                        <span class="account-card-icon"><i class="bi bi-shield-lock"></i></span>
                        <div>
                            <h2 id="profile-security-title">Keamanan Akun</h2>
                            <p>Perbarui kata sandi secara berkala untuk menjaga akunmu.</p>
                        </div>
                    </div>
                    <form action="{{ route('account.password.update') }}" method="POST" class="profile-form">
                        @csrf
                        @method('PATCH')
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="profile-field-label" for="current-password">Password lama</label>
                                <div class="profile-input-wrap">
                                    <i class="bi bi-lock" aria-hidden="true"></i>
                                    <input id="current-password" class="form-control @error('current_password') is-invalid @enderror" type="password" name="current_password" required autocomplete="current-password">
                                </div>
                                @error('current_password')<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="profile-field-label" for="new-password">Password baru</label>
                                <div class="profile-input-wrap">
                                    <i class="bi bi-key" aria-hidden="true"></i>
                                    <input id="new-password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required minlength="8" autocomplete="new-password">
                                </div>
                                @error('password')<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="profile-field-label" for="confirm-password">Konfirmasi password baru</label>
                                <div class="profile-input-wrap">
                                    <i class="bi bi-key-fill" aria-hidden="true"></i>
                                    <input id="confirm-password" class="form-control" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
                                </div>
                            </div>
                        </div>
                        <div class="profile-form-footer">
                            <span><i class="bi bi-info-circle"></i> Gunakan minimal 8 karakter.</span>
                            <button class="btn btn-outline-navy">Perbarui Password</button>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script>
    const profilePhotoInput = document.querySelector('[data-profile-photo-input]');
    profilePhotoInput?.addEventListener('change', (event) => {
        const [file] = event.target.files;
        if (!file) return;

        const preview = document.querySelector('[data-profile-photo-preview]');
        const initials = document.querySelector('[data-profile-initials]');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        initials?.classList.add('d-none');
    });
</script>
@endpush
