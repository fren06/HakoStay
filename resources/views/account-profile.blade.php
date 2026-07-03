<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile — HakoStay</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #1E3A5F; --navy-mid: #162d4a; --navy-pale: #e8f0f9;
            --orange: #E8651A; --gray-50: #f8fafc; --gray-200: #e2e8f0;
            --gray-400: #94a3b8; --gray-600: #475569; --gray-800: #1e293b;
            --green: #16a34a; --green-lt: #dcfce7;
        }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            min-height: 100vh;
        }

        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 5%;
            background: rgba(30, 58, 95, 0.97);
            backdrop-filter: blur(10px);
        }

        .nav-logo { font-size: 1.75rem; font-weight: 700; color: #fff; text-decoration: none; letter-spacing: -0.02em; }
        .nav-logo span { color: var(--orange); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .nav-links a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active { color: var(--orange); }

        .btn-nav-login {
            padding: 0.5rem 1.25rem;
            background: var(--orange);
            border-radius: 0.5rem;
            color: #fff;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-nav-login:hover { background: #d45a15; }

        .main { max-width: 640px; margin: 0 auto; padding: 9rem 1.5rem 3rem; }

        .page-title { font-size: 1.75rem; font-weight: 700; color: var(--navy); margin-bottom: 1.75rem; }

        .panel {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(15,45,82,0.08);
        }

        .flash-success {
            background: var(--green-lt);
            color: #166534;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .field { margin-bottom: 1.25rem; }
        .field.full { grid-column: 1 / -1; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        label { display: block; font-size: 0.8125rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem; }

        input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 0.65rem 0.875rem;
            font-size: 0.9375rem;
            font-family: inherit;
            color: var(--gray-800);
            background: var(--gray-50);
            border: 1.5px solid var(--gray-200);
            border-radius: 0.5rem;
            outline: none;
        }

        input:focus { border-color: var(--navy); background: #fff; box-shadow: 0 0 0 3px rgba(15,45,82,0.1); }
        input[disabled] { color: var(--gray-400); cursor: not-allowed; }

        .input-hint { display: block; margin-top: 0.3rem; font-size: 0.75rem; color: var(--gray-400); }
        .field-error { margin-top: 0.35rem; font-size: 0.8rem; color: #dc2626; }

        .btn-save {
            margin-top: 0.5rem;
            padding: 0.75rem 1.75rem;
            background: var(--navy);
            color: #fff;
            border: none;
            border-radius: 0.5rem;
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-save:hover { background: var(--navy-mid); }

        @media (max-width: 540px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}" class="nav-logo">Hako<span>Stay</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('rooms') }}">Rooms</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
        @include('partials.account-nav', ['loginClass' => 'btn-nav-login'])
    </nav>

    <div class="main">
        <h1 class="page-title">Profile Settings</h1>

        @if (session('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif

        <div class="panel">
            <form method="POST" action="{{ route('account.profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-grid">
                    <div class="field full">
                        <label for="name">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $guest->name) }}" required>
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field full">
                        <label for="email">Email Address</label>
                        <input type="email" value="{{ $guest->email }}" disabled>
                        <span class="input-hint">Email is your login ID and can't be changed here.</span>
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $guest->phone) }}" required>
                        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label for="ic_number">IC Number</label>
                        <input id="ic_number" type="text" name="ic_number" value="{{ old('ic_number', $guest->ic_number) }}" maxlength="14" required>
                        @error('ic_number') <p class="field-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field full">
                        <label for="address">Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address', $guest->address) }}">
                        @error('address') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-save">Save Changes</button>
            </form>
        </div>
    </div>

</body>
</html>
