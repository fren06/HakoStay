<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Confirmed — HakoStay</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #1E3A5F;
            --navy-dark:  #0d1f33;
            --navy-pale:  #e8f0f9;
            --orange:     #E8651A;
            --orange-lt:  #fff4ec;
            --green:      #16a34a;
            --green-lt:   #dcfce7;
            --green-mid:  #22c55e;
            --gray-50:    #f8fafc;
            --gray-100:   #f1f5f9;
            --gray-200:   #e2e8f0;
            --gray-300:   #cbd5e1;
            --gray-400:   #94a3b8;
            --gray-500:   #64748b;
            --gray-600:   #475569;
            --gray-800:   #1e293b;
            --white:      #ffffff;
        }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: rgba(30, 58, 95, 0.97);
            backdrop-filter: blur(10px);
            padding: 1.25rem 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
        }

        .nav-logo { font-size: 1.75rem; font-weight: 700; color: var(--white); letter-spacing: -0.02em; text-decoration: none; }
        .nav-logo span { color: var(--orange); }

        .nav-links { display: flex; align-items: center; gap: 2rem; list-style: none; position: absolute; left: 50%; transform: translateX(-50%); }
        .nav-links a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 0.95rem; font-weight: 500; transition: color .2s; }
        .nav-links a:hover { color: var(--orange); }

        .btn-nav-login { padding: 0.5rem 1.25rem; background: var(--orange); border-radius: 0.5rem; color: #fff; text-decoration: none; font-size: 0.875rem; font-weight: 600; transition: background 0.2s; }
        .btn-nav-login:hover { background: #d45a15; }

        /* ── Page backdrop ── */
        .page-bg {
            min-height: 100vh;
            padding: 120px 1.5rem 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(ellipse 70% 50% at 50% -10%, rgba(30,58,95,0.08) 0%, transparent 70%),
                var(--gray-50);
        }

        /* ── Success card ── */
        .success-card {
            background: var(--white);
            border-radius: 1.5rem;
            box-shadow:
                0 4px 6px -1px rgba(0,0,0,0.07),
                0 20px 60px -10px rgba(30,58,95,0.14);
            width: 100%;
            max-width: 560px;
            overflow: hidden;
            animation: slideUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(28px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0)    scale(1); }
        }

        /* ── Card header (green band) ── */
        .card-header {
            background: linear-gradient(135deg, #15803d 0%, #16a34a 60%, #22c55e 100%);
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            position: relative;
        }

        .checkmark-ring {
            width: 72px;
            height: 72px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            animation: popIn 0.5s 0.15s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.5); }
            to   { opacity: 1; transform: scale(1); }
        }

        .checkmark-ring svg { width: 40px; height: 40px; }

        .header-title {
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: -0.01em;
            margin-bottom: 0.4rem;
        }

        .header-sub {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.82);
        }

        /* ── Booking reference badge ── */
        .ref-badge-wrap {
            padding: 1.5rem 2rem 0;
        }

        .ref-badge {
            background: var(--navy-pale);
            border: 2px solid rgba(30,58,95,0.12);
            border-radius: 0.875rem;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .ref-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--gray-500);
        }

        .ref-number {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
        }

        .ref-status {
            background: var(--green-lt);
            color: var(--green);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            white-space: nowrap;
        }

        /* ── Summary section ── */
        .summary-section {
            padding: 1.5rem 2rem;
        }

        .section-title {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gray-400);
            margin-bottom: 1rem;
        }

        .summary-rows { display: flex; flex-direction: column; gap: 0; }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0.7rem 0;
            border-bottom: 1px solid var(--gray-100);
            gap: 1rem;
        }

        .summary-row:last-child { border-bottom: none; }

        .row-key {
            font-size: 0.85rem;
            color: var(--gray-500);
            font-weight: 500;
            flex-shrink: 0;
        }

        .row-val {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--gray-800);
            text-align: right;
        }

        /* ── Divider ── */
        .divider { height: 1px; background: var(--gray-100); margin: 0 2rem; }

        /* ── Total row ── */
        .total-wrap {
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-600);
        }

        .total-amount {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--navy);
        }

        /* ── Email note ── */
        .email-note {
            margin: 0 2rem 1.5rem;
            padding: 0.75rem 1rem;
            background: var(--orange-lt);
            border-left: 3px solid var(--orange);
            border-radius: 0 0.5rem 0.5rem 0;
            font-size: 0.82rem;
            color: var(--gray-600);
            line-height: 1.5;
        }

        .email-note strong { color: var(--gray-800); }

        /* ── Action buttons ── */
        .actions {
            padding: 0 2rem 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.85rem 1rem;
            border-radius: 0.625rem;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all .18s ease;
            line-height: 1;
        }

        .btn-primary {
            background: linear-gradient(135deg, #E8651A, #d45a14);
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(232,101,26,0.4);
        }

        .btn-outline {
            background: var(--white);
            color: var(--navy);
            border: 1.5px solid var(--gray-200);
        }

        .btn-outline:hover {
            border-color: var(--navy);
            background: var(--navy-pale);
            transform: translateY(-1px);
        }

        .btn svg { width: 16px; height: 16px; flex-shrink: 0; }
    </style>
</head>
<body>

{{-- Navbar --}}
<nav class="navbar">
    <a href="{{ route('home') }}" class="nav-logo">Hako<span>Stay</span></a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('rooms') }}">Rooms</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
    </ul>
    @include('partials.account-nav', ['loginClass' => 'btn-nav-login'])
</nav>

<div class="page-bg">
    <div class="success-card">

        {{-- Green header --}}
        <div class="card-header">
            <div class="checkmark-ring">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <h1 class="header-title">Payment Successful!</h1>
            <p class="header-sub">Your booking has been confirmed. See you soon!</p>
        </div>

        {{-- Booking reference --}}
        <div class="ref-badge-wrap">
            <div class="ref-badge">
                <div>
                    <div class="ref-label">Booking Reference</div>
                    <div class="ref-number">{{ $booking->booking_reference }}</div>
                </div>
                <div class="ref-status">Confirmed</div>
            </div>
        </div>

        {{-- Booking summary --}}
        <div class="summary-section">
            <div class="section-title">Booking Summary</div>
            <div class="summary-rows">

                <div class="summary-row">
                    <span class="row-key">Guest Name</span>
                    <span class="row-val">{{ $booking->guest->name }}</span>
                </div>

                <div class="summary-row">
                    <span class="row-key">Room</span>
                    <span class="row-val">
                        Room {{ $booking->room->room_number }}
                        <span style="font-weight:400;color:var(--gray-500);font-size:0.82rem;">
                            — {{ $booking->room->roomType->type_name }}
                        </span>
                    </span>
                </div>

                <div class="summary-row">
                    <span class="row-key">Check-In</span>
                    <span class="row-val">{{ $booking->check_in_date->format('D, d M Y') }}</span>
                </div>

                <div class="summary-row">
                    <span class="row-key">Check-Out</span>
                    <span class="row-val">{{ $booking->check_out_date->format('D, d M Y') }}</span>
                </div>

                <div class="summary-row">
                    <span class="row-key">Duration</span>
                    @php
                        $nights = max(1, $booking->check_in_date->diffInDays($booking->check_out_date));
                    @endphp
                    <span class="row-val">{{ $nights }} {{ Str::plural('Night', $nights) }}</span>
                </div>

                <div class="summary-row">
                    <span class="row-key">Payment Method</span>
                    <span class="row-val">{{ ucwords(str_replace('_', ' ', $booking->payment->payment_method ?? '—')) }}</span>
                </div>

                <div class="summary-row">
                    <span class="row-key">Paid On</span>
                    <span class="row-val">
                        {{ $booking->payment->payment_date
                            ? \Carbon\Carbon::parse($booking->payment->payment_date)->format('d M Y, h:i A')
                            : '—' }}
                    </span>
                </div>

            </div>
        </div>

        <div class="divider"></div>

        {{-- Total --}}
        <div class="total-wrap">
            <span class="total-label">Total Paid</span>
            <span class="total-amount">RM {{ number_format($booking->total_amount, 2) }}</span>
        </div>

        {{-- Email note --}}
        <div class="email-note">
            A confirmation and receipt has been sent to <strong>{{ $booking->guest->email }}</strong>.
            Keep your booking reference <strong>{{ $booking->booking_reference }}</strong> for check-in.
        </div>

        {{-- Actions --}}
        <div class="actions">
            <a href="{{ route('home') }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Back to Home
            </a>
            <a href="{{ route('precheckin') }}?booking_id={{ $booking->id }}" class="btn btn-primary btn-full" style="grid-column:2;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
                Online Pre-Check-In
            </a>
        </div>

    </div>
</div>

</body>
</html>
