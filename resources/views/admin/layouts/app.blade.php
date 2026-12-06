<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - SIMAKSI Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    @include('partials.simaksi-tokens')

    <style>
        /* Admin chrome (sidebar, topbar, stat cards). Tokens and shared
           components live in resources/views/partials/simaksi-tokens.blade.php. */
        :root{
            /* Aliases kept for existing admin pages: all map to the shared palette */
            --admin-bg:var(--simaksi-bg);
            --admin-sidebar-bg:var(--simaksi-sidebar);
            --admin-sidebar-bg-2:var(--simaksi-sidebar);
            --admin-accent:var(--simaksi-primary);
            --admin-accent-soft:var(--simaksi-primary-soft);
            --admin-accent-hover:var(--simaksi-accent);
            --admin-card:var(--simaksi-card);
            --admin-border:var(--simaksi-border);
            --admin-text:var(--simaksi-text);
            --admin-muted:var(--simaksi-muted);
            --admin-danger:var(--simaksi-danger-text);
            --admin-warning:var(--simaksi-warning-text);
            --admin-info:var(--simaksi-info-text);
            --admin-radius-lg:var(--simaksi-radius-card);
            --admin-radius-md:var(--simaksi-radius-control);
            --admin-radius-sm:var(--simaksi-radius-control);
            --admin-shadow:var(--simaksi-shadow);
            --admin-shadow-md:var(--simaksi-shadow);
            --sidebar-width:264px;
            --topbar-height:64px;
        }

        html, body{height:100%;}
        a{ text-decoration:none; }

        /* Skip link (same as layouts/main) and its focus target */
        .skip-link{position:absolute; left:var(--simaksi-space-4); top:-100px; z-index:1100; background:var(--simaksi-card); color:var(--simaksi-accent); font-weight:700; padding:var(--simaksi-space-3) var(--simaksi-space-4); border-radius:var(--simaksi-radius-control); box-shadow:var(--simaksi-shadow-lg);}
        .skip-link:focus{top:var(--simaksi-space-3);}
        .admin-content-wrap:focus{outline:none;}

        /* Admin tables are dense: compact buttons on desktop, full touch size on touch screens */
        .btn-sm{min-height:var(--simaksi-touch-compact); padding:6px var(--simaksi-space-3);}
        @media (pointer: coarse){
            .btn-sm{min-height:var(--simaksi-touch);}
        }

        /* ============================================================
           SHELL LAYOUT
        ============================================================ */
        .admin-shell{
            display:flex;
            align-items:flex-start;
            min-height:100vh;
        }

        /* ============================================================
           SIDEBAR
        ============================================================ */
        .admin-sidebar{
            width:var(--sidebar-width);
            flex-shrink:0;
            background:var(--simaksi-sidebar);
            position:sticky;
            top:0;
            height:100vh;
            overflow-y:auto;
            display:flex;
            flex-direction:column;
            z-index:1040;
            border-right:1px solid rgba(255,255,255,.06);
        }
        .admin-sidebar :focus-visible{outline-color:#ffffff;}
        .admin-sidebar::-webkit-scrollbar{width:8px;}
        .admin-sidebar::-webkit-scrollbar-thumb{background:rgba(255,255,255,.16); border-radius:var(--simaksi-radius-pill);}

        .sidebar-brand{
            display:flex;
            align-items:center;
            gap:var(--simaksi-space-3);
            padding:var(--simaksi-space-4) var(--simaksi-space-6);
            border-bottom:1px solid rgba(255,255,255,.08);
        }
        .sidebar-brand-icon{
            width:40px;
            height:40px;
            border-radius:var(--simaksi-radius-control);
            background:var(--simaksi-primary);
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-size:var(--simaksi-fs-base);
            flex-shrink:0;
        }
        .sidebar-brand-text{ line-height:var(--simaksi-lh-heading); }
        .sidebar-brand-text .name{ color:#fff; font-weight:800; font-size:var(--simaksi-fs-base); display:block; }
        .sidebar-brand-text .sub{ color:rgba(255,255,255,.72); font-size:var(--simaksi-fs-xs); font-weight:500; }
        .sidebar-close-btn{
            display:none;
            margin-left:auto;
            width:var(--simaksi-touch);
            height:var(--simaksi-touch);
            flex-shrink:0;
            align-items:center;
            justify-content:center;
            border:1px solid rgba(255,255,255,.16);
            border-radius:var(--simaksi-radius-control);
            background:transparent;
            color:#fff;
        }
        .sidebar-close-btn:hover{ background:rgba(255,255,255,.08); }

        .sidebar-nav{
            padding:var(--simaksi-space-4) var(--simaksi-space-3);
            flex:1;
        }
        .sidebar-nav .nav-section-label{
            color:rgba(255,255,255,.72);
            font-size:var(--simaksi-fs-xs);
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.08em;
            padding:var(--simaksi-space-2) var(--simaksi-space-3);
        }
        .sidebar-nav .nav-link{
            display:flex;
            align-items:center;
            gap:var(--simaksi-space-3);
            min-height:var(--simaksi-touch);
            color:rgba(255,255,255,.80);
            padding:var(--simaksi-space-2) var(--simaksi-space-3);
            border-radius:var(--simaksi-radius-control);
            font-weight:600;
            font-size:var(--simaksi-fs-sm);
            margin-bottom:var(--simaksi-space-1);
            transition:background-color .15s ease, color .15s ease;
        }
        .sidebar-nav .nav-link i{
            width:20px;
            text-align:center;
            font-size:var(--simaksi-fs-sm);
            flex-shrink:0;
        }
        .sidebar-nav .nav-link:hover{
            background:rgba(255,255,255,.08);
            color:#fff;
        }
        .sidebar-nav .nav-link.active{
            background:var(--simaksi-primary);
            color:#fff;
        }

        .sidebar-footer{
            padding:var(--simaksi-space-3);
            border-top:1px solid rgba(255,255,255,.08);
        }
        .sidebar-footer .btn{
            background:rgba(255,255,255,.08);
            color:#fff;
            border:1px solid rgba(255,255,255,.16);
            font-weight:600;
        }
        .sidebar-footer .btn:hover{
            background:var(--simaksi-danger-text);
            border-color:var(--simaksi-danger-text);
            color:#fff;
        }

        /* Mobile sidebar off-canvas */
        @media (max-width: 991.98px){
            /* Closed: off screen AND hidden, so its links leave the tab order and the
               accessibility tree. visibility flips only after the slide-out ends. */
            .admin-sidebar{
                position:fixed;
                left:0;
                top:0;
                width:min(84vw, var(--sidebar-width));
                height:100vh;
                height:100dvh; /* visible viewport on iOS Safari, so Logout never hides under the toolbar */
                visibility:hidden;
                transform:translateX(-100%);
                transition:transform .25s ease, visibility 0s linear .25s;
                box-shadow:0 0 0 rgba(0,0,0,0);
            }
            .admin-sidebar.show{
                visibility:visible;
                transform:translateX(0);
                transition:transform .25s ease, visibility 0s;
                box-shadow:12px 0 32px rgba(0,0,0,.25);
            }
            .sidebar-close-btn{ display:inline-flex; }
            .sidebar-brand{ padding:var(--simaksi-space-3) var(--simaksi-space-3) var(--simaksi-space-3) var(--simaksi-space-4); }
            body.admin-sidebar-open{ overflow:hidden; }
            .sidebar-backdrop{
                display:none;
                position:fixed;
                inset:0;
                background:rgba(11,36,26,.48);
                z-index:1035;
            }
            .sidebar-backdrop.show{ display:block; }
        }

        /* ============================================================
           MAIN COLUMN
        ============================================================ */
        .admin-main{
            flex:1;
            min-width:0;
            display:flex;
            flex-direction:column;
        }

        /* Topbar */
        .admin-topbar{
            height:var(--topbar-height);
            background:var(--simaksi-card);
            border-bottom:1px solid var(--simaksi-border);
            position:sticky;
            top:0;
            z-index:1020;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 var(--simaksi-space-6);
            gap:var(--simaksi-space-4);
        }
        .topbar-left{ display:flex; align-items:center; gap:var(--simaksi-space-3); min-width:0; }
        .sidebar-toggle-btn{
            display:none;
            width:var(--simaksi-touch);
            height:var(--simaksi-touch);
            border-radius:var(--simaksi-radius-control);
            border:1px solid var(--simaksi-border);
            background:var(--simaksi-card);
            color:var(--simaksi-text);
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }
        @media (max-width: 991.98px){
            .sidebar-toggle-btn{ display:inline-flex; }
            .admin-topbar{ padding:0 var(--simaksi-space-4); }
        }
        .breadcrumb-simaksi{
            display:flex;
            flex-direction:column;
            min-width:0;
        }
        .breadcrumb-simaksi .crumb-trail{
            font-size:var(--simaksi-fs-xs);
            color:var(--simaksi-muted);
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:.05em;
        }
        .breadcrumb-simaksi .crumb-title{
            font-size:var(--simaksi-fs-base);
            font-weight:700;
            color:var(--simaksi-text);
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .topbar-right{ display:flex; align-items:center; gap:var(--simaksi-space-3); flex-shrink:0; }
        .admin-user-pill{
            display:flex;
            align-items:center;
            gap:var(--simaksi-space-2);
            min-height:var(--simaksi-touch);
            padding:var(--simaksi-space-1) var(--simaksi-space-3) var(--simaksi-space-1) var(--simaksi-space-1);
            border-radius:var(--simaksi-radius-pill);
            border:1px solid var(--simaksi-border);
            background:var(--simaksi-bg);
        }
        .admin-user-avatar{
            width:32px;
            height:32px;
            border-radius:50%;
            background:var(--simaksi-primary-soft);
            color:var(--simaksi-accent);
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:800;
            font-size:var(--simaksi-fs-sm);
            flex-shrink:0;
        }
        .admin-user-meta{ line-height:var(--simaksi-lh-heading); }
        .admin-user-meta .u-name{ font-size:var(--simaksi-fs-sm); font-weight:700; color:var(--simaksi-text); display:block; }
        .admin-user-meta .u-role{ font-size:var(--simaksi-fs-xs); color:var(--simaksi-muted); }

        @media (max-width: 575.98px){
            .admin-user-meta{ display:none; }
            .admin-user-pill{ padding:var(--simaksi-space-1); }
            /* Compact topbar: title only */
            .admin-topbar{ height:56px; }
            .breadcrumb-simaksi .crumb-trail{ display:none; }
        }

        /* Content wrapper */
        .admin-content-wrap{
            padding:var(--simaksi-space-8);
            max-width:1400px;
            width:100%;
        }
        @media (max-width: 767.98px){
            .admin-content-wrap{ padding:var(--simaksi-space-4); }
        }

        /* Stat cards (used on dashboard) */
        .stat-card{
            background:var(--simaksi-card);
            border:1px solid var(--simaksi-border);
            border-radius:var(--simaksi-radius-card);
            box-shadow:var(--simaksi-shadow);
            padding:var(--simaksi-space-6);
            display:flex;
            align-items:center;
            gap:var(--simaksi-space-4);
            height:100%;
        }
        .stat-icon{
            width:48px;
            height:48px;
            border-radius:var(--simaksi-radius-control);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:var(--simaksi-fs-lg);
            flex-shrink:0;
        }
        .stat-icon-green{ background:var(--simaksi-success-bg); color:var(--simaksi-success-text); }
        .stat-icon-blue,
        .stat-icon-sky{ background:var(--simaksi-info-bg); color:var(--simaksi-info-text); }
        .stat-icon-amber{ background:var(--simaksi-warning-bg); color:var(--simaksi-warning-text); }
        .stat-icon-slate{ background:var(--simaksi-bg); color:var(--simaksi-text); border:1px solid var(--simaksi-border); }
        .stat-info{ min-width:0; display:flex; flex-direction:column; gap:var(--simaksi-space-1); }
        .stat-label{ font-size:var(--simaksi-fs-sm); color:var(--simaksi-muted); font-weight:600; }
        .stat-value{ font-size:var(--simaksi-fs-xl); font-weight:800; color:var(--simaksi-text); line-height:var(--simaksi-lh-heading); }

        /* Admin page helpers (replace inline style="" in admin views) */
        .admin-form-page{ max-width:768px; }
        .admin-thumb{ width:80px; height:60px; object-fit:cover; border-radius:var(--simaksi-radius-control); border:1px solid var(--simaksi-border); background:var(--simaksi-bg); display:flex; align-items:center; justify-content:center; color:var(--simaksi-muted); }
        .admin-status-select{ width:auto; min-width:120px; }
        .avatar{ width:40px; height:40px; flex-shrink:0; }
        @media (max-width: 767.98px){
            .admin-actions{ flex-direction:column; align-items:stretch; gap:var(--simaksi-space-2) !important; }
            .admin-actions .btn, .admin-actions form{ width:100%; }
        }

    </style>
</head>
<body>
    <a class="skip-link" href="#admin-content">Lewati ke konten</a>
    <div class="admin-shell">

        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

        <!-- ================= SIDEBAR ================= -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon" aria-hidden="true"><i class="fas fa-mountain"></i></div>
                <div class="sidebar-brand-text">
                    <span class="name">SIMAKSI</span>
                    <span class="sub">Admin Panel</span>
                </div>
                <button class="sidebar-close-btn" id="sidebarCloseBtn" type="button" aria-label="Tutup menu">
                    <i class="fas fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="sidebar-nav" aria-label="Menu admin">
                <div class="nav-section-label">Menu Utama</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    <i class="fas fa-gauge-high" aria-hidden="true"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.gunung.*') ? 'active' : '' }}" href="{{ route('admin.gunung.index') }}" @if(request()->routeIs('admin.gunung.*')) aria-current="page" @endif>
                    <i class="fas fa-mountain" aria-hidden="true"></i> Manajemen Gunung
                </a>
                <a class="nav-link {{ request()->routeIs('admin.rute-pendakian.*') ? 'active' : '' }}" href="{{ route('admin.rute-pendakian.index') }}" @if(request()->routeIs('admin.rute-pendakian.*')) aria-current="page" @endif>
                    <i class="fas fa-route" aria-hidden="true"></i> Manajemen Rute
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}" href="{{ route('admin.pendaftaran.index') }}" @if(request()->routeIs('admin.pendaftaran.*')) aria-current="page" @endif>
                    <i class="fas fa-clipboard-list" aria-hidden="true"></i> Manajemen Pendaftaran
                </a>
                {{-- Menu Manajemen Pembayaran dihilangkan sesuai permintaan --}}
                {{-- <a class="nav-link" href="{{ route('admin.pembayaran.index') }}"><i class="fas fa-credit-card"></i> Manajemen Pembayaran</a> --}}
                {{-- Menu Verifikasi Peminjaman dihilangkan sesuai permintaan --}}
                {{-- <a class="nav-link" href="{{ route('admin.peminjaman.index') }}"><i class="fas fa-tools"></i> Verifikasi Peminjaman</a> --}}
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
                    <i class="fas fa-users" aria-hidden="true"></i> Manajemen User
                </a>
                {{-- Menu Kembali ke User dihilangkan sesuai permintaan --}}
                {{-- <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-arrow-left"></i> Kembali ke User</a> --}}
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}" data-confirm-message="Yakin ingin logout dari panel admin?" data-confirm-title="Konfirmasi Logout" data-confirm-ok="Ya, logout">
                    @csrf
                    <button type="submit" class="btn w-100 text-start">
                        <i class="fas fa-sign-out-alt me-2" aria-hidden="true"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= MAIN ================= -->
        <div class="admin-main">

            <!-- Topbar -->
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button class="sidebar-toggle-btn" id="sidebarToggleBtn" type="button" aria-label="Buka menu" aria-controls="adminSidebar" aria-expanded="false">
                        <i class="fas fa-bars" aria-hidden="true"></i>
                    </button>
                    @php
                        $__pageTitle = trim(str_replace('- Admin', '', $__env->yieldContent('title', 'Dashboard')));
                        $__pageTitle = $__pageTitle !== '' ? $__pageTitle : 'Dashboard';
                    @endphp
                    <div class="breadcrumb-simaksi">
                        <span class="crumb-trail">Admin / {{ $__pageTitle }}</span>
                        <span class="crumb-title">{{ $__pageTitle }}</span>
                    </div>
                </div>

                <div class="topbar-right">
                    <div class="admin-user-pill">
                        <div class="admin-user-avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->nama_lengkap ?? 'A', 0, 1)) }}</div>
                        <div class="admin-user-meta">
                            <span class="u-name">{{ Auth::user()->nama_lengkap }}</span>
                            <span class="u-role">Administrator</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="admin-content-wrap" id="admin-content" tabindex="-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        window.notify = function(type, title, text, options = {}) {
            const base = { icon: type, title: title || '', text: text || '', confirmButtonColor: '#28a745' };
            return Swal.fire(Object.assign(base, options));
        };
        window.toast = function(type, title, timer = 2600) {
            return Swal.fire({ toast: true, position: 'top-end', icon: type, title: title, showConfirmButton: false, timer: timer, timerProgressBar: true });
        };
        (function(){
            const originalAlert = window.alert;
            window.alert = function(message){
                try {
                    const msg = String(message || '');
                    const lower = msg.toLowerCase();
                    let icon = 'info';
                    if (lower.includes('berhasil') || lower.includes('success')) icon = 'success';
                    else if (lower.includes('gagal') || lower.includes('error') || lower.includes('kesalahan')) icon = 'error';
                    else if (lower.includes('tutup') || lower.includes('warning') || lower.includes('peringatan')) icon = 'warning';
                    Swal.fire({ icon, title: msg, confirmButtonColor: '#28a745' });
                } catch(e) { originalAlert(message); }
            };
        })();
    </script>

    <script>
        // Sidebar toggle (mobile off-canvas): focus moves in on open and back to
        // the toggle on close; Escape, the close button and the backdrop all close it.
        (function(){
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');
            const backdrop = document.getElementById('sidebarBackdrop');
            const pageBehind = document.querySelector('.admin-main');
            if (!sidebar) return;

            function isOpen(){ return sidebar.classList.contains('show'); }

            function openSidebar(){
                sidebar.classList.add('show');
                if (backdrop) backdrop.classList.add('show');
                document.body.classList.add('admin-sidebar-open');
                // the page under the backdrop leaves the tab order and the accessibility tree
                if (pageBehind) pageBehind.inert = true;
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
                const firstLink = sidebar.querySelector('.nav-link');
                if (firstLink) firstLink.focus();
            }

            function closeSidebar(returnFocus){
                if (!isOpen()) return;
                sidebar.classList.remove('show');
                if (backdrop) backdrop.classList.remove('show');
                document.body.classList.remove('admin-sidebar-open');
                if (pageBehind) pageBehind.inert = false; // before focusing the toggle, which lives in it
                if (toggleBtn){
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    if (returnFocus) toggleBtn.focus();
                }
            }

            if (toggleBtn){
                toggleBtn.addEventListener('click', function(){
                    isOpen() ? closeSidebar(true) : openSidebar();
                });
            }
            if (closeBtn) closeBtn.addEventListener('click', function(){ closeSidebar(true); });
            if (backdrop) backdrop.addEventListener('click', function(){ closeSidebar(true); });

            document.addEventListener('keydown', function(e){
                if (!isOpen()) return;
                if (e.key === 'Escape'){
                    closeSidebar(true);
                    return;
                }
                // Keep Tab inside the open panel: the page behind is covered by the backdrop
                if (e.key === 'Tab'){
                    const items = Array.from(sidebar.querySelectorAll('a[href], button:not([disabled])'));
                    if (!items.length) return;
                    const first = items[0];
                    const last = items[items.length - 1];
                    if (e.shiftKey && document.activeElement === first){
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last){
                        e.preventDefault();
                        first.focus();
                    } else if (!sidebar.contains(document.activeElement)){
                        e.preventDefault();
                        first.focus();
                    }
                }
            });

            // Growing past the breakpoint turns the panel into the static sidebar: drop open state
            const desktop = window.matchMedia('(min-width: 992px)');
            const onChange = function(){ if (desktop.matches) closeSidebar(false); };
            desktop.addEventListener ? desktop.addEventListener('change', onChange) : desktop.addListener(onChange);
        })();
    </script>
    <script>
        (function () {
            function normalizeSpaces(value) {
                return String(value || '').replace(/\s+/g, ' ').trim();
            }

            function setInvalid(el, message) {
                if (!el) return;
                el.classList.add('is-invalid');
                el.setAttribute('aria-invalid', 'true');
                el.setCustomValidity(message || 'Input tidak valid');
                let feedback = el.parentElement ? el.parentElement.querySelector(`.dynamic-feedback[data-for="${el.name || el.id || ''}"]`) : null;
                if (!feedback) {
                    feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback dynamic-feedback';
                    feedback.dataset.for = el.name || el.id || '';
                    el.insertAdjacentElement('afterend', feedback);
                }
                feedback.textContent = message || 'Input tidak valid';
            }

            function clearInvalid(el) {
                if (!el) return;
                el.classList.remove('is-invalid');
                el.removeAttribute('aria-invalid');
                el.setCustomValidity('');
                const feedback = el.parentElement ? el.parentElement.querySelector(`.dynamic-feedback[data-for="${el.name || el.id || ''}"]`) : null;
                if (feedback) feedback.remove();
            }

            function validateName(el, typing) {
                const raw = String(el.value || '');
                const cleaned = raw.replace(/[^A-Za-z0-9\s'.,-]/g, '').replace(/\s{2,}/g, ' ');
                const value = normalizeSpaces(cleaned);
                // While typing, keep the space just typed (trimming it made multi-word names impossible);
                // the field is tidied fully on change (leaving the field) and on submit.
                const shown = typing ? cleaned.replace(/^\s+/, '') : value;
                if (shown !== raw) el.value = shown;
                if (!value) return setInvalid(el, 'Field ini wajib diisi.'), false;
                if (value.length < 3) return setInvalid(el, 'Minimal 3 karakter.'), false;
                if (/^\d+$/.test(value)) return setInvalid(el, 'Tidak boleh hanya angka.'), false;
                clearInvalid(el);
                return true;
            }

            function validateEmail(el) {
                const value = String(el.value || '').replace(/\s+/g, '');
                el.value = value;
                if (!value) return setInvalid(el, 'Email wajib diisi.'), false;
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return setInvalid(el, 'Format email tidak valid.'), false;
                clearInvalid(el);
                return true;
            }

            function validateNumber(el, allowZero = true, max = null) {
                const digits = String(el.value || '').replace(/[^\d.-]/g, '');
                if (digits !== String(el.value || '')) el.value = digits;
                const value = Number(el.value);
                if (el.value === '') return setInvalid(el, 'Field ini wajib diisi.'), false;
                if (!Number.isFinite(value)) return setInvalid(el, 'Nilai harus berupa angka.'), false;
                if (value < 0) return setInvalid(el, 'Nilai tidak boleh negatif.'), false;
                if (!allowZero && value < 1) return setInvalid(el, 'Nilai minimal 1.'), false;
                if (max !== null && value > max) return setInvalid(el, `Nilai maksimal ${max}.`), false;
                clearInvalid(el);
                return true;
            }

            function validateFile(el) {
                if (!el.files || !el.files.length) return clearInvalid(el), true;
                const allowed = (el.dataset.allowedExt || '').split(',').map(v => v.trim().toLowerCase()).filter(Boolean);
                if (!allowed.length) return clearInvalid(el), true;
                const ext = (el.files[0].name.split('.').pop() || '').toLowerCase();
                if (!allowed.includes(ext)) return setInvalid(el, `File harus berformat: ${allowed.join(', ')}.`), false;
                clearInvalid(el);
                return true;
            }

            function validateField(el, typing = false) {
                switch (el.dataset.validate) {
                    case 'name': return validateName(el, typing);
                    case 'email': return validateEmail(el);
                    case 'price': return validateNumber(el, true, null);
                    case 'quantity': return validateNumber(el, false, null);
                    case 'age': return validateNumber(el, false, 100);
                    case 'file': return validateFile(el);
                    default: return true;
                }
            }

            document.addEventListener('input', function (e) {
                const el = e.target;
                if (!(el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement)) return;
                if (el.dataset.validate) validateField(el, true);
            });

            document.addEventListener('change', function (e) {
                const el = e.target;
                if (!(el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement || el instanceof HTMLSelectElement)) return;
                if (el.dataset.validate) validateField(el);
            });

            document.addEventListener('input', function (e) {
                const el = e.target;
                if (!(el instanceof HTMLInputElement)) return;
                if (el.type === 'search') {
                    el.value = normalizeSpaces(String(el.value || '').replace(/[<>{}[\]^`;$\\|]/g, ''));
                }
            });

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;

                let invalid = false;
                form.querySelectorAll('[data-validate]').forEach((field) => {
                    if (!validateField(field) && !invalid) {
                        invalid = true;
                        field.focus();
                    }
                });
                if (invalid) {
                    e.preventDefault();
                    Swal.fire({ icon: 'warning', title: 'Periksa kembali input yang masih tidak valid.', confirmButtonColor: '#28a745' });
                    return;
                }

                if (form.dataset.confirmed === 'true') {
                    delete form.dataset.confirmed;
                    return;
                }

                const confirmMessage = form.dataset.confirmMessage;
                if (!confirmMessage) return;

                e.preventDefault();
                Swal.fire({
                    icon: form.dataset.confirmIcon || 'question',
                    title: form.dataset.confirmTitle || 'Konfirmasi',
                    text: confirmMessage,
                    showCancelButton: true,
                    confirmButtonText: form.dataset.confirmOk || 'Ya, lanjutkan',
                    cancelButtonText: form.dataset.confirmCancel || 'Batal',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                });
            }, true);
        })();
    </script>

    {{-- Allow pages to push scripts --}}
    @stack('scripts')
</body>
</html>
