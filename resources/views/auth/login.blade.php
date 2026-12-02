<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('assets/frontend/svg/favIcon.svg') }}" type="image/svg+xml" />
    <title>Sign In | iSearch Solution Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}" />

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #FFFFFF;
            color: #1E293B;
        }

        .login-fullscreen {
            min-height: 100vh;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Left Full-Height Brand Panel ── */
        .login-brand {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #1E40AF 0%, #2563EB 48%, #3B82F6 100%);
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #FFFFFF;
        }
        .login-brand::before {
            content: "";
            position: absolute;
            width: 560px;
            height: 560px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.14);
            top: -180px;
            right: -180px;
            pointer-events: none;
        }
        .login-brand::after {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.28) 0%, transparent 70%);
            bottom: -120px;
            left: -100px;
            pointer-events: none;
        }
        .login-brand__ring {
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.10);
            bottom: -90px;
            right: 60px;
            pointer-events: none;
        }
        .login-brand__top,
        .login-brand__mid,
        .login-brand__foot {
            position: relative;
            z-index: 2;
        }
        .login-brand__badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
            color: #FFFFFF;
        }
        .login-brand__dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #FB923C;
            box-shadow: 0 0 0 4px rgba(251, 146, 60, 0.28);
        }
        .login-brand__title {
            font-size: 40px;
            font-weight: 800;
            line-height: 1.16;
            letter-spacing: -0.9px;
            margin: 0 0 14px;
            color: #FFFFFF;
            max-width: 480px;
        }
        .login-brand__sub {
            font-size: 15.5px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.85);
            margin: 0 0 36px;
            max-width: 440px;
        }
        .login-brand__list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-width: 420px;
        }
        .login-brand__item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            font-size: 14px;
            font-weight: 600;
            color: #FFFFFF;
        }
        .login-brand__icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .login-brand__foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.72);
        }

        /* ── Right Full-Height Form Panel ── */
        .login-form-side {
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
        }
        .login-logo {
            margin-bottom: 32px;
        }
        .login-logo img {
            height: 38px;
            width: auto;
            display: block;
            background: transparent !important;
        }
        .login-title {
            font-size: 26px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.5px;
            margin: 0 0 6px;
        }
        .login-desc {
            font-size: 14px;
            color: #64748B;
            margin: 0 0 28px;
        }
        .login-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }
        .login-field {
            position: relative;
        }
        .login-field__icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            pointer-events: none;
            display: inline-flex;
            transition: color 0.16s ease;
        }
        .login-input {
            width: 100%;
            height: 48px;
            padding: 0 16px 0 44px;
            border-radius: 12px;
            border: 1px solid #CBD5E1;
            background: #F8FAFC;
            font-size: 14.5px;
            font-weight: 500;
            color: #0F172A;
            transition: background-color 0.16s ease, border-color 0.16s ease, box-shadow 0.16s ease;
        }
        .login-input--pw {
            padding-right: 46px;
        }
        .login-input:focus {
            outline: none;
            background: #FFFFFF;
            border-color: #60A5FA;
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.22);
        }
        .login-field:focus-within .login-field__icon {
            color: #2563EB;
        }
        .login-input.is-invalid {
            border-color: #DC2626;
            background: #FEF2F2;
        }
        .login-pw-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: none;
            background: transparent;
            color: #64748B;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .login-pw-btn:hover {
            background: #EFF6FF;
            color: #2563EB;
        }
        .login-btn {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 12px;
            background: #F97316;
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(249, 115, 22, 0.28);
            transition: background-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        }
        .login-btn:hover {
            background: #EA580C;
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(249, 115, 22, 0.36);
        }
        .login-btn svg {
            transition: transform 0.18s ease;
        }
        .login-btn:hover svg {
            transform: translateX(3px);
        }
        .login-copy {
            margin-top: 28px;
            font-size: 12.5px;
            color: #94A3B8;
        }
        .form-check-input:checked {
            background-color: #3B82F6;
            border-color: #3B82F6;
        }

        @media (max-width: 991.98px) {
            .login-fullscreen {
                grid-template-columns: 1fr;
            }
            .login-brand {
                display: none;
            }
            .login-form-side {
                padding: 32px 22px;
                background: radial-gradient(circle at top right, rgba(96, 165, 250, 0.12), transparent 50%), #FFFFFF;
            }
        }
    </style>
</head>

<body>
    <main class="login-fullscreen">
        <section class="login-brand" aria-hidden="true">
            <div class="login-brand__ring"></div>

            <div class="login-brand__top">
                <span class="login-brand__badge">
                    <span class="login-brand__dot"></span>
                    iSearch CMS Workspace
                </span>
            </div>

            <div class="login-brand__mid">
                <h1 class="login-brand__title">Manage Pages, Sections &amp; Leads in One Place.</h1>
                <p class="login-brand__sub">
                    Your unified admin workspace for building pages, organizing reusable sections, and responding to customer enquiries.
                </p>

                <div class="login-brand__list">
                    <div class="login-brand__item">
                        <span class="login-brand__icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        </span>
                        <span>Dynamic Page &amp; Template Builder</span>
                    </div>
                    <div class="login-brand__item">
                        <span class="login-brand__icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                        </span>
                        <span>Live Responsive Section Previews</span>
                    </div>
                    <div class="login-brand__item">
                        <span class="login-brand__icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </span>
                        <span>Real-time Enquiry &amp; Lead Tracking</span>
                    </div>
                </div>
            </div>

            <div class="login-brand__foot">
                <span>iSearch Solution</span>
                <span>Delivering Values</span>
            </div>
        </section>

        <section class="login-form-side">
            <div class="login-box">
                <div class="login-logo">
                    <img src="{{ asset('assets/frontend/svg/isearch-solution-logo.svg') }}" alt="iSearch Solution" />
                </div>

                <h2 class="login-title">Sign In</h2>
                <p class="login-desc">Enter your credentials to access your admin workspace.</p>

                <form id="loginForm" method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="login-label">Email Address</label>
                        <div class="login-field">
                            <span class="login-field__icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="login-input @error('email') is-invalid @enderror"
                                   placeholder="you@isearchsolution.com"
                                   required
                                   autocomplete="email"
                                   autofocus />
                        </div>
                        <div id="emailError" class="invalid-feedback @error('email') d-block @enderror mt-1" style="font-size:12.5px;font-weight:600;">
                            @error('email'){{ $message }}@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="login-label">Password</label>
                        <div class="login-field">
                            <span class="login-field__icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                            <input id="password"
                                   type="password"
                                   name="password"
                                   class="login-input login-input--pw @error('password') is-invalid @enderror"
                                   placeholder="Enter your password"
                                   required
                                   autocomplete="current-password" />
                            <button type="button" class="login-pw-btn" id="togglePassword" aria-label="Show password">
                                <svg id="eyeShow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg id="eyeHide" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        <div id="passwordError" class="invalid-feedback @error('password') d-block @enderror mt-1" style="font-size:12.5px;font-weight:600;">
                            @error('password'){{ $message }}@enderror
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="checkbox-remember" {{ old('remember') ? 'checked' : '' }} />
                            <label class="form-check-label small fw-semibold text-muted" for="checkbox-remember">
                                Remember me next time
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="login-btn">
                        <span>Sign In</span>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>
                </form>

                <div class="login-copy">
                    &copy; {{ date('Y') }} iSearch Solution. All rights reserved.
                </div>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var form = document.getElementById('loginForm');
            var emailInput = document.getElementById('email');
            var emailError = document.getElementById('emailError');
            var pwInput = document.getElementById('password');
            var pwError = document.getElementById('passwordError');
            var btn = document.getElementById('togglePassword');
            var eyeShow = document.getElementById('eyeShow');
            var eyeHide = document.getElementById('eyeHide');

            if (btn && pwInput) {
                btn.addEventListener('click', function () {
                    var isPw = pwInput.type === 'password';
                    pwInput.type = isPw ? 'text' : 'password';
                    eyeShow.style.display = isPw ? 'none' : '';
                    eyeHide.style.display = isPw ? '' : 'none';
                    btn.setAttribute('aria-label', isPw ? 'Hide password' : 'Show password');
                });
            }

            function setFieldError(input, errEl, msg) {
                if (msg) {
                    input.classList.add('is-invalid');
                    errEl.textContent = msg;
                    errEl.classList.add('d-block');
                } else {
                    input.classList.remove('is-invalid');
                    errEl.textContent = '';
                    errEl.classList.remove('d-block');
                }
            }

            function validateEmail() {
                var v = (emailInput.value || '').trim();
                if (!v) return setFieldError(emailInput, emailError, 'Please enter your email address.'), false;
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return setFieldError(emailInput, emailError, 'Please enter a valid email address.'), false;
                return setFieldError(emailInput, emailError, ''), true;
            }

            function validatePassword() {
                var v = pwInput.value || '';
                if (!v.trim()) return setFieldError(pwInput, pwError, 'Please enter your password.'), false;
                return setFieldError(pwInput, pwError, ''), true;
            }

            if (emailInput) {
                emailInput.addEventListener('input', function () {
                    if (emailInput.classList.contains('is-invalid')) validateEmail();
                });
                emailInput.addEventListener('blur', validateEmail);
            }

            if (pwInput) {
                pwInput.addEventListener('input', function () {
                    if (pwInput.classList.contains('is-invalid')) validatePassword();
                });
                pwInput.addEventListener('blur', validatePassword);
            }

            if (form) {
                form.addEventListener('submit', function (e) {
                    var okEmail = validateEmail();
                    var okPw = validatePassword();
                    if (!okEmail || !okPw) {
                        e.preventDefault();
                        (!okEmail ? emailInput : pwInput).focus();
                    }
                });
            }
        })();
    </script>
</body>

</html>
