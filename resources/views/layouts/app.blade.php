<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Monitoring Center') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --panel: #151c24;
            --panel-2: #1d2631;
            --line: #2e3b4a;
            --text: #e7edf4;
            --muted: #91a0af;
            --ok: #20c997;
            --warn: #ffc107;
            --danger: #ff4d5f;
        }
        body { background: #0c1117; color: var(--text); font-family: Inter, system-ui, sans-serif; }
        a { color: inherit; text-decoration: none; }
        .layout { min-height: 100vh; display: grid; grid-template-columns: 260px 1fr; }
        .sidebar { background: #101720; border-right: 1px solid var(--line); padding: 22px 16px; position: sticky; top: 0; height: 100vh; }
        .brand { letter-spacing: .08em; font-weight: 800; color: #fff; }
        .nav-link { color: var(--muted); border-radius: 8px; padding: 10px 12px; margin-bottom: 4px; }
        .nav-link:hover, .nav-link.active { color: #fff; background: #223042; }
        .topbar { background: #111922; border-bottom: 1px solid var(--line); padding: 14px 24px; position: sticky; top: 0; z-index: 10; }
        .content { padding: 24px; }
        .panel, .metric, .node-card { background: var(--panel); border: 1px solid var(--line); border-radius: 8px; }
        .metric { padding: 16px; }
        .metric small, .muted { color: var(--muted); }
        .node-card { cursor: pointer; transition: transform .15s ease, border-color .15s ease; }
        .node-card:hover { transform: translateY(-2px); border-color: #4c657f; }
        .status-normal { border-left: 5px solid var(--ok); }
        .status-warning { border-left: 5px solid var(--warn); animation: pulse-warning 1.2s infinite; }
        .status-danger { border-left: 5px solid var(--danger); animation: pulse-danger .85s infinite; }
        .status-offline { border-left: 5px solid #66707a; opacity: .68; }
        .badge-normal { background: var(--ok); }
        .badge-warning { background: var(--warn); color: #111; }
        .badge-danger { background: var(--danger); }
        .badge-offline { background: #66707a; }
        .form-control, .form-select { background: #0f151d; border-color: var(--line); color: var(--text); }
        .form-control:focus, .form-select:focus { background: #0f151d; color: var(--text); border-color: #5f7fa4; box-shadow: none; }
        .table { --bs-table-bg: transparent; --bs-table-color: var(--text); --bs-table-border-color: var(--line); }
        @keyframes pulse-warning { 50% { box-shadow: 0 0 0 2px rgba(255,193,7,.32); } }
        @keyframes pulse-danger { 50% { box-shadow: 0 0 0 3px rgba(255,77,95,.38); } }
        @media (max-width: 992px) {
            .layout { display: block; }
            .sidebar { height: auto; position: static; }
            .content { padding: 16px; }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand mb-4"><br>MONITORING</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Monitoring</a>
            <a class="nav-link {{ request()->routeIs('status.*') ? 'active' : '' }}" href="{{ route('status.index') }}"><i class="bi bi-graph-up-arrow me-2"></i>Status</a>
            <a class="nav-link {{ request()->routeIs('control.*') ? 'active' : '' }}" href="{{ route('control.index') }}"><i class="bi bi-toggles2 me-2"></i>Control Relay</a>
            @if(auth()->user()?->isAdmin())
                <a class="nav-link {{ request()->routeIs('nodes.index') ? 'active' : '' }}" href="{{ route('nodes.index') }}"><i class="bi bi-hdd-network me-2"></i>Kelola Node</a>
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-people me-2"></i>Kelola User</a>
            @endif
            <form class="mt-2" method="GET" action="{{ route('export.sensor-logs') }}">
                <label class="muted small mb-1" for="export-range"><i class="bi bi-filetype-csv me-2"></i>Download CSV Rata-rata</label>
                <div class="input-group input-group-sm">
                    <select class="form-select" id="export-range" name="range" aria-label="Rentang data CSV">
                        <option value="24h">24 Jam</option>
                        <option value="7d">7 Hari</option>
                        <option value="30d">30 Hari</option>
                        <option value="1y">1 Tahun</option>
                    </select>
                    <button class="btn btn-outline-light" type="submit" title="Download CSV"><i class="bi bi-download"></i></button>
                </div>
            </form>
        </nav>
    </aside>
    <main>
        <div class="topbar d-flex justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-bold">MONITORING CENTER</div>
                <small class="muted" id="realtimeClock">{{ now()->format('d M Y H:i:s') }}</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge text-bg-dark border">{{ auth()->user()?->role }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-sm btn-outline-light">Logout</button></form>
            </div>
        </div>
        <div class="content">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            {{ $slot }}
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script>
setInterval(() => {
    const el = document.getElementById('realtimeClock');
    if (el) el.textContent = new Date().toLocaleString('id-ID');
}, 1000);
</script>
@stack('scripts')
</body>
</html>
