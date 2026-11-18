
@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru')

@section('content')

@php
    $namaGuru = auth()->user()->name;
    $tanggalHariIni = \Carbon\Carbon::now()
        ->locale('id')
        ->translatedFormat('l, d F Y');
@endphp

<style>
    .teacher-dashboard {
        width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 25px;
        color: #172b4d;
        font-family: 'DM Sans', sans-serif;
    }

    .teacher-dashboard * {
        box-sizing: border-box;
    }

    /* =========================
       WELCOME HERO
    ========================= */

    .dashboard-welcome {
        position: relative;
        isolation: isolate;
        min-height: 225px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        padding: 34px 38px;
        overflow: hidden;
        border-radius: 17px;
        background: linear-gradient(115deg, #102f63 0%, #164b91 58%, #2469bd 100%);
        box-shadow: 0 12px 30px rgba(19, 65, 125, .15);
    }

    .dashboard-welcome::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 330px;
        height: 330px;
        right: 90px;
        top: -190px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow:
            0 0 0 35px rgba(255,255,255,.035),
            0 0 0 75px rgba(255,255,255,.025);
    }

    .dashboard-welcome::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 230px;
        height: 230px;
        right: -75px;
        bottom: -150px;
        border-radius: 50%;
        background: rgba(255,255,255,.10);
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
        min-width: 0;
    }

    .welcome-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 17px;
        padding: 7px 12px;
        color: #e7f0ff;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.3px;
    }

    .welcome-eyebrow::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #f6c453;
        box-shadow: 0 0 10px rgba(246,196,83,.7);
    }

    .welcome-content h2 {
        margin: 0;
        color: #fff;
        font-size: clamp(23px, 2.4vw, 32px);
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.8px;
        overflow-wrap: anywhere;
    }

    .welcome-content h2 span {
        color: #ffd36d;
    }

    .welcome-content p {
        max-width: 520px;
        margin: 12px 0 0;
        color: rgba(255,255,255,.78);
        font-size: 12px;
        line-height: 1.9;
    }

    .welcome-date {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
        min-width: 185px;
        padding: 17px 19px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 13px;
        backdrop-filter: blur(8px);
    }

    .welcome-date-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: rgba(255,255,255,.7);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .welcome-date-label svg {
        width: 16px;
        height: 16px;
        stroke: #ffd36d;
        fill: none;
        stroke-width: 1.8;
    }

    .welcome-date strong {
        display: block;
        color: #fff;
        font-size: 12px;
        line-height: 1.7;
        font-weight: 700;
    }

    .welcome-date small {
        display: block;
        margin-top: 5px;
        color: rgba(255,255,255,.62);
        font-size: 10px;
    }

    /* =========================
       SECTION HEADING
    ========================= */

    .dashboard-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
    }

    .section-heading-main {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .section-heading-mark {
        width: 4px;
        height: 29px;
        border-radius: 5px;
        background: linear-gradient(180deg, #2d75d5, #f2b83f);
    }

    .dashboard-section-heading h3 {
        margin: 0;
        color: #172b4d;
        font-size: 16px;
        font-weight: 800;
    }

    .dashboard-section-heading p {
        margin: 4px 0 0;
        color: #8795aa;
        font-size: 11px;
    }

    .section-caption {
        color: #93a0b2;
        font-size: 10px;
    }

    /* =========================
       STATISTICS
    ========================= */

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .dashboard-stat {
        position: relative;
        min-width: 0;
        padding: 21px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(24, 55, 99, .035);
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .dashboard-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(24, 55, 99, .09);
    }

    .dashboard-stat::after {
        content: "";
        position: absolute;
        width: 95px;
        height: 95px;
        right: -35px;
        bottom: -48px;
        border-radius: 50%;
        background: var(--stat-soft);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 20px;
    }

    .stat-label {
        color: #71819a;
        font-size: 11px;
        font-weight: 600;
    }

    .stat-symbol {
        width: 41px;
        height: 41px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: var(--stat-color);
        background: var(--stat-soft);
    }

    .stat-symbol svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .stat-number {
        display: block;
        color: #142b4d;
        font-size: 31px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .stat-description {
        display: block;
        margin-top: 8px;
        color: #98a5b7;
        font-size: 10px;
    }

    .stat-blue {
        --stat-color: #3478df;
        --stat-soft: #edf4ff;
    }

    .stat-green {
        --stat-color: #249b70;
        --stat-soft: #eaf8f1;
    }

    .stat-orange {
        --stat-color: #dc9138;
        --stat-soft: #fff4e8;
    }

    .stat-purple {
        --stat-color: #8664ce;
        --stat-soft: #f2edff;
    }

    /* =========================
       MAIN PANELS
    ========================= */

    .dashboard-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(300px, 1fr);
        gap: 17px;
        min-width: 0;
    }

    .dashboard-panel {
        min-width: 0;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(24, 55, 99, .035);
    }

    .dashboard-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 19px 21px;
        border-bottom: 1px solid #edf1f6;
    }

    .panel-heading-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .panel-heading-icon {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        color: #3478df;
        background: #edf4ff;
        border-radius: 10px;
    }

    .panel-heading-icon svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .dashboard-panel-header h3 {
        margin: 0;
        color: #203451;
        font-size: 13px;
        font-weight: 800;
    }

    .dashboard-panel-header p {
        margin: 4px 0 0;
        color: #94a1b3;
        font-size: 10px;
    }

    .panel-status {
        padding: 6px 10px;
        color: #7186a4;
        background: #f3f6fa;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================
       ACTIVITY EMPTY
    ========================= */

    .activity-empty {
        min-height: 265px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 30px 20px;
        text-align: center;
    }

    .activity-illustration {
        position: relative;
        width: 75px;
        height: 75px;
        display: grid;
        place-items: center;
        margin-bottom: 17px;
        color: #3979d5;
        background: linear-gradient(145deg, #edf4ff, #f7faff);
        border: 1px solid #e2edff;
        border-radius: 22px;
    }

    .activity-illustration svg {
        width: 34px;
        height: 34px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.6;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .activity-illustration::after {
        content: "";
        position: absolute;
        width: 12px;
        height: 12px;
        top: 8px;
        right: 8px;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #f2bb45;
    }

    .activity-empty h4 {
        margin: 0 0 7px;
        color: #294365;
        font-size: 13px;
        font-weight: 800;
    }

    .activity-empty p {
        max-width: 310px;
        margin: 0;
        color: #96a3b5;
        font-size: 10px;
        line-height: 1.8;
    }

    .activity-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        padding: 9px 14px;
        color: #2869c4;
        background: #edf4ff;
        border-radius: 8px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
        transition: .2s ease;
    }

    .activity-action:hover {
        color: #fff;
        background: #2869c4;
    }

    /* =========================
       QUICK LINKS
    ========================= */

    .quick-links {
        display: grid;
        grid-template-columns: 1fr;
        gap: 9px;
        padding: 15px;
    }

    .quick-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 12px;
        background: #fff;
        border: 1px solid #edf1f6;
        border-radius: 11px;
        text-decoration: none;
        transition: .2s ease;
    }

    .quick-link:hover {
        transform: translateX(3px);
        background: #f8fbff;
        border-color: #cbdcf5;
        box-shadow: 0 5px 15px rgba(36, 91, 158, .06);
    }

    .quick-link-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        color: var(--quick-color);
        background: var(--quick-bg);
        border-radius: 11px;
    }

    .quick-link-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .quick-link-text {
        flex: 1;
        min-width: 0;
    }

    .quick-link-text strong {
        display: block;
        color: #2b405f;
        font-size: 11px;
        font-weight: 700;
    }

    .quick-link-text small {
        display: block;
        margin-top: 4px;
        color: #96a3b5;
        font-size: 9px;
    }

    .quick-link-arrow {
        width: 25px;
        height: 25px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        color: #91a1b7;
        background: #f5f7fa;
        border-radius: 50%;
        font-size: 16px;
        transition: .2s ease;
    }

    .quick-link:hover .quick-link-arrow {
        color: #fff;
        background: #3478df;
    }

    .quick-blue {
        --quick-color: #3478df;
        --quick-bg: #edf4ff;
    }

    .quick-green {
        --quick-color: #249b70;
        --quick-bg: #eaf8f1;
    }

    .quick-orange {
        --quick-color: #dc9138;
        --quick-bg: #fff4e8;
    }

    .quick-purple {
        --quick-color: #8664ce;
        --quick-bg: #f2edff;
    }

    /* =========================
       INFORMATION BANNER
    ========================= */

    .dashboard-note {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 17px 20px;
        overflow: hidden;
        background: linear-gradient(105deg, #fff9e9, #fffdf7);
        border: 1px solid #f5e8c7;
        border-radius: 13px;
    }

    .dashboard-note-icon {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        color: #bb842b;
        background: #fff0c9;
        border-radius: 11px;
    }

    .dashboard-note-icon svg {
        width: 19px;
        height: 19px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
    }

    .dashboard-note strong {
        display: block;
        margin-bottom: 4px;
        color: #76551d;
        font-size: 11px;
        font-weight: 800;
    }

    .dashboard-note p {
        margin: 0;
        color: #9b8255;
        font-size: 10px;
        line-height: 1.7;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1100px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-main-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 768px) {
        .teacher-dashboard {
            gap: 19px;
        }

        .dashboard-welcome {
            min-height: auto;
            align-items: flex-start;
            flex-direction: column;
            padding: 25px;
        }

        .welcome-date {
            width: 100%;
            max-width: 260px;
        }

        .dashboard-section-heading {
            align-items: flex-start;
        }

        .section-caption {
            display: none;
        }

        .dashboard-panel-header {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .dashboard-stat {
            padding: 15px;
        }

        .stat-top {
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .stat-label {
            font-size: 10px;
        }

        .stat-symbol {
            width: 34px;
            height: 34px;
        }

        .stat-number {
            font-size: 26px;
        }

        .stat-description {
            font-size: 9px;
        }

        .welcome-content h2 {
            font-size: 23px;
        }

        .welcome-content p {
            font-size: 11px;
        }

        .dashboard-section-heading h3 {
            font-size: 14px;
        }

        .quick-links {
            padding: 11px;
        }

        .dashboard-note {
            align-items: flex-start;
            padding: 14px;
        }
    }

    @media (max-width: 340px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .teacher-dashboard *,
        .teacher-dashboard *::before,
        .teacher-dashboard *::after {
            transition: none !important;
            animation: none !important;
        }
    }
</style>

<div class="teacher-dashboard">

    {{-- WELCOME HERO --}}
    <section class="dashboard-welcome">

        <div class="welcome-content">

            <span class="welcome-eyebrow">
                RUANG KERJA GURU / SIPENA
            </span>

            <h2>
                Selamat datang,<br>
                <span>{{ $namaGuru }}.</span>
            </h2>

            <p>
                Selamat beraktivitas! Kelola bank soal, persiapkan paket ujian,
                dan pantau hasil evaluasi peserta didik melalui satu ruang kerja.
            </p>

        </div>

        <div class="welcome-date">

            <div class="welcome-date-label">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3V7M8 3V7M3 10H21"/>
                </svg>
                TANGGAL HARI INI
            </div>

            <strong>{{ $tanggalHariIni }}</strong>
            <small>Sistem Informasi Akademik SIPENA</small>

        </div>

    </section>


    {{-- STATISTIK --}}
    <section>

        <div class="dashboard-section-heading">

            <div class="section-heading-main">
                <div class="section-heading-mark"></div>

                <div>
                    <h3>Ringkasan Pengelolaan</h3>
                    <p>Gambaran umum aktivitas akademik Anda.</p>
                </div>
            </div>

            <span class="section-caption">
                DATA PENGELOLAAN GURU
            </span>

        </div>

        <div class="dashboard-stats">

            {{-- BANK SOAL --}}
            <div class="dashboard-stat stat-blue">

                <div class="stat-top">
                    <span class="stat-label">Bank Soal</span>

                    <div class="stat-symbol">
                        <svg viewBox="0 0 24 24">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M8 8H16M8 12H16M8 16H13"/>
                        </svg>
                    </div>
                </div>

                <strong class="stat-number">
                    {{ $totalBankSoal ?? 0 }}
                </strong>

                <span class="stat-description">
                    Kumpulan bank soal
                </span>

            </div>


            {{-- TOTAL SOAL --}}
            <div class="dashboard-stat stat-green">

                <div class="stat-top">
                    <span class="stat-label">Total Pertanyaan</span>

                    <div class="stat-symbol">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 20H21"/>
                            <path d="M16.5 3.5A2.12 2.12 0 0 1 19.5 6.5L8 18L4 19L5 15L16.5 3.5Z"/>
                        </svg>
                    </div>
                </div>

                <strong class="stat-number">
                    {{ $totalSoal ?? 0 }}
                </strong>

                <span class="stat-description">
                    Soal yang tersimpan
                </span>

            </div>


            {{-- PAKET UJIAN --}}
            <div class="dashboard-stat stat-orange">

                <div class="stat-top">
                    <span class="stat-label">Paket Ujian</span>

                    <div class="stat-symbol">
                        <svg viewBox="0 0 24 24">
                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                            <path d="M8 8H16V16H8Z"/>
                        </svg>
                    </div>
                </div>

                <strong class="stat-number">
                    {{ $totalUjian ?? 0 }}
                </strong>

                <span class="stat-description">
                    Paket ujian dibuat
                </span>

            </div>


            {{-- HASIL PENILAIAN --}}
            <div class="dashboard-stat stat-purple">

                <div class="stat-top">
                    <span class="stat-label">Hasil Penilaian</span>

                    <div class="stat-symbol">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 19V5M9 19V9M14 19V3M19 19V7"/>
                            <path d="M3 21H21"/>
                        </svg>
                    </div>
                </div>

                <strong class="stat-number">
                    {{ $totalPenilaian ?? 0 }}
                </strong>

                <span class="stat-description">
                    Hasil peserta ujian
                </span>

            </div>

        </div>

    </section>


    {{-- AKTIVITAS DAN AKSES CEPAT --}}
    <section class="dashboard-main-grid">

        {{-- AKTIVITAS --}}
        <div class="dashboard-panel">

            <div class="dashboard-panel-header">

                <div class="panel-heading-left">

                    <div class="panel-heading-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 4H20V20H4Z"/>
                            <path d="M8 8H16M8 12H16M8 16H13"/>
                        </svg>
                    </div>

                    <div>
                        <h3>Aktivitas Pengelolaan Ujian</h3>
                        <p>Informasi aktivitas ujian yang Anda kelola.</p>
                    </div>

                </div>

                <span class="panel-status">AKTIVITAS</span>

            </div>

            <div class="activity-empty">

                <div class="activity-illustration">
                    <svg viewBox="0 0 24 24">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path d="M8 8H16M8 12H16M8 16H13"/>
                    </svg>
                </div>

                <h4>Belum ada aktivitas ujian</h4>

                <p>
                    Aktivitas pengelolaan ujian akan ditampilkan di area ini
                    ketika tersedia.
                </p>

                @if(Route::has('guru.exams.index'))
                    <a href="{{ route('guru.exams.index') }}" class="activity-action">
                        Lihat Paket Ujian
                        <span>→</span>
                    </a>
                @endif

            </div>

        </div>


        {{-- AKSES CEPAT --}}
        <div class="dashboard-panel">

            <div class="dashboard-panel-header">

                <div class="panel-heading-left">

                    <div class="panel-heading-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 4H10V10H4Z"/>
                            <path d="M14 4H20V10H14Z"/>
                            <path d="M4 14H10V20H4Z"/>
                            <path d="M14 14H20V20H14Z"/>
                        </svg>
                    </div>

                    <div>
                        <h3>Akses Cepat</h3>
                        <p>Menu yang sering digunakan.</p>
                    </div>

                </div>

            </div>

            <div class="quick-links">

                @if(Route::has('guru.question-banks.index'))
                    <a href="{{ route('guru.question-banks.index') }}"
                       class="quick-link">

                        <div class="quick-link-icon quick-blue">
                            <svg viewBox="0 0 24 24">
                                <rect x="4" y="3" width="16" height="18" rx="2"/>
                                <path d="M8 8H16M8 12H16M8 16H13"/>
                            </svg>
                        </div>

                        <div class="quick-link-text">
                            <strong>Bank Soal</strong>
                            <small>Kelola kumpulan soal</small>
                        </div>

                        <span class="quick-link-arrow">›</span>
                    </a>
                @endif


                @if(Route::has('guru.questions.index'))
                    <a href="{{ route('guru.questions.index') }}"
                       class="quick-link">

                        <div class="quick-link-icon quick-green">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 20H21"/>
                                <path d="M16.5 3.5A2.12 2.12 0 0 1 19.5 6.5L8 18L4 19L5 15L16.5 3.5Z"/>
                            </svg>
                        </div>

                        <div class="quick-link-text">
                            <strong>Manajemen Soal</strong>
                            <small>Tambah dan edit pertanyaan</small>
                        </div>

                        <span class="quick-link-arrow">›</span>
                    </a>
                @endif


                @if(Route::has('guru.exams.index'))
                    <a href="{{ route('guru.exams.index') }}"
                       class="quick-link">

                        <div class="quick-link-icon quick-orange">
                            <svg viewBox="0 0 24 24">
                                <rect x="4" y="3" width="16" height="18" rx="2"/>
                                <path d="M8 8H16V16H8Z"/>
                            </svg>
                        </div>

                        <div class="quick-link-text">
                            <strong>Paket Ujian</strong>
                            <small>Kelola paket dan jadwal ujian</small>
                        </div>

                        <span class="quick-link-arrow">›</span>
                    </a>
                @endif


                @if(Route::has('guru.results.index'))
                    <a href="{{ route('guru.results.index') }}"
                       class="quick-link">

                        <div class="quick-link-icon quick-purple">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 19V5M9 19V9M14 19V3M19 19V7"/>
                                <path d="M3 21H21"/>
                            </svg>
                        </div>

                        <div class="quick-link-text">
                            <strong>Hasil Penilaian</strong>
                            <small>Lihat hasil peserta ujian</small>
                        </div>

                        <span class="quick-link-arrow">›</span>
                    </a>
                @endif

            </div>

        </div>

    </section>


    {{-- INFORMASI --}}
    <div class="dashboard-note">

        <div class="dashboard-note-icon">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11V16M12 8V8.1"/>
            </svg>
        </div>

        <div>
            <strong>Informasi SIPENA</strong>

            <p>
                Pastikan bank soal dan paket ujian telah disiapkan sebelum
                jadwal pelaksanaan ujian dimulai. Hasil penilaian dapat
                dikelola melalui menu Hasil Penilaian.
            </p>
        </div>

    </div>

</div>

@endsection
