<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HakoStay — Hako Village Hotel, Educity Johor Bahru</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #1E3A5F;
            --orange: #E8651A;
            --white: #ffffff;
            --light: #f8fafc;
            --text: #1a2942;
            --muted: #64748b;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            color: var(--text);
            background: var(--white);
        }

        /* ── NAVBAR ── */
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 5%;
            background: rgba(30, 58, 95, 0.95);
            backdrop-filter: blur(10px);
        }

        .nav-logo {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            letter-spacing: -0.02em;
        }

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

        .nav-links a:hover { color: var(--orange); }

        .nav-actions {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .btn-outline {
            padding: 0.5rem 1.25rem;
            border: 1.5px solid rgba(255,255,255,0.5);
            border-radius: 0.5rem;
            color: var(--white);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            border-color: var(--white);
            background: rgba(255,255,255,0.1);
        }

        .btn-primary {
            padding: 0.5rem 1.25rem;
            background: var(--orange);
            border: 1.5px solid var(--orange);
            border-radius: 0.5rem;
            color: var(--white);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary:hover { background: #d45a15; border-color: #d45a15; }

        /* ── HERO ── */
        .hero {
            position: relative;
            height: 100vh;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset("images/hakohome.jpg") }}');
            background-size: cover;
            background-position: center;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: transparent;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 0 1.5rem;
        }

        .hero-badge {
            display: inline-block;
            background: var(--orange);
            color: var(--white);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.35rem 1rem;
            border-radius: 999px;
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 700;
            color: #1E3A5F;
            text-shadow: 0 2px 12px rgba(255,255,255,0.6);
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin-bottom: 2rem;
        }

        .hero-title span { color: #f0a070; }

        .hero-subtitle {
            font-size: 1.125rem;
            font-weight: 600;
            color: #2d4a6b;
            margin-bottom: 2.5rem;
            max-width: 560px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            padding: 0.875rem 2rem;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            box-shadow: 0 4px 20px rgba(232,101,26,0.4);
        }

        .btn-hero-primary:hover { background: #d45a15; transform: translateY(-1px); }

        .btn-hero-box {
            display: inline-block;
            padding: 1.1rem 3rem;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: 0.625rem;
            font-size: 1.125rem;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 0.01em;
            box-shadow: 0 6px 28px rgba(232,101,26,0.45);
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        }

        .btn-hero-box:hover {
            background: #d45a15;
            transform: translateY(-2px);
            box-shadow: 0 10px 36px rgba(232,101,26,0.55);
        }

        .hero-scroll {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.7);
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            animation: scrollbounce 2s infinite;
        }

        .hero-scroll svg { width: 20px; height: 20px; }

        @keyframes scrollbounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(6px); }
        }

        /* ── QUICK SEARCH BAR ── */
        .search-wrap { padding: 0 5%; }

        .search-bar {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem 2rem;
            box-shadow: 0 20px 60px rgba(30,58,95,0.15);
            max-width: 900px;
            margin: -3rem auto 0;
            position: relative;
            z-index: 10;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }

        .search-field label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.4rem;
        }

        .search-field input, .search-field select {
            width: 100%;
            padding: 0.65rem 0.875rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.5rem;
            font-size: 0.9375rem;
            font-family: inherit;
            color: var(--text);
            outline: none;
            transition: border-color 0.15s;
        }

        .search-field input:focus, .search-field select:focus {
            border-color: var(--navy);
        }

        .btn-search {
            padding: 0.75rem 1.75rem;
            background: var(--navy);
            color: var(--white);
            border: none;
            border-radius: 0.5rem;
            font-size: 0.9375rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-search:hover { background: #162d4a; }

        /* ── SECTION COMMONS ── */
        section { padding: 5rem 5%; }

        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 0.75rem;
        }

        .section-title {
            font-size: clamp(1.75rem, 3.5vw, 2.75rem);
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .section-subtitle {
            font-size: 1rem;
            color: var(--muted);
            max-width: 520px;
            line-height: 1.7;
            margin-top: 0.75rem;
        }

        /* ── STATS STRIP ── */
        .stats {
            background: var(--navy);
            padding: 3rem 5%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--orange);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.875rem;
            color: rgba(255,255,255,0.75);
            margin-top: 0.5rem;
            font-weight: 500;
        }

        /* ── ROOMS ── */
        .rooms { background: var(--light); }

        .rooms-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 3rem;
        }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .room-card {
            background: var(--white);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(30,58,95,0.08);
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .room-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(30,58,95,0.15);
        }

        .room-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .room-body { padding: 1.5rem; }

        .room-type-badge {
            display: inline-block;
            background: #eff6ff;
            color: var(--navy);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            margin-bottom: 0.75rem;
        }

        .room-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.5rem;
        }

        .room-desc {
            font-size: 0.875rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 1.25rem;
        }

        .room-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
        }

        .room-price {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--orange);
        }

        .room-price span {
            font-size: 0.8rem;
            color: var(--muted);
            font-weight: 400;
        }

        .room-capacity {
            font-size: 0.8rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        /* ── AMENITIES ── */
        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 3rem;
        }

        .amenity-card {
            background: var(--white);
            border-radius: 1rem;
            border: 1.5px solid #e2e8f0;
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
        }

        .amenity-card:hover {
            border-color: var(--navy);
            box-shadow: 0 8px 30px rgba(30,58,95,0.1);
            transform: translateY(-3px);
        }

        .amenity-img-wrap {
            width: 100%;
            height: 200px;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: #94a3b8;
            font-size: 0.8125rem;
            font-weight: 500;
            overflow: hidden;
        }

        .amenity-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .amenity-body {
            padding: 1.5rem;
        }

        .amenity-name {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.5rem;
        }

        .amenity-desc {
            font-size: 0.8125rem;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ── GALLERY ── */
        .gallery { background: var(--navy); }
        .gallery .section-title { color: var(--white); }
        .gallery .section-subtitle { color: rgba(255,255,255,0.7); }

        .gallery-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: 240px 240px;
            gap: 1rem;
            margin-top: 3rem;
        }

        .gallery-item {
            overflow: hidden;
            border-radius: 0.75rem;
        }

        .gallery-item:first-child { grid-row: 1 / 3; }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .gallery-item:hover img { transform: scale(1.05); }

        /* ── WHY CHOOSE US ── */
        .why-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
            align-items: center;
        }

        .why-img {
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(30,58,95,0.2);
        }

        .why-img img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            display: block;
        }

        .why-features {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            margin-top: 2rem;
        }

        .why-feature {
            display: flex;
            gap: 1.25rem;
            align-items: flex-start;
        }

        .why-feature-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            background: linear-gradient(135deg, var(--orange), #f08040);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .why-feature-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.35rem;
        }

        .why-feature-desc {
            font-size: 0.875rem;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ── CTA ── */
        .cta {
            background: linear-gradient(135deg, var(--navy) 0%, #162d4a 100%);
            text-align: center;
            padding: 6rem 5%;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(232,101,26,0.15), transparent 70%);
            pointer-events: none;
        }

        .cta-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            color: var(--white);
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
        }

        .cta-subtitle {
            font-size: 1.125rem;
            color: rgba(255,255,255,0.75);
            margin-bottom: 2.5rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ── FOOTER ── */
        footer {
            background: #0f1e30;
            padding: 4rem 5% 2rem;
        }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            padding-bottom: 3rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .footer-brand-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 0.75rem;
        }

        .footer-brand-name span { color: var(--orange); }

        .footer-desc {
            font-size: 0.875rem;
            color: rgba(255,255,255,0.55);
            line-height: 1.7;
            max-width: 260px;
        }

        .footer-col-title {
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--white);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 1.25rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
        }

        .footer-links a {
            font-size: 0.875rem;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-links a:hover { color: var(--orange); }

        .footer-bottom {
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-copy { font-size: 0.8rem; color: rgba(255,255,255,0.4); }

        .footer-location {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.4);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <a href="{{ route('home') }}" class="nav-logo">Hako<span>Stay</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="active">Home</a></li>
            <li><a href="{{ route('rooms') }}">Rooms</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
        <div class="nav-actions">
            @include('partials.account-nav', ['loginClass' => 'btn-primary'])
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-badge">Johor Bahru, Malaysia</div>
            <h1 class="hero-title">Your Home Away<br>From <span>Home</span></h1>
            <div class="hero-actions">
                <a href="{{ route('rooms') }}" class="btn-hero-box">Book Your Stay Now</a>
            </div>
        </div>
        <div class="hero-scroll">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
            Scroll
        </div>
    </section>

    <!-- QUICK SEARCH -->
    <div class="search-wrap">
        <div class="search-bar">
            <div class="search-field">
                <label>Check-In</label>
                <input type="date" name="check_in" min="{{ date('Y-m-d') }}">
            </div>
            <div class="search-field">
                <label>Check-Out</label>
                <input type="date" name="check_out" min="{{ date('Y-m-d') }}">
            </div>
            <div class="search-field">
                <label>Room Type</label>
                <select name="room_type">
                    <option value="">Any Type</option>
                    <option value="hotel_room">Hotel Room</option>
                    <option value="apartment">Apartment</option>
                    <option value="apatel">Apatel</option>
                </select>
            </div>
            <a href="{{ route('rooms') }}" class="btn-search">Search Rooms</a>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div>
            <div class="stat-number">49</div>
            <div class="stat-label">Rooms & Suites</div>
        </div>
        <div>
            <div class="stat-number">3</div>
            <div class="stat-label">Floors</div>
        </div>
        <div>
            <div class="stat-number">3</div>
            <div class="stat-label">Room Categories</div>
        </div>
        <div>
            <div class="stat-number">24/7</div>
            <div class="stat-label">Guest Support</div>
        </div>
    </div>

    <!-- ROOMS -->
    <section class="rooms" id="rooms">
        <div class="rooms-header">
            <div>
                <div class="section-label">Accommodations</div>
                <h2 class="section-title">Find Your Perfect Room</h2>
                <p class="section-subtitle">From cozy hotel rooms to spacious apatels — we have the right space for every guest and every occasion.</p>
            </div>
            <a href="{{ route('rooms') }}" class="btn-primary" style="white-space:nowrap;">View All Rooms</a>
        </div>
        <div class="rooms-grid">
            <a href="{{ route('rooms') }}" class="room-card">
                <img class="room-img" src="{{ asset('images/hotel1(a).jpg') }}" alt="Hotel Room">
                <div class="room-body">
                    <span class="room-type-badge">Hotel Room</span>
                    <div class="room-name">Queen Room</div>
                    <div class="room-desc">A comfortable room featuring a plush queen-size bed, ideal for solo travellers or couples. Enjoy a modern en-suite bathroom, high-speed WiFi, and a Smart TV in a relaxing, well-appointed space.</div>
                    <div class="room-footer">
                        <div class="room-price">RM 220 <span>/ night</span></div>
                        <div class="room-capacity">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            Up to 2 guests
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route('rooms') }}" class="room-card">
                <img class="room-img" src="{{ asset('images/apart1(a).png') }}" alt="Apartment">
                <div class="room-body">
                    <span class="room-type-badge">Apartment</span>
                    <div class="room-name">Studio Apartment</div>
                    <div class="room-desc">A smart open-plan studio with a kitchenette and comfortable living area. The perfect base for extended stays without sacrificing style.</div>
                    <div class="room-footer">
                        <div class="room-price">RM 200 <span>/ night</span></div>
                        <div class="room-capacity">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            Up to 3 guests
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route('rooms') }}" class="room-card">
                <img class="room-img" src="{{ asset('images/apatel1(a).png') }}" alt="Apatel">
                <div class="room-body">
                    <span class="room-type-badge">Apatel</span>
                    <div class="room-name">Executive Apatel</div>
                    <div class="room-desc">Premium hotel amenities in a spacious apartment setting. Enjoy a kitchenette, hotel-grade linens, and dedicated concierge service throughout your stay.</div>
                    <div class="room-footer">
                        <div class="room-price">RM 300 <span>/ night</span></div>
                        <div class="room-capacity">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            Up to 4 guests
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </section>

    <!-- AMENITIES -->
    <section id="amenities">
        <div class="section-label">What We Offer</div>
        <h2 class="section-title">Hotel Amenities</h2>
        <p class="section-subtitle">Everything you need for a comfortable and memorable stay — all under one roof.</p>
        <div class="amenities-grid">

            <!-- Fitness Centre -->
            <div class="amenity-card">
                <div class="amenity-img-wrap">
                    {{-- Replace src below with: {{ asset('images/amenity-fitness.jpg') }} --}}
                    <svg width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="#cbd5e1" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Photo coming soon</span>
                </div>
                <div class="amenity-body">
                    <div class="amenity-name">Fitness Centre</div>
                    <div class="amenity-desc">Stay active in our fully equipped gym, open 24/7 for all guests throughout their stay.</div>
                </div>
            </div>

            <!-- Dining -->
            <div class="amenity-card">
                <div class="amenity-img-wrap">
                    <img src="{{ asset('images/hako2(kitchen).jpg') }}" alt="Restaurant & Dining">
                </div>
                <div class="amenity-body">
                    <div class="amenity-name">Restaurant &amp; Dining</div>
                    <div class="amenity-desc">Enjoy a full breakfast and dinner service daily at our in-house restaurant, serving local and international cuisine.</div>
                </div>
            </div>

            <!-- 24/7 Concierge -->
            <div class="amenity-card">
                <div class="amenity-img-wrap">
                    <img src="{{ asset('images/hako4.jpg') }}" alt="24/7 Concierge">
                </div>
                <div class="amenity-body">
                    <div class="amenity-name">24/7 Concierge</div>
                    <div class="amenity-desc">Our dedicated front desk team is available around the clock to assist with any request, big or small.</div>
                </div>
            </div>

        </div>
    </section>

    <!-- GALLERY -->
    <section class="gallery" id="gallery">
        <div class="section-label">Visual Tour</div>
        <h2 class="section-title">Gallery</h2>
        <p class="section-subtitle">A glimpse into the world of comfort and elegance that awaits you at Hako Village.</p>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('images/hako6.jpg') }}" alt="Hako Village">
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/hako1.jpg') }}" alt="Hako Village">
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/hako2(kitchen).jpg') }}" alt="Hako Village Kitchen">
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/hako3.jpg') }}" alt="Hako Village">
            </div>
            <div class="gallery-item">
                <img src="{{ asset('images/hako5.jpg') }}" alt="Hako Village">
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section id="about">
        <div class="why-grid">
            <div class="why-img">
                <img src="{{ asset('images/hakohome.jpg') }}" alt="Hako Village">
            </div>
            <div>
                <div class="section-label">Why Hako Village</div>
                <h2 class="section-title">More Than Just a Place to Sleep</h2>
                <p class="section-subtitle">We believe every guest deserves a personalised experience — one that feels effortless from booking to check-out.</p>
                <div class="why-features">
                    <div class="why-feature">
                        <div class="why-feature-icon">📋</div>
                        <div>
                            <div class="why-feature-title">Easy Online Booking</div>
                            <div class="why-feature-desc">Reserve your room in minutes with our streamlined booking system — no phone calls, no waiting.</div>
                        </div>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon">📱</div>
                        <div>
                            <div class="why-feature-title">Online Pre Check-In</div>
                            <div class="why-feature-desc">Save time at the front desk by completing your check-in online before you arrive.</div>
                        </div>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon">💳</div>
                        <div>
                            <div class="why-feature-title">Secure Online Payment</div>
                            <div class="why-feature-desc">Pay safely via online banking or digital wallet — your transaction is always protected.</div>
                        </div>
                    </div>
                    <div class="why-feature">
                        <div class="why-feature-icon">📧</div>
                        <div>
                            <div class="why-feature-title">Instant Confirmations</div>
                            <div class="why-feature-desc">Receive booking confirmations, welcome messages, and receipts directly to your email — automatically.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="section-label" style="color: #f0a070;">Ready to Book?</div>
        <h2 class="cta-title">Start Your Stay at Hako Village</h2>
        <p class="cta-subtitle">Check availability and reserve your perfect room today. Your next great stay is just a few clicks away.</p>
        <div class="cta-actions">
            <a href="{{ route('rooms') }}" class="btn-hero-primary">Book Now</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-top">
            <div>
                <div class="footer-brand-name">Hako<span>Stay</span></div>
                <p class="footer-desc">Hotel Reservation & Room Booking Management System for Hako Village — Educity, Johor Bahru, Malaysia.</p>
            </div>
            <div>
                <div class="footer-col-title">Quick Links</div>
                <ul class="footer-links">
                    <li><a href="#rooms">Our Rooms</a></li>
                    <li><a href="#amenities">Amenities</a></li>
                    <li><a href="{{ route('rooms') }}">Make a Reservation</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Guest Services</div>
                <ul class="footer-links">
                    <li><a href="{{ route('rooms') }}">Book a Room</a></li>
                    <li><a href="{{ route('precheckin') }}">Online Pre Check-In</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Contact</div>
                <ul class="footer-links">
                    <li><a href="{{ route('contact') }}">No. 48, Jalan Inderaputra</a></li>
                    <li><a href="{{ route('contact') }}">Johor Bahru City Centre, 80300</a></li>
                    <li><a href="{{ route('contact') }}">+6016-700 0998</a></li>
                    <li><a href="{{ route('contact') }}">reservation.jbcc@hakohotel.com</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="footer-copy">&copy; {{ date('Y') }} HakoStay. All rights reserved.</p>
            <p class="footer-location">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Educity, Johor Bahru, Malaysia
            </p>
        </div>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            navbar.style.background = window.scrollY > 50
                ? 'rgba(30, 58, 95, 0.98)'
                : 'rgba(30, 58, 95, 0.95)';
        });

    </script>

</body>
</html>