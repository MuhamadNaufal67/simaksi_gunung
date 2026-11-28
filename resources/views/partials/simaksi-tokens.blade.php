{{--
    SIMAKSI design tokens + shared component styles.
    Single source of truth, included by layouts.main, admin.layouts.app,
    auth.login and auth.register. Layout-specific chrome (navbar, sidebar)
    stays in each layout and consumes these tokens.

    Scale: spacing 8/12/16/24/32/48px; radius control 10px, card 16px,
    modal 20px, pill 999px; type 12/14/16/20/24/32px, body line-height 1.6,
    headings 1.25. Every text/background pair used here is >= 4.5:1.
--}}
<style>
    :root{
        /* ===== Palette (source of truth) ===== */
        --simaksi-primary:#15803d;
        --simaksi-accent:#166534;
        --simaksi-bg:#f5faf7;
        --simaksi-card:#ffffff;
        --simaksi-border:#dfe9e3;
        --simaksi-muted:#64748b;
        --simaksi-text:#0f172a;
        --simaksi-sidebar:#0b241a;
        --simaksi-primary-soft:rgba(21,128,61,.12);

        /* ===== Status (text / soft background) ===== */
        --simaksi-success-text:var(--simaksi-accent);
        --simaksi-success-bg:#dcfce7;
        --simaksi-warning-text:#92400e;
        --simaksi-warning-bg:#fef3c7;
        --simaksi-info-text:#075985;
        --simaksi-info-bg:#e0f2fe;
        --simaksi-danger-text:#b91c1c;
        --simaksi-danger-bg:#fee2e2;

        /* ===== Spacing ===== */
        --simaksi-space-1:4px;
        --simaksi-space-2:8px;
        --simaksi-space-3:12px;
        --simaksi-space-4:16px;
        --simaksi-space-6:24px;
        --simaksi-space-8:32px;
        --simaksi-space-12:48px;

        /* ===== Radius ===== */
        --simaksi-radius-control:10px;
        --simaksi-radius-card:16px;
        --simaksi-radius-modal:20px;
        --simaksi-radius-pill:999px;

        /* ===== Typography ===== */
        --simaksi-font:'Plus Jakarta Sans','Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
        --simaksi-fs-xs:.75rem;   /* 12px */
        --simaksi-fs-sm:.875rem;  /* 14px */
        --simaksi-fs-base:1rem;   /* 16px */
        --simaksi-fs-lg:1.25rem;  /* 20px */
        --simaksi-fs-xl:1.5rem;   /* 24px */
        --simaksi-fs-2xl:2rem;    /* 32px */
        --simaksi-lh-body:1.6;
        --simaksi-lh-heading:1.25;

        /* ===== Elevation & interaction ===== */
        --simaksi-shadow:0 1px 2px rgba(15,23,42,.06), 0 4px 16px rgba(15,23,42,.06);
        --simaksi-focus-ring:3px solid var(--simaksi-primary);
        --simaksi-touch:44px;
        --simaksi-touch-compact:36px;

        /* ===== Aliases kept for existing pages (do not use in new code) ===== */
        --simaksi-primary-2:var(--simaksi-primary);
        --simaksi-primary-hover:var(--simaksi-accent);
        --simaksi-radius:var(--simaksi-radius-card);
        --simaksi-radius-sm:var(--simaksi-radius-control);
        --simaksi-shadow-md:var(--simaksi-shadow);

        /* ===== Bootstrap 5.3 bridge ===== */
        --bs-body-font-family:var(--simaksi-font);
        --bs-body-font-size:var(--simaksi-fs-base);
        --bs-body-line-height:var(--simaksi-lh-body);
        --bs-body-color:var(--simaksi-text);
        --bs-body-bg:var(--simaksi-bg);
        --bs-secondary-color:var(--simaksi-muted);
        --bs-border-color:var(--simaksi-border);
        --bs-border-radius:var(--simaksi-radius-control);
        --bs-primary-rgb:21,128,61;
        --bs-success-rgb:22,101,52;
        --bs-danger-rgb:185,28,28;
        --bs-link-color:var(--simaksi-primary);
        --bs-link-color-rgb:21,128,61;
        --bs-link-hover-color:var(--simaksi-accent);
        --bs-link-hover-color-rgb:22,101,52;
    }

    *{box-sizing:border-box;}

    body{
        background:var(--simaksi-bg);
        color:var(--simaksi-text);
        font-family:var(--simaksi-font);
        font-size:var(--simaksi-fs-base);
        line-height:var(--simaksi-lh-body);
    }

    h1,h2,h3,h4,h5,h6{font-weight:700; letter-spacing:-.01em; line-height:var(--simaksi-lh-heading);}
    h1{font-size:var(--simaksi-fs-2xl);}
    h2{font-size:var(--simaksi-fs-xl);}
    h3,h4{font-size:var(--simaksi-fs-lg);}
    h5{font-size:var(--simaksi-fs-base);}
    h6{font-size:var(--simaksi-fs-sm);}
    small,.small{font-size:var(--simaksi-fs-sm);}
    .h1,.h2,.h3,.h4,.h5,.h6{line-height:var(--simaksi-lh-heading);}
    .h1{font-size:var(--simaksi-fs-2xl);}
    .h2{font-size:var(--simaksi-fs-xl);}
    .h3,.h4{font-size:var(--simaksi-fs-lg);}
    .h5{font-size:var(--simaksi-fs-base);}
    .h6{font-size:var(--simaksi-fs-sm);}
    hr{border-color:var(--simaksi-border); opacity:1;}

    /* ===== Accessibility ===== */
    :focus-visible{outline:var(--simaksi-focus-ring); outline-offset:2px;}
    .btn:focus-visible,.form-control:focus-visible,.form-select:focus-visible,.form-check-input:focus-visible,.page-link:focus-visible,.nav-link:focus-visible,.btn-close:focus-visible{outline:var(--simaksi-focus-ring); outline-offset:2px; box-shadow:none;}
    @media (prefers-reduced-motion: reduce){
        *,*::before,*::after{animation-duration:.01ms !important; animation-iteration-count:1 !important; transition-duration:.01ms !important; scroll-behavior:auto !important;}
        .btn:hover,.card-simaksi:hover,.stat-card:hover{transform:none !important;}
    }

    /* ===== Cards ===== */
    .card{background:var(--simaksi-card); border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-card); box-shadow:var(--simaksi-shadow);}
    .card-header{background:transparent; border-bottom:1px solid var(--simaksi-border); font-weight:700; padding:var(--simaksi-space-4) var(--simaksi-space-6);}
    .card-body{padding:var(--simaksi-space-6);}
    .card-footer{background:transparent; border-top:1px solid var(--simaksi-border); padding:var(--simaksi-space-4) var(--simaksi-space-6);}
    .card-simaksi{background:var(--simaksi-card); border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-card); box-shadow:var(--simaksi-shadow); transition:border-color .15s ease;}
    .card-simaksi:hover{border-color:var(--simaksi-primary);}
    /* one elevation level, even when markup adds Bootstrap shadow utilities */
    .card.shadow,.card.shadow-sm,.alert.shadow-sm{box-shadow:var(--simaksi-shadow) !important;}
    /* header band used by admin pages (was undefined on some pages) */
    .bg-gradient-primary{background:var(--simaksi-accent) !important; color:#fff;}
    .bg-gradient-primary .opacity-75{opacity:1 !important; color:rgba(255,255,255,.88);}
    .bg-gradient-primary :focus-visible{outline-color:#fff;}
    .form-group{margin-bottom:var(--simaksi-space-4);}
    .modal-content{border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-modal); box-shadow:var(--simaksi-shadow);}
    .modal-header,.modal-footer{border-color:var(--simaksi-border);}
    @media (max-width: 575.98px){
        .card-body{padding:var(--simaksi-space-4);}
        .card-header,.card-footer{padding:var(--simaksi-space-3) var(--simaksi-space-4);}
    }

    /* ===== Buttons ===== */
    .btn{
        display:inline-flex; align-items:center; justify-content:center; gap:var(--simaksi-space-2);
        min-height:var(--simaksi-touch);
        padding:10px var(--simaksi-space-4);
        border-radius:var(--simaksi-radius-control);
        font-size:var(--simaksi-fs-sm); font-weight:700; line-height:1.25;
        transition:background-color .15s ease, border-color .15s ease, color .15s ease;
    }
    .btn.text-start{justify-content:flex-start;}
    /* Buttons are controls: one radius everywhere, even when markup adds rounded-* utilities */
    .btn.rounded-3,.btn.rounded-4,.btn.rounded-pill{border-radius:var(--simaksi-radius-control) !important;}
    .btn-sm{min-height:var(--simaksi-touch); padding:var(--simaksi-space-2) var(--simaksi-space-3); font-size:var(--simaksi-fs-sm); border-radius:var(--simaksi-radius-control);}
    .btn-lg{min-height:48px; padding:var(--simaksi-space-3) var(--simaksi-space-6); font-size:var(--simaksi-fs-base);}
    .btn-primary,.btn-success,.btn-simaksi-primary{background:var(--simaksi-primary); border:1px solid var(--simaksi-primary); color:#fff;}
    .btn-primary:hover,.btn-success:hover,.btn-simaksi-primary:hover,
    .btn-primary:active,.btn-success:active,.btn-simaksi-primary:active{background:var(--simaksi-accent); border-color:var(--simaksi-accent); color:#fff;}
    .btn-outline-primary,.btn-outline-success,.btn-simaksi-outline{background:var(--simaksi-card); border:1px solid var(--simaksi-primary); color:var(--simaksi-primary);}
    .btn-outline-primary:hover,.btn-outline-success:hover,.btn-simaksi-outline:hover{background:var(--simaksi-primary); border-color:var(--simaksi-primary); color:#fff;}
    .btn-secondary,.btn-light,.btn-outline-secondary,.btn-simaksi-secondary{background:var(--simaksi-card); border:1px solid var(--simaksi-border); color:var(--simaksi-text);}
    .btn-secondary:hover,.btn-light:hover,.btn-outline-secondary:hover,.btn-simaksi-secondary:hover{background:var(--simaksi-bg); border-color:var(--simaksi-primary); color:var(--simaksi-accent);}
    .btn-danger{background:var(--simaksi-danger-text); border:1px solid var(--simaksi-danger-text); color:#fff;}
    .btn-danger:hover{background:var(--simaksi-danger-text); border-color:var(--simaksi-danger-text); color:#fff; filter:brightness(.9);}
    .btn-outline-danger{background:var(--simaksi-card); border:1px solid var(--simaksi-danger-text); color:var(--simaksi-danger-text);}
    .btn-outline-danger:hover{background:var(--simaksi-danger-text); color:#fff;}
    .btn-warning,.btn-outline-warning{background:var(--simaksi-warning-bg); border:1px solid var(--simaksi-border); color:var(--simaksi-warning-text);}
    .btn-warning:hover,.btn-outline-warning:hover{background:var(--simaksi-warning-bg); border-color:var(--simaksi-warning-text); color:var(--simaksi-warning-text);}
    .btn-info,.btn-outline-info{background:var(--simaksi-info-bg); border:1px solid var(--simaksi-border); color:var(--simaksi-info-text);}
    .btn-info:hover,.btn-outline-info:hover{background:var(--simaksi-info-bg); border-color:var(--simaksi-info-text); color:var(--simaksi-info-text);}
    .btn-link{min-height:var(--simaksi-touch); color:var(--simaksi-primary);}
    .btn-close{box-sizing:border-box; width:var(--simaksi-touch); height:var(--simaksi-touch); padding:0; background-size:14px;}
    .alert-dismissible .btn-close{padding:0; top:50%; right:var(--simaksi-space-2); transform:translateY(-50%);}

    /* ===== Forms ===== */
    .form-label{font-weight:600; font-size:var(--simaksi-fs-sm); color:var(--simaksi-text); margin-bottom:var(--simaksi-space-2);}
    .form-text{font-size:var(--simaksi-fs-sm); color:var(--simaksi-muted);}
    /* Input boundary must reach 3:1 (WCAG 1.4.11): muted mixed 85% with white
       = #7b899c -> 3.56:1 on card, 3.37:1 on bg. Hex line is the fallback for
       browsers without color-mix(). */
    .form-control,.form-select,.input-group-text{
        border:1px solid #7b899c;
        border-color:color-mix(in srgb, var(--simaksi-muted) 85%, #fff);
    }
    .form-control,.form-select{
        min-height:var(--simaksi-touch);
        padding:10px var(--simaksi-space-3);
        border-radius:var(--simaksi-radius-control);
        font-size:var(--simaksi-fs-base);
        color:var(--simaksi-text);
        background-color:var(--simaksi-card);
    }
    textarea.form-control{min-height:96px;}
    .form-control::placeholder{color:var(--simaksi-muted); opacity:1;}
    .form-control:focus,.form-select:focus{border-color:var(--simaksi-primary); box-shadow:0 0 0 3px var(--simaksi-primary-soft);}
    /* Disabled: keep the 3:1 boundary, signal state with bg + muted text (4.51:1) */
    /* Read-only: tinted background, text stays full contrast */
    .form-control[readonly]{background-color:var(--simaksi-bg);}
    .form-control:disabled,.form-select:disabled{background-color:var(--simaksi-bg); color:var(--simaksi-muted); opacity:1; cursor:not-allowed;}
    .form-control.is-invalid,.form-select.is-invalid{border-color:var(--simaksi-danger-text); box-shadow:0 0 0 3px rgba(185,28,28,.12);}
    .invalid-feedback,.invalid-feedback.dynamic-feedback{font-size:var(--simaksi-fs-sm); color:var(--simaksi-danger-text); margin-top:var(--simaksi-space-1);}
    .invalid-feedback.dynamic-feedback{display:block;}
    .form-check-input{border-color:var(--simaksi-muted);}
    .form-check-input:checked{background-color:var(--simaksi-primary); border-color:var(--simaksi-primary);}
    .input-group-text{background:var(--simaksi-bg); color:var(--simaksi-muted); border-radius:var(--simaksi-radius-control);}

    /* ===== Alerts / flash ===== */
    .alert{border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-control); font-size:var(--simaksi-fs-sm); padding:var(--simaksi-space-3) var(--simaksi-space-4);}
    .alert-dismissible{padding-right:56px;}
    .alert-success{background:var(--simaksi-success-bg); color:var(--simaksi-success-text);}
    .alert-danger{background:var(--simaksi-danger-bg); color:var(--simaksi-danger-text);}
    .alert-warning{background:var(--simaksi-warning-bg); color:var(--simaksi-warning-text);}
    .alert-info{background:var(--simaksi-info-bg); color:var(--simaksi-info-text);}
    .alert .alert-link{color:inherit;}

    /* ===== Tables (wrap wide tables in .table-responsive) ===== */
    .table-responsive{border-radius:var(--simaksi-radius-card); -webkit-overflow-scrolling:touch;}
    .table{margin-bottom:0; font-size:var(--simaksi-fs-sm); color:var(--simaksi-text); --bs-table-bg:transparent;}
    .table thead th{background:var(--simaksi-bg); color:var(--simaksi-muted); font-size:var(--simaksi-fs-xs); font-weight:700; text-transform:uppercase; letter-spacing:.04em; border-bottom:1px solid var(--simaksi-border); padding:var(--simaksi-space-3) var(--simaksi-space-4); white-space:nowrap;}
    .table tbody td{padding:var(--simaksi-space-3) var(--simaksi-space-4); vertical-align:middle; border-bottom:1px solid var(--simaksi-border); color:var(--simaksi-text);}
    .table-striped>tbody>tr:nth-of-type(odd)>*{--bs-table-bg-type:var(--simaksi-bg);}
    .table-hover>tbody>tr:hover>*{--bs-table-bg-state:var(--simaksi-primary-soft);}
    .table-bordered,.table-bordered th,.table-bordered td{border-color:var(--simaksi-border);}

    /* ===== Badges (status) ===== */
    .badge{display:inline-flex; align-items:center; gap:var(--simaksi-space-1); border-radius:var(--simaksi-radius-pill); padding:var(--simaksi-space-1) var(--simaksi-space-3); font-size:var(--simaksi-fs-xs); font-weight:700; line-height:1.6; letter-spacing:.02em;}
    .badge-primary,.badge-success{background:var(--simaksi-success-bg); color:var(--simaksi-success-text);}
    .badge-warning{background:var(--simaksi-warning-bg); color:var(--simaksi-warning-text);}
    .badge-info{background:var(--simaksi-info-bg); color:var(--simaksi-info-text);}
    .badge-danger{background:var(--simaksi-danger-bg); color:var(--simaksi-danger-text);}
    .badge-secondary{background:var(--simaksi-bg); color:var(--simaksi-text); border:1px solid var(--simaksi-border);}
    /* Bootstrap soft badges ("bg-x bg-opacity-10 text-x"): force the accessible status pairs */
    .badge.bg-opacity-10{border-color:var(--simaksi-border) !important;}
    .badge.bg-success.bg-opacity-10,.badge.bg-primary.bg-opacity-10{background-color:var(--simaksi-success-bg) !important;}
    .badge.bg-warning.bg-opacity-10{background-color:var(--simaksi-warning-bg) !important;}
    .badge.bg-info.bg-opacity-10{background-color:var(--simaksi-info-bg) !important;}
    .badge.bg-danger.bg-opacity-10{background-color:var(--simaksi-danger-bg) !important;}
    .badge.text-success,.badge.text-primary{color:var(--simaksi-success-text) !important;}
    .badge.text-warning{color:var(--simaksi-warning-text) !important;}
    .badge.text-info{color:var(--simaksi-info-text) !important;}
    .badge.text-danger{color:var(--simaksi-danger-text) !important;}
    .badge.bg-secondary:not(.bg-opacity-10){background-color:var(--simaksi-muted) !important; color:#fff;}
    /* solid yellow badge (also built by JS without text-dark): dark text, 10+:1 */
    .badge.bg-warning:not(.bg-opacity-10){color:var(--simaksi-text) !important;}
    /* Bootstrap text utilities outside badges */
    .text-warning{color:var(--simaksi-warning-text) !important;}
    .text-info{color:var(--simaksi-info-text) !important;}
    .text-muted{color:var(--simaksi-muted) !important;}

    /* ===== Pagination ===== */
    .pagination{gap:var(--simaksi-space-1);}
    .page-link{min-width:var(--simaksi-touch); min-height:var(--simaksi-touch); display:inline-flex; align-items:center; justify-content:center; border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-control) !important; color:var(--simaksi-text); font-weight:600; font-size:var(--simaksi-fs-sm);}
    .page-link:hover{background:var(--simaksi-primary-soft); color:var(--simaksi-accent);}
    .page-item.active .page-link{background:var(--simaksi-primary); border-color:var(--simaksi-primary); color:#fff;}

    /* ===== Page heading & empty state ===== */
    .page-heading{margin-bottom:var(--simaksi-space-6);}
    .page-heading h1{font-size:var(--simaksi-fs-xl); margin-bottom:var(--simaksi-space-1);}
    .page-heading p{color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm); margin-bottom:0;}
    .empty-state{padding:var(--simaksi-space-12) var(--simaksi-space-4); text-align:center; color:var(--simaksi-muted);}

    /* ===== Utilities shared by pages (replace inline style="" in markup) ===== */
    .simaksi-icon{color:var(--simaksi-primary);}
    .simaksi-fs-xs{font-size:var(--simaksi-fs-xs);}
    .simaksi-fs-sm{font-size:var(--simaksi-fs-sm);}
    .simaksi-fs-base{font-size:var(--simaksi-fs-base);}
    .simaksi-text-relaxed{line-height:var(--simaksi-lh-body);}
    .simaksi-media{background:var(--simaksi-bg); overflow:hidden;}
    .simaksi-media-180{height:180px;}
    .simaksi-media-320{height:320px;}
    @media (max-width: 575.98px){ .simaksi-media-320{height:224px;} }
    .simaksi-cover{object-fit:cover;}
    .simaksi-map{height:420px; border-radius:var(--simaksi-radius-card); border:1px solid var(--simaksi-border);}
    @media (max-width: 575.98px){ .simaksi-map{height:320px;} }
    .simaksi-map-compact{height:320px;}
    .simaksi-sticky{top:96px;}
    .simaksi-minw-card{min-width:min(256px, 100%);}
    .simaksi-measure{max-width:72ch;}
    .simaksi-list{padding-left:var(--simaksi-space-6);}
    .simaksi-avatar-96{width:96px; height:96px; object-fit:cover;}
    /* Icon/number tile: accent on primary-soft (6.08:1) */
    .simaksi-icon-tile{width:48px; height:48px; flex-shrink:0; border-radius:var(--simaksi-radius-control); background:var(--simaksi-primary-soft); color:var(--simaksi-accent); display:flex; align-items:center; justify-content:center; font-weight:800;}
    .simaksi-soft-panel{background:var(--simaksi-bg); border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-card);}
    .simaksi-icon-tile--success{background:var(--simaksi-success-bg); color:var(--simaksi-success-text);}
    .simaksi-icon-tile--warning{background:var(--simaksi-warning-bg); color:var(--simaksi-warning-text);}
    .simaksi-icon-tile--info{background:var(--simaksi-info-bg); color:var(--simaksi-info-text);}
    .simaksi-icon-tile--danger{background:var(--simaksi-danger-bg); color:var(--simaksi-danger-text);}
    .simaksi-avatar-40{width:40px; height:40px; flex-shrink:0; border-radius:50%; background:var(--simaksi-primary-soft); color:var(--simaksi-accent); display:flex; align-items:center; justify-content:center;}
    .simaksi-stat-value{font-size:var(--simaksi-fs-xl); font-weight:800; line-height:var(--simaksi-lh-heading); color:var(--simaksi-text);}
    /* Long form: one outer card, section cards inside stay flat */
    .simaksi-form-shell .card{box-shadow:none;}
    .simaksi-form-shell .card-header{display:flex; align-items:center; min-height:56px;}
    .simaksi-total-amount{font-size:var(--simaksi-fs-lg); font-weight:800; color:var(--simaksi-accent); line-height:var(--simaksi-lh-heading);}
    /* read-only value box that hosts a status badge */
    .simaksi-readonly-field{background:var(--simaksi-bg); min-height:48px;}

    /* ===== Timeline (dashboard + detail pendaftaran) ===== */
    .timeline{position:relative; padding-left:var(--simaksi-space-8);}
    .timeline::before{content:""; position:absolute; left:12px; top:4px; bottom:4px; width:2px; background:var(--simaksi-border);}
    .timeline-item{position:relative; padding-bottom:var(--simaksi-space-6);}
    .timeline-item:last-child{padding-bottom:0;}
    .timeline-item .timeline-marker{position:absolute; left:calc(var(--simaksi-space-8) * -1); top:0; width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:var(--simaksi-fs-xs); background:var(--simaksi-card); border:2px solid var(--simaksi-primary); color:var(--simaksi-accent);}
    .timeline-item.is-rejected .timeline-marker{border-color:var(--simaksi-danger-text); color:var(--simaksi-danger-text);}
    .timeline-item.is-approved .timeline-marker,.timeline-item.is-done .timeline-marker{background:var(--simaksi-primary); color:#fff;}
    .timeline-item.is-current .timeline-marker{box-shadow:0 0 0 4px var(--simaksi-primary-soft);}
    .timeline-item .timeline-title{font-weight:700; font-size:var(--simaksi-fs-sm); color:var(--simaksi-text);}
    .timeline-item .timeline-meta{font-size:var(--simaksi-fs-xs); color:var(--simaksi-muted);}
    /* Dark hero band on public pages: white text on accent (7.13:1) */
    .simaksi-hero{background:var(--simaksi-accent); color:#fff; border:0;}
    .simaksi-hero .text-white-50{color:rgba(255,255,255,.88) !important;}
    .simaksi-hero :focus-visible{outline-color:#fff;}

    /* ===== SweetAlert2: buttons follow the palette (colors set in JS are overridden here) ===== */
    .swal2-popup{border-radius:var(--simaksi-radius-modal) !important; font-family:var(--simaksi-font) !important;}
    .swal2-styled{min-height:var(--simaksi-touch); border-radius:var(--simaksi-radius-control) !important; font-weight:700 !important;}
    .swal2-styled.swal2-confirm{background-color:var(--simaksi-primary) !important; color:#fff !important;}
    .swal2-styled.swal2-confirm:hover{background-color:var(--simaksi-accent) !important;}
    .swal2-styled.swal2-cancel{background-color:var(--simaksi-muted) !important; color:#fff !important;}
    .swal2-styled.swal2-deny{background-color:var(--simaksi-danger-text) !important; color:#fff !important;}
    .swal2-styled:focus-visible{outline:var(--simaksi-focus-ring) !important; outline-offset:2px; box-shadow:none !important;}
</style>
