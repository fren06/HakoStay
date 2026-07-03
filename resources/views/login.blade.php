<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — HakoStay</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ── Brand header ── */
        .brand-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .brand-name {
            font-size: 3rem;
            font-weight: 700;
            color: #0f2d52;
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .brand-name span {
            color: #ea6c00;
        }

        .brand-subtitle {
            margin-top: 0.6rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #4a6080;
            letter-spacing: 0.01em;
        }

        /* ── Card ── */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 2.5rem 2.5rem;
            box-shadow: 0 4px 24px rgba(15, 45, 82, 0.08);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #0f2d52;
            margin-bottom: 1.75rem;
            text-align: center;
        }

        /* ── Form fields ── */
        .field {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.4rem;
            letter-spacing: 0.01em;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 0.65rem 0.875rem;
            font-size: 0.9375rem;
            font-family: inherit;
            color: #0f172a;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 0.5rem;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus {
            border-color: #0f2d52;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(15, 45, 82, 0.1);
        }

        /* ── Password wrapper ── */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 2.75rem;
        }

        .toggle-password {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.25rem;
            color: #64748b;
            display: flex;
            align-items: center;
            transition: color 0.15s;
        }

        .toggle-password:hover { color: #0f2d52; }

        .toggle-password svg { width: 18px; height: 18px; }

        /* ── Forgot password ── */
        .forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: -0.5rem;
            margin-bottom: 1.5rem;
        }

        .forgot-link {
            font-size: 0.8125rem;
            font-weight: 500;
            color: #ea6c00;
            text-decoration: none;
            transition: color 0.15s;
        }

        .forgot-link:hover {
            color: #c45a00;
            text-decoration: underline;
        }

        /* ── Login button ── */
        .btn-login {
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 0.9375rem;
            font-weight: 600;
            font-family: inherit;
            color: #ffffff;
            background: #0f2d52;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 2px 8px rgba(15, 45, 82, 0.25);
        }

        .btn-login:hover {
            background: #1a4478;
            box-shadow: 0 4px 14px rgba(15, 45, 82, 0.35);
        }

        .btn-login:active {
            transform: translateY(1px);
            box-shadow: 0 1px 4px rgba(15, 45, 82, 0.2);
        }

        /* ── Back to Home button ── */
        .btn-back-home {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            margin-top: 0.875rem;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            color: #ea6c00;
            background: transparent;
            border: 1.5px solid #ea6c00;
            border-radius: 0.5rem;
            text-decoration: none;
            letter-spacing: 0.01em;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.15s;
        }

        .btn-back-home:hover {
            background: #fff5ee;
            box-shadow: 0 4px 14px rgba(234, 108, 0, 0.18);
            transform: translateY(-1px);
        }

        .btn-back-home:active {
            transform: translateY(0);
        }

        .btn-back-home .arrow {
            display: inline-block;
            transition: transform 0.2s;
        }

        .btn-back-home:hover .arrow {
            transform: translateX(-4px);
        }

        /* ── Divider ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.5rem 0;
            color: #94a3b8;
            font-size: 0.8125rem;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        /* ── Footer note ── */
        .footer-note {
            margin-top: 1.75rem;
            text-align: center;
            font-size: 0.75rem;
            color: #94a3b8;
        }

        /* ── Orange accent bar at bottom of card ── */
        .accent-bar {
            width: 3rem;
            height: 3px;
            background: #ea6c00;
            border-radius: 999px;
            margin: 0 auto 1.5rem;
        }
    </style>
</head>
<body>

    <!-- Brand Header -->
    <div class="brand-header">
        <div class="brand-name">Hako<span>Stay</span></div>
        <p class="brand-subtitle">Hotel Reservation &amp; Room Booking Management System</p>
    </div>

    <!-- Login Card -->
    <div class="login-card">
        <div class="accent-bar"></div>
        <h2 class="card-title">Log in to your account</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="field">
                <label for="email">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    required
                    autofocus
                    autocomplete="email"
                />
                @error('email')
                    <p style="margin-top:0.35rem;font-size:0.8rem;color:#dc2626;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="field">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    />
                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Toggle password visibility"
                    >
                        <!-- Eye icon (shown when password is hidden) -->
                        <svg id="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" />
                        </svg>
                        <!-- Eye-off icon (shown when password is visible) -->
                        <svg id="icon-eye-off" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 012.21-3.59M6.53 6.53A9.969 9.969 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.973 9.973 0 01-4.042 5.151M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <line x1="3" y1="3" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p style="margin-top:0.35rem;font-size:0.8rem;color:#dc2626;">{{ $message }}</p>
                @enderror
            </div>

            <!-- Forgot Password -->
            <div class="forgot-row">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                @else
                    <a href="#" class="forgot-link">Forgot Password?</a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-login">Login</button>
        </form>

        <p style="margin-top:1.25rem;text-align:center;font-size:0.85rem;color:#64748b;">
            Don't have an account? <a href="{{ route('register') }}" style="color:#ea6c00;font-weight:600;text-decoration:none;">Register</a>
        </p>

        <a href="{{ route('home') }}" class="btn-back-home">
            Back to Home
        </a>
    </div>

    <!-- Footer -->
    <p class="footer-note" style="margin-top:1.5rem;">
        &copy; {{ date('Y') }} HakoStay. All rights reserved.
    </p>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeIcon = document.getElementById('icon-eye');
            const eyeOffIcon = document.getElementById('icon-eye-off');
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            eyeIcon.style.display = isHidden ? 'none' : '';
            eyeOffIcon.style.display = isHidden ? '' : 'none';
        }
    </script>

</body>
</html>
