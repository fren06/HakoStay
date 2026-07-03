<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Confirmation — HakoStay</title>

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
            top: 0;
            left: 0;
            right: 0;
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
            padding: 0;
            margin: 0;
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
            color: var(--white);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-nav-login:hover { background: #d45a15; }

        /* ── Page header bar ── */
        .page-header {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 60%, var(--navy-dark) 100%);
            padding: 6rem 5% 2.5rem;
            color: var(--white);
        }

        .page-header-inner {
            max-width: 1100px;
            margin: 0 auto;
            text-align: center;
        }

        .page-header h1 {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .page-header h1 span { color: #f0a070; }

        .page-header p {
            margin-top: 0.5rem;
            font-size: 1rem;
            color: rgba(255,255,255,0.7);
        }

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

        /* ── Left panel — Room details ── */
        .room-panel {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(15,45,82,0.09);
        }

        /* Image placeholder */
        .room-visual {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--navy-pale) 0%, #c8daee 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .room-visual svg {
            width: 56px;
            height: 56px;
            color: rgba(15,45,82,0.28);
        }

        .room-visual-label {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: rgba(15,45,82,0.4);
        }

        /* Recommended badge — top-right of image */
        .badge-recommended {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: var(--orange);
            color: var(--white);
            font-size: 0.6875rem;
            font-weight: 700;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            letter-spacing: 0.03em;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            box-shadow: 0 2px 8px rgba(234,108,0,0.35);
        }

        .badge-recommended svg { width: 11px; height: 11px; }

        .room-info {
            padding: 1.5rem;
        }

        .room-type-badge {
            display: inline-block;
            font-size: 0.6875rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            background: var(--navy-pale);
            color: var(--navy);
            margin-bottom: 0.6rem;
        }

        .room-type-badge.badge-hotel     { background: #dbeafe; color: #1d4ed8; }
        .room-type-badge.badge-apartment { background: #d1fae5; color: #065f46; }
        .room-type-badge.badge-apatel    { background: #fef3c7; color: #92400e; }

        .room-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .room-details-list {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .detail-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.875rem;
        }

        .detail-label {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            color: var(--gray-500);
        }

        .detail-label svg { width: 15px; height: 15px; flex-shrink: 0; }

        .detail-value {
            font-weight: 600;
            color: var(--gray-800);
        }

        .divider-line {
            border: none;
            border-top: 1px solid var(--gray-100);
            margin: 1.25rem 0;
        }

        .price-highlight {
            background: var(--navy-pale);
            border-radius: 0.6rem;
            padding: 1rem 1.125rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .price-highlight .label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--navy);
        }

        .price-highlight .amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--navy);
        }

        .price-highlight .per {
            font-size: 0.75rem;
            color: var(--gray-400);
            font-weight: 400;
        }

        /* Amenities chips */
        .amenities {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .chip {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--gray-600);
            background: var(--gray-100);
            border-radius: 999px;
            padding: 0.25rem 0.65rem;
        }

        .chip svg { width: 12px; height: 12px; }

        /* ── Right panel — Booking form ── */
        .booking-panel {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(15,45,82,0.09);
            overflow: hidden;
        }

        .panel-section {
            padding: 1.75rem 2rem;
        }

        .panel-section + .panel-section {
            border-top: 1px solid var(--gray-100);
        }

        .section-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title::before {
            content: '';
            display: inline-block;
            width: 3px;
            height: 0.9rem;
            background: var(--orange);
            border-radius: 2px;
        }

        /* Form fields */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .field.full { grid-column: 1 / -1; }

        label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-600);
            letter-spacing: 0.01em;
        }

        .required-star { color: var(--red); margin-left: 2px; }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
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
        }

        input:focus, textarea:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(15,45,82,0.1);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .input-hint {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 0.1rem;
        }

        /* Stay summary grid */
        .stay-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .stay-card {
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 0.6rem;
            padding: 0.875rem 1rem;
        }

        .stay-card .stay-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.3rem;
        }

        .stay-card .stay-value {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--navy);
        }

        .stay-card .stay-sub {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 0.1rem;
        }

        .nights-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.75rem;
            font-size: 0.875rem;
            color: var(--gray-500);
        }

        .nights-badge {
            background: var(--navy-pale);
            color: var(--navy);
            font-size: 0.8125rem;
            font-weight: 700;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
        }

        /* Price breakdown */
        .price-rows {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }

        .price-row .pr-label { color: var(--gray-500); }
        .price-row .pr-value { font-weight: 600; color: var(--gray-800); }

        .price-row.total {
            margin-top: 0.5rem;
            padding-top: 1rem;
            border-top: 2px solid var(--gray-200);
        }

        .price-row.total .pr-label {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
        }

        .price-row.total .pr-value {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--navy);
        }

        .tax-note {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 0.5rem;
        }

        /* Confirm button */
        .confirm-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--gray-100);
            background: var(--gray-50);
        }

        .btn-confirm {
            width: 100%;
            background: var(--navy);
            color: var(--white);
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            border: none;
            border-radius: 0.6rem;
            padding: 0.9rem 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 3px 12px rgba(15,45,82,0.3);
            transition: background 0.15s, box-shadow 0.15s, transform 0.1s;
            letter-spacing: 0.01em;
        }

        .btn-confirm:hover {
            background: var(--navy-mid);
            box-shadow: 0 5px 18px rgba(15,45,82,0.4);
        }

        .btn-confirm:active { transform: translateY(1px); }

        .btn-confirm svg { width: 18px; height: 18px; }

        .confirm-note {
            margin-top: 0.75rem;
            text-align: center;
            font-size: 0.78rem;
            color: var(--gray-400);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
        }

        .confirm-note svg { width: 13px; height: 13px; color: var(--green); }

        /* ── Date Picker Modal ── */
        .dp-overlay {
            position: fixed;
            inset: 0;
            background: rgba(10, 20, 40, 0.55);
            backdrop-filter: blur(4px);
            z-index: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
        }

        .dp-overlay.open { opacity: 1; pointer-events: all; }

        .dp-modal {
            background: var(--white);
            border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(10, 25, 50, 0.35);
            width: 100%;
            max-width: 700px;
            overflow: hidden;
        }

        .dp-topbar {
            background: var(--navy);
            padding: 1.125rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--white);
        }

        .dp-topbar h2 { font-size: 1.05rem; font-weight: 700; letter-spacing: -0.01em; }

        .dp-close {
            background: rgba(255,255,255,0.12);
            border: none;
            border-radius: 0.45rem;
            color: var(--white);
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.25rem;
            line-height: 1;
            transition: background 0.15s;
        }

        .dp-close:hover { background: rgba(255,255,255,0.22); }

        .dp-body { padding: 1.25rem 1.5rem 0.75rem; }

        .dp-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .dp-nav-btn {
            background: var(--gray-100);
            border: none;
            border-radius: 0.45rem;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--navy);
            transition: background 0.15s;
            font-size: 1.1rem;
        }

        .dp-nav-btn:hover:not(:disabled) { background: var(--navy-pale); }
        .dp-nav-btn:disabled { opacity: 0.3; cursor: default; }

        .dp-months { display: grid; grid-template-columns: 1fr 1fr; gap: 1.75rem; }

        .dp-month-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--navy);
            text-align: center;
            margin-bottom: 0.75rem;
        }

        .dp-weekdays { display: grid; grid-template-columns: repeat(7, 1fr); }

        .dp-weekday {
            text-align: center;
            font-size: 0.6875rem;
            font-weight: 700;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.2rem 0 0.4rem;
        }

        .dp-days { display: grid; grid-template-columns: repeat(7, 1fr); }

        .dp-day {
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8125rem;
            font-weight: 500;
            cursor: pointer;
            position: relative;
            color: var(--gray-800);
            transition: background 0.1s, color 0.1s;
            user-select: none;
        }

        .dp-day > span { position: relative; z-index: 1; }
        .dp-day.empty  { cursor: default; }

        .dp-day.past {
            color: var(--gray-300);
            cursor: not-allowed;
        }

        .dp-day.today > span { color: var(--orange); font-weight: 700; }

        .dp-day:hover:not(.past):not(.empty):not(.range-start):not(.range-end) {
            background: var(--navy-pale);
            border-radius: 0.35rem;
            color: var(--navy);
        }

        /* In-range strip — days strictly between start and end */
        .dp-day.in-range { background: rgba(30, 58, 95, 0.1); color: var(--navy-dark); }

        /* Dark circle for selected endpoints */
        .dp-day.range-start,
        .dp-day.range-end { color: var(--white); font-weight: 700; }

        .dp-day.range-start::before,
        .dp-day.range-end::before {
            content: '';
            position: absolute;
            inset: 3px;
            background: var(--navy);
            border-radius: 0.35rem;
            z-index: 0;
        }

        /* Half-strip extends the colour behind the endpoint circles */
        .dp-day.range-start.in-range {
            background: linear-gradient(to right, transparent 50%, rgba(30,58,95,0.1) 50%);
        }

        .dp-day.range-end.in-range {
            background: linear-gradient(to left, transparent 50%, rgba(30,58,95,0.1) 50%);
        }

        .dp-prompt {
            text-align: center;
            font-size: 0.8125rem;
            color: var(--gray-400);
            padding: 0.875rem 0 0.25rem;
            min-height: 2rem;
        }

        .dp-footer {
            border-top: 1px solid var(--gray-100);
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .dp-nights-summary { font-size: 0.875rem; color: var(--gray-500); min-height: 1.25rem; }
        .dp-nights-summary strong { color: var(--navy); font-size: 1rem; }

        .dp-actions { display: flex; gap: 0.625rem; }

        .btn-dp-cancel {
            padding: 0.55rem 1.1rem;
            background: var(--gray-100);
            color: var(--gray-600);
            border: none;
            border-radius: 0.45rem;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-dp-cancel:hover { background: var(--gray-200); }

        .btn-dp-done {
            padding: 0.55rem 1.25rem;
            background: var(--navy);
            color: var(--white);
            border: none;
            border-radius: 0.45rem;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-dp-done:hover:not(:disabled) { background: var(--navy-mid); }
        .btn-dp-done:disabled { opacity: 0.4; cursor: default; }

        .change-dates-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--orange);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            font-family: inherit;
            margin-top: 0.875rem;
            transition: color 0.15s;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .change-dates-btn:hover { color: #d45a15; }
        .change-dates-btn svg  { width: 13px; height: 13px; }

        @media (max-width: 640px) { .dp-months { grid-template-columns: 1fr; } }

        /* ── Responsive ── */
        @media (max-width: 860px) {
            .main {
                grid-template-columns: 1fr;
                margin-top: 1rem;
            }

            .room-panel { position: static; }

            .form-grid { grid-template-columns: 1fr; }

            .stay-grid { grid-template-columns: 1fr 1fr; }

            .nav-links { display: none; }
        }

        @media (max-width: 480px) {
            .main { padding: 0 1rem; }
            .panel-section { padding: 1.25rem 1.25rem; }
            .confirm-footer { padding: 1.25rem; }
            .stay-grid { grid-template-columns: 1fr; }
        }

        /* ── FOOTER ── */
        footer { background: #0f1e30; padding: 4rem 5% 2rem; }
        .footer-top {
            display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem; padding-bottom: 3rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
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
            <h1>Complete Your <span>Booking</span></h1>
            <p>Review the room details and fill in your guest information below.</p>
        </div>
    </div>

    <!-- ── Main two-column layout ── -->
    <div class="main">

        <!-- ════ LEFT — Room panel ════ -->
        <aside class="room-panel">

            <!-- Room photo / placeholder -->
            <div class="room-visual">
                <img id="room-photo" src="" alt=""
                    style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:none;z-index:1;">
                <span class="badge-recommended" id="badge-recommended" style="z-index:2;display:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Recommended for you
                </span>
                <div id="room-placeholder" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:0.5rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2" style="width:56px;height:56px;color:rgba(15,45,82,0.28);">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="room-visual-label">Select a room to continue</span>
                </div>
            </div>

            <div class="room-info">
                <span class="room-type-badge" id="room-type-badge">—</span>
                <div class="room-name" id="room-name-display" style="color:var(--gray-400);font-size:1rem;">No room selected</div>

                <div class="room-details-list">
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3"/>
                            </svg>
                            Room Type
                        </span>
                        <span class="detail-value" id="detail-type">—</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor"/>
                                <path stroke-linecap="round" d="M3 9h18M9 21V9"/>
                            </svg>
                            Floor
                        </span>
                        <span class="detail-value" id="detail-floor">—</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5m6 0v-2a2 2 0 10-4 0v2m4 0H7"/>
                            </svg>
                            Capacity
                        </span>
                        <span class="detail-value" id="detail-capacity">—</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                            Bed Type
                        </span>
                        <span class="detail-value" id="detail-bed">—</span>
                    </div>
                </div>

                <hr class="divider-line">

                <div class="price-highlight">
                    <div>
                        <div class="label">Price per night</div>
                        <div style="font-size:0.75rem;color:var(--gray-400);margin-top:0.1rem;">Excluding taxes &amp; fees</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="amount" id="room-price-display">—</div>
                        <div class="per">/ night</div>
                    </div>
                </div>

                <div class="amenities" id="room-amenities">
                    <!-- populated by JS after room loads -->
                </div>
            </div>
        </aside>

        <!-- ════ RIGHT — Booking form ════ -->
        <div class="booking-panel">

            <!-- Guest information -->
            <div class="panel-section">
                <div class="section-title">Guest Information</div>
                <form id="booking-form" method="POST" action="{{ route('booking.store') }}">
                    @csrf
                    <input type="hidden" id="hidden_checkin"      name="check_in_date">
                    <input type="hidden" id="hidden_checkout"     name="check_out_date">
                    <input type="hidden" id="hidden_room_id"      name="room_id"       value="{{ $roomId ?? '' }}">
                    <input type="hidden" id="hidden_total_amount" name="total_amount"  value="">
                    <input type="hidden"                          name="room_key"      value="{{ $roomKey ?? '' }}">
                    <div class="form-grid">

                        <div class="field">
                            <label for="guest_name">Full Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="guest_name"
                                name="guest_name"
                                placeholder="e.g. Ahmad bin Razif"
                                value="{{ old('guest_name', $guest->name ?? '') }}"
                                required
                            />
                        </div>

                        <div class="field">
                            <label for="ic_number">IC Number <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="ic_number"
                                name="ic_number"
                                placeholder="e.g. 990101-14-1234"
                                value="{{ old('ic_number', $guest->ic_number ?? '') }}"
                                maxlength="14"
                                required
                            />
                            <span class="input-hint">Format: YYMMDD-SS-NNNN</span>
                        </div>

                        <div class="field">
                            <label for="guest_email">Email Address <span class="required-star">*</span></label>
                            <input
                                type="email"
                                id="guest_email"
                                name="guest_email"
                                placeholder="you@example.com"
                                value="{{ old('guest_email', $guest->email ?? '') }}"
                                required
                            />
                        </div>

                        <div class="field">
                            <label for="guest_phone">Phone Number <span class="required-star">*</span></label>
                            <input
                                type="tel"
                                id="guest_phone"
                                name="guest_phone"
                                placeholder="e.g. 012-3456789"
                                value="{{ old('guest_phone', $guest->phone ?? '') }}"
                                required
                            />
                        </div>

                        <div class="field full">
                            <label for="special_requests">Special Requests</label>
                            <textarea
                                id="special_requests"
                                name="special_requests"
                                placeholder="e.g. late check-in, extra pillows, ground floor preference…"
                            >{{ old('special_requests') }}</textarea>
                            <span class="input-hint">Optional — we'll do our best to accommodate your requests.</span>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Stay summary -->
            <div class="panel-section">
                <div class="section-title">Stay Details</div>

                <div class="stay-grid">
                    <div class="stay-card">
                        <div class="stay-label">Check-In</div>
                        <div class="stay-value" id="display-checkin" style="color:var(--gray-400)">Select dates</div>
                        <div class="stay-sub" id="sub-checkin" style="display:none">From 2:00 PM</div>
                    </div>
                    <div class="stay-card">
                        <div class="stay-label">Check-Out</div>
                        <div class="stay-value" id="display-checkout" style="color:var(--gray-400)">Select dates</div>
                        <div class="stay-sub" id="sub-checkout" style="display:none">Until 12:00 PM</div>
                    </div>
                </div>

                <div class="nights-row" id="nights-row" style="display:none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;color:var(--navy);">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <span>Total stay:</span>
                    <span class="nights-badge" id="nights-badge"></span>
                </div>

                <button id="btn-change-dates" class="change-dates-btn" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    Select / Change Dates
                </button>
            </div>

            <!-- Price breakdown -->
            <div class="panel-section">
                <div class="section-title">Price Summary</div>

                <div class="price-rows">
                    <div class="price-row">
                        <span class="pr-label"><span id="price-rate">RM —</span> &times; <span id="nights-count">—</span> nights</span>
                        <span class="pr-value" id="subtotal">—</span>
                    </div>
                    @if (isset($guest) && $guest)
                        <div class="price-row" id="discount-row">
                            <span class="pr-label" style="color:var(--orange);font-weight:600;">Member Discount (10%)</span>
                            <span class="pr-value" id="discount" style="color:var(--orange);">—</span>
                        </div>
                    @endif
                    <div class="price-row">
                        <span class="pr-label">Service tax (6%)</span>
                        <span class="pr-value" id="tax">—</span>
                    </div>
                    <div class="price-row total">
                        <span class="pr-label">Total Amount</span>
                        <span class="pr-value" id="total">—</span>
                    </div>
                </div>

                <p class="tax-note">Prices are in Malaysian Ringgit (MYR). Taxes are included in total.</p>
            </div>

            <!-- Confirm button -->
            <div class="confirm-footer">
                <button type="submit" form="booking-form" class="btn-confirm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Confirm Booking
                </button>
                <p class="confirm-note">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Secure booking — your data is encrypted and protected.
                </p>
            </div>

        </div>
    </div>

    <!-- ── Date Picker Modal ── -->
    <div id="dp-overlay" class="dp-overlay">
        <div class="dp-modal">
            <div class="dp-topbar">
                <h2>Select Dates</h2>
                <button id="dp-close" class="dp-close" type="button">&#x2715;</button>
            </div>
            <div class="dp-body">
                <div class="dp-nav">
                    <button id="dp-prev" class="dp-nav-btn" type="button">&#x2039;</button>
                    <button id="dp-next" class="dp-nav-btn" type="button">&#x203A;</button>
                </div>
                <div id="dp-months" class="dp-months"></div>
                <p id="dp-prompt" class="dp-prompt">Click a date to set your check-in.</p>
            </div>
            <div class="dp-footer">
                <div id="dp-nights-summary" class="dp-nights-summary"></div>
                <div class="dp-actions">
                    <button id="dp-cancel" class="btn-dp-cancel" type="button">Cancel</button>
                    <button id="dp-done"   class="btn-dp-done"   type="button" disabled>Confirm Dates</button>
                </div>
            </div>
        </div>
    </div>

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

    <script>
        // ── Room catalogue (mirrors rooms.blade.php) ──
        const ROOMS = {
            'standard-queen': {
                name: 'Queen Room', type: 'Hotel Room', typeKey: 'hotel',
                floor: 'Floor 3', capacity: 'Up to 2 guests', bed: 'Queen Bed', size: '35 m²',
                price: 220, recommended: false,
                image: '{{ asset("images/hotel1(a).jpg") }}',
                amenities: ['📶 Free WiFi', '📺 Smart TV', '❄️ Air Conditioning', '🚿 En-suite Bath']
            },
            'superior-king': {
                name: 'Deluxe Twin Room', type: 'Hotel Room', typeKey: 'hotel',
                floor: 'Floor 4', capacity: 'Up to 2 guests', bed: 'Twin Beds', size: '33 m²',
                price: 200, recommended: false,
                image: '{{ asset("images/hotel2(a).jpg") }}',
                amenities: ['📶 Free WiFi', '📺 Smart TV', '❄️ Air Conditioning', '🚿 En-suite Bath', '🌅 Balcony']
            },
            'deluxe-twin': {
                name: 'Deluxe King Room', type: 'Hotel Room', typeKey: 'hotel',
                floor: 'Floor 5', capacity: 'Up to 2 guests', bed: 'King Bed', size: '40 m²',
                price: 260, recommended: false,
                image: '{{ asset("images/hotel3(a).jpg") }}',
                amenities: ['📶 Free WiFi', '📺 Smart TV', '❄️ Air Conditioning', '🛁 Bathtub', '🍸 Mini Bar']
            },
            'studio-apt': {
                name: 'Studio Apartment', type: 'Studio Apartment', typeKey: 'apartment',
                floor: 'Floor 2', capacity: 'Up to 3 guests', bed: 'Queen Bed', size: '45 m²',
                price: 200, recommended: false,
                image: '{{ asset("images/apart1(a).png") }}',
                amenities: ['📶 Free WiFi', '🍳 Kitchenette', '🛋️ Living Area', '👕 Washing Machine']
            },
            'onebr-apt': {
                name: 'Master Bedroom Apartment', type: 'Master Bedroom Apartment', typeKey: 'apartment',
                floor: 'Floor 2', capacity: 'Up to 4 guests', bed: 'King Bed', size: '65 m²',
                price: 300, recommended: false,
                image: '{{ asset("images/apart2(a).png") }}',
                amenities: ['📶 Free WiFi', '🍳 Full Kitchen', '🍽️ Dining Area', '👕 Washing Machine']
            },
            'twobr-apt': {
                name: 'Two Bed Apartment', type: 'Two Bed Apartment', typeKey: 'apartment',
                floor: 'Floor 2', capacity: 'Up to 5 guests', bed: 'Twin Beds', size: '90 m²',
                price: 210, recommended: false,
                image: '{{ asset("images/apart3(a).png") }}',
                amenities: ['📶 Free WiFi', '🍳 Full Kitchen', '🚿 2 Bathrooms', '🌅 Balcony']
            },
            'exec-apatel': {
                name: 'Executive Apatel', type: 'Apatel', typeKey: 'apatel',
                floor: 'Floor 10', capacity: 'Up to 4 guests', bed: 'King Bed', size: '80 m²',
                price: 480, recommended: false,
                image: '{{ asset("images/apatel1(a).png") }}',
                amenities: ['📶 Free WiFi', '🍳 Kitchenette', '📺 Smart TV', '🛎️ Concierge']
            },
            'premium-apatel': {
                name: 'Premium Apatel Suite', type: 'Apatel', typeKey: 'apatel',
                floor: 'Floor 11', capacity: 'Up to 6 guests', bed: '2 Bedrooms', size: '110 m²',
                price: 580, recommended: false,
                image: '{{ asset("images/apatel2(a).png") }}',
                amenities: ['📶 Free WiFi', '🍳 Full Kitchen', '🛏️ 2 Bedrooms', '🧹 Daily Housekeeping']
            },
            'penthouse': {
                name: 'Luxury Apatel Penthouse', type: 'Apatel', typeKey: 'apatel',
                floor: 'Penthouse', capacity: 'Up to 8 guests', bed: '3 Bedrooms', size: '150 m²',
                price: 750, recommended: true,
                image: '{{ asset("images/apatel3(a).png") }}',
                amenities: ['📶 Free WiFi', '🍳 Full Kitchen', '🛏️ 3 Bedrooms', '🌇 Private Terrace', '🤵 Butler Service']
            }
        };

        let pricePerNight = 0;
        const TAX_RATE    = 0.06;
        const isGuestLoggedIn = {{ isset($guest) && $guest ? 'true' : 'false' }};

        // ── State ──
        let selStart    = null;
        let selEnd      = null;
        let viewYear, viewMonth;
        let checkinDate  = null;
        let checkoutDate = null;

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        // ── Helpers ──
        function isSameDay(a, b) {
            return a && b
                && a.getFullYear() === b.getFullYear()
                && a.getMonth()    === b.getMonth()
                && a.getDate()     === b.getDate();
        }

        function formatDate(d) {
            return d.toLocaleDateString('en-MY', { day: 'numeric', month: 'short', year: 'numeric' });
        }

        function fmt(n) {
            return 'RM ' + n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        function calcNights(a, b) {
            return Math.max(1, Math.round((b - a) / 86400000));
        }

        // Local-date ISO (YYYY-MM-DD) without UTC conversion — avoids timezone shift in Malaysia (UTC+8)
        function toLocalISO(d) {
            return d.getFullYear() + '-' +
                   String(d.getMonth() + 1).padStart(2, '0') + '-' +
                   String(d.getDate()).padStart(2, '0');
        }

        // ── Load room data from URL param ──
        function loadRoom(key) {
            const room = ROOMS[key];
            if (!room) return;

            const photo       = document.getElementById('room-photo');
            const placeholder = document.getElementById('room-placeholder');
            photo.src          = room.image;
            photo.alt          = room.name;
            photo.style.display = '';
            placeholder.style.display = 'none';

            const badge = document.getElementById('badge-recommended');
            badge.style.display = room.recommended ? '' : 'none';

            const typeBadge = document.getElementById('room-type-badge');
            typeBadge.textContent = room.type;
            typeBadge.className   = 'room-type-badge badge-' + room.typeKey;

            const nameEl = document.getElementById('room-name-display');
            nameEl.textContent  = room.name;
            nameEl.style.color  = '';
            nameEl.style.fontSize = '';

            document.getElementById('detail-type').textContent     = room.type;
            document.getElementById('detail-floor').textContent    = room.floor;
            document.getElementById('detail-capacity').textContent = room.capacity;
            document.getElementById('detail-bed').textContent      = room.bed;

            document.getElementById('room-price-display').textContent = 'RM ' + room.price.toLocaleString();
            document.getElementById('price-rate').textContent         = 'RM ' + room.price;

            document.getElementById('room-amenities').innerHTML =
                room.amenities.map(a => `<span class="chip">${a}</span>`).join('');

            pricePerNight = room.price;

            if (checkinDate && checkoutDate) updateDisplay();
        }

        function loadRoomFromUrl() {
            const key = new URLSearchParams(window.location.search).get('room');
            if (key) loadRoom(key);
        }

        // ── Update Stay Details + Price after dates confirmed ──
        function updateDisplay() {
            if (!checkinDate || !checkoutDate) return;

            const nights   = calcNights(checkinDate, checkoutDate);
            const sub      = pricePerNight * nights;
            const discount = isGuestLoggedIn ? sub * 0.10 : 0;
            const taxable  = sub - discount;
            const tax      = taxable * TAX_RATE;
            const total    = taxable + tax;

            const ci = document.getElementById('display-checkin');
            const co = document.getElementById('display-checkout');

            ci.textContent = formatDate(checkinDate);
            co.textContent = formatDate(checkoutDate);
            ci.style.color = '';
            co.style.color = '';

            document.getElementById('sub-checkin').style.display  = '';
            document.getElementById('sub-checkout').style.display = '';
            document.getElementById('nights-row').style.display   = '';

            document.getElementById('nights-badge').textContent = nights + ' night' + (nights !== 1 ? 's' : '');
            document.getElementById('nights-count').textContent  = nights;
            document.getElementById('price-rate').textContent    = 'RM ' + pricePerNight;
            document.getElementById('subtotal').textContent      = fmt(sub);
            if (isGuestLoggedIn) {
                document.getElementById('discount').textContent  = '−' + fmt(discount);
            }
            document.getElementById('tax').textContent           = fmt(tax);
            document.getElementById('total').textContent         = fmt(total);

            document.getElementById('hidden_checkin').value      = toLocalISO(checkinDate);
            document.getElementById('hidden_checkout').value     = toLocalISO(checkoutDate);
            document.getElementById('hidden_total_amount').value = total.toFixed(2);
        }

        // ── Build one month grid ──
        function buildMonth(year, month) {
            const wrap = document.createElement('div');

            const title = document.createElement('div');
            title.className = 'dp-month-title';
            title.textContent = new Date(year, month, 1)
                .toLocaleDateString('en-MY', { month: 'long', year: 'numeric' });
            wrap.appendChild(title);

            const wkRow = document.createElement('div');
            wkRow.className = 'dp-weekdays';
            ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].forEach(label => {
                const wd = document.createElement('div');
                wd.className = 'dp-weekday';
                wd.textContent = label;
                wkRow.appendChild(wd);
            });
            wrap.appendChild(wkRow);

            const grid = document.createElement('div');
            grid.className = 'dp-days';

            const firstDow  = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < firstDow; i++) {
                const ph = document.createElement('div');
                ph.className = 'dp-day empty';
                grid.appendChild(ph);
            }

            for (let d = 1; d <= totalDays; d++) {
                const date = new Date(year, month, d);
                date.setHours(0, 0, 0, 0);

                const cell = document.createElement('div');
                cell.className = 'dp-day';

                const numSpan = document.createElement('span');
                numSpan.textContent = d;
                cell.appendChild(numSpan);

                if (date < today) {
                    cell.classList.add('past');
                } else {
                    if (isSameDay(date, today)) cell.classList.add('today');

                    const isStart = selStart && isSameDay(date, selStart);
                    const isEnd   = selEnd   && isSameDay(date, selEnd);
                    const midRange = selStart && selEnd && date > selStart && date < selEnd;

                    if (isStart) {
                        cell.classList.add('range-start');
                        if (selEnd) cell.classList.add('in-range');
                    }
                    if (isEnd) {
                        cell.classList.add('range-end');
                        if (selStart) cell.classList.add('in-range');
                    }
                    if (midRange) cell.classList.add('in-range');

                    cell.addEventListener('click', () => onDayClick(new Date(date)));
                }

                grid.appendChild(cell);
            }

            wrap.appendChild(grid);
            return wrap;
        }

        // ── Render both calendar months ──
        function renderCalendar() {
            const container = document.getElementById('dp-months');
            container.innerHTML = '';

            const right = new Date(viewYear, viewMonth + 1, 1);
            container.appendChild(buildMonth(viewYear, viewMonth));
            container.appendChild(buildMonth(right.getFullYear(), right.getMonth()));

            const thisMonthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            const viewMonthStart = new Date(viewYear, viewMonth, 1);
            document.getElementById('dp-prev').disabled = viewMonthStart <= thisMonthStart;

            const prompt = document.getElementById('dp-prompt');
            if (!selStart) {
                prompt.textContent = 'Click a date to set your check-in.';
            } else if (!selEnd) {
                prompt.textContent = `Check-in: ${formatDate(selStart)} — now click your check-out date.`;
            } else {
                const n = calcNights(selStart, selEnd);
                prompt.textContent = `${formatDate(selStart)} → ${formatDate(selEnd)} · ${n} night${n !== 1 ? 's' : ''}`;
            }

            const summary = document.getElementById('dp-nights-summary');
            const doneBtn = document.getElementById('dp-done');
            if (selStart && selEnd) {
                const n = calcNights(selStart, selEnd);
                summary.innerHTML = `<strong>${n} night${n !== 1 ? 's' : ''}</strong> selected`;
                doneBtn.disabled = false;
            } else {
                summary.textContent = '';
                doneBtn.disabled = true;
            }
        }

        // ── Day click ──
        function onDayClick(date) {
            if (!selStart || (selStart && selEnd)) {
                selStart = date;
                selEnd   = null;
            } else {
                if (isSameDay(date, selStart)) return;
                if (date < selStart) {
                    selEnd   = new Date(selStart);
                    selStart = date;
                } else {
                    selEnd = date;
                }
            }
            renderCalendar();
        }

        // ── Open / close ──
        function openDatePicker() {
            selStart  = checkinDate  ? new Date(checkinDate)  : null;
            selEnd    = checkoutDate ? new Date(checkoutDate) : null;
            viewYear  = today.getFullYear();
            viewMonth = today.getMonth();
            document.getElementById('dp-overlay').classList.add('open');
            renderCalendar();
        }

        function closeDatePicker() {
            document.getElementById('dp-overlay').classList.remove('open');
        }

        function applyDates() {
            if (!selStart || !selEnd) return;
            checkinDate  = new Date(selStart);
            checkoutDate = new Date(selEnd);
            closeDatePicker();
            // Bake dates into URL so back() after a failed submit returns to a URL with dates
            const _url = new URL(window.location.href);
            _url.searchParams.set('checkin',  toLocalISO(checkinDate));
            _url.searchParams.set('checkout', toLocalISO(checkoutDate));
            history.replaceState(null, '', _url.toString());
            updateDisplay();
        }

        // ── Wire up controls ──
        document.getElementById('dp-prev').addEventListener('click', () => {
            const d = new Date(viewYear, viewMonth - 1, 1);
            viewYear = d.getFullYear(); viewMonth = d.getMonth();
            renderCalendar();
        });

        document.getElementById('dp-next').addEventListener('click', () => {
            const d = new Date(viewYear, viewMonth + 1, 1);
            viewYear = d.getFullYear(); viewMonth = d.getMonth();
            renderCalendar();
        });

        document.getElementById('dp-close').addEventListener('click',  closeDatePicker);
        document.getElementById('dp-cancel').addEventListener('click', closeDatePicker);
        document.getElementById('dp-done').addEventListener('click',   applyDates);

        document.getElementById('dp-overlay').addEventListener('click', function(e) {
            if (e.target === this) closeDatePicker();
        });

        document.getElementById('btn-change-dates').addEventListener('click', openDatePicker);

        // Block form submit if dates not chosen or no room resolved
        document.getElementById('booking-form').addEventListener('submit', function(e) {
            if (!checkinDate || !checkoutDate) {
                e.preventDefault();
                openDatePicker();
                return;
            }
            if (!document.getElementById('hidden_room_id').value) {
                e.preventDefault();
                alert('No room is available for your selected type and dates. Please go back and choose different dates.');
            }
        });

        // Auto-format IC number
        document.getElementById('ic_number').addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '');
            if (v.length > 6) v = v.slice(0,6) + '-' + v.slice(6);
            if (v.length > 9) v = v.slice(0,9) + '-' + v.slice(9);
            this.value = v.slice(0, 14);
        });

        // Load room from URL; pre-fill dates if passed from reservation page
        loadRoomFromUrl();
        const _up = new URLSearchParams(window.location.search);
        const _ci = _up.get('checkin'), _co = _up.get('checkout');
        if (_ci && _co) {
            checkinDate  = new Date(_ci + 'T00:00:00');
            checkoutDate = new Date(_co + 'T00:00:00');
            updateDisplay();
        } else {
            openDatePicker();
        }
    </script>

</body>
</html>
