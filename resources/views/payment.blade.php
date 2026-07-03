<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment — HakoStay</title>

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
            --navy-mid:   #162d4a;
            --navy-pale:  #e8f0f9;
            --navy-light: #dde9f5;
            --orange:     #E8651A;
            --orange-lt:  #fff4ec;
            --green:      #16a34a;
            --green-lt:   #dcfce7;
            --gray-50:    #f8fafc;
            --gray-100:   #f1f5f9;
            --gray-200:   #e2e8f0;
            --gray-300:   #cbd5e1;
            --gray-400:   #94a3b8;
            --gray-500:   #64748b;
            --gray-600:   #475569;
            --gray-800:   #1e293b;
            --white:      #ffffff;
            --red:        #dc2626;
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

        .logo { font-size: 1.75rem; font-weight: 700; color: var(--white); letter-spacing: -0.02em; text-decoration: none; }
        .logo span { color: var(--orange); }

        .nav-links {
            display: flex; align-items: center; gap: 2rem;
            list-style: none; padding: 0; margin: 0;
            position: absolute; left: 50%; transform: translateX(-50%);
        }

        .nav-links a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 1.05rem; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover, .nav-links a.active { color: var(--orange); }

        .btn-nav-login {
            padding: 0.5rem 1.25rem; background: var(--orange); border-radius: 0.5rem;
            color: var(--white); text-decoration: none; font-size: 0.875rem; font-weight: 600; transition: background 0.2s;
        }
        .btn-nav-login:hover { background: #d45a15; }

        /* ── Page header ── */
        .page-header {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 60%, var(--navy-dark) 100%);
            padding: 6rem 5% 2.5rem;
            color: var(--white);
        }

        .page-header-inner { max-width: 1100px; margin: 0 auto; text-align: center; }

        .page-header h1 { font-size: clamp(1.75rem, 4vw, 2.5rem); font-weight: 700; letter-spacing: -0.02em; }
        .page-header h1 span { color: #f0a070; }
        .page-header p { margin-top: 0.5rem; font-size: 1rem; color: rgba(255,255,255,0.7); }

        /* ── Main layout ── */
        .main {
            max-width: 1100px;
            margin: 1.5rem auto 4rem;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 1.75rem;
            align-items: start;
        }

        /* ══ LEFT — Room panel (matches booking page exactly) ══ */
        .room-panel {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(15,45,82,0.09);
        }

        .room-visual {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--navy-pale) 0%, #c8daee 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .room-visual img {
            position: absolute; inset: 0; width: 100%; height: 100%;
            object-fit: cover; display: block;
        }

        .room-visual-icon {
            display: flex; flex-direction: column; align-items: center; gap: 0.5rem;
        }

        .room-visual svg { width: 56px; height: 56px; color: rgba(15,45,82,0.28); }

        .room-visual-label { font-size: 0.75rem; font-weight: 500; color: rgba(15,45,82,0.4); }

        .badge-recommended {
            position: absolute; top: 0.75rem; right: 0.75rem; z-index: 2;
            background: var(--orange); color: var(--white);
            font-size: 0.6875rem; font-weight: 700;
            padding: 0.3rem 0.65rem; border-radius: 999px;
            letter-spacing: 0.03em;
            display: flex; align-items: center; gap: 0.3rem;
            box-shadow: 0 2px 8px rgba(234,108,0,0.35);
        }

        .badge-recommended svg { width: 11px; height: 11px; }

        .room-info { padding: 1.5rem; }

        .room-type-badge {
            display: inline-block; font-size: 0.6875rem; font-weight: 600;
            padding: 0.2rem 0.6rem; border-radius: 999px;
            background: var(--navy-pale); color: var(--navy); margin-bottom: 0.6rem;
        }

        .badge-hotel     { background: #dbeafe; color: #1d4ed8; }
        .badge-apartment { background: #d1fae5; color: #065f46; }
        .badge-apatel    { background: #fef3c7; color: #92400e; }

        .room-name { font-size: 1.25rem; font-weight: 700; color: var(--navy); line-height: 1.3; margin-bottom: 1rem; }

        .room-details-list { display: flex; flex-direction: column; gap: 0.65rem; }

        .detail-row { display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; }

        .detail-label { display: flex; align-items: center; gap: 0.45rem; color: var(--gray-500); }
        .detail-label svg { width: 15px; height: 15px; flex-shrink: 0; }

        .detail-value { font-weight: 600; color: var(--gray-800); }

        .divider-line { border: none; border-top: 1px solid var(--gray-100); margin: 1.25rem 0; }
        .divider-dashed { border: none; border-top: 1px dashed var(--gray-200); margin: 1.1rem 0; }

        .price-highlight {
            background: var(--navy-pale); border-radius: 0.6rem;
            padding: 1rem 1.125rem;
            display: flex; align-items: center; justify-content: space-between;
        }

        .price-highlight .ph-label { font-size: 0.875rem; font-weight: 600; color: var(--navy); }
        .price-highlight .ph-sub   { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.1rem; }
        .price-highlight .ph-amount { font-size: 1.5rem; font-weight: 700; color: var(--navy); }
        .price-highlight .ph-per   { font-size: 0.75rem; color: var(--gray-400); font-weight: 400; text-align: right; }

        .amenities { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; }

        .chip {
            display: flex; align-items: center; gap: 0.3rem;
            font-size: 0.75rem; font-weight: 500;
            color: var(--gray-600); background: var(--gray-100);
            border-radius: 999px; padding: 0.25rem 0.65rem;
        }

        /* Stay summary (inside left panel) */
        .stay-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem; }

        .stay-card {
            background: var(--gray-50); border: 1px solid var(--gray-200);
            border-radius: 0.6rem; padding: 0.75rem 0.875rem;
        }

        .stay-card .stay-label {
            font-size: 0.7rem; font-weight: 600; color: var(--gray-400);
            text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem;
        }

        .stay-card .stay-value { font-size: 0.875rem; font-weight: 700; color: var(--navy); }
        .stay-card .stay-sub   { font-size: 0.7rem; color: var(--gray-400); margin-top: 0.1rem; }

        .nights-row {
            display: flex; align-items: center; gap: 0.5rem;
            font-size: 0.8125rem; color: var(--gray-500); margin-bottom: 1rem;
        }

        .nights-badge {
            background: var(--navy-pale); color: var(--navy);
            font-size: 0.8125rem; font-weight: 700; padding: 0.2rem 0.65rem; border-radius: 999px;
        }

        /* Price breakdown rows */
        .price-rows { display: flex; flex-direction: column; gap: 0.55rem; margin-bottom: 0.85rem; }

        .price-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.875rem; }
        .price-row .pr-label { color: var(--gray-500); }
        .price-row .pr-value { font-weight: 600; color: var(--gray-800); }

        .total-highlight {
            background: var(--navy-pale); border-radius: 0.6rem;
            padding: 0.875rem 1rem;
            display: flex; justify-content: space-between; align-items: center;
        }

        .total-highlight .t-label { font-size: 0.875rem; font-weight: 700; color: var(--navy); }
        .total-highlight .t-sub   { font-size: 0.7rem; color: var(--gray-400); margin-top: 0.1rem; }
        .total-highlight .t-amount { font-size: 1.375rem; font-weight: 700; color: var(--navy); }

        /* ══ RIGHT — Payment form (booking-panel style) ══ */
        .booking-panel {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(15,45,82,0.09);
            overflow: hidden;
        }

        .panel-section { padding: 1.75rem 2rem; }
        .panel-section + .panel-section { border-top: 1px solid var(--gray-100); }

        .section-title {
            font-size: 0.875rem; font-weight: 700; color: var(--navy);
            text-transform: uppercase; letter-spacing: 0.06em;
            margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: 0.5rem;
        }

        .section-title::before {
            content: ''; display: inline-block;
            width: 3px; height: 0.9rem;
            background: var(--orange); border-radius: 2px;
        }

        /* Method toggle */
        .method-toggle {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 0.75rem; margin-bottom: 1.5rem;
        }

        .method-btn {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 0.5rem; padding: 1rem 0.75rem;
            border: 2px solid var(--gray-200); border-radius: 0.75rem;
            background: var(--white); cursor: pointer;
            transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
            font-family: inherit;
        }

        .method-btn:hover { border-color: var(--navy-pale); background: var(--navy-pale); }

        .method-btn.active {
            border-color: var(--navy); background: var(--navy-pale);
            box-shadow: 0 0 0 3px rgba(15,45,82,0.1);
        }

        .method-icon {
            width: 36px; height: 36px; border-radius: 0.5rem;
            display: flex; align-items: center; justify-content: center;
            background: var(--gray-100); transition: background 0.15s;
        }

        .method-btn.active .method-icon { background: var(--navy); }
        .method-icon svg { width: 20px; height: 20px; color: var(--gray-500); transition: color 0.15s; }
        .method-btn.active .method-icon svg { color: var(--white); }

        .method-label { font-size: 0.8125rem; font-weight: 600; color: var(--gray-600); transition: color 0.15s; }
        .method-btn.active .method-label { color: var(--navy); }
        .method-sub { font-size: 0.7rem; color: var(--gray-400); }

        /* Form fields */
        .field { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 1rem; }
        .field:last-of-type { margin-bottom: 0; }

        label { font-size: 0.8rem; font-weight: 600; color: var(--gray-600); letter-spacing: 0.01em; }
        .req { color: var(--red); margin-left: 2px; }

        input[type="text"],
        input[type="tel"],
        select {
            font-family: inherit; font-size: 0.9375rem;
            color: var(--gray-800); background: var(--gray-50);
            border: 1.5px solid var(--gray-200); border-radius: 0.5rem;
            padding: 0.7rem 0.875rem; outline: none;
            transition: border-color 0.15s, box-shadow 0.15s; width: 100%;
        }

        input:focus, select:focus {
            border-color: var(--navy); background: var(--white);
            box-shadow: 0 0 0 3px rgba(15,45,82,0.1);
        }

        .fields-panel { display: none; }
        .fields-panel.visible { display: block; }

        /* Wallet grid */
        .wallet-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 0.65rem; margin-bottom: 1.25rem;
        }

        .wallet-btn {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 0.35rem; padding: 0.75rem 0.5rem;
            border: 2px solid var(--gray-200); border-radius: 0.65rem;
            background: var(--white); cursor: pointer;
            font-family: inherit; transition: border-color 0.15s, background 0.15s;
        }

        .wallet-btn:hover { border-color: var(--navy-pale); background: var(--navy-pale); }
        .wallet-btn.active { border-color: var(--navy); background: var(--navy-pale); }

        .wallet-dot {
            width: 32px; height: 32px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.6875rem; font-weight: 700; color: var(--white);
        }

        .wallet-name { font-size: 0.72rem; font-weight: 600; color: var(--gray-600); }

        /* Confirm footer */
        .confirm-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--gray-100);
            background: var(--gray-50);
        }

        .btn-confirm {
            width: 100%; background: var(--navy); color: var(--white);
            font-family: inherit; font-size: 1rem; font-weight: 700;
            border: none; border-radius: 0.6rem; padding: 0.9rem 1.5rem;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 0.6rem;
            box-shadow: 0 3px 12px rgba(15,45,82,0.3);
            transition: background 0.15s, box-shadow 0.15s, transform 0.1s;
            letter-spacing: 0.01em; position: relative; overflow: hidden;
        }

        .btn-confirm:hover { background: var(--navy-mid); box-shadow: 0 5px 18px rgba(15,45,82,0.4); }
        .btn-confirm:active { transform: translateY(1px); }
        .btn-confirm svg { width: 18px; height: 18px; }

        .spinner {
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: var(--white); border-radius: 50%;
            animation: spin 0.7s linear infinite; display: none;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .confirm-note {
            margin-top: 0.75rem; text-align: center; font-size: 0.78rem; color: var(--gray-400);
            display: flex; align-items: center; justify-content: center; gap: 0.35rem;
        }

        .confirm-note svg { width: 13px; height: 13px; color: var(--green); }

        /* ── SUCCESS OVERLAY ── */
        .success-overlay {
            display: none; position: fixed; inset: 0; z-index: 200;
            background: rgba(10,31,59,0.65);
            align-items: center; justify-content: center;
            padding: 1.5rem; backdrop-filter: blur(4px);
        }

        .success-overlay.visible { display: flex; }

        .success-card {
            background: var(--white); border-radius: 1.25rem;
            padding: 3rem 2.5rem; max-width: 460px; width: 100%;
            text-align: center; box-shadow: 0 20px 60px rgba(15,45,82,0.25);
            animation: popIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes popIn {
            from { transform: scale(0.85); opacity: 0; }
            to   { transform: scale(1);    opacity: 1; }
        }

        .success-ring {
            width: 80px; height: 80px; border-radius: 50%;
            background: var(--green-lt); border: 3px solid #86efac;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .success-ring svg { width: 38px; height: 38px; color: var(--green); }
        .success-card h2 { font-size: 1.375rem; font-weight: 700; color: var(--navy); margin-bottom: 0.4rem; letter-spacing: -0.02em; }
        .success-card .sub { font-size: 0.9rem; color: var(--gray-500); margin-bottom: 1.75rem; line-height: 1.5; }

        .ref-box {
            background: var(--navy-pale); border: 1px solid #c8daee;
            border-radius: 0.65rem; padding: 0.9rem 1.25rem; margin-bottom: 1.25rem;
        }

        .ref-box .ref-label { font-size: 0.75rem; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem; }
        .ref-box .ref-number { font-size: 1.25rem; font-weight: 700; color: var(--navy); letter-spacing: 0.06em; }

        .email-note {
            display: flex; align-items: center; justify-content: center; gap: 0.4rem;
            font-size: 0.8125rem; color: var(--gray-500);
            background: var(--gray-50); border-radius: 0.5rem;
            padding: 0.75rem 1rem; margin-bottom: 1.75rem;
        }

        .email-note svg { width: 16px; height: 16px; color: var(--orange); flex-shrink: 0; }
        .success-actions { display: flex; flex-direction: column; gap: 0.65rem; }

        .btn-done {
            background: var(--navy); color: var(--white);
            font-family: inherit; font-size: 0.9375rem; font-weight: 600;
            border: none; border-radius: 0.5rem; padding: 0.75rem 1.5rem;
            cursor: pointer; transition: background 0.15s;
        }

        .btn-done:hover { background: var(--navy-mid); }

        .btn-outline {
            background: transparent; color: var(--navy);
            font-family: inherit; font-size: 0.9rem; font-weight: 600;
            border: 1.5px solid var(--gray-200); border-radius: 0.5rem;
            padding: 0.7rem 1.5rem; cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
        }

        .btn-outline:hover { border-color: var(--navy); background: var(--navy-pale); }

        /* ── Responsive ── */
        @media (max-width: 860px) {
            .main { grid-template-columns: 1fr; margin-top: 1rem; }
            .nav-links { display: none; }
        }

        @media (max-width: 480px) {
            .main { padding: 0 1rem; }
            .panel-section { padding: 1.25rem; }
            .confirm-footer { padding: 1.25rem; }
            .success-card { padding: 2rem 1.5rem; }
            .wallet-grid { grid-template-columns: repeat(2, 1fr); }
            .stay-grid { grid-template-columns: 1fr; }
        }

        /* ── FOOTER ── */
        footer { background: #0f1e30; padding: 4rem 5% 2rem; }
        .footer-top { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; padding-bottom: 3rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .footer-brand-name { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 0.75rem; letter-spacing: -0.02em; }
        .footer-brand-name span { color: #ea6c00; }
        .footer-desc { font-size: 0.875rem; color: rgba(255,255,255,0.55); line-height: 1.7; max-width: 260px; }
        .footer-col-title { font-size: 0.8125rem; font-weight: 700; color: #fff; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 1.25rem; }
        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.625rem; padding: 0; margin: 0; }
        .footer-links a { font-size: 0.875rem; color: rgba(255,255,255,0.55); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: #ea6c00; }
        .footer-bottom { padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .footer-copy { font-size: 0.8rem; color: rgba(255,255,255,0.4); }
        .footer-location { font-size: 0.8rem; color: rgba(255,255,255,0.4); display: flex; align-items: center; gap: 0.4rem; }
        @media (max-width: 860px) { .footer-top { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 480px) { .footer-top { grid-template-columns: 1fr; } }
    </style>
</head>
@php
    /* ── Room catalogue (mirrors booking.blade.php JS ROOMS object) ── */
    $roomCatalogue = [
        'standard-queen' => [
            'name'      => 'Queen Room',
            'type'      => 'Hotel Room',
            'typeKey'   => 'hotel',
            'floor'     => 'Floor 3',
            'capacity'  => 'Up to 2 guests',
            'bed'       => 'Queen Bed',
            'size'      => '35 m²',
            'price'     => 220,
            'recommended' => false,
            'image'     => 'images/hotel1(a).jpg',
            'amenities' => ['📶 Free WiFi', '📺 Smart TV', '❄️ Air Conditioning', '🚿 En-suite Bath'],
        ],
        'superior-king' => [
            'name'      => 'Deluxe Twin Room',
            'type'      => 'Hotel Room',
            'typeKey'   => 'hotel',
            'floor'     => 'Floor 4',
            'capacity'  => 'Up to 2 guests',
            'bed'       => 'Twin Beds',
            'size'      => '33 m²',
            'price'     => 200,
            'recommended' => false,
            'image'     => 'images/hotel2(a).jpg',
            'amenities' => ['📶 Free WiFi', '📺 Smart TV', '❄️ Air Conditioning', '🚿 En-suite Bath', '🌅 Balcony'],
        ],
        'deluxe-twin' => [
            'name'      => 'Deluxe King Room',
            'type'      => 'Hotel Room',
            'typeKey'   => 'hotel',
            'floor'     => 'Floor 5',
            'capacity'  => 'Up to 2 guests',
            'bed'       => 'King Bed',
            'size'      => '40 m²',
            'price'     => 260,
            'recommended' => false,
            'image'     => 'images/hotel3(a).jpg',
            'amenities' => ['📶 Free WiFi', '📺 Smart TV', '❄️ Air Conditioning', '🛁 Bathtub', '🍸 Mini Bar'],
        ],
        'studio-apt' => [
            'name'      => 'Studio Apartment',
            'type'      => 'Apartment',
            'typeKey'   => 'apartment',
            'floor'     => 'Floor 6',
            'capacity'  => 'Up to 3 guests',
            'bed'       => 'Queen Bed',
            'price'     => 280,
            'recommended' => false,
            'image'     => 'images/apart1(a).png',
            'amenities' => ['📶 Free WiFi', '🍳 Kitchenette', '🛋️ Living Area', '👕 Washing Machine'],
        ],
        'onebr-apt' => [
            'name'      => 'One-Bedroom Apartment',
            'type'      => 'Apartment',
            'typeKey'   => 'apartment',
            'floor'     => 'Floor 7',
            'capacity'  => 'Up to 4 guests',
            'bed'       => 'King Bed',
            'price'     => 350,
            'recommended' => false,
            'image'     => 'images/apart2(a).png',
            'amenities' => ['📶 Free WiFi', '🍳 Full Kitchen', '🍽️ Dining Area', '👕 Washing Machine'],
        ],
        'twobr-apt' => [
            'name'      => 'Two-Bedroom Apartment',
            'type'      => 'Apartment',
            'typeKey'   => 'apartment',
            'floor'     => 'Floor 8',
            'capacity'  => 'Up to 5 guests',
            'bed'       => 'Twin Beds',
            'price'     => 450,
            'recommended' => false,
            'image'     => 'images/apart3(a).png',
            'amenities' => ['📶 Free WiFi', '🍳 Full Kitchen', '🚿 2 Bathrooms', '🌅 Balcony'],
        ],
        'exec-apatel' => [
            'name'      => 'Executive Apatel',
            'type'      => 'Apatel',
            'typeKey'   => 'apatel',
            'floor'     => 'Floor 10',
            'capacity'  => 'Up to 4 guests',
            'bed'       => 'King Bed',
            'price'     => 480,
            'recommended' => false,
            'image'     => 'images/apatel1(a).png',
            'amenities' => ['📶 Free WiFi', '🍳 Kitchenette', '📺 Smart TV', '🛎️ Concierge'],
        ],
        'premium-apatel' => [
            'name'      => 'Premium Apatel Suite',
            'type'      => 'Apatel',
            'typeKey'   => 'apatel',
            'floor'     => 'Floor 11',
            'capacity'  => 'Up to 6 guests',
            'bed'       => '2 Bedrooms',
            'price'     => 580,
            'recommended' => false,
            'image'     => 'images/apatel2(a).png',
            'amenities' => ['📶 Free WiFi', '🍳 Full Kitchen', '🛏️ 2 Bedrooms', '🧹 Daily Housekeeping'],
        ],
        'penthouse' => [
            'name'      => 'Luxury Apatel Penthouse',
            'type'      => 'Apatel',
            'typeKey'   => 'apatel',
            'floor'     => 'Penthouse',
            'capacity'  => 'Up to 8 guests',
            'bed'       => '3 Bedrooms',
            'price'     => 750,
            'recommended' => true,
            'image'     => 'images/apatel3(a).png',
            'amenities' => ['📶 Free WiFi', '🍳 Full Kitchen', '🛏️ 3 Bedrooms', '🌇 Private Terrace', '🤵 Butler Service'],
        ],
    ];

    if ($booking) {
        // DB booking flow — derive all financial/date data from the booking record
        $checkin  = \Carbon\Carbon::parse($booking->check_in_date);
        $checkout = \Carbon\Carbon::parse($booking->check_out_date);
        $nights   = max(1, $checkin->diffInDays($checkout));
        $total    = (float) $booking->total_amount;
        $subtotal = round($total / 1.06, 2);
        $tax      = round($total - $subtotal, 2);
        $rate     = $nights > 0 ? round($subtotal / $nights, 2) : 0;
        // Use room_key from session for catalogue lookup (visual/image details)
        $room = ($roomKey && isset($roomCatalogue[$roomKey])) ? $roomCatalogue[$roomKey] : null;
        if ($room) { $room['price'] = $rate; }
    } else {
        // Fallback session flow
        $room     = ($roomKey && isset($roomCatalogue[$roomKey])) ? $roomCatalogue[$roomKey] : null;
        $checkin  = $checkinDate  ? \Carbon\Carbon::parse($checkinDate)  : null;
        $checkout = $checkoutDate ? \Carbon\Carbon::parse($checkoutDate) : null;
        $nights   = ($checkin && $checkout) ? $checkin->diffInDays($checkout) : 0;
        $rate     = $room ? $room['price'] : 0;
        $subtotal = $rate * $nights;
        $tax      = round($subtotal * 0.06, 2);
        $total    = round($subtotal + $tax, 2);
    }
@endphp
<body>

    <!-- ── Navbar ── -->
    <nav class="navbar">
        <a href="{{ route('home') }}" class="logo">Hako<span>Stay</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('rooms') }}">Rooms</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
        @include('partials.account-nav', ['loginClass' => 'btn-nav-login'])
    </nav>

    <!-- ── Page Header ── -->
    <div class="page-header">
        <div class="page-header-inner">
            <h1>Secure <span>Payment</span></h1>
            <p>Complete your payment to confirm your reservation at HakoStay.</p>
        </div>
    </div>

    <!-- ── Main two-column layout ── -->
    <div class="main">

        <!-- ════ LEFT — Room panel (same style as booking page) ════ -->
        <aside class="room-panel">

            <!-- Room photo -->
            <div class="room-visual">
                @if($room)
                    <img src="{{ asset($room['image']) }}" alt="{{ $room['name'] }}">
                    @if($room['recommended'])
                        <span class="badge-recommended">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Recommended for you
                        </span>
                    @endif
                @else
                    <div class="room-visual-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="room-visual-label">No room selected</span>
                    </div>
                @endif
            </div>

            <div class="room-info">

                <!-- Type badge + name (matches booking page) -->
                <span class="room-type-badge badge-{{ $room['typeKey'] ?? '' }}">
                    {{ $room['type'] ?? '—' }}
                </span>
                <div class="room-name">{{ $room['name'] ?? 'No room selected' }}</div>

                <!-- Detail rows (same icons + layout as booking page) -->
                <div class="room-details-list">
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3"/>
                            </svg>
                            Room Type
                        </span>
                        <span class="detail-value">{{ $room['type'] ?? '—' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor"/>
                                <path stroke-linecap="round" d="M3 9h18M9 21V9"/>
                            </svg>
                            Floor
                        </span>
                        <span class="detail-value">{{ $room['floor'] ?? '—' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5m6 0v-2a2 2 0 10-4 0v2m4 0H7"/>
                            </svg>
                            Capacity
                        </span>
                        <span class="detail-value">{{ $room['capacity'] ?? '—' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                            Bed Type
                        </span>
                        <span class="detail-value">{{ $room['bed'] ?? '—' }}</span>
                    </div>
                </div>

                <hr class="divider-line">

                <!-- Price per night (same highlight as booking page) -->
                <div class="price-highlight">
                    <div>
                        <div class="ph-label">Price per night</div>
                        <div class="ph-sub">Excluding taxes &amp; fees</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="ph-amount">{{ $rate > 0 ? 'RM ' . number_format($rate, 2) : '—' }}</div>
                        <div class="ph-per">/ night</div>
                    </div>
                </div>

                <!-- Amenity chips -->
                @if($room)
                    <div class="amenities">
                        @foreach($room['amenities'] as $amenity)
                            <span class="chip">{{ $amenity }}</span>
                        @endforeach
                    </div>
                @endif

                <hr class="divider-dashed" style="margin-top:1.25rem;">

                <!-- Stay dates -->
                <div class="stay-grid">
                    <div class="stay-card">
                        <div class="stay-label">Check-In</div>
                        <div class="stay-value">{{ $checkin ? $checkin->format('d M Y') : '—' }}</div>
                        @if($checkin)<div class="stay-sub">From 2:00 PM</div>@endif
                    </div>
                    <div class="stay-card">
                        <div class="stay-label">Check-Out</div>
                        <div class="stay-value">{{ $checkout ? $checkout->format('d M Y') : '—' }}</div>
                        @if($checkout)<div class="stay-sub">Until 12:00 PM</div>@endif
                    </div>
                </div>

                @if($nights > 0)
                    <div class="nights-row">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:15px;height:15px;color:var(--navy);flex-shrink:0;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        Total stay:
                        <span class="nights-badge">{{ $nights }} night{{ $nights !== 1 ? 's' : '' }}</span>
                    </div>
                @endif

                <!-- Price breakdown -->
                <div class="price-rows">
                    <div class="price-row">
                        <span class="pr-label">{{ $rate > 0 ? 'RM ' . number_format($rate, 2) : 'Rate' }} × {{ $nights ?: '—' }} nights</span>
                        <span class="pr-value">{{ $subtotal > 0 ? 'RM ' . number_format($subtotal, 2) : '—' }}</span>
                    </div>
                    <div class="price-row">
                        <span class="pr-label">Service tax (6%)</span>
                        <span class="pr-value">{{ $tax > 0 ? 'RM ' . number_format($tax, 2) : '—' }}</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="total-highlight">
                    <div>
                        <div class="t-label">Total Payment</div>
                        <div class="t-sub">Inclusive of all taxes</div>
                    </div>
                    <div class="t-amount">{{ $total > 0 ? 'RM ' . number_format($total, 2) : '—' }}</div>
                </div>

            </div>
        </aside>

        <!-- ════ RIGHT — Payment form ════ -->
        <div class="booking-panel">
            <form id="payment-form" method="POST" action="{{ route('payment.store', $bookingId ?? 0) }}">
                @csrf
                <input type="hidden" name="booking_id"     value="{{ $bookingId ?? '' }}">
                <input type="hidden" name="payment_method" id="hidden_payment_method" value="online_banking">
                <input type="hidden" name="wallet_name"    id="hidden_wallet_name" value="">

                <!-- Payment method selection -->
                <div class="panel-section">
                    <div class="section-title">Payment Method</div>

                    <div class="method-toggle">
                        <button type="button" class="method-btn active" id="method-banking" onclick="switchMethod('banking')">
                            <div class="method-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                            </div>
                            <span class="method-label">Online Banking</span>
                            <span class="method-sub">FPX / IBG</span>
                        </button>

                        <button type="button" class="method-btn" id="method-wallet" onclick="switchMethod('wallet')">
                            <div class="method-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="method-label">Digital Wallet</span>
                            <span class="method-sub">Touch 'n Go, Boost…</span>
                        </button>
                    </div>

                    <!-- Online Banking fields -->
                    <div class="fields-panel visible" id="panel-banking">
                        <div class="field">
                            <label for="bank_name">Bank Name <span class="req">*</span></label>
                            <select id="bank_name" name="bank_name">
                                <option value="">— Select your bank —</option>
                                <optgroup label="Local Banks">
                                    <option>Maybank</option>
                                    <option>CIMB Bank</option>
                                    <option>Public Bank</option>
                                    <option>RHB Bank</option>
                                    <option>Hong Leong Bank</option>
                                    <option>AmBank</option>
                                    <option>Bank Islam</option>
                                    <option>Bank Rakyat</option>
                                    <option>BSN</option>
                                </optgroup>
                                <optgroup label="Other Banks">
                                    <option>HSBC Bank</option>
                                    <option>Standard Chartered</option>
                                    <option>OCBC Bank</option>
                                    <option>UOB Bank</option>
                                </optgroup>
                            </select>
                        </div>

                        <div class="field">
                            <label for="account_no">Account Number <span class="req">*</span></label>
                            <input type="tel" id="account_no" name="account_no" placeholder="e.g. 1234567890" maxlength="20"/>
                        </div>

                        <div class="field">
                            <label for="account_holder">Account Holder Name <span class="req">*</span></label>
                            <input type="text" id="account_holder" name="account_holder" placeholder="As per bank account"/>
                        </div>
                    </div>

                    <!-- Digital Wallet fields -->
                    <div class="fields-panel" id="panel-wallet">
                        <label style="display:block;margin-bottom:0.65rem;">Select Wallet <span class="req">*</span></label>
                        <div class="wallet-grid">
                            <button type="button" class="wallet-btn active" onclick="selectWallet(this, 'TNG')">
                                <div class="wallet-dot" style="background:#1a5cd6;">TNG</div>
                                <span class="wallet-name">Touch 'n Go</span>
                            </button>
                            <button type="button" class="wallet-btn" onclick="selectWallet(this, 'BOOST')">
                                <div class="wallet-dot" style="background:#e8231c;">BST</div>
                                <span class="wallet-name">Boost</span>
                            </button>
                            <button type="button" class="wallet-btn" onclick="selectWallet(this, 'GRABPAY')">
                                <div class="wallet-dot" style="background:#00b14f;">GRP</div>
                                <span class="wallet-name">GrabPay</span>
                            </button>
                            <button type="button" class="wallet-btn" onclick="selectWallet(this, 'SHOPEEPAY')">
                                <div class="wallet-dot" style="background:#ee4d2d;">SPP</div>
                                <span class="wallet-name">ShopeePay</span>
                            </button>
                            <button type="button" class="wallet-btn" onclick="selectWallet(this, 'MAE')">
                                <div class="wallet-dot" style="background:#7c3aed;">MAE</div>
                                <span class="wallet-name">MAE</span>
                            </button>
                            <button type="button" class="wallet-btn" onclick="selectWallet(this, 'BIGPAY')">
                                <div class="wallet-dot" style="background:#f59e0b;">BIG</div>
                                <span class="wallet-name">BigPay</span>
                            </button>
                        </div>

                        <div class="field">
                            <label for="wallet_phone">Registered Phone Number <span class="req">*</span></label>
                            <input type="tel" id="wallet_phone" name="wallet_phone" placeholder="e.g. 012-3456789"/>
                        </div>
                    </div>
                </div>

                <!-- Pay button -->
                <div class="confirm-footer">
                    <button type="submit" class="btn-confirm" id="btn-pay">
                        <svg id="pay-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span id="pay-label">Pay {{ $total > 0 ? 'RM ' . number_format($total, 2) : 'Now' }}</span>
                        <div class="spinner" id="pay-spinner"></div>
                    </button>
                    <p class="confirm-note">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        SSL encrypted &amp; secure — your data is protected.
                    </p>
                </div>

            </form>
        </div>

    </div><!-- end .main -->

    <!-- FOOTER -->
    <footer>
        <div class="footer-top">
            <div>
                <div class="footer-brand-name">Hako<span>Stay</span></div>
                <p class="footer-desc">Hotel Reservation &amp; Room Booking Management System for Hako Village — Educity, Johor Bahru, Malaysia.</p>
            </div>
            <div>
                <div class="footer-col-title">Quick Links</div>
                <ul class="footer-links">
                    <li><a href="{{ route('rooms') }}">Our Rooms</a></li>
                    <li><a href="{{ route('home') }}#amenities">Amenities</a></li>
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

    <!-- ════ SUCCESS OVERLAY ════ -->
    <div class="success-overlay" id="success-overlay">
        <div class="success-card">
            <div class="success-ring">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h2>Payment Successful!</h2>
            <p class="sub">Your booking has been confirmed. Thank you for choosing HakoStay.</p>

            <div class="ref-box">
                <div class="ref-label">Booking Reference</div>
                <div class="ref-number">{{ isset($bookingId) ? '#' . str_pad($bookingId, 6, '0', STR_PAD_LEFT) : 'HS-######' }}</div>
            </div>

            <div class="email-note">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                A receipt and booking confirmation have been sent to your email address.
            </div>

            <div class="success-actions">
                <button class="btn-done" onclick="window.location.href='{{ url('/') }}'">Back to Home</button>
                <button class="btn-outline" onclick="window.location.href='{{ url('/precheckin') }}'">Proceed to Online Pre-Check-In</button>
            </div>
        </div>
    </div>

    <script>
        let selectedMethod = 'banking';
        let selectedWallet = 'TNG';

        function switchMethod(m) {
            selectedMethod = m;
            document.getElementById('method-banking').classList.toggle('active', m === 'banking');
            document.getElementById('method-wallet').classList.toggle('active',  m === 'wallet');
            document.getElementById('panel-banking').classList.toggle('visible', m === 'banking');
            document.getElementById('panel-wallet').classList.toggle('visible',  m === 'wallet');
            document.getElementById('hidden_payment_method').value = m === 'banking' ? 'online_banking' : 'digital_wallet';
        }

        function selectWallet(btn, name) {
            selectedWallet = name;
            document.querySelectorAll('.wallet-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('hidden_wallet_name').value = name;
        }

        document.getElementById('payment-form').addEventListener('submit', function (e) {
            const btn     = document.getElementById('btn-pay');
            const icon    = document.getElementById('pay-icon');
            const label   = document.getElementById('pay-label');
            const spinner = document.getElementById('pay-spinner');

            if (selectedMethod === 'banking') {
                const bank   = document.getElementById('bank_name').value.trim();
                const acct   = document.getElementById('account_no').value.trim();
                const holder = document.getElementById('account_holder').value.trim();
                if (!bank || !acct || !holder) {
                    e.preventDefault();
                    alert('Please fill in all online banking fields.');
                    return;
                }
            } else {
                const phone = document.getElementById('wallet_phone').value.trim();
                if (!phone) {
                    e.preventDefault();
                    alert('Please enter your registered phone number.');
                    return;
                }
                document.getElementById('hidden_wallet_name').value = selectedWallet;
            }

            btn.disabled          = true;
            icon.style.display    = 'none';
            spinner.style.display = 'block';
            label.textContent     = 'Processing…';
        });

        document.getElementById('success-overlay').addEventListener('click', function (e) {
            if (e.target === this) this.classList.remove('visible');
        });
    </script>

</body>
</html>
