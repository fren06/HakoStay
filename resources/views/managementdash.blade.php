<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Management Dashboard – HakoStay</title>
<link rel="stylesheet" href="{{ asset('css/darkmode.css') }}">
<script>(function(){if(localStorage.getItem('hakoTheme')==='dark')document.documentElement.setAttribute('data-theme','dark');}());</script>
<style>
  :root {
    --navy: #0f2d52;
    --navy-light: #1a3d6b;
    --navy-hover: #234d85;
    --orange: #ea6c00;
    --sidebar-w: 256px;
    --topbar-h: 60px;
    --blue: #2563eb;
    --green: #16a34a;
    --green-light: #22c55e;
    --red: #dc2626;
    --amber: #d97706;
    --purple: #9333ea;
    --slate: #64748b;
    --card-radius: 12px;
    --shadow: 0 2px 12px rgba(0,0,0,.08);
  }
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: 'Segoe UI', system-ui, sans-serif; background:#f1f5f9; color:#1e293b; }

  /* ── Sidebar ── */
  .sidebar {
    position: fixed; top:0; left:0; width:var(--sidebar-w); height:100vh;
    background:var(--navy); display:flex; flex-direction:column; z-index:100;
    overflow-y:auto;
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
  .topbar-right { display:flex; align-items:center; gap:16px; }
  .topbar-date { color:var(--slate); font-size:.82rem; }
  .topbar-badge {
    background:var(--navy); color:#fff; font-size:.72rem; font-weight:600;
    padding:4px 10px; border-radius:20px;
  }

  /* ── Main ── */
  .main {
    margin-left:var(--sidebar-w); padding-top:var(--topbar-h);
    min-height:100vh; padding-left:28px; padding-right:28px; padding-bottom:36px;
  }
  .page-header { padding:24px 0 20px; display:flex; align-items:center; justify-content:space-between; }
  .page-title { font-size:1.3rem; font-weight:700; color:var(--navy); }
  .page-sub   { color:var(--slate); font-size:.82rem; margin-top:3px; }
  .refresh-btn {
    display:flex; align-items:center; gap:7px; padding:8px 16px;
    background:#fff; border:1px solid #e2e8f0; border-radius:8px;
    font-size:.82rem; color:var(--slate); cursor:pointer; transition:all .15s;
  }
  .refresh-btn:hover { border-color:var(--blue); color:var(--blue); }
  .refresh-btn svg { transition:transform .5s; }
  .refresh-btn.spinning svg { transform:rotate(360deg); }

  /* ── KPI Cards ── */
  .kpi-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:24px; }
  .kpi-card {
    background:#fff; border-radius:var(--card-radius); padding:22px 22px 20px;
    box-shadow:var(--shadow); position:relative; overflow:hidden;
  }
  .kpi-card::before {
    content:''; position:absolute; inset:0;
    border-radius:var(--card-radius); pointer-events:none;
  }
  .kpi-card.occ::before { box-shadow: inset 0 0 0 2px var(--blue); }
  .kpi-card.rev::before { box-shadow: inset 0 0 0 2px var(--green); }
  .kpi-card.arr::before { box-shadow: inset 0 0 0 2px var(--amber); }
  .kpi-card.dep::before { box-shadow: inset 0 0 0 2px var(--purple); }
  .kpi-label { font-size:.72rem; text-transform:uppercase; letter-spacing:.8px; color:var(--slate); font-weight:600; margin-bottom:12px; }
  .kpi-main  { display:flex; align-items:center; gap:14px; }
  .kpi-value { font-size:1.9rem; font-weight:800; color:#0f172a; line-height:1; }
  .kpi-value span { font-size:1rem; font-weight:500; color:var(--slate); }
  .kpi-delta {
    font-size:.72rem; font-weight:600; padding:2px 7px; border-radius:12px;
    position:absolute; top:18px; right:18px;
  }
  .kpi-delta.up   { background:#dcfce7; color:#15803d; }
  .kpi-delta.down { background:#fee2e2; color:#b91c1c; }
  .kpi-delta.flat { background:#f1f5f9; color:#64748b; }
  .kpi-sub { font-size:.76rem; color:var(--slate); margin-top:8px; }

  /* Circular occupancy ring */
  .occ-ring-wrap { position:relative; width:60px; height:60px; flex-shrink:0; }
  .occ-ring-wrap svg { transform:rotate(-90deg); }
  .ring-track { fill:none; stroke:#e2e8f0; stroke-width:6; }
  .ring-fill  { fill:none; stroke:#2563eb; stroke-width:6; stroke-linecap:round;
                transition:stroke-dashoffset 1.2s ease; }
  .ring-label {
    position:absolute; inset:0; display:flex; align-items:center; justify-content:center;
    font-size:.72rem; font-weight:700; color:var(--blue);
  }

  /* ── Charts Row ── */
  .charts-row { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:24px; }
  .chart-card {
    background:#fff; border-radius:var(--card-radius); padding:22px;
    box-shadow:var(--shadow);
  }
  .chart-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
  .chart-title  { font-size:.95rem; font-weight:700; color:#0f172a; }
  .chart-legend { display:flex; align-items:center; gap:14px; }
  .legend-dot   { display:flex; align-items:center; gap:5px; font-size:.72rem; color:var(--slate); }
  .legend-dot::before { content:''; width:10px; height:10px; border-radius:2px; flex-shrink:0; }
  .legend-dot.blue::before  { background:#2563eb; }
  .legend-dot.green::before { background:#22c55e; }
  .chart-area   { position:relative; height:200px; }
  canvas { width:100% !important; height:100% !important; }

  /* ── Booking Table ── */
  .table-card {
    background:#fff; border-radius:var(--card-radius); padding:22px;
    box-shadow:var(--shadow);
  }
  .table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:18px; }
  .table-title  { font-size:.95rem; font-weight:700; color:#0f172a; }
  .table-count  { background:#f1f5f9; color:var(--slate); font-size:.75rem; font-weight:600;
                  padding:3px 10px; border-radius:12px; }
  .data-table   { width:100%; border-collapse:collapse; }
  .data-table th {
    text-align:left; font-size:.7rem; font-weight:700; text-transform:uppercase;
    letter-spacing:.6px; color:var(--slate); padding:0 12px 10px;
    border-bottom:2px solid #f1f5f9;
  }
  .data-table td {
    padding:12px; font-size:.82rem; color:#334155;
    border-bottom:1px solid #f8fafc; vertical-align:middle;
  }
  .data-table tr:last-child td { border-bottom:none; }
  .data-table tr:hover td { background:#fafbff; }
  .avatar-sm {
    width:30px; height:30px; border-radius:50%; background:var(--navy);
    color:#fff; font-size:.65rem; font-weight:700;
    display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;
  }
  .guest-cell { display:flex; align-items:center; gap:10px; }
  .guest-name { font-weight:600; color:#1e293b; }
  .badge {
    display:inline-flex; align-items:center; gap:4px;
    padding:3px 10px; border-radius:20px; font-size:.72rem; font-weight:600;
  }
  .badge-confirmed  { background:#dbeafe; color:#1d4ed8; }
  .badge-checkedin  { background:#dcfce7; color:#15803d; }
  .badge-checkedout { background:#fef9c3; color:#854d0e; }
  .badge-cancelled  { background:#fee2e2; color:#b91c1c; }
  .src-badge { padding:2px 8px; border-radius:4px; font-size:.68rem; font-weight:600; }
  .src-website { background:#ede9fe; color:#6d28d9; }
  .src-phone   { background:#e0f2fe; color:#0369a1; }
  .src-email   { background:#fce7f3; color:#9d174d; }
  .src-walkin  { background:#f0fdf4; color:#166534; }
  .src-ota     { background:#fff7ed; color:#c2410c; }
  .room-chip {
    background:#f1f5f9; color:#334155; font-size:.75rem; font-weight:600;
    padding:3px 9px; border-radius:6px; display:inline-block;
  }
  .empty-row td { text-align:center; padding:40px; color:var(--slate); font-size:.85rem; }

  /* ── Responsive ── */
  @media (max-width:1200px) { .kpi-grid { grid-template-columns:repeat(2,1fr); } }
  @media (max-width:900px)  { .charts-row { grid-template-columns:1fr; } }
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
    <a href="{{ route('managementdash') }}" class="nav-item active">
      <span class="nav-icon">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
          <rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
        </svg>
      </span>
      Dashboard
    </a>
    <a href="{{ route('reservationreport') }}" class="nav-item">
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
    <button type="button" class="nav-item" onclick="toggleTheme()" style="border:none;background:none;text-align:left;font-family:inherit;font-size:.875rem;width:100%;cursor:pointer;">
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
        transition:background .15s, color .15s;
      " onmouseover="this.style.background='rgba(255,255,255,.14)';this.style.color='#fff'"
         onmouseout="this.style.background='rgba(255,255,255,.07)';this.style.color='rgba(255,255,255,.65)'">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
        Sign Out
      </button>
    </form>
  </div>
</aside>

<!-- ══ Topbar ══ -->
<header class="topbar">
  <div class="topbar-title">Management Dashboard</div>
  <div class="topbar-right">
    <div class="topbar-date" id="topbarDate"></div>
    <div class="topbar-badge">Live</div>
  </div>
</header>

<!-- ══ Main Content ══ -->
<main class="main">

  <!-- Page header -->
  <div class="page-header">
    <div>
      <div class="page-title">Today's Overview</div>
      <div class="page-sub">Data as of {{ now()->format('D, d M Y') }} &middot; {{ $totalRooms }} total rooms</div>
    </div>
    <button class="refresh-btn" id="refreshBtn" onclick="window.location.reload()">
      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path d="M23 4v6h-6"/><path d="M1 20v-6h6"/>
        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
      </svg>
      Refresh
    </button>
  </div>

  <!-- KPI Cards -->
  <div class="kpi-grid">

    <!-- Occupancy -->
    <div class="kpi-card occ">
      <div class="kpi-label">Live Occupancy Rate</div>
      <div class="kpi-main">
        <div>
          <div class="kpi-value">{{ $occupancyPct }}<span>%</span></div>
          <div class="kpi-sub">{{ $occupiedRooms }} of {{ $totalRooms }} rooms occupied</div>
        </div>
        <div class="occ-ring-wrap" style="margin-left:auto;">
          <svg viewBox="0 0 60 60" width="60" height="60">
            <circle class="ring-track" cx="30" cy="30" r="25"/>
            <circle class="ring-fill" id="ringFill" cx="30" cy="30" r="25"
              stroke-dasharray="157.08" stroke-dashoffset="157.08"/>
          </svg>
          <div class="ring-label">{{ $occupancyPct }}%</div>
        </div>
      </div>
      @if($occDelta > 0)
        <span class="kpi-delta up">▲ {{ $occDelta }}%</span>
      @elseif($occDelta < 0)
        <span class="kpi-delta down">▼ {{ abs($occDelta) }}%</span>
      @else
        <span class="kpi-delta flat">= vs yesterday</span>
      @endif
    </div>

    <!-- Revenue -->
    <div class="kpi-card rev">
      <div class="kpi-label">Total Revenue Today</div>
      <div class="kpi-main">
        <div>
          <div class="kpi-value"><span>RM&nbsp;</span>{{ number_format($todayRevenue, 0) }}</div>
          <div class="kpi-sub">From {{ $revenueCount }} completed {{ Str::plural('transaction', $revenueCount) }}</div>
        </div>
      </div>
      @if($revDelta !== null)
        @if($revDelta >= 0)
          <span class="kpi-delta up">▲ {{ $revDelta }}%</span>
        @else
          <span class="kpi-delta down">▼ {{ abs($revDelta) }}%</span>
        @endif
      @else
        <span class="kpi-delta flat">No data yesterday</span>
      @endif
    </div>

    <!-- Arrivals -->
    <div class="kpi-card arr">
      <div class="kpi-label">Total Arrivals Today</div>
      <div class="kpi-main">
        <div>
          <div class="kpi-value">{{ $todayArrivals }}</div>
          <div class="kpi-sub">{{ $pendingArrivals }} pending check-in</div>
        </div>
      </div>
      @if($arrDelta > 0)
        <span class="kpi-delta up">+{{ $arrDelta }} vs yesterday</span>
      @elseif($arrDelta < 0)
        <span class="kpi-delta down">{{ $arrDelta }} vs yesterday</span>
      @else
        <span class="kpi-delta flat">Same as yesterday</span>
      @endif
    </div>

    <!-- Departures -->
    <div class="kpi-card dep">
      <div class="kpi-label">Total Departures Today</div>
      <div class="kpi-main">
        <div>
          <div class="kpi-value">{{ $todayDepartures }}</div>
          <div class="kpi-sub">{{ $completedDepartures }} checked out</div>
        </div>
      </div>
      @if($depDelta > 0)
        <span class="kpi-delta up">+{{ $depDelta }} vs yesterday</span>
      @elseif($depDelta < 0)
        <span class="kpi-delta down">{{ $depDelta }} vs yesterday</span>
      @else
        <span class="kpi-delta flat">Same as yesterday</span>
      @endif
    </div>

  </div>

  <!-- Charts Row -->
  <div class="charts-row">
    <div class="chart-card">
      <div class="chart-header">
        <div class="chart-title">7-Day Occupancy Rate</div>
        <div class="chart-legend">
          <span class="legend-dot blue">Occupancy %</span>
        </div>
      </div>
      <div class="chart-area">
        <canvas id="occChart"></canvas>
      </div>
    </div>
    <div class="chart-card">
      <div class="chart-header">
        <div class="chart-title">7-Day Revenue Trend</div>
        <div class="chart-legend">
          <span class="legend-dot green">Revenue (RM)</span>
        </div>
      </div>
      <div class="chart-area">
        <canvas id="revChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Today's Bookings Table -->
  <div class="table-card">
    <div class="table-header">
      <div class="chart-title">Today's Bookings Summary</div>
      <span class="table-count">{{ $todayBookings->count() }} {{ Str::plural('record', $todayBookings->count()) }}</span>
    </div>
    <table class="data-table">
      <thead>
        <tr>
          <th>Booking ID</th>
          <th>Guest</th>
          <th>Room</th>
          <th>Check-In</th>
          <th>Check-Out</th>
          <th>Source</th>
          <th>Status</th>
          <th>Amount</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($todayBookings as $booking)
          @php
            $statusMap = [
              'confirmed'   => ['badge-confirmed',  'Confirmed'],
              'checked_in'  => ['badge-checkedin',  'Checked In'],
              'checked_out' => ['badge-checkedout', 'Checked Out'],
              'cancelled'   => ['badge-cancelled',  'Cancelled'],
            ];
            [$badgeClass, $badgeLabel] = $statusMap[$booking->booking_status] ?? ['badge-confirmed', $booking->booking_status];

            $srcKey = strtolower(str_replace([' ', '-'], '', $booking->booking_source ?? ''));
            $srcClassMap = ['website'=>'src-website','phone'=>'src-phone','email'=>'src-email','walkin'=>'src-walkin','ota'=>'src-ota'];
            $srcClass = $srcClassMap[$srcKey] ?? 'src-website';
            $srcLabel = ucfirst($booking->booking_source ?? 'N/A');

            $initials = collect(explode(' ', $booking->guest->name ?? ''))
                ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                ->take(2)->implode('');
          @endphp
          <tr>
            <td><span style="font-family:monospace;font-weight:600;color:var(--navy)">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span></td>
            <td>
              <div class="guest-cell">
                <div class="avatar-sm">{{ $initials }}</div>
                <div class="guest-name">{{ $booking->guest->name ?? '—' }}</div>
              </div>
            </td>
            <td>
              <span class="room-chip">{{ $booking->room->room_number ?? '—' }}</span>
              <span style="font-size:.72rem;color:var(--slate)"> {{ $booking->room->roomType->type_name ?? '' }}</span>
            </td>
            <td>{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</td>
            <td><span class="src-badge {{ $srcClass }}">{{ $srcLabel }}</span></td>
            <td><span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span></td>
            <td style="font-weight:700">RM {{ number_format($booking->total_amount, 0) }}</td>
          </tr>
        @empty
          <tr class="empty-row">
            <td colspan="8">No arrivals or departures scheduled for today.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</main>

<script>
/* ── Live clock in topbar ── */
(function tick() {
  const now = new Date();
  document.getElementById('topbarDate').textContent = now.toLocaleDateString('en-MY', {
    weekday:'short', year:'numeric', month:'short', day:'numeric'
  });
  setTimeout(tick, 60000);
})();

/* ── Occupancy ring animation ── */
(function() {
  const pct = @json($occupancyPct);
  const circumference = 2 * Math.PI * 25;
  const ring = document.getElementById('ringFill');
  ring.style.strokeDasharray  = circumference;
  ring.style.strokeDashoffset = circumference;
  requestAnimationFrame(() => {
    requestAnimationFrame(() => {
      ring.style.strokeDashoffset = circumference - (pct / 100) * circumference;
    });
  });
})();

/* ── Chart data from DB ── */
const weekOcc = @json($weekOccupancy);
const weekRev = @json($weekRevenue);
const occData = weekOcc.map(d => d.pct);
const revData = weekRev.map(d => d.total);
const labels  = weekOcc.map(d => d.label);

/* ── Theme-aware colour palette for canvas charts ── */
function chartTheme() {
  const dark = document.documentElement.getAttribute('data-theme') === 'dark';
  return {
    grid:       dark ? '#334155' : '#f1f5f9',
    axisLabel:  dark ? '#64748b' : '#94a3b8',
    valueLabel: dark ? '#e2e8f0' : '#334155',
    dotFill:    dark ? '#1e293b' : '#fff',
  };
}

/* ── Bar chart ── */
function drawBarChart(canvasId, data, labels, color) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;
  const t    = chartTheme();
  const dpr  = window.devicePixelRatio || 1;
  const rect = canvas.parentElement.getBoundingClientRect();
  canvas.width  = rect.width  * dpr;
  canvas.height = rect.height * dpr;
  canvas.style.width  = rect.width  + 'px';
  canvas.style.height = rect.height + 'px';
  const ctx = canvas.getContext('2d');
  ctx.scale(dpr, dpr);
  const W = rect.width, H = rect.height;
  const padL=40, padR=16, padT=24, padB=36;
  const chartW = W - padL - padR, chartH = H - padT - padB;
  const max = Math.max(...data, 1) * 1.15;
  const barW = chartW / data.length * 0.55;
  const gap  = chartW / data.length;

  ctx.strokeStyle = t.grid; ctx.lineWidth = 1;
  for (let i=0;i<=4;i++) {
    const y = padT + chartH - (chartH * i/4);
    ctx.beginPath(); ctx.moveTo(padL, y); ctx.lineTo(padL+chartW, y); ctx.stroke();
    ctx.fillStyle = t.axisLabel; ctx.font='10px Segoe UI'; ctx.textAlign='right';
    ctx.fillText(Math.round(max * i/4)+'%', padL-6, y+3);
  }

  data.forEach((v,i) => {
    const x = padL + i*gap + gap/2 - barW/2;
    const barH = (v/max)*chartH;
    const y    = padT + chartH - barH;
    const grad = ctx.createLinearGradient(0, y, 0, y+barH);
    grad.addColorStop(0, color+'ee'); grad.addColorStop(1, color+'66');
    ctx.fillStyle = grad;
    const r = 4;
    ctx.beginPath();
    ctx.moveTo(x+r,y); ctx.lineTo(x+barW-r,y);
    ctx.quadraticCurveTo(x+barW,y,x+barW,y+r);
    ctx.lineTo(x+barW,y+barH); ctx.lineTo(x,y+barH);
    ctx.lineTo(x,y+r); ctx.quadraticCurveTo(x,y,x+r,y);
    ctx.closePath(); ctx.fill();
    ctx.fillStyle = t.valueLabel; ctx.font='bold 11px Segoe UI'; ctx.textAlign='center';
    ctx.fillText(v+'%', x+barW/2, y-6);
    ctx.fillStyle = t.axisLabel; ctx.font='10px Segoe UI';
    ctx.fillText(labels[i], x+barW/2, padT+chartH+18);
  });
}

/* ── Line chart ── */
function drawLineChart(canvasId, data, labels, color) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;
  const t    = chartTheme();
  const dpr  = window.devicePixelRatio || 1;
  const rect = canvas.parentElement.getBoundingClientRect();
  canvas.width  = rect.width  * dpr;
  canvas.height = rect.height * dpr;
  canvas.style.width  = rect.width  + 'px';
  canvas.style.height = rect.height + 'px';
  const ctx = canvas.getContext('2d');
  ctx.scale(dpr, dpr);
  const W = rect.width, H = rect.height;
  const padL=52, padR=16, padT=24, padB=36;
  const chartW = W - padL - padR, chartH = H - padT - padB;
  const max = Math.max(...data, 1) * 1.15;
  const min = Math.min(...data, 0) * 0.85;
  const range = max - min || 1;

  function xOf(i) { return padL + (i/(data.length-1))*chartW; }
  function yOf(v) { return padT + chartH - ((v-min)/range)*chartH; }

  ctx.strokeStyle = t.grid; ctx.lineWidth = 1;
  for (let i=0;i<=4;i++) {
    const y = padT + chartH - (chartH * i/4);
    ctx.beginPath(); ctx.moveTo(padL, y); ctx.lineTo(padL+chartW, y); ctx.stroke();
    const val = min + range*i/4;
    ctx.fillStyle = t.axisLabel; ctx.font='10px Segoe UI'; ctx.textAlign='right';
    ctx.fillText('RM'+(val/1000).toFixed(0)+'k', padL-6, y+3);
  }

  const grad = ctx.createLinearGradient(0, padT, 0, padT+chartH);
  grad.addColorStop(0, color+'40'); grad.addColorStop(1, color+'04');
  ctx.beginPath();
  ctx.moveTo(xOf(0), padT+chartH);
  data.forEach((v,i) => ctx.lineTo(xOf(i), yOf(v)));
  ctx.lineTo(xOf(data.length-1), padT+chartH);
  ctx.closePath(); ctx.fillStyle = grad; ctx.fill();

  ctx.beginPath();
  data.forEach((v,i) => i===0 ? ctx.moveTo(xOf(i),yOf(v)) : ctx.lineTo(xOf(i),yOf(v)));
  ctx.strokeStyle = color; ctx.lineWidth = 2.5; ctx.lineJoin='round'; ctx.stroke();

  data.forEach((v,i) => {
    const x=xOf(i), y=yOf(v);
    ctx.beginPath(); ctx.arc(x,y,4,0,Math.PI*2);
    ctx.fillStyle = t.dotFill; ctx.fill();
    ctx.strokeStyle = color; ctx.lineWidth=2.5; ctx.stroke();
    ctx.fillStyle = t.valueLabel; ctx.font='bold 11px Segoe UI'; ctx.textAlign='center';
    ctx.fillText('RM'+(v/1000).toFixed(1)+'k', x, y-12);
    ctx.fillStyle = t.axisLabel; ctx.font='10px Segoe UI';
    ctx.fillText(labels[i], x, padT+chartH+18);
  });
}

function renderCharts() {
  drawBarChart('occChart', occData, labels, '#2563eb');
  drawLineChart('revChart', revData, labels, '#22c55e');
}

window.addEventListener('load', renderCharts);
window.addEventListener('resize', renderCharts);

/* Re-render when dark/light mode is toggled */
new MutationObserver(renderCharts).observe(
  document.documentElement,
  { attributes: true, attributeFilter: ['data-theme'] }
);
</script>
<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
