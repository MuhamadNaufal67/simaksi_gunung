<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMAKSI.COM')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    @include('partials.simaksi-tokens')

    {{-- Theme via CSS variables (no inline styling in markup) --}}
    <style>
        /* Layout chrome for public & user pages.
           Tokens and shared components (card, button, form, table, badge,
           alert) live in resources/views/partials/simaksi-tokens.blade.php. */

        main{padding:var(--simaksi-space-8) 0 var(--simaksi-space-12) 0;}
        main:focus{outline:none;} /* focus target of the skip link only */
        .app-content{max-width:1200px; margin:0 auto; padding:0 var(--simaksi-space-4);}
        @media (max-width: 575.98px){
            main{padding:var(--simaksi-space-6) 0 var(--simaksi-space-8) 0;}
        }

        .breadcrumb-simaksi{font-size:var(--simaksi-fs-sm); color:var(--simaksi-muted); margin-bottom:var(--simaksi-space-3);}
        .breadcrumb-simaksi a{color:var(--simaksi-muted); text-decoration:underline; text-underline-offset:2px;}
        .breadcrumb-simaksi a:hover{color:var(--simaksi-accent);}

        .badge-simaksi{border-radius:var(--simaksi-radius-pill); font-weight:700;}

        /* ================= SKIP LINK ================= */
        .skip-link{position:absolute; left:var(--simaksi-space-4); top:-100px; z-index:1100; background:var(--simaksi-card); color:var(--simaksi-accent); font-weight:700; padding:var(--simaksi-space-3) var(--simaksi-space-4); border-radius:var(--simaksi-radius-control); box-shadow:var(--simaksi-shadow-lg);}
        .skip-link:focus{top:var(--simaksi-space-3);}

        /* ================= NAVBAR ================= */
        .app-navbar{
            background:var(--simaksi-sidebar);
            border-bottom:1px solid rgba(255,255,255,.08);
            position:sticky;
            top:0;
            z-index:1030;
            min-height:72px;
            padding:var(--simaksi-space-3) 0;
        }
        @media (max-width: 575.98px){
            .app-navbar{min-height:64px; padding:var(--simaksi-space-2) 0;}
            .app-navbar .simaksi-logo{height:36px;}
        }
        .app-navbar :focus-visible{outline-color:#ffffff;}
        .app-navbar .container{max-width:1320px; padding-left:var(--simaksi-space-4); padding-right:var(--simaksi-space-4);}
        .app-navbar .navbar-brand{font-weight:800; letter-spacing:.2px; font-size:var(--simaksi-fs-lg); color:#ffffff; flex-shrink:0; min-width:max-content; min-height:var(--simaksi-touch);}
        .navbar-shell{display:flex; align-items:center; justify-content:space-between; gap:var(--simaksi-space-4); width:100%; flex-wrap:nowrap;}
        .navbar-brand-wrap{display:flex; align-items:center; min-width:max-content; flex-shrink:0;}
        .navbar-menu-wrap{flex:1 1 auto; display:flex; justify-content:center; min-width:0;}
        .navbar-actions-wrap{display:flex; align-items:center; justify-content:flex-end; gap:var(--simaksi-space-3); flex-shrink:0; min-width:max-content;}
        .app-navbar-nav{display:flex; align-items:center; justify-content:center; gap:var(--simaksi-space-1); flex-wrap:nowrap;}
        .app-navbar-nav .nav-link{
            display:flex;
            align-items:center;
            min-height:var(--simaksi-touch);
            color:rgba(255,255,255,.88);
            padding:var(--simaksi-space-2) var(--simaksi-space-3);
            border-radius:var(--simaksi-radius-pill);
            font-weight:600;
            font-size:var(--simaksi-fs-sm);
            transition:background-color .15s ease, color .15s ease;
            white-space:nowrap;
        }
        .app-navbar-nav .nav-link:hover{color:#ffffff; background:rgba(255,255,255,.10);}
        .app-navbar-nav .nav-link.active{background:var(--simaksi-primary); color:#ffffff;}

        .navbar-toggler-simaksi{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:var(--simaksi-touch);
            height:var(--simaksi-touch);
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.24);
            border-radius:var(--simaksi-radius-control);
            color:#ffffff;
            padding:0;
            box-shadow:none;
        }
        .navbar-toggler-simaksi:hover{background:rgba(255,255,255,.14);}

        .btn-simaksi-soft{background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.24); color:#ffffff;}
        .btn-simaksi-soft:hover{background:rgba(255,255,255,.14); border-color:rgba(255,255,255,.40); color:#ffffff;}
        .btn-simaksi-danger{background:transparent; border:1px solid rgba(254,226,226,.60); color:var(--simaksi-danger-bg);}
        .btn-simaksi-danger:hover{background:var(--simaksi-danger-text); border-color:var(--simaksi-danger-text); color:#ffffff;}

        /* Search */
        .navbar-search-form{margin:0;}
        .search-container{position:relative; display:flex; align-items:center; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.24); border-radius:var(--simaksi-radius-pill); padding:0 0 0 40px; width:260px; max-width:100%;}
        .search-container:focus-within{border-color:#ffffff; box-shadow:0 0 0 2px #ffffff;}
        .search-icon{position:absolute; left:16px; color:rgba(255,255,255,.72); font-size:var(--simaksi-fs-sm); pointer-events:none;}
        .navbar-search-input{background:transparent; border:none; color:#ffffff; min-height:var(--simaksi-touch); padding:0 48px 0 0; font-size:var(--simaksi-fs-base); flex:1; outline:none; min-width:0;}
        .navbar-search-input::placeholder{color:rgba(255,255,255,.72);}
        .btn-clear-search{position:absolute; right:48px; width:var(--simaksi-touch); height:var(--simaksi-touch); background:transparent; border:none; color:rgba(255,255,255,.80); cursor:pointer; padding:0; border-radius:var(--simaksi-radius-pill); display:none; align-items:center; justify-content:center;}
        .btn-clear-search:hover{background:rgba(255,255,255,.12);}
        .btn-search{display:inline-flex; align-items:center; justify-content:center; flex-shrink:0; width:var(--simaksi-touch); height:var(--simaksi-touch); background:var(--simaksi-primary); color:#ffffff; border:none; border-radius:var(--simaksi-radius-pill); cursor:pointer; transition:background-color .15s ease;}
        .btn-search:hover{background:var(--simaksi-accent);}

        .simaksi-logo{height:40px; width:auto; border-radius:var(--simaksi-radius-control);}
        .navbar-user-pill{
            display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
            min-height:var(--simaksi-touch);
            padding:var(--simaksi-space-1) var(--simaksi-space-3) var(--simaksi-space-1) var(--simaksi-space-1);
            border-radius:var(--simaksi-radius-pill); background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.16);
            max-width:180px;
        }
        .navbar-user-avatar{
            width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center;
            background:var(--simaksi-primary); color:#ffffff; font-weight:800; font-size:var(--simaksi-fs-xs); flex-shrink:0;
        }
        .navbar-user-meta{line-height:1.25; min-width:0;}
        .navbar-user-name{font-size:var(--simaksi-fs-sm); font-weight:700; color:#ffffff; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:112px;}
        .navbar-user-role{font-size:var(--simaksi-fs-xs); color:rgba(255,255,255,.72);}
        .navbar-auth-actions{display:flex; align-items:center; gap:var(--simaksi-space-2); flex-wrap:nowrap;}

        /* Desktop: search behind an icon, account actions in one menu */
        .navbar-icon-btn{
            width:var(--simaksi-touch); height:var(--simaksi-touch); border-radius:50%;
            display:inline-flex; align-items:center; justify-content:center;
            background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.20); color:#ffffff;
            transition:background-color .15s ease;
        }
        .navbar-icon-btn:hover, .navbar-icon-btn[aria-expanded="true"]{background:rgba(255,255,255,.18);}
        .navbar-search-menu{width:320px; padding:var(--simaksi-space-3); border-radius:var(--simaksi-radius-card); margin-top:var(--simaksi-space-2) !important;}
        .navbar-user-toggle{
            display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
            min-height:var(--simaksi-touch); padding:var(--simaksi-space-1) var(--simaksi-space-3) var(--simaksi-space-1) var(--simaksi-space-1);
            border-radius:var(--simaksi-radius-pill); background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.20); color:#ffffff;
            transition:background-color .15s ease;
        }
        .navbar-user-toggle:hover, .navbar-user-toggle[aria-expanded="true"]{background:rgba(255,255,255,.18);}
        .navbar-user-toggle .navbar-user-name{max-width:140px;}
        .navbar-user-caret{font-size:.7rem; opacity:.8;}
        .navbar-user-menu{min-width:240px; padding:var(--simaksi-space-2); border-radius:var(--simaksi-radius-card); margin-top:var(--simaksi-space-2) !important;}
        .navbar-user-menu-head{padding:var(--simaksi-space-2) var(--simaksi-space-3) var(--simaksi-space-3); border-bottom:1px solid var(--simaksi-border); margin-bottom:var(--simaksi-space-2); max-width:280px;}
        .navbar-user-menu .dropdown-item{border-radius:var(--simaksi-radius-control); padding:var(--simaksi-space-2) var(--simaksi-space-3); min-height:var(--simaksi-touch); display:flex; align-items:center;}
        .navbar-user-menu .dropdown-item.text-danger:hover{background:var(--simaksi-danger-bg);}

        /* Mobile collapse panel */
        @media (max-width: 991.98px){
            .navbar-shell{flex-wrap:wrap; gap:var(--simaksi-space-3);}
            .navbar-brand-wrap{flex:1 1 auto; min-width:0;}
            .app-navbar .navbar-brand{min-width:0;}
            .app-navbar-collapse{
                background:var(--simaksi-sidebar);
                border:1px solid rgba(255,255,255,.12);
                border-radius:var(--simaksi-radius-card);
                margin-top:var(--simaksi-space-3);
                padding:var(--simaksi-space-3);
            }
            .app-navbar-nav{flex-direction:column; align-items:stretch !important; gap:var(--simaksi-space-1);}
            .app-navbar-nav .nav-link{padding:var(--simaksi-space-2) var(--simaksi-space-4);}
            .search-container{width:100%; margin-bottom:var(--simaksi-space-2);}
            .navbar-auth-actions{flex-direction:column; align-items:stretch; width:100%;}
            .navbar-auth-actions .btn, .navbar-auth-actions form{width:100%;}
            .navbar-user-pill{max-width:none;}
            .navbar-user-name{max-width:none;}
            .navbar-user-meta{display:block;}
        }
        @media (min-width: 992px){
            .app-navbar-collapse{display:none !important;}
        }

        /* ================= FOOTER ================= */
        footer{background:var(--simaksi-sidebar); color:rgba(255,255,255,.88); text-align:center; padding:var(--simaksi-space-6) var(--simaksi-space-4); font-size:var(--simaksi-fs-sm);}
        footer a{color:#ffffff; text-decoration:underline;}

    </style>

    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten</a>

    @php
        // One source for both menus (desktop bar + mobile panel).
        // Active state by route name (the URL patterns used before never
        // matched /rute_pendakian or /dashboard).
        $homeActive = auth()->check()
            ? request()->routeIs('dashboard', 'admin.dashboard')
            : request()->routeIs('landing');
        $navItems = [
            ['label' => 'Home', 'href' => auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard')) : route('landing'), 'active' => $homeActive],
            ['label' => 'Gunung', 'href' => route('gunung.index'), 'active' => request()->routeIs('gunung.*')],
            ['label' => 'Rute', 'href' => route('rute_pendakian.index'), 'active' => request()->routeIs('rute_pendakian.*', 'rute.by-gunung')],
        ];
        $aboutItem = ['label' => 'Tentang', 'href' => route('tentang'), 'active' => request()->routeIs('tentang')];
        $panduanItem = ['label' => 'Panduan', 'href' => route('panduan'), 'active' => request()->routeIs('panduan')];
        if (auth()->check()) {
            // Signed in: "Tentang" moves into the user menu so the bar keeps five links.
            $navItems[] = ['label' => 'Pendaftaran', 'href' => route('pendaftaran.index'), 'active' => request()->routeIs('pendaftaran.*')];
            $navItems[] = $panduanItem;
            $mobileItems = array_merge($navItems, [$aboutItem]);
        } else {
            $navItems[] = $panduanItem;
            $navItems[] = $aboutItem;
            $mobileItems = $navItems;
        }
        $account = auth()->user();
        $accountName = $account ? ($account->nama_lengkap ?: $account->name ?: 'Pengguna') : null;
        $accountInitial = $account ? strtoupper(mb_substr($accountName, 0, 1)) : null;
        $accountRole = $account && $account->role === 'admin' ? 'Admin' : 'Pendaki';
        $accountHome = $account && $account->role === 'admin' ? route('admin.dashboard') : route('dashboard');
    @endphp

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar app-navbar">
        <div class="container">
            <div class="navbar-shell">
                <div class="navbar-brand-wrap">
                    <a href="{{ url('/') }}" class="navbar-brand text-white text-decoration-none d-flex align-items-center gap-2">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="simaksi-logo">
                        <span>SIMAKSI.COM</span>
                    </a>
                </div>

                <div class="navbar-menu-wrap d-none d-lg-flex">
                    <ul class="nav app-navbar-nav">
                        @foreach ($navItems as $item)
                            <li class="nav-item"><a href="{{ $item['href'] }}" class="nav-link {{ $item['active'] ? 'active' : '' }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="navbar-actions-wrap d-none d-lg-flex">
                    <div class="dropdown">
                        <button type="button" class="navbar-icon-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Cari gunung">
                            <i class="fas fa-search" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end navbar-search-menu">
                            <form action="{{ route('gunung.search') }}" method="GET" class="navbar-search-form" role="search" data-search-form>
                                <label for="navbarSearchInput" class="form-label fw-semibold simaksi-fs-sm mb-2">Cari gunung</label>
                                <div class="d-flex gap-2">
                                    <input id="navbarSearchInput" type="search" name="q" value="{{ request()->get('q') ?? '' }}" placeholder="Nama gunung atau lokasi" class="form-control" autocomplete="off" data-search-input maxlength="100">
                                    <button type="submit" class="btn btn-simaksi-primary text-white" aria-label="Cari"><i class="fas fa-search" aria-hidden="true"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @auth
                        <div class="dropdown">
                            <button type="button" class="navbar-user-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $accountName }}">
                                <span class="navbar-user-avatar" aria-hidden="true">{{ $accountInitial }}</span>
                                <span class="navbar-user-name">{{ $accountName }}</span>
                                <i class="fas fa-chevron-down navbar-user-caret" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end navbar-user-menu">
                                <li class="navbar-user-menu-head">
                                    <div class="fw-bold text-truncate">{{ $accountName }}</div>
                                    <div class="text-muted simaksi-fs-xs text-truncate">{{ $account->email }} · {{ $accountRole }}</div>
                                </li>
                                <li><a class="dropdown-item" href="{{ $accountHome }}"><i class="fas fa-gauge-high fa-fw me-2" aria-hidden="true"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('pendaftaran.index') }}"><i class="fas fa-file-signature fa-fw me-2" aria-hidden="true"></i>Pendaftaran saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('tentang') }}"><i class="fas fa-circle-info fa-fw me-2" aria-hidden="true"></i>Tentang SIMAKSI</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="m-0" data-confirm-message="Yakin ingin logout dari akun ini?" data-confirm-title="Konfirmasi Logout" data-confirm-ok="Ya, logout">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt fa-fw me-2" aria-hidden="true"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="navbar-auth-actions">
                            <a href="{{ route('login') }}" class="btn btn-simaksi-soft"><i class="fas fa-sign-in-alt me-1"></i> Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-simaksi-primary text-white"><i class="fas fa-user-plus me-1"></i> Daftar</a>
                        </div>
                    @endauth
                </div>

                <button class="navbar-toggler-simaksi d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#appNavbarCollapse" aria-controls="appNavbarCollapse" aria-expanded="false" aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- ============ MOBILE COLLAPSE PANEL ============ -->
                <div class="collapse app-navbar-collapse w-100 d-lg-none" id="appNavbarCollapse">
                    <ul class="nav app-navbar-nav">
                        @foreach ($mobileItems as $item)
                            <li class="nav-item"><a href="{{ $item['href'] }}" class="nav-link {{ $item['active'] ? 'active' : '' }}" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>

                    <form action="{{ route('gunung.search') }}" method="GET" class="mt-2" data-search-form>
                        <div class="search-container">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" name="q" value="{{ request()->get('q') ?? '' }}" placeholder="Cari gunung..." aria-label="Cari gunung" class="navbar-search-input" autocomplete="off" data-search-input maxlength="100">
                            <button type="submit" class="btn-search">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>

                    <div class="mt-2 navbar-auth-actions">
                        @auth
                            <div class="navbar-user-pill w-100 justify-content-start">
                                <div class="navbar-user-avatar" aria-hidden="true">{{ $accountInitial }}</div>
                                <div class="navbar-user-meta">
                                    <div class="navbar-user-name">{{ $accountName }}</div>
                                    <div class="navbar-user-role">{{ $accountRole }}</div>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="m-0" data-confirm-message="Yakin ingin logout dari akun ini?" data-confirm-title="Konfirmasi Logout" data-confirm-ok="Ya, logout">
                                @csrf
                                <button type="submit" class="btn btn-simaksi-danger fw-bold w-100"> <i class="fas fa-sign-out-alt me-1"></i> Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-simaksi-soft w-100"><i class="fas fa-sign-in-alt me-1"></i> Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-simaksi-primary text-white w-100"><i class="fas fa-user-plus me-1"></i> Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- ================= CONTENT ================= -->
    <main id="main-content" tabindex="-1">
        <div class="app-content">
            @yield('content')
        </div>
    </main>


    <!-- ================= FOOTER ================= -->
    <footer>
        &copy; {{ date('Y') }} SIMAKSI.COM — Jelajahi Alam Indonesia dengan Aman <i class="fas fa-tree" aria-hidden="true"></i>
    </footer>

    {{-- ✅ Bootstrap JS untuk Modal & Components --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        window.notify = function(type, title, text, options = {}) {
            const base = {
                icon: type,
                title: title || '',
                text: text || '',
                confirmButtonColor: '#28a745'
            };
            return Swal.fire(Object.assign(base, options));
        };
        window.toast = function(type, title, timer = 2600) {
            return Swal.fire({ toast: true, position: 'top-end', icon: type, title: title, showConfirmButton: false, timer: timer, timerProgressBar: true });
        };
    </script>
    <script>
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
                } catch (e) { originalAlert(message); }
            };
        })();
    </script>

    {{-- Custom Scripts dari halaman child --}}
    @stack('scripts')

    {{-- Script untuk smooth modal animation --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth animation untuk semua modal
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                modal.addEventListener('show.bs.modal', function() {
                    document.body.style.overflow = 'hidden';
                });
                
                modal.addEventListener('hidden.bs.modal', function() {
                    document.body.style.overflow = 'auto';
                });
            });

            // Auto hide alerts setelah 5 detik
            const alerts = document.querySelectorAll('.alert-success, .alert-danger, .alert-warning');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });

            // Search clear button logic
            const input = document.getElementById('navbarSearchInput');
            const clearBtn = document.getElementById('navbarSearchClear');
            function updateClear(){ if(clearBtn){ clearBtn.style.display = input && input.value ? 'inline-flex' : 'none'; } }
            if (input){
                updateClear();
                input.addEventListener('input', updateClear);
                input.addEventListener('keydown', (e)=>{ if(e.key==='Escape'){ input.value=''; input.focus(); updateClear(); }});
            }
            if (clearBtn){
                clearBtn.addEventListener('click', ()=>{ input.value=''; input.focus(); updateClear(); });
            }
        });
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
                const cleaned = raw.replace(/[^A-Za-z\s'.-]/g, '').replace(/\s{2,}/g, ' ');
                const value = normalizeSpaces(cleaned);
                // While typing, keep the space just typed (trimming it made multi-word names impossible);
                // the field is tidied fully on change (leaving the field) and on submit.
                const shown = typing ? cleaned.replace(/^\s+/, '') : value;
                if (shown !== raw) el.value = shown;

                if (!value) return setInvalid(el, 'Nama wajib diisi.'), false;
                if (value.length < 3) return setInvalid(el, 'Nama minimal 3 karakter.'), false;
                if (/^\d+$/.test(value)) return setInvalid(el, 'Nama tidak boleh hanya angka.'), false;
                if (!/[A-Za-z]/.test(value)) return setInvalid(el, 'Nama harus mengandung huruf.'), false;
                clearInvalid(el);
                return true;
            }

            function validatePhone(el) {
                const digits = String(el.value || '').replace(/\D/g, '').slice(0, 15);
                el.value = digits;
                if (!digits) return setInvalid(el, 'Nomor HP wajib diisi.'), false;
                if (digits.length < 10 || digits.length > 15) return setInvalid(el, 'Nomor HP harus 10-15 digit angka.'), false;
                clearInvalid(el);
                return true;
            }

            function validateAge(el) {
                const digits = String(el.value || '').replace(/\D/g, '');
                el.value = digits;
                const value = parseInt(digits || '0', 10);
                if (!digits) return setInvalid(el, 'Usia wajib diisi.'), false;
                if (value < 1 || value > 100) return setInvalid(el, 'Usia harus antara 1 sampai 100 tahun.'), false;
                clearInvalid(el);
                return true;
            }

            function validatePositiveInt(el, min = 1, allowZero = false) {
                const digits = String(el.value || '').replace(/\D/g, '');
                el.value = digits;
                if (!digits && !allowZero) return setInvalid(el, 'Field ini wajib diisi.'), false;
                if (!digits && allowZero) return clearInvalid(el), true;
                const value = parseInt(digits, 10);
                if (!allowZero && value < min) return setInvalid(el, `Nilai minimal ${min}.`), false;
                if (allowZero && value < 0) return setInvalid(el, 'Nilai tidak boleh negatif.'), false;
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

            function validateIdentity(el) {
                const selector = el.dataset.identityTypeTarget;
                const typeEl = selector ? document.querySelector(selector) : null;
                const identityType = (typeEl ? typeEl.value : '').toUpperCase();
                const raw = String(el.value || '').toUpperCase().replace(/\s+/g, '');
                const cleaned = identityType === 'KTP' || identityType === 'KK'
                    ? raw.replace(/\D/g, '').slice(0, 16)
                    : raw.replace(/[^A-Z0-9]/g, '').slice(0, 20);
                el.value = cleaned;

                if (!cleaned) return setInvalid(el, 'Nomor identitas wajib diisi.'), false;
                if (identityType === 'KTP' || identityType === 'KK') {
                    if (!/^\d{16}$/.test(cleaned)) return setInvalid(el, `Nomor identitas untuk ${identityType} wajib tepat 16 digit angka.`), false;
                } else if (identityType === 'SIM') {
                    if (!/^[A-Z0-9]{5,20}$/.test(cleaned)) return setInvalid(el, 'Nomor SIM hanya boleh huruf/angka dengan panjang 5-20 karakter.'), false;
                } else if (!/^[A-Z0-9]{4,20}$/.test(cleaned)) {
                    return setInvalid(el, 'Nomor identitas hanya boleh huruf/angka dengan panjang wajar.'), false;
                }

                clearInvalid(el);
                return true;
            }

            function validateFile(el) {
                if (!el.files || !el.files.length) {
                    clearInvalid(el);
                    return true;
                }
                const allowed = (el.dataset.allowedExt || '').split(',').map(v => v.trim().toLowerCase()).filter(Boolean);
                if (!allowed.length) {
                    clearInvalid(el);
                    return true;
                }
                const fileName = el.files[0].name.toLowerCase();
                const ext = fileName.includes('.') ? fileName.split('.').pop() : '';
                if (!allowed.includes(ext)) return setInvalid(el, `File harus berformat: ${allowed.join(', ')}.`), false;
                clearInvalid(el);
                return true;
            }

            function sanitizeSearchValue(value) {
                return normalizeSpaces(String(value || '').replace(/[<>{}[\]^`;$\\|]/g, ''));
            }

            function validateField(el, typing = false) {
                const type = el.dataset.validate;
                if (!type) return true;
                if (type === 'name') return validateName(el, typing);
                if (type === 'phone') return validatePhone(el);
                if (type === 'age') return validateAge(el);
                if (type === 'email') return validateEmail(el);
                if (type === 'identity') return validateIdentity(el);
                if (type === 'quantity') return validatePositiveInt(el, 1, false);
                if (type === 'price') return validatePositiveInt(el, 0, true);
                if (type === 'file') return validateFile(el);
                return true;
            }

            document.addEventListener('input', function (e) {
                const el = e.target;
                if (!(el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement || el instanceof HTMLSelectElement)) return;
                if (el.dataset.validate) validateField(el, true);
            });

            document.addEventListener('change', function (e) {
                const el = e.target;
                if (!(el instanceof HTMLInputElement || el instanceof HTMLTextAreaElement || el instanceof HTMLSelectElement)) return;
                if (el.dataset.validate) validateField(el);
                if (el.matches('[data-identity-type-source]')) {
                    const target = document.querySelector(el.dataset.identityTypeSource);
                    if (target) validateIdentity(target);
                }
            });

            document.addEventListener('input', function (e) {
                const el = e.target;
                if (!(el instanceof HTMLInputElement)) return;
                if (el.type === 'search' || el.hasAttribute('data-search-input')) {
                    // Same as names: keep the space just typed; the submit handler sanitizes fully.
                    const typed = String(el.value || '').replace(/[<>{}[\]^`;$\\|]/g, '').replace(/\s{2,}/g, ' ').replace(/^\s+/, '');
                    if (typed !== el.value) el.value = typed;
                }
            });

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;

                const searchInput = form.querySelector('[data-search-input]');
                if (searchInput) {
                    searchInput.value = sanitizeSearchValue(searchInput.value);
                    if (!searchInput.value) {
                        e.preventDefault();
                        Swal.fire({ icon: 'info', title: 'Masukkan kata kunci pencarian terlebih dahulu.', confirmButtonColor: '#28a745' });
                        return;
                    }
                }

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
                if (confirmMessage) {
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
                }
            }, true);
        })();
    </script>
<script>
document.addEventListener('hidden.bs.modal', function () {
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = 'auto';
});
</script>


</body>
</html>
