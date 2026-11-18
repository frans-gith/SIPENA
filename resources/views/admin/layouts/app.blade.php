
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- FAVICON SIPENA -->
    <link rel="icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/sipena-icon.png') }}">

    @php
        $schoolLogo = \App\Models\Setting::getValue('school_logo');
        $applicationName = \App\Models\Setting::getValue('app_name', 'SIPENA');

        $schoolLogoExists = $schoolLogo
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($schoolLogo);
    @endphp

    <title>@yield('title', 'Administrator ' . $applicationName) - {{ $applicationName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #172033;
        }

        a {
            text-decoration: none;
        }

        button, input {
            font-family: inherit;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .admin-sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            background: #172554;
            color: white;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 25px 22px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            min-width: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 12px;
            background: #4268c5;
            color: white;
            font-size: 22px;
            font-weight: 800;
        }

        .brand-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
            background: white;
        }

        .brand-text {
            min-width: 0;
        }

        .brand-text strong {
            display: block;
            font-size: 17px;
            letter-spacing: 1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-text span {
            display: block;
            margin-top: 4px;
            color: #aebcdd;
            font-size: 10px;
        }

        .sidebar-menu {
            flex: 1;
            padding: 22px 14px;
            overflow-y: auto;
        }

        .menu-label {
            margin: 19px 12px 10px;
            color: #8fa2ce;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #c8d3eb;
            font-size: 12px;
            font-weight: 600;
            transition: .2s ease;
        }

        .menu-link:hover {
            color: white;
            background: #263d70;
        }

        .menu-link.active {
            color: white;
            background: #30477f;
            box-shadow: inset 3px 0 #80a7ff;
        }

        .menu-icon {
            width: 21px;
            flex-shrink: 0;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-footer {
            padding: 18px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #4969b0;
            color: white;
            font-weight: 800;
        }

        .profile-info strong {
            display: block;
            color: white;
            font-size: 11px;
        }

        .profile-info span {
            display: block;
            margin-top: 4px;
            color: #aebcdd;
            font-size: 10px;
        }

        /* MAIN CONTENT */

        .admin-main {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
            margin-left: 255px;
        }

        .admin-topbar {
            min-height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 32px;
            background: white;
            border-bottom: 1px solid #e9edf4;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .topbar-title {
            color: #172033;
            font-size: 15px;
            font-weight: 800;
        }

        .topbar-subtitle {
            margin-top: 4px;
            color: #98a2b3;
            font-size: 10px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-role {
            padding: 8px 12px;
            border-radius: 20px;
            background: #edf3ff;
            color: #315bb0;
            font-size: 10px;
            font-weight: 800;
        }

        .topbar-name {
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .logout-button {
            padding: 9px 13px;
            border: 0;
            border-radius: 8px;
            background: #fff0f0;
            color: #d34c4c;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .logout-button:hover {
            background: #ffe0e0;
        }

        .admin-content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 32px;
        }

        /* MOBILE */

        .mobile-menu-button {
            display: none;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 8px;
            background: #f1f5f9;
            color: #172033;
            font-size: 21px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 900px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .mobile-menu-button {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(15, 23, 42, .45);
            }

            .admin-content {
                padding: 22px 18px;
            }

            .admin-topbar {
                padding: 12px 18px;
            }
        }

        @media (max-width: 500px) {
            .topbar-name {
                display: none;
            }

            .topbar-right {
                gap: 8px;
            }

            .admin-role {
                padding: 7px 9px;
            }

            .admin-content {
                padding: 18px 13px;
            }

            .topbar-subtitle {
                max-width: 190px;
                line-height: 1.5;
            }
        }

        /* =========================================
           PERBAIKAN PINGGIRAN DAN OVERFLOW LAYOUT
        ========================================= */

        html,
        body {
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
        }

        .admin-wrapper {
            position: relative;
            display: flex;
            width: 100%;
            min-height: 100vh;
            overflow-x: clip;
        }

        .admin-sidebar {
            width: 255px;
            min-width: 255px;
            max-width: 255px;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
        }

        .sidebar-menu {
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar-menu::-webkit-scrollbar {
            display: none;
        }

        .admin-main {
            flex: 1 1 0;
            width: calc(100% - 255px);
            min-width: 0;
            max-width: calc(100% - 255px);
            margin-left: 255px;
            overflow-x: clip;
        }

        .admin-topbar {
            width: 100%;
            min-width: 0;
        }

        .admin-content {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin: 0 auto;
            padding: 30px 32px;
        }

        .admin-content > * {
            min-width: 0;
            max-width: 100%;
        }

        .admin-content img,
        .admin-content video,
        .admin-content iframe {
            max-width: 100%;
        }

        .admin-content table {
            max-width: 100%;
        }

        body {
            scrollbar-width: thin;
            scrollbar-color: #aab3c2 #f1f3f7;
        }

        body::-webkit-scrollbar {
            width: 8px;
        }

        body::-webkit-scrollbar-track {
            background: #f1f3f7;
        }

        body::-webkit-scrollbar-thumb {
            background: #aab3c2;
            border-radius: 20px;
        }

        /* TABLET */

        @media (max-width: 900px) {
            .admin-sidebar {
                width: 255px;
                min-width: 255px;
                max-width: 255px;
                transform: translateX(-100%);
            }

            .admin-main {
                width: 100%;
                max-width: 100%;
                margin-left: 0;
            }

            .admin-content {
                padding: 22px 18px;
            }
        }

        /* SMARTPHONE */

        @media (max-width: 500px) {
            .admin-content {
                padding: 18px 13px;
            }

            .admin-topbar {
                padding: 12px 13px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="sidebar-brand">

            <div class="brand-logo">
                @if($schoolLogoExists)
                    <img
                        src="{{ asset('storage/' . $schoolLogo) }}"
                        alt="Logo Sekolah"
                    >
                @else
                    <span>S</span>
                @endif
            </div>

            <div class="brand-text">
                <strong>{{ $applicationName }}</strong>
                <span>ADMINISTRATOR PANEL</span>
            </div>

        </div>

        <nav class="sidebar-menu">

            <div class="menu-label">OVERVIEW</div>

            <a href="{{ route('admin.dashboard') }}"
               class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                Dashboard
            </a>

            <div class="menu-label">MANAJEMEN DATA</div>

            <a href="{{ route('admin.students.index') }}"
               class="menu-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                Manajemen Siswa
            </a>

            <a href="{{ route('admin.teachers.index') }}"
               class="menu-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>
                Manajemen Guru
            </a>

            <a href="{{ route('admin.classes.index') }}"
               class="menu-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Data Kelas
            </a>

            <a href="{{ route('admin.subjects.index') }}"
               class="menu-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span>
                Mata Pelajaran
            </a>

            <div class="menu-label">PENGAWASAN UJIAN</div>

            <a href="{{ route('admin.monitoring.index') }}"
               class="menu-link {{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}">
                <span class="menu-icon">◷</span>
                Monitoring Ujian
            </a>

            <a href="{{ route('admin.results.index') }}" class="menu-link">
                <span class="menu-icon">▧</span>
                Hasil Ujian
            </a>

            <a href="{{ route('admin.activities.index') }}" class="menu-link">
                <span class="menu-icon">▥</span>
                Riwayat Aktivitas
            </a>

            <div class="menu-label">SISTEM</div>

            <a href="{{ route('admin.settings.index') }}"
               class="menu-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="menu-icon">⚙</span>
                Pengaturan
            </a>

        </nav>

        <div class="sidebar-footer">
            <div class="admin-profile">

                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                    <span>Administrator</span>
                </div>

            </div>
        </div>

    </aside>

    <!-- OVERLAY MOBILE -->
    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
        onclick="toggleAdminSidebar()">
    </div>

    <!-- MAIN -->
    <main class="admin-main">

        <header class="admin-topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="mobile-menu-button"
                    onclick="toggleAdminSidebar()"
                    aria-label="Buka menu">
                    ☰
                </button>

                <div>
                    <div class="topbar-title">
                        @yield('page-title', 'Dashboard')
                    </div>

                    <div class="topbar-subtitle">
                        Sistem Informasi Penilaian dan Evaluasi Akademik
                    </div>
                </div>

            </div>

            <div class="topbar-right">

                <span class="admin-role">ADMIN</span>

                <span class="topbar-name">
                    {{ auth()->user()->name ?? 'Administrator' }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-button">
                        Keluar
                    </button>
                </form>

            </div>

        </header>

        <section class="admin-content">

            @if(session('success'))
                <div style="padding:13px 16px;margin-bottom:18px;border:1px solid #bbf7d0;border-radius:10px;background:#f0fdf4;color:#166534;font-size:13px;">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </section>

    </main>

</div>

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }

    // Tutup sidebar setelah memilih menu pada layar mobile.
    document.querySelectorAll('.admin-sidebar .menu-link').forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 900) {
                document.getElementById('adminSidebar').classList.remove('show');
                document.getElementById('sidebarOverlay').classList.remove('show');
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>
