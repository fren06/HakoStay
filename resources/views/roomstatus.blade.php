<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Room Status — HakoStay</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
            --navy:       #1E3A5F;
            --navy-dark:  #0d1f33;
            --navy-mid:   #162d4a;
            --navy-light: #2a5a9a;
            --navy-pale:  #e8f0f9;
            --navy-muted: rgba(255,255,255,0.12);
            --orange:     #E8651A;
            --green:      #16a34a;
            --green-lt:   #dcfce7;
            --amber:      #d97706;
            --amber-lt:   #fef3c7;
            --red:        #dc2626;
            --red-lt:     #fef2f2;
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

            --t-vc-bg:  #bbf7d0; --t-vc-bd:  #4ade80; --t-vc-tx:  #14532d;
            --t-vd-bg:  #fef08a; --t-vd-bd:  #facc15; --t-vd-tx:  #713f12;
            --t-occ-bg: #fecaca; --t-occ-bd: #f87171; --t-occ-tx: #7f1d1d;
            --t-mnt-bg: #e2e8f0; --t-mnt-bd: #94a3b8; --t-mnt-tx: #334155;
            --t-bkd-bg: #ede9fe; --t-bkd-bd: #a78bfa; --t-bkd-tx: #5b21b6;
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
            border: none; background: none; width: 100%; text-align: left;
            cursor: pointer; font-family: inherit;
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
            margin-left: auto; background: var(--orange); color: #fff;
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
        .staff-status { margin-left: auto; width: 8px; height: 8px; border-radius: 50%; background: var(--green); flex-shrink: 0; }

        /* ══════════ TOPBAR ══════════ */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: 60px; background: var(--white); border-bottom: 1px solid var(--gray-200);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; z-index: 40;
            box-shadow: 0 1px 4px rgba(30,58,95,0.06);
        }

        .topbar-left { display: flex; flex-direction: column; }
        .topbar-title { font-size: 1.25rem; font-weight: 700; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }

        .topbar-btn {
            width: 36px; height: 36px; border-radius: 0.45rem;
            border: 1px solid var(--gray-200); background: var(--white);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--gray-500); transition: background 0.15s, color 0.15s;
        }
        .topbar-btn:hover { background: var(--gray-50); color: var(--navy); }
        .topbar-btn svg { width: 17px; height: 17px; }

        /* ══════════ MAIN ══════════ */
        .main { margin-left: var(--sidebar-w); padding-top: 60px; flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .content { padding: 1.75rem 2rem; flex: 1; display: flex; flex-direction: column; gap: 1.25rem; }

        /* ── Control bar ── */
        .control-bar {
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
        }

        .control-left { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }

        .floor-tabs { display: flex; gap: 0.35rem; flex-wrap: wrap; }

        .floor-tab {
            font-family: inherit; font-size: 0.825rem; font-weight: 600;
            padding: 0.4rem 0.9rem; border-radius: 0.45rem; cursor: pointer;
            border: 1.5px solid var(--gray-200); background: var(--white);
            color: var(--gray-500); transition: all 0.15s;
        }
        .floor-tab:hover { border-color: var(--navy); color: var(--navy); background: var(--navy-pale); }
        .floor-tab.active { background: var(--navy); border-color: var(--navy); color: var(--white); box-shadow: 0 2px 6px rgba(30,58,95,0.25); }

        .filter-select {
            font-family: inherit; font-size: 0.825rem; font-weight: 600;
            padding: 0.4rem 2rem 0.4rem 0.75rem; border-radius: 0.45rem;
            border: 1.5px solid var(--gray-200); background: var(--white);
            color: var(--gray-600); cursor: pointer; outline: none; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 0.5rem center; background-size: 14px;
        }
        .filter-select:focus { border-color: var(--navy); }

        .control-right { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }

        .legend { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }
        .legend-item { display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; font-weight: 600; color: var(--gray-600); }
        .legend-dot { width: 12px; height: 12px; border-radius: 3px; flex-shrink: 0; }
        .legend-dot.vc  { background: var(--t-vc-bg);  border: 1.5px solid var(--t-vc-bd); }
        .legend-dot.vd  { background: var(--t-vd-bg);  border: 1.5px solid var(--t-vd-bd); }
        .legend-dot.occ { background: var(--t-occ-bg); border: 1.5px solid var(--t-occ-bd); }
        .legend-dot.mnt { background: var(--t-mnt-bg); border: 1.5px solid var(--t-mnt-bd); }
        .legend-dot.bkd { background: var(--t-bkd-bg); border: 1.5px solid var(--t-bkd-bd); }

        .timestamp { font-size: 0.72rem; color: var(--gray-400); display: flex; align-items: center; gap: 0.3rem; }
        .live-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--green); box-shadow: 0 0 0 2px rgba(22,163,74,0.25); display: inline-block; }

        /* ── Summary chips ── */
        .summary-row { display: flex; gap: 0.65rem; flex-wrap: wrap; }

        .summary-chip {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.45rem 0.875rem; border-radius: 999px;
            font-size: 0.78rem; font-weight: 700; border: 1.5px solid;
        }
        .summary-chip .chip-num { font-size: 1rem; font-weight: 700; }
        .chip-total { background: var(--gray-100); border-color: var(--gray-200); color: var(--gray-600); }
        .chip-vc  { background: var(--t-vc-bg);  border-color: var(--t-vc-bd);  color: var(--t-vc-tx); }
        .chip-vd  { background: var(--t-vd-bg);  border-color: var(--t-vd-bd);  color: var(--t-vd-tx); }
        .chip-occ { background: var(--t-occ-bg); border-color: var(--t-occ-bd); color: var(--t-occ-tx); }
        .chip-mnt { background: var(--t-mnt-bg); border-color: var(--t-mnt-bd); color: var(--t-mnt-tx); }
        .chip-bkd { background: var(--t-bkd-bg); border-color: var(--t-bkd-bd); color: var(--t-bkd-tx); }

        /* ── Floor section ── */
        .floor-section { display: flex; flex-direction: column; gap: 1rem; }

        .floor-card {
            background: var(--white); border: 1px solid var(--gray-200);
            border-radius: 0.875rem; overflow: hidden;
            box-shadow: 0 2px 8px rgba(30,58,95,0.05);
            transition: opacity 0.2s;
        }
        .floor-card.hidden { display: none; }

        .floor-header {
            padding: 0.875rem 1.5rem; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
            background: var(--gray-50);
        }

        .floor-label { font-size: 0.875rem; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 0.5rem; }
        .floor-label svg { width: 15px; height: 15px; color: var(--gray-400); }
        .floor-type-tag { font-size: 0.7rem; font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 999px; background: var(--navy-pale); color: var(--navy); }

        .floor-stats { display: flex; gap: 0.75rem; flex-wrap: wrap; }
        .fstat { font-size: 0.72rem; font-weight: 600; color: var(--gray-500); display: flex; align-items: center; gap: 0.25rem; }
        .fstat-dot { width: 8px; height: 8px; border-radius: 2px; flex-shrink: 0; }
        .fstat-dot.vc  { background: var(--t-vc-bd); }
        .fstat-dot.vd  { background: var(--t-vd-bd); }
        .fstat-dot.occ { background: var(--t-occ-bd); }
        .fstat-dot.mnt { background: var(--t-mnt-bd); }
        .fstat-dot.bkd { background: var(--t-bkd-bd); }

        /* ── Room grid ── */
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(68px, 1fr));
            gap: 0.625rem; padding: 1.25rem 1.5rem;
        }

        /* ── Room tile ── */
        .room-tile {
            aspect-ratio: 1;
            border-radius: 0.55rem;
            border: 2px solid;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            cursor: pointer; position: relative;
            transition: transform 0.12s, box-shadow 0.12s, opacity 0.15s;
            user-select: none;
        }
        .room-tile:hover { transform: translateY(-2px) scale(1.07); box-shadow: 0 6px 18px rgba(0,0,0,0.15); z-index: 10; }
        .room-tile.dimmed { opacity: 0.12; pointer-events: none; }

        .tile-num  { font-size: 0.875rem; font-weight: 700; line-height: 1; }
        .tile-icon { font-size: 0.7rem; margin-top: 0.2rem; line-height: 1; }

        .tile-vc  { background: var(--t-vc-bg);  border-color: var(--t-vc-bd);  color: var(--t-vc-tx); }
        .tile-vd  { background: var(--t-vd-bg);  border-color: var(--t-vd-bd);  color: var(--t-vd-tx); }
        .tile-occ { background: var(--t-occ-bg); border-color: var(--t-occ-bd); color: var(--t-occ-tx); }
        .tile-mnt { background: var(--t-mnt-bg); border-color: var(--t-mnt-bd); color: var(--t-mnt-tx); }
        .tile-bkd { background: var(--t-bkd-bg); border-color: var(--t-bkd-bd); color: var(--t-bkd-tx); }

        /* ── Tooltip ── */
        .tooltip {
            position: fixed; z-index: 100;
            background: var(--gray-800); color: var(--white);
            border-radius: 0.55rem; padding: 0.65rem 0.875rem;
            font-size: 0.78rem; line-height: 1.5;
            pointer-events: none;
            box-shadow: 0 8px 24px rgba(0,0,0,0.25);
            opacity: 0; transition: opacity 0.12s;
            max-width: 200px;
        }
        .tooltip.show { opacity: 1; }
        .tooltip-room { font-weight: 700; font-size: 0.875rem; margin-bottom: 0.25rem; }
        .tooltip-row  { display: flex; align-items: center; gap: 0.35rem; color: rgba(255,255,255,0.75); font-size: 0.75rem; }
        .tooltip-dot  { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; display: inline-block; }
        .dot-vc  { background: #4ade80; }
        .dot-vd  { background: #facc15; }
        .dot-occ { background: #f87171; }
        .dot-mnt { background: #94a3b8; }
        .dot-bkd { background: #a78bfa; }

        @keyframes spin { to { transform: rotate(360deg); } }
        .spin-icon { animation: spin 0.8s linear; }

        /* ── Status-change modal ── */
        .sm-overlay { display:none; position:fixed; inset:0; z-index:200; background:rgba(10,20,40,0.55); backdrop-filter:blur(3px); align-items:center; justify-content:center; padding:1.5rem; }
        .sm-overlay.open { display:flex; }
        .sm-card { background:var(--white); border-radius:0.875rem; width:100%; max-width:340px; box-shadow:0 20px 60px rgba(15,45,82,0.3); animation:smIn 0.2s cubic-bezier(0.34,1.56,0.64,1); overflow:hidden; }
        @keyframes smIn { from { transform:scale(0.88); opacity:0; } to { transform:scale(1); opacity:1; } }
        .sm-hdr { background:var(--navy-dark); padding:1rem 1.25rem; display:flex; align-items:center; justify-content:space-between; }
        .sm-room-num { font-size:1rem; font-weight:700; color:var(--white); }
        .sm-room-sub { font-size:0.75rem; color:rgba(255,255,255,0.45); margin-top:0.1rem; }
        .sm-close { background:rgba(255,255,255,0.1); border:none; color:rgba(255,255,255,0.7); width:28px; height:28px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:0.9rem; transition:background 0.15s; flex-shrink:0; }
        .sm-close:hover { background:rgba(255,255,255,0.22); color:var(--white); }
        .sm-body { padding:1.1rem 1.25rem 1.25rem; }
        .sm-sect { font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--gray-400); margin-bottom:0.4rem; }
        .sm-cur { display:inline-flex; align-items:center; gap:0.4rem; padding:0.3rem 0.75rem; border-radius:999px; font-size:0.8rem; font-weight:700; border:2px solid; margin-bottom:1rem; }
        .sm-opts { display:grid; grid-template-columns:1fr 1fr; gap:0.5rem; }
        .sm-opt { border:2px solid; border-radius:0.55rem; padding:0.6rem 0.75rem; cursor:pointer; display:flex; align-items:center; gap:0.45rem; font-family:inherit; font-size:0.8rem; font-weight:600; transition:filter 0.12s, transform 0.12s; }
        .sm-opt:hover:not(:disabled) { filter:brightness(0.9); transform:translateY(-1px); }
        .sm-opt.is-current { outline:2.5px solid var(--navy); outline-offset:1px; }
        .sm-opt:disabled { opacity:0.45; cursor:not-allowed; transform:none; }
        .sm-opt-vc  { background:var(--t-vc-bg);  border-color:var(--t-vc-bd);  color:var(--t-vc-tx); }
        .sm-opt-vd  { background:var(--t-vd-bg);  border-color:var(--t-vd-bd);  color:var(--t-vd-tx); }
        .sm-opt-occ { background:var(--t-occ-bg); border-color:var(--t-occ-bd); color:var(--t-occ-tx); }
        .sm-opt-mnt { background:var(--t-mnt-bg); border-color:var(--t-mnt-bd); color:var(--t-mnt-tx); }
        .sm-opt-bkd { background:var(--t-bkd-bg); border-color:var(--t-bkd-bd); color:var(--t-bkd-tx); }
        .sm-saving  { font-size:0.78rem; color:var(--gray-400); text-align:center; margin-top:0.65rem; display:none; }
        .sm-err     { font-size:0.78rem; color:var(--red); text-align:center; margin-top:0.65rem; padding:0.45rem 0.75rem; background:var(--red-lt); border-radius:0.4rem; border:1px solid #fca5a5; display:none; }
    </style>
</head>
<body>

@php
    $statusMap = [
        'vacant_clean' => ['key' => 'vc',  'label' => 'Vacant Clean', 'icon' => '✓', 'tile' => 'tile-vc',  'dot' => 'dot-vc'],
        'vacant_dirty' => ['key' => 'vd',  'label' => 'Vacant Dirty', 'icon' => '⚑', 'tile' => 'tile-vd',  'dot' => 'dot-vd'],
        'occupied'     => ['key' => 'occ', 'label' => 'Occupied',     'icon' => '●', 'tile' => 'tile-occ', 'dot' => 'dot-occ'],
        'maintenance'  => ['key' => 'mnt', 'label' => 'Maintenance',  'icon' => '⚙', 'tile' => 'tile-mnt', 'dot' => 'dot-mnt'],
        'booked'       => ['key' => 'bkd', 'label' => 'Booked',       'icon' => '◆', 'tile' => 'tile-bkd', 'dot' => 'dot-bkd'],
    ];

    $floorTypes = [1 => 'Hotel Rooms', 2 => 'Apartments', 3 => 'Apatel'];

    $totalRooms  = isset($counts) ? array_sum($counts) : 0;
    $counts      = $counts ?? ['occupied' => 0, 'vacant_clean' => 0, 'vacant_dirty' => 0, 'maintenance' => 0, 'booked' => 0];
@endphp

<!-- ═══════════ SIDEBAR ═══════════ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('frontdash') }}" class="brand-logo">Hako<span>Stay</span></a>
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
            @if(isset($pendingCheckins) && $pendingCheckins > 0)<span class="nav-badge">{{ $pendingCheckins }}</span>@endif
        </a>

        <a href="{{ route('recordcheckout') }}" class="nav-link">
            <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Record Check-Out
            @if(isset($pendingCheckouts) && $pendingCheckouts > 0)<span class="nav-badge">{{ $pendingCheckouts }}</span>@endif
        </a>

        <a href="{{ route('managebook') }}" class="nav-link">
            <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Manage Booking
        </a>

        <a href="{{ route('roomstatus') }}" class="nav-link active">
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
            <div class="staff-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 2)) }}</div>
            <div class="staff-info">
                <div class="staff-name">{{ auth()->user()->name ?? 'Staff' }}</div>
                <div class="staff-role">{{ ucfirst(str_replace('_', ' ', auth()->user()->role ?? 'front desk')) }}</div>
            </div>
            <div class="staff-status"></div>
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

<!-- ═══════════ TOPBAR ═══════════ -->
<header class="topbar">
    <div class="topbar-left">
        <div class="topbar-title">Live Room Status</div>
    </div>
    <div class="topbar-right">
        <button class="topbar-btn" title="Refresh" onclick="location.reload()">
            <svg id="refreshIcon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </button>
    </div>
</header>

<!-- ═══════════ MAIN ═══════════ -->
<main class="main">
    <div class="content">

        <!-- Control bar -->
        <div class="control-bar">
            <div class="control-left">
                <!-- Floor filter tabs -->
                <div class="floor-tabs">
                    <button class="floor-tab active" data-floor="all" onclick="filterFloor('all', this)">All Floors</button>
                    <button class="floor-tab" data-floor="1" onclick="filterFloor('1', this)">Floor 1</button>
                    <button class="floor-tab" data-floor="2" onclick="filterFloor('2', this)">Floor 2</button>
                    <button class="floor-tab" data-floor="3" onclick="filterFloor('3', this)">Floor 3</button>
                </div>

                <!-- Status filter -->
                <select class="filter-select" id="statusFilter" onchange="filterStatus()">
                    <option value="all">All Statuses</option>
                    <option value="vc">Vacant Clean</option>
                    <option value="vd">Vacant Dirty</option>
                    <option value="occ">Occupied</option>
                    <option value="bkd">Booked</option>
                    <option value="mnt">Maintenance</option>
                </select>
            </div>

            <div class="control-right">
                <div class="legend">
                    <div class="legend-item"><div class="legend-dot vc"></div> Vacant Clean</div>
                    <div class="legend-item"><div class="legend-dot vd"></div> Vacant Dirty</div>
                    <div class="legend-item"><div class="legend-dot occ"></div> Occupied</div>
                    <div class="legend-item"><div class="legend-dot bkd"></div> Booked</div>
                    <div class="legend-item"><div class="legend-dot mnt"></div> Maintenance</div>
                </div>
                <div class="timestamp">
                    <span class="live-dot"></span>
                    Live data
                </div>
            </div>
        </div>

        <!-- Summary chips -->
        <div class="summary-row">
            <div class="summary-chip chip-total">
                <span class="chip-num">{{ $totalRooms }}</span> Total Rooms
            </div>
            <div class="summary-chip chip-vc">
                <span class="chip-num">{{ $counts['vacant_clean'] }}</span> Vacant Clean
            </div>
            @if($counts['vacant_dirty'] > 0)
            <div class="summary-chip chip-vd">
                <span class="chip-num">{{ $counts['vacant_dirty'] }}</span> Vacant Dirty
            </div>
            @endif
            @if($counts['occupied'] > 0)
            <div class="summary-chip chip-occ">
                <span class="chip-num">{{ $counts['occupied'] }}</span> Occupied
            </div>
            @endif
            @if($counts['booked'] > 0)
            <div class="summary-chip chip-bkd">
                <span class="chip-num">{{ $counts['booked'] }}</span> Booked
            </div>
            @endif
            @if($counts['maintenance'] > 0)
            <div class="summary-chip chip-mnt">
                <span class="chip-num">{{ $counts['maintenance'] }}</span> Maintenance
            </div>
            @endif
        </div>

        <!-- Floor cards — all rendered at once -->
        <div class="floor-section" id="floorSection">

            @forelse($rooms as $floorNum => $floorRooms)
            @php
                $floorCounts = ['vc' => 0, 'vd' => 0, 'occ' => 0, 'mnt' => 0, 'bkd' => 0];
                foreach ($floorRooms as $room) {
                    $key = $statusMap[$room->status]['key'] ?? 'vc';
                    $floorCounts[$key]++;
                }
            @endphp

            <div class="floor-card" data-floor="{{ $floorNum }}">
                <div class="floor-header">
                    <div class="floor-label">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        Floor {{ $floorNum }}
                        <span class="floor-type-tag">{{ $floorTypes[$floorNum] ?? 'Rooms' }}</span>
                    </div>
                    <div class="floor-stats">
                        @foreach(['vc' => 'Vacant Clean', 'vd' => 'Vacant Dirty', 'occ' => 'Occupied', 'bkd' => 'Booked', 'mnt' => 'Maintenance'] as $k => $lbl)
                            @if($floorCounts[$k] > 0)
                            <div class="fstat">
                                <div class="fstat-dot {{ $k }}"></div>
                                {{ $floorCounts[$k] }} {{ $lbl }}
                            </div>
                            @endif
                        @endforeach
                        <div class="fstat" style="color:var(--gray-400)">{{ $floorRooms->count() }} rooms</div>
                    </div>
                </div>

                <div class="room-grid">
                    @foreach($floorRooms as $room)
                    @php
                        $meta = $statusMap[$room->status] ?? $statusMap['vacant_clean'];
                    @endphp
                    <div class="room-tile {{ $meta['tile'] }}"
                         data-id="{{ $room->id }}"
                         data-status="{{ $meta['key'] }}"
                         data-raw-status="{{ $room->status }}"
                         data-room="{{ $room->room_number }}"
                         data-floor="{{ $floorNum }}"
                         data-type="{{ $room->roomType->type_name ?? 'Room' }}"
                         data-label="{{ $meta['label'] }}"
                         onmouseenter="showTip(event, this)"
                         onmousemove="moveTip(event)"
                         onmouseleave="hideTip()"
                         onclick="openStatusModal(this)">
                        <span class="tile-num">{{ $room->room_number }}</span>
                        <span class="tile-icon">{{ $meta['icon'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:3rem;color:var(--gray-400);">
                No rooms found. Run <code>php artisan db:seed --class=RoomSeeder</code> to seed room data.
            </div>
            @endforelse

        </div><!-- /floor-section -->

    </div>
</main>

<!-- Status-change modal -->
<div class="sm-overlay" id="statusModal">
    <div class="sm-card">
        <div class="sm-hdr">
            <div>
                <div class="sm-room-num" id="sm-room">Room —</div>
                <div class="sm-room-sub" id="sm-sub">—</div>
            </div>
            <button class="sm-close" onclick="closeStatusModal()">✕</button>
        </div>
        <div class="sm-body">
            <div class="sm-sect">Current Status</div>
            <div class="sm-cur" id="sm-cur">—</div>

            <div class="sm-sect">Set Status To</div>
            <div class="sm-opts">
                <button class="sm-opt sm-opt-vc"  data-val="vacant_clean"  onclick="setStatus('vacant_clean')">✓ Vacant Clean</button>
                <button class="sm-opt sm-opt-vd"  data-val="vacant_dirty"  onclick="setStatus('vacant_dirty')">⚑ Vacant Dirty</button>
                <button class="sm-opt sm-opt-occ" data-val="occupied"      onclick="setStatus('occupied')">● Occupied</button>
            </div>
            <div class="sm-hint" id="sm-bkd-hint" style="display:none;font-size:0.74rem;color:var(--gray-400);margin-top:0.65rem;line-height:1.5;">
                Booked is set automatically when a reservation is made and clears on check-in or cancellation. Only override it manually if it's stuck.
            </div>
            <div class="sm-saving" id="sm-saving">Saving…</div>
            <div class="sm-err"    id="sm-err">Failed to update. Please try again.</div>
        </div>
    </div>
</div>

<!-- Tooltip -->
<div class="tooltip" id="tooltip"></div>

<script>
    /* ── Floor / status filters ── */
    let activeFloor  = 'all';
    let activeStatus = 'all';

    function filterFloor(floor, btn) {
        activeFloor = floor;
        document.querySelectorAll('.floor-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
    }

    function filterStatus() {
        activeStatus = document.getElementById('statusFilter').value;
        applyFilters();
    }

    function applyFilters() {
        document.querySelectorAll('.floor-card').forEach(card => {
            const floorMatch = activeFloor === 'all' || card.dataset.floor === activeFloor;
            card.classList.toggle('hidden', !floorMatch);
            if (floorMatch) {
                card.querySelectorAll('.room-tile').forEach(tile => {
                    const statusMatch = activeStatus === 'all' || tile.dataset.status === activeStatus;
                    tile.classList.toggle('dimmed', !statusMatch);
                });
            }
        });
    }

    /* ── Tooltip ── */
    const tip = document.getElementById('tooltip');
    const dotClass = { vc:'dot-vc', vd:'dot-vd', occ:'dot-occ', mnt:'dot-mnt', bkd:'dot-bkd' };

    function showTip(e, el) {
        tip.innerHTML = `
            <div class="tooltip-room">Room ${el.dataset.room}</div>
            <div class="tooltip-row">${el.dataset.type}</div>
            <div class="tooltip-row">
                <span class="tooltip-dot ${dotClass[el.dataset.status] || ''}"></span>
                ${el.dataset.label}
            </div>
            <div class="tooltip-row" style="margin-top:0.35rem;color:rgba(255,255,255,0.45);font-size:0.7rem;">Click to change status</div>
        `;
        moveTip(e);
        tip.classList.add('show');
    }

    function moveTip(e) {
        const x = e.clientX + 14, y = e.clientY - 10;
        tip.style.left = (x + 200 > window.innerWidth ? x - 214 : x) + 'px';
        tip.style.top  = (y + 100 > window.innerHeight ? y - 100 : y) + 'px';
    }

    function hideTip() { tip.classList.remove('show'); }

    /* ── Status change modal ── */
    const STATUS = {
        vacant_clean:  { key:'vc',  label:'Vacant Clean',  icon:'✓', tile:'tile-vc',  dot:'dot-vc'  },
        vacant_dirty:  { key:'vd',  label:'Vacant Dirty',  icon:'⚑', tile:'tile-vd',  dot:'dot-vd'  },
        occupied:      { key:'occ', label:'Occupied',       icon:'●', tile:'tile-occ', dot:'dot-occ' },
        maintenance:   { key:'mnt', label:'Maintenance',    icon:'⚙', tile:'tile-mnt', dot:'dot-mnt' },
        booked:        { key:'bkd', label:'Booked',         icon:'◆', tile:'tile-bkd', dot:'dot-bkd' },
    };
    const TILE_CLASSES = ['tile-vc','tile-vd','tile-occ','tile-mnt','tile-bkd'];
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    let _tile = null;

    function openStatusModal(el) {
        hideTip();
        _tile = el;
        const cur = el.dataset.rawStatus || 'vacant_clean';
        const cfg = STATUS[cur] || STATUS.vacant_clean;

        document.getElementById('sm-room').textContent = 'Room ' + el.dataset.room;
        document.getElementById('sm-sub').textContent  = el.dataset.type + ' · Floor ' + el.dataset.floor;

        const curEl = document.getElementById('sm-cur');
        curEl.textContent  = cfg.icon + ' ' + cfg.label;
        curEl.className    = 'sm-cur sm-opt-' + cfg.key;

        document.querySelectorAll('.sm-opt').forEach(btn => {
            btn.disabled = false;
            btn.classList.toggle('is-current', btn.dataset.val === cur);
        });

        document.getElementById('sm-bkd-hint').style.display = cur === 'booked' ? 'block' : 'none';
        document.getElementById('sm-saving').style.display = 'none';
        document.getElementById('sm-err').style.display    = 'none';
        document.getElementById('statusModal').classList.add('open');
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.remove('open');
        _tile = null;
    }

    function setStatus(newStatus) {
        if (!_tile) return;
        const roomId = _tile.dataset.id;
        if (_tile.dataset.rawStatus === newStatus) { closeStatusModal(); return; }

        const savingEl = document.getElementById('sm-saving');
        const errEl    = document.getElementById('sm-err');
        document.querySelectorAll('.sm-opt').forEach(b => b.disabled = true);
        savingEl.style.display = 'block';
        errEl.style.display    = 'none';

        fetch(`/rooms/${roomId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ status: newStatus }),
        })
        .then(r => r.ok ? r.json() : Promise.reject())
        .then(() => {
            const cfg = STATUS[newStatus];
            // Update tile appearance
            TILE_CLASSES.forEach(c => _tile.classList.remove(c));
            _tile.classList.add(cfg.tile);
            _tile.dataset.rawStatus = newStatus;
            _tile.dataset.status    = cfg.key;
            _tile.dataset.label     = cfg.label;
            _tile.querySelector('.tile-icon').textContent = cfg.icon;
            // Re-apply filters so dimming stays consistent
            applyFilters();
            closeStatusModal();
        })
        .catch(() => {
            document.querySelectorAll('.sm-opt').forEach(b => b.disabled = false);
            savingEl.style.display = 'none';
            errEl.style.display    = 'block';
        });
    }

    // Close modal on overlay click or Escape
    document.getElementById('statusModal').addEventListener('click', e => {
        if (e.target === e.currentTarget) closeStatusModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeStatusModal(); });
</script>

<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
