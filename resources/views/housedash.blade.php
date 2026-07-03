<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Housekeeping Dashboard — HakoStay</title>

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
            --green-mid:  #15803d;
            --green-lt:   #dcfce7;
            --green-dark: #14532d;
            --amber:      #d97706;
            --amber-lt:   #fef3c7;
            --amber-dark: #78350f;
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

        /* ══════════ SIDEBAR ══════════ */
        .sidebar {
            width: var(--sidebar-w); min-height: 100vh;
            background: var(--navy-dark); display: flex; flex-direction: column;
            position: fixed; top: 0; left: 0; z-index: 50;
        }

        .sidebar-brand { padding: 1.5rem 1.5rem 1.25rem; border-bottom: 1px solid var(--navy-muted); }

        .brand-logo {
            font-size: 1.5rem; font-weight: 700; color: var(--white);
            letter-spacing: -0.03em; text-decoration: none; display: block;
        }

        .brand-logo span { color: var(--orange); }
        .brand-role { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255,255,255,0.4); margin-top: 0.2rem; }

        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; display: flex; flex-direction: column; gap: 0.15rem; overflow-y: auto; }

        .nav-section-label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(255,255,255,0.3); padding: 0.85rem 0.75rem 0.35rem; }

        .nav-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.65rem 0.875rem; border-radius: 0.55rem;
            color: rgba(255,255,255,0.65); text-decoration: none;
            font-size: 0.875rem; font-weight: 500;
            transition: background 0.15s, color 0.15s; position: relative;
            cursor: pointer; border: none; background: none; width: 100%;
            text-align: left; font-family: inherit;
        }

        .nav-link:hover { background: var(--navy-muted); color: var(--white); }
        .nav-link.active { background: rgba(255,255,255,0.14); color: var(--white); font-weight: 600; }

        .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 20%; bottom: 20%;
            width: 3px; background: var(--orange); border-radius: 0 2px 2px 0;
        }

        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.7; transition: opacity 0.15s; }
        .nav-link:hover .nav-icon, .nav-link.active .nav-icon { opacity: 1; }

        .nav-badge {
            margin-left: auto; background: var(--amber); color: var(--white);
            font-size: 0.65rem; font-weight: 700; padding: 0.15rem 0.45rem;
            border-radius: 999px; min-width: 18px; text-align: center;
        }

        .sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid var(--navy-muted); }
        .staff-card { display: flex; align-items: center; gap: 0.75rem; }

        .staff-avatar {
            width: 36px; height: 36px; border-radius: 50%; background: var(--navy-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8125rem; font-weight: 700; color: var(--white);
            flex-shrink: 0; border: 2px solid rgba(255,255,255,0.2);
        }

        .staff-info { min-width: 0; }
        .staff-name { font-size: 0.875rem; font-weight: 600; color: var(--white); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .staff-role { font-size: 0.72rem; color: rgba(255,255,255,0.45); margin-top: 0.05rem; }
        .staff-status { margin-left: auto; width: 8px; height: 8px; border-radius: 50%; background: var(--green); flex-shrink: 0; box-shadow: 0 0 0 2px rgba(22,163,74,0.3); }

        /* ══════════ TOPBAR ══════════ */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: 60px; background: var(--white); border-bottom: 1px solid var(--gray-200);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; z-index: 40;
            box-shadow: 0 1px 4px rgba(15,45,82,0.06);
        }

        .topbar-left { display: flex; flex-direction: column; }
        .topbar-title { font-size: 1.25rem; font-weight: 700; color: var(--navy); }
        .topbar-date { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.05rem; }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }

        .topbar-btn {
            width: 36px; height: 36px; border-radius: 0.45rem;
            border: 1px solid var(--gray-200); background: var(--white);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--gray-500); transition: background 0.15s, color 0.15s;
        }

        .topbar-btn:hover { background: var(--gray-50); color: var(--navy); }
        .topbar-btn svg { width: 17px; height: 17px; }

        .notif-dot { position: absolute; top: 6px; right: 6px; width: 7px; height: 7px; border-radius: 50%; background: var(--red); border: 1.5px solid var(--white); }

        /* ══════════ MAIN ══════════ */
        .main { margin-left: var(--sidebar-w); padding-top: 60px; flex: 1; min-width: 0; }
        .content { padding: 2rem; max-width: 1200px; }

        .section-label {
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.07em; color: var(--gray-400);
            margin-bottom: 0.875rem;
            display: flex; align-items: center; gap: 0.5rem;
        }

        .section-label::after { content: ''; flex: 1; height: 1px; background: var(--gray-200); }

        /* ── Summary cards ── */
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; margin-bottom: 2rem; }

        .stat-card {
            background: var(--white); border-radius: 0.875rem;
            border: none;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            display: flex; flex-direction: column; gap: 0.75rem;
            position: relative; overflow: hidden;
        }

        .stat-card::before {
            content: ''; position: absolute; inset: 0;
            border-radius: 0.875rem; pointer-events: none;
        }

        .stat-card.amber::before { box-shadow: inset 0 0 0 2px var(--amber); }
        .stat-card.gray::before  { box-shadow: inset 0 0 0 2px var(--gray-400); }
        .stat-card.green::before { box-shadow: inset 0 0 0 2px var(--green); }

        .stat-top { display: flex; align-items: flex-start; justify-content: space-between; }

        .stat-icon {
            width: 44px; height: 44px; border-radius: 0.65rem;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg { width: 22px; height: 22px; }
        .stat-icon.amber  { background: var(--amber-lt);  color: var(--amber); }
        .stat-icon.gray   { background: var(--gray-100);  color: var(--gray-500); }
        .stat-icon.green  { background: var(--green-lt);  color: var(--green); }

        .stat-num { font-size: 2.25rem; font-weight: 700; line-height: 1; }
        .stat-num.amber { color: var(--amber); }
        .stat-num.gray  { color: var(--gray-500); }
        .stat-num.green { color: var(--green); }

        .stat-label { font-size: 0.875rem; font-weight: 600; color: var(--gray-700); }
        .stat-sub   { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.2rem; }

        .stat-progress { height: 4px; border-radius: 999px; background: var(--gray-100); overflow: hidden; }
        .stat-progress-bar { height: 100%; border-radius: 999px; transition: width 0.6s ease; }
        .stat-progress-bar.amber { background: var(--amber); }
        .stat-progress-bar.gray  { background: var(--gray-400); }
        .stat-progress-bar.green { background: var(--green); }

        /* ── Table ── */
        .table-card {
            background: var(--white); border: 1px solid var(--gray-200);
            border-radius: 0.875rem; overflow: hidden;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            margin-bottom: 2rem;
        }

        .table-card-header {
            padding: 1rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--gray-100);
            flex-wrap: wrap; gap: 0.75rem;
        }

        .table-card-header h3 { font-size: 0.9375rem; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 0.5rem; }
        .table-card-header h3 svg { width: 17px; height: 17px; color: var(--amber); }

        .header-right { display: flex; align-items: center; gap: 0.6rem; }

        .count-badge {
            font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.6rem;
            border-radius: 999px; background: var(--amber-lt); color: var(--amber-dark);
        }

        .table-link {
            font-size: 0.78rem; font-weight: 600; color: var(--navy-mid);
            text-decoration: none; transition: color 0.15s;
        }
        .table-link:hover { color: var(--navy); text-decoration: underline; }

        table { width: 100%; border-collapse: collapse; }

        thead th {
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.06em; color: var(--gray-400);
            padding: 0.65rem 1.5rem; text-align: left;
            background: var(--gray-50); border-bottom: 1px solid var(--gray-100);
            white-space: nowrap;
        }

        tbody tr { border-bottom: 1px solid var(--gray-100); transition: background 0.1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }

        tbody td { padding: 0.875rem 1.5rem; font-size: 0.875rem; vertical-align: middle; }

        .td-room { font-weight: 700; color: var(--navy); font-size: 0.9375rem; }
        .td-floor { color: var(--gray-500); font-size: 0.8125rem; }
        .td-type { color: var(--gray-700); }

        .status-pill {
            display: inline-flex; align-items: center; gap: 0.3rem;
            font-size: 0.72rem; font-weight: 700; padding: 0.25rem 0.65rem;
            border-radius: 999px; white-space: nowrap;
        }

        .status-pill-dot { width: 6px; height: 6px; border-radius: 50%; }

        .pill-vd  { background: #fef08a; color: #713f12; }
        .pill-vd .status-pill-dot  { background: #facc15; }

        .pill-vc  { background: var(--green-lt); color: var(--green-dark); }
        .pill-vc .status-pill-dot  { background: var(--green); }

        .btn-update {
            font-family: inherit; font-size: 0.78rem; font-weight: 700;
            padding: 0.35rem 0.875rem; border-radius: 0.4rem; cursor: pointer;
            border: 1.5px solid; transition: all 0.15s;
            display: inline-flex; align-items: center; gap: 0.3rem;
            white-space: nowrap;
        }

        .btn-update svg { width: 13px; height: 13px; }

        .btn-update.mark-clean {
            background: var(--green-lt); color: var(--green-dark); border-color: #86efac;
        }

        .btn-update.mark-clean:hover { background: #bbf7d0; }

        .empty-row td { text-align: center; padding: 2rem; color: var(--gray-400); font-size: 0.875rem; }

        /* ── Maintenance section ── */
        .maint-card {
            background: var(--white); border: 1px solid var(--gray-200);
            border-radius: 0.875rem; overflow: hidden;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            margin-bottom: 2rem;
        }

        .maint-card-header {
            padding: 1rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--gray-100); flex-wrap: wrap; gap: 0.75rem;
        }

        .maint-card-header h3 { font-size: 0.9375rem; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 0.5rem; }
        .maint-card-header h3 svg { width: 17px; height: 17px; color: var(--gray-500); }

        .maint-count { font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 999px; background: var(--gray-100); color: var(--gray-600); }

        .maint-list { display: flex; flex-direction: column; }

        .maint-row {
            display: grid;
            grid-template-columns: 90px 1fr 160px 130px 140px;
            align-items: center; gap: 1rem;
            padding: 1rem 1.5rem; border-bottom: 1px solid var(--gray-100);
            transition: background 0.1s;
        }

        .maint-row:last-child { border-bottom: none; }
        .maint-row:hover { background: var(--gray-50); }

        .maint-header-row { background: var(--gray-50); border-bottom: 1px solid var(--gray-100); }
        .maint-header-row:hover { background: var(--gray-50); }

        .maint-header-row span {
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.06em; color: var(--gray-400);
        }

        .maint-room { font-weight: 700; color: var(--navy); font-size: 0.9375rem; }
        .maint-issue { font-size: 0.875rem; color: var(--gray-700); line-height: 1.4; }
        .maint-issue-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.15rem; }
        .maint-date { font-size: 0.8125rem; color: var(--gray-500); }

        .maint-badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            font-size: 0.72rem; font-weight: 700; padding: 0.25rem 0.65rem;
            border-radius: 999px; white-space: nowrap;
        }

        .badge-pending    { background: var(--amber-lt);  color: var(--amber-dark); }
        .badge-inprogress { background: var(--blue-lt);   color: #1e40af; }

        .btn-resolve {
            font-family: inherit; font-size: 0.78rem; font-weight: 700;
            padding: 0.35rem 0.875rem; border-radius: 0.4rem; cursor: pointer;
            display: inline-flex; align-items: center; gap: 0.3rem;
            white-space: nowrap; transition: all 0.15s;
        }

        .btn-resolve svg { width: 13px; height: 13px; }

        .btn-resolve.start {
            background: var(--blue-lt); color: #1e40af; border: 1.5px solid #93c5fd;
        }

        .btn-resolve.start:hover { background: #dbeafe; }

        .btn-resolve.resolve {
            background: var(--green-lt); color: var(--green-dark); border: 1.5px solid #86efac;
        }

        .btn-resolve.resolve:hover { background: #bbf7d0; }

        /* ── Toast ── */
        .toast-wrap {
            position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 200;
            display: flex; flex-direction: column; gap: 0.5rem; pointer-events: none;
        }

        .toast {
            background: var(--gray-800); color: var(--white);
            border-radius: 0.6rem; padding: 0.65rem 1rem;
            font-size: 0.825rem; font-weight: 600;
            display: flex; align-items: center; gap: 0.5rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
            pointer-events: none;
        }

        .toast svg { width: 15px; height: 15px; flex-shrink: 0; }
        .toast.green { background: var(--green-mid); }
        .toast.red   { background: var(--red); }

        @keyframes toastFade { 0%,80% { opacity:1; } 100% { opacity:0; } }
        .toast { animation: toastFade 3s ease forwards; }
    </style>
</head>
<body>

<!-- ═══════════ SIDEBAR ═══════════ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('housedash') }}" class="brand-logo">Hako<span>Stay</span></a>
        <div class="brand-role">Housekeeping Portal</div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('housedash') }}" class="nav-link active">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <div class="nav-section-label">Operations</div>
        <a href="{{ route('housekeeping.roomstatus') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            Live Room Status
        </a>
        <a href="{{ route('logmaintenance') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            Log Maintenance Issue
            @if($pendingMaintCount > 0)
                <span class="nav-badge">{{ $pendingMaintCount }}</span>
            @endif
        </a>

        <button type="button" class="nav-link" id="themeToggle" onclick="toggleTheme()">
            <svg id="themeIcon" class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
            <span id="themeLabel">Dark Mode</span>
        </button>
    </nav>

    <div class="sidebar-footer">
        <div class="staff-card">
            <div class="staff-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'H', 0, 2)) }}</div>
            <div class="staff-info">
                <div class="staff-name">{{ auth()->user()->name ?? 'Staff' }}</div>
                <div class="staff-role">{{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? 'housekeeping')) }}</div>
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
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>

<!-- ═══════════ TOPBAR ═══════════ -->
<header class="topbar">
    <div class="topbar-left">
        <span class="topbar-title">Housekeeping Dashboard</span>
        <span class="topbar-date" id="topbarDate">Loading…</span>
    </div>
    <div class="topbar-right">
        <button class="topbar-btn" title="Refresh" onclick="location.reload()">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        </button>
    </div>
</header>

<!-- ═══════════ MAIN ═══════════ -->
<main class="main">
    <div class="content">

        @php
            $dirtyCount = $dirtyRooms->count();
            $dirtyPct   = $totalRooms > 0 ? round($dirtyCount      / $totalRooms * 100) : 0;
            $maintPct   = $totalRooms > 0 ? round($maintenanceCount / $totalRooms * 100) : 0;
            $cleanPct   = $totalRooms > 0 ? round($cleanCount       / $totalRooms * 100) : 0;
        @endphp

        <!-- Summary cards -->
        <div class="section-label">Today's Overview</div>

        <div class="stat-grid">
            <div class="stat-card amber">
                <div class="stat-top">
                    <div>
                        <div class="stat-num amber">{{ $dirtyCount }}</div>
                        <div class="stat-label">Rooms Needing Cleaning</div>
                        <div class="stat-sub">Vacant Dirty — awaiting housekeeping</div>
                    </div>
                    <div class="stat-icon amber">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="stat-progress-bar amber" data-width="{{ $dirtyPct }}" style="width:0%"></div>
                </div>
            </div>

            <div class="stat-card gray">
                <div class="stat-top">
                    <div>
                        <div class="stat-num gray">{{ $maintenanceCount }}</div>
                        <div class="stat-label">Under Maintenance</div>
                        <div class="stat-sub">Active issues pending resolution</div>
                    </div>
                    <div class="stat-icon gray">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="stat-progress-bar gray" data-width="{{ $maintPct }}" style="width:0%"></div>
                </div>
            </div>

            <div class="stat-card green">
                <div class="stat-top">
                    <div>
                        <div class="stat-num green">{{ $cleanCount }}</div>
                        <div class="stat-label">Rooms Vacant Clean</div>
                        <div class="stat-sub">Ready for next guest check-in</div>
                    </div>
                    <div class="stat-icon green">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="stat-progress">
                    <div class="stat-progress-bar green" data-width="{{ $cleanPct }}" style="width:0%"></div>
                </div>
            </div>
        </div>

        <!-- Cleaning Tasks -->
        <div class="section-label">Cleaning Tasks</div>

        <div class="table-card">
            <div class="table-card-header">
                <h3>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                    Rooms Requiring Attention
                </h3>
                <div class="header-right">
                    <span class="count-badge">{{ $dirtyCount }} room{{ $dirtyCount !== 1 ? 's' : '' }}</span>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Room</th>
                        <th>Floor</th>
                        <th>Room Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dirtyRooms as $room)
                    <tr>
                        <td class="td-room">{{ $room->room_number }}</td>
                        <td class="td-floor">Floor {{ $room->floor }}</td>
                        <td class="td-type">{{ $room->roomType->type_name ?? '—' }}</td>
                        <td>
                            <span class="status-pill pill-vd">
                                <span class="status-pill-dot"></span>
                                Vacant Dirty
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('rooms.markclean', $room->id) }}">
                                @csrf
                                <button type="submit" class="btn-update mark-clean">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Mark as Clean
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr class="empty-row">
                        <td colspan="5">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="width:28px;height:28px;margin:0 auto 0.5rem;display:block;color:#86efac;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            All rooms are clean — nothing to do right now!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Active Maintenance Issues -->
        <div class="section-label">Active Maintenance Issues</div>

        <div class="maint-card">
            <div class="maint-card-header">
                <h3>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                    Maintenance Log
                </h3>
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <span class="maint-count">{{ $activeIssues->count() }} active issue{{ $activeIssues->count() !== 1 ? 's' : '' }}</span>
                    <a href="{{ route('logmaintenance') }}" class="table-link">View all →</a>
                </div>
            </div>

            <div class="maint-list">
                <div class="maint-row maint-header-row">
                    <span>Room</span>
                    <span>Issue</span>
                    <span>Reported</span>
                    <span>Status</span>
                    <span>Action</span>
                </div>

                @forelse($activeIssues as $issue)
                <div class="maint-row">
                    <div class="maint-room">Room {{ $issue->room->room_number ?? '—' }}</div>
                    <div>
                        <div class="maint-issue">{{ $issue->issue_description }}</div>
                        <div class="maint-issue-sub">
                            {{ $issue->room->roomType->type_name ?? '' }}
                            @if($issue->room?->floor) · Floor {{ $issue->room->floor }}@endif
                        </div>
                    </div>
                    <div class="maint-date">{{ $issue->reported_at?->format('d M Y, H:i') ?? '—' }}</div>
                    <div>
                        <span class="maint-badge {{ $issue->status === 'in_progress' ? 'badge-inprogress' : 'badge-pending' }}">
                            {{ $issue->status === 'in_progress' ? 'In Progress' : 'Pending' }}
                        </span>
                    </div>
                    <div>
                        @if($issue->status === 'pending')
                            <form method="POST" action="{{ route('logmaintenance.update', $issue->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="btn-resolve start">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Start Work
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('logmaintenance.update', $issue->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="resolved">
                                <button type="submit" class="btn-resolve resolve">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Mark Resolved
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="maint-row" style="grid-template-columns:1fr;">
                    <div style="text-align:center;padding:1.5rem;color:var(--gray-400);">
                        No active maintenance issues — all clear!
                    </div>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</main>

<!-- Flash toasts -->
<div class="toast-wrap">
    @if(session('success'))
    <div class="toast green">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="toast red">
        <span>{{ session('error') }}</span>
    </div>
    @endif
</div>

<script>
    // Animate progress bars on load
    window.addEventListener('load', () => {
        document.querySelectorAll('.stat-progress-bar[data-width]').forEach(bar => {
            bar.style.width = bar.dataset.width + '%';
        });
    });

    // Live date in topbar
    function updateDate() {
        const now  = new Date();
        const opts = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const time = now.toLocaleTimeString('en-MY', { hour: '2-digit', minute: '2-digit' });
        document.getElementById('topbarDate').textContent =
            now.toLocaleDateString('en-MY', opts) + ' · ' + time;
    }
    updateDate();
    setInterval(updateDate, 30000);
</script>
<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
