<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Record Check-Out — HakoStay</title>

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
            --amber:      #d97706;
            --amber-lt:   #fef3c7;
            --red:        #dc2626;
            --red-mid:    #b91c1c;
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
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; background: var(--gray-50); color: var(--gray-800); display: flex; min-height: 100vh; }

        /* ══ SIDEBAR ══ */
        .sidebar { width: var(--sidebar-w); min-height: 100vh; background: var(--navy-dark); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 50; }
        .sidebar-brand { padding: 1.5rem 1.5rem 1.25rem; border-bottom: 1px solid var(--navy-muted); }
        .brand-logo { font-size: 1.5rem; font-weight: 700; color: var(--white); letter-spacing: -0.03em; text-decoration: none; display: block; }
        .brand-logo span { color: var(--orange); }
        .brand-role { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255,255,255,0.4); margin-top: 0.2rem; }
        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; display: flex; flex-direction: column; gap: 0.15rem; overflow-y: auto; }
        .nav-section-label { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(255,255,255,0.3); padding: 0.85rem 0.75rem 0.35rem; }
        .nav-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 0.875rem; border-radius: 0.55rem; color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: background 0.15s, color 0.15s; position: relative; }
        .nav-link:hover { background: var(--navy-muted); color: var(--white); }
        .nav-link.active { background: rgba(255,255,255,0.14); color: var(--white); font-weight: 600; }
        .nav-link.active::before { content: ''; position: absolute; left: 0; top: 20%; bottom: 20%; width: 3px; background: var(--orange); border-radius: 0 2px 2px 0; }
        .nav-icon { width: 18px; height: 18px; flex-shrink: 0; opacity: 0.7; transition: opacity 0.15s; }
        .nav-link:hover .nav-icon, .nav-link.active .nav-icon { opacity: 1; }
        .nav-badge { margin-left: auto; background: var(--orange); color: var(--white); font-size: 0.65rem; font-weight: 700; padding: 0.15rem 0.45rem; border-radius: 999px; min-width: 18px; text-align: center; }
        .sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid var(--navy-muted); }
        .staff-card { display: flex; align-items: center; gap: 0.75rem; }
        .staff-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--navy-light); display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; font-weight: 700; color: var(--white); flex-shrink: 0; border: 2px solid rgba(255,255,255,0.2); }
        .staff-info { min-width: 0; }
        .staff-name { font-size: 0.875rem; font-weight: 600; color: var(--white); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .staff-role { font-size: 0.72rem; color: rgba(255,255,255,0.45); margin-top: 0.05rem; }
        .staff-status { margin-left: auto; width: 8px; height: 8px; border-radius: 50%; background: var(--green); flex-shrink: 0; box-shadow: 0 0 0 2px rgba(22,163,74,0.3); }

        /* ══ TOPBAR ══ */
        .topbar { position: fixed; top: 0; left: var(--sidebar-w); right: 0; height: 60px; background: var(--white); border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; padding: 0 2rem; z-index: 40; box-shadow: 0 1px 4px rgba(15,45,82,0.06); }
        .topbar-left { display: flex; flex-direction: column; }
        .topbar-title { font-size: 1.25rem; font-weight: 700; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }
        .topbar-btn { width: 36px; height: 36px; border-radius: 0.45rem; border: 1px solid var(--gray-200); background: var(--white); display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--gray-500); transition: background 0.15s, color 0.15s; text-decoration: none; }
        .topbar-btn:hover { background: var(--gray-50); color: var(--navy); }
        .topbar-btn svg { width: 17px; height: 17px; }

        /* ══ LAYOUT ══ */
        .main { margin-left: var(--sidebar-w); padding-top: 60px; flex: 1; min-width: 0; }
        .content { padding: 2rem; }

        /* ══ FLASH ══ */
        .flash { display: flex; align-items: center; gap: 0.65rem; padding: 0.875rem 1.125rem; border-radius: 0.65rem; font-size: 0.875rem; font-weight: 500; margin-bottom: 1.25rem; }
        .flash svg { width: 16px; height: 16px; flex-shrink: 0; }
        .flash-success { background: var(--green-lt); border: 1px solid #86efac; color: var(--green-mid); }
        .flash-error   { background: var(--red-lt);   border: 1px solid #fca5a5; color: var(--red); }

        /* ══ SEARCH ══ */
        .search-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: 0.875rem; padding: 1.25rem 1.5rem; box-shadow: 0 2px 8px rgba(15,45,82,0.05); margin-bottom: 1.25rem; }
        .search-row { display: flex; gap: 0.75rem; }
        .search-input-wrap { flex: 1; position: relative; display: flex; align-items: center; }
        .search-icon { position: absolute; left: 0.875rem; width: 17px; height: 17px; color: var(--gray-400); pointer-events: none; }
        .search-input { width: 100%; font-family: inherit; font-size: 0.9375rem; color: var(--gray-800); background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 0.5rem; padding: 0.7rem 0.875rem 0.7rem 2.5rem; outline: none; transition: border-color 0.15s, box-shadow 0.15s; }
        .search-input:focus { border-color: var(--navy); background: var(--white); box-shadow: 0 0 0 3px rgba(15,45,82,0.1); }
        .search-hint { margin-top: 0.5rem; font-size: 0.78rem; color: var(--gray-400); display: flex; align-items: center; gap: 0.4rem; }
        .search-hint svg { width: 13px; height: 13px; }
        .clear-btn { background: var(--gray-100); border: 1px solid var(--gray-200); color: var(--gray-600); font-family: inherit; font-size: 0.875rem; font-weight: 600; border-radius: 0.5rem; padding: 0 1rem; cursor: pointer; white-space: nowrap; transition: background 0.15s; }
        .clear-btn:hover { background: var(--gray-200); }

        /* ══ TABLE CARD ══ */
        .departures-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: 0.875rem; box-shadow: 0 2px 8px rgba(15,45,82,0.05); overflow: hidden; }

        .card-toolbar { display: flex; align-items: center; justify-content: space-between; padding: 1rem 1.5rem; border-bottom: 1px solid var(--gray-100); background: var(--gray-50); }
        .ct-left { display: flex; align-items: center; gap: 0.65rem; }
        .ct-title { font-size: 0.9375rem; font-weight: 700; color: var(--navy); }
        .count-pill { background: var(--red); color: var(--white); font-size: 0.72rem; font-weight: 700; padding: 0.15rem 0.55rem; border-radius: 999px; min-width: 22px; text-align: center; }
        .ct-date { font-size: 0.8rem; color: var(--gray-400); }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 0.75rem 1.25rem; text-align: left; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--gray-400); border-bottom: 1px solid var(--gray-100); white-space: nowrap; }
        tbody tr { border-bottom: 1px solid var(--gray-100); transition: background 0.1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }
        tbody td { padding: 1rem 1.25rem; font-size: 0.875rem; color: var(--gray-700); vertical-align: middle; }

        .guest-cell { display: flex; align-items: center; gap: 0.75rem; }
        .table-av { width: 36px; height: 36px; border-radius: 50%; background: var(--red-lt); color: var(--red); font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1.5px solid #fca5a5; }
        .gc-name { font-weight: 600; color: var(--gray-800); }
        .gc-email { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.05rem; }

        .ref-badge { font-size: 0.78rem; font-weight: 700; background: var(--navy-pale); color: var(--navy); padding: 0.2rem 0.6rem; border-radius: 0.35rem; font-family: monospace; letter-spacing: 0.02em; }

        .room-cell .rm-num { font-weight: 700; color: var(--gray-800); font-size: 0.9375rem; }
        .room-cell .rm-type { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.05rem; }

        .date-cell { font-size: 0.875rem; color: var(--gray-700); white-space: nowrap; }

        /* Due badges */
        .due-badge { display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.72rem; font-weight: 700; padding: 0.25rem 0.65rem; border-radius: 999px; white-space: nowrap; }
        .due-overdue  { background: var(--red-lt);   color: var(--red);    border: 1px solid #fca5a5; }
        .due-today    { background: var(--amber-lt); color: var(--amber);  border: 1px solid #fcd34d; }
        .due-tomorrow { background: var(--blue-lt);  color: var(--blue);   border: 1px solid #bfdbfe; }
        .due-upcoming { background: var(--gray-100); color: var(--gray-500); border: 1px solid var(--gray-200); }

        .btn-checkout { background: var(--red); color: var(--white); font-family: inherit; font-size: 0.8125rem; font-weight: 700; border: none; border-radius: 0.45rem; padding: 0.5rem 1.1rem; cursor: pointer; transition: background 0.15s; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.35rem; }
        .btn-checkout:hover { background: var(--red-mid); }
        .btn-checkout svg { width: 14px; height: 14px; }

        /* ══ EMPTY STATE ══ */
        .empty-block { text-align: center; padding: 3.5rem 2rem; }
        .empty-icon-ring { width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.1rem; }
        .empty-block h3 { font-size: 1rem; font-weight: 700; color: var(--navy); margin-bottom: 0.3rem; }
        .empty-block p { font-size: 0.875rem; color: var(--gray-400); margin-bottom: 1rem; }
        .btn-clear-filter { background: var(--navy-pale); color: var(--navy); border: 1px solid #c8daee; font-family: inherit; font-size: 0.875rem; font-weight: 600; border-radius: 0.5rem; padding: 0.5rem 1.25rem; cursor: pointer; }

        /* ══ MODAL ══ */
        .modal-overlay { display: none; position: fixed; inset: 0; z-index: 200; background: rgba(10,31,59,0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1.5rem; }
        .modal-overlay.visible { display: flex; }

        .modal-card { background: var(--white); border-radius: 1.125rem; max-width: 540px; width: 100%; box-shadow: 0 20px 60px rgba(15,45,82,0.25); animation: popIn 0.25s cubic-bezier(0.34,1.56,0.64,1); overflow: hidden; max-height: 90vh; overflow-y: auto; }
        @keyframes popIn { from { transform: scale(0.88); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .modal-hdr { background: var(--navy-dark); padding: 1.25rem 1.75rem; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1; }
        .modal-hdr-left { display: flex; align-items: center; gap: 0.75rem; }
        .modal-hdr-icon { width: 34px; height: 34px; border-radius: 0.45rem; background: rgba(255,255,255,0.12); display: flex; align-items: center; justify-content: center; }
        .modal-hdr-icon svg { width: 17px; height: 17px; color: var(--white); }
        .modal-title { font-size: 0.9375rem; font-weight: 700; color: var(--white); }
        .modal-sub { font-size: 0.75rem; color: rgba(255,255,255,0.5); margin-top: 0.1rem; }
        .modal-close { width: 28px; height: 28px; border-radius: 50%; background: rgba(255,255,255,0.12); border: none; color: rgba(255,255,255,0.7); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1rem; transition: background 0.15s; }
        .modal-close:hover { background: rgba(255,255,255,0.22); color: var(--white); }

        .modal-body { padding: 1.5rem 1.75rem; }

        .modal-guest-row { display: flex; align-items: center; gap: 1rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--gray-100); margin-bottom: 1.25rem; }
        .modal-av { width: 48px; height: 48px; border-radius: 50%; background: var(--red-lt); color: var(--red); font-size: 1.125rem; font-weight: 700; display: flex; align-items: center; justify-content: center; border: 2px solid #fca5a5; flex-shrink: 0; }
        .modal-guest-name { font-size: 1.0625rem; font-weight: 700; color: var(--navy); }
        .modal-guest-sub { font-size: 0.8125rem; color: var(--gray-500); margin-top: 0.15rem; }

        .modal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem; margin-bottom: 1.25rem; }
        .mgrid-item { background: var(--gray-50); border: 1px solid var(--gray-100); border-radius: 0.55rem; padding: 0.65rem 0.875rem; }
        .mgrid-label { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--gray-400); margin-bottom: 0.2rem; }
        .mgrid-value { font-size: 0.875rem; font-weight: 600; color: var(--gray-800); }

        /* Bill block */
        .bill-block { background: var(--navy-dark); border-radius: 0.65rem; padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; }
        .bill-label { font-size: 0.875rem; font-weight: 600; color: rgba(255,255,255,0.7); }
        .bill-amount { font-size: 1.5rem; font-weight: 700; color: var(--white); letter-spacing: -0.02em; }
        .bill-currency { font-size: 0.875rem; color: rgba(255,255,255,0.5); margin-right: 0.25rem; }

        .payment-status { display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.55rem; border-radius: 999px; margin-top: 0.4rem; }
        .ps-completed { background: var(--green-lt); color: var(--green-mid); border: 1px solid #86efac; }
        .ps-pending   { background: var(--amber-lt); color: var(--amber);     border: 1px solid #fcd34d; }
        .ps-refunded  { background: var(--blue-lt);  color: var(--blue);      border: 1px solid #bfdbfe; }

        /* Consent */
        .consent-block { background: var(--red-lt); border: 1.5px solid #fca5a5; border-radius: 0.65rem; padding: 1rem 1.25rem; margin-bottom: 1.25rem; display: flex; align-items: flex-start; gap: 0.875rem; }
        .consent-block input[type="checkbox"] { width: 18px; height: 18px; min-width: 18px; accent-color: var(--red); margin-top: 1px; cursor: pointer; }
        .consent-text { font-size: 0.875rem; color: var(--gray-700); line-height: 1.55; }
        .consent-text strong { font-weight: 600; color: var(--red-mid); }

        .btn-confirm-co { width: 100%; background: var(--red); color: var(--white); font-family: inherit; font-size: 1rem; font-weight: 700; border: none; border-radius: 0.6rem; padding: 0.875rem; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 0.5rem; transition: background 0.15s; opacity: 0.4; pointer-events: none; }
        .btn-confirm-co.enabled { opacity: 1; pointer-events: auto; }
        .btn-confirm-co.enabled:hover { background: var(--red-mid); }
        .btn-confirm-co svg { width: 18px; height: 18px; }

        .checkout-note { margin-top: 0.875rem; display: flex; align-items: flex-start; gap: 0.5rem; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 0.5rem; padding: 0.75rem 0.875rem; font-size: 0.78rem; color: var(--gray-500); line-height: 1.5; }
        .checkout-note svg { width: 14px; height: 14px; flex-shrink: 0; margin-top: 1px; color: var(--navy-mid); }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 768px) {
            :root { --sidebar-w: 0px; }
            .sidebar { display: none; }
            .topbar { left: 0; }
            .content { padding: 1.25rem; }
        }
    </style>
</head>
<body>

@php
    $parts = explode(' ', auth()->user()->name);
    $userInitials = strtoupper(substr($parts[0], 0, 1)) . (isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) : '');
    $userRole = ucfirst(str_replace('_', ' ', auth()->user()->role));
@endphp

<form method="POST" action="{{ route('logout') }}" id="logout-form">@csrf</form>

<!-- ══════ SIDEBAR ══════ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('home') }}" class="brand-logo">Hako<span>Stay</span></a>
        <div class="brand-role">Front Desk Portal</div>
    </div>

    <nav class="sidebar-nav">
        <span class="nav-section-label">Main</span>

        <a href="{{ route('frontdash') }}" class="nav-link">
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
            @if($pendingCheckins > 0)
            <span class="nav-badge">{{ $pendingCheckins }}</span>
            @endif
        </a>

        <a href="{{ route('recordcheckout') }}" class="nav-link active">
            <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Record Check-Out
            @if($pendingCheckouts > 0)
            <span class="nav-badge">{{ $pendingCheckouts }}</span>
            @endif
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

    <div class="sidebar-footer">
        <div class="staff-card">
            <div class="staff-avatar">{{ $userInitials }}</div>
            <div class="staff-info">
                <div class="staff-name">{{ auth()->user()->name }}</div>
                <div class="staff-role">{{ $userRole }}</div>
            </div>
            <div class="staff-status"></div>
        </div>
        <button type="button" onclick="document.getElementById('logout-form').submit()" style="
            margin-top:10px; width:100%; display:flex; align-items:center; gap:8px; padding:8px 12px;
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
    </div>
</aside>

<!-- ══════ TOPBAR ══════ -->
<div class="topbar">
    <div class="topbar-left">
        <span class="topbar-title">Record Check-Out</span>
    </div>
    <div class="topbar-right">
        <a href="{{ route('frontdash') }}" class="topbar-btn" title="Back to Dashboard">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        </a>
    </div>
</div>

<!-- ══════ MAIN ══════ -->
<div class="main">
    <div class="content">

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="flash flash-success">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="flash flash-error">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            {{ session('error') }}
        </div>
        @endif

        {{-- Search --}}
        <div class="search-card">
            <div class="search-row">
                <div class="search-input-wrap">
                    <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input id="search-input" class="search-input" type="text"
                        value="{{ $search ?? '' }}"
                        placeholder="Search by guest name, booking #, or room number…"
                        autocomplete="off">
                </div>
                @if($search)
                <button class="clear-btn" onclick="clearSearch()">Clear</button>
                @endif
            </div>
            <p class="search-hint">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Showing all checked-in guests ordered by check-out date. Type to filter instantly.
            </p>
        </div>

        {{-- Departures table --}}
        <div class="departures-card">
            <div class="card-toolbar">
                <div class="ct-left">
                    <span class="ct-title">Currently Checked In</span>
                    <span class="count-pill" id="visible-count">{{ $bookings->count() }}</span>
                </div>
                <span class="ct-date">{{ now()->format('l, d M Y') }}</span>
            </div>

            @if($bookings->isEmpty())
            <div class="empty-block">
                <div class="empty-icon-ring" style="background:var(--green-lt);border:2px solid #86efac;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:28px;height:28px;color:var(--green);">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3>No guests currently checked in</h3>
                <p>{{ $search ? 'No results for "' . e($search) . '".' : 'All rooms are currently vacant.' }}</p>
                @if($search)
                <button class="btn-clear-filter" onclick="clearSearch()">Clear filter</button>
                @endif
            </div>
            @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Booking #</th>
                            <th>Room</th>
                            <th>Checked In</th>
                            <th>Check-Out Date</th>
                            <th>Nights</th>
                            <th>Total</th>
                            <th>Due</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="departures-tbody">
                        @foreach($bookings as $booking)
                        @php
                            $nameParts = explode(' ', $booking->guest->name);
                            $av = strtoupper(substr($nameParts[0], 0, 1)) . (isset($nameParts[1]) ? strtoupper(substr($nameParts[1], 0, 1)) : '');
                            $nights = $booking->check_in_date->diffInDays($booking->check_out_date);
                            $ref = '#' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
                            $daysLeft = now()->startOfDay()->diffInDays($booking->check_out_date->startOfDay(), false);
                            $payStatus = $booking->payment->payment_status ?? 'pending';
                            $totalFmt = 'RM ' . number_format($booking->total_amount, 2);
                        @endphp
                        <tr class="departure-row"
                            data-search="{{ strtolower($booking->guest->name . ' ' . $booking->id . ' ' . $booking->room->room_number . ' ' . $booking->guest->email) }}">
                            <td>
                                <div class="guest-cell">
                                    <div class="table-av">{{ $av }}</div>
                                    <div>
                                        <div class="gc-name">{{ $booking->guest->name }}</div>
                                        <div class="gc-email">{{ $booking->guest->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="ref-badge">{{ $ref }}</span></td>
                            <td>
                                <div class="room-cell">
                                    <div class="rm-num">{{ $booking->room->room_number }}</div>
                                    <div class="rm-type">{{ $booking->room->roomType->type_name }}</div>
                                </div>
                            </td>
                            <td class="date-cell">{{ $booking->check_in_date->format('d M Y') }}</td>
                            <td class="date-cell">{{ $booking->check_out_date->format('d M Y') }}</td>
                            <td>{{ $nights }}{{ $nights === 1 ? ' night' : ' nights' }}</td>
                            <td style="font-weight:600;color:var(--gray-800);">{{ $totalFmt }}</td>
                            <td>
                                @if($daysLeft < 0)
                                    <span class="due-badge due-overdue">Overdue</span>
                                @elseif($daysLeft === 0)
                                    <span class="due-badge due-today">Due Today</span>
                                @elseif($daysLeft === 1)
                                    <span class="due-badge due-tomorrow">Tomorrow</span>
                                @else
                                    <span class="due-badge due-upcoming">{{ $daysLeft }}d left</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn-checkout"
                                    onclick="openModal(this)"
                                    data-id="{{ $booking->id }}"
                                    data-name="{{ $booking->guest->name }}"
                                    data-email="{{ $booking->guest->email }}"
                                    data-phone="{{ $booking->guest->phone ?? '' }}"
                                    data-room="{{ $booking->room->room_number }}"
                                    data-type="{{ $booking->room->roomType->type_name }}"
                                    data-checkin="{{ $booking->check_in_date->format('d M Y') }}"
                                    data-checkout="{{ $booking->check_out_date->format('d M Y') }}"
                                    data-nights="{{ $nights }}"
                                    data-ref="{{ $ref }}"
                                    data-total="{{ $totalFmt }}"
                                    data-paystatus="{{ $payStatus }}"
                                    data-av="{{ $av }}"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Check Out
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            {{-- No-results row shown by JS --}}
            <div id="no-results-row" style="display:none;" class="empty-block">
                <div class="empty-icon-ring" style="background:var(--navy-pale);border:2px solid #c8daee;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" style="width:28px;height:28px;color:var(--navy);">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                </div>
                <h3>No matches found</h3>
                <p>No guests matching your search. <button class="btn-clear-filter" onclick="clearSearch()">Clear filter</button></p>
            </div>
        </div>

    </div>
</div>

<!-- ══════ CHECK-OUT MODAL ══════ -->
<div class="modal-overlay" id="modal">
    <div class="modal-card">
        <div class="modal-hdr">
            <div class="modal-hdr-left">
                <div class="modal-hdr-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <div>
                    <div class="modal-title">Confirm Check-Out</div>
                    <div class="modal-sub" id="m-ref">—</div>
                </div>
            </div>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <div class="modal-body">
            <div class="modal-guest-row">
                <div class="modal-av" id="m-av">—</div>
                <div>
                    <div class="modal-guest-name" id="m-name">—</div>
                    <div class="modal-guest-sub" id="m-sub">—</div>
                </div>
            </div>

            <div class="modal-grid">
                <div class="mgrid-item">
                    <div class="mgrid-label">Room</div>
                    <div class="mgrid-value" id="m-room">—</div>
                </div>
                <div class="mgrid-item">
                    <div class="mgrid-label">Room Type</div>
                    <div class="mgrid-value" id="m-type">—</div>
                </div>
                <div class="mgrid-item">
                    <div class="mgrid-label">Check-In Date</div>
                    <div class="mgrid-value" id="m-checkin">—</div>
                </div>
                <div class="mgrid-item">
                    <div class="mgrid-label">Check-Out Date</div>
                    <div class="mgrid-value" id="m-checkout">—</div>
                </div>
            </div>

            <div class="bill-block">
                <div>
                    <div class="bill-label">Total Charged</div>
                    <div id="m-paystatus-badge" style="margin-top:0.3rem;"></div>
                </div>
                <div style="text-align:right;">
                    <div class="bill-amount" id="m-total">—</div>
                    <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);margin-top:0.15rem;" id="m-nights-label">—</div>
                </div>
            </div>

            <form method="POST" id="checkout-form" action="">
                @csrf
                <div class="consent-block">
                    <input type="checkbox" id="consent-chk" onchange="toggleConfirm()">
                    <span class="consent-text">
                        I confirm that <strong id="m-consent-name">the guest</strong> has settled all charges, returned the room key card, and the room is ready to be marked as <strong>Vacant Dirty</strong> for housekeeping.
                    </span>
                </div>

                <button type="submit" class="btn-confirm-co" id="btn-confirm-co">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Confirm Check-Out
                </button>
            </form>

            <div class="checkout-note">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                A farewell email will be sent to the guest and the room will be flagged to housekeeping as Vacant Dirty.
            </div>
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById('search-input');
    const rows        = document.querySelectorAll('.departure-row');
    const countEl     = document.getElementById('visible-count');
    const noResultsEl = document.getElementById('no-results-row');

    searchInput.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        let visible = 0;
        rows.forEach(row => {
            const match = !q || row.dataset.search.includes(q);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        if (countEl) countEl.textContent = visible;
        if (noResultsEl) noResultsEl.style.display = (q && visible === 0) ? '' : 'none';
    });

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    function clearSearch() {
        searchInput.value = '';
        searchInput.dispatchEvent(new Event('input'));
        searchInput.focus();
    }

    const payBadgeMap = {
        completed: '<span class="payment-status ps-completed">Paid in full</span>',
        pending:   '<span class="payment-status ps-pending">Payment pending</span>',
        refunded:  '<span class="payment-status ps-refunded">Refunded</span>',
    };

    function openModal(btn) {
        const d = btn.dataset;
        document.getElementById('m-av').textContent       = d.av;
        document.getElementById('m-name').textContent     = d.name;
        document.getElementById('m-sub').textContent      = d.email + (d.phone ? ' · ' + d.phone : '');
        document.getElementById('m-ref').textContent      = d.ref;
        document.getElementById('m-room').textContent     = 'Room ' + d.room;
        document.getElementById('m-type').textContent     = d.type;
        document.getElementById('m-checkin').textContent  = d.checkin;
        document.getElementById('m-checkout').textContent = d.checkout;
        document.getElementById('m-total').textContent    = d.total;
        document.getElementById('m-nights-label').textContent = d.nights + (d.nights === '1' ? ' night' : ' nights');
        document.getElementById('m-paystatus-badge').innerHTML = payBadgeMap[d.paystatus] || payBadgeMap['pending'];
        document.getElementById('m-consent-name').textContent = d.name;
        document.getElementById('checkout-form').action   = '/recordcheckout/' + d.id;

        // Reset checkbox + button
        document.getElementById('consent-chk').checked = false;
        document.getElementById('btn-confirm-co').classList.remove('enabled');

        document.getElementById('modal').classList.add('visible');
    }

    function closeModal() {
        document.getElementById('modal').classList.remove('visible');
    }

    function toggleConfirm() {
        const chk = document.getElementById('consent-chk').checked;
        document.getElementById('btn-confirm-co').classList.toggle('enabled', chk);
    }

    document.getElementById('modal').addEventListener('click', function (e) {
        if (e.target === this) closeModal();
    });

    window.addEventListener('load', () => {
        if (!document.getElementById('modal').classList.contains('visible')) {
            searchInput.focus();
        }
    });
</script>

<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
