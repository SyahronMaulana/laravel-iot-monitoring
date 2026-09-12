<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Monitoring Center') }}</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <!-- Chart.js -->
    <script
        src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js">
    </script>

    <style>

        /* =========================================================
           ROOT VARIABLES
        ========================================================= */

        :root {
            --panel: #151c24;
            --panel-2: #1d2631;
            --line: #2e3b4a;
            --text: #e7edf4;
            --muted: #91a0af;

            --ok: #20c997;
            --warn: #ffc107;
            --danger: #ff4d5f;

            --sidebar-width: 260px;
        }


        /* =========================================================
           GENERAL
        ========================================================= */

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            background: #0c1117;
            color: var(--text);
            font-family: Inter, system-ui, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }


        /* =========================================================
           MAIN LAYOUT
        ========================================================= */

        .layout {
            min-height: 100vh;
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        .sidebar {
            background: #101720;
            border-right: 1px solid var(--line);

            padding: 22px 16px;

            position: sticky;
            top: 0;

            height: 100vh;

            overflow-y: auto;

            z-index: 1050;
        }

        .brand {
            letter-spacing: .08em;
            font-weight: 800;
            color: #fff;
            font-size: 18px;
        }


        /* =========================================================
           SIDEBAR MENU
        ========================================================= */

        .nav-link {
            color: var(--muted);
            border-radius: 8px;

            padding: 10px 12px;

            margin-bottom: 4px;

            transition:
                background .15s ease,
                color .15s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
            background: #223042;
        }

        .nav-link i {
            width: 20px;
            text-align: center;
        }


        /* =========================================================
           SIDEBAR CLOSE BUTTON
        ========================================================= */

        .sidebar-close {
            border-radius: 6px;
        }


        /* =========================================================
           TOPBAR
        ========================================================= */

        .topbar {
            background: #111922;

            border-bottom: 1px solid var(--line);

            padding: 14px 24px;

            position: sticky;
            top: 0;

            z-index: 1000;
        }


        /* =========================================================
           CONTENT
        ========================================================= */

        .content {
            padding: 24px;
        }


        /* =========================================================
           PANELS / CARDS
        ========================================================= */

        .panel,
        .metric,
        .node-card {
            background: var(--panel);

            border: 1px solid var(--line);

            border-radius: 8px;
        }

        .metric {
            padding: 16px;
        }

        .metric small,
        .muted {
            color: var(--muted);
        }


        /* =========================================================
           NODE CARD
        ========================================================= */

        .node-card {
            cursor: pointer;

            transition:
                transform .15s ease,
                border-color .15s ease;
        }

        .node-card:hover {
            transform: translateY(-2px);
            border-color: #4c657f;
        }


        /* =========================================================
           STATUS
        ========================================================= */

        .status-normal {
            border-left: 5px solid var(--ok);
        }

        .status-warning {
            border-left: 5px solid var(--warn);
            animation: pulse-warning 1.2s infinite;
        }

        .status-danger {
            border-left: 5px solid var(--danger);
            animation: pulse-danger .85s infinite;
        }

        .status-offline {
            border-left: 5px solid #66707a;
            opacity: .68;
        }


        /* =========================================================
           BADGES
        ========================================================= */

        .badge-normal {
            background: var(--ok);
        }

        .badge-warning {
            background: var(--warn);
            color: #111;
        }

        .badge-danger {
            background: var(--danger);
        }

        .badge-offline {
            background: #66707a;
        }


        /* =========================================================
           FORM
        ========================================================= */

        .form-control,
        .form-select {
            background: #0f151d;
            border-color: var(--line);
            color: var(--text);
        }

        .form-control:focus,
        .form-select:focus {
            background: #0f151d;

            color: var(--text);

            border-color: #5f7fa4;

            box-shadow: none;
        }


        /* =========================================================
           TABLE
        ========================================================= */

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--text);
            --bs-table-border-color: var(--line);
        }


        /* =========================================================
           ANIMATION
        ========================================================= */

        @keyframes pulse-warning {

            50% {
                box-shadow:
                    0 0 0 2px rgba(255, 193, 7, .32);
            }

        }

        @keyframes pulse-danger {

            50% {
                box-shadow:
                    0 0 0 3px rgba(255, 77, 95, .38);
            }

        }


        /* =========================================================
           MOBILE MENU BUTTON
        ========================================================= */

        .mobile-menu-btn {
            border-radius: 7px;

            min-width: 42px;
            min-height: 38px;

            align-items: center;
            justify-content: center;
        }


        /* =========================================================
           SIDEBAR OVERLAY
        ========================================================= */

        .sidebar-overlay {
            display: none;
        }


        /* =========================================================
           DESKTOP
        ========================================================= */

        @media (min-width: 992px) {

            .mobile-menu-btn {
                display: none !important;
            }

            .sidebar-close {
                display: none !important;
            }

            .sidebar-overlay {
                display: none !important;
            }

        }


        /* =========================================================
           TABLET / MOBILE
        ========================================================= */

        @media (max-width: 991.98px) {

            /* Layout menjadi satu kolom */
            .layout {
                display: block;
            }


            /* -----------------------------------------------------
               SIDEBAR
            ----------------------------------------------------- */

            .sidebar {

                position: fixed;

                top: 0;
                left: 0;

                width: var(--sidebar-width);
                height: 100vh;

                padding: 22px 16px;

                transform: translateX(-100%);

                transition:
                    transform .25s ease;

                box-shadow:
                    8px 0 30px rgba(0, 0, 0, .35);

                overflow-y: auto;
            }


            /* Sidebar terbuka */

            .sidebar.open {
                transform: translateX(0);
            }


            /* -----------------------------------------------------
               OVERLAY
            ----------------------------------------------------- */

            .sidebar-overlay {

                display: block;

                position: fixed;

                inset: 0;

                background: rgba(0, 0, 0, .55);

                z-index: 1040;

                opacity: 0;

                visibility: hidden;

                transition:
                    opacity .25s ease,
                    visibility .25s ease;
            }


            /* Overlay aktif */

            .sidebar-overlay.show {

                opacity: 1;

                visibility: visible;
            }


            /* -----------------------------------------------------
               TOPBAR
            ----------------------------------------------------- */

            .topbar {

                padding: 12px 16px;

                position: sticky;

                top: 0;

                z-index: 1000;
            }


            /* -----------------------------------------------------
               CONTENT
            ----------------------------------------------------- */

            .content {
                padding: 16px;
            }


            /* -----------------------------------------------------
               MOBILE MENU BUTTON
            ----------------------------------------------------- */

            .mobile-menu-btn {

                display: inline-flex !important;

                flex-shrink: 0;
            }


            /* -----------------------------------------------------
               CLOSE BUTTON
            ----------------------------------------------------- */

            .sidebar-close {

                display: inline-flex !important;

                align-items: center;
                justify-content: center;

                width: 36px;
                height: 36px;

                padding: 0;
            }

        }


        /* =========================================================
           SMALL MOBILE
        ========================================================= */

        @media (max-width: 575.98px) {

            .topbar {

                padding: 10px 12px;
            }

            .content {

                padding: 12px;
            }

            .topbar .fw-bold {

                font-size: 14px;
            }

            .topbar small {

                font-size: 11px;
            }

            .topbar .badge {

                font-size: 10px;
            }

            .topbar form .btn {

                font-size: 11px;
            }

        }

    </style>
</head>


<body>

<div class="layout">


    <!-- =========================================================
         SIDEBAR
    ========================================================== -->

    <aside class="sidebar" id="sidebar">

        <!-- Sidebar Header -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div class="brand">
                MONITORING
            </div>

            <!-- Close button - hanya muncul di HP -->

            <button
                type="button"
                class="btn btn-sm btn-outline-light sidebar-close d-none"
                id="sidebarClose"
                aria-label="Tutup menu"
                title="Tutup menu"
            >
                <i class="bi bi-x-lg"></i>
            </button>

        </div>


        <!-- =====================================================
             NAVIGATION
        ====================================================== -->

        <nav class="nav flex-column">


            <!-- Monitoring -->

            <a
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                href="{{ route('dashboard') }}"
            >
                <i class="bi bi-speedometer2 me-2"></i>
                Monitoring
            </a>


            <!-- Status -->

            <a
                class="nav-link {{ request()->routeIs('status.*') ? 'active' : '' }}"
                href="{{ route('status.index') }}"
            >
                <i class="bi bi-graph-up-arrow me-2"></i>
                Status
            </a>


            <!-- Control Relay -->

            <a
                class="nav-link {{ request()->routeIs('control.*') ? 'active' : '' }}"
                href="{{ route('control.index') }}"
            >
                <i class="bi bi-toggles2 me-2"></i>
                Control Relay
            </a>


            <!-- =================================================
                 ADMIN MENU
            ================================================== -->

            @if(auth()->user()?->isAdmin())

                <!-- Kelola Node -->

                <a
                    class="nav-link {{ request()->routeIs('nodes.index') ? 'active' : '' }}"
                    href="{{ route('nodes.index') }}"
                >
                    <i class="bi bi-hdd-network me-2"></i>
                    Kelola Node
                </a>


                <!-- Kelola User -->

                <a
                    class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                    href="{{ route('users.index') }}"
                >
                    <i class="bi bi-people me-2"></i>
                    Kelola User
                </a>

            @endif


            <!-- =================================================
                 EXPORT CSV
            ================================================== -->

            <form
                class="mt-2"
                method="GET"
                action="{{ route('export.sensor-logs') }}"
            >

                <label
                    class="muted small mb-1"
                    for="export-range"
                >
                    <i class="bi bi-filetype-csv me-2"></i>
                    Download CSV Rata-rata
                </label>


                <div class="input-group input-group-sm">

                    <select
                        class="form-select"
                        id="export-range"
                        name="range"
                        aria-label="Rentang data CSV"
                    >

                        <option value="24h">
                            24 Jam
                        </option>

                        <option value="7d">
                            7 Hari
                        </option>

                        <option value="30d">
                            30 Hari
                        </option>

                        <option value="1y">
                            1 Tahun
                        </option>

                    </select>


                    <button
                        class="btn btn-outline-light"
                        type="submit"
                        title="Download CSV"
                    >
                        <i class="bi bi-download"></i>
                    </button>

                </div>

            </form>


        </nav>

    </aside>


    <!-- =========================================================
         SIDEBAR OVERLAY
    ========================================================== -->

    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
    ></div>


    <!-- =========================================================
         MAIN
    ========================================================== -->

    <main>


        <!-- =====================================================
             TOPBAR
        ====================================================== -->

        <div class="topbar d-flex justify-content-between align-items-center gap-3">


            <!-- Left side -->

            <div class="d-flex align-items-center gap-3">


                <!-- Mobile menu button -->

                <button
                    type="button"
                    class="btn btn-outline-light mobile-menu-btn d-none"
                    id="sidebarToggle"
                    aria-label="Buka menu"
                    title="Buka menu"
                >
                    <i class="bi bi-list fs-5"></i>
                </button>


                <!-- Title -->

                <div>

                    <div class="fw-bold">
                        MONITORING CENTER
                    </div>

                    <small
                        class="muted"
                        id="realtimeClock"
                    >
                        {{ now()->format('d M Y H:i:s') }}
                    </small>

                </div>

            </div>


            <!-- =================================================
                 Right side
            ================================================== -->

            <div class="d-flex align-items-center gap-2">


                <!-- User role -->

                <span class="badge text-bg-dark border">

                    {{ auth()->user()?->role }}

                </span>


                <!-- Logout -->

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf

                    <button
                        class="btn btn-sm btn-outline-light"
                        type="submit"
                    >
                        Logout
                    </button>

                </form>

            </div>


        </div>


        <!-- =====================================================
             PAGE CONTENT
        ====================================================== -->

        <div class="content">


            <!-- Session success message -->

            @if(session('status'))

                <div class="alert alert-success">

                    {{ session('status') }}

                </div>

            @endif


            <!-- Blade page content -->

            {{ $slot }}


        </div>


    </main>

</div>


<!-- =========================================================
     BOOTSTRAP JS
========================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js">
</script>


<!-- =========================================================
     REALTIME CLOCK
========================================================== -->

<script>

setInterval(() => {

    const el = document.getElementById('realtimeClock');

    if (el) {

        el.textContent =
            new Date().toLocaleString('id-ID');

    }

}, 1000);

</script>


<!-- =========================================================
     MOBILE SIDEBAR
========================================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const sidebar =
        document.getElementById('sidebar');

    const sidebarToggle =
        document.getElementById('sidebarToggle');

    const sidebarClose =
        document.getElementById('sidebarClose');

    const sidebarOverlay =
        document.getElementById('sidebarOverlay');


    /* =========================================================
       OPEN SIDEBAR
    ========================================================= */

    function openSidebar() {

        if (!sidebar || !sidebarOverlay) {
            return;
        }

        sidebar.classList.add('open');

        sidebarOverlay.classList.add('show');

        /*
         * Mencegah body ikut scroll
         * ketika sidebar terbuka.
         */

        document.body.style.overflow = 'hidden';

    }


    /* =========================================================
       CLOSE SIDEBAR
    ========================================================= */

    function closeSidebar() {

        if (!sidebar || !sidebarOverlay) {
            return;
        }

        sidebar.classList.remove('open');

        sidebarOverlay.classList.remove('show');

        /*
         * Kembalikan scroll body.
         */

        document.body.style.overflow = '';

    }


    /* =========================================================
       TOGGLE BUTTON
    ========================================================= */

    if (sidebarToggle) {

        sidebarToggle.addEventListener(
            'click',
            openSidebar
        );

    }


    /* =========================================================
       CLOSE BUTTON
    ========================================================= */

    if (sidebarClose) {

        sidebarClose.addEventListener(
            'click',
            closeSidebar
        );

    }


    /* =========================================================
       OVERLAY CLICK
    ========================================================= */

    if (sidebarOverlay) {

        sidebarOverlay.addEventListener(
            'click',
            closeSidebar
        );

    }


    /* =========================================================
       MENU CLICK
       Tutup sidebar setelah memilih menu
       pada perangkat mobile.
    ========================================================= */

    if (sidebar) {

        sidebar
            .querySelectorAll('.nav-link')
            .forEach(function (link) {

                link.addEventListener(
                    'click',
                    function () {

                        if (window.innerWidth < 992) {

                            closeSidebar();

                        }

                    }
                );

            });

    }


    /* =========================================================
       ESC KEY
       Sidebar juga bisa ditutup dengan tombol ESC.
    ========================================================= */

    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Escape') {

                closeSidebar();

            }

        }
    );


    /* =========================================================
       WINDOW RESIZE
       Jika kembali ke desktop, reset sidebar.
    ========================================================= */

    window.addEventListener(
        'resize',
        function () {

            if (window.innerWidth >= 992) {

                closeSidebar();

            }

        }
    );

});

</script>


<!-- =========================================================
     BLADE STACK SCRIPTS
========================================================== -->

@stack('scripts')


</body>
</html>