
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/sipena-icon.png') }}">

    <title>@yield('title', 'Pengawas') - SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #eff6ff;
            --sidebar-bg: #14213d;
            --sidebar-bg-2: #192b4b;
            --sidebar-text: #c4cee0;
            --sidebar-muted: #8998b4;
            --text: #172033;
            --muted: #718096;
            --border: #e8edf4;
            --page-bg: #f5f7fb;
            --white: #ffffff;
            --success: #059669;
            --danger: #dc2626;
            --sidebar-width: 264px;
            --topbar-height: 76px;
            --shadow: 0 8px 24px rgba(15, 23, 42, .045);
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--page-bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        button, input, select, textarea {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* =========================================
           SIDEBAR
        ========================================= */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            width: var(--sidebar-width);
            color: #fff;
            background: linear-gradient(180deg, var(--sidebar-bg), #101b32);
            transition: transform .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 88px;
            padding: 19px 22px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-icon {
            display: grid;
            place-items: center;
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            border-radius: 13px;
            color: #fff;
            background: linear-gradient(145deg, #3b82f6, #1d4ed8);
            box-shadow: 0 7px 18px rgba(37,99,235,.25);
            font-size: 18px;
        }

        .brand-name {
            color: #fff;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 1.1px;
            line-height: 1.2;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: #aab8d0;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1.15px;
        }

        .sidebar-content {
            flex: 1;
            padding: 22px 14px;
            overflow-y: auto;
        }

        .menu-label {
            margin: 13px 11px 10px;
            color: var(--sidebar-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.35px;
            text-transform: uppercase;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 44px;
            padding: 11px 13px;
            border: 1px solid transparent;
            border-radius: 10px;
            color: var(--sidebar-text);
            font-size: 12px;
            font-weight: 600;
            transition: background .18s ease, color .18s ease, border-color .18s ease;
        }

        .nav-link i {
            width: 19px;
            flex: 0 0 19px;
            color: #9eacc4;
            text-align: center;
            font-size: 14px;
        }

        .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.075);
        }

        .nav-link:hover i {
            color: #fff;
        }

        .nav-link.active {
            color: #fff;
            border-color: rgba(147,197,253,.15);
            background: linear-gradient(100deg, rgba(37,99,235,.95), rgba(29,78,216,.82));
            box-shadow: 0 6px 16px rgba(0,0,0,.15);
        }

        .nav-link.active i {
            color: #fff;
        }

        .sidebar-hint {
            display: flex;
            gap: 10px;
            margin: 22px 4px 4px;
            padding: 13px 12px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 11px;
            background: rgba(255,255,255,.045);
        }

        .sidebar-hint i {
            margin-top: 2px;
            color: #93c5fd;
            font-size: 13px;
        }

        .sidebar-hint strong {
            display: block;
            margin-bottom: 4px;
            color: #e8eef9;
            font-size: 10px;
        }

        .sidebar-hint span {
            display: block;
            color: #9eacc4;
            font-size: 9px;
            line-height: 1.55;
        }

        .sidebar-footer {
            padding: 15px 17px 17px;
            border-top: 1px solid rgba(255,255,255,.08);
            background: rgba(0,0,0,.08);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .user-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 12px;
            color: #dbeafe;
            background: rgba(59,130,246,.22);
            font-size: 14px;
            font-weight: 800;
        }

        .user-info {
            min-width: 0;
            flex: 1;
        }

        .user-info strong {
            display: block;
            overflow: hidden;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-info span {
            display: block;
            margin-top: 3px;
            color: #aab8d0;
            font-size: 9px;
        }

        .logout-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 38px;
            margin-top: 13px;
            padding: 9px 12px;
            border: 1px solid rgba(248,113,113,.18);
            border-radius: 9px;
            color: #fecaca;
            background: rgba(220,38,38,.09);
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            transition: .2s ease;
        }

        .logout-button:hover {
            color: #fff;
            border-color: rgba(248,113,113,.35);
            background: rgba(220,38,38,.2);
        }

        /* =========================================
           MAIN AREA
        ========================================= */

        .main-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: var(--topbar-height);
            padding: 0 32px;
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(12px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .page-heading {
            color: var(--text);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .page-breadcrumb {
            margin-top: 4px;
            color: #94a3b8;
            font-size: 10px;
            font-weight: 500;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .role-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border: 1px solid #dbeafe;
            border-radius: 30px;
            color: #1d4ed8;
            background: #eff6ff;
            font-size: 10px;
            font-weight: 700;
        }

        .role-label i {
            font-size: 10px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
        }

        .topbar-avatar {
            display: grid;
            place-items: center;
            width: 35px;
            height: 35px;
            border: 1px solid #dbeafe;
            border-radius: 11px;
            color: #1d4ed8;
            background: #eff6ff;
        }

        .content {
            flex: 1;
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 28px 32px 34px;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 32px;
            border-top: 1px solid var(--border);
            color: #94a3b8;
            background: #fff;
            font-size: 10px;
        }

        /* =========================================
           FLASH MESSAGES
        ========================================= */

        .flash-message {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 18px;
            padding: 13px 15px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.55;
        }

        .flash-message i {
            margin-top: 2px;
        }

        .flash-success {
            color: #047857;
            border-color: #a7f3d0;
            background: #ecfdf5;
        }

        .flash-error {
            color: #b91c1c;
            border-color: #fecaca;
            background: #fef2f2;
        }

        /* =========================================
           MOBILE NAVIGATION
        ========================================= */

        .menu-toggle {
            display: none;
            place-items: center;
            width: 38px;
            height: 38px;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            color: #1d4ed8;
            background: #eff6ff;
            cursor: pointer;
            font-size: 15px;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 1050px) {
            :root {
                --sidebar-width: 245px;
            }

            .topbar {
                padding-right: 22px;
                padding-left: 22px;
            }

            .content {
                padding-right: 22px;
                padding-left: 22px;
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                position: fixed;
                inset: 0;
                z-index: 900;
                display: block;
                background: rgba(15,23,42,.52);
                backdrop-filter: blur(2px);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .menu-toggle {
                display: grid;
            }
        }

        @media (max-width: 600px) {
            :root {
                --topbar-height: 66px;
            }

            .topbar {
                padding: 0 14px;
            }

            .page-heading {
                font-size: 13px;
            }

            .page-breadcrumb {
                max-width: 210px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .topbar-user > span,
            .role-label {
                display: none;
            }

            .content {
                padding: 19px 14px 25px;
            }

            .footer {
                flex-direction: column;
                align-items: center;
                padding: 14px;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $currentUser = auth()->user();
    $userName = $currentUser->name ?? 'Pengawas';
    $initial = strtoupper(substr($userName, 0, 1));
@endphp

<div class="app-shell">

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar" aria-label="Navigasi Pengawas">

        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div>
                <div class="brand-name">SIPENA</div>
                <div class="brand-subtitle">SISTEM PENGAWASAN UJIAN</div>
            </div>
        </div>

        <div class="sidebar-content">

            <div class="menu-label">Menu Utama</div>

            <nav class="nav-menu">

                {{-- DASHBOARD --}}
                <a href="{{ route('pengawas.dashboard') }}"
                   class="nav-link {{ request()->routeIs('pengawas.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                {{-- RUANG UJIAN --}}
                <a href="{{ route('pengawas.rooms.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.rooms.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-door-open"></i>
                    <span>Ruang Ujian</span>
                </a>

                {{-- ABSENSI --}}
                <a href="{{ route('pengawas.attendance.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.attendance.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Absensi Peserta</span>
                </a>

                {{-- MONITORING --}}
                <a href="{{ route('pengawas.monitoring.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.monitoring.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Monitoring Ujian</span>
                </a>

            </nav>

            <div class="menu-label">Catatan Pengawasan</div>

            <nav class="nav-menu">

                {{-- RIWAYAT AKTIVITAS --}}
                <a href="{{ route('pengawas.history.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.history.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Aktivitas Pengawasan</span>
                </a>

            </nav>

            <div class="sidebar-hint">
                <i class="fa-solid fa-circle-info"></i>

                <div>
                    <strong>Butuh bantuan?</strong>
                    <span>
                        Pilih menu sesuai tugas. Periksa ruang dan peserta
                        sebelum memantau ujian.
                    </span>
                </div>
            </div>

        </div>

        {{-- USER SIDEBAR --}}
        <div class="sidebar-footer">

            <div class="sidebar-user">

                <div class="user-avatar">
                    {{ $initial }}
                </div>

                <div class="user-info">
                    <strong>{{ $userName }}</strong>
                    <span>Petugas Pengawas</span>
                </div>

            </div>

            {{-- LOGOUT --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Keluar dari Sistem
                </button>
            </form>

        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- MAIN CONTENT --}}
    <main class="main-wrapper">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-left">

                <button type="button"
                        class="menu-toggle"
                        id="menuToggle"
                        aria-label="Buka menu"
                        aria-controls="sidebar"
                        aria-expanded="false">

                    <i class="fa-solid fa-bars"></i>

                </button>

                <div>

                    <div class="page-heading">
                        @yield('page-title', 'Dashboard Pengawas')
                    </div>

                    <div class="page-breadcrumb">
                        SIPENA
                        <span aria-hidden="true">/</span>
                        Pengawas
                        <span aria-hidden="true">/</span>
                        @yield('breadcrumb', 'Dashboard')
                    </div>

                </div>

            </div>

            <div class="topbar-right">

                <div class="role-label">
                    <i class="fa-solid fa-shield-halved"></i>
                    Panel Pengawas
                </div>

                <div class="topbar-user">

                    <div class="topbar-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <span>{{ $userName }}</span>

                </div>

            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <section class="content">

            {{-- NOTIFIKASI SUKSES --}}
            @if(session('success'))
                <div class="flash-message flash-success" role="status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if(session('error'))
                <div class="flash-message flash-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')

        </section>

        {{-- FOOTER --}}
        <footer class="footer">

            <span>
                © {{ date('Y') }} SIPENA - Sistem Penilaian Sekolah
            </span>

            <span>
                Panel Pengawas
            </span>

        </footer>

    </main>

</div>

{{-- MOBILE SIDEBAR SCRIPT --}}
<script>
    (function () {

        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('menuToggle');

        if (!sidebar || !overlay || !toggle) return;

        function openSidebar() {

            sidebar.classList.add('open');
            overlay.classList.add('show');

            toggle.setAttribute('aria-expanded', 'true');

            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {

            sidebar.classList.remove('open');
            overlay.classList.remove('show');

            toggle.setAttribute('aria-expanded', 'false');

            document.body.style.overflow = '';
        }

        toggle.addEventListener('click', function () {

            if (sidebar.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }

        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                closeSidebar();
            }

        });

        sidebar.querySelectorAll('.nav-link').forEach(function (link) {

            link.addEventListener('click', function () {

                if (window.innerWidth <= 900) {
                    closeSidebar();
                }

            });

        });

        window.addEventListener('resize', function () {

            if (window.innerWidth > 900) {
                closeSidebar();
            }

        });

    })();
</script>

@stack('scripts')

</body>
</html>
