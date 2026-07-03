<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Online Pre-Check-In — HakoStay</title>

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
            --green:     #16a34a;
            --green-lt:  #dcfce7;
            --green-mid: #15803d;
            --gray-50:   #f8fafc;
            --gray-100:  #f1f5f9;
            --gray-200:  #e2e8f0;
            --gray-300:  #cbd5e1;
            --gray-400:  #94a3b8;
            --gray-500:  #64748b;
            --gray-600:  #475569;
            --gray-800:  #1e293b;
            --white:     #ffffff;
            --red:       #dc2626;
            --red-lt:    #fef2f2;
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

        .nav-actions { display: flex; align-items: center; gap: 0.75rem; }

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

        /* ── Page header ── */
        .page-header {
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy) 100%);
            padding: 7rem 2rem 3.5rem;
            text-align: center;
            color: var(--white);
        }

        .page-header h1 {
            font-size: 2.75rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.15;
        }

        .page-header h1 span { color: #f0a070; }

        /* ── Wrapper ── */
        .wrapper {
            max-width: 680px;
            margin: 2.5rem auto 5rem;
            padding: 0 1.5rem;
        }

        /* ── Progress stepper ── */
        .stepper {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 1rem 1rem 0 0;
            padding: 1.5rem 2rem;
            box-shadow: 0 4px 20px rgba(15,45,82,0.08);
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.4rem;
            flex: 1;
            position: relative;
        }

        /* connector line between steps */
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 16px;
            left: calc(50% + 20px);
            right: calc(-50% + 20px);
            height: 2px;
            background: var(--gray-200);
            transition: background 0.3s;
        }

        .step.done:not(:last-child)::after,
        .step.active:not(:last-child)::after {
            background: var(--navy-pale);
        }

        .step-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid var(--gray-200);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--gray-400);
            position: relative;
            z-index: 1;
            transition: all 0.25s;
        }

        .step.active .step-circle {
            border-color: var(--navy);
            background: var(--navy);
            color: var(--white);
            box-shadow: 0 0 0 4px var(--navy-pale);
        }

        .step.done .step-circle {
            border-color: var(--green);
            background: var(--green);
            color: var(--white);
        }

        .step-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--gray-400);
            text-align: center;
            white-space: nowrap;
            transition: color 0.25s;
        }

        .step.active .step-label { color: var(--navy); }
        .step.done .step-label   { color: var(--green); }

        /* ── Card shell ── */
        .card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-top: none;
            border-radius: 0 0 1rem 1rem;
            box-shadow: 0 4px 20px rgba(15,45,82,0.08);
            overflow: hidden;
        }

        /* ── Section within card ── */
        .card-section {
            padding: 1.75rem 2rem;
            transition: opacity 0.25s;
        }

        .card-section + .card-section {
            border-top: 1px solid var(--gray-100);
        }

        .card-section.locked {
            opacity: 0.38;
            pointer-events: none;
            user-select: none;
        }

        .section-head {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }

        .step-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: var(--navy-pale);
            color: var(--navy);
            font-size: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-num.done-num {
            background: var(--green-lt);
            color: var(--green);
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
        }

        .section-sub {
            font-size: 0.8125rem;
            color: var(--gray-400);
            margin-left: auto;
        }

        /* ── Step 1 — Verify booking ── */
        .verify-row {
            display: flex;
            gap: 0.75rem;
        }

        .verify-row input {
            flex: 1;
            font-family: inherit;
            font-size: 0.9375rem;
            color: var(--gray-800);
            background: var(--gray-50);
            border: 1.5px solid var(--gray-200);
            border-radius: 0.5rem;
            padding: 0.7rem 0.875rem;
            outline: none;
            letter-spacing: 0.08em;
            font-weight: 600;
            text-transform: uppercase;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .verify-row input::placeholder {
            letter-spacing: 0;
            font-weight: 400;
            text-transform: none;
        }

        .verify-row input:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(15,45,82,0.1);
        }

        .verify-row input.error {
            border-color: var(--red);
            background: var(--red-lt);
        }

        .btn-verify {
            background: var(--navy);
            color: var(--white);
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-radius: 0.5rem;
            padding: 0 1.5rem;
            cursor: pointer;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            box-shadow: 0 2px 8px rgba(15,45,82,0.2);
            transition: background 0.15s, box-shadow 0.15s;
        }

        .btn-verify:hover { background: var(--navy-mid); }

        .btn-verify svg { width: 16px; height: 16px; }

        .verify-hint {
            margin-top: 0.55rem;
            font-size: 0.78rem;
            color: var(--gray-400);
        }

        .verify-error {
            margin-top: 0.55rem;
            font-size: 0.8rem;
            color: var(--red);
            display: none;
            align-items: center;
            gap: 0.35rem;
        }

        .verify-error svg { width: 14px; height: 14px; }

        /* ── Step 2 — Booking summary ── */
        .booking-summary {
            background: var(--navy-pale);
            border: 1px solid #c8daee;
            border-radius: 0.75rem;
            padding: 1.25rem 1.5rem;
            display: none;
        }

        .booking-summary.visible { display: block; }

        .summary-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .summary-guest {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--navy);
        }

        .summary-booking-no {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-500);
            margin-top: 0.15rem;
        }

        .confirmed-badge {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--green);
            background: var(--green-lt);
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
        }

        .confirmed-badge svg { width: 13px; height: 13px; }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .summary-item { display: flex; flex-direction: column; gap: 0.15rem; }

        .summary-item .s-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .summary-item .s-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--navy);
        }

        /* ── Step 3 — Personal details form ── */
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

        .req { color: var(--red); margin-left: 2px; }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="file"] {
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

        input[type="file"] {
            display: none;
        }

        input:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(15,45,82,0.1);
        }

        /* Upload IC button */
        .upload-area {
            border: 2px dashed var(--gray-300);
            border-radius: 0.6rem;
            padding: 1.25rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            background: var(--gray-50);
        }

        .upload-area:hover {
            border-color: var(--navy);
            background: var(--navy-pale);
        }

        .upload-area.has-file {
            border-color: var(--green);
            background: var(--green-lt);
        }

        .upload-icon {
            width: 36px;
            height: 36px;
            color: var(--gray-400);
            margin: 0 auto 0.5rem;
            transition: color 0.2s;
        }

        .upload-area:hover .upload-icon,
        .upload-area.has-file .upload-icon { color: var(--navy); }

        .upload-area.has-file .upload-icon { color: var(--green); }

        .upload-text {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--navy);
        }

        .upload-sub {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 0.2rem;
        }

        .upload-filename {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--green);
            margin-top: 0.3rem;
            display: none;
        }

        /* Consent checkbox */
        .consent-row {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            margin-top: 0.25rem;
        }

        .consent-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            min-width: 16px;
            min-height: 16px;
            accent-color: var(--navy);
            margin-top: 2px;
            border: none;
            background: none;
            padding: 0;
            cursor: pointer;
        }

        .consent-row label {
            font-size: 0.8125rem;
            color: var(--gray-500);
            font-weight: 400;
            line-height: 1.5;
            cursor: pointer;
        }

        /* ── Submit footer ── */
        .card-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--gray-100);
            background: var(--gray-50);
        }

        .btn-submit {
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
            opacity: 0.45;
            pointer-events: none;
        }

        .btn-submit.enabled {
            opacity: 1;
            pointer-events: auto;
        }

        .btn-submit.enabled:hover {
            background: var(--navy-mid);
            box-shadow: 0 5px 18px rgba(15,45,82,0.4);
        }

        .btn-submit:active { transform: translateY(1px); }
        .btn-submit svg { width: 18px; height: 18px; }

        .submit-note {
            margin-top: 0.75rem;
            text-align: center;
            font-size: 0.78rem;
            color: var(--gray-400);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
        }

        .submit-note svg { width: 13px; height: 13px; color: var(--green); }

        /* ── Success overlay (step complete) ── */
        .success-banner {
            display: none;
            background: var(--green-lt);
            border: 1px solid #86efac;
            border-radius: 0.75rem;
            padding: 1.25rem 1.5rem;
            margin-top: 1.5rem;
            align-items: center;
            gap: 1rem;
        }

        .success-banner.visible {
            display: flex;
        }

        .success-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .success-icon svg { width: 22px; height: 22px; color: white; }

        .success-text h3 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--green-mid);
        }

        .success-text p {
            font-size: 0.8125rem;
            color: var(--green-mid);
            opacity: 0.8;
            margin-top: 0.2rem;
        }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            .wrapper { padding: 0 1rem; }
            .card-section { padding: 1.25rem 1.25rem; }
            .card-footer { padding: 1.25rem; }
            .form-grid { grid-template-columns: 1fr; }
            .verify-row { flex-direction: column; }
            .btn-verify { padding: 0.7rem 1.5rem; justify-content: center; }
            .summary-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .page-header h1 { font-size: 2rem; }
            .stepper { padding: 1.25rem 1rem; }
            .step-label { font-size: 0.65rem; }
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
        <div class="nav-actions">
            @include('partials.account-nav', ['loginClass' => 'btn-nav-login'])
        </div>
    </nav>

    <!-- ── Page header ── -->
    <div class="page-header">
        <h1>Online Pre-Check-In</h1>
    </div>

    <!-- ── Main wrapper ── -->
    <div class="wrapper">

        <!-- Progress stepper -->
        <div class="stepper">
            <div class="step active" id="stepper-1">
                <div class="step-circle" id="circle-1">1</div>
                <span class="step-label">Verify Booking</span>
            </div>
            <div class="step" id="stepper-2">
                <div class="step-circle" id="circle-2">2</div>
                <span class="step-label">Booking Summary</span>
            </div>
            <div class="step" id="stepper-3">
                <div class="step-circle" id="circle-3">3</div>
                <span class="step-label">Personal Details</span>
            </div>
        </div>

        <!-- Card -->
        <div class="card">

            <!-- ══ Step 1 — Verify Booking ══ -->
            <div class="card-section" id="section-1">
                <div class="section-head">
                    <div class="step-num" id="num-1">1</div>
                    <div>
                        <div class="section-title">Verify Your Booking</div>
                    </div>
                    <span class="section-sub">Enter your booking reference</span>
                </div>

                <div class="verify-row">
                    <input
                        type="text"
                        id="booking-input"
                        placeholder="e.g. #000001"
                        maxlength="12"
                        autocomplete="off"
                    />
                    <button type="button" class="btn-verify" id="btn-verify">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Verify Booking
                    </button>
                </div>

                <p class="verify-hint">Your booking reference is found in your confirmation email (e.g. #000009).</p>

                <div class="verify-error" id="verify-error">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span id="error-text">Booking not found. Please check the reference number and try again.</span>
                </div>
            </div>

            <!-- ══ Step 2 — Booking Summary ══ -->
            <div class="card-section locked" id="section-2">
                <div class="section-head">
                    <div class="step-num" id="num-2">2</div>
                    <div>
                        <div class="section-title">Booking Summary</div>
                    </div>
                    <span class="section-sub" id="booking-ref-label"></span>
                </div>

                <div class="booking-summary" id="booking-summary">
                    <div class="summary-top">
                        <div>
                            <div class="summary-guest" id="summary-name">—</div>
                            <div class="summary-booking-no" id="summary-ref">—</div>
                        </div>
                        <span class="confirmed-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Confirmed
                        </span>
                    </div>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="s-label">Room</span>
                            <span class="s-value" id="summary-room">—</span>
                        </div>
                        <div class="summary-item">
                            <span class="s-label">Room Type</span>
                            <span class="s-value" id="summary-type">—</span>
                        </div>
                        <div class="summary-item">
                            <span class="s-label">Check-In Date</span>
                            <span class="s-value" id="summary-checkin">—</span>
                        </div>
                        <div class="summary-item">
                            <span class="s-label">Check-Out Date</span>
                            <span class="s-value" id="summary-checkout">—</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ══ Step 3 — Personal Details ══ -->
            <div class="card-section locked" id="section-3">
                <div class="section-head">
                    <div class="step-num" id="num-3">3</div>
                    <div>
                        <div class="section-title">Confirm Personal Details</div>
                    </div>
                    <span class="section-sub">Please verify your information</span>
                </div>

                <form id="precheckin-form" method="POST" action="{{ route('precheckin.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="booking_ref" id="form-booking-ref">

                    <div class="form-grid">
                        <div class="field">
                            <label for="ic_number">IC Number <span class="req">*</span></label>
                            <input type="text" id="ic_number" name="ic_number" placeholder="YYMMDD-SS-NNNN" maxlength="14" required />
                        </div>

                        <div class="field">
                            <label for="phone">Phone Number <span class="req">*</span></label>
                            <input type="tel" id="phone" name="phone" placeholder="012-3456789" required />
                        </div>

                        <!-- Consent -->
                        <div class="field full">
                            <div class="consent-row">
                                <input type="checkbox" id="consent" name="consent" required>
                                <label for="consent">
                                    I confirm that all details provided are accurate and I consent to HakoStay processing my personal data for check-in purposes.
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Submit footer -->
            <div class="card-footer" id="card-footer">
                <button type="submit" form="precheckin-form" class="btn-submit" id="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                    Submit Pre-Check-In
                </button>
                <p class="submit-note">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Your information is encrypted and securely transmitted.
                </p>
            </div>

        </div>
        <!-- end card -->

    </div>
    <!-- end wrapper -->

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
        let bookingData = null;

        /* ── Stepper helpers ── */
        function setStepState(n, state) {
            const step   = document.getElementById('stepper-' + n);
            const circle = document.getElementById('circle-' + n);
            step.className = 'step ' + state;
            if (state === 'done') {
                circle.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;
            } else {
                circle.textContent = n;
            }
        }

        function unlockSection(n) {
            document.getElementById('section-' + n).classList.remove('locked');
        }

        function populateBooking(data) {
            bookingData = data;

            // Step 1 → done
            setStepState(1, 'done');
            document.getElementById('num-1').classList.add('done-num');
            document.getElementById('num-1').innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;

            const input = document.getElementById('booking-input');
            input.disabled = true;
            document.getElementById('btn-verify').disabled = true;
            document.getElementById('btn-verify').style.opacity = '0.5';

            // Populate step 2
            document.getElementById('summary-name').textContent     = data.name;
            document.getElementById('summary-ref').textContent      = 'Booking Ref: ' + data.ref;
            document.getElementById('summary-room').textContent     = data.room;
            document.getElementById('summary-type').textContent     = data.type;
            document.getElementById('summary-checkin').textContent  = data.checkin;
            document.getElementById('summary-checkout').textContent = data.checkout;
            document.getElementById('booking-ref-label').textContent = data.ref;
            document.getElementById('booking-summary').classList.add('visible');
            document.getElementById('form-booking-ref').value = data.ref;

            // Pre-fill step 3
            document.getElementById('phone').value     = data.phone;
            document.getElementById('ic_number').value = data.ic;

            // Unlock steps 2 & 3
            setStepState(2, 'done');
            document.getElementById('num-2').classList.add('done-num');
            document.getElementById('num-2').innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>`;
            unlockSection(2);
            setStepState(3, 'active');
            unlockSection(3);
            document.getElementById('btn-submit').classList.add('enabled');

            setTimeout(() => {
                document.getElementById('section-2').scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 150);
        }

        /* ── Verify booking via real API ── */
        document.getElementById('btn-verify').addEventListener('click', verifyBooking);
        document.getElementById('booking-input').addEventListener('keydown', e => {
            if (e.key === 'Enter') verifyBooking();
        });

        async function verifyBooking() {
            const input = document.getElementById('booking-input');
            const err   = document.getElementById('verify-error');
            const val   = input.value.trim();

            input.classList.remove('error');
            err.style.display = 'none';

            if (!val) {
                input.classList.add('error');
                document.getElementById('error-text').textContent = 'Please enter your booking reference number.';
                err.style.display = 'flex';
                return;
            }

            const btn = document.getElementById('btn-verify');
            btn.disabled = true;
            btn.style.opacity = '0.6';

            try {
                const url = `{{ route('precheckin.verify') }}?ref=${encodeURIComponent(val)}`;
                const res  = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();

                if (!data.found) {
                    input.classList.add('error');
                    document.getElementById('error-text').textContent =
                        'Booking not found. Please check the reference number and try again.';
                    err.style.display = 'flex';
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    return;
                }

                populateBooking(data);

            } catch (e) {
                input.classList.add('error');
                document.getElementById('error-text').textContent = 'Unable to verify booking. Please try again.';
                err.style.display = 'flex';
                btn.disabled = false;
                btn.style.opacity = '1';
            }
        }

        /* ── Auto-verify if arriving from payment success page ── */
        (function autoVerifyFromUrl() {
            const params = new URLSearchParams(window.location.search);
            const bid    = params.get('booking_id');
            if (!bid) return;
            const ref = '#' + String(bid).padStart(6, '0');
            document.getElementById('booking-input').value = ref;
            verifyBooking();
        })();

        /* ── IC auto-format ── */
        document.getElementById('ic_number').addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '');
            if (v.length > 6) v = v.slice(0,6) + '-' + v.slice(6);
            if (v.length > 9) v = v.slice(0,9) + '-' + v.slice(9);
            this.value = v.slice(0, 14);
        });

    </script>

</body>
</html>
