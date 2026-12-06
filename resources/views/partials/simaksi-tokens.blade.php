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
        /* #536173 (was #64748b): keeps >= 4.5:1 on the darkest grain pixel
           of --simaksi-bg (measured 5.3:1); the old value fell to 3.98:1. */
        --simaksi-muted:#536173;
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
        --simaksi-shadow-lg:0 2px 4px rgba(15,23,42,.06), 0 16px 40px rgba(15,23,42,.12);
        --simaksi-ease:cubic-bezier(.2,.7,.2,1);
        --simaksi-dur-fast:.15s;
        --simaksi-dur-base:.3s;

        /* ===== Display type (landing / hero / section titles) ===== */
        --simaksi-fs-display:clamp(2rem, 1.2rem + 3.2vw, 3.5rem);
        --simaksi-fs-3xl:clamp(1.5rem, 1.1rem + 1.6vw, 2.25rem);

        /* ===== Grain (static noise behind content) ===== */
        /* Static mountain ridge for dark hero bands (public pages, dashboard, auth panel) */
        --simaksi-ridge:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 160' preserveAspectRatio='none'%3E%3Cpath fill='%230e3122' d='M0 160V96l120-26 100 22 120-52 120 44 100-24 140 40 120-66 120 46 120-24 120 34 120-40 140 32v78z'/%3E%3C/svg%3E");
        --simaksi-grain-opacity:.07;
        --simaksi-grain:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 .9 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");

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
        /* Links sit on the grained page background too: accent (#166534)
           stays >= 5.9:1 there, primary (#15803d) drops to 4.2:1. */
        --bs-link-color:var(--simaksi-accent);
        --bs-link-color-rgb:22,101,52;
        --bs-link-hover-color:#14532d;
        --bs-link-hover-color-rgb:20,83,45;
    }

    *{box-sizing:border-box;}

    body{
        background:var(--simaksi-bg);
        color:var(--simaksi-text);
        font-family:var(--simaksi-font);
        font-size:var(--simaksi-fs-base);
        line-height:var(--simaksi-lh-body);
    }

    /* Grain: fixed noise layer painted behind all in-flow content (z-index:-1
       inside the root stacking context), so it shows on the page background
       only, never over cards or text, and never receives clicks or taps. */
    body::before{content:""; position:fixed; inset:0; z-index:-1; pointer-events:none; background-image:var(--simaksi-grain); background-size:180px 180px; opacity:var(--simaksi-grain-opacity); mix-blend-mode:multiply;}
    @media print{ body::before{display:none;} }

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
        .btn:hover,.card-simaksi:hover,.stat-card:hover,.card-lift:hover,.card-lift:focus-within{transform:none !important;}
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
       = #6d7988 -> 4.4:1 on card. Hex line is the fallback for browsers
       without color-mix(). */
    .form-control,.form-select,.input-group-text{
        border:1px solid #6d7988;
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
    .form-select{padding-right:2.5rem;}
    /* ^ the shorthand above would put the text under Bootstrap's arrow (12-28px from the right edge) */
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

    /* Stacked table: add .table-stack to a list table and data-label="Kolom"
       to each <td>; below 768px every row becomes a card. The action cell
       (td.table-stack-actions) becomes a full-width row of buttons. */
    @media (max-width: 767.98px){
        .table-responsive:has(> .table-stack){overflow:visible;}
        .table-stack thead{position:absolute; width:1px; height:1px; overflow:hidden; clip-path:inset(50%); white-space:nowrap;}
        .table-stack,.table-stack tbody,.table-stack tr{display:block; width:100%;}
        .table-stack tr{background:var(--simaksi-card); border:1px solid var(--simaksi-border); border-radius:var(--simaksi-radius-card); box-shadow:var(--simaksi-shadow); padding:var(--simaksi-space-1) var(--simaksi-space-4); margin-bottom:var(--simaksi-space-3);}
        .table-stack tbody td{display:grid; grid-template-columns:minmax(96px, 38%) minmax(0, 1fr); align-items:start; justify-items:start; gap:var(--simaksi-space-3); padding:var(--simaksi-space-2) 0; border-bottom:1px solid var(--simaksi-border); text-align:left !important; white-space:normal; overflow-wrap:anywhere;}
        .table-stack tbody tr > td:last-child{border-bottom:0;}
        .table-stack tbody td::before{content:attr(data-label); font-size:var(--simaksi-fs-xs); font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:var(--simaksi-muted);}
        .table-stack tbody td:not([data-label]),.table-stack tbody td[data-label=""],.table-stack tbody td[colspan]{grid-template-columns:minmax(0, 1fr);}
        .table-stack tbody td:not([data-label])::before,.table-stack tbody td[data-label=""]::before,.table-stack tbody td[colspan]::before{display:none;}
        .table-stack tbody td.table-stack-actions{display:flex; flex-wrap:wrap; gap:var(--simaksi-space-2); padding-top:var(--simaksi-space-3);}
        .table-stack tbody td.table-stack-actions::before{display:none;}
        .table-stack tbody td.table-stack-actions > *{flex:1 1 auto;}
        .table-stack tbody td.table-stack-actions .btn{flex:1 1 auto;}
        /* Several children in one labelled cell (e.g. date + "3 orang") all stay in the value column */
        .table-stack tbody td[data-label]:not([data-label=""]):not([colspan]):not(.table-stack-actions) > *{grid-column:2;}
        /* "Belum ada data" rows: one centred block, not a left-packed grid */
        .table-stack tbody td[colspan]{display:block;}
        .table-stack tbody td[colspan]{text-align:center !important;}
        /* Status select inside an action row takes the full width */
        .table-stack tbody td.table-stack-actions form{flex:1 1 100%;}
        .table-stack tbody td.table-stack-actions .form-select{width:100%; min-height:var(--simaksi-touch);}
    }
    /* At table widths Bootstrap's .text-break (word-break:break-word) lets a column shrink to one letter
       ("Ran / u / Pani"). break-word only breaks a word that cannot fit, so each column keeps its longest
       word whole; a table that grows too wide scrolls inside .table-responsive. */
    @media (min-width: 768px){
        .table-stack .text-break{word-break:normal !important; overflow-wrap:break-word !important;}
    }
    /* Mark a thumbnail column's header and cells with .table-col-thumb: it gives way while the table is a table
       but too narrow (the widest, admin pendaftaran, fits from 1600px). Phones keep it in the stacked card. */
    @media (min-width: 768px) and (max-width: 1599.98px){
        .table-stack .table-col-thumb{display:none;}
    }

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
    .page-heading-eyebrow{display:block; color:var(--simaksi-accent); font-size:var(--simaksi-fs-xs); font-weight:700; letter-spacing:.06em; text-transform:uppercase; margin-bottom:var(--simaksi-space-1);}
    /* Title block + actions side by side; actions drop below on phones */
    .page-heading-bar{display:flex; align-items:flex-end; justify-content:space-between; gap:var(--simaksi-space-4); flex-wrap:wrap;}
    .page-heading-actions{display:flex; flex-wrap:wrap; gap:var(--simaksi-space-2);}
    @media (max-width: 575.98px){
        .page-heading-bar{flex-direction:column; align-items:stretch;}
        .page-heading-actions > .btn{flex:1 1 auto;}
    }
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
    /* z-index:1 keeps sticky cards under sticky bars (Bootstrap sticky-*-top uses 1020, same as the admin topbar) */
    .simaksi-sticky{top:96px; z-index:1;}
    /* Label / value list for detail pages: stacked on phones, two columns from 576px */
    .simaksi-dl{display:grid; grid-template-columns:minmax(0, 1fr); gap:var(--simaksi-space-1) var(--simaksi-space-4); margin:0;}
    .simaksi-dl dt{color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm); font-weight:600;}
    .simaksi-dl dd{margin:0 0 var(--simaksi-space-3); overflow-wrap:anywhere; color:var(--simaksi-text);}
    @media (min-width: 576px){
        .simaksi-dl{grid-template-columns:minmax(128px, 34%) minmax(0, 1fr);}
        .simaksi-dl dd{margin-bottom:var(--simaksi-space-2);}
    }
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
    .simaksi-hero{background:var(--simaksi-ridge) bottom / 100% 48% no-repeat, linear-gradient(135deg, var(--simaksi-sidebar), var(--simaksi-accent)); color:#fff; border:0; position:relative; overflow:hidden;}
    .simaksi-hero .text-white-50{color:rgba(255,255,255,.88) !important;}
    .simaksi-hero :focus-visible{outline-color:#fff;}

    /* Link cards: small lift on hover/keyboard focus (off under reduced motion, see Accessibility) */
    .card-lift{transition:transform var(--simaksi-dur-base) var(--simaksi-ease), box-shadow var(--simaksi-dur-base) var(--simaksi-ease), border-color var(--simaksi-dur-fast) ease;}
    .card-lift:hover,.card-lift:focus-within{transform:translateY(-2px); box-shadow:var(--simaksi-shadow-lg);}

    /* Auth pages (login/register): brand panel + form card, panel hidden below 992px */
    .auth-split{display:grid; grid-template-columns:minmax(0,1fr); gap:var(--simaksi-space-6); align-items:stretch;}
    .auth-panel{display:flex; flex-direction:column; justify-content:center; gap:var(--simaksi-space-6); padding:var(--simaksi-space-12) var(--simaksi-space-8) calc(var(--simaksi-space-12) + 48px); border-radius:var(--simaksi-radius-card); background:var(--simaksi-ridge) bottom / 100% 30% no-repeat, linear-gradient(160deg, var(--simaksi-sidebar), var(--simaksi-accent)); color:#fff;}
    .auth-panel :focus-visible{outline-color:#fff;}
    .auth-panel-brand{display:flex; align-items:center; gap:var(--simaksi-space-3);}
    .auth-panel-brand-name{color:#fff; font-weight:800; font-size:var(--simaksi-fs-base); line-height:var(--simaksi-lh-heading);}
    .auth-panel-logo{width:56px; height:56px; border-radius:var(--simaksi-radius-control); background:#fff; padding:6px; object-fit:contain;}
    .auth-panel-title{color:#fff; font-size:var(--simaksi-fs-3xl); font-weight:800; line-height:var(--simaksi-lh-heading); letter-spacing:-.01em; margin:0;}
    .auth-panel-lead{color:rgba(255,255,255,.88); font-size:var(--simaksi-fs-base); margin:0;}
    .auth-panel-points{list-style:none; padding:0; margin:0; display:grid; gap:var(--simaksi-space-3);}
    .auth-panel-points li{display:flex; align-items:flex-start; gap:var(--simaksi-space-3); color:#fff; font-weight:600;}
    .auth-panel-points i{color:#86efac; margin-top:4px;}
    @media (min-width: 992px){
        .auth-split{grid-template-columns:minmax(0,5fr) minmax(0,6fr);}
    }
    @media (max-width: 991.98px){
        .auth-panel{display:none;}
    }

    /* ===== SweetAlert2: buttons follow the palette (colors set in JS are overridden here) ===== */
    .swal2-popup{border-radius:var(--simaksi-radius-modal) !important; font-family:var(--simaksi-font) !important;}
    .swal2-styled{min-height:var(--simaksi-touch); border-radius:var(--simaksi-radius-control) !important; font-weight:700 !important;}
    .swal2-styled.swal2-confirm{background-color:var(--simaksi-primary) !important; color:#fff !important;}
    .swal2-styled.swal2-confirm:hover{background-color:var(--simaksi-accent) !important;}
    .swal2-styled.swal2-cancel{background-color:var(--simaksi-muted) !important; color:#fff !important;}
    .swal2-styled.swal2-deny{background-color:var(--simaksi-danger-text) !important; color:#fff !important;}
    .swal2-styled:focus-visible{outline:var(--simaksi-focus-ring) !important; outline-offset:2px; box-shadow:none !important;}
</style>
