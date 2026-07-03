<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Booking — HakoStay</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet"/>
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
            --purple:     #7c3aed;
            --purple-lt:  #f5f3ff;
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
        .nav-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 0.875rem; border-radius: 0.55rem; color: rgba(255,255,255,0.65); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: background 0.15s, color 0.15s; position: relative; cursor: pointer; border: none; background: none; width: 100%; text-align: left; font-family: inherit; }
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
        .topbar-btn { width: 36px; height: 36px; border-radius: 0.45rem; border: 1px solid var(--gray-200); background: var(--white); display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--gray-500); transition: background 0.15s; }
        .topbar-btn:hover { background: var(--gray-50); color: var(--navy); }
        .topbar-btn svg { width: 17px; height: 17px; }

        /* ══ MAIN ══ */
        .main { margin-left: var(--sidebar-w); padding-top: 60px; flex: 1; min-width: 0; }
        .content { padding: 2rem 2rem 3rem; }

        /* ══ FLASH ══ */
        .flash { border-radius: 0.65rem; padding: 0.9rem 1.25rem; margin-bottom: 1.5rem; font-size: 0.875rem; font-weight: 500; display: flex; align-items: center; gap: 0.6rem; }
        .flash-success { background: var(--green-lt); color: #14532d; border: 1px solid #86efac; }
        .flash-error   { background: var(--red-lt);   color: #7f1d1d; border: 1px solid #fca5a5; }
        .flash svg { width: 17px; height: 17px; flex-shrink: 0; }

        /* ══ FILTER BAR ══ */
        .filter-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: 0.875rem; padding: 1.1rem 1.5rem; box-shadow: 0 2px 8px rgba(15,45,82,0.05); margin-bottom: 1.5rem; }
        .filter-row { display: flex; gap: 0.65rem; align-items: center; flex-wrap: wrap; }
        .search-wrap { flex: 1; min-width: 200px; position: relative; display: flex; align-items: center; }
        .search-icon { position: absolute; left: 0.875rem; width: 16px; height: 16px; color: var(--gray-400); pointer-events: none; flex-shrink: 0; }
        .search-input { width: 100%; font-family: inherit; font-size: 0.9rem; color: var(--gray-800); background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 0.5rem; padding: 0.65rem 0.875rem 0.65rem 2.5rem; outline: none; transition: border-color 0.15s, box-shadow 0.15s; }
        .search-input:focus { border-color: var(--navy); background: var(--white); box-shadow: 0 0 0 3px rgba(15,45,82,0.1); }
        .filter-select { font-family: inherit; font-size: 0.875rem; color: var(--gray-700); background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 0.5rem; padding: 0.65rem 2.25rem 0.65rem 0.875rem; outline: none; cursor: pointer; -webkit-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.6rem center; background-size: 15px; transition: border-color 0.15s; white-space: nowrap; }
        .filter-select:focus { border-color: var(--navy); background-color: var(--white); }
        .btn-filter { font-family: inherit; font-size: 0.875rem; font-weight: 600; background: var(--navy); color: var(--white); border: none; border-radius: 0.5rem; padding: 0.65rem 1.25rem; cursor: pointer; display: flex; align-items: center; gap: 0.4rem; white-space: nowrap; transition: background 0.15s; }
        .btn-filter:hover { background: var(--navy-mid); }
        .btn-filter svg { width: 15px; height: 15px; }
        .btn-clear { font-family: inherit; font-size: 0.875rem; font-weight: 500; color: var(--gray-500); background: var(--white); border: 1.5px solid var(--gray-200); border-radius: 0.5rem; padding: 0.65rem 1rem; cursor: pointer; transition: background 0.15s; text-decoration: none; display: inline-flex; align-items: center; }
        .btn-clear:hover { background: var(--gray-50); color: var(--gray-700); }

        /* ══ TABLE CARD ══ */
        .table-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: 0.875rem; box-shadow: 0 2px 8px rgba(15,45,82,0.05); overflow: hidden; }
        .table-head-bar { padding: 1rem 1.5rem; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; justify-content: space-between; }
        .table-head-left { display: flex; align-items: center; gap: 0.65rem; }
        .table-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .table-title { font-size: 0.9375rem; font-weight: 700; color: var(--navy); }
        .count-pill { font-size: 0.75rem; font-weight: 600; color: var(--gray-500); background: var(--gray-100); padding: 0.2rem 0.6rem; border-radius: 999px; }

        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 0.65rem 1rem; text-align: left; font-size: 0.69rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--gray-400); background: var(--gray-50); border-bottom: 1px solid var(--gray-200); white-space: nowrap; }
        tbody tr { border-bottom: 1px solid var(--gray-100); transition: background 0.12s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }
        tbody td { padding: 0.8rem 1rem; font-size: 0.875rem; color: var(--gray-700); vertical-align: middle; }

        .guest-cell { display: flex; align-items: center; gap: 0.6rem; }
        .guest-av { width: 34px; height: 34px; border-radius: 50%; background: var(--navy-pale); border: 1.5px solid #c8daee; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: var(--navy); flex-shrink: 0; }
        .guest-name { font-weight: 600; color: var(--gray-800); font-size: 0.875rem; line-height: 1.2; }
        .guest-email { font-size: 0.73rem; color: var(--gray-400); margin-top: 0.1rem; }
        .ref-pill { font-size: 0.8rem; font-weight: 700; color: var(--navy); font-variant-numeric: tabular-nums; }
        .room-num { font-weight: 700; color: var(--navy); font-size: 0.875rem; }
        .room-type-lbl { font-size: 0.72rem; color: var(--gray-400); margin-top: 0.1rem; }
        .date-val { white-space: nowrap; }
        .nights-val { font-weight: 600; color: var(--gray-600); }

        /* Status badges */
        .badge { display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.69rem; font-weight: 700; padding: 0.22rem 0.6rem; border-radius: 999px; white-space: nowrap; }
        .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }
        .badge-confirmed  { color: var(--blue);     background: var(--blue-lt);  }
        .badge-confirmed::before  { background: var(--blue); }
        .badge-checkedin  { color: var(--green);    background: var(--green-lt); }
        .badge-checkedin::before  { background: var(--green); }
        .badge-checkedout { color: var(--gray-500); background: var(--gray-100); }
        .badge-checkedout::before { background: var(--gray-400); }
        .badge-cancelled  { color: var(--red);      background: var(--red-lt);  }
        .badge-cancelled::before  { background: var(--red); }

        /* Source badges */
        .src-badge { display: inline-block; font-size: 0.68rem; font-weight: 600; padding: 0.2rem 0.5rem; border-radius: 0.3rem; }
        .src-website { color: var(--navy-mid); background: var(--navy-pale); }
        .src-phone   { color: #92400e;         background: var(--amber-lt); }
        .src-email   { color: #5b21b6;         background: var(--purple-lt); }
        .src-ota     { color: #065f46;         background: #d1fae5; }

        /* Action buttons */
        .btn-edit { font-family: inherit; font-size: 0.78rem; font-weight: 600; padding: 0.32rem 0.8rem; border-radius: 0.4rem; border: 1.5px solid var(--navy); color: var(--navy); background: var(--white); cursor: pointer; transition: background 0.15s; white-space: nowrap; }
        .btn-edit:hover { background: var(--navy-pale); }
        .btn-view-only { font-family: inherit; font-size: 0.78rem; font-weight: 600; padding: 0.32rem 0.8rem; border-radius: 0.4rem; border: 1.5px solid var(--gray-200); color: var(--gray-500); background: var(--white); cursor: pointer; transition: background 0.15s; white-space: nowrap; }
        .btn-view-only:hover { background: var(--gray-50); }

        /* No matches */
        .no-matches { display: none; text-align: center; padding: 2rem 1rem; color: var(--gray-400); font-size: 0.875rem; border-top: 1px solid var(--gray-100); }

        /* Pagination */
        .pag-wrap { padding: 1rem 1.5rem; border-top: 1px solid var(--gray-100); display: flex; align-items: center; justify-content: space-between; font-size: 0.8125rem; color: var(--gray-500); gap: 1rem; flex-wrap: wrap; }
        .pag-btns { display: flex; gap: 0.4rem; align-items: center; }
        .pag-btn { display: inline-flex; align-items: center; padding: 0.38rem 0.75rem; border-radius: 0.4rem; font-size: 0.8125rem; font-weight: 500; text-decoration: none; border: 1px solid var(--gray-200); color: var(--navy); transition: background 0.12s; }
        .pag-btn:hover { background: var(--navy-pale); }
        .pag-btn.disabled { color: var(--gray-300); cursor: not-allowed; pointer-events: none; }
        .pag-info { font-size: 0.8125rem; color: var(--gray-500); }

        /* ══ EDIT MODAL ══ */
        .modal-overlay { position: fixed; inset: 0; background: rgba(10,31,59,0.55); z-index: 200; display: none; align-items: center; justify-content: center; padding: 1rem; backdrop-filter: blur(3px); }
        .modal-overlay.open { display: flex; }
        .modal-box { background: var(--white); border-radius: 1.1rem; max-width: 580px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 24px 80px rgba(10,31,59,0.3); animation: popIn 0.2s cubic-bezier(0.34,1.56,0.64,1); }
        @keyframes popIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }

        .modal-hdr { background: var(--navy); padding: 1.25rem 1.5rem; border-radius: 1.1rem 1.1rem 0 0; display: flex; align-items: center; justify-content: space-between; }
        .modal-hdr-left { display: flex; align-items: center; gap: 0.875rem; }
        .modal-av { width: 44px; height: 44px; border-radius: 50%; background: var(--navy-light); border: 2px solid rgba(255,255,255,0.25); display: flex; align-items: center; justify-content: center; font-size: 0.9375rem; font-weight: 700; color: var(--white); flex-shrink: 0; }
        .modal-guest-name { font-size: 1rem; font-weight: 700; color: var(--white); }
        .modal-guest-sub { font-size: 0.78rem; color: rgba(255,255,255,0.5); margin-top: 0.15rem; }
        .modal-close { width: 30px; height: 30px; border-radius: 50%; background: rgba(255,255,255,0.12); border: none; color: rgba(255,255,255,0.65); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.15s; flex-shrink: 0; }
        .modal-close:hover { background: rgba(255,255,255,0.22); color: white; }
        .modal-close svg { width: 15px; height: 15px; }

        .modal-body { padding: 1.5rem; }

        .contact-row { display: flex; gap: 2rem; margin-bottom: 1.25rem; padding-bottom: 1.25rem; border-bottom: 1px solid var(--gray-100); flex-wrap: wrap; }
        .contact-item { display: flex; flex-direction: column; gap: 0.2rem; }
        .c-label { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--gray-400); }
        .c-value { font-size: 0.875rem; font-weight: 500; color: var(--gray-700); }

        .form-sec-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.07em; color: var(--gray-400); margin-bottom: 0.75rem; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem; }
        .form-group { display: flex; flex-direction: column; gap: 0.35rem; }
        .form-group.full { grid-column: 1 / -1; }
        .form-label { font-size: 0.78rem; font-weight: 600; color: var(--gray-600); }
        .form-input, .form-select { font-family: inherit; font-size: 0.9rem; color: var(--gray-800); background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 0.5rem; padding: 0.65rem 0.875rem; outline: none; transition: border-color 0.15s, box-shadow 0.15s; width: 100%; }
        .form-input:focus, .form-select:focus { border-color: var(--blue); background: var(--white); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .form-input:disabled, .form-select:disabled { background: var(--gray-100); color: var(--gray-400); cursor: not-allowed; }

        .recalc-strip { background: var(--navy-pale); border: 1px solid #c8daee; border-radius: 0.55rem; padding: 0.75rem 1rem; display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; font-size: 0.875rem; }
        .recalc-strip span { color: var(--gray-600); }
        .recalc-total { font-weight: 700; color: var(--navy); font-size: 1rem; }

        .readonly-notice { background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 0.55rem; padding: 0.75rem 1rem; font-size: 0.8125rem; color: var(--gray-500); text-align: center; margin-bottom: 1.25rem; }

        .modal-action-row { display: flex; gap: 0.75rem; align-items: center; margin-bottom: 1.25rem; }
        .btn-save { font-family: inherit; font-size: 0.9rem; font-weight: 600; background: var(--blue); color: var(--white); border: none; border-radius: 0.5rem; padding: 0.7rem 1.5rem; cursor: pointer; display: flex; align-items: center; gap: 0.4rem; transition: background 0.15s; box-shadow: 0 2px 8px rgba(37,99,235,0.25); }
        .btn-save:hover { background: #1d4ed8; }
        .btn-save svg { width: 15px; height: 15px; }

        .btn-cancel-booking { font-family: inherit; font-size: 0.875rem; font-weight: 600; background: var(--white); color: var(--red); border: 1.5px solid var(--red); border-radius: 0.5rem; padding: 0.6rem 1.25rem; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; transition: background 0.15s; }
        .btn-cancel-booking:hover { background: var(--red-lt); }
        .btn-cancel-booking svg { width: 14px; height: 14px; }
        .btn-cancel-booking:disabled { opacity: 0.4; cursor: not-allowed; }
        .btn-cancel-booking:disabled:hover { background: var(--white); }
        .refund-banner { background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 0.65rem; padding: 0.875rem 1rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
        .refund-banner-text { font-size: 0.875rem; color: #166534; }
        .btn-refund { font-family: inherit; font-size: 0.875rem; font-weight: 600; background: #16a34a; color: var(--white); border: none; border-radius: 0.5rem; padding: 0.55rem 1.1rem; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem; transition: background 0.15s; white-space: nowrap; }
        .btn-refund:hover { background: #15803d; }
        .btn-refund svg { width: 14px; height: 14px; }
        html[data-theme="dark"] .refund-banner { background: rgba(22,163,74,0.12); border-color: rgba(134,239,172,0.3); }
        html[data-theme="dark"] .refund-banner-text { color: #86efac; }

        /* New Booking button */
        .btn-new-booking { font-family: inherit; font-size: 0.875rem; font-weight: 600; background: var(--orange); color: var(--white); border: none; border-radius: 0.5rem; padding: 0.55rem 1.1rem; cursor: pointer; display: flex; align-items: center; gap: 0.4rem; transition: background 0.15s; white-space: nowrap; box-shadow: 0 2px 8px rgba(234,108,0,0.3); }
        .btn-new-booking:hover { background: #c55700; }
        .btn-new-booking svg { width: 16px; height: 16px; }

        /* Source field in create form */
        .form-select { font-family: inherit; font-size: 0.9rem; color: var(--gray-800); background: var(--gray-50); border: 1.5px solid var(--gray-200); border-radius: 0.5rem; padding: 0.65rem 2.25rem 0.65rem 0.875rem; outline: none; transition: border-color 0.15s, box-shadow 0.15s; width: 100%; -webkit-appearance: none; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.6rem center; background-size: 14px; }
        .form-select:focus { border-color: var(--blue); background-color: var(--white); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }

        /* Create modal orange header */
        .modal-hdr-orange { background: var(--orange); }
        .modal-hdr-orange .modal-guest-name { color: var(--white); }
        .modal-hdr-orange .modal-guest-sub  { color: rgba(255,255,255,0.65); }

        /* Create submit button */
        .btn-create { font-family: inherit; font-size: 0.9rem; font-weight: 600; background: var(--orange); color: var(--white); border: none; border-radius: 0.5rem; padding: 0.7rem 1.5rem; cursor: pointer; display: flex; align-items: center; gap: 0.4rem; transition: background 0.15s; box-shadow: 0 2px 8px rgba(234,108,0,0.25); }
        .btn-create:hover { background: #c55700; }
        .btn-create svg { width: 15px; height: 15px; }

        /* ══ CANCEL CONFIRM MODAL ══ */
        .cconfirm-box { background: var(--white); border-radius: 1rem; max-width: 420px; width: 100%; box-shadow: 0 24px 80px rgba(10,31,59,0.3); animation: popIn 0.2s cubic-bezier(0.34,1.56,0.64,1); overflow: hidden; }
        .cconfirm-icon-wrap { display: flex; justify-content: center; padding: 2rem 2rem 0; }
        .cconfirm-icon { width: 60px; height: 60px; border-radius: 50%; background: var(--red-lt); display: flex; align-items: center; justify-content: center; }
        .cconfirm-icon svg { width: 28px; height: 28px; color: var(--red); }
        .cconfirm-body { padding: 1.25rem 2rem 2rem; text-align: center; }
        .cconfirm-title { font-size: 1.125rem; font-weight: 700; color: var(--gray-800); margin-bottom: 0.5rem; }
        .cconfirm-desc { font-size: 0.875rem; color: var(--gray-500); line-height: 1.6; margin-bottom: 1.5rem; }
        .cconfirm-ref { font-weight: 700; color: var(--navy); }
        .cconfirm-btns { display: flex; gap: 0.75rem; }
        .btn-confirm-yes { flex: 1; font-family: inherit; font-size: 0.9rem; font-weight: 700; background: var(--red); color: var(--white); border: none; border-radius: 0.5rem; padding: 0.75rem; cursor: pointer; transition: background 0.15s; }
        .btn-confirm-yes:hover { background: #b91c1c; }
        .btn-confirm-no { flex: 1; font-family: inherit; font-size: 0.9rem; font-weight: 600; background: var(--white); color: var(--gray-600); border: 1.5px solid var(--gray-200); border-radius: 0.5rem; padding: 0.75rem; cursor: pointer; transition: background 0.15s; }
        .btn-confirm-no:hover { background: var(--gray-50); }

        /* ══ SUCCESS TOAST ══ */
        .toast-overlay { position: fixed; inset: 0; z-index: 600; display: flex; align-items: center; justify-content: center; pointer-events: none; }
        .toast-box { background: var(--white); border-radius: 1rem; padding: 1.5rem 1.75rem; box-shadow: 0 20px 60px rgba(10,31,59,0.22); display: flex; align-items: flex-start; gap: 1rem; max-width: 420px; width: 90%; pointer-events: all; animation: popIn 0.3s cubic-bezier(0.34,1.56,0.64,1); border: 1px solid #bbf7d0; }
        .toast-icon { width: 44px; height: 44px; border-radius: 50%; background: var(--green-lt); flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .toast-icon svg { width: 22px; height: 22px; color: var(--green); }
        .toast-content { flex: 1; min-width: 0; }
        .toast-title { font-size: 0.9375rem; font-weight: 700; color: var(--gray-800); }
        .toast-msg { font-size: 0.8125rem; color: var(--gray-500); margin-top: 0.25rem; line-height: 1.5; }
        .toast-close { width: 28px; height: 28px; border-radius: 50%; border: none; background: var(--gray-100); color: var(--gray-400); cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: background 0.15s; margin-top: -2px; }
        .toast-close:hover { background: var(--gray-200); color: var(--gray-700); }
        .toast-close svg { width: 13px; height: 13px; }
        .toast-bar { height: 3px; background: var(--green); border-radius: 0 0 1rem 1rem; position: absolute; bottom: 0; left: 0; animation: toastTimer 4s linear forwards; }
        .toast-box { position: relative; }
        @keyframes toastTimer { from { width: 100%; } to { width: 0%; } }
    </style>
</head>
<body>

<!-- ══════════ SIDEBAR ══════════ -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('frontdash') }}" class="brand-logo">Hako<span>Stay</span></a>
        <div class="brand-role">Front Desk Portal</div>
    </div>

    <nav class="sidebar-nav">
        <span class="nav-section-label">Main</span>

        <a href="{{ route('frontdash') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <span class="nav-section-label">Operations</span>

        <a href="{{ route('recordcheckin') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Record Check-In
            @if($pendingCheckins > 0)<span class="nav-badge">{{ $pendingCheckins }}</span>@endif
        </a>

        <a href="{{ route('recordcheckout') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Record Check-Out
            @if($pendingCheckouts > 0)<span class="nav-badge">{{ $pendingCheckouts }}</span>@endif
        </a>

        <a href="{{ route('managebook') }}" class="nav-link active">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Manage Booking
        </a>

        <a href="{{ route('roomstatus') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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

<!-- ══════════ TOPBAR ══════════ -->
<div class="topbar">
    <div class="topbar-left">
        <span class="topbar-title">Manage Booking</span>
    </div>
    <div class="topbar-right">
        <button class="btn-new-booking" onclick="openCreate()">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            New Booking
        </button>
        <button class="topbar-btn" title="Refresh" onclick="location.reload()">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        </button>
    </div>
</div>

<!-- ══════════ MAIN ══════════ -->
<div class="main">
    <div class="content">

        {{-- Flash messages --}}
        @if(session('error'))
        <div class="flash flash-error">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
        @endif

        {{-- Filter bar --}}
        <div class="filter-card">
            <form method="GET" action="{{ route('managebook') }}" id="filterForm">
                <div class="filter-row">
                    <div class="search-wrap">
                        <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                        </svg>
                        <input
                            id="searchInput"
                            name="search"
                            class="search-input"
                            type="text"
                            placeholder="Search by guest name, email, or booking ID…"
                            value="{{ request('search') }}"
                            autocomplete="off"
                        >
                    </div>
                    <select name="status" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="">All Statuses</option>
                        <option value="confirmed"   {{ request('status') === 'confirmed'   ? 'selected' : '' }}>Confirmed</option>
                        <option value="checked_in"  {{ request('status') === 'checked_in'  ? 'selected' : '' }}>Checked In</option>
                        <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                        <option value="cancelled"   {{ request('status') === 'cancelled'   ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="btn-filter">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="m21 21-4.35-4.35"/></svg>
                        Search
                    </button>
                    @if(request('search') || request('status'))
                    <a href="{{ route('managebook') }}" class="btn-clear">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Bookings table --}}
        <div class="table-card">
            <div class="table-head-bar">
                <div class="table-head-left">
                    <div class="table-dot" style="background:var(--navy);"></div>
                    <span class="table-title">All Bookings</span>
                    <span class="count-pill" id="countPill">{{ $bookings->total() }}</span>
                </div>
                <span style="font-size:0.78rem;color:var(--gray-400);">Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>
            </div>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Booking #</th>
                            <th>Room</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Nights</th>
                            <th>Status</th>
                            <th>Source</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        @php
                            $gname  = $booking->guest->name ?? 'Guest';
                            $gparts = explode(' ', $gname);
                            $av     = strtoupper(substr($gparts[0], 0, 1) . (isset($gparts[1]) ? substr($gparts[1], 0, 1) : ''));
                            $ref    = str_pad($booking->id, 6, '0', STR_PAD_LEFT);
                            $nights = max(1, $booking->check_in_date->diffInDays($booking->check_out_date));

                            $statusClass = match($booking->booking_status) {
                                'confirmed'   => 'badge-confirmed',
                                'checked_in'  => 'badge-checkedin',
                                'checked_out' => 'badge-checkedout',
                                'cancelled'   => 'badge-cancelled',
                                default       => 'badge-confirmed',
                            };
                            $statusLabel = match($booking->booking_status) {
                                'confirmed'   => 'Confirmed',
                                'checked_in'  => 'Checked In',
                                'checked_out' => 'Checked Out',
                                'cancelled'   => 'Cancelled',
                                default       => ucfirst($booking->booking_status),
                            };
                            $srcKey   = strtolower($booking->booking_source ?? 'website');
                            $srcClass = match($srcKey) { 'phone' => 'src-phone', 'email' => 'src-email', 'ota' => 'src-ota', default => 'src-website' };
                            $srcLabel = ucfirst($srcKey);

                            $canEdit  = in_array($booking->booking_status, ['confirmed', 'checked_in']);
                            $searchStr = strtolower($gname . ' ' . $ref . ' ' . ($booking->guest->email ?? '') . ' ' . ($booking->room->room_number ?? ''));
                        @endphp
                        <tr class="booking-row" data-search="{{ $searchStr }}">
                            <td>
                                <div class="guest-cell">
                                    <div class="guest-av">{{ $av }}</div>
                                    <div>
                                        <div class="guest-name">{{ $gname }}</div>
                                        <div class="guest-email">{{ $booking->guest->email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="ref-pill">#{{ $ref }}</span></td>
                            <td>
                                <div class="room-num">{{ $booking->room->room_number ?? '—' }}</div>
                                <div class="room-type-lbl">{{ $booking->room->roomType->type_name ?? '—' }}</div>
                            </td>
                            <td class="date-val">{{ $booking->check_in_date->format('d M Y') }}</td>
                            <td class="date-val">{{ $booking->check_out_date->format('d M Y') }}</td>
                            <td class="nights-val">{{ $nights }}n</td>
                            <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td><span class="src-badge {{ $srcClass }}">{{ $srcLabel }}</span></td>
                            <td>
                                <button
                                    class="{{ $canEdit ? 'btn-edit' : 'btn-view-only' }}"
                                    onclick="openEdit(this)"
                                    data-id="{{ $booking->id }}"
                                    data-ref="{{ $ref }}"
                                    data-name="{{ e($gname) }}"
                                    data-email="{{ e($booking->guest->email ?? '') }}"
                                    data-phone="{{ e($booking->guest->phone ?? '') }}"
                                    data-room-id="{{ $booking->room_id }}"
                                    data-room-type-id="{{ $booking->room->room_type_id ?? '' }}"
                                    data-room-type-name="{{ $booking->room->roomType->type_name ?? '' }}"
                                    data-checkin="{{ $booking->check_in_date->format('Y-m-d') }}"
                                    data-checkout="{{ $booking->check_out_date->format('Y-m-d') }}"
                                    data-status="{{ $booking->booking_status }}"
                                    data-total="{{ $booking->total_amount }}"
                                    data-av="{{ $av }}"
                                    data-payment-status="{{ $booking->payment->payment_status ?? 'pending' }}"
                                    data-payment-amount="{{ $booking->payment->amount ?? 0 }}"
                                >{{ $canEdit ? 'Edit' : 'View' }}</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" style="text-align:center;padding:2.5rem;color:var(--gray-400);">
                                No bookings found{{ request('search') || request('status') ? ' matching your filters' : '' }}.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="no-matches" id="noMatches">No results on this page match your search.</div>

            {{-- Pagination --}}
            @if($bookings->hasPages())
            <div class="pag-wrap">
                <span class="pag-info">Showing {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} of {{ $bookings->total() }}</span>
                <div class="pag-btns">
                    @if($bookings->onFirstPage())
                        <span class="pag-btn disabled">← Prev</span>
                    @else
                        <a href="{{ $bookings->previousPageUrl() }}" class="pag-btn">← Prev</a>
                    @endif
                    <span class="pag-info">Page {{ $bookings->currentPage() }} / {{ $bookings->lastPage() }}</span>
                    @if($bookings->hasMorePages())
                        <a href="{{ $bookings->nextPageUrl() }}" class="pag-btn">Next →</a>
                    @else
                        <span class="pag-btn disabled">Next →</span>
                    @endif
                </div>
            </div>
            @endif
        </div>

    </div>
</div>

<!-- ══════════ EDIT MODAL ══════════ -->
<div class="modal-overlay" id="editModal" onclick="closeIfBackdrop(event)">
    <div class="modal-box">

        <div class="modal-hdr">
            <div class="modal-hdr-left">
                <div class="modal-av" id="modalAv">?</div>
                <div>
                    <div class="modal-guest-name" id="modalGuestName">Guest</div>
                    <div class="modal-guest-sub" id="modalGuestSub">Booking #000000</div>
                </div>
            </div>
            <button class="modal-close" onclick="closeModal()">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="modal-body">

            {{-- Contact + status --}}
            <div class="contact-row">
                <div class="contact-item">
                    <span class="c-label">Email</span>
                    <span class="c-value" id="modalEmail">—</span>
                </div>
                <div class="contact-item">
                    <span class="c-label">Phone</span>
                    <span class="c-value" id="modalPhone">—</span>
                </div>
                <div class="contact-item">
                    <span class="c-label">Status</span>
                    <span id="modalStatusBadge"></span>
                </div>
                <div class="contact-item">
                    <span class="c-label">Payment</span>
                    <span id="modalPaymentBadge"></span>
                </div>
            </div>

            {{-- Read-only notice --}}
            <div class="readonly-notice" id="readonlyNotice" style="display:none;">
                This booking is <strong id="readonlyStatus"></strong> and cannot be modified.
            </div>

            {{-- Edit form --}}
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PATCH')

                <div class="form-sec-label">Edit Reservation</div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="editCheckin">Check-In Date</label>
                        <input type="date" id="editCheckin" name="check_in_date" class="form-input" onchange="recalcTotal()">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="editCheckout">Check-Out Date</label>
                        <input type="date" id="editCheckout" name="check_out_date" class="form-input" onchange="recalcTotal()">
                    </div>
                    <div class="form-group full">
                        <label class="form-label" for="editRoom">Room Assignment</label>
                        <select id="editRoom" name="room_id" class="form-select" onchange="recalcTotal()">
                            @foreach($rooms as $room)
                            <option value="{{ $room->id }}" data-price="{{ $room->roomType->price_per_night }}" data-type-id="{{ $room->room_type_id }}" data-status="{{ $room->status }}">
                                Room {{ $room->room_number }} — {{ $room->roomType->type_name }} (RM {{ number_format($room->roomType->price_per_night, 2) }}/night)
                            </option>
                            @endforeach
                        </select>
                        <span class="input-hint" id="editRoomHint" style="font-size:0.74rem;color:var(--gray-400);"></span>
                    </div>
                </div>

                <div class="recalc-strip">
                    <span><span id="recalcNights">—</span> × <span id="recalcRate">RM —</span>/night</span>
                    <span class="recalc-total" id="recalcTotal">RM —</span>
                </div>
            </form>

            <div class="modal-action-row" id="saveSection">
                <button type="submit" form="editForm" class="btn-save">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Changes
                </button>
                <button type="button" class="btn-cancel-booking" id="cancelBookingBtn" onclick="confirmCancel()">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Cancel Booking
                </button>
            </div>
            <div class="cancel-hint" id="cancelHint" style="display:none;font-size:0.78rem;color:var(--gray-400);margin-top:-0.75rem;margin-bottom:1.25rem;">
                Only confirmed bookings can be cancelled — this one is already checked in.
            </div>

            <form id="cancelForm" method="POST" action="" style="display:none;">
                @csrf
            </form>

            {{-- Refund section: shown only when booking is cancelled + payment completed --}}
            <div id="refundSection" style="display:none;">
                <div class="refund-banner">
                    <span class="refund-banner-text">
                        Guest paid <strong id="refundAmount">RM 0.00</strong> — this booking was cancelled. Issue a refund?
                    </span>
                    <button type="button" class="btn-refund" onclick="confirmRefund()">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                        </svg>
                        Process Refund
                    </button>
                </div>
                <form id="refundForm" method="POST" action="" style="display:none;">
                    @csrf
                </form>
            </div>

        </div>
    </div>
</div>

<!-- ══════════ CREATE BOOKING MODAL ══════════ -->
<div class="modal-overlay" id="createModal" onclick="closeCreateIfBackdrop(event)">
    <div class="modal-box">

        <div class="modal-hdr modal-hdr-orange">
            <div class="modal-hdr-left">
                <div class="modal-av" style="background:rgba(255,255,255,0.2);">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:22px;height:22px;color:#fff;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <div class="modal-guest-name">New Booking</div>
                    <div class="modal-guest-sub">Create a reservation on behalf of a guest</div>
                </div>
            </div>
            <button class="modal-close" onclick="closeCreate()">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="modal-body">
            <form id="createForm" method="POST" action="{{ route('managebook.store') }}">
                @csrf

                <div class="form-sec-label">Guest Information</div>
                <div class="form-grid" style="margin-bottom:1.25rem;">
                    <div class="form-group">
                        <label class="form-label" for="cGuestName">Full Name <span style="color:var(--red)">*</span></label>
                        <input type="text" id="cGuestName" name="guest_name" class="form-input" placeholder="e.g. Ahmad Faris" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="cGuestPhone">Phone Number <span style="color:var(--red)">*</span></label>
                        <input type="text" id="cGuestPhone" name="guest_phone" class="form-input" placeholder="e.g. 0123456789" required>
                    </div>
                    <div class="form-group full">
                        <label class="form-label" for="cGuestEmail">Email Address <span style="color:var(--red)">*</span></label>
                        <input type="email" id="cGuestEmail" name="guest_email" class="form-input" placeholder="e.g. guest@email.com" required>
                    </div>
                </div>

                <div class="form-sec-label">Reservation Details</div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="cCheckin">Check-In Date <span style="color:var(--red)">*</span></label>
                        <input type="date" id="cCheckin" name="check_in_date" class="form-input" required onchange="recalcCreate()">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="cCheckout">Check-Out Date <span style="color:var(--red)">*</span></label>
                        <input type="date" id="cCheckout" name="check_out_date" class="form-input" required onchange="recalcCreate()">
                    </div>
                    <div class="form-group full">
                        <label class="form-label" for="cRoom">Room Assignment <span style="color:var(--red)">*</span></label>
                        <select id="cRoom" name="room_id" class="form-select" required onchange="recalcCreate()">
                            <option value="" disabled selected>— Select a room —</option>
                            @foreach($rooms as $room)
                            <option value="{{ $room->id }}" data-price="{{ $room->roomType->price_per_night }}" data-status="{{ $room->status }}">
                                Room {{ $room->room_number }} — {{ $room->roomType->type_name }} (RM {{ number_format($room->roomType->price_per_night, 2) }}/night)
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group full">
                        <label class="form-label" for="cSource">Booking Source <span style="color:var(--red)">*</span></label>
                        <select id="cSource" name="booking_source" class="form-select" required>
                            <option value="phone">Phone</option>
                            <option value="email">Email</option>
                            <option value="website">Website</option>
                            <option value="ota">OTA</option>
                        </select>
                    </div>
                </div>

                <div class="recalc-strip" style="margin-top:1rem;">
                    <span><span id="cRecalcNights">—</span> × <span id="cRecalcRate">RM —</span>/night</span>
                    <span class="recalc-total" id="cRecalcTotal">RM —</span>
                </div>

                <div class="modal-action-row" style="margin-top:1.25rem;margin-bottom:0;">
                    <button type="submit" class="btn-create">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Create Booking
                    </button>
                    <button type="button" onclick="closeCreate()" style="font-family:inherit;font-size:0.875rem;font-weight:500;color:var(--gray-500);background:var(--white);border:1.5px solid var(--gray-200);border-radius:0.5rem;padding:0.6rem 1rem;cursor:pointer;">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ══════════ CANCEL CONFIRM MODAL ══════════ -->
<div class="modal-overlay" id="cancelConfirmModal" onclick="closeCancelConfirmIfBackdrop(event)">
    <div class="cconfirm-box">
        <div class="cconfirm-icon-wrap">
            <div class="cconfirm-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
        </div>
        <div class="cconfirm-body">
            <div class="cconfirm-title">Cancel This Booking?</div>
            <div class="cconfirm-desc">
                You're about to cancel booking <span class="cconfirm-ref" id="cconfirmRef">#000000</span>.<br>
                This cannot be undone and the guest will be notified.
            </div>
            <div class="cconfirm-btns">
                <button type="button" class="btn-confirm-no" onclick="closeCancelConfirm()">Keep Booking</button>
                <button type="button" class="btn-confirm-yes" id="cconfirmYesBtn" onclick="submitCancel()">Yes, Cancel It</button>
            </div>
        </div>
    </div>
</div>

<!-- ══════════ REFUND CONFIRM MODAL ══════════ -->
<div class="modal-overlay" id="refundConfirmModal" onclick="closeRefundConfirmIfBackdrop(event)">
    <div class="cconfirm-box">
        <div class="cconfirm-icon-wrap">
            <div class="cconfirm-icon" style="background:#dcfce7;color:#16a34a;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                </svg>
            </div>
        </div>
        <div class="cconfirm-body">
            <div class="cconfirm-title">Process This Refund?</div>
            <div class="cconfirm-desc">
                You're about to refund <strong id="rconfirmAmount">RM 0.00</strong> for booking <span class="cconfirm-ref" id="rconfirmRef">#000000</span>.<br>
                This will mark the payment as refunded. This action cannot be undone.
            </div>
            <div class="cconfirm-btns">
                <button type="button" class="btn-confirm-no" onclick="closeRefundConfirm()">Go Back</button>
                <button type="button" class="btn-confirm-yes" id="rconfirmYesBtn"
                    style="background:#16a34a;" onclick="submitRefund()">Yes, Issue Refund</button>
            </div>
        </div>
    </div>
</div>

<!-- ══════════ SUCCESS TOAST ══════════ -->
@if(session('success'))
<div class="toast-overlay" id="successToast">
    <div class="toast-box">
        <div class="toast-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="toast-content">
            <div class="toast-title">Done!</div>
            <div class="toast-msg">{{ session('success') }}</div>
        </div>
        <button class="toast-close" onclick="closeToast()">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <div class="toast-bar"></div>
    </div>
</div>
@endif

<script>
function openCreate() {
    document.getElementById('createForm').reset();
    document.getElementById('cRecalcNights').textContent = '—';
    document.getElementById('cRecalcRate').textContent   = 'RM —';
    document.getElementById('cRecalcTotal').textContent  = 'RM —';

    // Disable rooms that are currently occupied, booked, or under maintenance
    const unavailable = ['occupied', 'booked', 'maintenance'];
    document.querySelectorAll('#cRoom option[value]').forEach(opt => {
        if (!opt.dataset.origText) opt.dataset.origText = opt.textContent;
        else opt.textContent = opt.dataset.origText;
        const blocked = unavailable.includes(opt.dataset.status);
        opt.disabled = blocked;
        if (blocked) {
            const lbl = { occupied: 'Occupied', booked: 'Booked', maintenance: 'Under Maintenance' }[opt.dataset.status];
            opt.textContent = opt.dataset.origText + ' — ' + lbl;
        }
    });

    document.getElementById('createModal').classList.add('open');
}

function closeCreate() {
    document.getElementById('createModal').classList.remove('open');
}

function closeCreateIfBackdrop(e) {
    if (e.target === document.getElementById('createModal')) closeCreate();
}

function recalcCreate() {
    const ci    = document.getElementById('cCheckin').value;
    const co    = document.getElementById('cCheckout').value;
    const sel   = document.getElementById('cRoom');
    const price = parseFloat(sel.selectedOptions[0]?.dataset.price || 0);

    if (!ci || !co || !price) return;
    const nights = Math.max(1, Math.round((new Date(co) - new Date(ci)) / 86400000));
    const total  = nights * price;

    document.getElementById('cRecalcNights').textContent = nights + ' night' + (nights !== 1 ? 's' : '');
    document.getElementById('cRecalcRate').textContent   = 'RM ' + price.toFixed(2);
    document.getElementById('cRecalcTotal').textContent  = 'RM ' + total.toFixed(2);
}

function openEdit(btn) {
    const d = btn.dataset;
    const isEditable  = ['confirmed', 'checked_in'].includes(d.status);
    const isConfirmed = d.status === 'confirmed';

    // Header
    document.getElementById('modalAv').textContent        = d.av;
    document.getElementById('modalGuestName').textContent = d.name;
    document.getElementById('modalGuestSub').textContent  = 'Booking #' + d.ref;

    // Contact
    document.getElementById('modalEmail').textContent = d.email || '—';
    document.getElementById('modalPhone').textContent = d.phone || '—';

    // Booking status badge
    const badgeMap = {
        confirmed:   ['badge-confirmed',  'Confirmed'],
        checked_in:  ['badge-checkedin',  'Checked In'],
        checked_out: ['badge-checkedout', 'Checked Out'],
        cancelled:   ['badge-cancelled',  'Cancelled'],
    };
    const [cls, lbl] = badgeMap[d.status] || ['badge-confirmed', d.status];

    // Payment status badge
    const payBadgeMap = {
        pending:   ['badge-cancelled',  'Unpaid'],
        completed: ['badge-checkedin',  'Paid'],
        refunded:  ['badge-checkedout', 'Refunded'],
    };
    const [pCls, pLbl] = payBadgeMap[d.paymentStatus] || ['badge-cancelled', d.paymentStatus || 'Unpaid'];
    document.getElementById('modalPaymentBadge').innerHTML = `<span class="badge ${pCls}">${pLbl}</span>`;
    document.getElementById('modalStatusBadge').innerHTML = `<span class="badge ${cls}">${lbl}</span>`;

    // Form fields
    document.getElementById('editCheckin').value    = d.checkin;
    document.getElementById('editCheckout').value   = d.checkout;
    document.getElementById('editCheckin').disabled  = !isEditable;
    document.getElementById('editCheckout').disabled = !isEditable;
    document.getElementById('editRoom').disabled     = !isEditable;

    // Room select — restrict reassignment to same room type, and exclude occupied/booked/maintenance rooms
    const roomSel = document.getElementById('editRoom');
    const unavailable = ['occupied', 'booked', 'maintenance'];
    for (let opt of roomSel.options) {
        // Restore original label before re-applying (openEdit may be called multiple times)
        if (opt.dataset.origText) opt.textContent = opt.dataset.origText;
        else opt.dataset.origText = opt.textContent;

        const sameType      = opt.dataset.typeId === d.roomTypeId;
        const isCurrentRoom = opt.value === d.roomId;
        const blocked       = !isCurrentRoom && unavailable.includes(opt.dataset.status);

        opt.hidden   = !sameType;
        opt.disabled = !sameType || blocked;

        if (isCurrentRoom) {
            roomSel.value = opt.value;
            opt.textContent = opt.dataset.origText + ' (Current)';
        } else if (blocked) {
            const lbl = { occupied: 'Occupied', booked: 'Booked', maintenance: 'Under Maintenance' }[opt.dataset.status];
            opt.textContent = opt.dataset.origText + ' — ' + lbl;
        }
    }
    document.getElementById('editRoomHint').textContent =
        d.roomTypeName ? `Only available ${d.roomTypeName} rooms are shown — occupied, booked, and maintenance rooms are excluded.` : '';

    // Readonly notice
    document.getElementById('readonlyNotice').style.display = isEditable ? 'none' : 'block';
    document.getElementById('readonlyStatus').textContent   = d.status.replace('_', ' ');

    // Section visibility
    document.getElementById('saveSection').style.display = isEditable ? 'flex' : 'none';

    const cancelBtn = document.getElementById('cancelBookingBtn');
    cancelBtn.disabled = !isConfirmed;
    document.getElementById('cancelHint').style.display = (isEditable && !isConfirmed) ? 'block' : 'none';

    // Form actions
    document.getElementById('editForm').action   = '/managebook/' + d.id;
    document.getElementById('cancelForm').action = '/managebook/' + d.id + '/cancel';

    // Refund section: show only for cancelled bookings with a completed payment
    const canRefund = d.status === 'cancelled' && d.paymentStatus === 'completed';
    document.getElementById('refundSection').style.display = canRefund ? 'block' : 'none';
    if (canRefund) {
        const amt = parseFloat(d.paymentAmount || 0);
        document.getElementById('refundAmount').textContent = 'RM ' + amt.toFixed(2);
        document.getElementById('refundForm').action = '/payment/' + d.id + '/refund';
    }

    recalcTotal();
    document.getElementById('editModal').classList.add('open');
}

function closeModal() {
    document.getElementById('editModal').classList.remove('open');
}

function closeIfBackdrop(e) {
    if (e.target === document.getElementById('editModal')) closeModal();
}

function confirmCancel() {
    const ref = document.getElementById('modalGuestSub').textContent.replace('Booking ', '');
    document.getElementById('cconfirmRef').textContent = ref;
    closeModal();
    document.getElementById('cancelConfirmModal').classList.add('open');
}

function closeCancelConfirm() {
    document.getElementById('cancelConfirmModal').classList.remove('open');
}

function closeCancelConfirmIfBackdrop(e) {
    if (e.target === document.getElementById('cancelConfirmModal')) closeCancelConfirm();
}

function submitCancel() {
    document.getElementById('cconfirmYesBtn').disabled = true;
    document.getElementById('cconfirmYesBtn').textContent = 'Cancelling…';
    document.getElementById('cancelForm').submit();
}

function confirmRefund() {
    const ref = document.getElementById('modalGuestSub').textContent.replace('Booking ', '');
    const amt = document.getElementById('refundAmount').textContent;
    document.getElementById('rconfirmRef').textContent    = ref;
    document.getElementById('rconfirmAmount').textContent = amt;
    closeModal();
    document.getElementById('refundConfirmModal').classList.add('open');
}

function closeRefundConfirm() {
    document.getElementById('refundConfirmModal').classList.remove('open');
}

function closeRefundConfirmIfBackdrop(e) {
    if (e.target === document.getElementById('refundConfirmModal')) closeRefundConfirm();
}

function submitRefund() {
    document.getElementById('rconfirmYesBtn').disabled = true;
    document.getElementById('rconfirmYesBtn').textContent = 'Processing…';
    document.getElementById('refundForm').submit();
}

function closeToast() {
    const t = document.getElementById('successToast');
    if (t) t.style.display = 'none';
}

// Auto-dismiss toast after 4 seconds
(function () {
    const t = document.getElementById('successToast');
    if (t) setTimeout(closeToast, 4000);
}());

function recalcTotal() {
    const ci    = document.getElementById('editCheckin').value;
    const co    = document.getElementById('editCheckout').value;
    const sel   = document.getElementById('editRoom');
    const price = parseFloat(sel.selectedOptions[0]?.dataset.price || 0);

    if (!ci || !co) return;
    const nights = Math.max(1, Math.round((new Date(co) - new Date(ci)) / 86400000));
    const total  = nights * price;

    document.getElementById('recalcNights').textContent = nights + ' night' + (nights !== 1 ? 's' : '');
    document.getElementById('recalcRate').textContent   = price > 0 ? 'RM ' + price.toFixed(2) : '—';
    document.getElementById('recalcTotal').textContent  = price > 0 ? 'RM ' + total.toFixed(2) : '—';
}

// Live filter — current page rows only
document.getElementById('searchInput').addEventListener('input', function () {
    const q    = this.value.toLowerCase().trim();
    const rows = document.querySelectorAll('.booking-row');
    let visible = 0;
    rows.forEach(row => {
        const show = !q || row.dataset.search.includes(q);
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('noMatches').style.display = (visible === 0 && q) ? 'block' : 'none';
});

// Enter key submits server-side search
document.getElementById('searchInput').addEventListener('keydown', function (e) {
    if (e.key === 'Enter') document.getElementById('filterForm').submit();
});
</script>
<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
