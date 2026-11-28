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

    /* ---------- Hero region ---------- */
    .landing-hero-region{
        position:relative;
        padding: var(--simaksi-space-8) var(--simaksi-space-6);
        border-radius: var(--simaksi-radius-modal);
        background: var(--simaksi-card);
        border: 1px solid var(--simaksi-border);
        overflow:hidden;
    }
    .landing-hero-glow{ position:absolute; border-radius:50%; filter: blur(64px); pointer-events:none; background: var(--simaksi-primary-soft); }
    .landing-hero-glow.g1{ width:320px; height:320px; top:-136px; left:-88px; }
    .landing-hero-glow.g2{ width:288px; height:288px; bottom:-144px; right:-72px; }
    .landing-hero-glow.g3{ display:none; }

    .landing-hero-wrap{ position:relative; z-index:1; }

    .landing-badge{
        display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
        background: var(--simaksi-primary-soft);
        color: var(--simaksi-accent);
        border-radius: var(--simaksi-radius-pill);
        padding: var(--simaksi-space-1) var(--simaksi-space-3);
        font-size: var(--simaksi-fs-xs);
        font-weight:700;
    }
    .landing-badge .dot{ width:8px; height:8px; border-radius:50%; background:var(--simaksi-primary); display:inline-block; }

    .landing-hero-title{
        font-size: clamp(var(--simaksi-fs-xl), 4vw, var(--simaksi-fs-2xl));
        line-height: var(--simaksi-lh-heading);
        letter-spacing: -0.02em;
        font-weight: 800;
        color: var(--simaksi-text);
        margin: var(--simaksi-space-4) 0 var(--simaksi-space-3);
    }
    .landing-hero-title .accent{ color: var(--simaksi-primary); }

    .landing-hero-subtitle{
        color: var(--simaksi-muted);
        font-size: var(--simaksi-fs-base);
        line-height: var(--simaksi-lh-body);
        max-width: 44ch;
        margin-bottom: var(--simaksi-space-6);
    }

    /* ---------- Trust chips ---------- */
    .landing-trust-grid{ margin-top: var(--simaksi-space-6); display:flex; flex-wrap:wrap; gap: var(--simaksi-space-2) var(--simaksi-space-3); }
    .landing-trust-chip{
        display:flex; align-items:center; gap:var(--simaksi-space-2);
        font-size: var(--simaksi-fs-sm); font-weight:600; color:var(--simaksi-text);
        background: var(--simaksi-bg); border:1px solid var(--simaksi-border);
        border-radius: var(--simaksi-radius-pill); padding: var(--simaksi-space-1) var(--simaksi-space-3);
    }
    .landing-trust-chip i{ color:var(--simaksi-primary); font-size:var(--simaksi-fs-xs); }

    /* ---------- Hero visual card ---------- */
    .landing-visual-card{
        position:relative;
        border-radius: var(--simaksi-radius-card);
        overflow:hidden;
        border: 1px solid var(--simaksi-border);
        box-shadow: var(--simaksi-shadow);
        aspect-ratio: 4 / 5;
        max-height: 456px;
    }
    .landing-visual-card img{ width:100%; height:100%; object-fit:cover; display:block; }
    .landing-visual-card::after{
        content:""; position:absolute; inset:0;
        background: linear-gradient(180deg, rgba(11,36,26,0) 48%, rgba(11,36,26,.56) 100%);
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
    .landing-visual-caption{ position:absolute; left:var(--simaksi-space-4); right:var(--simaksi-space-4); bottom:var(--simaksi-space-4); z-index:1; }
    .landing-visual-chip{
        display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
        background: var(--simaksi-card);
        color: var(--simaksi-text);
        border-radius: var(--simaksi-radius-pill);
        padding: var(--simaksi-space-1) var(--simaksi-space-3);
        font-size: var(--simaksi-fs-xs);
        font-weight:700;
        margin: var(--simaksi-space-1) var(--simaksi-space-1) var(--simaksi-space-1) 0;
    }
    .landing-visual-chip i{ color: var(--simaksi-primary); }

    @media (max-width: 991.98px){
        .landing-hero-region{ padding: var(--simaksi-space-6) var(--simaksi-space-4); }
        .landing-visual-card{ max-height: 296px; aspect-ratio: 16/10; margin-top: var(--simaksi-space-6); }
    }

    /* ---------- Section heading ---------- */
    .landing-eyebrow{ color: var(--simaksi-primary); font-weight:700; font-size: var(--simaksi-fs-xs); letter-spacing:.04em; text-transform:uppercase; }
    .landing-section-title{ font-size: clamp(var(--simaksi-fs-lg), 2.4vw, var(--simaksi-fs-xl)); font-weight:800; line-height: var(--simaksi-lh-heading); letter-spacing:-.01em; margin-top: var(--simaksi-space-1); }
    .landing-section-sub{ color: var(--simaksi-muted); font-size: var(--simaksi-fs-base); max-width: 56ch; }
    .landing-link{ color: var(--simaksi-primary); font-size: var(--simaksi-fs-sm); display:inline-flex; align-items:center; min-height: var(--simaksi-touch); }
    .landing-link:hover{ color: var(--simaksi-accent); text-decoration: underline !important; }

    /* ---------- Shared card surface for landing blocks ---------- */
    .landing-stat-card,
    .landing-feature-card,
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

    /* ---------- Feature card ---------- */
    .landing-feature-card{ padding: var(--simaksi-space-6); }
    .landing-feature-icon{
        width:48px; height:48px; border-radius: var(--simaksi-radius-control);
        display:flex; align-items:center; justify-content:center;
        background: var(--simaksi-primary-soft); color: var(--simaksi-accent);
        font-size: var(--simaksi-fs-lg); margin-bottom: var(--simaksi-space-4);
    }
    .landing-feature-title{ font-weight:800; font-size: var(--simaksi-fs-base); margin-bottom: var(--simaksi-space-2); color:var(--simaksi-text); }
    .landing-feature-desc{ color: var(--simaksi-muted); font-size: var(--simaksi-fs-sm); line-height: var(--simaksi-lh-body); margin-bottom:0; }

    /* ---------- Gunung populer ---------- */
    .landing-gunung-card{ overflow:hidden; display:block; text-decoration:none; color:inherit; }
    .landing-gunung-img-wrap{ overflow:hidden; height:168px; }
    .landing-gunung-img{ height:168px; width:100%; object-fit:cover; display:block; }
    .landing-gunung-body{ padding: var(--simaksi-space-4); }
    .landing-gunung-name{ font-weight:700; color:var(--simaksi-text); margin-bottom: var(--simaksi-space-1); }
    .landing-gunung-meta{ font-size: var(--simaksi-fs-sm); color:var(--simaksi-muted); font-weight:600; }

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

<section class="landing-hero-region">
    <span class="landing-hero-glow g1"></span>
    <span class="landing-hero-glow g2"></span>
    <span class="landing-hero-glow g3"></span>

    <div class="landing-hero-wrap">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-12 col-lg-6">
                <span class="landing-badge"><span class="dot"></span> SIMAKSI Gunung</span>

                <h1 class="landing-hero-title">
                    Kelola perizinan pendakian Anda <span class="accent">lebih rapi dan terpercaya</span>
                </h1>

                <p class="landing-hero-subtitle">
                    Temukan gunung populer, pilih rute resmi, dan selesaikan SIMAKSI dalam satu platform yang ringkas, modern, dan mudah dipantau statusnya.
                </p>

                <div class="d-flex flex-column flex-sm-row gap-2 gap-sm-3 landing-hero-actions">
                    <a href="{{ route('register') }}" class="btn btn-simaksi-primary fw-bold">
                        <i class="fa fa-file-signature me-2"></i> Daftar Sekarang
                    </a>
                    <a href="{{ route('gunung.index') }}" class="btn btn-simaksi-outline fw-bold">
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

            <div class="col-12 col-lg-6">
                <div class="landing-visual-card">
                    <div class="landing-visual-rating">
                        <span class="stars" role="img" aria-label="5 bintang"><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i><i class="fas fa-star" aria-hidden="true"></i></span>
                        <span class="label">Gunung Populer</span>
                    </div>
                    <img src="{{ asset('images/gunung/Gunung_semeru.jpg') }}" alt="Gunung Semeru">
                    <div class="landing-visual-caption">
                        <span class="landing-visual-chip"><i class="fa fa-route"></i> Rute Resmi</span>
                        <span class="landing-visual-chip"><i class="fa fa-circle-check"></i> SIMAKSI Ready</span>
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

<section class="landing-section">
    <div class="landing-eyebrow">Kenapa SIMAKSI</div>
    <div class="landing-section-title mb-2">Dirancang agar proses pendakian lebih tertata</div>
    <p class="landing-section-sub mb-4">Fokus pada kejelasan informasi dan alur yang ringkas, dari pendaftaran hingga hari pendakian.</p>

    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="landing-feature-card">
                <div class="landing-feature-icon"><i class="fa fa-check-circle"></i></div>
                <div class="landing-feature-title">Pendaftaran Mudah</div>
                <p class="landing-feature-desc">Form terstruktur untuk mempercepat proses dan mengurangi kesalahan input.</p>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="landing-feature-card">
                <div class="landing-feature-icon"><i class="fa fa-lock"></i></div>
                <div class="landing-feature-title">Aman &amp; Terpercaya</div>
                <p class="landing-feature-desc">Status dipantau dari dashboard, sehingga Anda selalu tahu progresnya.</p>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="landing-feature-card">
                <div class="landing-feature-icon"><i class="fa fa-compass"></i></div>
                <div class="landing-feature-title">Panduan Lengkap</div>
                <p class="landing-feature-desc">Panduan keselamatan dan alur pendakian yang praktis sebelum berangkat.</p>
            </div>
        </div>
    </div>
</section>

<div class="container"><div class="landing-divider"></div></div>

<section class="landing-section">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <div class="landing-eyebrow">Destinasi</div>
            <div class="landing-section-title">Gunung Populer</div>
        </div>
        <a href="{{ route('gunung.index') }}" class="text-decoration-none fw-bold landing-link">
            Lihat semua gunung <i class="fa fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('gunung.index') }}" class="landing-gunung-card">
                <div class="landing-gunung-img-wrap">
                    <img src="{{ asset('images/gunung/GunungRinjani.jpg') }}" alt="Gunung Rinjani" class="landing-gunung-img">
                </div>
                <div class="landing-gunung-body">
                    <div class="landing-gunung-name">Gunung Rinjani</div>
                    <div class="landing-gunung-meta">Nusa Tenggara Barat</div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('gunung.index') }}" class="landing-gunung-card">
                <div class="landing-gunung-img-wrap">
                    <img src="{{ asset('images/gunung/GunungBromo.jpg') }}" alt="Gunung Bromo" class="landing-gunung-img">
                </div>
                <div class="landing-gunung-body">
                    <div class="landing-gunung-name">Gunung Bromo</div>
                    <div class="landing-gunung-meta">Jawa Timur</div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('gunung.index') }}" class="landing-gunung-card">
                <div class="landing-gunung-img-wrap">
                    <img src="{{ asset('images/gunung/GunungMerbabu.jpg') }}" alt="Gunung Merbabu" class="landing-gunung-img">
                </div>
                <div class="landing-gunung-body">
                    <div class="landing-gunung-name">Gunung Merbabu</div>
                    <div class="landing-gunung-meta">Jawa Tengah</div>
                </div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ route('gunung.index') }}" class="landing-gunung-card">
                <div class="landing-gunung-img-wrap">
                    <img src="{{ asset('images/gunung/Gunung_Kerinci.png') }}" alt="Gunung Kerinci" class="landing-gunung-img">
                </div>
                <div class="landing-gunung-body">
                    <div class="landing-gunung-name">Gunung Kerinci</div>
                    <div class="landing-gunung-meta">Jambi</div>
                </div>
            </a>
        </div>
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
