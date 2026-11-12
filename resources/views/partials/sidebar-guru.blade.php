
@php
    $currentRoute = request()->route()->getName();
@endphp

<aside class="sidebar">

    {{-- BRAND --}}
    <div class="brand">
        <div class="brand-icon">S</div>
        <div class="brand-text">
            <h2>SIPENA</h2>
            <small>Sistem Ujian Digital</small>
        </div>
    </div>

    {{-- PROFILE --}}
    <div class="sidebar-profile">
        <div class="avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <div class="profile-info">
            <strong>{{ auth()->user()->name }}</strong>
            <small>Guru Pengajar</small>
        </div>
    </div>

    {{-- MENU UTAMA --}}
    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('guru.dashboard') }}"
       class="menu-item {{ $currentRoute === 'guru.dashboard' ? 'active' : '' }}">
        <span class="menu-icon">▦</span>
        <span>Beranda</span>
    </a>

    {{-- PENGELOLAAN SOAL --}}
    <div class="menu-label">PENGELOLAAN SOAL</div>

    <a href="{{ route('guru.question-banks.index') }}"
       class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.question-banks.') ? 'active' : '' }}">
        <span class="menu-icon">▤</span>
        <span>Bank Soal</span>
    </a>

    {{-- UJIAN --}}
    <div class="menu-label">UJIAN</div>

    <a href="{{ route('guru.exams.index') }}"
       class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.exams.') ? 'active' : '' }}">
        <span class="menu-icon">▣</span>
        <span>Paket Ujian</span>
    </a>

    {{-- JADWAL UJIAN --}}
    <a href="{{ route('guru.schedules.index') }}"
       class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.schedules.') ? 'active' : '' }}">
        <span class="menu-icon">◷</span>
        <span>Jadwal Ujian</span>
    </a>

    @if(Route::has('guru.results.index'))
        <a href="{{ route('guru.results.index') }}"
           class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.results.') ? 'active' : '' }}">
            <span class="menu-icon">▥</span>
            <span>Hasil Ujian</span>
        </a>
    @else
        <a href="#" class="menu-item disabled" title="Halaman belum tersedia">
            <span class="menu-icon">▥</span>
            <span>Hasil Ujian</span>
        </a>
    @endif

    {{-- BOTTOM --}}
    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button class="menu-item logout-button" type="submit">
                <span class="menu-icon">↪</span>
                <span>Keluar Sistem</span>
            </button>
        </form>
    </div>

</aside>

<style>
    .sidebar {
        width: 258px;
        min-width: 258px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        padding: 23px 15px 16px;
        box-sizing: border-box;
        background: #111d30;
        color: #fff;
        font-family: Inter, Arial, sans-serif;
        overflow-y: auto;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 0 9px 23px;
        border-bottom: 1px solid rgba(255,255,255,.09);
    }

    .brand-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #315fa8;
        border-radius: 8px;
        font-size: 21px;
        font-weight: 800;
        color: #fff;
    }

    .brand-text h2 {
        margin: 0;
        font-size: 18px;
        letter-spacing: 1.2px;
        font-weight: 800;
        color: #fff;
    }

    .brand-text small {
        display: block;
        margin-top: 4px;
        color: #91a0b5;
        font-size: 10px;
    }

    .sidebar-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 20px 0 24px;
        padding: 13px 10px;
        background: rgba(255,255,255,.045);
        border: 1px solid rgba(255,255,255,.06);
        border-radius: 8px;
    }

    .avatar {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #344e72;
        color: #fff;
        border-radius: 50%;
        font-size: 14px;
        font-weight: 700;
    }

    .profile-info {
        min-width: 0;
    }

    .profile-info strong {
        display: block;
        max-width: 165px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #f1f5fa;
        font-size: 11px;
        font-weight: 600;
    }

    .profile-info small {
        display: block;
        margin-top: 5px;
        color: #8c9bb0;
        font-size: 10px;
    }

    .menu-label {
        padding: 0 11px;
        margin: 15px 0 8px;
        color: #718198;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.1px;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        min-height: 42px;
        padding: 0 12px;
        margin-bottom: 3px;
        box-sizing: border-box;
        color: #aebbd0;
        background: transparent;
        border: 0;
        border-radius: 6px;
        text-decoration: none;
        text-align: left;
        font-family: inherit;
        font-size: 11px;
        font-weight: 500;
        cursor: pointer;
        transition: background .18s, color .18s;
    }

    .menu-item:hover {
        background: rgba(255,255,255,.065);
        color: #fff;
    }

    .menu-item.active {
        background: #263e61;
        color: #fff;
        font-weight: 600;
        box-shadow: inset 3px 0 #6d9ee8;
    }

    .menu-icon {
        width: 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #8fa4c1;
    }

    .menu-item.active .menu-icon {
        color: #a9c9ff;
    }

    .menu-item.disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .sidebar-bottom {
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid rgba(255,255,255,.09);
    }

    .sidebar-bottom form {
        margin: 0;
    }

    .logout-button {
        color: #e5a5a5;
    }

    .logout-button:hover {
        background: rgba(210,80,80,.12);
        color: #ffb3b3;
    }

    @media(max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform .25s ease;
        }

        .sidebar.show {
            transform: translateX(0);
        }
    }
</style>
