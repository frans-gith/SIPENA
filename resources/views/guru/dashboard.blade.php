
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
        max-width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: #172033;
    }

    .dashboard-welcome {
        width: 100%;
        min-width: 0;
        padding: 28px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: #fff;
        border: 1px solid #e7eaf0;
        border-radius: 12px;
    }

    .welcome-content {
        min-width: 0;
    }

    .welcome-eyebrow {
        display: block;
        margin-bottom: 10px;
        color: #4776c7;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
    }

    .welcome-content h2 {
        margin: 0 0 9px;
        font-size: 24px;
        line-height: 1.4;
        font-weight: 700;
        color: #172033;
        overflow-wrap: anywhere;
    }

    .welcome-content p {
        margin: 0;
        color: #788397;
        font-size: 13px;
        line-height: 1.7;
    }

    .welcome-date {
        flex-shrink: 0;
        padding: 12px 16px;
        background: #f7f9fc;
        border: 1px solid #edf0f5;
        border-radius: 8px;
    }

    .welcome-date span,
    .welcome-date strong {
        display: block;
    }

    .welcome-date span {
        margin-bottom: 5px;
        color: #8a94a6;
        font-size: 10px;
    }

    .welcome-date strong {
        color: #344054;
        font-size: 12px;
        font-weight: 600;
    }

    .dashboard-section-heading {
        margin-bottom: 14px;
    }

    .dashboard-section-heading h3 {
        margin: 0;
        color: #202b3c;
        font-size: 15px;
        font-weight: 700;
    }

    .dashboard-section-heading p {
        margin: 5px 0 0;
        color: #8993a4;
        font-size: 12px;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        width: 100%;
    }

    .dashboard-stat {
        min-width: 0;
        padding: 21px;
        background: #fff;
        border: 1px solid #e7eaf0;
        border-radius: 10px;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 19px;
    }

    .stat-label {
        color: #758196;
        font-size: 12px;
    }

    .stat-symbol {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 16px;
    }

    .symbol-blue {
        background: #edf4ff;
        color: #3975d5;
    }

    .symbol-green {
        background: #eaf7f0;
        color: #299767;
    }

    .symbol-orange {
        background: #fff4e8;
        color: #d58b32;
    }

    .symbol-purple {
        background: #f2edff;
        color: #8063c7;
    }

    .stat-number {
        display: block;
        color: #172033;
        font-size: 29px;
        line-height: 1.2;
        font-weight: 700;
    }

    .stat-description {
        display: block;
        margin-top: 9px;
        color: #98a1b0;
        font-size: 11px;
    }

    .dashboard-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
        gap: 18px;
        width: 100%;
        min-width: 0;
    }

    .dashboard-panel {
        min-width: 0;
        background: #fff;
        border: 1px solid #e7eaf0;
        border-radius: 10px;
        overflow: hidden;
    }

    .dashboard-panel-header {
        padding: 19px 21px;
        border-bottom: 1px solid #edf0f4;
    }

    .dashboard-panel-header h3 {
        margin: 0;
        color: #202b3c;
        font-size: 14px;
        font-weight: 700;
    }

    .dashboard-panel-header p {
        margin: 5px 0 0;
        color: #929bad;
        font-size: 11px;
    }

    .activity-empty {
        padding: 45px 20px;
        text-align: center;
    }

    .activity-empty-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        background: #f4f6f9;
        color: #8793a6;
        border-radius: 12px;
        font-size: 20px;
    }

    .activity-empty h4 {
        margin: 0 0 7px;
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .activity-empty p {
        margin: 0;
        color: #98a1b0;
        font-size: 11px;
    }

    .quick-links {
        padding: 8px 20px 17px;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #f0f2f5;
        text-decoration: none;
    }

    .quick-link:last-child {
        border-bottom: 0;
    }

    .quick-link-icon {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5fb;
        color: #4776c7;
        border-radius: 8px;
        font-size: 15px;
    }

    .quick-link-text {
        flex: 1;
        min-width: 0;
    }

    .quick-link-text strong,
    .quick-link-text small {
        display: block;
    }

    .quick-link-text strong {
        color: #344054;
        font-size: 12px;
        font-weight: 600;
    }

    .quick-link-text small {
        margin-top: 4px;
        color: #9aa3b2;
        font-size: 10px;
    }

    .quick-link-arrow {
        color: #a3acba;
        font-size: 16px;
    }

    .quick-link:hover .quick-link-text strong {
        color: #3975d5;
    }

    .quick-link-disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .dashboard-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
        padding: 16px 19px;
        background: #f7f9fc;
        border: 1px solid #e9edf3;
        border-radius: 9px;
    }

    .dashboard-note-icon {
        flex-shrink: 0;
        color: #4776c7;
        font-size: 17px;
    }

    .dashboard-note strong {
        display: block;
        margin-bottom: 4px;
        color: #344054;
        font-size: 12px;
    }

    .dashboard-note p {
        margin: 0;
        color: #8993a4;
        font-size: 11px;
        line-height: 1.6;
    }

    @media (max-width: 1100px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-main-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 768px) {
        .dashboard-welcome {
            align-items: flex-start;
            flex-direction: column;
            padding: 22px;
        }

        .welcome-content h2 {
            font-size: 21px;
        }

        .welcome-date {
            max-width: 100%;
        }
    }

    @media (max-width: 380px) {
        .dashboard-stats {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

<div class="teacher-dashboard">

    {{-- WELCOME --}}
    <section class="dashboard-welcome">
        <div class="welcome-content">
            <span class="welcome-eyebrow">
                RUANG KERJA GURU / SIPENA
            </span>

            <h2>Selamat datang, {{ $namaGuru }}.</h2>

            <p>
                Kelola bank soal, persiapkan ujian, dan pantau hasil evaluasi
                peserta didik melalui satu tempat.
            </p>
        </div>

        <div class="welcome-date">
            <span>TANGGAL HARI INI</span>
            <strong>{{ $tanggalHariIni }}</strong>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section>
        <div class="dashboard-section-heading">
            <h3>Ringkasan Pengelolaan</h3>
            <p>Gambaran umum aktivitas akademik Anda.</p>
        </div>

        <div class="dashboard-stats">

            <div class="dashboard-stat">
                <div class="stat-top">
                    <span class="stat-label">Bank Soal</span>
                    <div class="stat-symbol symbol-blue">▤</div>
                </div>

                <strong class="stat-number">
                    {{ $totalBankSoal ?? 0 }}
                </strong>

                <span class="stat-description">
                    Kumpulan bank soal
                </span>
            </div>

            <div class="dashboard-stat">
                <div class="stat-top">
                    <span class="stat-label">Total Pertanyaan</span>
                    <div class="stat-symbol symbol-green">✎</div>
                </div>

                <strong class="stat-number">
                    {{ $totalSoal ?? 0 }}
                </strong>

                <span class="stat-description">
                    Soal yang tersimpan
                </span>
            </div>

            <div class="dashboard-stat">
                <div class="stat-top">
                    <span class="stat-label">Paket Ujian</span>
                    <div class="stat-symbol symbol-orange">▣</div>
                </div>

                <strong class="stat-number">
                    {{ $totalUjian ?? 0 }}
                </strong>

                <span class="stat-description">
                    Paket ujian dibuat
                </span>
            </div>

            <div class="dashboard-stat">
                <div class="stat-top">
                    <span class="stat-label">Hasil Penilaian</span>
                    <div class="stat-symbol symbol-purple">▥</div>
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

        <div class="dashboard-panel">
            <div class="dashboard-panel-header">
                <h3>Aktivitas Pengelolaan Ujian</h3>
                <p>Informasi aktivitas ujian yang Anda kelola.</p>
            </div>

            <div class="activity-empty">
                <div class="activity-empty-icon">▤</div>
                <h4>Belum ada aktivitas ujian</h4>
                <p>
                    Aktivitas pengelolaan ujian akan ditampilkan di sini.
                </p>
            </div>
        </div>

        <div class="dashboard-panel">
            <div class="dashboard-panel-header">
                <h3>Akses Cepat</h3>
                <p>Menu yang sering digunakan.</p>
            </div>

            <div class="quick-links">

                @if(Route::has('guru.question-banks.index'))
                    <a href="{{ route('guru.question-banks.index') }}"
                       class="quick-link">
                        <div class="quick-link-icon">▤</div>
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
                        <div class="quick-link-icon">✎</div>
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
                        <div class="quick-link-icon">▣</div>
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
                        <div class="quick-link-icon">▥</div>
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
        <span class="dashboard-note-icon">ⓘ</span>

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
