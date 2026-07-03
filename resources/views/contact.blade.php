<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us — HakoStay</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #1E3A5F;
            --orange: #E8651A;
            --white:  #ffffff;
            --light:  #f8fafc;
            --text:   #1a2942;
            --muted:  #64748b;
            --border: #e2e8f0;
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
            background: rgba(30, 58, 95, 0.97);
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

        /* ── PAGE HERO ── */
        .page-hero {
            position: relative;
            padding: 9rem 5% 5rem;
            background: linear-gradient(135deg, var(--navy) 0%, #162d4a 60%, #0d1f33 100%);
            text-align: center;
            overflow: hidden;
        }

        .page-hero::before {
            content: '';
            position: absolute;
            top: -30%; left: -10%;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(232,101,26,0.12), transparent 65%);
            pointer-events: none;
        }

        .page-hero::after {
            content: '';
            position: absolute;
            bottom: -20%; right: -5%;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(232,101,26,0.08), transparent 65%);
            pointer-events: none;
        }

        .page-hero-label {
            display: inline-block;
            background: rgba(232,101,26,0.2);
            color: var(--orange);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.35rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(232,101,26,0.35);
            margin-bottom: 1.25rem;
            position: relative;
        }

        .page-hero h1 {
            font-size: clamp(2rem, 5vw, 3.25rem);
            font-weight: 700;
            color: var(--white);
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
            position: relative;
        }

        .page-hero h1 span { color: #f0a070; }

        .page-hero p {
            font-size: 1.0625rem;
            color: rgba(255,255,255,0.75);
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.7;
            position: relative;
        }

        /* ── MAIN CONTENT ── */
        .contact-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 5rem 5%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: stretch;
        }

        /* ── LEFT COLUMN ── */
        .contact-left {}

        .col-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 0.75rem;
        }

        .col-title {
            font-size: clamp(1.5rem, 3vw, 2.25rem);
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
            line-height: 1.2;
            margin-bottom: 0.75rem;
        }

        .col-subtitle {
            font-size: 0.9375rem;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        /* ── MAP EMBED ── */
        .map-embed {
            width: 100%;
            height: 240px;
            border: none;
            border-radius: 1rem;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .map-embed iframe {
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }

        /* ── INFO CARDS ── */
        .info-cards {
            display: flex;
            flex-direction: column;
            gap: 0.875rem;
        }

        .info-card {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            transition: box-shadow 0.2s;
        }

        .info-card:hover {
            box-shadow: 0 4px 16px rgba(30,58,95,0.08);
        }

        .info-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            background: var(--navy);
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-icon svg {
            width: 19px;
            height: 19px;
            color: #fff;
        }

        .info-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: var(--muted);
            margin-bottom: 0.2rem;
        }

        .info-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--navy);
            line-height: 1.55;
        }

        /* ── RIGHT COLUMN — INQUIRY FORM ── */
        .inquiry-box {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 1rem;
            padding: 2.25rem;
            box-shadow: 0 4px 24px rgba(30,58,95,0.07);
        }

        .inquiry-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.4rem;
        }

        .inquiry-subtitle {
            font-size: 0.875rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 1.75rem;
        }

        .form-field {
            margin-bottom: 1.1rem;
        }

        .form-field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 0.35rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-field input,
        .form-field textarea {
            width: 100%;
            font-family: inherit;
            font-size: 0.9375rem;
            color: var(--text);
            background: var(--light);
            border: 1.5px solid var(--border);
            border-radius: 0.5rem;
            padding: 0.7rem 0.875rem;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-field textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-field input:focus,
        .form-field textarea:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(30,58,95,0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-submit {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.875rem 1.5rem;
            background: var(--navy);
            color: #fff;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-submit:hover {
            background: #162d4a;
            transform: translateY(-1px);
        }

        /* ── SUCCESS MODAL ── */
        .success-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 300;
            background: rgba(15,30,50,0.65);
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .success-modal.open { display: flex; }

        .modal-box {
            background: #fff;
            border-radius: 1.25rem;
            padding: 2.5rem 2rem;
            max-width: 380px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(15,30,50,0.25);
            animation: popUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes popUp {
            from { transform: scale(0.85); opacity: 0; }
            to   { transform: scale(1);    opacity: 1; }
        }

        .modal-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #dcfce7;
            border: 3px solid #86efac;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
        }

        .modal-icon svg { width: 28px; height: 28px; color: #16a34a; }

        .modal-box h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.5rem;
        }

        .modal-box p {
            font-size: 0.875rem;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .btn-modal-close {
            padding: 0.65rem 2rem;
            background: var(--navy);
            color: #fff;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-modal-close:hover { background: #162d4a; }

        /* ── FOOTER ── */
        footer { background: #0f1e30; padding: 4rem 5% 2rem; }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            padding-bottom: 3rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .footer-brand-name { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 0.75rem; letter-spacing: -0.02em; }
        .footer-brand-name span { color: #ea6c00; }
        .footer-desc { font-size: 0.875rem; color: rgba(255,255,255,0.55); line-height: 1.7; max-width: 260px; }

        .footer-col-title {
            font-size: 0.8125rem; font-weight: 700; color: #fff;
            text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 1.25rem;
        }

        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.625rem; padding: 0; margin: 0; }
        .footer-links a { font-size: 0.875rem; color: rgba(255,255,255,0.55); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: #ea6c00; }

        .footer-bottom { padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .footer-copy { font-size: 0.8rem; color: rgba(255,255,255,0.4); }
        .footer-location { font-size: 0.8rem; color: rgba(255,255,255,0.4); display: flex; align-items: center; gap: 0.4rem; }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .contact-page { grid-template-columns: 1fr; gap: 3rem; }
        }

        @media (max-width: 600px) {
            .form-row { grid-template-columns: 1fr; }
        }

        @media (max-width: 860px) {
            .footer-top { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 480px) {
            .footer-top { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <a href="{{ route('home') }}" class="nav-logo">Hako<span>Stay</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('rooms') }}">Rooms</a></li>
            <li><a href="{{ route('contact') }}" class="active">Contact</a></li>
        </ul>
        @include('partials.account-nav', ['loginClass' => 'btn-nav-login'])
    </nav>

    <!-- PAGE HERO -->
    <section class="page-hero">
        <div class="page-hero-label">Get In Touch</div>
        <h1>Contact <span>Us</span></h1>
        <p>Have a question before making a booking? Our team is ready to help. Reach out and we'll get back to you as soon as possible.</p>
    </section>

    <!-- MAIN CONTENT -->
    <div class="contact-page">

        <!-- LEFT: Location & Info -->
        <div class="contact-left">
            <div class="col-label">Find Us</div>
            <div class="col-title">Our Location</div>
            <p class="col-subtitle">Visit us at Hako Village or reach out through any of the channels below.</p>

            <!-- Map embed -->
            <div class="map-embed">
                <iframe
                    src="https://www.google.com/maps?q={{ urlencode('No. 48, Jalan Inderaputra, Johor Bahru City Centre, 80300 Johor Bahru, Johor, Malaysia') }}&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Hako Village location map"></iframe>
            </div>

            <!-- Contact info cards -->
            <div class="info-cards">
                <div class="info-card">
                    <div class="info-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="info-label">Address</div>
                        <div class="info-value">No. 48, Jalan Inderaputra<br>Johor Bahru City Centre, 80300<br>Johor Bahru, Johor, Malaysia</div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="info-label">Phone</div>
                        <div class="info-value">+6016-700 0998</div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value">reservation.jbcc@hakohotel.com</div>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="info-label">Front Desk</div>
                        <div class="info-value">24 / 7 — Always available</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: Inquiry Form -->
        <div class="inquiry-box">
            <div class="inquiry-title">Send an Inquiry</div>
            <p class="inquiry-subtitle">Have a question before making your booking? Fill in the form below and our team will respond as soon as possible.</p>

            <form id="inquiry-form" onsubmit="submitInquiry(event)">
                <div class="form-field">
                    <label for="i_name">Full Name</label>
                    <input type="text" id="i_name" placeholder="Your full name" required>
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="i_email">Email Address</label>
                        <input type="email" id="i_email" placeholder="you@example.com" required>
                    </div>
                    <div class="form-field">
                        <label for="i_phone">Phone Number</label>
                        <input type="tel" id="i_phone" placeholder="e.g. 012-3456789">
                    </div>
                </div>

                <div class="form-field">
                    <label for="i_message">Your Message</label>
                    <textarea id="i_message" rows="5" placeholder="What would you like to ask us?" required></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Send Message
                </button>
            </form>
        </div>
    </div>

    <!-- SUCCESS MODAL -->
    <div id="success-modal" class="success-modal" onclick="if(event.target===this)closeModal()">
        <div class="modal-box">
            <div class="modal-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3>Message Sent!</h3>
            <p>Thank you for reaching out. Our team will get back to you as soon as possible.</p>
            <button class="btn-modal-close" onclick="closeModal()">Close</button>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-top">
            <div>
                <div class="footer-brand-name">Hako<span>Stay</span></div>
                <p class="footer-desc">Hotel Reservation &amp; Room Booking Management System for Hako Village — Johor Bahru, Malaysia.</p>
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
                Johor Bahru, Malaysia
            </p>
        </div>
    </footer>

    <script>
        function submitInquiry(e) {
            e.preventDefault();
            document.getElementById('inquiry-form').reset();
            document.getElementById('success-modal').classList.add('open');
        }

        function closeModal() {
            document.getElementById('success-modal').classList.remove('open');
        }
    </script>

</body>
</html>
