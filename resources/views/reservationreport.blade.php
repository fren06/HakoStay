<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservation Report – HakoStay</title>
<link rel="stylesheet" href="{{ asset('css/darkmode.css') }}">
<script>(function(){if(localStorage.getItem('hakoTheme')==='dark')document.documentElement.setAttribute('data-theme','dark');}());</script>
<style>
  :root {
    --navy: #0f2d52;
    --navy-light: #1a3d6b;
    --navy-hover: #234d85;
    --orange: #ea6c00;
    --blue: #2563eb;
    --green: #16a34a;
    --red: #dc2626;
    --amber: #d97706;
    --slate: #64748b;
    --sidebar-w: 256px;
    --topbar-h: 60px;
    --card-radius: 12px;
    --shadow: 0 2px 12px rgba(0,0,0,.08);
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:'Segoe UI', system-ui, sans-serif; background:#f1f5f9; color:#1e293b; }

  /* ── Sidebar ── */
  .sidebar {
    position:fixed; top:0; left:0; width:var(--sidebar-w); height:100vh;
    background:var(--navy); display:flex; flex-direction:column; z-index:100; overflow-y:auto;
  }
  .sidebar-brand { padding:20px 18px 16px; border-bottom:1px solid rgba(255,255,255,.1); }
  .brand-name { color:#fff; font-size:1.35rem; font-weight:700; letter-spacing:.5px; }
  .brand-sub  { color:rgba(255,255,255,.5); font-size:.72rem; text-transform:uppercase; letter-spacing:1px; margin-top:3px; }
  .nav-section { padding:18px 10px 4px; }
  .nav-label { color:rgba(255,255,255,.35); font-size:.65rem; text-transform:uppercase; letter-spacing:1.2px; padding:0 8px 6px; }
  .nav-item {
    display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px;
    color:rgba(255,255,255,.72); font-size:.875rem; text-decoration:none; cursor:pointer;
    transition:background .15s, color .15s; margin-bottom:2px;
    border:none; background:none; font-family:inherit; width:100%; text-align:left;
  }
  .nav-item:hover  { background:var(--navy-hover); color:#fff; }
  .nav-item.active { background:rgba(255,255,255,.14); color:#fff; font-weight:600; }
  .nav-icon { width:18px; text-align:center; flex-shrink:0; }
  .sidebar-footer { margin-top:auto; padding:16px; border-top:1px solid rgba(255,255,255,.1); }
  .staff-card { display:flex; align-items:center; gap:10px; }
  .staff-avatar {
    width:36px; height:36px; border-radius:50%; background:var(--orange);
    color:#fff; font-weight:700; font-size:.8rem;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
  }
  .staff-name { color:#fff; font-size:.82rem; font-weight:600; line-height:1.3; }
  .staff-role { color:rgba(255,255,255,.45); font-size:.7rem; }

  /* ── Topbar ── */
  .topbar {
    position:fixed; top:0; left:var(--sidebar-w); right:0; height:var(--topbar-h);
    background:#fff; border-bottom:1px solid #e2e8f0;
    display:flex; align-items:center; justify-content:space-between;
    padding:0 28px; z-index:90;
  }
  .topbar-title { font-size:1.25rem; font-weight:700; color:var(--navy); }
  .topbar-date  { color:var(--slate); font-size:.82rem; }

  /* ── Main ── */
  .main {
    margin-left:var(--sidebar-w); padding-top:var(--topbar-h);
    min-height:100vh; padding:calc(var(--topbar-h) + 24px) 28px 40px;
  }
  .page-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:22px; }
  .page-title  { font-size:1.3rem; font-weight:700; color:var(--navy); }
  .page-sub    { color:var(--slate); font-size:.82rem; margin-top:3px; }

  /* ── Filter Card ── */
  .filter-card {
    background:#fff; border-radius:var(--card-radius); padding:22px 24px;
    box-shadow:var(--shadow); margin-bottom:22px;
  }
  .filter-card-header {
    display:flex; align-items:center; gap:8px; margin-bottom:18px;
    font-size:.82rem; font-weight:700; color:var(--navy); text-transform:uppercase; letter-spacing:.6px;
  }
  .filter-grid {
    display:grid; grid-template-columns:1fr 1fr 1fr 1fr auto; gap:14px; align-items:end;
  }
  .filter-group { display:flex; flex-direction:column; gap:5px; }
  .filter-label { font-size:.72rem; font-weight:700; color:var(--slate); text-transform:uppercase; letter-spacing:.5px; }
  .filter-input, .filter-select {
    padding:9px 12px; border:1.5px solid #e2e8f0; border-radius:8px;
    font-size:.82rem; color:#1e293b; background:#fff; outline:none;
    transition:border-color .15s;
  }
  .filter-input:focus, .filter-select:focus { border-color:var(--blue); }
  .date-row { display:grid; grid-template-columns:1fr 1fr; gap:8px; }
  .btn-generate {
    display:flex; align-items:center; gap:8px; padding:10px 22px;
    background:var(--blue); color:#fff; border:none; border-radius:8px;
    font-size:.875rem; font-weight:700; cursor:pointer; transition:background .15s; white-space:nowrap;
  }
  .btn-generate:hover { background:#1d4ed8; }
  .btn-clear-filters {
    display:flex; align-items:center; gap:6px; padding:10px 14px;
    background:#f1f5f9; color:var(--slate); border:1px solid #e2e8f0; border-radius:8px;
    font-size:.82rem; cursor:pointer; text-decoration:none; transition:border-color .15s;
  }
  .btn-clear-filters:hover { border-color:#cbd5e1; }

  /* Active filter chips */
  .filter-summary { display:flex; align-items:center; gap:8px; margin-top:14px; flex-wrap:wrap; }
  .filter-chip {
    display:inline-flex; align-items:center; gap:5px; padding:3px 10px;
    background:#eff6ff; color:#1d4ed8; border-radius:20px; font-size:.72rem; font-weight:600;
  }

  /* ── Results Card ── */
  .results-card {
    background:#fff; border-radius:var(--card-radius); padding:0;
    box-shadow:var(--shadow); overflow:hidden;
  }
  .results-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 24px; border-bottom:1px solid #f1f5f9;
  }
  .results-title { font-size:.95rem; font-weight:700; color:#0f172a; }
  .results-meta  { display:flex; align-items:center; gap:10px; }
  .record-count  {
    background:#f1f5f9; color:var(--slate); font-size:.75rem; font-weight:600;
    padding:4px 12px; border-radius:20px;
  }
  .btn-icon {
    display:flex; align-items:center; gap:6px; padding:8px 14px;
    border-radius:8px; font-size:.78rem; font-weight:600; cursor:pointer;
    transition:all .15s; border:1.5px solid;
  }
  .btn-print { border-color:#e2e8f0; color:var(--slate); background:#fff; }
  .btn-print:hover { border-color:var(--navy); color:var(--navy); }

  /* ── Table ── */
  .table-wrap { overflow-x:auto; }
  .data-table  { width:100%; border-collapse:collapse; min-width:960px; }
  .data-table th {
    text-align:left; font-size:.68rem; font-weight:700; text-transform:uppercase;
    letter-spacing:.6px; color:var(--slate); padding:10px 14px;
    background:#f8fafc; border-bottom:2px solid #f1f5f9; white-space:nowrap;
  }
  .data-table td {
    padding:11px 14px; font-size:.82rem; color:#334155;
    border-bottom:1px solid #f8fafc; vertical-align:middle;
  }
  .data-table tr:last-child td { border-bottom:none; }
  .data-table tr:hover td { background:#fafbff; }
  .data-table tr.summary-row td {
    background:#f8fafc; font-weight:700; color:#0f172a;
    border-top:2px solid #e2e8f0; font-size:.85rem;
  }

  .bid { font-family:monospace; font-weight:600; color:var(--navy); font-size:.8rem; }
  .guest-cell { display:flex; align-items:center; gap:9px; }
  .avatar-sm {
    width:28px; height:28px; border-radius:50%; background:var(--navy);
    color:#fff; font-size:.62rem; font-weight:700;
    display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;
  }
  .g-name   { font-weight:600; color:#1e293b; white-space:nowrap; }
  .room-chip { background:#f1f5f9; color:#334155; font-size:.72rem; font-weight:700; padding:2px 8px; border-radius:5px; }
  .type-text { font-size:.72rem; color:var(--slate); white-space:nowrap; }

  .badge { display:inline-flex; align-items:center; padding:3px 9px; border-radius:20px; font-size:.7rem; font-weight:600; white-space:nowrap; }
  .badge-confirmed  { background:#dbeafe; color:#1d4ed8; }
  .badge-checkedin  { background:#dcfce7; color:#15803d; }
  .badge-checkedout { background:#fef9c3; color:#854d0e; }
  .badge-cancelled  { background:#fee2e2; color:#b91c1c; }

  .src-badge { padding:2px 8px; border-radius:4px; font-size:.68rem; font-weight:600; white-space:nowrap; }
  .src-website { background:#ede9fe; color:#6d28d9; }
  .src-phone   { background:#e0f2fe; color:#0369a1; }
  .src-email   { background:#fce7f3; color:#9d174d; }
  .src-ota     { background:#fff7ed; color:#c2410c; }

  .amt { font-weight:700; white-space:nowrap; }

  /* ── Empty state ── */
  .empty-row td { text-align:center; padding:60px 24px; color:var(--slate); }
  .empty-icon  { font-size:2.5rem; margin-bottom:10px; }
  .empty-title { font-size:.95rem; font-weight:700; color:#334155; margin-bottom:5px; }
  .empty-sub   { font-size:.8rem; }

  /* ── Print styles ── */
  @media print {
    .sidebar, .topbar, .filter-card, .btn-print, .btn-generate, .btn-clear-filters { display:none !important; }
    .main { margin:0; padding:0; }
    .results-card { box-shadow:none; border-radius:0; }
    .results-header { padding:12px 0; }
    body { background:#fff; }
  }
</style>
</head>
<body>

<!-- ══ Sidebar ══ -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-name">HakoStay</div>
    <div class="brand-sub">Management Portal</div>
  </div>
  <div class="nav-section">
    <div class="nav-label">Overview</div>
    <a href="{{ route('managementdash') }}" class="nav-item">
      <span class="nav-icon">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
        </svg>
      </span>
      Dashboard
    </a>
    <a href="{{ route('reservationreport') }}" class="nav-item active">
      <span class="nav-icon">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 0 1 0 10h-2"/><line x1="8" y1="12" x2="16" y2="12"/>
        </svg>
      </span>
      Reservation Report
    </a>
    <a href="{{ route('audittrail') }}" class="nav-item">
      <span class="nav-icon">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
        </svg>
      </span>
      Audit Trail
    </a>
    <button type="button" class="nav-item" onclick="toggleTheme()">
      <span class="nav-icon">
        <svg id="themeIcon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
        </svg>
      </span>
      <span id="themeLabel">Dark Mode</span>
    </button>
  </div>
  <div class="sidebar-footer">
    <div class="staff-card">
      <div class="staff-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div>
        <div class="staff-name">{{ auth()->user()->name }}</div>
        <div class="staff-role">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div>
      </div>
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
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
        </svg>
        Sign Out
      </button>
    </form>
  </div>
</aside>

<!-- ══ Topbar ══ -->
<header class="topbar">
  <div class="topbar-title">Reservation Report</div>
  <div class="topbar-date" id="topbarDate"></div>
</header>

<!-- ══ Main ══ -->
<main class="main">

  <div class="page-header">
    <div>
      <div class="page-title">Reservation Report</div>
      <div class="page-sub">Filter bookings and generate a printable report</div>
    </div>
  </div>

  <!-- Filter Card -->
  <div class="filter-card">
    <div class="filter-card-header">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
      </svg>
      Filter Options
    </div>

    <form method="GET" action="{{ route('reservationreport') }}">
      <div class="filter-grid">

        {{-- Date range --}}
        <div class="filter-group">
          <label class="filter-label">Date Range (Check-In)</label>
          <div class="date-row">
            <input type="date" name="date_from" class="filter-input"
                   value="{{ request('date_from') }}">
            <input type="date" name="date_to" class="filter-input"
                   value="{{ request('date_to') }}">
          </div>
        </div>

        {{-- Room Type --}}
        <div class="filter-group">
          <label class="filter-label">Room Type</label>
          <select name="room_type" class="filter-select">
            <option value="">All Room Types</option>
            @foreach ($roomTypes as $rt)
              <option value="{{ $rt->id }}" {{ request('room_type') == $rt->id ? 'selected' : '' }}>
                {{ $rt->type_name }}
              </option>
            @endforeach
          </select>
        </div>

        {{-- Booking Source --}}
        <div class="filter-group">
          <label class="filter-label">Booking Source</label>
          <select name="booking_source" class="filter-select">
            <option value="">All Sources</option>
            <option value="website" {{ request('booking_source') === 'website' ? 'selected' : '' }}>Website</option>
            <option value="phone"   {{ request('booking_source') === 'phone'   ? 'selected' : '' }}>Phone</option>
            <option value="email"   {{ request('booking_source') === 'email'   ? 'selected' : '' }}>Email</option>
            <option value="ota"     {{ request('booking_source') === 'ota'     ? 'selected' : '' }}>OTA</option>
          </select>
        </div>

        {{-- Status --}}
        <div class="filter-group">
          <label class="filter-label">Booking Status</label>
          <select name="status" class="filter-select">
            <option value="">All Statuses</option>
            <option value="confirmed"   {{ request('status') === 'confirmed'   ? 'selected' : '' }}>Confirmed</option>
            <option value="checked_in"  {{ request('status') === 'checked_in'  ? 'selected' : '' }}>Checked In</option>
            <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
            <option value="cancelled"   {{ request('status') === 'cancelled'   ? 'selected' : '' }}>Cancelled</option>
          </select>
        </div>

        {{-- Actions --}}
        <div class="filter-group">
          <label class="filter-label">&nbsp;</label>
          <div style="display:flex;gap:8px;">
            <button type="submit" class="btn-generate">
              <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
              </svg>
              Generate
            </button>
            <a href="{{ route('reservationreport') }}" class="btn-clear-filters">Clear</a>
          </div>
        </div>

      </div>

      {{-- Active filter chips --}}
      @php
        $chips = [];
        if (request('date_from') || request('date_to'))
            $chips[] = '📅 ' . (request('date_from') ?? '…') . ' → ' . (request('date_to') ?? '…');
        if (request('room_type'))
            $chips[] = '🛏 ' . ($roomTypes->firstWhere('id', request('room_type'))?->type_name ?? request('room_type'));
        if (request('booking_source'))
            $chips[] = '📌 ' . ucfirst(request('booking_source'));
        if (request('status'))
            $chips[] = '🏷 ' . ucwords(str_replace('_', ' ', request('status')));
      @endphp
      @if (count($chips))
        <div class="filter-summary">
          <span style="font-size:.72rem;color:var(--slate);font-weight:600;">Active filters:</span>
          @foreach ($chips as $chip)
            <span class="filter-chip">{{ $chip }}</span>
          @endforeach
        </div>
      @endif
    </form>
  </div>

  <!-- Results Card -->
  <div class="results-card">
    <div class="results-header">
      <div class="results-title">Report Results</div>
      <div class="results-meta">
        <span class="record-count">
          {{ $totals['count'] }} {{ Str::plural('booking', $totals['count']) }}
        </span>
        <button class="btn-icon btn-print" onclick="window.print()">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="6 9 6 2 18 2 18 9"/>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
            <rect x="6" y="14" width="12" height="8"/>
          </svg>
          Print Report
        </button>
      </div>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Booking ID</th>
            <th>Guest Name</th>
            <th>Room</th>
            <th>Room Type</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Source</th>
            <th>Status</th>
            <th>Amount (RM)</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($bookings as $booking)
            @php
              $initials = collect(explode(' ', $booking->guest?->name ?? 'G'))
                  ->map(fn($w) => strtoupper($w[0] ?? ''))
                  ->take(2)
                  ->join('');

              $statusMap = [
                  'confirmed'   => ['badge-confirmed',  'Confirmed'],
                  'checked_in'  => ['badge-checkedin',  'Checked In'],
                  'checked_out' => ['badge-checkedout', 'Checked Out'],
                  'cancelled'   => ['badge-cancelled',  'Cancelled'],
              ];
              [$statusClass, $statusLabel] = $statusMap[$booking->booking_status] ?? ['badge-confirmed', ucfirst($booking->booking_status)];

              $srcMap = [
                  'website' => ['src-website', 'Website'],
                  'phone'   => ['src-phone',   'Phone'],
                  'email'   => ['src-email',   'Email'],
                  'ota'     => ['src-ota',     'OTA'],
              ];
              [$srcClass, $srcLabel] = $srcMap[$booking->booking_source] ?? ['src-website', ucfirst($booking->booking_source)];
            @endphp
            <tr>
              <td><span class="bid">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span></td>
              <td>
                <div class="guest-cell">
                  <div class="avatar-sm">{{ $initials }}</div>
                  <span class="g-name">{{ $booking->guest?->name ?? '—' }}</span>
                </div>
              </td>
              <td><span class="room-chip">{{ $booking->room?->room_number ?? '—' }}</span></td>
              <td class="type-text">{{ $booking->room?->roomType?->type_name ?? '—' }}</td>
              <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td>
              <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td>
              <td><span class="src-badge {{ $srcClass }}">{{ $srcLabel }}</span></td>
              <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
              <td class="amt">{{ number_format($booking->total_amount, 2) }}</td>
            </tr>
          @empty
            <tr class="empty-row">
              <td colspan="9">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">No bookings found</div>
                <div class="empty-sub">Try adjusting your filters or widening the date range.</div>
              </td>
            </tr>
          @endforelse

          @if ($bookings->count() > 0)
            <tr class="summary-row">
              <td colspan="8" style="text-align:right;padding-right:20px;">
                Total Bookings: <strong>{{ $totals['count'] }}</strong>
                &nbsp;|&nbsp; Total Revenue:
              </td>
              <td class="amt" style="color:var(--green);">
                {{ number_format($totals['amount'], 2) }}
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>

</main>

<script>
  document.getElementById('topbarDate').textContent =
    new Date().toLocaleDateString('en-MY', { weekday:'short', year:'numeric', month:'short', day:'numeric' });

  function toggleTheme() {
    const html = document.documentElement;
    const isDark = html.getAttribute('data-theme') === 'dark';
    if (isDark) {
      html.removeAttribute('data-theme');
      localStorage.setItem('hakoTheme', 'light');
      document.getElementById('themeLabel').textContent = 'Dark Mode';
    } else {
      html.setAttribute('data-theme', 'dark');
      localStorage.setItem('hakoTheme', 'dark');
      document.getElementById('themeLabel').textContent = 'Light Mode';
    }
  }

  (function() {
    if (localStorage.getItem('hakoTheme') === 'dark') {
      document.getElementById('themeLabel').textContent = 'Light Mode';
    }
  })();
</script>
</body>
</html>
