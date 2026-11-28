<!-- resources/views/auth/register.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIMAKSI.COM</title>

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
        .auth-shell{ width:100%; max-width:560px; margin:auto; animation:slideUp .4s ease; }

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
        .btn-register{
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
        .btn-register:hover{ background:var(--simaksi-accent); border-color:var(--simaksi-accent); }
        .btn-register:disabled{ opacity:.64; cursor:not-allowed; }

        @media (max-width:480px){
            .auth-card{ padding:var(--simaksi-space-6) var(--simaksi-space-4); }
            .auth-title{ font-size:var(--simaksi-fs-lg); }
        }

        .auth-body{ max-height:76vh; overflow-y:auto; padding-right:var(--simaksi-space-1); }
        .auth-body::-webkit-scrollbar{ width:8px; }
        .auth-body::-webkit-scrollbar-track{ background:transparent; }
        .auth-body::-webkit-scrollbar-thumb{ background:var(--simaksi-border); border-radius:var(--simaksi-radius-pill); }
        /* small screens: let the page scroll instead of a nested scroll box */
        @media (max-width:575.98px){ .auth-body{ max-height:none; overflow:visible; padding-right:0; } }

        .form-row{ display:grid; grid-template-columns:1fr 1fr; gap:var(--simaksi-space-4); }
        .form-group.full-width{ grid-column:1 / -1; }
        .form-label .required{ color:var(--simaksi-danger-text); }

        textarea.form-input{ min-height:96px; resize:vertical; }
        .form-input.error, .form-input.is-invalid{ border-color:var(--simaksi-danger-text); background:var(--simaksi-danger-bg); }

        .error-message{
            color:var(--simaksi-danger-text); font-size:var(--simaksi-fs-sm); margin-top:var(--simaksi-space-1);
            display:flex; align-items:center; gap:var(--simaksi-space-1);
        }

        .password-strength{ height:4px; background:var(--simaksi-border); border-radius:var(--simaksi-radius-pill); margin-top:var(--simaksi-space-2); overflow:hidden; }
        .password-strength-bar{ height:100%; width:0; transition:width .3s ease; border-radius:var(--simaksi-radius-pill); }
        .password-strength-bar.weak{ width:33%; background:var(--simaksi-danger-text); }
        .password-strength-bar.medium{ width:66%; background:var(--simaksi-warning-text); }
        .password-strength-bar.strong{ width:100%; background:var(--simaksi-primary); }
        .password-hint{ font-size:var(--simaksi-fs-xs); color:var(--simaksi-muted); margin-top:var(--simaksi-space-1); }
        /* The script paints #strengthText with fixed inline colours (the amber one is ~3:1).
           Map each state to an accessible token with CSS only; the script is untouched. */
        .form-group:has(.password-strength-bar.weak) #strengthText{ color:var(--simaksi-danger-text) !important; }
        .form-group:has(.password-strength-bar.medium) #strengthText{ color:var(--simaksi-warning-text) !important; }
        .form-group:has(.password-strength-bar.strong) #strengthText{ color:var(--simaksi-accent) !important; }

        .terms-checkbox{ display:flex; align-items:flex-start; gap:var(--simaksi-space-3); margin-bottom:var(--simaksi-space-6); }
        .terms-checkbox input[type="checkbox"]{ margin-top:2px; width:20px; height:20px; flex-shrink:0; accent-color:var(--simaksi-primary); cursor:pointer; }
        .terms-checkbox label{ font-size:var(--simaksi-fs-sm); color:var(--simaksi-muted); cursor:pointer; }
        .terms-checkbox a{ color:var(--simaksi-primary); text-decoration:underline; font-weight:600; }
        .terms-checkbox a:hover{ color:var(--simaksi-accent); }

        @media (max-width:768px){
            .form-row{ grid-template-columns:1fr; gap:0; }
        }
    </style>
</head>
<body>
    <main class="auth-page">
    <div class="auth-shell">
        <a href="{{ url('/') }}" class="auth-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali ke Beranda</a>

        <div class="auth-card">
            <div class="auth-brand">
                <span class="auth-brand-icon"><img src="{{ asset('images/logo.png') }}" alt="Logo SIMAKSI"></span>
                <div>
                    <div class="auth-brand-name">SIMAKSI.COM</div>
                    <div class="auth-brand-sub">Sistem Informasi Manajemen Pendakian</div>
                </div>
            </div>

            <h1 class="auth-title">Buat akun baru</h1>
            <p class="auth-subtitle">Daftar untuk mulai mengajukan izin pendakian.</p>

            <div class="auth-body">
                {{-- Alert Info untuk Google OAuth --}}
                @if(session('info'))
                    <div class="alert alert-success">
                        <i class="fa fa-circle-info mt-1" aria-hidden="true"></i>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                {{-- Alert Error --}}
                @if($errors->any())
                    <div class="alert alert-error">
                        <i class="fa fa-circle-exclamation mt-1" aria-hidden="true"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST" id="registerForm" novalidate>
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span class="required" aria-hidden="true">*</span></label>
                        <div class="input-wrap">
                            <i class="fa fa-user field-icon" aria-hidden="true"></i>
                            <input type="text" name="nama_lengkap" class="form-input"
                                   placeholder="Masukkan nama lengkap"
                                   required
                                   minlength="3"
                                   maxlength="100"
                                   autocomplete="name"
                                   value="{{ old('nama_lengkap') }}">
                        </div>
                        @error('nama_lengkap')
                            <div class="error-message"><i class="fa fa-triangle-exclamation" aria-hidden="true"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Email <span class="required" aria-hidden="true">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-envelope field-icon" aria-hidden="true"></i>
                                <input type="email" name="email" class="form-input"
                                       placeholder="contoh@email.com"
                                       required
                                       maxlength="100"
                                       autocomplete="email"
                                       value="{{ old('email', session('google_user.email') ?? '') }}">
                            </div>
                            @error('email')
                                <div class="error-message"><i class="fa fa-triangle-exclamation" aria-hidden="true"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">No. Telepon <span class="required" aria-hidden="true">*</span></label>
                            <div class="input-wrap">
                                <i class="fa fa-phone field-icon" aria-hidden="true"></i>
                                <input type="tel" name="no_telepon" class="form-input"
                                       placeholder="08123456789"
                                       required
                                       minlength="10"
                                       maxlength="15"
                                       inputmode="numeric"
                                       pattern="[0-9]{10,15}"
                                       autocomplete="tel"
                                       value="{{ old('no_telepon') }}">
                            </div>
                            @error('no_telepon')
                                <div class="error-message"><i class="fa fa-triangle-exclamation" aria-hidden="true"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat <span class="required" aria-hidden="true">*</span></label>
                        <div class="input-wrap">
                            <i class="fa fa-location-dot field-icon" aria-hidden="true"></i>
                            <textarea name="alamat" class="form-input"
                                      placeholder="Masukkan alamat lengkap"
                                      maxlength="255"
                                      required>{{ old('alamat') }}</textarea>
                        </div>
                        @error('alamat')
                            <div class="error-message"><i class="fa fa-triangle-exclamation" aria-hidden="true"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="password">Password <span class="required" aria-hidden="true">*</span></label>
                            <div class="input-wrap password-wrapper">
                                <i class="fa fa-lock field-icon" aria-hidden="true"></i>
                                <input type="password" name="password" id="password"
                                       class="form-input"
                                       placeholder="Minimal 6 karakter"
                                       required
                                       onkeyup="checkPasswordStrength()">
                                <i class="fa fa-eye toggle-password" onclick="togglePassword('password')"></i>
                            </div>
                            <div class="password-strength">
                                <div class="password-strength-bar" id="strengthBar"></div>
                            </div>
                            <div class="password-hint" id="strengthText">Masukkan password</div>
                            @error('password')
                                <div class="error-message"><i class="fa fa-triangle-exclamation" aria-hidden="true"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Konfirmasi Password <span class="required" aria-hidden="true">*</span></label>
                            <div class="input-wrap password-wrapper">
                                <i class="fa fa-lock field-icon" aria-hidden="true"></i>
                                <input type="password" name="password_confirmation"
                                       id="password_confirmation"
                                       class="form-input"
                                       placeholder="Ulangi password"
                                       required>
                                <i class="fa fa-eye toggle-password" onclick="togglePassword('password_confirmation')"></i>
                            </div>
                            @error('password_confirmation')
                                <div class="error-message"><i class="fa fa-triangle-exclamation" aria-hidden="true"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="terms-checkbox">
                        <input type="checkbox" name="terms" id="terms" required>
                        <label for="terms">
                            Saya menyetujui <a href="#">Syarat &amp; Ketentuan</a> dan
                            <a href="#">Kebijakan Privasi</a> SIMAKSI.COM
                        </label>
                    </div>

                    <button type="submit" class="btn-register" id="btnSubmit">
                        <i class="fa fa-user-plus me-1" aria-hidden="true"></i> Daftar Sekarang
                    </button>
                </form>

                <div class="divider"><span>atau</span></div>

                <div class="auth-footer-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk Sekarang</a>
                </div>
            </div>
        </div>
    </div>
    </main>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleIcon = event.target.closest('.toggle-password');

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

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');

            // Reset
            strengthBar.className = 'password-strength-bar';

            if (password.length === 0) {
                strengthText.textContent = 'Masukkan password';
                return;
            }

            let strength = 0;

            // Check length
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;

            // Check for numbers
            if (/\d/.test(password)) strength++;

            // Check for uppercase
            if (/[A-Z]/.test(password)) strength++;

            // Check for special characters
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            // Set strength
            if (strength <= 2) {
                strengthBar.classList.add('weak');
                strengthText.textContent = 'Password lemah';
                strengthText.style.color = '#dc2626';
            } else if (strength <= 4) {
                strengthBar.classList.add('medium');
                strengthText.textContent = 'Password sedang';
                strengthText.style.color = '#d97706';
            } else {
                strengthBar.classList.add('strong');
                strengthText.textContent = 'Password kuat';
                strengthText.style.color = '#15803d';
            }
        }

        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const terms = document.getElementById('terms').checked;

            if (password !== confirmPassword) {
                e.preventDefault();
                Swal.fire({ icon: 'warning', title: 'Validasi Gagal', text: 'Password dan konfirmasi password tidak sama!' });
                return false;
            }

            if (!terms) {
                e.preventDefault();
                Swal.fire({ icon: 'info', title: 'Perlu Persetujuan', text: 'Anda harus menyetujui Syarat & Ketentuan!' });
                return false;
            }

            // Disable button to prevent double submit
            document.getElementById('btnSubmit').disabled = true;
            document.getElementById('btnSubmit').innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Mendaftar...';
        });
        // Fallback: override alert() menjadi SweetAlert jika dipanggil
        (function(){
            const originalAlert = window.alert;
            window.alert = function(message){
                try { Swal.fire({ icon: 'info', title: String(message || '') }); } catch(e) { originalAlert(message); }
            };
        })();
    </script>
    <script>
        (function () {
            const form = document.getElementById('registerForm');
            if (!form) return;

            function setFieldError(field, message) {
                field.classList.add('is-invalid', 'error');
                field.setCustomValidity(message);
                let error = field.parentElement.parentElement.querySelector('.client-error');
                if (!error) {
                    error = document.createElement('div');
                    error.className = 'error-message client-error';
                    field.parentElement.parentElement.appendChild(error);
                }
                error.innerHTML = '<i class="fa fa-triangle-exclamation"></i> ' + message;
            }

            function clearFieldError(field) {
                field.classList.remove('is-invalid', 'error');
                field.setCustomValidity('');
                const error = field.parentElement.parentElement.querySelector('.client-error');
                if (error) error.remove();
            }

            function normalizeName(value) {
                return String(value || '').replace(/[^A-Za-z\s'.-]/g, '').replace(/\s+/g, ' ').trim();
            }

            function validateField(field) {
                if (field.name === 'nama_lengkap') {
                    field.value = normalizeName(field.value);
                    if (field.value.length < 3) return setFieldError(field, 'Nama lengkap minimal 3 karakter.'), false;
                    if (/^\d+$/.test(field.value) || !/[A-Za-z]/.test(field.value)) return setFieldError(field, 'Nama lengkap harus mengandung huruf.'), false;
                }

                if (field.name === 'email') {
                    field.value = String(field.value || '').replace(/\s+/g, '');
                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) return setFieldError(field, 'Format email tidak valid.'), false;
                }

                if (field.name === 'no_telepon') {
                    field.value = String(field.value || '').replace(/\D/g, '').slice(0, 15);
                    if (!/^\d{10,15}$/.test(field.value)) return setFieldError(field, 'Nomor HP harus 10-15 digit angka.'), false;
                }

                clearFieldError(field);
                return true;
            }

            ['nama_lengkap', 'email', 'no_telepon'].forEach((name) => {
                const field = form.querySelector(`[name="${name}"]`);
                if (!field) return;
                field.addEventListener('input', () => validateField(field));
                field.addEventListener('blur', () => validateField(field));
            });

            form.addEventListener('submit', function (e) {
                if (form.dataset.confirmed === 'true') {
                    delete form.dataset.confirmed;
                    return;
                }

                const fields = ['nama_lengkap', 'email', 'no_telepon']
                    .map((name) => form.querySelector(`[name="${name}"]`))
                    .filter(Boolean);

                for (const field of fields) {
                    if (!validateField(field)) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        field.focus();
                        Swal.fire({ icon: 'warning', title: 'Validasi Gagal', text: 'Periksa kembali data yang masih tidak valid.' });
                        return;
                    }
                }

                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('password_confirmation').value;
                const terms = document.getElementById('terms').checked;

                if (password !== confirmPassword) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    Swal.fire({ icon: 'warning', title: 'Validasi Gagal', text: 'Password dan konfirmasi password tidak sama!' });
                    return;
                }

                if (!terms) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    Swal.fire({ icon: 'info', title: 'Perlu Persetujuan', text: 'Anda harus menyetujui Syarat & Ketentuan!' });
                    return;
                }

                e.preventDefault();
                e.stopImmediatePropagation();
                Swal.fire({
                    icon: 'question',
                    title: 'Konfirmasi Pendaftaran',
                    text: 'Pastikan data akun yang Anda isi sudah benar.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, daftar',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#15803d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        document.getElementById('btnSubmit').disabled = true;
                        document.getElementById('btnSubmit').innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Mendaftar...';
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                });
            }, true);
        })();
    </script>
</body>
</html>
