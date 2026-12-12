@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<section class="login-page">
    <div class="login-shell">
        <aside class="login-heritage" style="--login-hero-image: url('{{ asset('images/busana-adat-aceh.jpg') }}')">
            <div class="login-heritage-content">
                <span class="login-heritage-kicker"><i class="bi bi-stars"></i> Cerita dari tanah Pidie</span>
                <h1>Warung Digital <span>Pidie</span></h1>
                <h2>Bangga Produk Lokal,<br>Bangga Pidie</h2>
                <p>Dukung UMKM, lestarikan budaya, majukan ekonomi daerah.</p>
            </div>
            <div class="login-heritage-products" aria-label="Produk unggulan Pidie">
                <figure>
                    <img src="{{ asset('images/apam-pidie.jpg') }}" alt="Apam Pidie, kuliner tradisional khas Pidie">
                    <figcaption><i class="bi bi-heart-fill"></i> Apam Pidie</figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/kupiah-meukeutop.jpg') }}" alt="Kupiah Meukeutop, warisan budaya Pidie">
                    <figcaption><i class="bi bi-stars"></i> Kupiah Meukeutop</figcaption>
                </figure>
            </div>
            <span class="login-heritage-credit"><i class="bi bi-geo-alt-fill"></i> Kabupaten Pidie, Aceh</span>
        </aside>

        <div class="login-form-panel">
            <div class="login-form-inner">
                <a class="login-brand" href="{{ route('home') }}" aria-label="Warung Digital Pidie, Beranda">
                    <img src="{{ asset('images/logo-aceh-pidie.jpg') }}" alt="Logo Warung Digital Pidie">
                    <span>WARUNG DIGITAL <b>PIDIE</b></span>
                </a>
                <span class="login-form-kicker">Selamat datang kembali</span>
                <h2>Masuk ke Akun</h2>
                <p class="login-form-description">Lanjutkan perjalanan belanja produk lokal khas Pidie bersama kami.</p>

                <div class="login-path-options" role="tablist" aria-label="Pilih jalur masuk">
                    <button class="login-path-option is-active" id="login-path-buyer" type="button" role="tab" aria-selected="true" aria-controls="login-path-description" data-login-path="buyer">
                        <i class="bi bi-bag-heart" aria-hidden="true"></i>
                        <span>Pembeli</span>
                    </button>
                    <button class="login-path-option" id="login-path-seller" type="button" role="tab" aria-selected="false" aria-controls="login-path-description" data-login-path="seller" tabindex="-1">
                        <i class="bi bi-shop" aria-hidden="true"></i>
                        <span>Penjual</span>
                    </button>
                </div>
                <p class="login-path-description" id="login-path-description" role="tabpanel" aria-live="polite" aria-labelledby="login-path-buyer">
                    Masuk dengan akun pembeli untuk melanjutkan belanja produk lokal. Jenis akun dikenali otomatis setelah masuk.
                </p>

                <form action="{{ route('login.submit') }}" method="POST" class="login-form">
                    @csrf
                    <label for="login-email">Email</label>
                    <div class="login-input-wrap">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email" autofocus>
                    </div>

                    <div class="login-password-heading">
                        <label for="login-password">Kata sandi</label>
                        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    </div>
                    <div class="login-input-wrap">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input id="login-password" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password">
                        <button class="login-password-toggle" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" data-password-toggle>
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="login-options">
                        <label class="login-remember"><input type="checkbox" name="remember" value="1"> <span>Ingat saya</span></label>
                    </div>
                    <button class="login-submit" type="submit">Masuk <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                </form>

                <p class="login-register">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
                <div class="login-form-note"><i class="bi bi-shield-check" aria-hidden="true"></i> Belanja lokal dengan nyaman dan aman</div>
            </div>
            <span class="login-corner-ornament" aria-hidden="true"></span>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .login-page{position:relative;isolation:isolate;overflow:hidden;padding:clamp(28px,5vw,68px) 24px;background-color:#f8f3e9;background-image:radial-gradient(circle at 8% 18%,rgba(213,163,59,.11) 0 2px,transparent 2.5px),radial-gradient(circle at 93% 82%,rgba(16,43,70,.07) 0 2px,transparent 2.5px);background-size:27px 27px,31px 31px}
    .login-page:before,.login-page:after{position:absolute;z-index:-1;width:260px;height:260px;border:1px solid rgba(213,163,59,.32);border-radius:50%;content:"";pointer-events:none}
    .login-page:before{top:-150px;left:-125px;box-shadow:0 0 0 18px rgba(213,163,59,.05),0 0 0 38px rgba(213,163,59,.04)}
    .login-page:after{right:-170px;bottom:-170px;box-shadow:0 0 0 20px rgba(16,43,70,.035),0 0 0 42px rgba(16,43,70,.025)}
    .login-shell{display:grid;grid-template-columns:minmax(0,1.02fr) minmax(390px,.98fr);width:min(1120px,100%);min-height:620px;margin:0 auto;overflow:hidden;border:1px solid rgba(16,43,70,.08);border-radius:28px;background:#fff;box-shadow:0 28px 80px rgba(16,43,70,.14)}
    .login-heritage{position:relative;display:flex;min-height:620px;flex-direction:column;justify-content:space-between;overflow:hidden;padding:clamp(34px,5vw,64px);color:#fff;background-color:#102b46;background-image:linear-gradient(180deg,rgba(8,27,45,.8) 0%,rgba(8,27,45,.57) 45%,rgba(8,27,45,.93) 100%),var(--login-hero-image);background-position:center;background-size:cover}
    .login-heritage:before{position:absolute;inset:18px;border:1px solid rgba(213,163,59,.55);border-radius:20px;content:"";pointer-events:none}
    .login-heritage:after{position:absolute;top:-85px;right:-110px;width:340px;height:340px;border:1px solid rgba(213,163,59,.75);border-radius:50%;box-shadow:0 0 0 18px rgba(213,163,59,.08),0 0 0 38px rgba(213,163,59,.06);content:"";pointer-events:none}
    .login-heritage-content,.login-heritage-products,.login-heritage-credit{position:relative;z-index:1}
    .login-heritage-kicker{display:inline-flex;align-items:center;gap:9px;color:#f1d38c;font-size:11px;font-weight:700;letter-spacing:.13em;text-transform:uppercase}
    .login-heritage-kicker i{font-size:15px}
    .login-heritage h1{margin:28px 0 34px;color:#fff;font-size:clamp(21px,2.1vw,27px);font-weight:700;letter-spacing:-.03em}
    .login-heritage h1 span{color:#e5b64e}
    .login-heritage h2{margin:0 0 17px;color:#fff;font-size:clamp(34px,4vw,49px);line-height:1.13;letter-spacing:-.045em}
    .login-heritage-content>p{max-width:390px;margin:0;color:rgba(255,255,255,.82);font-size:15px;line-height:1.8}
    .login-heritage-products{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:38px}
    .login-heritage-products figure{position:relative;height:138px;margin:0;overflow:hidden;border:1px solid rgba(255,255,255,.34);border-radius:14px;background:#173650;box-shadow:0 10px 24px rgba(0,0,0,.2)}
    .login-heritage-products img{width:100%;height:100%;object-fit:cover;transition:transform .45s ease}
    .login-heritage-products figure:hover img{transform:scale(1.05)}
    .login-heritage-products figure:after{position:absolute;inset:35% 0 0;background:linear-gradient(transparent,rgba(5,20,34,.88));content:""}
    .login-heritage-products figcaption{position:absolute;z-index:1;right:11px;bottom:10px;left:11px;color:#fff;font-size:11px;font-weight:700}
    .login-heritage-products figcaption i{margin-right:5px;color:#e5b64e}
    .login-heritage-credit{margin-top:20px;color:rgba(255,255,255,.72);font-size:10px;letter-spacing:.06em}
    .login-heritage-credit i{margin-right:5px;color:#e5b64e}
    .login-form-panel{position:relative;display:grid;place-items:center;overflow:hidden;padding:58px clamp(32px,5vw,70px);background:#fff}
    .login-form-inner{position:relative;z-index:1;width:min(100%,390px)}
    .login-brand{display:inline-flex;align-items:center;gap:11px;margin-bottom:50px;color:#102b46;font-size:11px;font-weight:800;letter-spacing:.08em}
    .login-brand img{width:52px;height:52px;object-fit:contain}
    .login-brand b{color:#b3162a}
    .login-form-kicker{display:block;margin-bottom:9px;color:#a87918;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase}
    .login-form-inner h2{margin:0;color:#102b46;font-size:clamp(30px,3vw,37px);letter-spacing:-.045em}
    .login-form-description{margin:11px 0 30px;color:#71808d;font-size:13px;line-height:1.75}
    .login-path-options{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:-10px 0 10px;padding:5px;border:1px solid #e8ebee;border-radius:12px;background:#f8f9fb}
    .login-path-option{display:flex;min-width:0;min-height:46px;align-items:center;justify-content:center;gap:8px;padding:9px 12px;border:1px solid transparent;border-radius:9px;background:transparent;color:#526170;font:700 12px 'DM Sans',sans-serif;cursor:pointer;transition:background .15s ease,border-color .15s ease,color .15s ease,box-shadow .15s ease}
    .login-path-option i{color:#a7822f;font-size:15px}
    .login-path-option:hover{background:#fff;color:#102b46}
    .login-path-option.is-active{border-color:#e8d8ae;background:#fff;color:#102b46;box-shadow:0 3px 9px rgba(16,43,70,.07)}
    .login-path-option:focus-visible{outline:3px solid rgba(213,163,59,.55);outline-offset:2px}
    .login-path-option.is-active i{color:#102b46}
    .login-path-description{min-height:34px;margin:0 0 17px;color:#71808d;font-size:10px;line-height:1.6}
    .login-form{display:grid;gap:10px}
    .login-form>label,.login-password-heading label{margin:0;color:#18344c;font-size:11px;font-weight:700}
    .login-input-wrap{display:flex;height:50px;align-items:center;gap:11px;padding:0 14px;border:1px solid #e2e4e2;border-radius:10px;background:#fff;transition:border-color .2s ease,box-shadow .2s ease}
    .login-input-wrap:focus-within{border-color:#d5a33b;box-shadow:0 0 0 4px rgba(213,163,59,.13)}
    .login-input-wrap>i{color:#9aa3a8;font-size:16px}
    .login-input-wrap input{width:100%;height:100%;padding:0;border:0;outline:0;background:transparent;color:#17324a;font-family:inherit;font-size:12px}
    .login-input-wrap input::placeholder{color:#a7afb3}
    .login-password-heading{display:flex;justify-content:space-between;margin-top:9px}
    .login-password-toggle{display:grid;width:34px;height:34px;flex:none;place-items:center;border:0;border-radius:7px;background:transparent;color:#71808d}
    .login-password-toggle:hover{background:#f8f3e9;color:#102b46}
    .login-password-toggle:focus-visible,.login-submit:focus-visible,.login-register a:focus-visible{outline:3px solid rgba(213,163,59,.55);outline-offset:3px}
    .login-options{display:flex;justify-content:space-between;align-items:center;margin:5px 0 8px}
    .login-remember{display:inline-flex;align-items:center;gap:8px;color:#667681;font-size:11px}
    .login-remember input{width:15px;height:15px;margin:0;accent-color:#102b46}
    .login-submit{display:flex;height:51px;align-items:center;justify-content:center;gap:11px;border:1px solid var(--color-action);border-radius:10px;background:var(--color-action);color:var(--color-primary);font-family:inherit;font-size:13px;font-weight:800;transition:background .2s ease,transform .2s ease,box-shadow .2s ease}
    .login-submit i{color:var(--color-primary);font-size:16px;transition:transform .2s ease}
    .login-submit:hover{transform:translateY(-1px);background:var(--color-action-hover);border-color:var(--color-action-hover);color:var(--color-primary);box-shadow:0 9px 20px rgba(16,43,70,.18)}
    .login-submit:hover i{transform:translateX(3px)}
    .login-register{margin:25px 0 0;text-align:center;color:#71808d;font-size:11px}
    .login-register a{color:#102b46;font-weight:800;text-decoration:underline;text-decoration-color:rgba(213,163,59,.7);text-underline-offset:3px}
    .login-form-note{display:flex;align-items:center;justify-content:center;gap:7px;margin-top:35px;color:#8b969b;font-size:10px}
    .login-form-note i{color:#b78420;font-size:14px}
    .login-corner-ornament{position:absolute;right:-64px;bottom:-90px;width:190px;height:190px;border:1px solid rgba(213,163,59,.32);border-radius:50%;box-shadow:0 0 0 14px rgba(213,163,59,.055),0 0 0 30px rgba(213,163,59,.04)}
    @media(max-width:900px){.login-shell{grid-template-columns:minmax(0,.95fr) minmax(360px,1.05fr);min-height:570px}.login-heritage{min-height:570px;padding:38px 30px}.login-heritage h2{font-size:36px}.login-heritage-products figure{height:112px}.login-form-panel{padding:42px 32px}.login-brand{margin-bottom:38px}}
    @media(max-width:680px){.login-page{padding:22px 14px 32px}.login-shell{grid-template-columns:1fr;max-width:500px;border-radius:22px}.login-heritage{min-height:0;padding:36px 30px 26px}.login-heritage:before{inset:12px;border-radius:15px}.login-heritage:after{top:-170px;right:-135px}.login-heritage h1{margin:17px 0 22px;font-size:21px}.login-heritage h2{font-size:34px}.login-heritage-content>p{font-size:13px}.login-heritage-products{gap:10px;margin-top:24px}.login-heritage-products figure{height:105px}.login-heritage-credit{margin-top:14px}.login-form-panel{padding:34px 30px 40px}.login-brand{margin-bottom:28px}.login-form-note{margin-top:27px}}
    @media(max-width:380px){.login-heritage{padding-right:24px;padding-left:24px}.login-heritage-products figure{height:90px}.login-heritage-products figcaption{font-size:10px}.login-form-panel{padding-right:24px;padding-left:24px}}
    @media(max-width:380px){.login-path-options{gap:5px;padding:4px}.login-path-option{gap:6px;padding:8px;font-size:11px}.login-path-description{font-size:9px}}
    @media(prefers-reduced-motion:reduce){.login-heritage-products img,.login-input-wrap,.login-submit,.login-submit i,.login-path-option{transition:none}}
</style>
@endpush
@push('styles')
<style>
    html[data-theme=dark] .login-page{background-color:var(--color-background)}
    html[data-theme=dark] .login-shell,
    html[data-theme=dark] .login-form-panel{border-color:var(--border);background:var(--surface)}
    html[data-theme=dark] .login-brand,
    html[data-theme=dark] .login-form-inner h2,
    html[data-theme=dark] .login-form>label,
    html[data-theme=dark] .login-password-heading label,
    html[data-theme=dark] .login-path-option:hover,
    html[data-theme=dark] .login-path-option.is-active,
    html[data-theme=dark] .login-register a{color:var(--text-primary)}
    html[data-theme=dark] .login-form-kicker{color:var(--text-accent)}
    html[data-theme=dark] .login-form-description,
    html[data-theme=dark] .login-path-description,
    html[data-theme=dark] .login-register,
    html[data-theme=dark] .login-form-note,
    html[data-theme=dark] .login-remember{color:var(--text-secondary)}
    html[data-theme=dark] .login-path-options{border-color:var(--border);background:var(--color-surface-muted)}
    html[data-theme=dark] .login-path-option{color:var(--text-secondary)}
    html[data-theme=dark] .login-path-option:hover,
    html[data-theme=dark] .login-path-option.is-active{border-color:var(--border);background:var(--surface-active)}
    html[data-theme=dark] .login-input-wrap{border-color:var(--border);background:var(--surface-raised)}
    html[data-theme=dark] .login-input-wrap input{color:var(--text-primary)}
    html[data-theme=dark] .login-input-wrap input::placeholder{color:var(--text-placeholder)}
    html[data-theme=dark] .login-password-toggle{color:var(--text-secondary)}
    html[data-theme=dark] .login-password-toggle:hover{background:var(--surface-active);color:var(--text-primary)}
</style>
@endpush
@push('scripts')
<script>
    const loginPathOptions = Array.from(document.querySelectorAll('[data-login-path]'));
    const loginPathDescription = document.getElementById('login-path-description');
    const loginPathMessages = {
        buyer: 'Masuk dengan akun pembeli untuk melanjutkan belanja produk lokal. Jenis akun dikenali otomatis setelah masuk.',
        seller: 'Masuk dengan akun penjual untuk mengelola toko dan pesanan. Jenis akun dikenali otomatis setelah masuk.',
    };

    loginPathOptions.forEach((option, index) => {
        option.addEventListener('click', () => {
            loginPathOptions.forEach((item) => {
                const isSelected = item === option;
                item.classList.toggle('is-active', isSelected);
                item.setAttribute('aria-selected', String(isSelected));
                item.tabIndex = isSelected ? 0 : -1;
            });
            loginPathDescription.textContent = loginPathMessages[option.dataset.loginPath];
            loginPathDescription.setAttribute('aria-labelledby', option.id);
        });
        option.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
            event.preventDefault();
            const nextIndex = (index + (event.key === 'ArrowRight' ? 1 : -1) + loginPathOptions.length) % loginPathOptions.length;
            loginPathOptions[nextIndex].focus();
            loginPathOptions[nextIndex].click();
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const password = document.getElementById('login-password');
            const isVisible = password.type === 'text';
            password.type = isVisible ? 'password' : 'text';
            toggle.setAttribute('aria-pressed', String(!isVisible));
            toggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
            toggle.innerHTML = `<i class="bi ${isVisible ? 'bi-eye' : 'bi-eye-slash'}" aria-hidden="true"></i>`;
        });
    });
</script>
@endpush
