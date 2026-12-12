@extends('layouts.app')
@section('title', 'Belanja Produk Asli Anak Bangsa')
@push('styles')
<style>
    #intro{position:fixed;z-index:3000;inset:0;display:grid;overflow:hidden;place-items:center;background:#faf6ee;color:#12274d;opacity:1;transition:opacity .8s ease}
    #intro[hidden]{display:none}
    #intro.is-fading{opacity:0;pointer-events:none}
    .intro-content{display:flex;width:min(520px,calc(100vw - 32px));flex-direction:column;align-items:center;gap:12px;text-align:center;transition:opacity .7s ease,filter .7s ease,transform .7s ease}
    .intro-content.is-leaving{opacity:0;filter:blur(4px);transform:translateY(-8px)}
    .intro-greeting{margin:0;color:#b3162a;font-family:"DM Sans",sans-serif;font-size:12px;font-weight:700;letter-spacing:.2em;text-transform:uppercase}
    .intro-logo{width:52px;height:52px;margin:2px 0;padding:3px;border:1px solid #c9a24b;border-radius:50%;background:#fff;object-fit:contain}
    .intro-title{margin:0;color:#12274d;font-family:"Playfair Display",Georgia,serif;font-size:clamp(25px,4vw,34px);font-weight:700;line-height:1.12}
    .intro-title span{color:#b3162a}
    .intro-tagline{margin:0;color:#80601d;font-family:"DM Sans",sans-serif;font-size:12px;font-weight:600;letter-spacing:.06em}
    .intro-market{display:block;width:clamp(230px,48vw,340px);height:clamp(180px,32vh,250px);overflow:visible;cursor:pointer;touch-action:pan-y}
    .market-line{fill:none;stroke:#12274d;stroke-linecap:round;stroke-linejoin:round;stroke-width:3}
    .market-gold{fill:#c9a24b;stroke:#a7833c;stroke-linejoin:round;stroke-width:2}
    .market-cream{fill:#faf6ee;stroke:#12274d;stroke-width:2.5}
    .market-window{fill:#e9dfc9;stroke:#12274d;stroke-width:2.5}
    .market-product{fill:#fff;stroke:#d9c99f;stroke-width:1.5}
    .market-product-accent{fill:#b3162a}
    .market-card{transform-box:fill-box;transform-origin:center;animation:market-float 3.2s ease-in-out infinite}
    .market-card-two{animation-delay:-1.1s}
    .market-card-three{animation-delay:-2.2s}
    .market-awning{transform-box:fill-box;transform-origin:center;animation:market-awning 3.2s ease-in-out infinite}
    @keyframes market-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
    @keyframes market-awning{0%,100%{transform:translateY(0)}50%{transform:translateY(-2px)}}
    .intro-enter{min-width:180px;min-height:50px;margin-top:3px;padding:12px 26px;border:1px solid #a7833c;border-radius:999px;background:#c9a24b;color:#12274d;font-family:"DM Sans",sans-serif;font-size:15px;font-weight:800;cursor:pointer;transition:background .2s ease}
    .intro-enter:hover{background:#e8c872}
    .intro-enter:focus-visible,.intro-skip:focus-visible{outline:3px solid #12274d;outline-offset:3px}
    .intro-hint{margin:0;color:#3e4651;font-family:"DM Sans",sans-serif;font-size:12px;font-weight:500}
    .intro-skip{position:absolute;z-index:5;top:18px;right:18px;min-width:48px;min-height:48px;padding:8px 14px;border:1px solid #c9a24b;border-radius:999px;background:transparent;color:#12274d;font-family:"DM Sans",sans-serif;font-size:13px;font-weight:700;cursor:pointer}
    html.intro-lock,body.intro-lock{overflow:hidden}
    body.intro-home-active main{transform:scale(1.02);transform-origin:center top;transition:none}
    body.intro-home-opening main{transform:scale(1);transition:transform 2.6s cubic-bezier(.22,.61,.2,1)}
    .intro-svg-defs{position:absolute;width:0;height:0;overflow:hidden}
    @media(max-width:639px){
        .intro-content{gap:10px}
        .intro-logo{width:46px;height:46px}
        .intro-market{width:min(78vw,320px);height:min(30vh,230px)}
    }
    @media(max-height:639px){
        .intro-logo,.intro-hint{display:none}
        .intro-content{gap:5px}
        .intro-greeting{font-size:11px}
        .intro-title{font-size:clamp(22px,5vh,30px)}
        .intro-enter{min-height:48px}
    }
    @media(max-height:400px){
        .intro-content{gap:4px}
        .intro-greeting,.intro-tagline{font-size:10px}
        .intro-title{font-size:22px}
        .intro-market{width:min(58vw,200px);height:clamp(95px,38vh,125px)}
        .intro-enter{margin-top:0}
    }
    @media(prefers-reduced-motion:reduce){
        .market-card,.market-awning{animation:none!important}
        #intro.is-fading{transition:opacity .3s ease}
        body.intro-home-active main,body.intro-home-opening main{transform:none;transition:none}
    }
    :root{
        --hero-night:#0b1c38;
        --hero-deep:#12274d;
        --hero-mid:#18345f;
        --hero-horizon:#214474;
        --hero-gold:#c9a24b;
        --hero-amber:#a7833c;
        --hero-cream:#fff;
    }
    .hero-section{
        position:relative;
        isolation:isolate;
        overflow:hidden;
        background:
            radial-gradient(circle at 80% 50%,rgba(201,162,75,.3) 0%,rgba(167,131,60,.14) 30%,transparent 60%),
            radial-gradient(circle at 10% 0%,rgba(56,140,200,.25) 0%,transparent 45%),
            linear-gradient(115deg,var(--hero-night) 0%,var(--hero-deep) 40%,var(--hero-mid) 70%,var(--hero-horizon) 100%);
    }
    .hero-section:before{
        z-index:0;
        inset:0;
        opacity:.045;
        background-image:
            url("data:image/svg+xml,%3Csvg width='72' height='72' viewBox='0 0 72 72' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23F5B700' stroke-opacity='.8' stroke-width='1'%3E%3Cpath d='M36 5 51 20 36 35 21 20 36 5Zm0 32 15 15-15 15-15-15 15-15ZM5 36l15-15 15 15-15 15L5 36Zm32 0 15-15 15 15-15 15-15-15Z'/%3E%3Cpath d='m36 13 7 7-7 7-7-7 7-7Zm0 32 7 7-7 7-7-7 7-7Z'/%3E%3C/g%3E%3C/svg%3E"),
            url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.32'/%3E%3C/svg%3E");
        background-size:72px 72px,180px 180px;
        pointer-events:none;
    }
    .hero-section:after{
        position:absolute;
        z-index:0;
        right:0;
        bottom:0;
        left:0;
        height:64px;
        background:linear-gradient(to bottom,transparent,var(--hero-cream));
        content:"";
        pointer-events:none;
    }
    .hero-content,.hero-section>.container>.trust-strip{position:relative;z-index:1}
    .hero-copy h1{color:#fff;text-shadow:0 2px 24px rgba(0,0,0,.2)}
    .hero-copy h1 em{
        color:var(--hero-gold);
        background:linear-gradient(90deg,#dfc27e,#c9a24b,#a7833c);
        -webkit-background-clip:text;
        background-clip:text;
        -webkit-text-fill-color:transparent;
        filter:drop-shadow(0 3px 14px rgba(201,162,75,.16));
    }
    .hero-visual:before{
        position:absolute;
        z-index:0;
        inset:6% -10% 0;
        border-radius:50%;
        background:radial-gradient(ellipse,rgba(201,162,75,.25),rgba(167,131,60,.12) 38%,transparent 70%);
        content:"";
        filter:blur(16px);
        animation:hero-glow 8s ease-in-out infinite;
    }
    .hero-buttons .btn-gold{
        border:1px solid #d9b866;
        background:linear-gradient(110deg,#dfc27e 0%,#c9a24b 55%,#dfc27e 100%);
        background-size:200% 100%;
        color:#102d4b;
        box-shadow:0 10px 30px rgba(201,162,75,.32);
        transition:transform .25s ease,background-position .35s ease,box-shadow .25s ease;
    }
    .hero-buttons .btn-gold:hover,.hero-buttons .btn-gold:focus{
        transform:translateY(-2px);
        background-position:100% 0;
        box-shadow:0 14px 34px rgba(201,162,75,.4);
    }
    .hero-buttons .btn-outline-light{
        border-color:rgba(255,255,255,.65);
        background:rgba(255,255,255,.035);
        color:#fff;
        transition:transform .25s ease,background .25s ease,border-color .25s ease;
    }
    .hero-buttons .btn-outline-light:hover,.hero-buttons .btn-outline-light:focus{
        transform:translateY(-2px);
        border-color:rgba(255,255,255,.8);
        background:rgba(255,255,255,.12);
        color:#fff;
    }
    .hero-section>.container>.trust-strip{
        display:grid;
        grid-template-columns:repeat(4,minmax(0,1fr));
        gap:12px;
        border:1px solid rgba(255,255,255,.2);
        border-bottom:0;
        border-radius:12px 12px 0 0;
        padding-right:16px;
        padding-left:16px;
        background:rgba(7,26,51,.92);
        color:#fff;
        text-shadow:0 1px 2px rgba(0,0,0,.35);
    }
    .hero-section>.container>.trust-strip span{justify-self:start}
    .hero-section>.container>.trust-strip i{color:#c9a24b}
    @media(max-width:991px){
        .hero-section>.container>.trust-strip{grid-template-columns:repeat(2,minmax(0,1fr))}
    }
    @keyframes hero-glow{0%,100%{transform:scale(1);opacity:.82}50%{transform:scale(1.08);opacity:1}}
    @media(prefers-reduced-motion:reduce){.hero-visual:before{animation:none}}
    .hero-content{min-height:610px;grid-template-columns:1.04fr .96fr;gap:30px;padding:42px 0 30px}
    .hero-visual{height:540px}
    .hero-image-main{width:min(62%,310px);height:530px;top:50%;right:12%;transform:translateY(-50%);border:5px solid #fff;border-radius:175px 175px 22px 22px;background:#fff;box-shadow:0 24px 60px #06162545}
    .hero-image-main img{object-fit:cover;object-position:center;mask-image:none;-webkit-mask-image:none}
    .hero-image-main:after{display:none}
    .hero-note{z-index:2;top:16%;left:0;padding:12px 14px;box-shadow:0 12px 32px #06162528}
    .hero-stamp{z-index:2;right:2%;bottom:4%;width:92px;height:92px;border:4px solid #fff;box-shadow:0 10px 24px #06162545}
    .hero-stamp b{font-size:12px}
    .hero-stamp small{font-size:9px}
    .hero-culture-card{position:absolute;z-index:2;left:1%;bottom:10%;display:flex;align-items:center;gap:9px;padding:11px 14px;border:1px solid #ffffffa6;border-radius:10px;background:#fffffff0;color:var(--navy);box-shadow:0 12px 28px #06162524}
    .hero-culture-card>span{width:31px;height:31px;display:grid;place-items:center;border-radius:8px;background:#fff2cf;color:#a27a13}
    .hero-culture-card>span i{font-size:16px}
    .hero-culture-card b,.hero-culture-card small{display:block}
    .hero-culture-card b{font-size:10px}
    .hero-culture-card small{margin-top:3px;color:var(--muted);font-size:9px}
    @media(max-width:991px){
        .hero-content{min-height:0;grid-template-columns:1fr 1fr;gap:18px}
        .hero-visual{height:480px}
        .hero-image-main{width:min(65%,295px);height:470px;right:5%}
        .hero-note{left:-2%;top:13%}
        .hero-culture-card{left:-2%;bottom:8%}
    }
    @media(max-width:767px){
        .hero-content{grid-template-columns:1fr;gap:12px;padding:38px 0 22px}
        .hero-copy{max-width:620px}
        .hero-visual{height:390px;margin:0 auto;width:min(100%,520px)}
        .hero-image-main{width:215px;height:380px;right:calc(50% - 108px);top:0;transform:none;border-radius:125px 125px 18px 18px}
        .hero-note{top:12%;left:calc(50% - 205px)}
        .hero-culture-card{left:calc(50% - 202px);bottom:6%}
        .hero-stamp{right:calc(50% - 158px);bottom:4%;width:78px;height:78px}
        .hero-stamp b{font-size:10px}
        .hero-stamp small{font-size:8px}
    }
    @media(max-width:430px){
        .hero-content{padding-top:30px}
        .hero-copy h1{font-size:clamp(34px,9vw,37px)}
        .hero-description{font-size:12px;line-height:1.6}
        .hero-buttons{gap:8px;margin-top:18px}
        .hero-buttons .btn{padding:10px 12px;font-size:11px;white-space:nowrap}
        .hero-benefits{gap:8px;margin-top:20px;font-size:9px}
        .hero-benefits i{font-size:12px}
        .hero-visual{height:350px}
        .hero-image-main{width:190px;height:338px;right:calc(50% - 95px);border-radius:112px 112px 16px 16px}
        .hero-note{top:12%;left:8px;padding:9px}
        .hero-note .note-icon{width:28px;height:28px}
        .hero-note b{font-size:9px}
        .hero-note small{font-size:8px}
        .hero-culture-card{left:5px;bottom:3%;gap:7px;padding:8px 9px}
        .hero-culture-card b{font-size:9px}
        .hero-culture-card small{font-size:8px}
        .hero-stamp{right:2px;bottom:3%;width:70px;height:70px;border-width:3px}
    }
    .hero-image-main{
        padding:4px;
        border:0;
        background:linear-gradient(145deg,#dfc27e 0%,#c9a24b 48%,#a7833c 100%);
        box-shadow:0 30px 80px rgba(0,0,0,.45),0 0 120px rgba(201,162,75,.22);
    }
    .hero-image-main img{
        display:block;
        width:100%;
        height:100%;
        border-radius:inherit;
        object-fit:cover;
        object-position:center;
        -webkit-mask-image:none;
        mask-image:none;
    }
    .hero-note,.hero-culture-card{
        border:1px solid rgba(255,255,255,.25);
        background:rgba(255,255,255,.12);
        color:#fff;
        box-shadow:0 16px 40px rgba(0,0,0,.2);
        -webkit-backdrop-filter:blur(14px);
        backdrop-filter:blur(14px);
    }
    .hero-note b,.hero-culture-card b{color:#fff}
    .hero-note small,.hero-culture-card small{color:rgba(255,255,255,.72)}
    .hero-note .note-icon,.hero-culture-card>span{
        background:rgba(255,213,74,.19);
        color:#ffd85f;
    }
    @media(max-width:430px){
        .hero-image-main img{object-fit:cover}
    }
    .about-section{overflow:hidden;background:#f4f5f7}
    .about-heading{justify-content:center;margin-bottom:26px;text-align:center}
    .about-heading>div{max-width:650px}
    .about-heading h2{margin:8px 0;color:#173b5e;font-size:clamp(27px,3vw,36px)}
    .about-heading p{margin:0;color:#65717e;font-size:14px;line-height:1.7}
    .about-carousel{position:relative;isolation:isolate;overflow:hidden;border:1px solid rgba(255,255,255,.16);border-radius:28px;background:#173b5e;color:#fff;box-shadow:0 24px 60px rgba(16,45,75,.18)}
    .about-carousel:before,.about-carousel:after{position:absolute;z-index:-1;width:210px;height:210px;border:1px solid rgba(233,181,46,.2);border-radius:50%;content:"";pointer-events:none}
    .about-carousel:before{top:-142px;left:-74px}
    .about-carousel:after{right:-112px;bottom:-154px;width:300px;height:300px}
    .about-track{position:relative;height:510px;overflow:hidden}
    .about-slide{position:absolute;inset:0;display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);align-items:center;gap:clamp(28px,5vw,72px);padding:48px clamp(32px,5vw,76px) 82px;opacity:0;visibility:hidden;transform:translateX(26px);pointer-events:none;transition:opacity .55s ease,transform .55s ease,visibility 0s linear .55s}
    .about-slide.is-active{z-index:1;opacity:1;visibility:visible;transform:translateX(0);pointer-events:auto;transition-delay:0s}
    .about-slide-media{height:100%;min-height:340px;overflow:hidden;border:1px solid rgba(233,181,46,.7);border-radius:20px;background:#102b48;box-shadow:0 18px 42px rgba(5,20,36,.24)}
    .about-slide-media img{display:block;width:100%;height:100%;object-fit:cover}
    .about-slide-content{max-width:590px;padding:12px 0}
    .about-slide-kicker{display:flex;align-items:center;gap:10px;color:#f1c84f;font-size:10px;font-weight:800;letter-spacing:.19em;text-transform:uppercase}
    .about-slide-kicker:before{width:28px;height:2px;background:#c83e3a;content:""}
    .about-slide h3{max-width:620px;margin:19px 0 16px;color:#fff;font-size:clamp(28px,3.2vw,45px);font-weight:800;letter-spacing:-.035em;line-height:1.12;text-transform:uppercase}
    .about-slide h3 em{color:#e9b52e;font-style:normal}
    .about-slide p{max-width:560px;margin:0;color:rgba(255,255,255,.88);font-size:clamp(14px,1.3vw,17px);line-height:1.75}
    .about-slide-support{display:flex;align-items:center;gap:11px;margin-top:24px;color:rgba(255,255,255,.84);font-size:12px;font-weight:700;letter-spacing:.025em}
    .about-slide-support i{display:grid;width:36px;height:36px;flex:none;place-items:center;border:1px solid rgba(233,181,46,.55);border-radius:50%;color:#e9b52e;font-size:16px}
    .about-carousel-controls{position:absolute;z-index:3;right:24px;bottom:20px;left:24px;display:flex;align-items:center;justify-content:space-between;pointer-events:none}
    .about-carousel-controls button{display:grid;width:40px;height:40px;place-items:center;border:1px solid rgba(255,255,255,.55);border-radius:50%;background:rgba(255,255,255,.08);color:#fff;cursor:pointer;pointer-events:auto;transition:background .2s ease,border-color .2s ease,color .2s ease}
    .about-carousel-controls button:hover{border-color:#e9b52e;background:#e9b52e;color:#173b5e}
    .about-carousel-controls button:focus-visible,.about-carousel-indicators button:focus-visible{outline:3px solid #fff;outline-offset:4px}
    .about-carousel-indicators{position:absolute;z-index:4;right:74px;bottom:34px;left:74px;display:flex;justify-content:center;gap:12px}
    .about-carousel-indicators button{width:12px;height:12px;padding:0;border:1px solid rgba(255,255,255,.8);border-radius:50%;background:rgba(255,255,255,.42);cursor:pointer;transition:background .25s ease,border-color .25s ease,transform .25s ease}
    .about-carousel-indicators button[aria-pressed="true"]{border-color:#e9b52e;background:#e9b52e;transform:scale(1.15)}
    @media(max-width:991px){
        .about-track{height:460px}
        .about-slide{grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:28px;padding:34px 34px 78px}
        .about-slide-media{min-height:300px}
        .about-slide h3{font-size:clamp(25px,3.5vw,36px)}
    }
    @media(max-width:767px){
        .about-section{padding:52px 0}
        .about-carousel{border-radius:22px}
        .about-track{height:690px}
        .about-slide{grid-template-columns:minmax(0,1fr);grid-template-rows:250px minmax(0,1fr);align-content:start;gap:20px;padding:20px 20px 78px;transform:translateY(16px)}
        .about-slide.is-active{transform:translateY(0)}
        .about-slide-media{width:100%;min-height:0;border-radius:16px}
        .about-slide-content{padding:0 2px}
        .about-slide-kicker{font-size:9px}
        .about-slide h3{margin:12px 0;font-size:clamp(24px,7vw,32px)}
        .about-slide p{font-size:14px;line-height:1.65}
        .about-slide-support{margin-top:16px;font-size:11px}
        .about-carousel-controls{right:14px;bottom:14px;left:14px}
        .about-carousel-controls button{width:36px;height:36px}
        .about-carousel-indicators{right:58px;bottom:26px;left:58px}
    }
    @media(max-width:380px){
        .about-track{height:720px}
        .about-slide{grid-template-rows:225px minmax(0,1fr);gap:18px;padding-right:17px;padding-left:17px}
        .about-slide h3{font-size:24px}
    }
    @media(prefers-reduced-motion:reduce){.about-slide,.about-carousel-controls button,.about-carousel-indicators button{scroll-behavior:auto;transition:none}}
    .category-section{position:relative;isolation:isolate;overflow:hidden;background:#fff}
    .category-section:after{position:absolute;z-index:-1;top:42px;right:max(22px,calc((100vw - 1200px)/2));width:94px;height:112px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 64' fill='none' stroke='%23C9A14A' stroke-width='1'%3E%3Cpath d='M24 2 46 24 24 46 2 24 24 2Zm0 10 12 12-12 12-12-12 12-12Zm0 34v16M2 24h44'/%3E%3C/svg%3E");background-repeat:repeat;opacity:.16;content:"";pointer-events:none}
    .category-section .section-heading{align-items:end;margin-bottom:27px}
    .category-heading-kicker{display:flex;align-items:center;gap:10px;margin-bottom:9px;color:#a7833c;font-size:9px;font-weight:800;letter-spacing:.22em}
    .category-heading-kicker:before{width:28px;height:1px;background:#c9a14a;content:""}
    .category-section .section-heading h2{margin:0 0 7px;color:#0f2a4f;font-family:Georgia,"Times New Roman",serif;font-size:clamp(31px,3.8vw,43px);font-weight:700;letter-spacing:-.04em}
    .category-section .section-heading p{color:#535d68;font-size:13px}
    .category-section .text-link{position:relative;padding-bottom:5px;color:#0f2a4f;font-size:11px}
    .category-section .text-link:after{position:absolute;right:0;bottom:0;left:0;height:1px;background:#c9a14a;content:"";transform:scaleX(.45);transform-origin:left;transition:transform .25s ease}
    .category-section .text-link:hover:after{transform:scaleX(1)}
    .category-section .text-link i{color:#c9a14a;font-size:12px}
    .category-section{background:#fff}
    .category-section .section-heading h2{color:#12274d;font-family:"Playfair Display",Georgia,serif}
    .category-section .text-link{color:#12274d}
    .category-list{display:flex;gap:8px;overflow-x:auto;padding:20px 12px;border-radius:20px;background:#fff;box-shadow:0 3px 16px rgba(18,39,77,.045);scrollbar-width:none;overscroll-behavior-x:contain}
    .category-list::-webkit-scrollbar{display:none}
    .category-link{display:flex;min-width:0;flex:1 0 96px;flex-direction:column;align-items:center;gap:10px;padding:4px 5px 7px;border-radius:14px;color:#12274d;text-align:center;transition:color .2s ease}
    .category-icon{display:grid;width:64px;height:64px;flex:none;place-items:center;border:1px solid rgba(201,161,74,.28);border-radius:50%;background:linear-gradient(145deg,#fffaf0,#f6edda);color:#c9a14a;box-shadow:0 0 0 0 #fff;transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease}
    .category-icon i{font-size:25px;line-height:1}
    .category-icon svg{width:26px;height:26px;fill:none;stroke:currentColor;stroke-linecap:round;stroke-linejoin:round;stroke-width:1.8}
    .category-label{max-width:100%;font-size:14px;font-weight:600;line-height:1.35}
    .category-link:hover .category-icon,.category-link:focus-visible .category-icon{transform:translateY(-3px);border-color:#c9a14a;box-shadow:0 8px 18px rgba(15,42,79,.12)}
    .category-link[aria-current="page"] .category-icon,.category-link.is-selected .category-icon{border-color:#c9a14a;box-shadow:0 0 0 4px #fff,0 6px 18px rgba(15,42,79,.18)}
    .category-link:focus-visible{outline:2px solid #c9a24b;outline-offset:3px}
    @media(max-width:767px){
        .category-section .section-heading{align-items:flex-start}
        .category-list{gap:4px;padding:18px 10px}
        .category-link{flex:0 0 96px}
    }
    @media(max-width:430px){.category-section .section-heading>.text-link{padding-top:9px;font-size:10px}}
    .category-bento{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-template-rows:repeat(3,170px);gap:16px}
    .bento-card{--tile-bg:#fff;--tile-color:#0f2a4f;--tile-muted:#687482;position:relative;display:block;min-width:0;overflow:hidden;border:1px solid rgba(201,161,74,.28);border-radius:20px;background:var(--tile-bg);color:var(--tile-color);text-decoration:none;box-shadow:0 5px 17px rgba(15,42,79,.045);transition:translate .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s ease,border-color .35s ease,opacity .55s ease}
    .category-bento.is-reveal-ready .bento-card{opacity:0;translate:0 22px;transition:opacity .55s ease var(--tile-delay,0ms),translate .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s ease,border-color .35s ease}
    .category-bento.is-reveal-ready .bento-card.is-visible{opacity:1;translate:0 0}
    .category-bento.is-reveal-ready .bento-card:hover,.category-bento.is-reveal-ready .bento-card:focus-visible,.category-bento:not(.is-reveal-ready) .bento-card:hover,.category-bento:not(.is-reveal-ready) .bento-card:focus-visible{z-index:2;border-color:#c9a14a;box-shadow:0 16px 34px rgba(15,42,79,.16);translate:0 -6px}
    .bento-card:focus-visible{outline:3px solid rgba(201,161,74,.75);outline-offset:3px}
    .bento-copy{position:absolute;z-index:2;right:20px;bottom:19px;left:20px;max-width:76%}
    .bento-index{display:block;margin-bottom:7px;color:#c9a14a;font-family:Georgia,"Times New Roman",serif;font-size:15px;line-height:1}
    .bento-name{display:block;margin:0;color:var(--tile-color);font-family:Georgia,"Times New Roman",serif;font-size:clamp(16px,1.7vw,22px);font-weight:700;line-height:1.08;letter-spacing:-.025em}
    .bento-count{display:block;margin-top:7px;color:var(--tile-muted);font-size:8px;font-weight:700;letter-spacing:.16em;text-transform:uppercase}
    .bento-description{display:block;margin-top:7px;color:rgba(255,255,255,.76);font-size:10px;line-height:1.5}
    .bento-action{display:inline-block;margin-top:9px;color:#c9a14a;font-size:10px;font-weight:700;opacity:0;translate:0 7px;transition:opacity .25s ease,translate .25s ease}
    .bento-card:hover .bento-action,.bento-card:focus-visible .bento-action{opacity:1;translate:0 0}
    .bento-emoji{position:absolute;z-index:1;right:-15px;bottom:-28px;font-family:"Apple Color Emoji","Segoe UI Emoji","Noto Color Emoji",sans-serif;font-size:88px;line-height:1;filter:drop-shadow(0 12px 8px rgba(15,42,79,.17));transform:rotate(-7deg);transition:transform .45s cubic-bezier(.2,.8,.2,1),filter .45s ease}
    .bento-card:hover .bento-emoji,.bento-card:focus-visible .bento-emoji{transform:scale(1.08) rotate(-4deg);filter:drop-shadow(0 16px 10px rgba(15,42,79,.23))}
    .bento-badge{position:absolute;z-index:2;top:17px;left:19px;padding-bottom:4px;border-bottom:1px solid currentColor;color:#c9a14a;font-size:8px;font-weight:800;letter-spacing:.17em;text-transform:uppercase}
    .bento-motif{position:absolute;inset:0;width:100%;height:100%;color:#c9a14a;opacity:.09;pointer-events:none}
    .bento-food{--tile-bg:#0f2a4f;--tile-color:#fff;--tile-muted:rgba(255,255,255,.66);grid-column:1/span 2;grid-row:1/span 2;border-color:rgba(201,161,74,.35)}
    .bento-food .bento-copy{right:auto;bottom:24px;left:25px;max-width:68%}
    .bento-food .bento-index{font-size:18px}
    .bento-food .bento-name{font-size:clamp(24px,3vw,36px)}
    .bento-food .bento-count{margin-top:10px}
    .bento-food .bento-description{max-width:300px}
    .bento-food .bento-emoji{right:-22px;bottom:-54px;font-size:clamp(145px,19vw,210px);filter:drop-shadow(0 18px 12px rgba(0,0,0,.24))}
    .bento-food .bento-action{opacity:1;translate:0 0}
    .bento-coffee{--tile-bg:#fff;grid-column:3;grid-row:1}
    .bento-coffee .bento-emoji{top:-19px;right:-8px;bottom:auto;font-size:72px;transform:rotate(12deg)}
    .bento-farming{--tile-bg:#f1f2f4;grid-column:4;grid-row:1;border-color:rgba(15,42,79,.1)}
    .bento-farming .bento-emoji{right:-12px;bottom:-22px;font-size:76px;transform:rotate(-12deg)}
    .bento-craft{--tile-bg:#e9d9a8;grid-column:3/span 2;grid-row:2;border-color:rgba(201,161,74,.4)}
    .bento-craft .bento-emoji{right:18px;bottom:-17px;font-size:91px}
    .bento-yarn{position:absolute;right:103px;bottom:53px;font-size:33px;filter:drop-shadow(0 5px 5px rgba(15,42,79,.13));transform:rotate(-10deg)}
    .bento-all{--tile-bg:#0b2140;--tile-color:#fff;--tile-muted:rgba(255,255,255,.65);grid-column:1;grid-row:3;border-color:rgba(201,161,74,.45)}
    .bento-all .bento-emoji{right:-8px;bottom:-18px;font-size:68px}
    .bento-herbal{--tile-bg:#fff;grid-column:2;grid-row:3}
    .bento-herbal .bento-emoji{right:-10px;bottom:-15px;font-size:72px;filter:drop-shadow(0 10px 10px rgba(62,115,74,.2))}
    .bento-souvenir{--tile-bg:#0f2a4f;--tile-color:#fff;--tile-muted:rgba(255,255,255,.68);grid-column:3;grid-row:3;border-color:rgba(201,161,74,.35)}
    .bento-souvenir .bento-emoji{right:-8px;bottom:-18px;font-size:67px}
    .bento-fashion{--tile-bg:#f1f2f4;grid-column:4;grid-row:3;border:1px dashed rgba(15,42,79,.28)}
    .bento-fashion .bento-emoji{right:-4px;bottom:-13px;font-size:69px;filter:grayscale(1) drop-shadow(0 8px 7px rgba(15,42,79,.12))}
    .bento-fashion .bento-count{color:#a44949}
    .bento-red-dot{display:inline-block;width:5px;height:5px;margin:0 5px 1px 0;border-radius:50%;background:#c62828}
    @media(max-width:991px){
        .category-bento{grid-template-columns:repeat(2,minmax(0,1fr));grid-template-rows:repeat(6,160px);gap:14px}
        .bento-food{grid-column:1/span 2;grid-row:1/span 2}
        .bento-coffee{grid-column:1;grid-row:3}
        .bento-farming{grid-column:2;grid-row:3}
        .bento-craft{grid-column:1/span 2;grid-row:4}
        .bento-all{grid-column:1;grid-row:5}
        .bento-herbal{grid-column:2;grid-row:5}
        .bento-souvenir{grid-column:1;grid-row:6}
        .bento-fashion{grid-column:2;grid-row:6}
        .bento-food .bento-emoji{font-size:clamp(150px,27vw,210px)}
    }
    @media(max-width:767px){
        .category-section .section-heading{align-items:flex-start}
        .category-bento{grid-template-rows:repeat(6,145px);gap:11px}
        .bento-copy{right:14px;bottom:14px;left:14px;max-width:84%}
        .bento-name{font-size:clamp(15px,4vw,20px)}
        .bento-food .bento-copy{bottom:18px;left:18px;max-width:72%}
        .bento-food .bento-name{font-size:clamp(23px,6vw,32px)}
        .bento-food .bento-emoji{right:-21px;bottom:-37px;font-size:clamp(132px,34vw,185px)}
        .bento-badge{top:13px;left:14px}
    }
    @media(max-width:430px){
        .category-section .section-heading>.text-link{padding-top:9px;font-size:10px}
        .category-bento{grid-template-rows:repeat(6,132px);gap:9px}
        .bento-food .bento-emoji{right:-19px;bottom:-26px;font-size:145px}
        .bento-food .bento-description{max-width:185px;font-size:9px}
        .bento-food .bento-action{font-size:9px}
        .bento-copy{right:11px;bottom:11px;left:11px;max-width:89%}
        .bento-index{font-size:13px}
        .bento-name{font-size:15px}
        .bento-count{font-size:7px;letter-spacing:.12em}
        .bento-emoji{right:-14px;bottom:-15px;font-size:60px}
        .bento-badge{top:11px;left:11px;font-size:7px}
        .bento-yarn{right:66px;bottom:49px;font-size:23px}
    }
    @media(prefers-reduced-motion:reduce){.bento-card,.bento-emoji,.bento-action,.category-section .text-link:after{transition:none}.category-bento.is-reveal-ready .bento-card{opacity:1;translate:none}}
    @media(prefers-reduced-motion:reduce){
        .about-slide,.about-carousel-indicators button{transition:none}
    }
    .district-section{padding:48px 16px;background:#fff}
    .district-search-card{display:grid;grid-template-columns:minmax(0,.92fr) minmax(0,1.08fr);align-items:center;gap:40px;width:min(1100px,100%);margin:0 auto;padding:36px;border:1px solid #e4e2dd;border-radius:20px;background:#fbfaf8}
    .district-search-copy h2{max-width:330px;margin:0;color:#111;font-family:"Source Serif 4","Newsreader",Georgia,serif;font-size:48px;font-weight:600;line-height:1.1;letter-spacing:-.035em}
    .district-search-copy>p{max-width:290px;margin:12px 0 23px;color:#555;font-size:18px;line-height:1.5}
    .district-social-proof{display:flex;align-items:center;gap:14px}
    .district-avatars{display:flex;align-items:center;padding-left:8px}
    .district-avatar{display:grid;width:36px;height:36px;flex:none;place-items:center;margin-left:-8px;border:2px solid #fbfaf8;border-radius:50%}
    .district-avatar svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
    .district-avatar-shop{background:#f8d9a8;color:#80501c}
    .district-avatar-coffee{background:#f8d0d0;color:#8b1a1a}
    .district-avatar-plant{background:#cde8c4;color:#315b32}
    .district-avatar-gift{background:#c9ddf5;color:#244b78}
    .district-social-proof>span{max-width:155px;color:#555;font-size:16px;line-height:1.35}
    .district-search-form{display:flex;align-items:center;gap:10px;width:100%;padding:8px;border:1px solid #ddd;border-radius:14px;background:#fff}
    .district-search-field{position:relative;display:flex;min-width:0;flex:1;align-items:center;gap:9px;padding:0 7px}
    .district-search-field>svg{width:20px;height:20px;flex:none;fill:none;stroke:#334155;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
    .district-search-location>svg{color:#8b1a1a;stroke:#8b1a1a}
    .district-search-field select{width:100%;min-width:0;height:44px;padding:0 22px 0 0;appearance:none;border:0;outline:0;background:transparent;color:#30343b;font-family:inherit;font-size:13px;cursor:pointer}
    .district-search-chevron{position:absolute;right:4px;width:14px!important;height:14px!important;pointer-events:none;stroke:#60666f!important}
    .district-search-divider{width:1px;height:32px;flex:none;background:#dedbd5}
    .district-search-submit{display:flex;min-height:44px;flex:none;align-items:center;justify-content:center;gap:9px;padding:0 22px;border:0;border-radius:12px;background:#fab317;color:#111;font-family:inherit;font-size:13px;font-weight:600;transition:background .2s ease}
    .district-search-submit:hover,.district-search-submit:focus-visible{background:#e8a30f}
    .district-search-submit:focus-visible,.district-search-field select:focus-visible{outline:2px solid #8b1a1a;outline-offset:3px}
    @media(max-width:900px){
        .district-search-card{grid-template-columns:1fr;gap:24px;padding:30px}
        .district-search-copy h2{font-size:44px}
        .district-search-form{max-width:640px}
    }
    @media(max-width:599px){
        .district-section{padding:32px 14px}
        .district-search-card{gap:20px;padding:24px 18px;border-radius:18px}
        .district-search-copy h2{font-size:40px}
        .district-search-copy>p{margin:9px 0 18px;font-size:16px}
        .district-search-form{align-items:stretch;flex-direction:column;gap:4px;padding:12px}
        .district-search-field{min-height:44px}
        .district-search-divider{width:auto;height:1px;margin:0 7px}
        .district-search-submit{width:100%;margin-top:5px}
    }
    .featured-stores{position:relative;background:#fff;overflow:hidden}
    .featured-stores:before{content:"";position:absolute;top:6%;right:-110px;width:280px;height:280px;border:1px solid #eaf0f8;border-radius:50%;pointer-events:none}
    .featured-stores>.container{position:relative;max-width:1140px}
    .featured-stores-heading{align-items:flex-end;margin-bottom:32px}
    .featured-stores-heading h2{margin:12px 0 8px;color:#142e50;font-size:clamp(28px,3vw,38px);letter-spacing:-.045em}
    .featured-stores-heading p{margin:0;color:#6b7888;font-size:14px}
    .featured-stores-heading>.text-link{padding-bottom:5px;color:#142e50;font-weight:700}
    .featured-stores-heading>.text-link i{color:#eab638}
    .featured-stores-badge{display:inline-flex;align-items:center;gap:7px;padding:8px 12px;border:1px solid #f3e2b9;border-radius:999px;background:#fffaf0;color:#142e50;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
    .featured-stores-badge i{color:#d39a1e;font-size:13px}
    .store-card-premium{position:relative;display:flex;height:100%;min-height:0;flex-direction:column;overflow:hidden;border:1px solid #dfe9f3;border-radius:18px;background:#fff;box-shadow:0 8px 24px rgba(20,46,80,.065);transition:transform .3s ease,box-shadow .3s ease,border-color .3s ease}
    .store-card-premium:hover{transform:translateY(-7px);border-color:#d6e2f0;box-shadow:0 22px 48px rgba(20,46,80,.14)}
    .store-card-cover{position:relative;height:185px;flex:none;overflow:hidden;background:#eaf0f8}
    .store-card-cover:after{position:absolute;inset:40% 0 0;background:linear-gradient(180deg,transparent,rgba(8,28,50,.28));content:"";pointer-events:none}
    .store-card-cover>img{width:100%;height:100%;object-fit:cover;transition:transform .65s cubic-bezier(.2,.7,.2,1)}
    .store-card-premium:hover .store-card-cover>img{transform:scale(1.055)}
    .store-card-badge{position:absolute;z-index:1;top:15px;right:15px;display:inline-flex;align-items:center;gap:6px;padding:8px 11px;border:1px solid #ffffffa6;border-radius:999px;background:#ffffffed;color:#142e50;font-size:10px;font-weight:800;box-shadow:0 4px 14px #102d4b18}
    .store-card-badge i{color:#d39a1e}
    .store-card-content{position:relative;z-index:1;display:flex;flex:1;flex-direction:column;padding:0 20px 20px}
    .store-card-identity{display:flex;flex-direction:column;align-items:flex-start;margin-top:-27px}
    .store-card-logo{display:grid;width:56px;height:56px;place-items:center;flex:none;border:3px solid #eab638;border-radius:50%;background:#142e50;object-fit:cover;box-shadow:0 6px 15px #142e5028}
    .store-card-logo-icon{color:#fff;font-size:23px}
    .store-card-place{display:inline-flex;align-items:center;gap:6px;padding-top:10px;color:#738095;font-size:11px;font-weight:600}
    .store-card-place i{color:#e0aa29;font-size:13px}
    .store-card-content h3{min-height:26px;margin:9px 0 7px;color:#142e50;font-size:19px;letter-spacing:-.035em}
    .store-card-description{display:-webkit-box;min-height:44px;margin:0;color:#718091;font-size:12px;line-height:1.75;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2}
    .store-card-divider{height:1px;margin:14px 0 12px;background:linear-gradient(90deg,#eab638 0,#e6edf4 24%,#e6edf4 100%)}
    .store-card-details{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:18px}
    .store-card-details>span{display:flex;min-width:0;flex-direction:column;gap:5px}
    .store-card-details small{color:#929cab;font-size:9px;font-weight:700;letter-spacing:.07em;text-transform:uppercase}
    .store-card-details b{display:flex;align-items:center;gap:6px;overflow:hidden;color:#263b52;font-size:11px;font-weight:700;text-overflow:ellipsis;white-space:nowrap}
    .store-card-details b i{color:#d3a12a;font-size:13px}
    .store-card-product-count{text-align:right}
    .store-card-button{display:flex;align-items:center;justify-content:center;gap:10px;width:min(100%,220px);min-height:43px;margin: auto auto 0;border:1px solid #142e50;border-radius:999px;background:#142e50;color:#fff;font-size:11px;font-weight:800;box-shadow:0 5px 13px rgba(20,46,80,.12);transition:background .25s ease,border-color .25s ease,color .25s ease,box-shadow .25s ease}
    .store-card-button i{color:#eab638;font-size:14px;transition:transform .25s ease}
    .store-card-button:hover{border-color:#eab638;background:#eab638;color:#142e50;box-shadow:0 8px 18px #eab63835}
    .store-card-button:hover i{color:#142e50;transform:translateX(4px)}
    .store-card-ornament{position:absolute;right:-42px;bottom:-76px;width:180px;height:140px;border:1px solid #eaf0f8;border-radius:50%;pointer-events:none}
    .store-card-ornament:after{position:absolute;inset:12px;border:1px solid #f2e7ce;border-radius:50%;content:""}
    @media(max-width:991px){.featured-stores>.container{max-width:760px}}
    @media(max-width:767px){.featured-stores-heading{align-items:flex-start;gap:16px}.featured-stores-heading>.text-link{padding-top:26px;font-size:11px;white-space:nowrap}.featured-stores>.container{max-width:560px}.store-card-cover{height:195px}}
    @media(max-width:480px){.featured-stores-heading{flex-direction:column;gap:10px}.featured-stores-heading>.text-link{padding:0}.featured-stores>.container{max-width:430px}.store-card-cover{height:180px}.store-card-content{padding-right:18px;padding-left:18px}}
    @media(prefers-reduced-motion:reduce){.store-card-premium,.store-card-cover>img,.store-card-button,.store-card-button i{transition:none}}
</style>
@endpush
@push('styles')
<style>
    html[data-theme=dark]{--hero-cream:var(--color-background);--hero-night:var(--color-background);--hero-deep:var(--color-surface-muted);--hero-mid:var(--surface);--hero-horizon:#214474}
    html[data-theme=dark] #intro{background:var(--color-background);color:var(--text-primary)}
    html[data-theme=dark] .intro-title,
    html[data-theme=dark] .intro-skip{color:var(--text-primary)}
    html[data-theme=dark] .intro-greeting,
    html[data-theme=dark] .intro-title span{color:var(--text-danger)}
    html[data-theme=dark] .intro-hint{color:var(--text-secondary)}
    html[data-theme=dark] .intro-tagline{color:var(--text-accent)}
    html[data-theme=dark] .intro-logo{background:#fff}
    html[data-theme=dark] .category-section,
    html[data-theme=dark] .district-section,
    html[data-theme=dark] .featured-stores,
    html[data-theme=dark] .about-section{background:var(--color-surface-muted)}
    html[data-theme=dark] .category-list,
    html[data-theme=dark] .district-search-card,
    html[data-theme=dark] .store-card-premium,
    html[data-theme=dark] .about-caption,
    html[data-theme=dark] .about-points>div>i{border-color:var(--border);background:var(--surface);color:var(--text-primary)}
    html[data-theme=dark] .category-section .section-heading h2,
    html[data-theme=dark] .category-section .text-link,
    html[data-theme=dark] .category-link,
    html[data-theme=dark] .featured-stores-heading h2,
    html[data-theme=dark] .featured-stores-heading>.text-link,
    html[data-theme=dark] .store-card-content h3,
    html[data-theme=dark] .store-card-details b,
    html[data-theme=dark] .about-caption b,
    html[data-theme=dark] .about-title,
    html[data-theme=dark] .about-points b,
    html[data-theme=dark] .district-search-copy h2{color:var(--text-primary)}
    html[data-theme=dark] .category-section .section-heading p,
    html[data-theme=dark] .category-card small,
    html[data-theme=dark] .featured-stores-heading p,
    html[data-theme=dark] .store-card-place,
    html[data-theme=dark] .store-card-description,
    html[data-theme=dark] .store-card-details small,
    html[data-theme=dark] .about-copy,
    html[data-theme=dark] .about-caption span,
    html[data-theme=dark] .about-points small,
    html[data-theme=dark] .district-search-copy>p,
    html[data-theme=dark] .district-social-proof>span{color:var(--text-secondary)}
    html[data-theme=dark] .category-icon,
    html[data-theme=dark] .featured-stores-badge,
    html[data-theme=dark] .store-card-badge,
    html[data-theme=dark] .hero-note,
    html[data-theme=dark] .hero-culture-card{border-color:var(--border);background:var(--surface-raised);color:var(--text-primary)}
    html[data-theme=dark] .category-icon{background:var(--surface-active);color:var(--text-accent)}
    html[data-theme=dark] .bento-coffee,
    html[data-theme=dark] .bento-farming,
    html[data-theme=dark] .bento-craft,
    html[data-theme=dark] .bento-herbal,
    html[data-theme=dark] .bento-fashion{--tile-bg:var(--surface);--tile-color:var(--text-primary);--tile-muted:var(--text-secondary);border-color:var(--border)}
    html[data-theme=dark] .bento-food,
    html[data-theme=dark] .bento-all,
    html[data-theme=dark] .bento-souvenir{--tile-bg:var(--color-background);--tile-color:#f1f5fb;--tile-muted:var(--text-secondary)}
    html[data-theme=dark] .district-search-form,
    html[data-theme=dark] .district-search-field select{border-color:var(--border);background:var(--surface-raised);color:var(--text-primary)}
    html[data-theme=dark] .district-search-field>svg,
    html[data-theme=dark] .district-search-chevron{stroke:var(--text-secondary)!important}
    html[data-theme=dark] .district-search-divider{background:var(--border)}
    html[data-theme=dark] .store-card-cover,
    html[data-theme=dark] .store-card-logo{background:var(--color-surface-muted)}
    html[data-theme=dark] .store-card-button{border-color:var(--gold);background:var(--gold);color:var(--text-on-action)}
    html[data-theme=dark] .store-card-button:hover{border-color:var(--color-action-hover);background:var(--color-action-hover);color:var(--text-on-action)}
    html[data-theme=dark] .district-search-submit{background:var(--gold);color:var(--text-on-action)}
    html[data-theme=dark] .hero-note small,
    html[data-theme=dark] .hero-culture-card small{color:var(--text-secondary)}
    html[data-theme=dark] .hero-image-main,
    html[data-theme=dark] .hero-image-small{background:#fff}
    @media(prefers-reduced-motion:reduce){html[data-theme=dark] #intro{transition:none}}
</style>
@endpush
@push('intro')
<div id="intro" role="dialog" aria-modal="true" aria-label="Selamat datang di Warung Digital Pidie">
    <button class="intro-skip" type="button">Lewati</button>
    <div class="intro-content">
        <p class="intro-greeting">Selamat Datang</p>
        <img class="intro-logo" src="{{ asset('images/logo-aceh-pidie.jpg') }}" alt="Logo Aceh Pidie">
        <h1 class="intro-title">Warung Digital <span>Pidie</span></h1>
        <p class="intro-tagline">Belanja Produk Asli Anak Bangsa</p>
        <svg class="intro-market" viewBox="0 0 320 250" role="button" aria-label="Etalase Warung Digital Pidie, pilih untuk masuk" tabindex="0">
            <defs>
                <linearGradient id="market-roof" x1="0" x2="1" y1="0" y2="1">
                    <stop offset="0" stop-color="#183663" />
                    <stop offset="1" stop-color="#12274d" />
                </linearGradient>
            </defs>
            <ellipse cx="160" cy="222" rx="108" ry="13" fill="#12274d" opacity=".1" />
            <g class="market-card market-card-one">
                <rect class="market-product" x="27" y="52" width="70" height="88" rx="10" />
                <circle cx="62" cy="81" r="19" fill="#f3e7cb" />
                <path d="M51 83c4-13 18-15 23-5 4 9-6 19-18 17" fill="none" stroke="#80601d" stroke-width="3" stroke-linecap="round" />
                <path d="M59 73c-1-6 2-10 7-12" fill="none" stroke="#1f4d3a" stroke-width="2.5" stroke-linecap="round" />
                <path d="M43 119h38" stroke="#d9c99f" stroke-width="3" stroke-linecap="round" />
                <circle class="market-product-accent" cx="62" cy="130" r="3" />
            </g>
            <g class="market-card market-card-two">
                <rect class="market-product" x="225" y="45" width="70" height="88" rx="10" />
                <path d="M243 88c2-13 10-22 17-28 8 7 15 16 17 28-4 15-30 15-34 0Z" fill="#dbe8d6" stroke="#1f4d3a" stroke-width="2" />
                <path d="M260 62v41m0-23-9-8m9 17 9-9" fill="none" stroke="#1f4d3a" stroke-width="2" stroke-linecap="round" />
                <path d="M241 113h38" stroke="#d9c99f" stroke-width="3" stroke-linecap="round" />
                <circle cx="260" cy="124" r="3" fill="#c9a24b" />
            </g>
            <g class="market-store">
                <path d="M82 103 96 55h128l14 48" fill="url(#market-roof)" stroke="#12274d" stroke-width="3" stroke-linejoin="round" />
                <rect x="91" y="96" width="138" height="107" rx="5" fill="#fffdf7" stroke="#12274d" stroke-width="3" />
                <g class="market-awning">
                    <path d="M82 97h146l-8 29H90z" fill="#c9a24b" stroke="#a7833c" stroke-width="2" />
                    <path d="M82 97h29l-4 29H90zm58 0h29l2 29h-29zm58 0h30l-8 29h-29z" fill="#faf6ee" opacity=".9" />
                    <path d="M82 126h146" stroke="#12274d" stroke-width="2" />
                </g>
                <rect class="market-window" x="104" y="143" width="42" height="37" rx="3" />
                <path d="M125 144v36m-20-18h41" stroke="#12274d" stroke-width="2" />
                <path d="M164 203v-47c0-13 9-22 21-22s21 9 21 22v47" fill="#e9dfc9" stroke="#12274d" stroke-width="3" />
                <circle cx="197" cy="179" r="2.5" fill="#c9a24b" />
                <path d="M75 204h170" stroke="#c9a24b" stroke-width="4" stroke-linecap="round" />
                <path d="M144 70h32" stroke="#e8c872" stroke-width="3" stroke-linecap="round" />
                <path d="M151 80h18" stroke="#e8c872" stroke-width="2" stroke-linecap="round" />
            </g>
            <g class="market-card market-card-three">
                <rect class="market-product" x="6" y="158" width="55" height="54" rx="10" />
                <path d="m19 180 14-10 14 10v17H19z" fill="#c9a24b" stroke="#a7833c" stroke-width="2" stroke-linejoin="round" />
                <path d="M25 181h16m-16 5h16m-16 5h11" stroke="#faf6ee" stroke-width="2" stroke-linecap="round" />
            </g>
            <g class="market-card market-card-three">
                <rect class="market-product" x="259" y="160" width="55" height="54" rx="10" />
                <path d="M275 177h23l-2 24h-19z" fill="#12274d" stroke="#12274d" stroke-width="2" stroke-linejoin="round" />
                <path d="M281 177c0-8 11-8 11 0" fill="none" stroke="#c9a24b" stroke-width="2.5" />
                <path d="M280 187h13" stroke="#e8c872" stroke-width="2" stroke-linecap="round" />
                <circle cx="286.5" cy="194" r="2" fill="#b3162a" />
            </g>
        </svg>
        <button class="intro-enter" type="button">Masuk ke Warung</button>
        <p class="intro-hint">Temukan produk lokal kebanggaan Pidie</p>
    </div>
</div>
@endpush
@section('content')
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <div class="hero-copy">
                <div class="eyebrow"><span></span> Pasar lokal, jangkauan lebih luas</div>
                <h1>Produk Lokal Pidie, <em>Lebih Dekat.</em></h1>
                <p class="hero-lead">Temukan karya dan cita rasa khas Pidie, langsung dari para pelaku UMKM lokal.</p>
                <p class="hero-description">Dari kopi Aceh dan kuliner tradisional hingga hasil bumi serta kerajinan, temukan cerita Pidie.</p>
                <div class="hero-buttons"><a href="{{ route('products.index') }}" class="btn btn-gold btn-lg">Jelajahi Produk <i class="bi bi-arrow-up-right ms-2"></i></a><a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Mulai Berjualan</a></div>
                <div class="hero-benefits"><span><i class="bi bi-patch-check"></i> Produk lokal berkualitas</span><span><i class="bi bi-shop"></i> UMKM Pidie terpilih</span><span><i class="bi bi-shield-check"></i> Belanja mudah</span></div>
            </div>
            <div class="hero-visual">
                <div class="hero-image-main"><img src="{{ asset('images/busana-adat-pidie.jpg') }}" alt="Empat perempuan mengenakan busana adat Aceh di depan rumah tradisional" fetchpriority="high" decoding="async"></div>
                <div class="hero-stamp"><i class="bi bi-heart-fill"></i><b>Dari Pidie</b><small>Untuk Indonesia</small></div>
                <div class="hero-note"><span class="note-icon"><i class="bi bi-cup-hot"></i></span><span><b>Cita Rasa Aceh</b><small>Temukan kopi dan kuliner khas</small></span></div>
                <div class="hero-culture-card"><span><i class="bi bi-patch-check-fill"></i></span><div><b>Karya masyarakat Pidie</b><small>Dari tradisi, tumbuh jadi peluang</small></div></div>
            </div>
        </div>
        <div class="trust-strip"><span><i class="bi bi-basket2"></i> Produk lokal Pidie</span><span><i class="bi bi-lock"></i> Belanja aman & mudah</span><span><i class="bi bi-people"></i> Dukung UMKM Indonesia</span><span><i class="bi bi-truck"></i> Kirim ke seluruh Indonesia</span></div>
    </div>
</section>

<section class="section-space category-section" id="kategori">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="category-heading-kicker">Ragam Produk Lokal</span>
                <h2>Jelajahi Kategori</h2>
                <p>Jelajahi makanan, hasil bumi, dan karya khas UMKM Pidie.</p>
            </div>
            <a class="text-link" href="{{ route('products.index') }}">Semua kategori <i class="bi bi-arrow-right"></i></a>
        </div>
        @php
            $categoryIcon = static function ($category) {
                $name = mb_strtolower($category->name);

                return match (true) {
                    str_contains($name, 'makanan') => 'bi-egg-fried',
                    str_contains($name, 'kopi'), str_contains($name, 'teh') => 'bi-cup-hot-fill',
                    str_contains($name, 'pertanian'), str_contains($name, 'tani') => 'bi-flower1',
                    str_contains($name, 'kerajinan'), str_contains($name, 'karya') => 'bi-palette-fill',
                    str_contains($name, 'fashion'), str_contains($name, 'busana') => 'bi-handbag-fill',
                    str_contains($name, 'herbal'), str_contains($name, 'obat') => 'herbal',
                    str_contains($name, 'oleh-oleh'), str_contains($name, 'souvenir') => 'bi-gift-fill',
                    default => 'bi-grid-fill',
                };
            };
        @endphp
        <div class="category-list" role="list" aria-label="Daftar kategori produk">
            @foreach($categories as $category)
                @php($icon = $categoryIcon($category))
                <a class="category-link" role="listitem" href="{{ route('products.index', ['category' => $category->slug]) }}" aria-label="Kategori {{ $category->name }}">
                    <span class="category-icon" aria-hidden="true">
                        @if($icon === 'herbal')
                            <svg viewBox="0 0 24 24"><path d="M20.5 3.5C12.2 3.8 6.1 5.2 4.3 10.1c-1.1 3 .8 5.7 3.7 5.6 5.5-.2 10.2-6 12.5-12.2Z"/><path d="M3.5 21c3-4.1 6.5-7.5 11-10"/></svg>
                        @else
                            <i class="bi {{ $icon }}"></i>
                        @endif
                    </span>
                    <span class="category-label">{{ $category->name }}</span>
                </a>
            @endforeach
            <a class="category-link" role="listitem" href="{{ route('products.index') }}" aria-label="Lihat semua kategori">
                <span class="category-icon" aria-hidden="true"><i class="bi bi-grid-fill"></i></span>
                <span class="category-label">Semua Kategori</span>
            </a>
        </div>
    </div>
</section>

<section class="district-section">
    <div class="district-search-card">
        <div class="district-search-copy">
            <h2>Produk dari<br>daerahmu.</h2>
            <p>Kenali UMKM di setiap sudut Kabupaten Pidie.</p>
            <div class="district-social-proof">
                <div class="district-avatars" aria-hidden="true">
                    <span class="district-avatar district-avatar-shop"><svg viewBox="0 0 24 24"><path d="M3 10h18l-1.4-5H4.4L3 10Z"/><path d="M5 10v10h14V10M9 20v-6h6v6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></svg></span>
                    <span class="district-avatar district-avatar-coffee"><svg viewBox="0 0 24 24"><path d="M5 8h12v7a5 5 0 0 1-5 5h-2a5 5 0 0 1-5-5V8Z"/><path d="M17 10h1a3 3 0 0 1 0 6h-2M8 4c1 1 1 2 0 3M12 4c1 1 1 2 0 3"/></svg></span>
                    <span class="district-avatar district-avatar-plant"><svg viewBox="0 0 24 24"><path d="M12 21v-9M12 15c-5 0-8-3-8-8 5 0 8 3 8 8ZM12 12c0-5 3-8 8-8 0 5-3 8-8 8ZM7 21h10"/></svg></span>
                    <span class="district-avatar district-avatar-gift"><svg viewBox="0 0 24 24"><path d="M3 10h18v11H3zM2 6h20v4H2zM12 6v15M12 6H8a2 2 0 1 1 2-2c0 1.1 2 2 2 2Zm0 0h4a2 2 0 1 0-2-2c0 1.1-2 2-2 2Z"/></svg></span>
                </div>
                <span><b>{{ number_format($storeCount) }} UMKM</b><br>di {{ number_format($districtCount) }} kecamatan</span>
            </div>
        </div>
        <form action="{{ route('products.index') }}" method="GET" class="district-search-form">
            <label class="district-search-field district-search-location">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                <select name="district" aria-label="Pilih daerah">
                    <option value="">Semua daerah</option>
                    @foreach($districts as $district)
                        <option value="{{ $district }}" @selected(request('district') === $district)>{{ $district }}</option>
                    @endforeach
                </select>
                <svg class="district-search-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </label>
            <span class="district-search-divider" aria-hidden="true"></span>
            <label class="district-search-field">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                <select name="category" aria-label="Pilih kategori">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <svg class="district-search-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </label>
            <button class="district-search-submit" type="submit">Jelajahi <span aria-hidden="true">→</span></button>
        </form>
    </div>
</section>

<section class="section-space">
    <div class="container">
        <div class="section-heading"><div><span class="section-kicker">Pilihan masyarakat</span><h2>Produk Pilihan UMKM Pidie</h2><p>Buah tangan terbaik dari para pengrajin lokal kami.</p></div><a class="text-link" href="{{ route('products.index') }}">Lihat semua produk <i class="bi bi-arrow-right"></i></a></div>
        <div class="row g-4 home-featured-products">@forelse($featuredProducts as $product)<div class="col-6 col-lg-3">@include('components.product-card', ['product' => $product])</div>@empty<div class="col-12"><div class="empty-state">Produk segera hadir. Silakan kembali lagi nanti.</div></div>@endforelse</div>
    </div>
</section>

<section class="bestseller-section section-space">
    <div class="container">
        <div class="section-heading"><div><span class="section-kicker">Karya lokal pilihan</span><h2>Kenali Produk Unggulan Pidie</h2><p>Jelajahi produk UMKM yang siap kamu dukung.</p></div></div>
        <div class="row g-4">@foreach($bestSellers as $product)<div class="col-md-6 col-lg-3"><a class="bestseller-card" href="{{ route('products.show', $product) }}"><span class="best-rank">PIDIE</span><img src="{{ $product->image_url ?: asset('images/product-placeholder.svg') }}" alt="{{ $product->name }}" loading="lazy" decoding="async" data-fallback-src="{{ asset('images/product-placeholder.svg') }}"><div><small>{{ $product->category->name }}</small><h3>{{ $product->name }}</h3><b>Rp{{ number_format($product->price, 0, ',', '.') }}</b><span>@if($product->reviews_count > 0)<i class="bi bi-star-fill"></i> {{ number_format($product->average_rating, 1) }}@else Produk baru @endif <small>· {{ $product->sold_count }} terjual</small></span></div><i class="bi bi-arrow-up-right best-arrow"></i></a></div>@endforeach</div>
    </div>
</section>

<section class="featured-stores section-space" id="toko">
    <div class="container">
        <div class="section-heading featured-stores-heading">
            <div>
                <span class="featured-stores-badge"><i class="bi bi-award-fill"></i> UMKM Pilihan</span>
                <h2>Toko UMKM Pilihan</h2>
                <p>Temui para pelaku usaha di balik produk kebanggaan Pidie.</p>
            </div>
            <a class="text-link" href="{{ route('register') }}">Jadi mitra kami <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            @forelse($stores as $store)
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="store-card-premium">
                        <div class="store-card-cover">
                            <img src="{{ $store->banner_url ?: ($store->featuredProduct?->image_url ?: asset('images/product-placeholder.svg')) }}" alt="Foto {{ $store->name }}" loading="lazy" decoding="async" data-fallback-src="{{ asset('images/product-placeholder.svg') }}">
                            <span class="store-card-badge"><i class="bi bi-patch-check-fill"></i> UMKM Pidie</span>
                        </div>
                        <div class="store-card-content">
                            <div class="store-card-identity">
                                @if($store->logo_url)
                                    <img class="store-card-logo" src="{{ $store->logo_url }}" alt="Logo {{ $store->name }}" loading="lazy" decoding="async" data-fallback-src="{{ asset('images/product-placeholder.svg') }}">
                                @else
                                    <span class="store-card-logo store-card-logo-icon" aria-hidden="true"><i class="bi bi-shop-window"></i></span>
                                @endif
                            </div>
                            <span class="store-card-place"><i class="bi bi-geo-alt-fill"></i>{{ $store->district }}, Pidie</span>
                            <h3>{{ $store->name }}</h3>
                            <p class="store-card-description">{{ $store->description }}</p>
                            <div class="store-card-divider"></div>
                            <div class="store-card-details">
                                <span><small>Pelaku UMKM</small><b><i class="bi bi-person-circle"></i>{{ $store->owner_name }}</b></span>
                                <span class="store-card-product-count"><small>Katalog</small><b>{{ $store->products_count }} produk</b></span>
                            </div>
                            <a href="{{ route('stores.show', $store) }}" class="store-card-button">Kunjungi Toko <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <span class="store-card-ornament" aria-hidden="true"></span>
                    </article>
                </div>
            @empty
                <div class="col-12"><div class="empty-state">Toko UMKM segera hadir. Silakan kembali lagi nanti.</div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="about-section section-space" id="tentang">
    <div class="container">
        <div class="section-heading about-heading">
            <div>
                <span class="section-kicker">Tentang Warung Digital Pidie</span>
                <h2>Ruang Tumbuh untuk Karya Lokal</h2>
                <p>Menghubungkan pelaku usaha, produk kebanggaan daerah, dan masyarakat melalui pengalaman belanja yang mudah.</p>
            </div>
        </div>
        <div class="about-carousel" data-about-carousel role="region" aria-roledescription="carousel" aria-label="Tentang Warung Digital Pidie" tabindex="0">
            <div class="about-track" data-about-track>
                <article class="about-slide is-active" data-about-slide role="group" aria-roledescription="slide" aria-label="Tentang Warung Digital Pidie" aria-hidden="false">
                    <div class="about-slide-media"><img src="{{ asset('images/busana-adat-aceh.jpg') }}" alt="Empat perempuan mengenakan pakaian adat Aceh berwarna hitam, merah, dan hijau dengan ornamen emas" decoding="async" draggable="false"></div>
                    <div class="about-slide-content">
                        <span class="about-slide-kicker">Tentang Warung Digital Pidie</span>
                        <h3>Membangun ekonomi lokal melalui <em>digitalisasi</em></h3>
                        <p>Warung Digital Pidie merupakan platform digital yang menghubungkan pelaku UMKM lokal dengan konsumen. Bersama, kita membuka pasar yang lebih luas, menciptakan peluang usaha, dan memperkuat ekonomi masyarakat.</p>
                        <div class="about-slide-support"><i class="bi bi-geo-alt" aria-hidden="true"></i><span>Budaya dan identitas daerah Pidie</span></div>
                    </div>
                </article>
                <article class="about-slide" data-about-slide role="group" aria-roledescription="slide" aria-label="Mendukung UMKM Lokal" aria-hidden="true">
                    <div class="about-slide-media"><img src="{{ asset('images/kupiah-meukeutop.jpg') }}" alt="Pelaku usaha lokal sedang membuat kerajinan kupiah tradisional Aceh" decoding="async" draggable="false"></div>
                    <div class="about-slide-content">
                        <span class="about-slide-kicker">Mendukung UMKM Lokal</span>
                        <h3>Memberdayakan UMKM menuju pasar digital</h3>
                        <p>Warung Digital Pidie hadir untuk membantu pelaku usaha lokal memasarkan produk dengan lebih mudah, meningkatkan jangkauan konsumen, serta membuka peluang pertumbuhan usaha melalui teknologi digital.</p>
                        <div class="about-slide-support"><i class="bi bi-shop-window" aria-hidden="true"></i><span>Tumbuh bersama pelaku usaha lokal</span></div>
                    </div>
                </article>
                <article class="about-slide" data-about-slide role="group" aria-roledescription="slide" aria-label="Produk Unggulan Daerah" aria-hidden="true">
                    <div class="about-slide-media"><img src="{{ asset('images/about-produk-lokal.jpg') }}" alt="Kolase kopi Aceh, apam tradisional Pidie, dan kerajinan kupiah lokal" decoding="async" draggable="false"></div>
                    <div class="about-slide-content">
                        <span class="about-slide-kicker">Produk Unggulan Daerah</span>
                        <h3>Kenalkan produk lokal ke pasar yang lebih luas</h3>
                        <p>Bangga menggunakan produk daerah. Melalui Warung Digital Pidie, produk unggulan masyarakat dapat dikenal lebih luas dan memiliki kesempatan bersaing di pasar digital.</p>
                        <div class="about-slide-support"><i class="bi bi-basket2" aria-hidden="true"></i><span>Kopi, kuliner, kerajinan, dan karya Pidie</span></div>
                    </div>
                </article>
            </div>
            <div class="about-carousel-indicators" role="group" aria-label="Pilih slide">
                <button type="button" aria-label="Tampilkan slide 1: Tentang Warung Digital Pidie" aria-pressed="true" data-about-indicator="0"></button>
                <button type="button" aria-label="Tampilkan slide 2: Mendukung UMKM Lokal" aria-pressed="false" data-about-indicator="1"></button>
                <button type="button" aria-label="Tampilkan slide 3: Produk Unggulan Daerah" aria-pressed="false" data-about-indicator="2"></button>
            </div>
            <div class="about-carousel-controls">
                <button type="button" data-about-previous aria-label="Tampilkan sebelumnya"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
                <button type="button" data-about-next aria-label="Tampilkan berikutnya"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>
</section>

<section class="join-section"><div class="container"><div class="join-panel"><div class="join-decoration"><i class="bi bi-shop"></i></div><div><span class="section-kicker text-gold">Untuk UMKM Pidie</span><h2>UMKM Pidie, Saatnya <em>Naik Kelas!</em></h2><p>Jadikan produk Anda dikenal lebih luas bersama Warung Digital Pidie.</p></div><a href="{{ route('register') }}" class="btn btn-gold btn-lg">Daftarkan Toko Sekarang <i class="bi bi-arrow-up-right ms-2"></i></a></div></div></section>
@push('scripts')
<script>
    (() => {
        const intro = document.getElementById('intro');
        if (!intro) return;

        const enterButton = intro.querySelector('.intro-enter');
        const skipButton = intro.querySelector('.intro-skip');
        const marketIllustration = intro.querySelector('.intro-market');
        const content = intro.querySelector('.intro-content');
        const main = document.querySelector('main');
        let hasSeenIntro = false;

        try {
            hasSeenIntro = window.sessionStorage.getItem('warungPidieIntroSeen') === '1';
        } catch (error) {
            hasSeenIntro = false;
        }

        if (hasSeenIntro) {
            intro.hidden = true;
            return;
        }

        document.documentElement.classList.add('intro-lock');
        document.body.classList.add('intro-lock', 'intro-home-active');
        enterButton.focus();

        const finishIntro = () => {
            intro.hidden = true;
            document.documentElement.classList.remove('intro-lock');
            document.body.classList.remove('intro-lock', 'intro-home-active', 'intro-home-opening');
            if (main) {
                main.setAttribute('tabindex', '-1');
                main.focus();
                main.addEventListener('blur', () => main.removeAttribute('tabindex'), { once: true });
            }
        };

        const rememberIntro = () => {
            try {
                window.sessionStorage.setItem('warungPidieIntroSeen', '1');
            } catch (error) {
                return;
            }
        };

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let isClosing = false;

        const openDoors = () => {
            if (isClosing) return;
            isClosing = true;
            rememberIntro();
            document.body.classList.add('intro-home-opening');
            if (reducedMotion) {
                intro.classList.add('is-fading');
                window.setTimeout(finishIntro, 300);
                return;
            }

            content.classList.add('is-leaving');
            window.setTimeout(() => {
                intro.classList.add('is-fading');
                window.setTimeout(() => {
                    finishIntro();
                }, 800);
            }, 1450);
        };

        enterButton.addEventListener('click', openDoors);
        marketIllustration.addEventListener('click', openDoors);
        skipButton.addEventListener('click', () => {
            if (isClosing) return;
            isClosing = true;
            rememberIntro();
            document.body.classList.add('intro-home-opening');
            intro.classList.add('is-fading');
            window.setTimeout(finishIntro, reducedMotion ? 300 : 800);
        });

        intro.addEventListener('keydown', (event) => {
            if (event.key === 'Tab') {
                const controls = [skipButton, marketIllustration, enterButton];
                const first = controls[0];
                const last = controls[controls.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
                return;
            }

            if ((event.key === 'Enter' || event.key === ' ') &&
                event.target !== enterButton && event.target !== skipButton) {
                event.preventDefault();
                openDoors();
            }
        });

        let pointerStart = null;
        intro.addEventListener('pointerdown', (event) => {
            if (!event.target.closest('.intro-market')) return;
            pointerStart = { x: event.clientX, y: event.clientY };
        });

        intro.addEventListener('pointerup', (event) => {
            if (!pointerStart) return;
            const deltaX = event.clientX - pointerStart.x;
            const deltaY = event.clientY - pointerStart.y;
            pointerStart = null;

            if (Math.abs(deltaX) > 60 && Math.abs(deltaX) > Math.abs(deltaY)) {
                openDoors();
            }
        });

        intro.addEventListener('pointercancel', () => { pointerStart = null; });
    })();
</script>
@endpush
@endsection
