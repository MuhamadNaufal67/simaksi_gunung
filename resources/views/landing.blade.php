@extends('layouts.main')

@section('title', 'Landing SIMAKSI')

@section('content')
<style>
    /* =========================================================
       LANDING PAGE — visual-only, built on partials/simaksi-tokens.
       No routes/controllers/logic touched here.
    ========================================================= */

    .landing-section{ padding: var(--simaksi-space-12) 0; }
    @media (max-width: 575.98px){ .landing-section{ padding: var(--simaksi-space-8) 0; } }

    .landing-divider{ height:1px; margin:0 auto; max-width:100%; background:var(--simaksi-border); }

    /* ---------- Hero (dark band, layered ridges behind the content) ---------- */
    .landing-hero{
        position:relative;
        isolation:isolate;
        overflow:hidden;
        border-radius: var(--simaksi-radius-modal);
        color:#fff;
        background:
            radial-gradient(60% 70% at 85% 10%, rgba(134,239,172,.16), transparent 70%),
            radial-gradient(50% 60% at 10% 0%, rgba(21,128,61,.35), transparent 70%),
            linear-gradient(180deg, var(--simaksi-sidebar) 0%, #103a28 100%);
        padding: clamp(var(--simaksi-space-8), 3.5vw, 56px) clamp(var(--simaksi-space-4), 5vw, 64px) clamp(80px, 8vw, 112px);
    }
    .landing-hero :focus-visible{ outline-color:#fff; }

    .landing-hero-layer{ position:absolute; left:0; right:0; bottom:-24%; height:72%; z-index:-1; pointer-events:none; will-change:transform; }
    .landing-hero-layer svg{ display:block; width:100%; height:100%; }
    .landing-hero-layer--far path{ fill:#2f6f4c; opacity:.45; }
    .landing-hero-layer--mid path{ fill:#1d5a3c; opacity:.8; }
    .landing-hero-layer--near path{ fill:#0e3122; }

    .landing-hero-wrap{ position:relative; }

    .landing-badge{
        display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.18);
        color: #fff;
        border-radius: var(--simaksi-radius-pill);
        padding: var(--simaksi-space-1) var(--simaksi-space-3);
        font-size: var(--simaksi-fs-xs);
        font-weight:700;
        letter-spacing:.04em;
    }
    .landing-badge .dot{ width:8px; height:8px; border-radius:50%; background:#86efac; display:inline-block; box-shadow:0 0 0 4px rgba(134,239,172,.18); }

    .landing-hero-title{
        font-size: var(--simaksi-fs-display);
        line-height: 1.08;
        letter-spacing: -0.03em;
        font-weight: 800;
        color: #fff;
        margin: var(--simaksi-space-4) 0 var(--simaksi-space-4);
        max-width: 15em;
        text-wrap: balance;
    }
    /* the green half gets its own line(s), so no line mixes the two colours */
    .landing-hero-title .accent{ color: #86efac; display:block; text-wrap: balance; }

    .landing-hero-subtitle{
        color: rgba(255,255,255,.88);
        font-size: clamp(var(--simaksi-fs-base), 1rem + .3vw, 1.125rem);
        line-height: var(--simaksi-lh-body);
        max-width: 46ch;
        margin-bottom: var(--simaksi-space-6);
    }

    .landing-hero .btn-hero-outline{ background:transparent; border:1px solid rgba(255,255,255,.6); color:#fff; }
    .landing-hero .btn-hero-outline:hover{ background:rgba(255,255,255,.12); border-color:#fff; color:#fff; }

    /* ---------- Trust chips ---------- */
    .landing-trust-grid{ margin-top: var(--simaksi-space-6); display:flex; flex-wrap:wrap; gap: var(--simaksi-space-2); }
    .landing-trust-chip{
        display:flex; align-items:center; gap:var(--simaksi-space-2);
        font-size: var(--simaksi-fs-sm); font-weight:600; color:#fff;
        background: rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.16);
        border-radius: var(--simaksi-radius-pill); padding: var(--simaksi-space-1) var(--simaksi-space-3);
    }
    .landing-trust-chip i{ color:#86efac; font-size:var(--simaksi-fs-xs); }

    /* ---------- Hero visual card ---------- */
    .landing-visual-card{
        position:relative;
        width:100%;
        height: clamp(400px, 60vh, 540px);
        border-radius: var(--simaksi-radius-card);
        overflow:hidden;
        border: 1px solid rgba(255,255,255,.18);
        box-shadow: 0 0 0 8px rgba(134,239,172,.06), 0 32px 80px rgba(0,0,0,.45);
    }
    .landing-visual-card img{ width:100%; height:100%; object-fit:cover; object-position: 45% 45%; display:block; }
    .landing-visual-card::after{
        content:""; position:absolute; inset:0;
        background: linear-gradient(180deg, rgba(11,36,26,0) 42%, rgba(11,36,26,.82) 100%);
        pointer-events:none;
    }
    .landing-visual-rating{
        position:absolute; top:var(--simaksi-space-4); left:var(--simaksi-space-4); z-index:2;
        background: var(--simaksi-card);
        border-radius: var(--simaksi-radius-control);
        padding: var(--simaksi-space-2) var(--simaksi-space-3);
        box-shadow: var(--simaksi-shadow);
        line-height: var(--simaksi-lh-heading);
    }
    .landing-visual-rating .stars{ color: var(--simaksi-warning-text); font-size: var(--simaksi-fs-xs); display:flex; gap:2px; }
    .landing-visual-rating .label{ font-size: var(--simaksi-fs-xs); font-weight:700; color:var(--simaksi-text); display:block; margin-top:2px; }
    .landing-visual-caption{
        position:absolute; left:var(--simaksi-space-4); right:var(--simaksi-space-4); bottom:var(--simaksi-space-4); z-index:2;
        display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:var(--simaksi-space-2) var(--simaksi-space-3);
    }
    .landing-visual-place{ color:#fff; line-height: var(--simaksi-lh-heading); text-shadow: 0 1px 8px rgba(0,0,0,.35); }
    .landing-visual-place .name{ display:block; font-size: var(--simaksi-fs-lg); font-weight:800; letter-spacing:-.01em; }
    .landing-visual-place .where{ display:block; margin-top:2px; font-size: var(--simaksi-fs-xs); font-weight:600; color: rgba(255,255,255,.85); }
    .landing-visual-place .where i{ color:#86efac; margin-right:4px; }
    .landing-visual-chips{ display:flex; flex-wrap:wrap; gap: var(--simaksi-space-1); }
    .landing-visual-chip{
        display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
        background: var(--simaksi-card);
        color: var(--simaksi-text);
        border-radius: var(--simaksi-radius-pill);
        padding: var(--simaksi-space-1) var(--simaksi-space-3);
        font-size: var(--simaksi-fs-xs);
        font-weight:700;
    }
    .landing-visual-chip i{ color: var(--simaksi-primary); }

    @media (max-width: 991.98px){
        .landing-visual-card{ height: clamp(240px, 52vw, 380px); margin-top: var(--simaksi-space-2); }
    }
    @media (max-width: 575.98px){
        .landing-hero{ border-radius: var(--simaksi-radius-card); }
        .landing-hero-subtitle{ margin-bottom: var(--simaksi-space-6); }
        .landing-trust-grid{ margin-top: var(--simaksi-space-6); }
    }

    /* ---------- Section heading ---------- */
    .landing-eyebrow{ color: var(--simaksi-accent); font-weight:700; font-size: var(--simaksi-fs-xs); letter-spacing:.04em; text-transform:uppercase; }
    .landing-section-title{ font-size: var(--simaksi-fs-3xl); font-weight:800; line-height: 1.15; letter-spacing:-.02em; margin-top: var(--simaksi-space-1); text-wrap: balance; }
    /* breathing room between the hero band and the stats row */
    .landing-hero + .landing-section{ padding-top: var(--simaksi-space-6) !important; }
    .landing-section-sub{ color: var(--simaksi-muted); font-size: var(--simaksi-fs-base); max-width: 56ch; }
    .landing-link{ color: var(--simaksi-accent); font-size: var(--simaksi-fs-sm); display:inline-flex; align-items:center; min-height: var(--simaksi-touch); }
    .landing-link:hover{ color: #14532d; text-decoration: underline !important; }

    /* ---------- Shared card surface for landing blocks ---------- */
    .landing-stat-card,
    .landing-gunung-card,
    .landing-step-card{
        background: var(--simaksi-card);
        border: 1px solid var(--simaksi-border);
        border-radius: var(--simaksi-radius-card);
        box-shadow: var(--simaksi-shadow);
        height:100%;
        transition: border-color .15s ease;
    }
    .landing-gunung-card:hover{ border-color: var(--simaksi-primary); }

    /* ---------- Stats ---------- */
    .landing-stat-card{ padding: var(--simaksi-space-6) var(--simaksi-space-4); text-align:center; }
    .landing-stat-icon{
        width:48px; height:48px; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        background: var(--simaksi-primary-soft); color: var(--simaksi-accent);
        font-size: var(--simaksi-fs-base); margin: 0 auto var(--simaksi-space-3);
    }
    .landing-stat-value{ font-size: var(--simaksi-fs-2xl); font-weight:800; line-height: var(--simaksi-lh-heading); color:var(--simaksi-text); letter-spacing:-.02em; }
    .landing-stat-label{ font-size: var(--simaksi-fs-sm); color:var(--simaksi-muted); font-weight:600; margin-top: var(--simaksi-space-1); }

    /* ---------- Kenapa SIMAKSI (base: plain grid; pinned stage under html.landing-motion) ---------- */
    .landing-features-intro{ margin-bottom: var(--simaksi-space-6); }
    .landing-feature-stage{ display:grid; gap: var(--simaksi-space-3); grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
    .landing-feature-panel{
        background: var(--simaksi-card);
        border: 1px solid var(--simaksi-border);
        border-radius: var(--simaksi-radius-card);
        box-shadow: var(--simaksi-shadow);
        padding: var(--simaksi-space-6);
    }
    .landing-feature-icon{
        width:48px; height:48px; border-radius: var(--simaksi-radius-control);
        display:flex; align-items:center; justify-content:center;
        background: var(--simaksi-primary-soft); color: var(--simaksi-accent);
        font-size: var(--simaksi-fs-lg); margin-bottom: var(--simaksi-space-4);
    }
    .landing-feature-kicker{ font-size: var(--simaksi-fs-xs); font-weight:700; letter-spacing:.08em; color: var(--simaksi-primary); margin-bottom: var(--simaksi-space-1); }
    .landing-feature-title{ font-weight:800; font-size: var(--simaksi-fs-lg); margin-bottom: var(--simaksi-space-2); color:var(--simaksi-text); }
    .landing-feature-desc{ color: var(--simaksi-muted); font-size: var(--simaksi-fs-base); line-height: var(--simaksi-lh-body); margin-bottom:0; }
    .landing-feature-steps,.landing-feature-progress{ display:none; }

    /* ---------- Gunung populer (base: native swipe row) ---------- */
    .landing-gunung-track{
        display:flex; gap: var(--simaksi-space-4);
        overflow-x:auto; overscroll-behavior-x:contain;
        scroll-snap-type:x mandatory; scroll-padding-inline: 2px;
        padding: 2px 2px var(--simaksi-space-4);
        -webkit-overflow-scrolling:touch;
        scrollbar-width:thin; scrollbar-color: var(--simaksi-border) transparent;
    }
    .landing-gunung-card{ flex:0 0 min(80vw, 320px); scroll-snap-align:start; overflow:hidden; display:block; text-decoration:none; color:inherit; transition: border-color var(--simaksi-dur-fast) ease, box-shadow var(--simaksi-dur-base) var(--simaksi-ease); }
    .landing-gunung-card:hover{ box-shadow: var(--simaksi-shadow-lg); }
    .landing-gunung-img-wrap{ overflow:hidden; aspect-ratio: 4 / 3; background: var(--simaksi-bg); }
    .landing-gunung-img{ height:100%; width:100%; object-fit:cover; display:block; transition: transform .6s var(--simaksi-ease); }
    .landing-gunung-card:hover .landing-gunung-img{ transform: scale(1.04); }
    .landing-gunung-body{ padding: var(--simaksi-space-4); }
    .landing-gunung-name{ font-weight:800; color:var(--simaksi-text); margin-bottom: var(--simaksi-space-1); }
    .landing-gunung-meta{ font-size: var(--simaksi-fs-sm); color:var(--simaksi-muted); font-weight:600; display:flex; align-items:center; gap: var(--simaksi-space-2); }
    .landing-gunung-meta i{ color: var(--simaksi-primary); }

    /* ---------- Motion mode: set by partials/landing-motion inside
       gsap.matchMedia (no reduced motion, >= 768px) and removed on revert ---------- */
    @media (min-width: 768px){
        html.landing-motion .landing-features{ min-height: calc(100svh - 72px); display:flex; align-items:center; }
        html.landing-motion .landing-features-layout{ width:100%; display:grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: clamp(var(--simaksi-space-8), 5vw, 80px); align-items:center; }
        html.landing-motion .landing-features-intro{ margin-bottom:0; }
        html.landing-motion .landing-feature-steps{ display:flex; flex-direction:column; gap: var(--simaksi-space-2); list-style:none; padding:0; margin: var(--simaksi-space-8) 0 var(--simaksi-space-4); }
        html.landing-motion .landing-feature-step{ display:flex; align-items:center; gap: var(--simaksi-space-3); font-weight:700; color: var(--simaksi-muted); transition: color var(--simaksi-dur-base) ease; }
        html.landing-motion .landing-feature-step .num{ font-size: var(--simaksi-fs-xs); letter-spacing:.08em; }
        html.landing-motion .landing-feature-step.is-active{ color: var(--simaksi-accent); }
        html.landing-motion .landing-feature-progress{ display:block; height:4px; border-radius: var(--simaksi-radius-pill); background: var(--simaksi-border); overflow:hidden; max-width:280px; }
        html.landing-motion .landing-feature-progress span{ display:block; height:100%; background: var(--simaksi-primary); transform-origin:left center; transform: scaleX(0); }
        html.landing-motion .landing-feature-stage{ display:block; position:relative; height: clamp(300px, 46vh, 400px); }
        html.landing-motion .landing-feature-panel{ position:absolute; inset:0; display:flex; flex-direction:column; justify-content:center; padding: clamp(var(--simaksi-space-8), 4vw, var(--simaksi-space-12)); box-shadow: var(--simaksi-shadow-lg); opacity:0; }
        html.landing-motion .landing-feature-panel:first-child{ opacity:1; }
        html.landing-motion .landing-feature-panel .landing-feature-icon{ width:64px; height:64px; font-size: var(--simaksi-fs-xl); }
        html.landing-motion .landing-feature-panel .landing-feature-title{ font-size: var(--simaksi-fs-3xl); letter-spacing:-.02em; }
        html.landing-motion .landing-feature-panel .landing-feature-desc{ font-size: 1.125rem; max-width: 40ch; }

        html.landing-motion .landing-gunung{ overflow:hidden; min-height: calc(100svh - 72px); display:flex; flex-direction:column; justify-content:center; }
        html.landing-motion .landing-gunung-track{ overflow:visible; scroll-snap-type:none; padding-bottom:0; will-change:transform; }
        html.landing-motion .landing-gunung-card{ flex-basis: clamp(280px, 30vw, 380px); }
    }

    /* ---------- Cara mendaftar ---------- */
    .landing-step-card{ position:relative; padding: var(--simaksi-space-6); }
    .landing-step-num{
        width:40px; height:40px; border-radius: var(--simaksi-radius-control);
        background: var(--simaksi-primary); color:#fff;
        display:flex; align-items:center; justify-content:center;
        font-weight:800; font-size: var(--simaksi-fs-base);
        margin-bottom: var(--simaksi-space-4);
    }
    .landing-step-desc{ line-height: var(--simaksi-lh-body); font-size: var(--simaksi-fs-sm); }

    /* ---------- FAQ ---------- */
    .landing-faq .accordion-item{ border:1px solid var(--simaksi-border); border-radius: var(--simaksi-radius-card) !important; overflow:hidden; margin-bottom: var(--simaksi-space-3); }
    .landing-faq .accordion-button{ font-weight:700; font-size: var(--simaksi-fs-base); min-height: var(--simaksi-touch); padding: var(--simaksi-space-4) var(--simaksi-space-6); color: var(--simaksi-text); }
    .landing-faq .accordion-button:not(.collapsed){ background: var(--simaksi-primary-soft); color: var(--simaksi-accent); box-shadow:none; }
    .landing-faq .accordion-button:focus{ box-shadow:none; }
    .landing-faq .accordion-button:focus-visible{ outline: var(--simaksi-focus-ring); outline-offset:-3px; }
    .landing-faq .accordion-body{ padding: var(--simaksi-space-4) var(--simaksi-space-6); color: var(--simaksi-muted); font-size: var(--simaksi-fs-sm); line-height: var(--simaksi-lh-body); }

    /* ---------- CTA band ---------- */
    .landing-cta{
        border-radius: var(--simaksi-radius-modal);
        padding: var(--simaksi-space-12) var(--simaksi-space-6);
        text-align:center;
        background: var(--simaksi-accent);
        color:#fff;
    }
    .landing-cta h2{ font-weight:800; font-size: var(--simaksi-fs-xl); margin-bottom: var(--simaksi-space-3); color:#fff; }
    .landing-cta p{ color: rgba(255,255,255,.88); max-width: 52ch; margin: 0 auto var(--simaksi-space-6); }
    .landing-cta .btn-light{ background:#fff; border-color:#fff; color: var(--simaksi-accent); }
    .landing-cta .btn-light:hover{ background: var(--simaksi-bg); border-color: var(--simaksi-bg); color: var(--simaksi-accent); }
    .landing-cta :focus-visible{ outline-color:#fff; }
    @media (max-width: 575.98px){ .landing-cta{ padding: var(--simaksi-space-8) var(--simaksi-space-4); } }

    /* ---------- Landing footer (page-scoped) ---------- */
    .landing-footer-card{
        background: var(--simaksi-card);
        border:1px solid var(--simaksi-border);
        border-radius: var(--simaksi-radius-card);
        padding: var(--simaksi-space-8) var(--simaksi-space-6) var(--simaksi-space-6);
    }
    .landing-footer-brand{ display:flex; align-items:center; gap: var(--simaksi-space-2); font-weight:800; font-size: var(--simaksi-fs-lg); color:var(--simaksi-text); margin-bottom: var(--simaksi-space-3); }
    .landing-footer-brand i{ color: var(--simaksi-primary); }
    .landing-footer-desc{ color: var(--simaksi-muted); font-size: var(--simaksi-fs-sm); line-height: var(--simaksi-lh-body); max-width: 32ch; }
    .landing-footer-heading{ font-weight:700; font-size: var(--simaksi-fs-xs); text-transform:uppercase; letter-spacing:.05em; color: var(--simaksi-text); margin-bottom: var(--simaksi-space-2); }
    .landing-footer-links{ list-style:none; padding:0; margin:0; display:flex; flex-direction:column; }
    .landing-footer-links a{ display:inline-flex; align-items:center; min-height: var(--simaksi-touch); color: var(--simaksi-muted); text-decoration:none; font-size: var(--simaksi-fs-sm); font-weight:600; }
    .landing-footer-links a:hover{ color: var(--simaksi-accent); text-decoration:underline; }
    .landing-footer-links span{ display:inline-flex; align-items:center; min-height: var(--simaksi-touch); color: var(--simaksi-muted); font-size: var(--simaksi-fs-sm); font-weight:600; }
    .landing-footer-bottom{ border-top:1px solid var(--simaksi-border); margin-top: var(--simaksi-space-6); padding-top: var(--simaksi-space-4); text-align:center; font-size: var(--simaksi-fs-sm); color: var(--simaksi-muted); }
</style>

<section class="landing-hero" data-hero aria-labelledby="landingHeroTitle">
    @include('partials.landing-hero-ridges')

    <div class="landing-hero-wrap">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-12 col-lg-7">
                <span class="landing-badge"><span class="dot"></span> SIMAKSI Gunung</span>

                <h1 class="landing-hero-title" id="landingHeroTitle">
                    Kelola perizinan pendakian Anda <span class="accent">lebih rapi <span class="text-nowrap">dan terpercaya</span></span>
                </h1>

                <p class="landing-hero-subtitle">
                    Temukan gunung populer, pilih rute resmi, dan selesaikan SIMAKSI dalam satu platform yang ringkas, modern, dan mudah dipantau statusnya.
                </p>

                <div class="d-flex flex-column flex-sm-row gap-2 gap-sm-3 landing-hero-actions">
                    <a href="{{ route('register') }}" class="btn btn-simaksi-primary fw-bold">
                        <i class="fa fa-file-signature me-2"></i> Daftar Sekarang
                    </a>
                    <a href="{{ route('gunung.index') }}" class="btn btn-hero-outline fw-bold">
                        <i class="fa fa-mountain me-2"></i> Jelajahi Gunung
                    </a>
                </div>

                <div class="landing-trust-grid">
                    <div class="landing-trust-chip"><i class="fa fa-circle-check"></i> Rute Resmi</div>
                    <div class="landing-trust-chip"><i class="fa fa-circle-check"></i> Data Terintegrasi</div>
                    <div class="landing-trust-chip"><i class="fa fa-circle-check"></i> Proses Cepat</div>
                    <div class="landing-trust-chip"><i class="fa fa-circle-check"></i> Aman</div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="landing-visual-card">
                    <div class="landing-visual-rating">
                        <span class="stars" role="img" aria-label="5 bintang"><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i></span>
                        <span class="label">Gunung Populer</span>
                    </div>
                    <img src="{{ asset('images/hero-merapi.jpg') }}" alt="Gunung Merapi diterpa cahaya matahari pagi" width="1200" height="900" fetchpriority="high">
                    <div class="landing-visual-caption">
                        <div class="landing-visual-place">
                            <span class="name">Gunung Merapi</span>
                            <span class="where"><i class="fa fa-location-dot" aria-hidden="true"></i>Jawa Tengah &amp; DI Yogyakarta</span>
                        </div>
                        <div class="landing-visual-chips">
                            <span class="landing-visual-chip"><i class="fa fa-route"></i> Rute Resmi</span>
                            <span class="landing-visual-chip"><i class="fa fa-circle-check"></i> SIMAKSI Ready</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-section pt-0">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <div class="landing-stat-card">
                <div class="landing-stat-icon"><i class="fa fa-mountain"></i></div>
                <div class="landing-stat-value">15+</div>
                <div class="landing-stat-label">Gunung Terdaftar</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="landing-stat-card">
                <div class="landing-stat-icon"><i class="fa fa-route"></i></div>
                <div class="landing-stat-value">100%</div>
                <div class="landing-stat-label">Rute Resmi</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="landing-stat-card">
                <div class="landing-stat-icon"><i class="fa fa-signal"></i></div>
                <div class="landing-stat-value">24/7</div>
                <div class="landing-stat-label">Pantau Status</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="landing-stat-card">
                <div class="landing-stat-icon"><i class="fa fa-layer-group"></i></div>
                <div class="landing-stat-value">1</div>
                <div class="landing-stat-label">Platform Terpadu</div>
            </div>
        </div>
    </div>
</section>

<div class="container"><div class="landing-divider"></div></div>

@php
    $landingFeatures = [
        ['icon' => 'fa-check-circle', 'title' => 'Pendaftaran Mudah', 'desc' => 'Form terstruktur untuk mempercepat proses dan mengurangi kesalahan input.'],
        ['icon' => 'fa-lock', 'title' => 'Aman & Terpercaya', 'desc' => 'Status dipantau dari dashboard, sehingga Anda selalu tahu progresnya.'],
        ['icon' => 'fa-compass', 'title' => 'Panduan Lengkap', 'desc' => 'Panduan keselamatan dan alur pendakian yang praktis sebelum berangkat.'],
    ];
@endphp
<section class="landing-section landing-features" data-feature-pin aria-labelledby="featuresTitle">
    <div class="landing-features-layout">
        <div class="landing-features-intro">
            <div class="landing-eyebrow">Kenapa SIMAKSI</div>
            <h2 class="landing-section-title mb-2" id="featuresTitle">Dirancang agar proses pendakian lebih tertata</h2>
            <p class="landing-section-sub mb-0">Fokus pada kejelasan informasi dan alur yang ringkas, dari pendaftaran hingga hari pendakian.</p>

            {{-- Step indicator: only shown while the section is pinned (html.landing-motion) --}}
            <ol class="landing-feature-steps" aria-hidden="true">
                @foreach ($landingFeatures as $i => $feature)
                    <li class="landing-feature-step" data-feature-step><span class="num">{{ sprintf('%02d', $i + 1) }}</span> {{ $feature['title'] }}</li>
                @endforeach
            </ol>
            <div class="landing-feature-progress" aria-hidden="true"><span data-feature-progress></span></div>
        </div>

        <div class="landing-feature-stage" data-feature-stage>
            @foreach ($landingFeatures as $i => $feature)
                <article class="landing-feature-panel" data-feature-panel>
                    <div class="landing-feature-icon"><i class="fa {{ $feature['icon'] }}" aria-hidden="true"></i></div>
                    <div class="landing-feature-kicker">{{ sprintf('%02d', $i + 1) }} / {{ sprintf('%02d', count($landingFeatures)) }}</div>
                    <h3 class="landing-feature-title">{{ $feature['title'] }}</h3>
                    <p class="landing-feature-desc">{{ $feature['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<div class="container"><div class="landing-divider"></div></div>

@php
    // Photos >= 640px wide only (low-res Rinjani/Bromo dropped, see design spec 5.3).
    $landingGunung = [
        ['name' => 'Merapi',  'region' => 'Jawa Tengah & DIY',        'file' => 'GunungMerapi.jpg',   'w' => 1500, 'h' => 1125],
        ['name' => 'Lawu',    'region' => 'Jawa Tengah & Jawa Timur', 'file' => 'GunungLawu.jpg',     'w' => 1200, 'h' => 800],
        ['name' => 'Arjuno',  'region' => 'Jawa Timur',               'file' => 'arjuno.jpg',         'w' => 1600, 'h' => 900],
        ['name' => 'Ceremai', 'region' => 'Jawa Barat',               'file' => 'GunungCeremai.jpg',  'w' => 1024, 'h' => 512],
        ['name' => 'Slamet',  'region' => 'Jawa Tengah',              'file' => 'GunungSlamet.jpg',   'w' => 725,  'h' => 600],
        ['name' => 'Kerinci', 'region' => 'Jambi',                    'file' => 'Gunung_Kerinci.png', 'w' => 785,  'h' => 457],
        ['name' => 'Agung',   'region' => 'Bali',                     'file' => 'GunungAgung.jpg',    'w' => 640,  'h' => 471],
        ['name' => 'Merbabu', 'region' => 'Jawa Tengah',              'file' => 'GunungMerbabu.jpg',  'w' => 640,  'h' => 480],
    ];
@endphp
<section class="landing-section landing-gunung" data-hscroll aria-labelledby="gunungTitle">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <div class="landing-eyebrow">Destinasi</div>
            <h2 class="landing-section-title mb-0" id="gunungTitle">Gunung Populer</h2>
        </div>
        <a href="{{ route('gunung.index') }}" class="text-decoration-none fw-bold landing-link">
            Lihat semua gunung <i class="fa fa-arrow-right ms-1" aria-hidden="true"></i>
        </a>
    </div>

    <div class="landing-gunung-track" data-hscroll-track>
        @foreach ($landingGunung as $g)
            <a href="{{ route('gunung.index') }}" class="landing-gunung-card">
                <div class="landing-gunung-img-wrap">
                    <img src="{{ asset('images/gunung/'.$g['file']) }}" alt="Gunung {{ $g['name'] }}" class="landing-gunung-img" width="{{ $g['w'] }}" height="{{ $g['h'] }}" loading="lazy" decoding="async">
                </div>
                <div class="landing-gunung-body">
                    <div class="landing-gunung-name">Gunung {{ $g['name'] }}</div>
                    <div class="landing-gunung-meta"><i class="fa fa-location-dot" aria-hidden="true"></i> {{ $g['region'] }}</div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<div class="container"><div class="landing-divider"></div></div>

<section class="landing-section">
    <div class="landing-eyebrow">Alur</div>
    <div class="landing-section-title mb-4">Cara Mendaftar</div>

    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-3">
            <div class="landing-step-card">
                <div class="landing-step-num">1</div>
                <div class="fw-bold mb-1">Pilih Gunung</div>
                <p class="text-muted mb-0 landing-step-desc">Jelajahi daftar gunung dan pilih tujuan pendakian Anda.</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="landing-step-card">
                <div class="landing-step-num">2</div>
                <div class="fw-bold mb-1">Pilih Rute</div>
                <p class="text-muted mb-0 landing-step-desc">Lihat detail rute resmi yang tersedia untuk gunung tersebut.</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="landing-step-card">
                <div class="landing-step-num">3</div>
                <div class="fw-bold mb-1">Isi SIMAKSI</div>
                <p class="text-muted mb-0 landing-step-desc">Lengkapi formulir pendaftaran dan data identitas dengan mudah.</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
            <div class="landing-step-card">
                <div class="landing-step-num">4</div>
                <div class="fw-bold mb-1">Pantau Status</div>
                <p class="text-muted mb-0 landing-step-desc">Cek status pendaftaran langsung dari dashboard Anda.</p>
            </div>
        </div>
    </div>
</section>

<div class="container"><div class="landing-divider"></div></div>

<section class="landing-section">
    <div class="landing-eyebrow">Bantuan</div>
    <div class="landing-section-title mb-4">Pertanyaan yang Sering Diajukan</div>

    <div class="accordion landing-faq" id="landingFaqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqSatu">
                    Apa itu SIMAKSI?
                </button>
            </h2>
            <div id="faqSatu" class="accordion-collapse collapse show" data-bs-parent="#landingFaqAccordion">
                <div class="accordion-body">
                    SIMAKSI adalah platform untuk mengelola perizinan pendakian gunung secara digital, mulai dari pemilihan gunung dan rute hingga pemantauan status pendaftaran.
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqDua">
                    Bagaimana cara mendaftar pendakian?
                </button>
            </h2>
            <div id="faqDua" class="accordion-collapse collapse" data-bs-parent="#landingFaqAccordion">
                <div class="accordion-body">
                    Buat akun terlebih dahulu, lalu pilih gunung dan rute yang tersedia, kemudian lengkapi formulir SIMAKSI melalui dashboard Anda.
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTiga">
                    Apakah saya bisa memantau status pendaftaran?
                </button>
            </h2>
            <div id="faqTiga" class="accordion-collapse collapse" data-bs-parent="#landingFaqAccordion">
                <div class="accordion-body">
                    Bisa. Setiap status pendaftaran dapat dipantau secara real-time melalui dashboard setelah Anda login.
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqEmpat">
                    Apakah rute yang ditampilkan resmi?
                </button>
            </h2>
            <div id="faqEmpat" class="accordion-collapse collapse" data-bs-parent="#landingFaqAccordion">
                <div class="accordion-body">
                    Ya, seluruh rute yang ditampilkan merupakan rute resmi yang dikurasi untuk masing-masing gunung.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="landing-section pt-0">
    <div class="landing-cta">
        <h2>Siap memulai pendakian Anda?</h2>
        <p>Daftarkan diri Anda sekarang dan nikmati proses SIMAKSI yang lebih rapi, jelas, dan mudah dipantau.</p>
        <a href="{{ route('register') }}" class="btn btn-light">
            <i class="fa fa-file-signature me-2"></i> Daftar Sekarang
        </a>
    </div>
</section>

<section class="landing-section pt-0">
    <div class="landing-footer-card">
        <div class="row g-4">
            <div class="col-12 col-lg-4">
                <div class="landing-footer-brand"><i class="fa fa-mountain-sun"></i> SIMAKSI.COM</div>
                <p class="landing-footer-desc">Platform pengelolaan perizinan pendakian gunung yang modern, rapi, dan mudah dipantau.</p>
            </div>
            <div class="col-6 col-lg-2">
                <div class="landing-footer-heading">Tentang</div>
                <ul class="landing-footer-links">
                    <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('gunung.index') }}">Daftar Gunung</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="landing-footer-heading">Panduan</div>
                <ul class="landing-footer-links">
                    <li><a href="{{ route('panduan') }}">Cara Mendaftar</a></li>
                    <li><span>Keselamatan</span></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="landing-footer-heading">Kontak</div>
                <ul class="landing-footer-links">
                    <li><a href="mailto:info@simaksi.com">info@simaksi.com</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="landing-footer-heading">GitHub</div>
                <ul class="landing-footer-links">
                    <li><a href="https://github.com/MuhamadNaufal67" target="_blank" rel="noopener"><i class="fa-brands fa-github me-1"></i> Repository</a></li>
                </ul>
            </div>
        </div>
        <div class="landing-footer-bottom">
            &copy; {{ date('Y') }} SIMAKSI.COM — Seluruh hak cipta dilindungi.
        </div>
    </div>
</section>
@endsection

@push('scripts')
    @include('partials.landing-motion')
@endpush
