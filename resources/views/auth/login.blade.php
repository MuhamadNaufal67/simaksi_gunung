<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIMAKSI.COM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    @include('partials.simaksi-tokens')

    <style>
        /* Auth page. Tokens, body font/colour/background, focus ring and
           reduced-motion come from partials/simaksi-tokens. */
        *{ margin:0; padding:0; }

        .auth-page{ min-height:100vh; display:flex; padding:var(--simaksi-space-6) var(--simaksi-space-4); }
        .auth-shell{ width:100%; max-width:440px; margin:auto; animation:slideUp .4s ease; }
        /* From 992px the brand panel (partials/auth-panel) sits left of the card and carries the brand */
        @media (min-width:992px){
            .auth-shell{ max-width:1040px; }
            .auth-card{ display:flex; flex-direction:column; justify-content:center; }
            .auth-card > .auth-brand{ display:none; }
        }

        @keyframes slideUp{ from{ opacity:0; transform:translateY(16px);} to{ opacity:1; transform:translateY(0);} }

        .auth-back{
            display:inline-flex; align-items:center; gap:var(--simaksi-space-2);
            min-height:var(--simaksi-touch);
            color:var(--simaksi-muted); text-decoration:none; font-weight:600; font-size:var(--simaksi-fs-sm);
            margin-bottom:var(--simaksi-space-4);
        }
        .auth-back:hover{ color:var(--simaksi-accent); text-decoration:underline; }

        .auth-card{
            background:var(--simaksi-card);
            border:1px solid var(--simaksi-border);
            border-radius:var(--simaksi-radius-card);
            box-shadow:var(--simaksi-shadow);
            padding:var(--simaksi-space-8);
        }

        .auth-brand{ display:flex; align-items:center; gap:var(--simaksi-space-3); margin-bottom:var(--simaksi-space-6); }
        .auth-brand-icon{
            width:44px; height:44px; border-radius:var(--simaksi-radius-control);
            background:var(--simaksi-primary);
            display:flex; align-items:center; justify-content:center;
            color:#fff; flex-shrink:0; overflow:hidden;
        }
        .auth-brand-icon img{ width:100%; height:100%; object-fit:contain; }
        .auth-brand-name{ font-weight:800; font-size:var(--simaksi-fs-base); line-height:var(--simaksi-lh-heading); color:var(--simaksi-text); }
        .auth-brand-sub{ font-size:var(--simaksi-fs-xs); color:var(--simaksi-muted); font-weight:500; }

        .auth-title{ font-size:var(--simaksi-fs-xl); font-weight:800; line-height:var(--simaksi-lh-heading); margin-bottom:var(--simaksi-space-1); letter-spacing:-.01em; }
        .auth-subtitle{ font-size:var(--simaksi-fs-sm); color:var(--simaksi-muted); margin-bottom:var(--simaksi-space-6); }

        .form-group{ margin-bottom:var(--simaksi-space-4); }
        .form-label{ display:block; font-weight:600; font-size:var(--simaksi-fs-sm); color:var(--simaksi-text); margin-bottom:var(--simaksi-space-2); }

        .input-wrap{ position:relative; }
        /* icons sit on the first 44px line, so they also align on textareas */
        .input-wrap i.field-icon{
            position:absolute; left:var(--simaksi-space-4); top:22px; transform:translateY(-50%);
            color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm); pointer-events:none;
        }

        /* Input boundary 3:1 (WCAG 1.4.11): #7b899c = muted 85% + white */
        .form-input{
            width:100%;
            min-height:var(--simaksi-touch);
            padding:10px var(--simaksi-space-3) 10px 44px;
            border:1px solid #7b899c;
            border-color:color-mix(in srgb, var(--simaksi-muted) 85%, #fff);
            border-radius:var(--simaksi-radius-control);
            font-size:var(--simaksi-fs-base);
            font-family:inherit;
            background:var(--simaksi-card);
            color:var(--simaksi-text);
            transition:border-color .15s ease, box-shadow .15s ease;
        }
        .form-input::placeholder{ color:var(--simaksi-muted); opacity:1; }
        .form-input:focus{ border-color:var(--simaksi-primary); box-shadow:0 0 0 3px var(--simaksi-primary-soft); }
        .form-input:focus-visible{ outline:var(--simaksi-focus-ring); outline-offset:2px; }

        .password-wrapper .form-input{ padding-right:48px; }
        /* the icon is the click target (onclick in markup): give it a 44px hit area */
        .toggle-password{
            position:absolute; right:0; top:22px; transform:translateY(-50%);
            width:var(--simaksi-touch); height:var(--simaksi-touch);
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm);
        }
        .toggle-password:hover{ color:var(--simaksi-accent); }

        .divider{ display:flex; align-items:center; margin:var(--simaksi-space-6) 0; color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm); }
        .divider::before, .divider::after{ content:''; flex:1; height:1px; background:var(--simaksi-border); }
        .divider span{ padding:0 var(--simaksi-space-3); }

        .auth-footer-link{ text-align:center; color:var(--simaksi-muted); font-size:var(--simaksi-fs-sm); }
        .auth-footer-link a{ color:var(--simaksi-primary); font-weight:700; text-decoration:none; }
        .auth-footer-link a:hover{ color:var(--simaksi-accent); text-decoration:underline; }

        /* Alerts: base (border, radius, padding, size) and .alert-success from the partial */
        .alert{ display:flex; align-items:flex-start; gap:var(--simaksi-space-2); margin-bottom:var(--simaksi-space-4); animation:slideDown .3s ease; }
        .alert > i{ margin-top:4px; }
        @keyframes slideDown{ from{ opacity:0; transform:translateY(-8px);} to{ opacity:1; transform:translateY(0);} }
        .alert-error{ background:var(--simaksi-danger-bg); color:var(--simaksi-danger-text); }

        /* Primary submit button (one style for .btn-login / .btn-register) */
        .btn-login{
            width:100%;
            min-height:var(--simaksi-touch);
            display:inline-flex; align-items:center; justify-content:center; gap:var(--simaksi-space-2);
            padding:var(--simaksi-space-3) var(--simaksi-space-4);
            background:var(--simaksi-primary);
            color:#fff;
            border:1px solid var(--simaksi-primary);
            border-radius:var(--simaksi-radius-control);
            font-size:var(--simaksi-fs-base);
            font-weight:700;
            font-family:inherit;
            cursor:pointer;
            transition:background-color .15s ease, border-color .15s ease;
        }
        .btn-login:hover{ background:var(--simaksi-accent); border-color:var(--simaksi-accent); }
        .btn-login:disabled{ opacity:.64; cursor:not-allowed; }

        @media (max-width:480px){
            .auth-card{ padding:var(--simaksi-space-6) var(--simaksi-space-4); }
            .auth-title{ font-size:var(--simaksi-fs-lg); }
        }

        .remember-forgot{
            display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:var(--simaksi-space-2);
            margin-bottom:var(--simaksi-space-6); font-size:var(--simaksi-fs-sm);
        }
        .remember-me{ display:flex; align-items:center; gap:var(--simaksi-space-2); min-height:var(--simaksi-touch); cursor:pointer; color:var(--simaksi-muted); }
        .remember-me input[type="checkbox"]{ width:20px; height:20px; accent-color:var(--simaksi-primary); cursor:pointer; }

        .btn-google{
            display:flex; align-items:center; justify-content:center; gap:var(--simaksi-space-2);
            width:100%; min-height:var(--simaksi-touch);
            padding:var(--simaksi-space-2) var(--simaksi-space-4);
            background:var(--simaksi-card); color:var(--simaksi-text);
            border:1px solid var(--simaksi-border);
            border-radius:var(--simaksi-radius-control);
            text-decoration:none; font-weight:600; font-size:var(--simaksi-fs-sm);
            transition:background-color .15s ease, border-color .15s ease;
        }
        .btn-google:hover{ background:var(--simaksi-bg); border-color:var(--simaksi-primary); }

        .auth-footer-link{ margin-top:var(--simaksi-space-6); }
    </style>
</head>
<body>
    <main class="auth-page">
    <div class="auth-shell">
        <a href="{{ url('/') }}" class="auth-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali ke Beranda</a>

        <div class="auth-split">
        @include('partials.auth-panel', ['heading' => 'Satu akun untuk semua pendakianmu', 'points' => ['Ajukan SIMAKSI online', 'Pantau status persetujuan', 'Cetak bukti izin PDF']])

        <div class="auth-card">
            <div class="auth-brand">
                <span class="auth-brand-icon"><img src="{{ asset('images/logo.png') }}" alt="Logo SIMAKSI"></span>
                <div>
                    <div class="auth-brand-name">SIMAKSI.COM</div>
                    <div class="auth-brand-sub">Sistem Informasi Manajemen Pendakian</div>
                </div>
            </div>

            <h1 class="auth-title">Masuk ke akun Anda</h1>
            <p class="auth-subtitle">Kelola pendaftaran pendakian Anda dengan mudah.</p>

            {{-- Alert Error --}}
            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fa fa-circle-exclamation mt-1" aria-hidden="true"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa fa-circle-check mt-1" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- Alert Warning (dari middleware redirect) --}}
            @if(session('warning'))
                <div class="alert alert-error" id="warningAlert">
                    <i class="fa fa-triangle-exclamation mt-1" aria-hidden="true"></i>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="loginForm" novalidate>
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <i class="fa fa-envelope field-icon" aria-hidden="true"></i>
                        <input type="email" name="email" id="email" class="form-input" placeholder="masukkan@email.com" required value="{{ old('email') }}" maxlength="100" autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap password-wrapper">
                        <i class="fa fa-lock field-icon" aria-hidden="true"></i>
                        <input type="password" name="password" id="password" class="form-input" placeholder="••••••••" required autocomplete="current-password">
                        <i class="fa fa-eye toggle-password" onclick="togglePassword()"></i>
                    </div>
                </div>

                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-login"><i class="fa fa-right-to-bracket me-1" aria-hidden="true"></i> Masuk</button>
            </form>

            <div class="divider"><span>atau</span></div>

            {{-- Google Login Button --}}
            <a href="{{ route('auth.google') }}" class="btn-google">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Masuk dengan Google
            </a>

            <div class="auth-footer-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>
        </div>
    </div>
    </div>
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.toggle-password');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Tutup otomatis alert setelah 4 detik
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.transition = 'opacity 0.6s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 600);
            }
        }, 4000);

        document.getElementById('loginForm')?.addEventListener('submit', function (e) {
            const email = this.querySelector('input[name="email"]');
            if (!email) return;
            email.value = String(email.value || '').replace(/\s+/g, '');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                e.preventDefault();
                Swal.fire({ icon: 'warning', title: 'Format email tidak valid.', confirmButtonColor: '#15803d' });
                email.focus();
            }
        });
    </script>
</body>
</html>
