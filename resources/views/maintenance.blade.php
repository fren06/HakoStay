<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log Maintenance Issue — HakoStay</title>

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
            --orange-mid: #c95e00;
            --orange-lt:  #fff4ec;
            --orange-bd:  #fed7aa;
            --green:      #16a34a;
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
        .main { margin-left: var(--sidebar-w); padding-top: 60px; flex: 1; min-width: 0; }
        .content { padding: 2rem; max-width: 900px; }

        /* Flash messages */
        .flash-success {
            display: flex; align-items: center; gap: 0.75rem;
            background: var(--green-lt); border: 1px solid #86efac; color: var(--green-dark);
            padding: 0.875rem 1.25rem; border-radius: 0.6rem;
            font-size: 0.875rem; font-weight: 600; margin-bottom: 1.5rem;
        }
        .flash-success svg { width: 18px; height: 18px; flex-shrink: 0; }

        .flash-error {
            display: flex; align-items: center; gap: 0.75rem;
            background: var(--red-lt); border: 1px solid #fca5a5; color: #991b1b;
            padding: 0.875rem 1.25rem; border-radius: 0.6rem;
            font-size: 0.875rem; font-weight: 600; margin-bottom: 1.5rem;
        }
        .flash-error svg { width: 18px; height: 18px; flex-shrink: 0; }

        .section-label {
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.07em; color: var(--gray-400);
            margin-bottom: 0.875rem;
            display: flex; align-items: center; gap: 0.5rem;
        }

        .section-label::after { content: ''; flex: 1; height: 1px; background: var(--gray-200); }

        /* ── Form card ── */
        .form-card {
            background: var(--white); border: 1px solid var(--gray-200);
            border-radius: 0.875rem; overflow: hidden;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            margin-bottom: 2rem;
        }

        .form-card-header {
            padding: 1.125rem 1.75rem; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; gap: 0.6rem;
            background: linear-gradient(135deg, var(--orange-lt) 0%, var(--white) 60%);
        }

        .form-card-icon {
            width: 38px; height: 38px; border-radius: 0.55rem;
            background: var(--orange-lt); border: 1px solid var(--orange-bd);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }

        .form-card-icon svg { width: 19px; height: 19px; color: var(--orange); }

        .form-card-title { font-size: 0.9375rem; font-weight: 700; color: var(--navy); }
        .form-card-sub { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.1rem; }

        .form-body { padding: 1.75rem; display: flex; flex-direction: column; gap: 1.25rem; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }

        .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
        .form-group.full { grid-column: 1 / -1; }

        .form-label {
            font-size: 0.78rem; font-weight: 700; color: var(--gray-600);
            display: flex; align-items: center; gap: 0.3rem;
        }

        .required-star { color: var(--red); }

        .optional-tag {
            font-size: 0.68rem; font-weight: 600; color: var(--gray-400);
            background: var(--gray-100); border-radius: 999px;
            padding: 0.1rem 0.45rem; margin-left: 0.25rem;
        }

        .form-select, .form-input, .form-textarea {
            font-family: inherit; font-size: 0.9rem; color: var(--gray-800);
            background: var(--gray-50); border: 1.5px solid var(--gray-200);
            border-radius: 0.5rem; padding: 0.7rem 0.9rem;
            outline: none; transition: border-color 0.15s, box-shadow 0.15s;
            width: 100%;
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 15px;
            padding-right: 2.25rem; cursor: pointer;
        }

        .form-textarea { resize: vertical; min-height: 110px; line-height: 1.55; }

        .form-select:focus, .form-input:focus, .form-textarea:focus {
            border-color: var(--orange); background: var(--white);
            box-shadow: 0 0 0 3px rgba(234,108,0,0.12);
        }

        .form-select.error, .form-input.error, .form-textarea.error {
            border-color: var(--red); box-shadow: 0 0 0 3px rgba(220,38,38,0.1);
        }

        .field-error { font-size: 0.72rem; color: var(--red); display: none; align-items: center; gap: 0.25rem; margin-top: 0.15rem; }
        .field-error svg { width: 12px; height: 12px; flex-shrink: 0; }
        .field-error.show { display: flex; }

        /* Priority radio group */
        .radio-group { display: flex; gap: 0.6rem; flex-wrap: wrap; }

        .radio-pill {
            display: flex; align-items: center; gap: 0.4rem;
            padding: 0.45rem 0.875rem; border-radius: 999px;
            border: 1.5px solid var(--gray-200); cursor: pointer;
            font-size: 0.78rem; font-weight: 600; color: var(--gray-500);
            transition: all 0.15s; user-select: none;
        }

        .radio-pill input { display: none; }
        .radio-pill-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }

        .radio-pill:has(input:checked) { border-width: 2px; }
        .radio-pill.low:has(input:checked)    { background: var(--green-lt);  border-color: #86efac; color: var(--green-dark); }
        .radio-pill.normal:has(input:checked) { background: var(--blue-lt);   border-color: #93c5fd; color: #1e40af; }
        .radio-pill.high:has(input:checked)   { background: var(--amber-lt);  border-color: #fcd34d; color: var(--amber-dark); }
        .radio-pill.urgent:has(input:checked) { background: var(--red-lt);    border-color: #fca5a5; color: #991b1b; }

        .radio-pill.low    .radio-pill-dot { background: var(--green); }
        .radio-pill.normal .radio-pill-dot { background: var(--blue); }
        .radio-pill.high   .radio-pill-dot { background: var(--amber); }
        .radio-pill.urgent .radio-pill-dot { background: var(--red); }

        /* Upload area */
        .upload-area {
            border: 2px dashed var(--gray-200); border-radius: 0.65rem;
            padding: 1.5rem; text-align: center; cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
            background: var(--gray-50); position: relative;
        }

        .upload-area:hover { border-color: var(--orange); background: var(--orange-lt); }
        .upload-area.has-file { border-color: var(--green); border-style: solid; background: var(--green-lt); }

        .upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }

        .upload-icon {
            width: 40px; height: 40px; border-radius: 0.5rem;
            background: var(--white); border: 1px solid var(--gray-200);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 0.6rem; transition: border-color 0.15s;
        }

        .upload-icon svg { width: 20px; height: 20px; color: var(--gray-400); }
        .upload-area:hover .upload-icon { border-color: var(--orange); }
        .upload-area:hover .upload-icon svg { color: var(--orange); }
        .upload-area.has-file .upload-icon { border-color: var(--green); background: var(--green-lt); }
        .upload-area.has-file .upload-icon svg { color: var(--green); }

        .upload-main { font-size: 0.825rem; font-weight: 600; color: var(--gray-600); }
        .upload-main span { color: var(--orange); }
        .upload-area.has-file .upload-main { color: var(--green-dark); }
        .upload-sub { font-size: 0.72rem; color: var(--gray-400); margin-top: 0.2rem; }
        .upload-filename { font-size: 0.78rem; font-weight: 600; color: var(--green); margin-top: 0.35rem; display: none; }
        .upload-area.has-file .upload-filename { display: block; }
        .upload-area.has-file .upload-sub { display: none; }

        /* Submit button */
        .form-footer {
            padding: 1.25rem 1.75rem; border-top: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 1rem;
            background: var(--gray-50);
        }

        .form-footer-note { font-size: 0.78rem; color: var(--gray-400); display: flex; align-items: center; gap: 0.35rem; }
        .form-footer-note svg { width: 14px; height: 14px; }

        .btn-submit {
            font-family: inherit; font-size: 0.9375rem; font-weight: 700;
            background: var(--orange); color: var(--white);
            border: none; border-radius: 0.55rem; padding: 0.75rem 2rem;
            cursor: pointer; display: flex; align-items: center; gap: 0.5rem;
            box-shadow: 0 3px 12px rgba(234,108,0,0.35);
            transition: background 0.15s, box-shadow 0.15s;
        }

        .btn-submit:hover { background: var(--orange-mid); box-shadow: 0 4px 16px rgba(234,108,0,0.4); }
        .btn-submit svg { width: 18px; height: 18px; }
        .btn-submit:disabled { background: var(--gray-300); box-shadow: none; cursor: not-allowed; }

        @keyframes spin { to { transform: rotate(360deg); } }
        .spinner { width: 18px; height: 18px; border: 2.5px solid rgba(255,255,255,0.35); border-top-color: white; border-radius: 50%; animation: spin 0.7s linear infinite; }

        /* ── Success overlay ── */
        .success-overlay {
            position: fixed; inset: 0; background: rgba(10,31,59,0.55);
            z-index: 300; display: none; align-items: center; justify-content: center;
            backdrop-filter: blur(4px);
        }

        .success-overlay.open { display: flex; }

        .success-box {
            background: var(--white); border-radius: 1rem;
            padding: 2.5rem 2rem; max-width: 460px; width: 90%;
            box-shadow: 0 20px 60px rgba(10,31,59,0.3); text-align: center;
            animation: popIn 0.25s cubic-bezier(0.34,1.56,0.64,1);
        }

        @keyframes popIn { from { opacity: 0; transform: scale(0.88); } to { opacity: 1; transform: scale(1); } }

        .success-ring {
            width: 72px; height: 72px; border-radius: 50%;
            background: var(--orange-lt); border: 3px solid var(--orange-bd);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
        }

        .success-ring svg { width: 34px; height: 34px; color: var(--orange); }
        .success-box h2 { font-size: 1.25rem; font-weight: 700; color: var(--navy); margin-bottom: 0.4rem; }
        .success-box p { font-size: 0.875rem; color: var(--gray-500); line-height: 1.55; margin-bottom: 1.25rem; }

        .issue-ref {
            background: var(--orange-lt); border: 1px solid var(--orange-bd);
            border-radius: 0.55rem; padding: 0.75rem 1.25rem;
            font-size: 0.875rem; font-weight: 700; color: var(--orange);
            margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; gap: 0.4rem;
        }

        .issue-ref svg { width: 16px; height: 16px; }

        .success-detail {
            background: var(--gray-50); border: 1px solid var(--gray-200);
            border-radius: 0.6rem; padding: 0.875rem 1rem;
            display: grid; grid-template-columns: 1fr 1fr; gap: 0.6rem;
            margin-bottom: 1.5rem; text-align: left;
        }

        .sd-label { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; color: var(--gray-400); }
        .sd-value { font-size: 0.875rem; font-weight: 600; color: var(--gray-800); margin-top: 0.15rem; }

        .success-btns { display: flex; gap: 0.75rem; }

        .btn-log-another {
            flex: 1; font-family: inherit; font-size: 0.875rem; font-weight: 600;
            background: var(--orange); color: var(--white);
            border: none; border-radius: 0.5rem; padding: 0.65rem;
            cursor: pointer; transition: background 0.15s;
        }

        .btn-log-another:hover { background: var(--orange-mid); }

        .btn-back-dash {
            flex: 1; font-family: inherit; font-size: 0.875rem; font-weight: 600;
            background: var(--white); color: var(--navy);
            border: 1.5px solid var(--gray-200); border-radius: 0.5rem;
            padding: 0.65rem; cursor: pointer; transition: background 0.15s;
        }

        .btn-back-dash:hover { background: var(--gray-50); }

        /* ── Recent reports table ── */
        .table-card {
            background: var(--white); border: 1px solid var(--gray-200);
            border-radius: 0.875rem; overflow: hidden;
            box-shadow: 0 2px 8px rgba(15,45,82,0.05);
            margin-bottom: 2rem;
        }

        .table-card-header {
            padding: 1rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--gray-100); flex-wrap: wrap; gap: 0.75rem;
        }

        .table-card-header h3 { font-size: 0.9375rem; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 0.5rem; }
        .table-card-header h3 svg { width: 16px; height: 16px; color: var(--gray-400); }

        .report-count {
            font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.6rem;
            border-radius: 999px; background: var(--navy-pale); color: var(--navy-mid);
        }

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

        .td-id { font-family: 'Courier New', monospace; font-weight: 700; color: var(--navy); font-size: 0.8125rem; }
        .td-room { font-weight: 700; color: var(--gray-800); }
        .td-date { color: var(--gray-400); font-size: 0.8125rem; white-space: nowrap; }

        .type-chip {
            display: inline-flex; align-items: center; gap: 0.3rem;
            font-size: 0.72rem; font-weight: 600; padding: 0.2rem 0.6rem;
            border-radius: 0.35rem; border: 1px solid; white-space: nowrap;
        }

        .type-ac        { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }
        .type-plumbing  { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .type-elec      { background: #fffbeb; border-color: #fde68a; color: #78350f; }
        .type-furniture { background: #fdf4ff; border-color: #e9d5ff; color: #581c87; }
        .type-other     { background: var(--gray-100); border-color: var(--gray-200); color: var(--gray-600); }

        .status-badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            font-size: 0.7rem; font-weight: 700; padding: 0.25rem 0.65rem;
            border-radius: 999px; white-space: nowrap;
        }

        .badge-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

        .badge-pending    { background: var(--amber-lt);  color: var(--amber-dark); }
        .badge-pending .badge-dot    { background: var(--amber); }
        .badge-inprogress { background: var(--blue-lt);   color: #1e40af; }
        .badge-inprogress .badge-dot { background: var(--blue); }
        .badge-resolved   { background: var(--green-lt);  color: var(--green-dark); }
        .badge-resolved .badge-dot   { background: var(--green); }

        .empty-state { text-align: center; padding: 2.5rem 1rem; color: var(--gray-400); }
        .empty-state svg { width: 40px; height: 40px; margin: 0 auto 0.75rem; opacity: 0.4; display: block; }
        .empty-state p { font-size: 0.875rem; }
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
        <a href="{{ route('housedash') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a>

        <div class="nav-section-label">Operations</div>
        <a href="{{ route('housekeeping.roomstatus') }}" class="nav-link">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Live Room Status
        </a>
        <a href="{{ route('logmaintenance') }}" class="nav-link active">
            <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Log Maintenance Issue
            @if ($pendingMaintCount > 0)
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
            <div class="staff-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="staff-info">
                <div class="staff-name">{{ auth()->user()->name }}</div>
                <div class="staff-role">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div>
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
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>

<!-- ═══════════ TOPBAR ═══════════ -->
<header class="topbar">
    <div class="topbar-left">
        <div class="topbar-title">Log Maintenance Issue</div>
    </div>
    <div class="topbar-right">
        <button class="topbar-btn" title="Refresh" onclick="location.reload()">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </button>
    </div>
</header>

<!-- ═══════════ MAIN ═══════════ -->
<main class="main">
    <div class="content">

        {{-- Flash / validation errors --}}
        @if ($errors->any())
            <div class="flash-error">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/></svg>
                <span>Please fix the errors below and re-submit.</span>
            </div>
        @endif

        <div class="section-label">New Report</div>

        <!-- Form card -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <div class="form-card-title">Report a Maintenance Issue</div>
                    <div class="form-card-sub">Fill in all required fields and submit to notify the maintenance team.</div>
                </div>
            </div>

            <form id="mainForm" method="POST" action="{{ route('logmaintenance.store') }}">
                @csrf

                <div class="form-body">
                    <!-- Row 1: Room + Issue type -->
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="roomSelect">
                                Room Number <span class="required-star">*</span>
                            </label>
                            <select class="form-select {{ $errors->has('room_id') ? 'error' : '' }}" id="roomSelect" name="room_id" onchange="clearError('roomSelect')">
                                <option value="">— Select a room —</option>
                                @foreach ($rooms->groupBy('floor') as $floor => $floorRooms)
                                    <optgroup label="Floor {{ $floor }}">
                                        @foreach ($floorRooms as $room)
                                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                                Room {{ $room->room_number }} — {{ $room->roomType->type_name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div class="field-error {{ $errors->has('room_id') ? 'show' : '' }}" id="err-room">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/></svg>
                                {{ $errors->first('room_id') ?: 'Please select a room.' }}
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="issueType">
                                Issue Type <span class="required-star">*</span>
                            </label>
                            <select class="form-select {{ $errors->has('issue_type') ? 'error' : '' }}" id="issueType" name="issue_type" onchange="clearError('issueType')">
                                <option value="">— Select issue type —</option>
                                <option value="AC Problem"       {{ old('issue_type') === 'AC Problem'       ? 'selected' : '' }}>AC Problem</option>
                                <option value="Plumbing Issue"   {{ old('issue_type') === 'Plumbing Issue'   ? 'selected' : '' }}>Plumbing Issue</option>
                                <option value="Electrical Fault" {{ old('issue_type') === 'Electrical Fault' ? 'selected' : '' }}>Electrical Fault</option>
                                <option value="Furniture Damage" {{ old('issue_type') === 'Furniture Damage' ? 'selected' : '' }}>Furniture Damage</option>
                                <option value="Other"            {{ old('issue_type') === 'Other'            ? 'selected' : '' }}>Other</option>
                            </select>
                            <div class="field-error {{ $errors->has('issue_type') ? 'show' : '' }}" id="err-type">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/></svg>
                                {{ $errors->first('issue_type') ?: 'Please select an issue type.' }}
                            </div>
                        </div>
                    </div>

                    <!-- Priority -->
                    <div class="form-group">
                        <label class="form-label">Priority Level <span class="required-star">*</span></label>
                        <div class="radio-group">
                            <label class="radio-pill low">
                                <input type="radio" name="priority" value="Low" {{ old('priority') === 'Low' ? 'checked' : '' }}>
                                <span class="radio-pill-dot"></span> Low
                            </label>
                            <label class="radio-pill normal">
                                <input type="radio" name="priority" value="Normal" {{ old('priority', 'Normal') === 'Normal' ? 'checked' : '' }}>
                                <span class="radio-pill-dot"></span> Normal
                            </label>
                            <label class="radio-pill high">
                                <input type="radio" name="priority" value="High" {{ old('priority') === 'High' ? 'checked' : '' }}>
                                <span class="radio-pill-dot"></span> High
                            </label>
                            <label class="radio-pill urgent">
                                <input type="radio" name="priority" value="Urgent" {{ old('priority') === 'Urgent' ? 'checked' : '' }}>
                                <span class="radio-pill-dot"></span> Urgent
                            </label>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="form-label" for="issueDesc">
                            Issue Description <span class="required-star">*</span>
                        </label>
                        <textarea class="form-textarea {{ $errors->has('issue_description') ? 'error' : '' }}"
                            id="issueDesc" name="issue_description" maxlength="1000"
                            placeholder="Describe the maintenance issue in detail — include what you observed, when it started, and any relevant context that may help the maintenance team."
                            oninput="updateCharCount(); clearError('issueDesc')">{{ old('issue_description') }}</textarea>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.25rem;">
                            <div class="field-error {{ $errors->has('issue_description') ? 'show' : '' }}" id="err-desc" style="margin-top:0">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/></svg>
                                {{ $errors->first('issue_description') ?: 'Please describe the issue (min 10 characters).' }}
                            </div>
                            <span id="charCount" style="font-size:0.72rem;color:var(--gray-400);margin-left:auto;">{{ strlen(old('issue_description', '')) }} / 1000</span>
                        </div>
                    </div>

                    <!-- Upload (UI only — not submitted to DB) -->
                    <div class="form-group">
                        <label class="form-label">
                            Upload Photo
                            <span class="optional-tag">Optional</span>
                        </label>
                        <div class="upload-area" id="uploadArea" onclick="document.getElementById('photoInput').click()">
                            <input type="file" id="photoInput" accept="image/*" onchange="handleFile(event)">
                            <div class="upload-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                            </div>
                            <div class="upload-main"><span>Click to upload</span> or drag and drop</div>
                            <div class="upload-sub">JPG, PNG, HEIC up to 10 MB</div>
                            <div class="upload-filename" id="uploadFilename"></div>
                        </div>
                    </div>
                </div>

                <div class="form-footer">
                    <div class="form-footer-note">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Maintenance team will be notified immediately upon submission.
                    </div>
                    <button type="button" class="btn-submit" id="submitBtn" onclick="submitForm()">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Submit Report
                    </button>
                </div>
            </form>
        </div>

        <!-- Recent reports table -->
        <div class="section-label">My Recent Reports</div>

        <div class="table-card">
            <div class="table-card-header">
                <h3>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Reports Logged by Me
                </h3>
                <span class="report-count">{{ $myIssues->count() }} {{ Str::plural('report', $myIssues->count()) }}</span>
            </div>

            @php
            $typeClassMap = [
                'AC Problem'       => 'type-ac',
                'Plumbing Issue'   => 'type-plumbing',
                'Electrical Fault' => 'type-elec',
                'Furniture Damage' => 'type-furniture',
                'Other'            => 'type-other',
            ];
            $priorityColorMap = [
                'Low'    => '#16a34a',
                'Normal' => '#2563eb',
                'High'   => '#d97706',
                'Urgent' => '#dc2626',
            ];
            @endphp

            @if ($myIssues->isEmpty())
                <div class="empty-state">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <p>No maintenance issues reported yet.</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Issue ID</th>
                            <th>Room</th>
                            <th>Issue Type</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date Reported</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($myIssues as $issue)
                            @php
                            $badgeCls   = match($issue->status) { 'in_progress' => 'badge-inprogress', 'resolved' => 'badge-resolved', default => 'badge-pending' };
                            $badgeLabel = match($issue->status) { 'in_progress' => 'In Progress', 'resolved' => 'Resolved', default => 'Pending' };
                            $typeCls    = $typeClassMap[$issue->issue_type] ?? 'type-other';
                            $priColor   = $priorityColorMap[$issue->priority] ?? '#64748b';
                            @endphp
                            <tr>
                                <td class="td-id">MNT-{{ str_pad($issue->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="td-room">
                                    Room {{ $issue->room->room_number }}
                                    <span style="font-size:0.72rem;color:var(--gray-400);">Fl.{{ $issue->room->floor }}</span>
                                </td>
                                <td>
                                    @if ($issue->issue_type)
                                        <span class="type-chip {{ $typeCls }}">{{ $issue->issue_type }}</span>
                                    @else
                                        <span style="color:var(--gray-400);">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($issue->priority)
                                        <span style="font-size:0.78rem;font-weight:700;color:{{ $priColor }}">{{ $issue->priority }}</span>
                                    @else
                                        <span style="color:var(--gray-400);">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $badgeCls }}">
                                        <span class="badge-dot"></span>{{ $badgeLabel }}
                                    </span>
                                </td>
                                <td class="td-date">{{ $issue->reported_at->format('d M Y, H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>
</main>

<!-- ═══════════ SUCCESS OVERLAY ═══════════ -->
<div class="success-overlay" id="successOverlay">
    <div class="success-box">
        <div class="success-ring">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2>Issue Reported!</h2>
        <p>Your maintenance report has been submitted. The maintenance team has been notified and will attend to this shortly.</p>
        <div class="issue-ref">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Issue ID: <span id="overlayIssueId"></span>
        </div>
        <div class="success-detail">
            <div>
                <div class="sd-label">Room</div>
                <div class="sd-value" id="overlayRoom">—</div>
            </div>
            <div>
                <div class="sd-label">Issue Type</div>
                <div class="sd-value" id="overlayType">—</div>
            </div>
            <div>
                <div class="sd-label">Priority</div>
                <div class="sd-value" id="overlayPriority">—</div>
            </div>
            <div>
                <div class="sd-label">Status</div>
                <div class="sd-value" style="color:var(--amber)">Pending</div>
            </div>
        </div>
        <div class="success-btns">
            <button class="btn-back-dash" onclick="window.location.href='{{ route('housedash') }}'">Back to Dashboard</button>
            <button class="btn-log-another" onclick="closeOverlay()">Log Another Issue</button>
        </div>
    </div>
</div>

<script>
    /* ── Show success overlay from session flash ── */
    @if (session('overlay_issue_id'))
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('overlayIssueId').textContent  = @json(session('overlay_issue_id'));
        document.getElementById('overlayRoom').textContent     = @json(session('overlay_room'));
        document.getElementById('overlayType').textContent     = @json(session('overlay_type'));
        document.getElementById('overlayPriority').textContent = @json(session('overlay_priority'));
        document.getElementById('successOverlay').classList.add('open');
    });
    @endif

    function closeOverlay() {
        document.getElementById('successOverlay').classList.remove('open');
    }

    /* ── Char counter ── */
    function updateCharCount() {
        const len = document.getElementById('issueDesc').value.length;
        document.getElementById('charCount').textContent = len + ' / 1000';
    }

    /* ── File upload ── */
    function handleFile(e) {
        const file = e.target.files[0];
        if (!file) return;
        const area = document.getElementById('uploadArea');
        area.classList.add('has-file');
        document.getElementById('uploadFilename').textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
    }

    /* ── Drag & drop ── */
    const uploadArea = document.getElementById('uploadArea');
    uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.style.borderColor = 'var(--orange)'; });
    uploadArea.addEventListener('dragleave', () => { if (!uploadArea.classList.contains('has-file')) uploadArea.style.borderColor = ''; });
    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            document.getElementById('photoInput').files = e.dataTransfer.files;
            handleFile({ target: { files: [file] } });
        }
    });

    /* ── Client-side validation ── */
    function clearError(id) {
        document.getElementById(id).classList.remove('error');
        const errId = id === 'roomSelect' ? 'err-room' : id === 'issueType' ? 'err-type' : 'err-desc';
        document.getElementById(errId).classList.remove('show');
    }

    function validate() {
        let ok = true;

        if (!document.getElementById('roomSelect').value) {
            document.getElementById('roomSelect').classList.add('error');
            document.getElementById('err-room').classList.add('show');
            ok = false;
        }

        if (!document.getElementById('issueType').value) {
            document.getElementById('issueType').classList.add('error');
            document.getElementById('err-type').classList.add('show');
            ok = false;
        }

        const desc = document.getElementById('issueDesc').value.trim();
        if (desc.length < 10) {
            document.getElementById('issueDesc').classList.add('error');
            document.getElementById('err-desc').classList.add('show');
            ok = false;
        }

        return ok;
    }

    /* ── Submit ── */
    function submitForm() {
        if (!validate()) return;

        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<div class="spinner"></div> Submitting…';
        btn.disabled = true;

        document.getElementById('mainForm').submit();
    }
</script>
<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
