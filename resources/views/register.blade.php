<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register — HakoStay</title>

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

        .brand-header { text-align: center; margin-bottom: 2rem; }

        .brand-name {
            font-size: 3rem;
            font-weight: 700;
            color: #0f2d52;
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .brand-name span { color: #ea6c00; }

        .brand-subtitle {
            margin-top: 0.6rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #4a6080;
            letter-spacing: 0.01em;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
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

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.1rem;
        }

        .field { margin-bottom: 1.1rem; }
        .field.full { grid-column: 1 / -1; }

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
        input[type="text"],
        input[type="tel"] {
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

        .input-hint { display: block; margin-top: 0.3rem; font-size: 0.75rem; color: #94a3b8; }

        .field-error { margin-top: 0.35rem; font-size: 0.8rem; color: #dc2626; }

        .btn-register {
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
            margin-top: 0.5rem;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 2px 8px rgba(15, 45, 82, 0.25);
        }

        .btn-register:hover { background: #1a4478; box-shadow: 0 4px 14px rgba(15, 45, 82, 0.35); }
        .btn-register:active { transform: translateY(1px); box-shadow: 0 1px 4px rgba(15, 45, 82, 0.2); }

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

        .btn-back-home:hover { background: #fff5ee; box-shadow: 0 4px 14px rgba(234, 108, 0, 0.18); transform: translateY(-1px); }

        .login-row {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
        }

        .login-row a { color: #ea6c00; font-weight: 600; text-decoration: none; }
        .login-row a:hover { text-decoration: underline; }

        .accent-bar {
            width: 3rem;
            height: 3px;
            background: #ea6c00;
            border-radius: 999px;
            margin: 0 auto 1.5rem;
        }

        .footer-note { margin-top: 1.5rem; text-align: center; font-size: 0.75rem; color: #94a3b8; }

        @media (max-width: 480px) {
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="brand-header">
        <div class="brand-name">Hako<span>Stay</span></div>
        <p class="brand-subtitle">Hotel Reservation &amp; Room Booking Management System</p>
    </div>

    <div class="register-card">
        <div class="accent-bar"></div>
        <h2 class="card-title">Create your account</h2>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field full">
                    <label for="name">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Ahmad bin Razif" required autofocus autocomplete="name" />
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field full">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email" />
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="012-3456789" required autocomplete="tel" />
                    @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="ic_number">IC Number</label>
                    <input id="ic_number" type="text" name="ic_number" value="{{ old('ic_number') }}" placeholder="990101-14-1234" maxlength="14" required />
                    @error('ic_number') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field full">
                    <label for="address">Address <span style="font-weight:400;color:#94a3b8;">(optional)</span></label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" placeholder="Street, city, postcode" autocomplete="street-address" />
                    @error('address') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" placeholder="••••••••" required autocomplete="new-password" />
                    <span class="input-hint">At least 8 characters</span>
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" />
                </div>
            </div>

            <button type="submit" class="btn-register">Create Account</button>
        </form>

        <p class="login-row">Already have an account? <a href="{{ route('login') }}">Log In</a></p>

        <a href="{{ route('home') }}" class="btn-back-home">Back to Home</a>
    </div>

    <p class="footer-note">&copy; {{ date('Y') }} HakoStay. All rights reserved.</p>

    <script>
        document.getElementById('ic_number').addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '');
            if (v.length > 6) v = v.slice(0,6) + '-' + v.slice(6);
            if (v.length > 9) v = v.slice(0,9) + '-' + v.slice(9);
            this.value = v.slice(0, 14);
        });
    </script>

</body>
</html>
