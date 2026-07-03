<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Audit Trail – HakoStay</title>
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
    position:fixed; top:0; left:0; width:var(--sidebar-w); height:100vh;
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
    transition:background .15s, color .15s; margin-bottom:2px; border:none; font-family:inherit; width:100%; text-align:left;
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

  /* ── Main ── */
  .main {
    margin-left:var(--sidebar-w); padding-top:var(--topbar-h);
    min-height:100vh; padding-left:28px; padding-right:28px; padding-bottom:36px;
  }
  .page-header { padding:24px 0 20px; }
  .page-title { font-size:1.3rem; font-weight:700; color:var(--navy); }
  .page-sub   { color:var(--slate); font-size:.82rem; margin-top:3px; }

  /* ── Filter Card ── */
  .filter-card {
    background:#fff; border-radius:var(--card-radius); padding:20px 22px;
    box-shadow:var(--shadow); margin-bottom:20px;
  }
  .filter-row { display:flex; align-items:flex-end; gap:14px; flex-wrap:wrap; }
  .filter-group { display:flex; flex-direction:column; gap:5px; }
  .filter-label { font-size:.7rem; font-weight:600; color:var(--slate); text-transform:uppercase; letter-spacing:.5px; }
  .filter-input, .filter-select {
    padding:8px 12px; border:1px solid #e2e8f0; border-radius:8px;
    font-size:.83rem; color:#1e293b; background:#fff; outline:none;
    transition:border-color .15s;
  }
  .filter-input:focus, .filter-select:focus { border-color:var(--blue); }
  .filter-input { min-width:145px; }
  .filter-select { min-width:175px; }
  .filter-btns { display:flex; gap:8px; padding-bottom:1px; }
  .btn-filter {
    padding:8px 18px; background:var(--navy); color:#fff; border:none;
    border-radius:8px; font-size:.83rem; font-weight:600; cursor:pointer; transition:background .15s;
  }
  .btn-filter:hover { background:var(--navy-light); }
  .btn-clear {
    padding:8px 14px; background:#f1f5f9; color:var(--slate); border:1px solid #e2e8f0;
    border-radius:8px; font-size:.83rem; cursor:pointer; text-decoration:none;
    display:inline-flex; align-items:center; transition:border-color .15s;
  }
  .btn-clear:hover { border-color:#cbd5e1; }

  /* ── Table Card ── */
  .table-card {
    background:#fff; border-radius:var(--card-radius); box-shadow:var(--shadow); overflow:hidden;
  }
  .table-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 22px 14px; border-bottom:1px solid #f1f5f9;
  }
  .table-title { font-size:.95rem; font-weight:700; color:#0f172a; }
  .table-count { background:#f1f5f9; color:var(--slate); font-size:.75rem; font-weight:600; padding:3px 10px; border-radius:12px; }

  .data-table { width:100%; border-collapse:collapse; }
  .data-table th {
    text-align:left; font-size:.68rem; font-weight:700; text-transform:uppercase;
    letter-spacing:.6px; color:var(--slate); padding:10px 16px 10px;
    border-bottom:2px solid #f1f5f9; white-space:nowrap;
  }
  .data-table td {
    padding:13px 16px; font-size:.82rem; color:#334155;
    border-bottom:1px solid #f8fafc; vertical-align:middle;
  }
  .data-table tr:last-child td { border-bottom:none; }
  .data-table tr:hover td { background:#fafbff; }

  .avatar-sm {
    width:30px; height:30px; border-radius:50%; background:var(--navy);
    color:#fff; font-size:.65rem; font-weight:700;
    display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;
  }
  .staff-cell { display:flex; align-items:center; gap:9px; }
  .staff-cell-name { font-weight:600; color:#1e293b; white-space:nowrap; }
  .staff-cell-role { font-size:.72rem; color:var(--slate); }

  .action-badge {
    display:inline-flex; align-items:center; padding:3px 10px;
    border-radius:20px; font-size:.72rem; font-weight:600; white-space:nowrap;
  }
  .action-created  { background:#dcfce7; color:#15803d; }
  .action-updated  { background:#dbeafe; color:#1d4ed8; }
  .action-deleted  { background:#fee2e2; color:#b91c1c; }
  .action-checkin  { background:#f0fdf4; color:#166534; }
  .action-checkout { background:#fef9c3; color:#854d0e; }
  .action-payment  { background:#ede9fe; color:#6d28d9; }
  .action-maint    { background:#fff7ed; color:#c2410c; }
  .action-default  { background:#f1f5f9; color:#475569; }

  .table-chip {
    background:#f1f5f9; color:#475569; font-size:.72rem; font-weight:600;
    padding:2px 8px; border-radius:5px; white-space:nowrap;
  }
  .record-id { font-family:monospace; font-size:.8rem; color:var(--slate); }

  /* Expandable changes */
  details { cursor:pointer; }
  details summary {
    list-style:none; font-size:.78rem; color:var(--blue); font-weight:600;
    display:inline-flex; align-items:center; gap:4px;
  }
  details summary::-webkit-details-marker { display:none; }
  details summary::before { content:'▶'; font-size:.6rem; transition:transform .15s; }
  details[open] summary::before { transform:rotate(90deg); }
  .changes-body {
    margin-top:8px; font-size:.75rem; background:#f8fafc;
    border-radius:6px; padding:10px 12px; border:1px solid #e2e8f0;
    max-width:320px;
  }
  .changes-row { display:flex; gap:6px; margin-bottom:4px; align-items:flex-start; }
  .changes-row:last-child { margin-bottom:0; }
  .changes-key { font-weight:700; color:#475569; min-width:80px; flex-shrink:0; }
  .changes-old { color:#b91c1c; text-decoration:line-through; word-break:break-all; }
  .changes-new { color:#15803d; word-break:break-all; }
  .changes-arrow { color:#94a3b8; flex-shrink:0; }
  .no-change { color:var(--slate); font-style:italic; }
  .changes-single { word-break:break-all; color:#1e293b; }

  .empty-row td { text-align:center; padding:48px; color:var(--slate); font-size:.88rem; }

  .ts-date { font-weight:600; color:#1e293b; }
  .ts-time { font-size:.75rem; color:var(--slate); }

  /* ── Pagination ── */
  .pagination-wrap { padding:16px 22px; border-top:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between; }
  .pag-info { font-size:.78rem; color:var(--slate); }
  .pag-links { display:flex; gap:4px; }
  .pag-links a, .pag-links span {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:32px; height:32px; padding:0 8px;
    border-radius:6px; font-size:.8rem; text-decoration:none;
    border:1px solid #e2e8f0; color:#475569; transition:all .15s;
  }
  .pag-links a:hover { border-color:var(--blue); color:var(--blue); }
  .pag-links span.active { background:var(--navy); border-color:var(--navy); color:#fff; font-weight:600; }
  .pag-links span.disabled { color:#cbd5e1; pointer-events:none; }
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
    <a href="{{ route('reservationreport') }}" class="nav-item">
      <span class="nav-icon">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 0 1 0 10h-2"/><line x1="8" y1="12" x2="16" y2="12"/>
        </svg>
      </span>
      Reservation Report
    </a>
    <a href="{{ route('audittrail') }}" class="nav-item active">
      <span class="nav-icon">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
        </svg>
      </span>
      Audit Trail
    </a>
    <button type="button" class="nav-item" onclick="toggleTheme()" style="background:none;">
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
  <div class="topbar-title">Audit Trail</div>
  <div class="topbar-right">
    <div class="topbar-date" id="topbarDate"></div>
  </div>
</header>

<!-- ══ Main ══ -->
<main class="main">
  <div class="page-header">
    <div class="page-title">System Audit Trail</div>
    <div class="page-sub">All staff actions that created, modified, or deleted records</div>
  </div>

  {{-- Flash messages --}}
  @if (session('success'))
    <div style="background:#dcfce7;border:1px solid #bbf7d0;color:#15803d;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:.85rem;">
      {{ session('success') }}
    </div>
  @endif

  <!-- ── Filters ── -->
  <div class="filter-card">
    <form method="GET" action="{{ route('audittrail') }}">
      <div class="filter-row">
        <div class="filter-group">
          <label class="filter-label">From Date</label>
          <input type="date" name="date_from" class="filter-input"
                 value="{{ request('date_from') }}">
        </div>
        <div class="filter-group">
          <label class="filter-label">To Date</label>
          <input type="date" name="date_to" class="filter-input"
                 value="{{ request('date_to') }}">
        </div>
        <div class="filter-group">
          <label class="filter-label">Staff Member</label>
          <select name="user_id" class="filter-select">
            <option value="">All Staff</option>
            @foreach ($users as $u)
              <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                {{ $u->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="filter-group">
          <label class="filter-label">Action Keyword</label>
          <input type="text" name="action" class="filter-input" placeholder="e.g. booking, check-in…"
                 value="{{ request('action') }}">
        </div>
        <div class="filter-btns">
          <button type="submit" class="btn-filter">Filter</button>
          <a href="{{ route('audittrail') }}" class="btn-clear">Clear</a>
        </div>
      </div>
    </form>
  </div>

  <!-- ── Log Table ── -->
  <div class="table-card">
    <div class="table-header">
      <div class="table-title">Activity Log</div>
      <div class="table-count">{{ $logs->total() }} {{ Str::plural('entry', $logs->total()) }}</div>
    </div>

    <table class="data-table">
      <thead>
        <tr>
          <th>Timestamp</th>
          <th>Staff</th>
          <th>Action</th>
          <th>Section</th>
          <th>Record</th>
          <th>Changes</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($logs as $log)
          @php
            $act = strtolower($log->action);
            if (str_contains($act, 'created') || str_contains($act, 'logged'))
                $badgeClass = 'action-created';
            elseif (str_contains($act, 'updated') || str_contains($act, 'resolved') || str_contains($act, 'marked'))
                $badgeClass = 'action-updated';
            elseif (str_contains($act, 'deleted') || str_contains($act, 'cancelled'))
                $badgeClass = 'action-deleted';
            elseif (str_contains($act, 'check-in') || str_contains($act, 'checked in'))
                $badgeClass = 'action-checkin';
            elseif (str_contains($act, 'check-out') || str_contains($act, 'checked out'))
                $badgeClass = 'action-checkout';
            elseif (str_contains($act, 'payment') || str_contains($act, 'receipt'))
                $badgeClass = 'action-payment';
            elseif (str_contains($act, 'maintenance'))
                $badgeClass = 'action-maint';
            else
                $badgeClass = 'action-default';

            $old = $log->old_value ? json_decode($log->old_value, true) : null;
            $new = $log->new_value ? json_decode($log->new_value, true) : null;

            $tableLabel = match($log->table_affected) {
                'bookings'           => 'Bookings',
                'rooms'              => 'Rooms',
                'payments'           => 'Payments',
                'maintenance_issues' => 'Maintenance',
                'users'              => 'Users',
                default              => ucfirst($log->table_affected),
            };

            $staffInitials = $log->user
                ? strtoupper(substr($log->user->name, 0, 1))
                : '?';
            $staffName = $log->user?->name ?? 'System';
            $staffRole = $log->user
                ? ucfirst(str_replace('_', ' ', $log->user->role))
                : '';
          @endphp
          <tr>
            {{-- Timestamp --}}
            <td style="white-space:nowrap;">
              <div class="ts-date">{{ $log->timestamp->format('d M Y') }}</div>
              <div class="ts-time">{{ $log->timestamp->format('H:i:s') }}</div>
            </td>

            {{-- Staff --}}
            <td>
              <div class="staff-cell">
                <div class="avatar-sm">{{ $staffInitials }}</div>
                <div>
                  <div class="staff-cell-name">{{ $staffName }}</div>
                  @if($staffRole)
                    <div class="staff-cell-role">{{ $staffRole }}</div>
                  @endif
                </div>
              </div>
            </td>

            {{-- Action --}}
            <td>
              <span class="action-badge {{ $badgeClass }}">{{ ucfirst($log->action) }}</span>
            </td>

            {{-- Section --}}
            <td><span class="table-chip">{{ $tableLabel }}</span></td>

            {{-- Record --}}
            <td><span class="record-id">#{{ $log->record_id }}</span></td>

            {{-- Changes --}}
            <td>
              @if (!$old && !$new)
                <span class="no-change">—</span>
              @elseif (!$old && $new)
                {{-- Created: show new values --}}
                <details>
                  <summary>New record</summary>
                  <div class="changes-body">
                    @foreach ($new as $k => $v)
                      <div class="changes-row">
                        <span class="changes-key">{{ $k }}</span>
                        <span class="changes-new">{{ is_array($v) ? json_encode($v) : $v }}</span>
                      </div>
                    @endforeach
                  </div>
                </details>
              @elseif ($old && !$new)
                {{-- Deleted: show old values --}}
                <details>
                  <summary>Deleted record</summary>
                  <div class="changes-body">
                    @foreach ($old as $k => $v)
                      <div class="changes-row">
                        <span class="changes-key">{{ $k }}</span>
                        <span class="changes-old">{{ is_array($v) ? json_encode($v) : $v }}</span>
                      </div>
                    @endforeach
                  </div>
                </details>
              @else
                {{-- Updated: show only fields that changed --}}
                @php
                  $diffs = [];
                  foreach ($new as $k => $v) {
                      $oldVal = $old[$k] ?? null;
                      if ((string)$oldVal !== (string)$v) {
                          $diffs[$k] = ['old' => $oldVal, 'new' => $v];
                      }
                  }
                @endphp
                @if (count($diffs) === 0)
                  <span class="no-change">No field changes</span>
                @else
                  <details>
                    <summary>{{ count($diffs) }} {{ Str::plural('change', count($diffs)) }}</summary>
                    <div class="changes-body">
                      @foreach ($diffs as $k => $diff)
                        <div class="changes-row">
                          <span class="changes-key">{{ $k }}</span>
                          <span class="changes-old">{{ $diff['old'] ?? '—' }}</span>
                          <span class="changes-arrow">→</span>
                          <span class="changes-new">{{ $diff['new'] }}</span>
                        </div>
                      @endforeach
                    </div>
                  </details>
                @endif
              @endif
            </td>
          </tr>
        @empty
          <tr class="empty-row">
            <td colspan="6">No audit log entries found for the selected filters.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    @if ($logs->hasPages())
      <div class="pagination-wrap">
        <div class="pag-info">
          Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} entries
        </div>
        <div class="pag-links">
          {{-- Previous --}}
          @if ($logs->onFirstPage())
            <span class="disabled">‹</span>
          @else
            <a href="{{ $logs->previousPageUrl() }}">‹</a>
          @endif

          {{-- Page numbers --}}
          @foreach ($logs->getUrlRange(max(1, $logs->currentPage()-2), min($logs->lastPage(), $logs->currentPage()+2)) as $page => $url)
            @if ($page == $logs->currentPage())
              <span class="active">{{ $page }}</span>
            @else
              <a href="{{ $url }}">{{ $page }}</a>
            @endif
          @endforeach

          {{-- Next --}}
          @if ($logs->hasMorePages())
            <a href="{{ $logs->nextPageUrl() }}">›</a>
          @else
            <span class="disabled">›</span>
          @endif
        </div>
      </div>
    @endif
  </div>
</main>

<script>
  // Topbar date
  document.getElementById('topbarDate').textContent =
    new Date().toLocaleDateString('en-MY', { weekday:'short', day:'numeric', month:'short', year:'numeric' });

  // Dark mode toggle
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

  // Sync theme label on load
  (function() {
    if (localStorage.getItem('hakoTheme') === 'dark') {
      document.getElementById('themeLabel').textContent = 'Light Mode';
    }
  })();
</script>
</body>
</html>
