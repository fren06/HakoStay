<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Front Desk Dashboard — HakoStay</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <link rel="stylesheet" href="{{ asset('css/darkmode.css') }}">
    <script>(function(){if(localStorage.getItem('hakoTheme')==='dark')document.documentElement.setAttribute('data-theme','dark');}());</script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:       #0f2d52;
            --navy-dark:  #0a1f3b;
            --navy-mid:   #1a4478;
            --navy-light: #2a5a9a;
            --navy-pale:  #e8f0f9;
            --navy-muted: rgba(255,255,255,0.12);
            --orange:     #ea6c00;
            --orange-lt:  #fff4ec;
            --green:      #16a34a;
            --green-lt:   #dcfce7;
            --amber:      #d97706;
            --amber-lt:   #fef3c7;
            --red:        #dc2626;
            --red-lt:     #fef2f2;
            --blue:       #2563eb;
            --blue-lt:    #eff6ff;
            --gray-50:    #f8fafc;
            --gray-100:   #f1f5f9;
            --gray-200:   #e2e8f0;
            --gray-300:   #cbd5e1;
            --gray-400:   #94a3b8;
            --gray-500:   #64748b;
            --gray-600:   #475569;
            --gray-700:   #334155;
            --gray-800:   #1e293b;
            --white:      #ffffff;
            --sidebar-w:  256px;
        }

        html, body { height: 100%; }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            display: flex;
            min-height: 100vh;
        }

        /* ════════════════════════════════
           SIDEBAR
        ════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--navy-dark);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 50;
            transition: transform 0.25s;
        }

        /* Brand */
        .sidebar-brand {
            padding: 1.5rem 1.5rem 1.25rem;
            border-bottom: 1px solid var(--navy-muted);
        }

        .brand-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: -0.03em;
            text-decoration: none;
            display: block;
        }

        .brand-logo span { color: var(--orange); }

        .brand-role {
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.4);
            margin-top: 0.2rem;
        }

        /* Nav */
        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.3);
            padding: 0.85rem 0.75rem 0.35rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.875rem;
            border-radius: 0.55rem;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.15s, color 0.15s;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
        }

        .nav-link:hover {
            background: var(--navy-muted);
            color: var(--white);
        }

        .nav-link.active {
            background: rgba(255,255,255,0.14);
            color: var(--white);
            font-weight: 600;
        }

        .nav-link .nav-icon {
            width: 18px; height: 18px;
            flex-shrink: 0;
            opacity: 0.7;
            transition: opacity 0.15s;
        }

        .nav-link:hover .nav-icon,
        .nav-link.active .nav-icon { opacity: 1; }

        .nav-badge {
            margin-left: auto;
            background: var(--orange);
            color: var(--white);
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.15rem 0.45rem;
            border-radius: 999px;
            min-width: 18px;
            text-align: center;
        }

        /* Active indicator bar */
        .nav-link.active { position: relative; }
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: var(--orange);
            border-radius: 0 2px 2px 0;
        }

        /* Staff profile at bottom */
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--navy-muted);
        }

        .staff-card {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .staff-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--navy-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--white);
            flex-shrink: 0;
            border: 2px solid rgba(255,255,255,0.2);
        }

        .staff-info { min-width: 0; }

        .staff-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--white);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .staff-role {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.45);
            margin-top: 0.05rem;
        }

        .staff-status {
            margin-left: auto;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--green);
            flex-shrink: 0;
            box-shadow: 0 0 0 2px rgba(22,163,74,0.3);
        }

        /* ════════════════════════════════
           TOPBAR
        ════════════════════════════════ */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: 60px;
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 40;
            box-shadow: 0 1px 4px rgba(15,45,82,0.06);
        }

        .topbar-left {
            display: flex;
            flex-direction: column;
        }

        .topbar-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.2;
        }

        .topbar-date {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 0.05rem;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-btn {
            width: 36px; height: 36px;
            border-radius: 0.45rem;
            border: 1px solid var(--gray-200);
            background: var(--white);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--gray-500);
            transition: background 0.15s, color 0.15s;
            position: relative;
        }

        .topbar-btn:hover { background: var(--gray-50); color: var(--navy); }
        .topbar-btn svg { width: 17px; height: 17px; }

        .notif-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--red);
            border: 1.5px solid var(--white);
        }

        /* ════════════════════════════════
           MAIN CONTENT
        ════════════════════════════════ */
        .main {
            margin-left: var(--sidebar-w);
            padding-top: 60px;
            flex: 1;
            min-width: 0;
        }

        .content {
            padding: 2rem 2rem 3rem;
        }

        /* ── Summary cards ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 0.875rem;
            padding: 1.4rem 1.5rem;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            transition: box-shadow 0.2s, transform 0.2s;
            cursor: default;
        }

        .stat-card:hover {
            box-shadow: 0 6px 20px rgba(15,45,82,0.1);
            transform: translateY(-2px);
        }

        .stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .stat-icon {
            width: 42px; height: 42px;
            border-radius: 0.6rem;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg { width: 22px; height: 22px; }

        .stat-icon.blue   { background: var(--blue-lt);   color: var(--blue); }
        .stat-icon.green  { background: var(--green-lt);  color: var(--green); }
        .stat-icon.amber  { background: var(--amber-lt);  color: var(--amber); }
        .stat-icon.orange { background: var(--orange-lt); color: var(--orange); }

        .stat-trend {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
        }

        .stat-trend.up   { color: var(--green); background: var(--green-lt); }
        .stat-trend.down { color: var(--red);   background: var(--red-lt); }
        .stat-trend.same { color: var(--gray-500); background: var(--gray-100); }

        .stat-num {
            font-size: 2rem;
            font-weight: 700;
            color: var(--navy);
            letter-spacing: -0.03em;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.8125rem;
            font-weight: 500;
            color: var(--gray-500);
            margin-top: 0.2rem;
        }

        .stat-bar-track {
            height: 4px;
            background: var(--gray-100);
            border-radius: 999px;
            overflow: hidden;
        }

        .stat-bar-fill {
            height: 100%;
            border-radius: 999px;
        }

        /* ── Tables row ── */
        .tables-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .table-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 0.875rem;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            overflow: hidden;
        }

        .table-head {
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-head-left {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .table-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .table-title {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--navy);
        }

        .table-count {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--gray-400);
            background: var(--gray-100);
            padding: 0.15rem 0.5rem;
            border-radius: 999px;
        }

        .table-link {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--navy-mid);
            text-decoration: none;
            transition: color 0.15s;
        }

        .table-link:hover { color: var(--navy); text-decoration: underline; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 0.65rem 1.25rem;
            text-align: left;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--gray-400);
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--gray-100);
            transition: background 0.12s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }

        tbody td {
            padding: 0.85rem 1.25rem;
            font-size: 0.875rem;
            color: var(--gray-700);
            vertical-align: middle;
        }

        .guest-cell {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .guest-av {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: var(--navy-pale);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--navy);
            flex-shrink: 0;
        }

        .guest-name {
            font-weight: 600;
            color: var(--gray-800);
        }

        .room-pill {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--navy);
            background: var(--navy-pale);
            padding: 0.2rem 0.55rem;
            border-radius: 0.35rem;
        }

        .booking-id {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--gray-400);
            font-variant-numeric: tabular-nums;
        }

        /* Status badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
        }

        .status-badge::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-badge.arriving  { color: var(--blue);  background: var(--blue-lt);  }
        .status-badge.arriving::before  { background: var(--blue); }
        .status-badge.departing { color: var(--amber); background: var(--amber-lt); }
        .status-badge.departing::before { background: var(--amber); }
        .status-badge.checkedin { color: var(--green); background: var(--green-lt); }
        .status-badge.checkedin::before { background: var(--green); }

        /* Action buttons */
        .btn-action {
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            border-radius: 0.4rem;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s;
            white-space: nowrap;
        }

        .btn-checkin  { background: var(--navy);    color: var(--white); border-color: var(--navy); }
        .btn-checkin:hover  { background: var(--navy-mid); }

        .btn-checkout { background: var(--white);   color: var(--amber); border-color: var(--amber); }
        .btn-checkout:hover { background: var(--amber-lt); }

        .btn-view     { background: var(--white);   color: var(--gray-600); border-color: var(--gray-200); }
        .btn-view:hover     { background: var(--gray-50); border-color: var(--gray-300); }

        /* ── Live Room Status strip ── */
        .room-status-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 0.875rem;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            overflow: hidden;
        }

        .room-status-head {
            padding: 1.1rem 1.5rem;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .legend {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.78rem;
            color: var(--gray-500);
            font-weight: 500;
        }

        .legend-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
        }

        .room-grid-outer { padding: 1.25rem 1.5rem; }

        .floor-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--gray-400);
            margin-bottom: 0.6rem;
            margin-top: 1rem;
        }

        .floor-label:first-child { margin-top: 0; }

        .room-cells {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .room-cell {
            width: 52px; height: 42px;
            border-radius: 0.4rem;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            font-size: 0.65rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.12s, box-shadow 0.12s;
            border: 1.5px solid transparent;
            line-height: 1.2;
        }

        .room-cell:hover { transform: scale(1.06); box-shadow: 0 4px 10px rgba(15,45,82,0.12); }

        .room-cell .rn { font-size: 0.75rem; }
        .room-cell .rs { font-size: 0.58rem; font-weight: 500; opacity: 0.8; }

        .rc-available  { background: var(--green-lt);  color: var(--green-mid); border-color: #86efac; }
        .rc-occupied   { background: var(--navy-pale); color: var(--navy);      border-color: #93c5fd; }
        .rc-checkout   { background: var(--amber-lt);  color: var(--amber);     border-color: #fcd34d; }
        .rc-maintenance{ background: var(--red-lt);    color: var(--red);       border-color: #fca5a5; }
        .rc-booked     { background: #ede9fe;          color: #5b21b6;          border-color: #a78bfa; }

        /* ── Responsive ── */
        @media (max-width: 1100px) {
            .stat-grid   { grid-template-columns: repeat(2, 1fr); }
            .tables-row  { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            :root { --sidebar-w: 0px; }
            .sidebar { transform: translateX(-256px); }
            .sidebar.open { transform: translateX(0); width: 256px; }
            .main { margin-left: 0; }
            .topbar { left: 0; }
            .stat-grid { grid-template-columns: 1fr 1fr; }
            .content { padding: 1.25rem; }
        }
    </style>
</head>
<body>

    <!-- ════════════════ SIDEBAR ════════════════ -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">
            <a href="{{ route('frontdash') }}" class="brand-logo">Hako<span>Stay</span></a>
            <div class="brand-role">Front Desk Portal</div>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-section-label">Main</span>

            <a href="{{ route('frontdash') }}" class="nav-link active">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <span class="nav-section-label">Operations</span>

            <a href="{{ route('recordcheckin') }}" class="nav-link">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Record Check-In
                @php $pendingIn = $todayArrivals->where('booking_status', 'confirmed')->count(); @endphp
                @if($pendingIn > 0)<span class="nav-badge">{{ $pendingIn }}</span>@endif
            </a>

            <a href="{{ route('recordcheckout') }}" class="nav-link">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Record Check-Out
                @if($todayDepartures->count() > 0)<span class="nav-badge">{{ $todayDepartures->count() }}</span>@endif
            </a>

            <a href="{{ route('managebook') }}" class="nav-link">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Manage Booking
            </a>

            <a href="{{ route('roomstatus') }}" class="nav-link">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 8h6v-5a1 1 0 00-1-1h-4a1 1 0 00-1 1v5z"/>
                </svg>
                Live Room Status
            </a>

            <button type="button" class="nav-link" id="themeToggle" onclick="toggleTheme()">
                <svg id="themeIcon" class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <span id="themeLabel">Dark Mode</span>
            </button>
        </nav>

        <!-- Staff profile -->
        <div class="sidebar-footer">
            <div class="staff-card">
                <div class="staff-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 2)) }}</div>
                <div class="staff-info">
                    <div class="staff-name">{{ auth()->user()->name ?? 'Staff' }}</div>
                    <div class="staff-role">{{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? 'front desk')) }}</div>
                </div>
                <div class="staff-status" title="Online"></div>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
                @csrf
                <button type="submit" style="
                    width:100%; display:flex; align-items:center; gap:8px; padding:8px 12px;
                    background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.12);
                    border-radius:7px; color:rgba(255,255,255,.65); font-size:.8rem; cursor:pointer;
                    font-family:inherit; transition:background .15s, color .15s;
                " onmouseover="this.style.background='rgba(255,255,255,.14)';this.style.color='#fff'"
                   onmouseout="this.style.background='rgba(255,255,255,.07)';this.style.color='rgba(255,255,255,.65)'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Sign Out
                </button>
            </form>
        </div>

    </aside>

    <!-- ════════════════ TOPBAR ════════════════ -->
    <div class="topbar">
        <div class="topbar-left">
            <span class="topbar-title">Front Desk Dashboard</span>
            <span class="topbar-date" id="topbar-date">Loading…</span>
        </div>
        <div class="topbar-right">
            <!-- Notifications -->
            <button class="topbar-btn" title="Notifications">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span class="notif-dot"></span>
            </button>
            <!-- Refresh -->
            <button class="topbar-btn" title="Refresh" onclick="location.reload()">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- ════════════════ MAIN ════════════════ -->
    <div class="main">
        <div class="content">

            <!-- ── Stat cards ── -->
            <div class="stat-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon blue">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        <span class="stat-trend up">+2</span>
                    </div>
                    <div>
                        <div class="stat-num">{{ $todayArrivals->count() }}</div>
                        <div class="stat-label">Today's Arrivals</div>
                    </div>
                    <div class="stat-bar-track">
                        <div class="stat-bar-fill" style="width:{{ $totalRooms > 0 ? round($todayArrivals->count() / $totalRooms * 100) : 0 }}%;background:#2563eb;"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon amber">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </div>
                        <span class="stat-trend down">-1</span>
                    </div>
                    <div>
                        <div class="stat-num">{{ $todayDepartures->count() }}</div>
                        <div class="stat-label">Today's Departures</div>
                    </div>
                    <div class="stat-bar-track">
                        <div class="stat-bar-fill" style="width:{{ $totalRooms > 0 ? round($todayDepartures->count() / $totalRooms * 100) : 0 }}%;background:#d97706;"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon orange">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 8h6v-5a1 1 0 00-1-1h-4a1 1 0 00-1 1v5z"/>
                            </svg>
                        </div>
                        <span class="stat-trend same">{{ $occupancyPct }}%</span>
                    </div>
                    <div>
                        <div class="stat-num">{{ $counts['occupied'] }}</div>
                        <div class="stat-label">Rooms Occupied</div>
                    </div>
                    <div class="stat-bar-track">
                        <div class="stat-bar-fill" style="width:{{ $occupancyPct }}%;background:#ea6c00;"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <div class="stat-icon green">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="stat-trend up">+3</span>
                    </div>
                    <div>
                        <div class="stat-num">{{ $counts['vacant_clean'] }}</div>
                        <div class="stat-label">Rooms Available</div>
                    </div>
                    <div class="stat-bar-track">
                        <div class="stat-bar-fill" style="width:{{ $totalRooms > 0 ? round($counts['vacant_clean'] / $totalRooms * 100) : 0 }}%;background:#16a34a;"></div>
                    </div>
                </div>

            </div>

            <!-- ── Arrivals & Departures tables ── -->
            <div class="tables-row">

                <!-- Today's Arrivals -->
                <div class="table-card">
                    <div class="table-head">
                        <div class="table-head-left">
                            <div class="table-dot" style="background:#2563eb;"></div>
                            <span class="table-title">Today's Arrivals</span>
                            <span class="table-count">{{ $todayArrivals->count() }}</span>
                        </div>
                        <a href="{{ route('recordcheckin') }}" class="table-link">View all →</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Booking ID</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todayArrivals as $booking)
                            @php
                                $gname    = $booking->guest->name ?? 'Guest';
                                $initials = strtoupper(substr($gname, 0, 1) . (str_contains($gname, ' ') ? substr(strstr($gname, ' '), 1, 1) : ''));
                                $isIn     = $booking->booking_status === 'checked_in';
                            @endphp
                            <tr>
                                <td>
                                    <div class="guest-cell">
                                        <div class="guest-av">{{ $initials }}</div>
                                        <span class="guest-name">{{ $gname }}</span>
                                    </div>
                                </td>
                                <td><span class="room-pill">{{ $booking->room->room_number ?? '—' }}</span></td>
                                <td><span class="booking-id">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    @if($isIn)
                                        <span class="status-badge checkedin">Checked In</span>
                                    @else
                                        <span class="status-badge arriving">Arriving</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" style="text-align:center;padding:1.5rem;color:var(--gray-400);">No arrivals today</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Today's Departures -->
                <div class="table-card">
                    <div class="table-head">
                        <div class="table-head-left">
                            <div class="table-dot" style="background:#d97706;"></div>
                            <span class="table-title">Today's Departures</span>
                            <span class="table-count">{{ $todayDepartures->count() }}</span>
                        </div>
                        <a href="{{ route('recordcheckout') }}" class="table-link">View all →</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Booking ID</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todayDepartures as $booking)
                            @php
                                $gname    = $booking->guest->name ?? 'Guest';
                                $initials = strtoupper(substr($gname, 0, 1) . (str_contains($gname, ' ') ? substr(strstr($gname, ' '), 1, 1) : ''));
                            @endphp
                            <tr>
                                <td>
                                    <div class="guest-cell">
                                        <div class="guest-av" style="background:#fef3c7;color:#92400e;">{{ $initials }}</div>
                                        <span class="guest-name">{{ $gname }}</span>
                                    </div>
                                </td>
                                <td><span class="room-pill">{{ $booking->room->room_number ?? '—' }}</span></td>
                                <td><span class="booking-id">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="status-badge departing">Departing</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" style="text-align:center;padding:1.5rem;color:var(--gray-400);">No departures today</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- ── Live Room Status ── -->
            <div class="room-status-card">
                <div class="room-status-head">
                    <div style="display:flex;align-items:center;gap:0.65rem;">
                        <div class="table-dot" style="background:#16a34a;box-shadow:0 0 0 3px rgba(22,163,74,0.2);"></div>
                        <span class="table-title">Live Room Status</span>
                        <span class="table-count">{{ $totalRooms }} rooms</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:1.25rem;">
                        <div class="legend">
                            <span class="legend-item"><span class="legend-dot" style="background:#dcfce7;border:1.5px solid #86efac;"></span>Vacant Clean</span>
                            <span class="legend-item"><span class="legend-dot" style="background:#e8f0f9;border:1.5px solid #93c5fd;"></span>Occupied</span>
                            <span class="legend-item"><span class="legend-dot" style="background:#fef3c7;border:1.5px solid #fcd34d;"></span>Vacant Dirty</span>
                            <span class="legend-item"><span class="legend-dot" style="background:#fef2f2;border:1.5px solid #fca5a5;"></span>Maintenance</span>
                            <span class="legend-item"><span class="legend-dot" style="background:#ede9fe;border:1.5px solid #a78bfa;"></span>Booked</span>
                        </div>
                        <a href="{{ route('roomstatus') }}" class="table-link">Full map →</a>
                    </div>
                </div>

                <div class="room-grid-outer">
                    @php
                    $roomStatusMap = [
                        'vacant_clean' => ['cls' => 'rc-available',   'lbl' => 'VC'],
                        'vacant_dirty' => ['cls' => 'rc-checkout',    'lbl' => 'VD'],
                        'occupied'     => ['cls' => 'rc-occupied',    'lbl' => 'In'],
                        'maintenance'  => ['cls' => 'rc-maintenance', 'lbl' => 'Mnt'],
                        'booked'       => ['cls' => 'rc-booked',      'lbl' => 'Bkd'],
                    ];
                    $floorTypeLabels = [1 => 'Hotel Rooms', 2 => 'Apartments', 3 => 'Apatel'];
                    @endphp

                    @forelse($rooms as $floorNum => $floorRooms)
                        <div class="floor-label">Floor {{ $floorNum }} — {{ $floorTypeLabels[$floorNum] ?? 'Rooms' }}</div>
                        <div class="room-cells">
                            @foreach($floorRooms as $room)
                                @php $meta = $roomStatusMap[$room->status] ?? $roomStatusMap['vacant_clean']; @endphp
                                <div class="room-cell {{ $meta['cls'] }}" title="Room {{ $room->room_number }} — {{ ucfirst(str_replace('_', ' ', $room->status)) }}">
                                    <span class="rn">{{ $room->room_number }}</span>
                                    <span class="rs">{{ $meta['lbl'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <p style="color:var(--gray-400);padding:0.5rem 0;">No room data available.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div><!-- end .main -->

    <script>
        // Live date + time in topbar
        function updateDate() {
            const now = new Date();
            const opts = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
            const time = now.toLocaleTimeString('en-MY', { hour:'2-digit', minute:'2-digit' });
            document.getElementById('topbar-date').textContent =
                now.toLocaleDateString('en-MY', opts) + ' · ' + time;
        }

        updateDate();
        setInterval(updateDate, 30000);
    </script>

<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
