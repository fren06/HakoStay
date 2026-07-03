<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reserve a Room — HakoStay</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:      #0f2d52;
            --navy-dark: #0a1f3b;
            --navy-mid:  #1a4478;
            --navy-pale: #e8f0f9;
            --orange:    #ea6c00;
            --orange-lt: #fff4ec;
            --gray-50:   #f8fafc;
            --gray-100:  #f1f5f9;
            --gray-200:  #e2e8f0;
            --gray-400:  #94a3b8;
            --gray-600:  #475569;
            --gray-800:  #1e293b;
            --white:     #ffffff;
        }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: rgba(15,45,82,0.97);
            backdrop-filter: blur(10px);
            padding: 0 5%;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: -0.02em;
            text-decoration: none;
        }

        .logo span { color: var(--orange); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--orange); }
        .nav-links a.active { color: var(--orange); }

        .nav-btn {
            background: var(--orange);
            color: var(--white) !important;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600 !important;
            text-decoration: none;
            transition: background 0.2s !important;
        }

        .nav-btn:hover { background: #c45a00 !important; }

        /* ── Hero search banner ── */
        .hero {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 60%, var(--navy-mid) 100%);
            padding: 3.5rem 2rem 5rem;
            text-align: center;
            color: var(--white);
            margin-top: 68px;
        }

        .hero h1 {
            font-size: 2.25rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }

        .hero p {
            font-size: 1rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 2.5rem;
        }

        /* ── Search card (floats over hero) ── */
        .search-card {
            background: var(--white);
            border-radius: 1rem;
            box-shadow: 0 8px 40px rgba(15,45,82,0.18);
            padding: 2rem 2rem;
            max-width: 880px;
            margin: -3rem auto 0;
            position: relative;
            z-index: 10;
        }

        .search-card h2 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-card h2::before {
            content: '';
            display: inline-block;
            width: 3px;
            height: 1rem;
            background: var(--orange);
            border-radius: 2px;
        }

        .search-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .field-group label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-600);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .field-group input,
        .field-group select {
            font-family: inherit;
            font-size: 0.9375rem;
            color: var(--gray-800);
            background: var(--gray-50);
            border: 1.5px solid var(--gray-200);
            border-radius: 0.5rem;
            padding: 0.65rem 0.875rem;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
            width: 100%;
            cursor: pointer;
        }

        .field-group input:focus,
        .field-group select:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(15,45,82,0.1);
        }

        .search-footer {
            margin-top: 1.25rem;
            display: flex;
            justify-content: flex-end;
        }

        .btn-search {
            background: var(--navy);
            color: var(--white);
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 600;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 2px 10px rgba(15,45,82,0.25);
            transition: background 0.15s, box-shadow 0.15s, transform 0.1s;
        }

        .btn-search:hover {
            background: var(--navy-mid);
            box-shadow: 0 4px 16px rgba(15,45,82,0.35);
        }

        .btn-search:active { transform: translateY(1px); }

        /* ── Results section ── */
        .results-section {
            max-width: 1100px;
            margin: 3rem auto 4rem;
            padding: 0 2rem;
        }

        .results-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .results-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy);
        }

        .results-header span {
            font-size: 0.875rem;
            color: var(--gray-400);
        }

        /* ── Room card grid ── */
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .room-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 0.875rem;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(15,45,82,0.07);
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .room-card:hover {
            box-shadow: 0 8px 30px rgba(15,45,82,0.15);
            transform: translateY(-3px);
        }

        /* Image placeholder */
        .room-img {
            width: 100%;
            height: 190px;
            background: linear-gradient(135deg, var(--navy-pale) 0%, #c8daee 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .room-img::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 50%, rgba(15,45,82,0.12) 100%);
        }

        .room-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .room-img svg {
            width: 52px;
            height: 52px;
            color: rgba(15,45,82,0.3);
        }

        .room-img-label {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: rgba(15,45,82,0.45);
            letter-spacing: 0.03em;
        }

        /* ── Category grouping ── */
        .category-group {
            margin-bottom: 3rem;
        }

        .category-group-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--gray-100);
        }

        .category-group-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
        }

        .category-pill {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
        }

        .pill-hotel     { background: #dbeafe; color: #1d4ed8; }
        .pill-apartment { background: #d1fae5; color: #065f46; }
        .pill-apatel    { background: #fef3c7; color: #92400e; }

        /* Card body */
        .room-body {
            padding: 1.25rem 1.25rem 1.5rem;
        }

        .room-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .room-name {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.3;
        }

        .badge {
            display: inline-block;
            font-size: 0.6875rem;
            font-weight: 600;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .badge-hotel    { background: var(--navy-pale); color: var(--navy); }
        .badge-apartment{ background: #edf7ed; color: #1a6b1a; }
        .badge-apatel   { background: var(--orange-lt); color: var(--orange); }

        .room-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.8125rem;
            color: var(--gray-600);
        }

        .room-meta span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .room-meta svg { width: 14px; height: 14px; }

        .room-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-100);
        }

        .room-price {
            display: flex;
            flex-direction: column;
        }

        .room-price .amount {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1;
        }

        .room-price .per-night {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 0.15rem;
        }

        .btn-select {
            background: var(--orange);
            color: var(--white);
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            border: none;
            border-radius: 0.45rem;
            padding: 0.55rem 1.25rem;
            cursor: pointer;
            transition: background 0.15s, box-shadow 0.15s;
            box-shadow: 0 2px 6px rgba(234,108,0,0.25);
        }

        .btn-select:hover {
            background: #c45a00;
            box-shadow: 0 4px 12px rgba(234,108,0,0.35);
        }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .hero h1 { font-size: 1.6rem; }
            .search-card { margin: -2rem 1rem 0; padding: 1.5rem 1.25rem; }
            .nav-links { display: none; }
            .results-section { padding: 0 1rem; }
            .room-grid { grid-template-columns: 1fr; }
            .search-footer { justify-content: stretch; }
            .btn-search { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <!-- ── Navbar ── -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">Hako<span>Stay</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('rooms') }}">Rooms</a></li>
            <li><a href="{{ route('home') }}#amenities">Amenities</a></li>
            <li><a href="{{ route('home') }}#gallery">Gallery</a></li>
            <li><a href="{{ route('reservation') }}" class="active">Booking</a></li>
        </ul>
        @include('partials.account-nav', ['loginClass' => 'nav-btn'])
    </nav>

    <!-- ── Hero ── -->
    <section class="hero">
        <h1>Find Your Perfect Room</h1>
        <p>Search availability and book your ideal stay at HakoStay</p>
    </section>

    <!-- ── Search Card ── -->
    <div style="padding: 0 1rem;">
        <div class="search-card">
            <h2>Search Availability</h2>
            <form method="GET" action="{{ url('/reservation') }}">
                <div class="search-grid">

                    <div class="field-group">
                        <label for="checkin">Check-In Date</label>
                        <input
                            type="date"
                            id="checkin"
                            name="checkin"
                            value="{{ request('checkin', date('Y-m-d')) }}"
                            min="{{ date('Y-m-d') }}"
                        />
                    </div>

                    <div class="field-group">
                        <label for="checkout">Check-Out Date</label>
                        <input
                            type="date"
                            id="checkout"
                            name="checkout"
                            value="{{ request('checkout', date('Y-m-d', strtotime('+1 day'))) }}"
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                        />
                    </div>

                    <div class="field-group">
                        <label for="guests">Guests</label>
                        <select id="guests" name="guests">
                            @foreach([1,2,3,4,5,6] as $n)
                                <option value="{{ $n }}" {{ request('guests', 2) == $n ? 'selected' : '' }}>
                                    {{ $n }} {{ $n === 1 ? 'Guest' : 'Guests' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field-group">
                        <label for="room_type">Room Type</label>
                        <select id="room_type" name="room_type">
                            <option value="">All Types</option>
                            <option value="hotel_room"  {{ request('room_type') === 'hotel_room'  ? 'selected' : '' }}>Hotel Room</option>
                            <option value="apartment"   {{ request('room_type') === 'apartment'   ? 'selected' : '' }}>Apartment</option>
                            <option value="apatel"      {{ request('room_type') === 'apatel'      ? 'selected' : '' }}>Apatel</option>
                        </select>
                    </div>

                </div>

                <div class="search-footer">
                    <button type="submit" class="btn-search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                        </svg>
                        Search Availability
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Available Rooms ── -->
    <section class="results-section">
        <div class="results-header">
            <h2>Available Rooms</h2>
            <span>9 room types</span>
        </div>

        <!-- ── Hotel Rooms ── -->
        <div class="category-group">
            <div class="category-group-header">
                <span class="category-pill pill-hotel">Hotel Room</span>
                <span class="category-group-title">Classic Hotel Experience</span>
            </div>
            <div class="room-grid">

                <!-- Hotel Room 1 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/hotel1(a).jpg') }}" alt="Queen Room">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Queen Room</div>
                            <span class="badge badge-hotel">Hotel Room</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            A comfortable room featuring a plush queen-size bed, ideal for solo travellers or couples. Enjoy a modern en-suite bathroom, high-speed WiFi, and a Smart TV.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 2 guests
                            </span>
                            <span>35 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 220</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

                <!-- Hotel Room 2 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/hotel2(a).jpg') }}" alt="Deluxe Twin Room">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Deluxe Twin Room</div>
                            <span class="badge badge-hotel">Hotel Room</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            Featuring two comfortable single beds, perfect for friends or colleagues travelling together. Includes a private en-suite bathroom, high-speed WiFi, and a cosy balcony view.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 2 guests
                            </span>
                            <span>33 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 200</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

                <!-- Hotel Room 3 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/hotel3(a).jpg') }}" alt="Deluxe King Room">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Deluxe King Room</div>
                            <span class="badge badge-hotel">Hotel Room</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            Indulge in our spacious Deluxe King Room featuring a plush king-size bed, premium linens, and a deep-soak bathtub. The perfect choice for couples seeking extra comfort and refined style.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 2 guests
                            </span>
                            <span>40 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 260</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ── Apartments ── -->
        <div class="category-group">
            <div class="category-group-header">
                <span class="category-pill pill-apartment">Apartment</span>
                <span class="category-group-title">Home Away From Home</span>
            </div>
            <div class="room-grid">

                <!-- Apartment 1 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/apart1(a).png') }}" alt="Studio Apartment">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Studio Apartment</div>
                            <span class="badge badge-apartment">Apartment</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            A smart open-plan studio with a kitchenette and comfortable living area. Perfect for extended stays.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 3 guests
                            </span>
                            <span>45 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 280</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

                <!-- Apartment 2 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/apart2(a).png') }}" alt="One-Bedroom Apartment">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">One-Bedroom Apartment</div>
                            <span class="badge badge-apartment">Apartment</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            A separate bedroom and spacious living room with a full kitchen and dining area. Comfortable for couples and small families.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 4 guests
                            </span>
                            <span>65 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 350</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

                <!-- Apartment 3 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/apart3(a).png') }}" alt="Two-Bedroom Apartment">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Two-Bedroom Apartment</div>
                            <span class="badge badge-apartment">Apartment</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            Two fully furnished bedrooms ideal for families or groups. Full kitchen, two bathrooms, and a private balcony.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 5 guests
                            </span>
                            <span>90 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 450</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- ── Apatel ── -->
        <div class="category-group">
            <div class="category-group-header">
                <span class="category-pill pill-apatel">Apatel</span>
                <span class="category-group-title">The Best of Both Worlds</span>
            </div>
            <div class="room-grid">

                <!-- Apatel 1 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/apatel1(a).png') }}" alt="Executive Apatel">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Executive Apatel</div>
                            <span class="badge badge-apatel">Apatel</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            Premium hotel amenities in a spacious apartment setting with kitchenette and dedicated concierge service.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 4 guests
                            </span>
                            <span>80 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 480</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

                <!-- Apatel 2 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/apatel2(a).png') }}" alt="Premium Apatel Suite">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Premium Apatel Suite</div>
                            <span class="badge badge-apatel">Apatel</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            Two bedrooms and a full kitchen with daily housekeeping and hotel amenities. Ideal for families and groups.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 6 guests
                            </span>
                            <span>110 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 580</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

                <!-- Apatel 3 -->
                <div class="room-card">
                    <div class="room-img">
                        <img src="{{ asset('images/apatel3(a).png') }}" alt="Luxury Apatel Penthouse">
                    </div>
                    <div class="room-body">
                        <div class="room-top">
                            <div class="room-name">Luxury Apatel Penthouse</div>
                            <span class="badge badge-apatel">Apatel</span>
                        </div>
                        <p style="font-size:0.8125rem;color:#64748b;line-height:1.5;">
                            Top-floor penthouse with panoramic Educity views, three bedrooms, a private terrace, and butler service.
                        </p>
                        <div class="room-meta">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="14" height="14"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                Up to 8 guests
                            </span>
                            <span>150 m²</span>
                        </div>
                        <div class="room-footer">
                            <div class="room-price">
                                <span class="amount">RM 750</span>
                                <span class="per-night">per night</span>
                            </div>
                            <button class="btn-select">Select Room</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <script>
        // Keep check-out min date in sync with check-in
        const checkin  = document.getElementById('checkin');
        const checkout = document.getElementById('checkout');

        checkin.addEventListener('change', () => {
            const next = new Date(checkin.value);
            next.setDate(next.getDate() + 1);
            const iso = next.toISOString().split('T')[0];
            checkout.min = iso;
            if (checkout.value <= checkin.value) checkout.value = iso;
        });

        // "Select Room" buttons — navigate to booking page with dates pre-filled
        const ROOM_KEYS = [
            'standard-queen', 'superior-king', 'deluxe-twin',
            'studio-apt', 'onebr-apt', 'twobr-apt',
            'exec-apatel', 'premium-apatel', 'penthouse'
        ];

        document.querySelectorAll('.btn-select').forEach((btn, i) => {
            btn.addEventListener('click', function () {
                const key = ROOM_KEYS[i];
                const ci  = checkin.value;
                const co  = checkout.value;
                window.location.href = '{{ route("booking") }}?room=' + key + '&checkin=' + ci + '&checkout=' + co;
            });
        });
    </script>

</body>
</html>
