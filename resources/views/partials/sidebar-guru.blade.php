
@php
    $currentRoute = request()->route()?->getName();
    $guru = auth()->user();
@endphp

<aside class="sidebar">

    {{-- BRAND SIPENA --}}
    <div class="brand">
        <div class="brand-icon">S</div>

        <div class="brand-text">
            <h2>SIPENA</h2>
            <small>Sistem Ujian Digital</small>
        </div>
    </div>

    {{-- LOGO INSTITUSI --}}
    <div class="institution-section">
        <div class="institution-heading">
            <span>INSTITUSI</span>
            <span class="institution-line"></span>
        </div>

        <div class="institution-logos">

            <div class="institution-logo">
                <img
                    src="{{ asset('images/bruderan.jpg') }}"
                    alt="Logo SMA Bruderan Purwokerto"
                >
            </div>

            <div class="institution-logo">
                <img
                    src="{{ asset('images/stikom.png') }}"
                    alt="Logo STIKOM Yos Sudarso"
                >
            </div>

        </div>

        <div class="institution-caption">
            <span>SMA Bruderan</span>
            <span class="caption-divider"></span>
            <span>STIKOM Yos Sudarso</span>
        </div>
    </div>

    {{-- PROFILE GURU --}}
    <div class="sidebar-profile">
        <div class="avatar">
            {{ strtoupper(substr($guru->name ?? 'G', 0, 1)) }}
        </div>

        <div class="profile-info">
            <strong>{{ $guru->name ?? 'Guru' }}</strong>
            <small>
                <span class="online-indicator"></span>
                Guru Pengajar
            </small>
        </div>

        <div class="profile-status" title="Akun aktif"></div>
    </div>

    {{-- MENU UTAMA --}}
    <div class="menu-label">MENU UTAMA</div>

    <a href="{{ route('guru.dashboard') }}"
       class="menu-item {{ $currentRoute === 'guru.dashboard' ? 'active' : '' }}">
        <span class="menu-icon">▦</span>
        <span class="menu-text">Beranda</span>
    </a>

    {{-- PENGELOLAAN SOAL --}}
    <div class="menu-label">PENGELOLAAN SOAL</div>

    <a href="{{ route('guru.question-banks.index') }}"
       class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.question-banks.') ? 'active' : '' }}">
        <span class="menu-icon">▤</span>
        <span class="menu-text">Bank Soal</span>
    </a>

    {{-- UJIAN --}}
    <div class="menu-label">UJIAN</div>

    <a href="{{ route('guru.exams.index') }}"
       class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.exams.') ? 'active' : '' }}">
        <span class="menu-icon">▣</span>
        <span class="menu-text">Paket Ujian</span>
    </a>

    <a href="{{ route('guru.schedules.index') }}"
       class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.schedules.') ? 'active' : '' }}">
        <span class="menu-icon">◷</span>
        <span class="menu-text">Jadwal Ujian</span>
    </a>

    @if(Route::has('guru.results.index'))
        <a href="{{ route('guru.results.index') }}"
           class="menu-item {{ str_starts_with($currentRoute ?? '', 'guru.results.') ? 'active' : '' }}">
            <span class="menu-icon">▥</span>
            <span class="menu-text">Hasil Ujian</span>
        </a>
    @else
        <a href="#"
           class="menu-item disabled"
           title="Halaman belum tersedia">
            <span class="menu-icon">▥</span>
            <span class="menu-text">Hasil Ujian</span>
        </a>
    @endif

    {{-- FOOTER SIDEBAR --}}
    <div class="sidebar-bottom">

        <div class="sidebar-footer-brand">
            <span class="footer-brand-dot"></span>
            SIPENA <span>·</span> Sistem Akademik
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button class="menu-item logout-button" type="submit">
                <span class="menu-icon">↪</span>
                <span class="menu-text">Keluar Sistem</span>
            </button>
        </form>

    </div>

</aside>

<style>
    /* =========================================
       SIDEBAR UTAMA
    ========================================= */

    .sidebar {
        width: 258px;
        min-width: 258px;
        height: 100vh;
        height: 100dvh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;

        display: flex;
        flex-direction: column;

        padding: 20px 14px 14px;
        box-sizing: border-box;

        background:
            radial-gradient(
                circle at 0% 0%,
                rgba(48, 91, 153, .17),
                transparent 35%
            ),
            #101c30;

        color: #fff;
        font-family: 'DM Sans', sans-serif;

        overflow-x: hidden;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #344866 transparent;
    }

    .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #344866;
        border-radius: 10px;
    }

    /* =========================================
       BRAND SIPENA
    ========================================= */

    .brand {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;

        padding: 2px 8px 21px;
        border-bottom: 1px solid rgba(255,255,255,.09);
    }

    .brand-icon {
        position: relative;
        width: 40px;
        height: 40px;
        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(145deg, #3979d2, #24539c);
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 11px;

        color: #fff;
        font-size: 22px;
        font-weight: 800;

        box-shadow: 0 5px 15px rgba(22, 83, 166, .28);
    }

    .brand-text h2 {
        margin: 0;
        color: #fff;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 1.3px;
        line-height: 1.2;
    }

    .brand-text small {
        display: block;
        margin-top: 4px;
        color: #91a5c2;
        font-size: 9px;
        letter-spacing: .2px;
    }

    /* =========================================
       LOGO INSTITUSI
    ========================================= */

    .institution-section {
        margin: 15px 1px 0;
        padding: 12px 10px 13px;

        background: linear-gradient(
            145deg,
            rgba(255,255,255,.075),
            rgba(255,255,255,.025)
        );

        border: 1px solid rgba(255,255,255,.085);
        border-radius: 13px;
    }

    .institution-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 12px;
    }

    .institution-heading span:first-child {
        color: #91a6c5;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .institution-line {
        flex: 1;
        height: 1px;
        background: rgba(255,255,255,.12);
    }

    .institution-logos {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 13px;
    }

    .institution-logo {
        width: 75px;
        height: 75px;
        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 7px;
        box-sizing: border-box;

        background: #fff;
        border: 1px solid rgba(255,255,255,.7);
        border-radius: 13px;

        box-shadow:
            0 5px 14px rgba(0,0,0,.15),
            inset 0 0 0 1px rgba(20,40,70,.035);

        transition: transform .2s ease, box-shadow .2s ease;
    }

    .institution-logo:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 18px rgba(0,0,0,.2);
    }

    .institution-logo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .institution-caption {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 10px;

        color: #aebdd2;
        font-size: 8px;
        font-weight: 600;
        white-space: nowrap;
    }

    .caption-divider {
        width: 3px;
        height: 3px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #e6ad45;
    }

    /* =========================================
       PROFIL GURU
    ========================================= */

    .sidebar-profile {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;

        margin: 15px 1px 12px;
        padding: 11px 10px;

        background: rgba(255,255,255,.055);
        border: 1px solid rgba(255,255,255,.075);
        border-radius: 11px;
    }

    .avatar {
        width: 37px;
        height: 37px;
        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(145deg, #466b9e, #29496f);
        border: 2px solid rgba(255,255,255,.1);
        border-radius: 50%;

        color: #fff;
        font-size: 14px;
        font-weight: 800;
    }

    .profile-info {
        min-width: 0;
        flex: 1;
    }

    .profile-info strong {
        display: block;
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;

        color: #f5f7fb;
        font-size: 10px;
        font-weight: 700;
    }

    .profile-info small {
        display: flex;
        align-items: center;
        gap: 6px;

        margin-top: 5px;
        color: #94a9c5;
        font-size: 9px;
    }

    .online-indicator {
        width: 6px;
        height: 6px;
        flex-shrink: 0;
        background: #42c98b;
        border-radius: 50%;
        box-shadow: 0 0 7px rgba(66,201,139,.5);
    }

    .profile-status {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #42c98b;
    }

    /* =========================================
       LABEL MENU
    ========================================= */

    .menu-label {
        display: flex;
        align-items: center;
        gap: 8px;

        padding: 0 10px;
        margin: 17px 0 7px;

        color: #7186a3;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 1.45px;
    }

    /* =========================================
       MENU ITEM
    ========================================= */

    .menu-item {
        position: relative;

        display: flex;
        align-items: center;
        gap: 12px;

        width: 100%;
        min-height: 42px;
        padding: 0 12px;
        margin-bottom: 4px;

        box-sizing: border-box;

        color: #aebdd1;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 9px;

        text-decoration: none;
        text-align: left;

        font-family: inherit;
        font-size: 11px;
        font-weight: 500;

        cursor: pointer;

        transition:
            background .2s ease,
            color .2s ease,
            border-color .2s ease,
            transform .2s ease;
    }

    .menu-item:hover {
        color: #fff;
        background: rgba(255,255,255,.07);
        border-color: rgba(255,255,255,.045);
        transform: translateX(2px);
    }

    .menu-item.active {
        color: #fff;
        font-weight: 700;

        background: linear-gradient(
            105deg,
            rgba(54,110,190,.42),
            rgba(44,79,125,.52)
        );

        border-color: rgba(117,164,230,.16);
        box-shadow: inset 3px 0 #75a9f5;
    }

    .menu-icon {
        width: 18px;
        flex-shrink: 0;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        color: #8fa8c9;
        font-size: 16px;
        line-height: 1;
    }

    .menu-item.active .menu-icon {
        color: #a9cbff;
    }

    .menu-text {
        flex: 1;
    }

    .menu-item.disabled {
        opacity: .45;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* =========================================
       BAGIAN BAWAH SIDEBAR
    ========================================= */

    .sidebar-bottom {
        margin-top: auto;
        padding-top: 13px;
        border-top: 1px solid rgba(255,255,255,.09);
    }

    .sidebar-bottom form {
        margin: 0;
    }

    .sidebar-footer-brand {
        display: flex;
        align-items: center;
        gap: 6px;

        padding: 0 11px 12px;

        color: #7186a3;
        font-size: 8px;
        font-weight: 600;
        letter-spacing: .2px;
    }

    .footer-brand-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #e7b04c;
    }

    .sidebar-footer-brand span:not(.footer-brand-dot) {
        color: #d6a94d;
    }

    .logout-button {
        color: #e3a6a6;
    }

    .logout-button .menu-icon {
        color: #d88c8c;
    }

    .logout-button:hover {
        color: #ffc0c0;
        background: rgba(210,80,80,.12);
        border-color: rgba(210,80,80,.1);
    }

    .logout-button:hover .menu-icon {
        color: #ffc0c0;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform .25s ease;
            box-shadow: 15px 0 40px rgba(0,0,0,.2);
        }

        .sidebar.show {
            transform: translateX(0);
        }
    }

    @media (max-height: 700px) {
        .sidebar {
            padding-top: 14px;
        }

        .institution-section {
            margin-top: 10px;
            padding-top: 9px;
            padding-bottom: 9px;
        }

        .institution-logo {
            width: 62px;
            height: 62px;
        }

        .sidebar-profile {
            margin-top: 10px;
            margin-bottom: 7px;
            padding: 8px 10px;
        }

        .menu-label {
            margin-top: 11px;
        }

        .menu-item {
            min-height: 38px;
        }
    }
</style>
