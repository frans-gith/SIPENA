
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Pengawas') - SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary: #087f70;
            --primary-dark: #06685d;
            --primary-light: #e8f5f2;
            --sidebar: #102c32;
            --sidebar-muted: #a5b9bb;
            --text: #172b32;
            --muted: #718187;
            --border: #e8edef;
            --background: #f5f8f8;
            --white: #ffffff;
            --danger: #dc5555;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        button, input {
            font: inherit;
        }

        a {
            text-decoration: none;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            background: var(--sidebar);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 25px 23px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: var(--primary);
            display: grid;
            place-items: center;
            font-size: 19px;
            color: white;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: var(--sidebar-muted);
            margin-top: 3px;
            letter-spacing: 1.2px;
        }

        .sidebar-content {
            flex: 1;
            padding: 25px 15px;
            overflow-y: auto;
        }

        .menu-label {
            padding: 0 12px;
            margin: 15px 0 10px;
            color: #789195;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            min-height: 43px;
            padding: 11px 14px;
            color: var(--sidebar-muted);
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .nav-link i {
            width: 19px;
            flex-shrink: 0;
            text-align: center;
            font-size: 15px;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.07);
            color: white;
        }

        .nav-link.active {
            color: white;
            background: var(--primary);
            box-shadow: 0 5px 15px rgba(0,0,0,.12);
        }

        .nav-link.active:hover {
            background: var(--primary-dark);
        }

        .sidebar-footer {
            padding: 17px 19px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .user-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #d5eee8;
            color: var(--primary-dark);
            display: grid;
            place-items: center;
            font-size: 15px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .user-info {
            min-width: 0;
            flex: 1;
        }

        .user-info strong {
            display: block;
            color: white;
            font-size: 12px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .user-info span {
            display: block;
            margin-top: 3px;
            color: var(--sidebar-muted);
            font-size: 10px;
        }

        /* MAIN */

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-heading {
            font-size: 17px;
            font-weight: 800;
            color: var(--text);
        }

        .page-breadcrumb {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .role-label {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 30px;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 11px;
            font-weight: 700;
        }

        .role-label i {
            font-size: 10px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .topbar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e8f5f2;
            color: var(--primary-dark);
        }

        .content {
            width: 100%;
            max-width: 1600px;
            padding: 30px 32px;
            margin: 0 auto;
            flex: 1;
        }

        .footer {
            padding: 18px 32px;
            border-top: 1px solid var(--border);
            background: white;
            color: var(--muted);
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        /* LOGOUT */

        .logout-button {
            border: none;
            background: transparent;
            color: #ffaaaa;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 11px 12px;
            width: 100%;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 15px;
            transition: .2s;
        }

        .logout-button:hover {
            background: rgba(220,85,85,.13);
            color: white;
        }

        /* MOBILE */

        .menu-toggle {
            display: none;
            border: none;
            background: var(--primary-light);
            color: var(--primary-dark);
            width: 38px;
            height: 38px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 16px;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(10,25,30,.45);
                z-index: 900;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .topbar {
                padding: 0 20px;
            }

            .content {
                padding: 24px 20px;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                height: 65px;
                padding: 0 15px;
            }

            .page-heading {
                font-size: 14px;
            }

            .page-breadcrumb {
                font-size: 10px;
            }

            .topbar-user > span {
                display: none;
            }

            .role-label {
                display: none;
            }

            .content {
                padding: 20px 14px;
            }

            .footer {
                padding: 15px;
                flex-direction: column;
                text-align: center;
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

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <div>
                <div class="brand-name">SIPENA</div>
                <div class="brand-subtitle">SISTEM PENGAWASAN</div>
            </div>
        </div>

        <div class="sidebar-content">

            <div class="menu-label">Menu Utama</div>

            <nav class="nav-menu">

                {{-- Dashboard --}}
                <a href="{{ route('pengawas.dashboard') }}"
                   class="nav-link {{ request()->routeIs('pengawas.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                {{-- Ruang Ujian --}}
                <a href="{{ route('pengawas.rooms.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.rooms.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-desktop"></i>
                    <span>Ruang Ujian</span>
                </a>

                {{-- Absensi --}}
                <a href="{{ route('pengawas.attendance.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.attendance.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span>Absensi</span>
                </a>

                {{-- Monitoring Ujian --}}
                <a href="{{ route('pengawas.monitoring.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.monitoring.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Monitoring Ujian</span>
                </a>

            </nav>

            <div class="menu-label">Pengawasan</div>

            <nav class="nav-menu">

                {{-- Aktivitas Pengawasan --}}
                <a href="{{ route('pengawas.history.index') }}"
                   class="nav-link {{ request()->routeIs('pengawas.history.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Aktivitas Pengawasan</span>
                </a>

                {{-- Riwayat Pengawasan --}}
                <a href="{{ route('pengawas.dashboard') }}"
                   class="nav-link">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Riwayat Pengawasan</span>
                </a>

            </nav>

        </div>

        <div class="sidebar-footer">

            <div class="sidebar-user">
                <div class="user-avatar">{{ $initial }}</div>

                <div class="user-info">
                    <strong>{{ $userName }}</strong>
                    <span>Petugas Pengawas</span>
                </div>
            </div>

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

    <main class="main-wrapper">

        <header class="topbar">

            <div class="topbar-left">

                <button type="button" class="menu-toggle" id="menuToggle"
                        aria-label="Buka menu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <div class="page-heading">
                        @yield('page-title', 'Dashboard Pengawas')
                    </div>

                    <div class="page-breadcrumb">
                        SIPENA / Pengawas / @yield('breadcrumb', 'Dashboard')
                    </div>
                </div>

            </div>

            <div class="topbar-right">

                <div class="role-label">
                    <i class="fa-solid fa-circle-check"></i>
                    Pengawas
                </div>

                <div class="topbar-user">
                    <div class="topbar-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <span>{{ $userName }}</span>
                </div>

            </div>

        </header>

        <section class="content">

            @if(session('success'))
                <div style="padding:13px 16px; margin-bottom:20px; border-radius:9px; background:#e8f7ee; color:#187344; font-size:13px;">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="padding:13px 16px; margin-bottom:20px; border-radius:9px; background:#fff0f0; color:#bd3535; font-size:13px;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </section>

        <footer class="footer">
            <span>© {{ date('Y') }} SIPENA - Sistem Penilaian Sekolah</span>
            <span>Panel Pengawas</span>
        </footer>

    </main>

</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('menuToggle');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }

    toggle?.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('.sidebar .nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 900) {
                closeSidebar();
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>
