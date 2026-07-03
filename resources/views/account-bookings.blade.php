<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Bookings — HakoStay</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #1E3A5F; --navy-mid: #162d4a;
            --orange: #E8651A; --gray-50: #f8fafc; --gray-200: #e2e8f0;
            --gray-400: #94a3b8; --gray-500: #64748b; --gray-800: #1e293b;
            --blue: #1d4ed8; --blue-lt: #dbeafe;
            --green: #16a34a; --green-lt: #dcfce7;
            --red: #dc2626; --red-lt: #fee2e2;
            --amber: #92400e; --amber-lt: #fef3c7;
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

        .main { max-width: 920px; margin: 0 auto; padding: 9rem 1.5rem 3rem; }

        .page-title { font-size: 1.75rem; font-weight: 700; color: var(--navy); margin-bottom: 1.75rem; }

        .booking-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: 0.875rem;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 4px 18px rgba(15,45,82,0.07);
            margin-bottom: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .bk-left { display: flex; flex-direction: column; gap: 0.3rem; }
        .bk-ref { font-size: 0.75rem; font-weight: 700; color: var(--gray-400); letter-spacing: 0.04em; }
        .bk-room { font-size: 1.05rem; font-weight: 700; color: var(--navy); }
        .bk-dates { font-size: 0.85rem; color: var(--gray-500); }

        .bk-right { display: flex; align-items: center; gap: 1.5rem; }
        .bk-total { font-size: 1.05rem; font-weight: 700; color: var(--navy); text-align: right; }
        .bk-total span { display: block; font-size: 0.7rem; font-weight: 500; color: var(--gray-400); }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
        }

        .status-badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; }

        .badge-confirmed  { color: var(--blue);  background: var(--blue-lt); }
        .badge-confirmed::before  { background: var(--blue); }
        .badge-checkedin  { color: var(--green); background: var(--green-lt); }
        .badge-checkedin::before  { background: var(--green); }
        .badge-checkedout { color: var(--gray-500); background: var(--gray-200); }
        .badge-checkedout::before { background: var(--gray-500); }
        .badge-cancelled  { color: var(--red);   background: var(--red-lt); }
        .badge-cancelled::before  { background: var(--red); }
        .badge-pending    { color: var(--amber); background: var(--amber-lt); }
        .badge-pending::before    { background: var(--amber); }

        .empty-state {
            background: #fff;
            border: 1.5px dashed var(--gray-200);
            border-radius: 1rem;
            padding: 3rem 1.5rem;
            text-align: center;
            color: var(--gray-500);
        }

        .empty-state a { color: var(--orange); font-weight: 700; text-decoration: none; }

        @media (max-width: 560px) {
            .booking-card { flex-direction: column; align-items: flex-start; }
            .bk-right { width: 100%; justify-content: space-between; }
        }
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
        <h1 class="page-title">My Bookings</h1>

        @if ($bookings->isEmpty())
            <div class="empty-state">
                You haven't made any bookings yet.<br>
                <a href="{{ route('rooms') }}">Browse rooms to get started &rarr;</a>
            </div>
        @else
            @foreach ($bookings as $booking)
                @php
                    [$badgeClass, $badgeLabel] = match($booking->booking_status) {
                        'confirmed'       => ['badge-confirmed', 'Confirmed'],
                        'checked_in'      => ['badge-checkedin', 'Checked In'],
                        'checked_out'     => ['badge-checkedout', 'Checked Out'],
                        'cancelled'       => ['badge-cancelled', 'Cancelled'],
                        'pending_payment' => ['badge-pending', 'Pending Payment'],
                        default           => ['badge-confirmed', ucfirst($booking->booking_status)],
                    };
                @endphp
                <div class="booking-card">
                    <div class="bk-left">
                        <div class="bk-ref">BOOKING {{ $booking->booking_reference }}</div>
                        <div class="bk-room">{{ $booking->room->roomType->type_name ?? 'Room' }} &middot; #{{ $booking->room->room_number ?? '-' }}</div>
                        <div class="bk-dates">{{ $booking->check_in_date->format('d M Y') }} &rarr; {{ $booking->check_out_date->format('d M Y') }}</div>
                    </div>
                    <div class="bk-right">
                        <span class="status-badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        <div class="bk-total">
                            RM {{ number_format($booking->total_amount, 2) }}
                            <span>Total</span>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

</body>
</html>
