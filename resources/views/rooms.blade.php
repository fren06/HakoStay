<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rooms & Suites — HakoStay</title>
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
            top: -30%;
            left: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(232,101,26,0.12), transparent 65%);
            pointer-events: none;
        }

        .page-hero::after {
            content: '';
            position: absolute;
            bottom: -20%;
            right: -5%;
            width: 400px;
            height: 400px;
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
        }

        .page-hero h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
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
            max-width: 560px;
            margin: 0 auto;
            line-height: 1.7;
            position: relative;
        }

        /* ── SEARCH BAR ── */
        .search-wrap {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 1.5rem 5%;
            box-shadow: 0 2px 12px rgba(30,58,95,0.06);
        }

        .search-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }

        .search-field {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .search-field label {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .search-field input,
        .search-field select {
            font-family: inherit;
            font-size: 0.9rem;
            color: var(--text);
            background: var(--light);
            border: 1.5px solid var(--border);
            border-radius: 0.5rem;
            padding: 0.6rem 0.875rem;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
            width: 100%;
        }

        .search-field input:focus,
        .search-field select:focus {
            border-color: var(--navy);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(30,58,95,0.1);
        }

        .btn-search {
            background: var(--orange);
            color: var(--white);
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            border-radius: 0.5rem;
            padding: 0.65rem 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(232,101,26,0.3);
            transition: background 0.15s, box-shadow 0.15s;
        }

        .btn-search:hover {
            background: #d45a15;
            box-shadow: 0 4px 14px rgba(232,101,26,0.4);
        }

        @media (max-width: 768px) {
            .search-inner {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .search-inner {
                grid-template-columns: 1fr;
            }
        }

        /* ── FILTER TABS ── */
        .filter-wrap {
            position: sticky;
            top: 72px;
            z-index: 50;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(30,58,95,0.06);
        }

        .filter-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 5%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            overflow-x: auto;
        }

        .filter-tab {
            flex-shrink: 0;
            padding: 1.1rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            color: var(--muted);
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            transition: color 0.2s, border-color 0.2s;
            white-space: nowrap;
        }

        .filter-tab:hover { color: var(--navy); }

        .filter-tab.active {
            color: var(--orange);
            border-bottom-color: var(--orange);
        }

        /* ── CATEGORY SECTION ── */
        .category-section {
            padding: 5rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .category-section + .category-section {
            padding-top: 0;
        }

        .category-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .category-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 0.6rem;
        }

        .category-label::before {
            content: '';
            display: inline-block;
            width: 24px;
            height: 2px;
            background: var(--orange);
            border-radius: 999px;
        }

        .category-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .category-desc {
            font-size: 0.9375rem;
            color: var(--muted);
            max-width: 480px;
            line-height: 1.6;
        }

        .category-count {
            flex-shrink: 0;
            padding: 0.4rem 1rem;
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 999px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--navy);
        }

        /* ── ROOM CARDS GRID ── */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.75rem;
        }

        @media (max-width: 1024px) {
            .rooms-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .rooms-grid { grid-template-columns: 1fr; }
        }

        /* ── ROOM CARD ── */
        .room-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 1rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .room-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(30,58,95,0.13);
        }

        .room-img-wrap {
            position: relative;
            overflow: hidden;
            height: 220px;
        }

        .room-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s;
        }

        .room-card:hover .room-img-wrap img { transform: scale(1.05); }

        .room-badge {
            position: absolute;
            top: 0.875rem;
            left: 0.875rem;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .badge-hotel   { background: #dbeafe; color: #1d4ed8; }
        .badge-apartment { background: #d1fae5; color: #065f46; }
        .badge-apatel  { background: #fef3c7; color: #92400e; }

        .room-size {
            position: absolute;
            bottom: 0.875rem;
            right: 0.875rem;
            background: rgba(0,0,0,0.55);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            border-radius: 0.375rem;
            backdrop-filter: blur(4px);
        }

        .room-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .room-name {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .room-desc {
            font-size: 0.875rem;
            color: var(--muted);
            line-height: 1.65;
            margin-bottom: 1.1rem;
        }

        /* ── Amenity tags ── */
        .amenity-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-bottom: 1.25rem;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--navy);
            background: var(--light);
            border: 1px solid var(--border);
            padding: 0.25rem 0.6rem;
            border-radius: 0.375rem;
        }

        /* ── Card footer ── */
        .room-footer {
            margin-top: auto;
            padding-top: 1.1rem;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .room-price {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1;
        }

        .room-price span {
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--muted);
        }

        .room-capacity {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.8125rem;
            color: var(--muted);
            font-weight: 500;
        }

        .btn-book {
            display: inline-block;
            width: 100%;
            margin-top: 1rem;
            padding: 0.7rem 1rem;
            background: var(--navy);
            color: var(--white);
            text-align: center;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            border-radius: 0.5rem;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-book:hover {
            background: #162d4a;
            transform: translateY(-1px);
        }

        /* ── CATEGORY DIVIDER ── */
        .category-divider {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 5%;
        }

        .category-divider hr {
            border: none;
            border-top: 1px solid var(--border);
        }

        /* ── FOOTER ── */
        footer { background: #0f1e30; padding: 4rem 5% 2rem; color: inherit; text-align: left; }

        .footer-top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            padding-bottom: 3rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .footer-brand-name { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 0.75rem; }
        .footer-brand-name span { color: var(--orange); }

        .footer-desc { font-size: 0.875rem; color: rgba(255,255,255,0.55); line-height: 1.7; max-width: 260px; }

        .footer-col-title {
            font-size: 0.8125rem; font-weight: 700; color: #fff;
            text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 1.25rem;
        }

        .footer-links { list-style: none; display: flex; flex-direction: column; gap: 0.625rem; margin: 0; padding: 0; }

        .footer-links a { font-size: 0.875rem; color: rgba(255,255,255,0.55); text-decoration: none; transition: color 0.2s; }
        .footer-links a:hover { color: var(--orange); }

        .footer-bottom { padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; }

        .footer-copy { font-size: 0.8rem; color: rgba(255,255,255,0.4); }

        .footer-location { font-size: 0.8rem; color: rgba(255,255,255,0.4); display: flex; align-items: center; gap: 0.4rem; }


        /* ── VIEW PHOTOS BUTTON (on card image) ── */
        .btn-view-photos {
            position: absolute;
            bottom: 0.75rem;
            left: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.75rem;
            background: rgba(0,0,0,0.58);
            color: #fff;
            border: none;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            backdrop-filter: blur(6px);
            transition: background 0.15s;
            z-index: 2;
        }

        .btn-view-photos:hover { background: rgba(232,101,26,0.85); }

        /* ── LIGHTBOX ── */
        .lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 500;
            background: rgba(0,0,0,0.9);
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .lightbox.open { display: flex; }

        .lb-box {
            background: #111827;
            border-radius: 1rem;
            overflow: hidden;
            width: 100%;
            max-width: 860px;
            box-shadow: 0 32px 80px rgba(0,0,0,0.7);
        }

        .lb-header {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            gap: 0.75rem;
        }

        .lb-room-name {
            font-size: 0.9375rem;
            font-weight: 600;
            color: #fff;
            flex: 1;
        }

        .lb-counter {
            font-size: 0.8125rem;
            color: rgba(255,255,255,0.45);
            font-weight: 500;
        }

        .lb-close-btn {
            background: rgba(255,255,255,0.08);
            border: none;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            width: 32px;
            height: 32px;
            border-radius: 0.375rem;
            font-size: 1.125rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s, color 0.15s;
        }

        .lb-close-btn:hover { background: rgba(255,255,255,0.15); color: #fff; }

        .lb-main {
            position: relative;
            background: #000;
            line-height: 0;
        }

        .lb-main img {
            width: 100%;
            height: 460px;
            object-fit: cover;
            display: block;
        }

        .lb-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.48);
            border: none;
            color: #fff;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
            transition: background 0.15s;
            z-index: 2;
        }

        .lb-arrow:hover { background: rgba(232,101,26,0.75); }
        .lb-prev { left: 0.875rem; }
        .lb-next { right: 0.875rem; }

        .lb-thumbs {
            display: flex;
            gap: 0.5rem;
            padding: 0.875rem 1.25rem;
            background: #0d1117;
        }

        .lb-thumb {
            flex: 1;
            height: 70px;
            border-radius: 0.5rem;
            overflow: hidden;
            cursor: pointer;
            border: 2.5px solid transparent;
            transition: border-color 0.15s;
        }

        .lb-thumb.active { border-color: var(--orange); }

        .lb-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            opacity: 0.5;
            transition: opacity 0.15s;
        }

        .lb-thumb.active img,
        .lb-thumb:hover img { opacity: 1; }

        /* ── Availability bar ── */
        .room-avail {
            display: flex; align-items: center; gap: 0.45rem;
            margin: 0.6rem 0 0.4rem;
            font-size: 0.78rem; font-weight: 600;
        }
        .avail-dot {
            width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
        }
        .avail-ok   .avail-dot { background: #16a34a; }
        .avail-low  .avail-dot { background: #d97706; }
        .avail-none .avail-dot { background: #dc2626; }
        .avail-ok   .avail-text { color: #15803d; }
        .avail-low  .avail-text { color: #b45309; }
        .avail-none .avail-text { color: #b91c1c; }
        .avail-badge {
            margin-left: 0.25rem; font-size: 0.68rem; font-weight: 700;
            padding: 0.1rem 0.45rem; border-radius: 999px;
            background: #fef3c7; color: #92400e; border: 1px solid #fbbf24;
        }
        .avail-loading .avail-dot { background: #cbd5e1; }
        .avail-loading .avail-text { color: #94a3b8; }

        .btn-book.btn-fully-booked {
            background: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
            pointer-events: none;
            transform: none !important;
            box-shadow: none;
        }

        /* ════════════════════════════════
           ROOM FINDER — floating tab + side panel
        ════════════════════════════════ */
        .finder-tab {
            position: fixed;
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            z-index: 150;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(160deg, var(--orange), #d45a14);
            color: var(--white);
            border: none;
            border-radius: 0.9rem 0 0 0.9rem;
            padding: 1.25rem 0.7rem;
            cursor: pointer;
            box-shadow: -4px 4px 18px rgba(232,101,26,0.4);
            transition: padding 0.2s, box-shadow 0.2s, right 0.3s;
        }

        .finder-tab:hover {
            padding-right: 1rem;
            box-shadow: -6px 6px 22px rgba(232,101,26,0.5);
        }

        .finder-tab.is-hidden { right: -100px; }

        .finder-tab svg { width: 22px; height: 22px; flex-shrink: 0; }

        .finder-tab-label {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            transform: rotate(180deg);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1.3;
            white-space: nowrap;
        }

        .finder-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(13,31,51,0.45);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            z-index: 200;
        }

        .finder-backdrop.open { opacity: 1; pointer-events: auto; }

        .finder-panel {
            position: fixed;
            top: 0;
            right: -440px;
            width: 420px;
            max-width: 92vw;
            height: 100vh;
            background: var(--white);
            box-shadow: -10px 0 40px rgba(13,31,51,0.25);
            z-index: 201;
            display: flex;
            flex-direction: column;
            transition: right 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .finder-panel.open { right: 0; }

        .finder-head {
            background: linear-gradient(135deg, var(--navy), #162d4a);
            color: var(--white);
            padding: 1.5rem 1.5rem 1.25rem;
            position: relative;
            flex-shrink: 0;
        }

        .finder-head-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 0.2rem;
        }

        .finder-head-sub {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.7);
        }

        .finder-close {
            position: absolute;
            top: 1.1rem; right: 1.1rem;
            width: 30px; height: 30px;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            border: none;
            color: var(--white);
            font-size: 1rem;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.15s;
        }

        .finder-close:hover { background: rgba(255,255,255,0.22); }

        .finder-dots {
            display: flex;
            gap: 0.4rem;
            margin-top: 1rem;
        }

        .finder-dot {
            flex: 1;
            height: 4px;
            border-radius: 999px;
            background: rgba(255,255,255,0.2);
            transition: background 0.2s;
        }

        .finder-dot.is-done { background: var(--orange); }

        .finder-body {
            flex: 1;
            overflow-y: auto;
            padding: 1.75rem 1.5rem 2rem;
        }

        .finder-back {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            background: none;
            border: none;
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 1rem;
            padding: 0;
        }

        .finder-back:hover { color: var(--navy); }
        .finder-back svg { width: 14px; height: 14px; }

        .finder-q-num {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--orange);
            margin-bottom: 0.4rem;
        }

        .finder-q-text {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.35;
            margin-bottom: 1.4rem;
        }

        .finder-options {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .finder-opt {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            background: var(--light);
            border: 1.5px solid var(--border);
            border-radius: 0.75rem;
            padding: 0.9rem 1.1rem;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            text-align: left;
            transition: border-color 0.15s, background 0.15s, transform 0.1s;
        }

        .finder-opt:hover {
            border-color: var(--orange);
            background: #fff4ec;
            transform: translateX(2px);
        }

        .finder-opt svg { width: 16px; height: 16px; color: var(--orange); flex-shrink: 0; opacity: 0; transition: opacity 0.15s; }
        .finder-opt:hover svg { opacity: 1; }

        /* ── Results view ── */
        .finder-results-head {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.3rem;
        }

        .finder-results-sub {
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 1.4rem;
        }

        .finder-result-list {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
        }

        .finder-result-card {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 0.85rem;
            padding: 0.7rem;
            cursor: pointer;
            text-align: left;
            width: 100%;
            transition: border-color 0.15s, box-shadow 0.15s, transform 0.1s;
        }

        .finder-result-card:hover {
            border-color: var(--orange);
            box-shadow: 0 6px 18px rgba(232,101,26,0.15);
            transform: translateY(-1px);
        }

        .finder-result-card.is-top { border-color: var(--orange); background: #fff8f3; }

        .frc-img {
            width: 84px; height: 64px;
            border-radius: 0.6rem;
            object-fit: cover;
            flex-shrink: 0;
        }

        .frc-info { flex: 1; min-width: 0; }

        .frc-badge {
            display: inline-block;
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--orange);
            background: #fff4ec;
            padding: 0.12rem 0.45rem;
            border-radius: 999px;
            margin-bottom: 0.25rem;
        }

        .frc-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--navy);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .frc-price {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 0.15rem;
        }

        .frc-price strong { color: var(--orange); font-weight: 700; }

        .frc-arrow { width: 16px; height: 16px; color: var(--muted); flex-shrink: 0; }

        .finder-restart {
            width: 100%;
            margin-top: 1.5rem;
            padding: 0.8rem;
            background: none;
            border: 1.5px solid var(--border);
            border-radius: 0.7rem;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: border-color 0.15s, color 0.15s;
        }

        .finder-restart:hover { border-color: var(--navy); color: var(--navy); }

        @keyframes cardPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(232,101,26,0); }
            30% { box-shadow: 0 0 0 6px rgba(232,101,26,0.25); }
        }

        .room-card.finder-highlight {
            animation: cardPulse 1s ease-out 2;
            border-color: var(--orange);
        }

        @media (max-width: 640px) {
            .finder-panel { width: 100%; max-width: 100%; right: -100%; }
            .finder-tab-label { font-size: 0.72rem; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav>
        <a href="{{ route('home') }}" class="nav-logo">Hako<span>Stay</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('rooms') }}" class="active">Rooms</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
        @include('partials.account-nav', ['loginClass' => 'btn-nav-login'])
    </nav>

    <!-- PAGE HERO -->
    <section class="page-hero">
        <h1>Our Rooms &amp; <span>Suites</span></h1>
        <p>From cozy hotel rooms to premium Apatel suites — find the perfect space for every stay, occasion, and budget.</p>
    </section>

    <!-- SEARCH BAR -->
    <div class="search-wrap">
        <div class="search-inner">
            <div class="search-field">
                <label for="checkin">Check-In Date</label>
                <input type="date" id="checkin" name="checkin"
                    value="{{ request('checkin', date('Y-m-d')) }}"
                    min="{{ date('Y-m-d') }}">
            </div>
            <div class="search-field">
                <label for="checkout">Check-Out Date</label>
                <input type="date" id="checkout" name="checkout"
                    value="{{ request('checkout', date('Y-m-d', strtotime('+1 day'))) }}"
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}">
            </div>
            <div class="search-field">
                <label for="room_type">Room Type</label>
                <select id="room_type" name="room_type">
                    <option value="">All Types</option>
                    <option value="hotel">Hotel Room</option>
                    <option value="apartment">Apartment</option>
                    <option value="apatel">Apatel</option>
                </select>
            </div>
            <button type="button" class="btn-search" onclick="filterRooms()">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
                </svg>
                Search
            </button>
        </div>
    </div>

    <!-- FILTER TABS -->
    <div class="filter-wrap">
        <div class="filter-inner">
            <button class="filter-tab active" onclick="scrollToSection('block-hotel', this)">Hotel Room</button>
            <button class="filter-tab" onclick="scrollToSection('block-apartment', this)">Apartment</button>
            <button class="filter-tab" onclick="scrollToSection('block-apatel', this)">Apatel</button>
        </div>
    </div>

    <!-- ══════════════════════════════════════════
         HOTEL ROOM CATEGORY
    ══════════════════════════════════════════ -->
    <div class="category-block" id="block-hotel" data-type="hotel">
        <div class="category-section">
            <div class="category-header">
                <div>
                    <div class="category-label">Hotel Room</div>
                    <div class="category-title">Classic Hotel Experience</div>
                    <p class="category-desc">Traditional hotel comfort with premium furnishings, daily housekeeping, and all the essentials for a relaxing stay.</p>
                </div>
                <span class="category-count">3 room types</span>
            </div>

            <div class="rooms-grid">

                <!-- Hotel Room 1 -->
                <div class="room-card" id="card-standard-queen" data-avail-type="Queen Room">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/hotel1(a).jpg') }}" alt="Queen Room">
                        <span class="room-badge badge-hotel">Hotel Room</span>
                        <span class="room-size">35 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('standard-queen')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Queen Room</div>
                        <p class="room-desc">A comfortable room featuring a plush queen-size bed, ideal for solo travellers or couples. Enjoy a modern en-suite bathroom, high-speed WiFi, and a Smart TV in a relaxing, well-appointed space.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">📺 Smart TV</span>
                            <span class="tag">❄️ Air Conditioning</span>
                            <span class="tag">🚿 En-suite Bath</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 220 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 2 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=standard-queen" class="btn-book">Book Now</a>
                    </div>
                </div>

                <!-- Hotel Room 2 -->
                <div class="room-card" id="card-superior-king" data-avail-type="Deluxe Twin Room">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/hotel2(a).jpg') }}" alt="Deluxe Twin Room">
                        <span class="room-badge badge-hotel">Hotel Room</span>
                        <span class="room-size">33 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('superior-king')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Deluxe Twin Room</div>
                        <p class="room-desc">Featuring two comfortable single beds, this room is perfect for friends or colleagues travelling together. Enjoy a private en-suite bathroom, high-speed WiFi, and a cosy balcony view.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">📺 Smart TV</span>
                            <span class="tag">❄️ Air Conditioning</span>
                            <span class="tag">🚿 En-suite Bath</span>
                            <span class="tag">🌅 Balcony</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 200 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 2 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=superior-king" class="btn-book">Book Now</a>
                    </div>
                </div>

                <!-- Hotel Room 3 -->
                <div class="room-card" id="card-deluxe-twin" data-avail-type="Deluxe King Room">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/hotel3(a).jpg') }}" alt="Deluxe King Room">
                        <span class="room-badge badge-hotel">Hotel Room</span>
                        <span class="room-size">40 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('deluxe-twin')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Deluxe King Room</div>
                        <p class="room-desc">Indulge in our spacious Deluxe King Room featuring a plush king-size bed, premium linens, and a deep-soak bathtub. The perfect choice for couples seeking extra comfort and refined style.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">📺 Smart TV</span>
                            <span class="tag">❄️ Air Conditioning</span>
                            <span class="tag">🛁 Bathtub</span>
                            <span class="tag">🍸 Mini Bar</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 260 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 2 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=deluxe-twin" class="btn-book">Book Now</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="category-divider" id="divider-apartment" data-divider><hr></div>

    <!-- ══════════════════════════════════════════
         APARTMENT CATEGORY
    ══════════════════════════════════════════ -->
    <div class="category-block" id="block-apartment" data-type="apartment">
        <div class="category-section">
            <div class="category-header">
                <div>
                    <div class="category-label">Apartment</div>
                    <div class="category-title">Home Away From Home</div>
                    <p class="category-desc">Fully equipped living spaces with separate rooms, full kitchens, and the freedom to live life at your own pace during longer stays.</p>
                </div>
                <span class="category-count">3 room types</span>
            </div>

            <div class="rooms-grid">

                <!-- Apartment 1 -->
                <div class="room-card" id="card-studio-apt" data-avail-type="Studio Apartment">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/apart1(a).png') }}" alt="Studio Apartment">
                        <span class="room-badge badge-apartment">Apartment</span>
                        <span class="room-size">50 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('studio-apt')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Studio Apartment</div>
                        <p class="room-desc">A smart open-plan studio with a kitchenette and comfortable living area. The perfect base for extended stays without sacrificing style.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">🍳 Kitchenette</span>
                            <span class="tag">🛋️ Living Area</span>
                            <span class="tag">👕 Washing Machine</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 200 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 3 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=studio-apt" class="btn-book">Book Now</a>
                    </div>
                </div>

                <!-- Apartment 2 -->
                <div class="room-card" id="card-onebr-apt" data-avail-type="Master Bedroom Apartment">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/apart2(a).png') }}" alt="Master Bedroom Apartment">
                        <span class="room-badge badge-apartment">Apartment</span>
                        <span class="room-size">60 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('onebr-apt')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Master Bedroom Apartment</div>
                        <p class="room-desc">A separate bedroom and spacious living room with a full kitchen and dining area. Comfortable and private for couples and small families.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">🍳 Full Kitchen</span>
                            <span class="tag">🍽️ Dining Area</span>
                            <span class="tag">👕 Washing Machine</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 300 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 4 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=onebr-apt" class="btn-book">Book Now</a>
                    </div>
                </div>

                <!-- Apartment 3 -->
                <div class="room-card" id="card-twobr-apt" data-avail-type="Two Bed Apartment">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/apart3(a).png') }}" alt="Two Bed Apartment">
                        <span class="room-badge badge-apartment">Apartment</span>
                        <span class="room-size">57 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('twobr-apt')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Two Bed Apartment</div>
                        <p class="room-desc">Two fully furnished bedrooms ideal for families or groups. Enjoy a generous living space, full kitchen, two bathrooms, and a private balcony.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">🍳 Full Kitchen</span>
                            <span class="tag">🚿 2 Bathrooms</span>
                            <span class="tag">🌅 Balcony</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 210 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 5 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=twobr-apt" class="btn-book">Book Now</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="category-divider" id="divider-apatel" data-divider><hr></div>

    <!-- ══════════════════════════════════════════
         APATEL CATEGORY
    ══════════════════════════════════════════ -->
    <div class="category-block" id="block-apatel" data-type="apatel">
        <div class="category-section">
            <div class="category-header">
                <div>
                    <div class="category-label">Apatel</div>
                    <div class="category-title">The Best of Both Worlds</div>
                    <p class="category-desc">The Apatel combines hotel-grade services with apartment-style living — premium furnishing, full kitchens, and dedicated concierge support.</p>
                </div>
                <span class="category-count">3 room types</span>
            </div>

            <div class="rooms-grid">

                <!-- Apatel 1 -->
                <div class="room-card" id="card-exec-apatel" data-avail-type="Executive Apatel">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/apatel1(a).png') }}" alt="Executive Apatel">
                        <span class="room-badge badge-apatel">Apatel</span>
                        <span class="room-size">50 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('exec-apatel')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Executive Apatel</div>
                        <p class="room-desc">Premium hotel amenities in a spacious apartment setting. Enjoy a kitchenette, hotel-grade linens, and dedicated concierge service throughout your stay.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">🍳 Kitchenette</span>
                            <span class="tag">📺 Smart TV</span>
                            <span class="tag">🛎️ Concierge</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 300 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 4 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=exec-apatel" class="btn-book">Book Now</a>
                    </div>
                </div>

                <!-- Apatel 2 -->
                <div class="room-card" id="card-premium-apatel" data-avail-type="Premium Apatel">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/apatel2(a).png') }}" alt="Premium Apatel">
                        <span class="room-badge badge-apatel">Apatel</span>
                        <span class="room-size">60 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('premium-apatel')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Premium Apatel</div>
                        <p class="room-desc">Two bedrooms and a full kitchen paired with daily housekeeping and hotel amenities. Designed for families and groups who refuse to compromise on comfort.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">🍳 Full Kitchen</span>
                            <span class="tag">🛏️ 2 Bedrooms</span>
                            <span class="tag">🧹 Daily Housekeeping</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 360 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 6 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=premium-apatel" class="btn-book">Book Now</a>
                    </div>
                </div>

                <!-- Apatel 3 -->
                <div class="room-card" id="card-penthouse" data-avail-type="Luxury Apatel">
                    <div class="room-img-wrap">
                        <img src="{{ asset('images/apatel3(a).png') }}" alt="Luxury Apatel">
                        <span class="room-badge badge-apatel">Apatel</span>
                        <span class="room-size">60 m²</span>
                        <button class="btn-view-photos" onclick="openGallery('penthouse')">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            View Photos
                        </button>
                    </div>
                    <div class="room-body">
                        <div class="room-name">Luxury Apatel</div>
                        <p class="room-desc">Our crown jewel — a top-floor penthouse with panoramic Educity views, three bedrooms, a private terrace, and dedicated butler service.</p>
                        <div class="amenity-tags">
                            <span class="tag">📶 Free WiFi</span>
                            <span class="tag">🍳 Full Kitchen</span>
                            <span class="tag">🛏️ 3 Bedrooms</span>
                            <span class="tag">🌇 Private Terrace</span>
                            <span class="tag">🤵 Butler Service</span>
                        </div>
                        <div class="room-footer">
                            <div>
                                <div class="room-price">RM 400 <span>/ night</span></div>
                                <div class="room-capacity" style="margin-top:0.3rem;">
                                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    Up to 8 guests
                                </div>
                            </div>
                        </div>
                        <div class="room-avail avail-loading">
                            <span class="avail-dot"></span>
                            <span class="avail-text">Checking availability…</span>
                        </div>
                        <a href="{{ route('booking') }}?room=penthouse" class="btn-book">Book Now</a>
                    </div>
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

    <!-- LIGHTBOX MODAL -->
    <div id="lightbox" class="lightbox" onclick="closeLightbox(event)">
        <div class="lb-box" onclick="event.stopPropagation()">
            <div class="lb-header">
                <span class="lb-room-name" id="lb-room-name"></span>
                <span class="lb-counter" id="lb-counter"></span>
                <button class="lb-close-btn" onclick="closeLightbox()">✕</button>
            </div>
            <div class="lb-main">
                <button class="lb-arrow lb-prev" onclick="changePhoto(-1)">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <img id="lb-img" src="" alt="">
                <button class="lb-arrow lb-next" onclick="changePhoto(1)">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
            <div class="lb-thumbs" id="lb-thumbs"></div>
        </div>
    </div>

    <!-- ROOM FINDER: floating tab -->
    <button class="finder-tab" id="finderTab" onclick="openFinder()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9.09 9a3 3 0 015.83 1c0 2-3 2-3 5"/><circle cx="12" cy="17.5" r="0.5" fill="currentColor"/><circle cx="12" cy="12" r="10"/>
        </svg>
        <span class="finder-tab-label">Don't know what room to pick? Click me</span>
    </button>

    <!-- ROOM FINDER: backdrop + panel -->
    <div class="finder-backdrop" id="finderBackdrop" onclick="closeFinder()"></div>
    <aside class="finder-panel" id="finderPanel">
        <div class="finder-head">
            <button class="finder-close" onclick="closeFinder()">✕</button>
            <div class="finder-head-title">Help Me Find a Room</div>
            <div class="finder-head-sub">Answer 5 quick questions and we'll suggest the best fit.</div>
            <div class="finder-dots" id="finderDots"></div>
        </div>
        <div class="finder-body" id="finderBody"></div>
    </aside>

    <script>
        /* ── Date sync ── */
        const checkin  = document.getElementById('checkin');
        const checkout = document.getElementById('checkout');
        checkin.addEventListener('change', () => {
            const next = new Date(checkin.value);
            next.setDate(next.getDate() + 1);
            const iso = next.toISOString().split('T')[0];
            checkout.min = iso;
            if (checkout.value <= checkin.value) checkout.value = iso;
            updateBookLinks();
        });
        checkout.addEventListener('change', updateBookLinks);

        /* ── Inject selected dates into every "Book Now" link ── */
        function updateBookLinks() {
            const ci = checkin.value;
            const co = checkout.value;
            if (!ci || !co) return;
            document.querySelectorAll('.btn-book').forEach(function(btn) {
                // First time: save the original room-only href so we can rebuild cleanly
                if (!btn.dataset.baseHref) {
                    var h = btn.getAttribute('href') || btn.dataset.href || '';
                    if (!h || h === '#') return;
                    try {
                        var u = new URL(h, window.location.origin);
                        u.searchParams.delete('checkin');
                        u.searchParams.delete('checkout');
                        btn.dataset.baseHref = u.pathname + u.search;
                    } catch(e) { btn.dataset.baseHref = h; }
                }
                var newHref = btn.dataset.baseHref + '&checkin=' + ci + '&checkout=' + co;
                if (btn.classList.contains('btn-fully-booked')) {
                    btn.dataset.href = newHref; // update the saved href for when availability restores it
                } else {
                    btn.setAttribute('href', newHref);
                    btn.dataset.href = newHref; // pre-save so renderAvail can restore it correctly
                }
            });
        }
        updateBookLinks();

        /* ── Room type filter ── */
        function applyTypeFilter(type) {
            const blocks   = document.querySelectorAll('.category-block');
            const dividers = document.querySelectorAll('[data-divider]');

            if (!type) {
                // Show everything
                blocks.forEach(b => b.style.display = '');
                dividers.forEach(d => d.style.display = '');
            } else {
                // Show only matching block, hide dividers
                blocks.forEach(b => {
                    b.style.display = b.dataset.type === type ? '' : 'none';
                });
                dividers.forEach(d => d.style.display = 'none');
            }
        }

        function filterRooms() {
            const type = document.getElementById('room_type').value;
            applyTypeFilter(type);

            // Sync the active tab to the selected type
            const tabMap = { hotel: 'block-hotel', apartment: 'block-apartment', apatel: 'block-apatel' };
            if (type && tabMap[type]) {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                const tabIndex = Object.keys(tabMap).indexOf(type);
                document.querySelectorAll('.filter-tab')[tabIndex].classList.add('active');
                const el = document.getElementById(tabMap[type]);
                const offset = el.getBoundingClientRect().top + window.scrollY - 140;
                window.scrollTo({ top: offset, behavior: 'smooth' });
            }
        }

        /* ── Category scroll nav (tab click: show all, then scroll) ── */
        function scrollToSection(id, btn) {
            // Reset type filter to show all categories
            document.getElementById('room_type').value = '';
            applyTypeFilter('');

            document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            const el = document.getElementById(id);
            const offset = el.getBoundingClientRect().top + window.scrollY - 140;
            window.scrollTo({ top: offset, behavior: 'smooth' });
        }

        /* ── Photo gallery data (3 photos per room) ── */
        const galleries = {
            'standard-queen': {
                name: 'Standard Queen Room',
                photos: [
                    '{!! asset("images/hotel1(a).jpg") !!}',
                    '{!! asset("images/hotel1&2(b).jpg") !!}'
                ]
            },
            'superior-king': {
                name: 'Superior King Room',
                photos: [
                    '{!! asset("images/hotel2(a).jpg") !!}',
                    '{!! asset("images/hotel1&2(b).jpg") !!}'
                ]
            },
            'deluxe-twin': {
                name: 'Deluxe Twin Room',
                photos: [
                    '{!! asset("images/hotel3(a).jpg") !!}',
                    '{!! asset("images/hotel3(b).jpg") !!}'
                ]
            },
            'studio-apt': {
                name: 'Studio Apartment',
                photos: [
                    '{!! asset("images/apart1(a).png") !!}',
                    '{!! asset("images/apart1&2(b).png") !!}',
                    '{!! asset("images/apart1&2(c).png") !!}'
                ]
            },
            'onebr-apt': {
                name: 'Master Bedroom Apartment',
                photos: [
                    '{!! asset("images/apart2(a).png") !!}',
                    '{!! asset("images/apart1&2(b).png") !!}',
                    '{!! asset("images/apart1&2(c).png") !!}'
                ]
            },
            'twobr-apt': {
                name: 'Two Bed Apartment',
                photos: [
                    '{!! asset("images/apart3(a).png") !!}',
                    '{!! asset("images/apart1&2(b).png") !!}',
                    '{!! asset("images/apart1&2(c).png") !!}'
                ]
            },
            'exec-apatel': {
                name: 'Executive Apatel',
                photos: [
                    '{!! asset("images/apatel1(a).png") !!}',
                    '{!! asset("images/apatel1(b).png") !!}',
                    '{!! asset("images/apatel1(c).png") !!}'
                ]
            },
            'premium-apatel': {
                name: 'Premium Apatel Suite',
                photos: [
                    '{!! asset("images/apatel2(a).png") !!}',
                    '{!! asset("images/apatel1(b).png") !!}',
                    '{!! asset("images/apatel1(c).png") !!}'
                ]
            },
            'penthouse': {
                name: 'Luxury Apatel Penthouse',
                photos: [
                    '{!! asset("images/apatel3(a).png") !!}',
                    '{!! asset("images/apatel3(b).png") !!}',
                    '{!! asset("images/apatel3(c).png") !!}'
                ]
            }
        };

        let currentGallery = null;
        let currentIndex   = 0;

        function openGallery(key) {
            currentGallery = galleries[key];
            currentIndex   = 0;
            document.getElementById('lb-room-name').textContent = currentGallery.name;
            renderThumbs();
            updateMain();
            document.getElementById('lightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(e) {
            if (!e || e.target === document.getElementById('lightbox')) {
                document.getElementById('lightbox').classList.remove('open');
                document.body.style.overflow = '';
            }
        }

        function changePhoto(dir) {
            currentIndex = (currentIndex + dir + currentGallery.photos.length) % currentGallery.photos.length;
            updateMain();
        }

        function goToPhoto(idx) {
            currentIndex = idx;
            updateMain();
        }

        function updateMain() {
            document.getElementById('lb-img').src = currentGallery.photos[currentIndex];
            document.getElementById('lb-counter').textContent = (currentIndex + 1) + ' / ' + currentGallery.photos.length;
            document.querySelectorAll('.lb-thumb').forEach((t, i) => t.classList.toggle('active', i === currentIndex));
        }

        function renderThumbs() {
            const wrap = document.getElementById('lb-thumbs');
            wrap.innerHTML = currentGallery.photos.map((url, i) =>
                `<div class="lb-thumb${i === 0 ? ' active' : ''}" onclick="goToPhoto(${i})">
                    <img src="${url}" alt="Photo ${i + 1}">
                </div>`
            ).join('');
        }

        document.addEventListener('keydown', e => {
            if (!document.getElementById('lightbox').classList.contains('open')) return;
            if (e.key === 'Escape')      closeLightbox();
            if (e.key === 'ArrowLeft')   changePhoto(-1);
            if (e.key === 'ArrowRight')  changePhoto(1);
        });

        /* ── Live availability fetch ── */
        function renderAvail(bar, available, total) {
            const dot  = bar.querySelector('.avail-dot');
            const text = bar.querySelector('.avail-text');
            bar.classList.remove('avail-loading', 'avail-ok', 'avail-low', 'avail-none');

            const existing = bar.querySelector('.avail-badge');
            if (existing) existing.remove();

            const card = bar.closest('.room-card');
            const btn  = card ? card.querySelector('.btn-book') : null;

            if (available === 0) {
                bar.classList.add('avail-none');
                text.textContent = 'Fully booked';
                if (btn) {
                    btn.dataset.href = btn.getAttribute('href') || '';
                    btn.removeAttribute('href');
                    btn.classList.add('btn-fully-booked');
                    btn.textContent = 'Fully Booked';
                    btn.setAttribute('aria-disabled', 'true');
                }
            } else {
                if (btn && btn.classList.contains('btn-fully-booked')) {
                    btn.setAttribute('href', btn.dataset.href || '#');
                    btn.classList.remove('btn-fully-booked');
                    btn.textContent = 'Book Now';
                    btn.removeAttribute('aria-disabled');
                }
                if (available <= 2) {
                    bar.classList.add('avail-low');
                    text.textContent = available === 1 ? 'Only 1 room left!' : 'Only 2 rooms left!';
                    const badge = document.createElement('span');
                    badge.className = 'avail-badge';
                    badge.textContent = 'Limited';
                    bar.appendChild(badge);
                } else {
                    bar.classList.add('avail-ok');
                    text.textContent = available + ' of ' + total + ' rooms available';
                }
            }
        }

        fetch('/rooms/availability')
            .then(r => r.json())
            .then(data => {
                document.querySelectorAll('.room-card[data-avail-type]').forEach(card => {
                    const type = card.dataset.availType;
                    const bar  = card.querySelector('.room-avail');
                    if (!bar || !data[type]) return;
                    renderAvail(bar, data[type].available, data[type].total);
                });
            })
            .catch(() => {
                document.querySelectorAll('.room-avail').forEach(bar => {
                    bar.classList.remove('avail-loading');
                    bar.querySelector('.avail-text').textContent = '';
                });
            });

        /* ════════════════════════════════
           ROOM FINDER — quiz + recommendations
        ════════════════════════════════ */
        const FINDER_ROOMS = [
            { key: 'standard-queen', name: 'Queen Room',                typeKey: 'hotel',     block: 'block-hotel',     price: 220, capacity: 2, hasKitchen: false, img: '{{ asset("images/hotel1(a).jpg") }}' },
            { key: 'superior-king',  name: 'Deluxe Twin Room',          typeKey: 'hotel',     block: 'block-hotel',     price: 200, capacity: 2, hasKitchen: false, img: '{{ asset("images/hotel2(a).jpg") }}' },
            { key: 'deluxe-twin',    name: 'Deluxe King Room',          typeKey: 'hotel',     block: 'block-hotel',     price: 260, capacity: 2, hasKitchen: false, img: '{{ asset("images/hotel3(a).jpg") }}' },
            { key: 'studio-apt',     name: 'Studio Apartment',          typeKey: 'apartment', block: 'block-apartment', price: 200, capacity: 3, hasKitchen: true,  img: '{{ asset("images/apart1(a).png") }}' },
            { key: 'onebr-apt',      name: 'Master Bedroom Apartment',  typeKey: 'apartment', block: 'block-apartment', price: 300, capacity: 4, hasKitchen: true,  img: '{{ asset("images/apart2(a).png") }}' },
            { key: 'twobr-apt',      name: 'Two Bed Apartment',         typeKey: 'apartment', block: 'block-apartment', price: 210, capacity: 5, hasKitchen: true,  img: '{{ asset("images/apart3(a).png") }}' },
            { key: 'exec-apatel',    name: 'Executive Apatel',          typeKey: 'apatel',    block: 'block-apatel',    price: 300, capacity: 4, hasKitchen: true,  img: '{{ asset("images/apatel1(a).png") }}' },
            { key: 'premium-apatel', name: 'Premium Apatel Suite',      typeKey: 'apatel',    block: 'block-apatel',    price: 360, capacity: 6, hasKitchen: true,  img: '{{ asset("images/apatel2(a).png") }}' },
            { key: 'penthouse',      name: 'Luxury Apatel Penthouse',   typeKey: 'apatel',    block: 'block-apatel',    price: 400, capacity: 8, hasKitchen: true,  img: '{{ asset("images/apatel3(a).png") }}' },
        ];

        const FINDER_QUESTIONS = [
            {
                key: 'guests',
                text: 'How many guests will be staying?',
                options: [
                    { label: 'Just me', value: 1 },
                    { label: '2 guests', value: 2 },
                    { label: '3–4 guests', value: 4 },
                    { label: '5 or more', value: 6 },
                ]
            },
            {
                key: 'budget',
                text: "What's your nightly budget?",
                options: [
                    { label: 'Under RM 250', value: 250 },
                    { label: 'RM 250 – RM 350', value: 350 },
                    { label: 'RM 350 – RM 500', value: 500 },
                    { label: 'RM 500+', value: Infinity },
                ]
            },
            {
                key: 'occasion',
                text: "What's the occasion for your stay?",
                options: [
                    { label: 'Solo or business trip', value: 'solo' },
                    { label: "Couple's getaway", value: 'couple' },
                    { label: 'Family vacation', value: 'family' },
                    { label: 'Group or long stay', value: 'group' },
                ]
            },
            {
                key: 'kitchen',
                text: 'Do you want a kitchen to cook your own meals?',
                options: [
                    { label: "Yes, I'd like to cook", value: true },
                    { label: "No, I'm fine without one", value: false },
                ]
            },
            {
                key: 'stay',
                text: 'How long are you planning to stay?',
                options: [
                    { label: 'Just 1–2 nights', value: 'short' },
                    { label: '3–5 nights', value: 'medium' },
                    { label: 'A week or more', value: 'long' },
                ]
            },
        ];

        const OCCASION_TYPES = {
            solo:   ['hotel'],
            couple: ['hotel', 'apartment'],
            family: ['apartment', 'apatel'],
            group:  ['apatel', 'apartment'],
        };
        const STAY_TYPE = { short: 'hotel', medium: 'apartment', long: 'apatel' };

        let finderStep = 0;
        let finderAnswers = {};

        function openFinder() {
            finderStep = 0;
            finderAnswers = {};
            document.getElementById('finderPanel').classList.add('open');
            document.getElementById('finderBackdrop').classList.add('open');
            document.getElementById('finderTab').classList.add('is-hidden');
            renderFinderStep();
        }

        function closeFinder() {
            document.getElementById('finderPanel').classList.remove('open');
            document.getElementById('finderBackdrop').classList.remove('open');
            document.getElementById('finderTab').classList.remove('is-hidden');
        }

        function renderFinderDots() {
            const dots = document.getElementById('finderDots');
            dots.innerHTML = FINDER_QUESTIONS.map((_, i) =>
                `<div class="finder-dot${i < finderStep || finderStep >= FINDER_QUESTIONS.length ? ' is-done' : ''}"></div>`
            ).join('');
        }

        function renderFinderStep() {
            renderFinderDots();
            const body = document.getElementById('finderBody');

            if (finderStep >= FINDER_QUESTIONS.length) {
                renderFinderResults();
                return;
            }

            const q = FINDER_QUESTIONS[finderStep];
            const backBtn = finderStep > 0
                ? `<button class="finder-back" onclick="finderGoBack()">
                       <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 19l-7-7 7-7"/></svg>
                       Back
                   </button>`
                : '';

            body.innerHTML = `
                ${backBtn}
                <div class="finder-q-num">Question ${finderStep + 1} of ${FINDER_QUESTIONS.length}</div>
                <div class="finder-q-text">${q.text}</div>
                <div class="finder-options">
                    ${q.options.map((opt, i) => `
                        <button class="finder-opt" onclick="finderAnswer(${finderStep}, ${i})">
                            ${opt.label}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
                        </button>
                    `).join('')}
                </div>
            `;
        }

        function finderAnswer(qIndex, optIndex) {
            const q = FINDER_QUESTIONS[qIndex];
            finderAnswers[q.key] = q.options[optIndex].value;
            finderStep++;
            renderFinderStep();
        }

        function finderGoBack() {
            if (finderStep === 0) return;
            finderStep--;
            renderFinderStep();
        }

        function scoreFinderRoom(room, ans) {
            let score = 0;

            if (room.capacity < ans.guests) return -999;
            score += 12 - Math.min(10, room.capacity - ans.guests);

            if (room.price <= ans.budget) {
                score += 10;
            } else {
                score -= Math.min(10, (room.price - ans.budget) / 20);
            }

            const occasionFit = OCCASION_TYPES[ans.occasion] || [];
            if (occasionFit.includes(room.typeKey)) score += 8;

            if (ans.kitchen) {
                score += room.hasKitchen ? 10 : -15;
            } else if (!room.hasKitchen) {
                score += 2;
            }

            if (STAY_TYPE[ans.stay] === room.typeKey) score += 6;

            return score;
        }

        function getFinderRecommendations() {
            let scored = FINDER_ROOMS
                .map(r => ({ ...r, score: scoreFinderRoom(r, finderAnswers) }))
                .filter(r => r.score > -500)
                .sort((a, b) => b.score - a.score);

            if (scored.length === 0) {
                scored = [...FINDER_ROOMS].sort((a, b) => b.capacity - a.capacity);
            }

            return scored.slice(0, 3);
        }

        function renderFinderResults() {
            const body = document.getElementById('finderBody');
            const picks = getFinderRecommendations();
            const typeLabel = { hotel: 'Hotel Room', apartment: 'Apartment', apatel: 'Apatel' };

            body.innerHTML = `
                <div class="finder-results-head">Recommended for You</div>
                <div class="finder-results-sub">Based on your answers, here's what we'd suggest — tap any room to view it.</div>
                <div class="finder-result-list">
                    ${picks.map((r, i) => `
                        <button class="finder-result-card${i === 0 ? ' is-top' : ''}" onclick="goToFinderRoom('${r.key}')">
                            <img class="frc-img" src="${r.img}" alt="${r.name}">
                            <div class="frc-info">
                                <span class="frc-badge">${typeLabel[r.typeKey]}</span>
                                <div class="frc-name">${r.name}</div>
                                <div class="frc-price">From <strong>RM ${r.price}</strong> / night</div>
                            </div>
                            <svg class="frc-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
                        </button>
                    `).join('')}
                </div>
                <button class="finder-restart" onclick="openFinder()">Start Over</button>
            `;
        }

        function goToFinderRoom(key) {
            closeFinder();
            document.getElementById('room_type').value = '';
            applyTypeFilter('');

            setTimeout(() => {
                const card = document.getElementById('card-' + key);
                if (!card) return;
                const offset = card.getBoundingClientRect().top + window.scrollY - 150;
                window.scrollTo({ top: offset, behavior: 'smooth' });
                card.classList.add('finder-highlight');
                setTimeout(() => card.classList.remove('finder-highlight'), 2000);
            }, 300);
        }
    </script>

</body>
</html>
