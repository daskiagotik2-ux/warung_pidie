@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<section class="register-page">
    <div class="register-shell">
        <aside class="register-heritage" style="--register-hero-image: url('{{ asset('images/busana-adat-aceh.jpg') }}')">
            <div class="register-heritage-content">
                <span class="register-heritage-kicker"><i class="bi bi-stars"></i> Tumbuh bersama Pidie</span>
                <h1>Warung Digital <span>Pidie</span></h1>
                <h2>Bangga Produk Lokal,<br>Bangga Pidie</h2>
                <p>Dukung UMKM daerah dan jadikan produk lokal semakin dikenal luas melalui dunia digital.</p>
            </div>
            <div class="register-heritage-products" aria-label="Produk unggulan Pidie">
                <figure>
                    <img src="{{ asset('images/apam-pidie.jpg') }}" alt="Apam Pidie, kuliner tradisional khas Pidie">
                    <figcaption><i class="bi bi-heart-fill"></i> Apam Pidie</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/kupiah-meukeutop.jpg') }}" alt="Kupiah Meukeutop, warisan budaya Pidie">
                    <figcaption><i class="bi bi-stars"></i> Kupiah Meukeutop</figcaption>
                </figure>
            </div>
            <span class="register-heritage-credit"><i class="bi bi-geo-alt-fill"></i> Kabupaten Pidie, Aceh</span>
        </aside>

        <div class="register-form-panel">
            <div class="register-form-inner">
                <span class="register-form-kicker">Bergabung bersama kami</span>
                <h2>Mulai dari sini.</h2>
                <p class="register-form-description">Buat akun untuk berbelanja atau membawa tokomu ke dunia digital.</p>
                <form action="{{ route('register.submit') }}" method="POST" class="register-form">
                    @csrf
                    <label class="register-field-label" for="register-name">Nama lengkap</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <input id="register-name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required autocomplete="name" autofocus>
                    </div>

                    <label class="register-field-label" for="register-email">Email</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input id="register-email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email">
                    </div>

                    <label class="register-field-label" for="register-phone">Nomor telepon</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        <input id="register-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="Nomor telepon aktif" required autocomplete="tel">
                    </div>

                    <fieldset class="register-role-field">
                        <legend>Daftar sebagai</legend>
                        <div class="register-role-options">
                            <label class="register-role-card">
                                <input type="radio" name="role" value="buyer" required @checked(old('role', 'buyer') === 'buyer')>
                                <span class="register-role-icon"><i class="bi bi-bag-heart" aria-hidden="true"></i></span>
                                <span class="register-role-copy"><b>Pembeli</b><small>Jelajahi produk lokal</small></span>
                                <i class="bi bi-check-circle-fill register-role-check" aria-hidden="true"></i>
                            </label>
                            <label class="register-role-card">
                                <input type="radio" name="role" value="seller" required @checked(old('role') === 'seller')>
                                <span class="register-role-icon"><i class="bi bi-shop" aria-hidden="true"></i></span>
                                <span class="register-role-copy"><b>Penjual UMKM</b><small>Kembangkan tokomu</small></span>
                                <i class="bi bi-check-circle-fill register-role-check" aria-hidden="true"></i>
                            </label>
                        </div>
                    </fieldset>

                    <label class="register-field-label" for="register-password">Kata sandi <span>Minimal 8 karakter</span></label>
                    <div class="register-input-wrap">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input id="register-password" type="password" name="password" placeholder="Buat kata sandi" minlength="8" required autocomplete="new-password">
                        <button class="register-password-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" data-password-toggle="register-password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>

                    <label class="register-field-label" for="register-password-confirmation">Ulangi kata sandi</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-shield-lock" aria-hidden="true"></i>
                        <input id="register-password-confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" minlength="8" required autocomplete="new-password">
                        <button class="register-password-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" data-password-toggle="register-password-confirmation"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>

                    <button class="register-submit" type="submit">Daftar Sekarang <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                </form>

                <p class="register-login">Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a></p>
            </div>
            <span class="register-corner-ornament" aria-hidden="true"></span>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .register-page{position:relative;isolation:isolate;overflow:hidden;padding:clamp(24px,4vw,54px) 20px;background-color:#f8f3e9;background-image:radial-gradient(circle at 8% 18%,rgba(213,163,59,.11) 0 2px,transparent 2.5px),radial-gradient(circle at 93% 82%,rgba(16,43,70,.07) 0 2px,transparent 2.5px);background-size:27px 27px,31px 31px}
    .register-page:before,.register-page:after{position:absolute;z-index:-1;width:250px;height:250px;border:1px solid rgba(213,163,59,.3);border-radius:50%;content:"";pointer-events:none}
    .register-page:before{top:-150px;left:-125px;box-shadow:0 0 0 18px rgba(213,163,59,.05),0 0 0 38px rgba(213,163,59,.04)}
    .register-page:after{right:-170px;bottom:-170px;box-shadow:0 0 0 20px rgba(16,43,70,.035),0 0 0 42px rgba(16,43,70,.025)}
    .register-shell{display:grid;grid-template-columns:minmax(0,.92fr) minmax(470px,1.08fr);width:min(1160px,100%);min-height:760px;margin:0 auto;overflow:hidden;border:1px solid rgba(16,43,70,.08);border-radius:26px;background:#fff;box-shadow:0 28px 80px rgba(16,43,70,.14)}
    .register-heritage{position:relative;display:flex;min-height:760px;flex-direction:column;justify-content:space-between;overflow:hidden;padding:clamp(34px,4vw,56px);color:#fff;background-color:#102b46;background-image:linear-gradient(180deg,rgba(8,27,45,.8) 0%,rgba(8,27,45,.55) 45%,rgba(8,27,45,.93) 100%),var(--register-hero-image);background-position:center;background-size:cover}
    .register-heritage:before{position:absolute;inset:16px;border:1px solid rgba(213,163,59,.55);border-radius:19px;content:"";pointer-events:none}
    .register-heritage:after{position:absolute;top:-95px;right:-115px;width:330px;height:330px;border:1px solid rgba(213,163,59,.72);border-radius:50%;box-shadow:0 0 0 18px rgba(213,163,59,.08),0 0 0 38px rgba(213,163,59,.06);content:"";pointer-events:none}
    .register-heritage-content,.register-heritage-products,.register-heritage-credit{position:relative;z-index:1}
    .register-heritage-kicker{display:inline-flex;align-items:center;gap:9px;color:#f1d38c;font-size:10px;font-weight:700;letter-spacing:.13em;text-transform:uppercase}
    .register-heritage h1{margin:24px 0 31px;color:#fff;font-size:clamp(21px,2vw,26px);font-weight:700;letter-spacing:-.03em}
    .register-heritage h1 span{color:#e5b64e}
    .register-heritage h2{margin:0 0 16px;color:#fff;font-size:clamp(32px,3.5vw,45px);line-height:1.15;letter-spacing:-.045em}
    .register-heritage-content>p{max-width:380px;margin:0;color:rgba(255,255,255,.84);font-size:14px;line-height:1.8}
    .register-heritage-products{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:30px}
    .register-heritage-products figure{position:relative;height:130px;margin:0;overflow:hidden;border:1px solid rgba(255,255,255,.34);border-radius:13px;background:#173650;box-shadow:0 10px 24px rgba(0,0,0,.2)}
    .register-heritage-products img{width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
    .register-heritage-products figure:hover img{transform:scale(1.05)}
    .register-heritage-products figure:after{position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(5,20,34,.88));content:""}
    .register-heritage-products figcaption{position:absolute;z-index:1;right:9px;bottom:9px;left:9px;color:#fff;font-size:10px;font-weight:700}
    .register-heritage-products figcaption i{margin-right:4px;color:#e5b64e}
    .register-heritage-credit{margin-top:17px;color:rgba(255,255,255,.72);font-size:10px;letter-spacing:.06em}
    .register-heritage-credit i{margin-right:5px;color:#e5b64e}
    .register-form-panel{position:relative;display:grid;place-items:center;overflow:hidden;padding:42px clamp(36px,5vw,68px);background:#fff}
    .register-form-inner{position:relative;z-index:1;width:min(100%,440px)}
    .register-form-kicker{display:block;margin-bottom:8px;color:#a87918;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
    .register-form-inner>h2{margin:0;color:#102b46;font-size:clamp(29px,3vw,36px);letter-spacing:-.045em}
    .register-form-description{margin:8px 0 22px;color:#71808d;font-size:12px;line-height:1.7}
    .register-form{display:grid;grid-template-columns:1fr 1fr;column-gap:14px;row-gap:8px}
    .register-field-label,.register-role-field legend{grid-column:1/-1;margin:0;color:#18344c;font-size:10px;font-weight:700}
    .register-field-label span{margin-left:5px;color:#89959b;font-size:9px;font-weight:500}
    .register-input-wrap{display:flex;grid-column:1/-1;height:43px;align-items:center;gap:10px;padding:0 12px;border:1px solid #e2e4e2;border-radius:9px;background:#fff;transition:border-color .2s ease,box-shadow .2s ease}
    .register-input-wrap:focus-within{border-color:#d5a33b;box-shadow:0 0 0 4px rgba(213,163,59,.13)}
    .register-input-wrap>i{color:#9aa3a8;font-size:14px}
    .register-input-wrap input{width:100%;height:100%;padding:0;border:0;outline:0;background:transparent;color:#17324a;font-family:inherit;font-size:11px}
    .register-input-wrap input::placeholder{color:#a7afb3}
    .register-password-toggle{display:grid;width:30px;height:30px;flex:none;place-items:center;border:0;border-radius:7px;background:transparent;color:#71808d}
    .register-password-toggle:hover{background:#f8f3e9;color:#102b46}
    .register-password-toggle:focus-visible,.register-submit:focus-visible,.register-login a:focus-visible{outline:3px solid rgba(213,163,59,.55);outline-offset:3px}
    .register-role-field{grid-column:1/-1;min-width:0;margin:3px 0 2px;padding:0;border:0}
    .register-role-field legend{float:none;width:auto;margin-bottom:8px}
    .register-role-options{display:grid;grid-template-columns:1fr 1fr;gap:10px}
    .register-role-card{position:relative;display:flex;min-height:64px;align-items:center;gap:10px;padding:9px 10px;border:1px solid #e2e4e2;border-radius:10px;background:#fff;cursor:pointer;transition:border-color .2s ease,background .2s ease,box-shadow .2s ease}
    .register-role-card:has(input:checked){border-color:#d5a33b;background:#fffcf4;box-shadow:0 0 0 2px rgba(213,163,59,.1)}
    .register-role-card input{position:absolute;width:1px;height:1px;opacity:0}
    .register-role-card:focus-within{outline:3px solid rgba(213,163,59,.35);outline-offset:2px}
    .register-role-icon{display:grid;width:34px;height:34px;flex:none;place-items:center;border-radius:9px;background:#f8f3e9;color:#a87918;font-size:16px}
    .register-role-copy{display:grid;gap:3px}
    .register-role-copy b{color:#17324a;font-size:10px}
    .register-role-copy small{color:#829098;font-size:8px}
    .register-role-check{position:absolute;top:7px;right:7px;color:#b78420;font-size:11px;opacity:0;transform:scale(.8);transition:opacity .2s ease,transform .2s ease}
    .register-role-card:has(input:checked) .register-role-check{opacity:1;transform:scale(1)}
    .register-submit{display:flex;grid-column:1/-1;height:47px;align-items:center;justify-content:center;gap:10px;margin-top:8px;border:1px solid var(--color-action);border-radius:9px;background:var(--color-action);color:var(--color-primary);font-family:inherit;font-size:12px;font-weight:800;transition:background .2s ease,transform .2s ease,box-shadow .2s ease}
    .register-submit i{color:var(--color-primary);font-size:15px;transition:transform .2s ease}
    .register-submit:hover{transform:translateY(-1px);background:var(--color-action-hover);border-color:var(--color-action-hover);color:var(--color-primary);box-shadow:0 9px 20px rgba(16,43,70,.18)}
    .register-submit:hover i{transform:translateX(3px)}
    .register-login{margin:17px 0 0;text-align:center;color:#71808d;font-size:10px}
    .register-login a{color:#102b46;font-weight:800;text-decoration:underline;text-decoration-color:rgba(213,163,59,.7);text-underline-offset:3px}
    .register-corner-ornament{position:absolute;right:-70px;bottom:-90px;width:190px;height:190px;border:1px solid rgba(213,163,59,.3);border-radius:50%;box-shadow:0 0 0 14px rgba(213,163,59,.05),0 0 0 30px rgba(213,163,59,.035)}
    @media(max-width:980px){.register-shell{grid-template-columns:minmax(0,.85fr) minmax(440px,1.15fr)}.register-heritage{padding:35px 28px}.register-heritage h2{font-size:34px}.register-heritage-products figure{height:105px}.register-form-panel{padding:36px 34px}}
    @media(max-width:760px){.register-page{padding:20px 14px 30px}.register-shell{grid-template-columns:1fr;max-width:560px;min-height:0;border-radius:21px}.register-heritage{min-height:0;padding:34px 30px 24px}.register-heritage:before{inset:11px;border-radius:15px}.register-heritage:after{top:-175px;right:-140px}.register-heritage h1{margin:16px 0 20px}.register-heritage h2{font-size:33px}.register-heritage-content>p{font-size:12px}.register-heritage-products{margin-top:22px}.register-heritage-products figure{height:95px}.register-heritage-credit{margin-top:13px}.register-form-panel{padding:32px 30px 38px}.register-form-description{margin-bottom:18px}}
    @media(max-width:420px){.register-heritage{padding-right:23px;padding-left:23px}.register-form-panel{padding-right:22px;padding-left:22px}.register-role-options{gap:7px}.register-role-card{gap:7px;padding:8px 7px}.register-role-icon{width:30px;height:30px}.register-role-copy b{font-size:9px}.register-role-copy small{font-size:7px}}
    @media(prefers-reduced-motion:reduce){.register-heritage-products img,.register-input-wrap,.register-role-card,.register-role-check,.register-submit,.register-submit i{transition:none}}
</style>
@endpush
@push('styles')
<style>
    html[data-theme=dark] .register-page{background-color:var(--color-background)}
    html[data-theme=dark] .register-shell,
    html[data-theme=dark] .register-form-panel{border-color:var(--border);background:var(--surface)}
    html[data-theme=dark] .register-form-inner>h2,
    html[data-theme=dark] .register-field-label,
    html[data-theme=dark] .register-role-field legend,
    html[data-theme=dark] .register-role-copy b,
    html[data-theme=dark] .register-login a{color:var(--text-primary)}
    html[data-theme=dark] .register-form-kicker{color:var(--text-accent)}
    html[data-theme=dark] .register-form-description,
    html[data-theme=dark] .register-field-label span,
    html[data-theme=dark] .register-role-copy small,
    html[data-theme=dark] .register-login{color:var(--text-secondary)}
    html[data-theme=dark] .register-input-wrap,
    html[data-theme=dark] .register-role-card{border-color:var(--border);background:var(--surface-raised)}
    html[data-theme=dark] .register-input-wrap input{color:var(--text-primary)}
    html[data-theme=dark] .register-input-wrap input::placeholder{color:var(--text-placeholder)}
    html[data-theme=dark] .register-role-card:has(input:checked){border-color:var(--gold);background:var(--active-surface)}
    html[data-theme=dark] .register-role-icon{background:var(--surface-active);color:var(--text-accent)}
    html[data-theme=dark] .register-password-toggle{color:var(--text-secondary)}
    html[data-theme=dark] .register-password-toggle:hover{background:var(--surface-active);color:var(--text-primary)}
</style>
@endpush
@push('scripts')
<script>
    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const password = document.getElementById(toggle.dataset.passwordToggle);
            const isVisible = password.type === 'text';
            password.type = isVisible ? 'password' : 'text';
            toggle.setAttribute('aria-pressed', String(!isVisible));
            toggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
            toggle.innerHTML = `<i class="bi ${isVisible ? 'bi-eye' : 'bi-eye-slash'}" aria-hidden="true"></i>`;
        });
    });
</script>
@endpush
