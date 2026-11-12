
@extends('pengawas.layouts.app')

@section('title', 'Dashboard Pengawas')
@section('page-title', 'Dashboard Pengawas')
@section('breadcrumb', 'Dashboard')

@section('content')

<style>
    .dashboard-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .welcome-section {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 15px;
        background: linear-gradient(115deg, #087f70, #075b58);
        color: white;
    }

    .welcome-section::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 35px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -45px;
        top: -100px;
    }

    .welcome-section h2 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .welcome-section p {
        font-size: 13px;
        color: rgba(255,255,255,.8);
        position: relative;
        z-index: 1;
        line-height: 1.7;
    }

    .welcome-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        padding: 8px 12px;
        border-radius: 7px;
        background: rgba(255,255,255,.13);
        font-size: 11px;
        position: relative;
        z-index: 1;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e9eeee;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .stat-icon {
        width: 47px;
        height: 47px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .stat-icon.teal {
        background: #e5f5f1;
        color: #087f70;
    }

    .stat-icon.blue {
        background: #eaf1ff;
        color: #4775ca;
    }

    .stat-icon.orange {
        background: #fff2e5;
        color: #dc8a35;
    }

    .stat-icon.green {
        background: #e9f7ed;
        color: #31965b;
    }

    .stat-info {
        min-width: 0;
    }

    .stat-info span {
        display: block;
        font-size: 11px;
        color: #7c898d;
        margin-bottom: 5px;
    }

    .stat-info strong {
        display: block;
        font-size: 24px;
        font-weight: 800;
        color: #18353a;
    }

    .section-card {
        background: white;
        border: 1px solid #e8eeee;
        border-radius: 12px;
        overflow: hidden;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f0;
    }

    .section-header h3 {
        font-size: 14px;
        font-weight: 800;
        color: #1b3439;
    }

    .section-header p {
        font-size: 11px;
        color: #829094;
        margin-top: 4px;
    }

    .view-all {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #087f70;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .view-all:hover {
        color: #055e53;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .schedule-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px;
    }

    .schedule-table th {
        padding: 13px 20px;
        background: #f9fbfb;
        color: #839195;
        font-size: 10px;
        text-align: left;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .schedule-table td {
        padding: 15px 20px;
        border-top: 1px solid #f0f2f2;
        font-size: 12px;
        color: #536469;
        vertical-align: middle;
    }

    .schedule-table tbody tr:hover {
        background: #fbfdfd;
    }

    .exam-name {
        font-weight: 700;
        color: #1b3439;
        margin-bottom: 4px;
    }

    .exam-subtitle {
        font-size: 10px;
        color: #899699;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 30px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-ongoing {
        background: #e7f6ef;
        color: #218653;
    }

    .status-scheduled {
        background: #edf2ff;
        color: #5273c5;
    }

    .status-finished {
        background: #edf0f1;
        color: #68777b;
    }

    .status-cancelled {
        background: #fff0ef;
        color: #d25a54;
    }

    .progress-cell {
        min-width: 120px;
    }

    .progress-value {
        font-size: 10px;
        font-weight: 700;
        color: #536469;
        margin-bottom: 6px;
    }

    .progress-track {
        display: block;
        width: 100%;
        height: 6px;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: #edf1f1;
    }

    .progress-track::-webkit-progress-bar {
        background: #edf1f1;
        border-radius: 20px;
    }

    .progress-track::-webkit-progress-value {
        background: #087f70;
        border-radius: 20px;
    }

    .progress-track::-moz-progress-bar {
        background: #087f70;
        border-radius: 20px;
    }

    .detail-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #087f70;
        font-size: 11px;
        font-weight: 700;
    }

    .detail-link:hover {
        text-decoration: underline;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
    }

    .empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        margin: 0 auto 15px;
        display: grid;
        place-items: center;
        background: #eaf5f2;
        color: #087f70;
        font-size: 22px;
    }

    .empty-state h4 {
        font-size: 14px;
        color: #263e43;
        margin-bottom: 7px;
    }

    .empty-state p {
        font-size: 11px;
        color: #849194;
        line-height: 1.7;
    }

    .bottom-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .info-card {
        background: white;
        border: 1px solid #e8eeee;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 13px;
    }

    .info-card-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #eaf5f2;
        color: #087f70;
        flex-shrink: 0;
    }

    .info-card h4 {
        font-size: 12px;
        margin-bottom: 5px;
        color: #243b40;
    }

    .info-card p {
        font-size: 11px;
        line-height: 1.7;
        color: #829094;
    }

    @media(max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .welcome-section {
            padding: 22px 20px;
        }

        .welcome-section h2 {
            font-size: 18px;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .stat-card {
            padding: 14px 12px;
            gap: 10px;
            align-items: flex-start;
            flex-direction: column;
        }

        .stat-icon {
            width: 37px;
            height: 37px;
            font-size: 15px;
        }

        .stat-info strong {
            font-size: 21px;
        }

        .section-header {
            padding: 16px;
        }

        .bottom-info {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $today = now()->translatedFormat('l, d F Y');
@endphp

<div class="dashboard-page">

    {{-- WELCOME --}}
    <section class="welcome-section">
        <h2>Selamat Datang, {{ auth()->user()->name ?? 'Pengawas' }}</h2>

        <p>
            Selamat bertugas. Pantau pelaksanaan ujian dan aktivitas peserta
            melalui panel pengawasan SIPENA.
        </p>

        <div class="welcome-date">
            <i class="fa-regular fa-calendar"></i>
            {{ $today }}
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon teal">
                <i class="fa-solid fa-calendar-days"></i>
            </div>

            <div class="stat-info">
                <span>Total Jadwal Ujian</span>
                <strong>{{ $totalSchedules ?? 0 }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fa-solid fa-users"></i>
            </div>

            <div class="stat-info">
                <span>Total Peserta Terjadwal</span>
                <strong>{{ $totalParticipants ?? 0 }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fa-solid fa-desktop"></i>
            </div>

            <div class="stat-info">
                <span>Ujian Berlangsung</span>
                <strong>{{ $totalOngoing ?? 0 }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div class="stat-info">
                <span>Ujian Selesai</span>
                <strong>{{ $totalFinished ?? 0 }}</strong>
            </div>
        </div>

    </section>

    {{-- JADWAL UJIAN --}}
    <section class="section-card">

        <div class="section-header">
            <div>
                <h3>Jadwal Ujian</h3>
                <p>Daftar jadwal ujian yang perlu dipantau.</p>
            </div>

            <a href="{{ route('pengawas.monitoring.index') }}" class="view-all">
                Lihat Monitoring
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="table-wrapper">

            <table class="schedule-table">

                <thead>
                    <tr>
                        <th>Ujian</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Peserta</th>
                        <th>Progres</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentSchedules as $schedule)

                        @php
                            $status = $schedule->status ?? 'scheduled';

                            $statusLabels = [
                                'scheduled' => 'Terjadwal',
                                'ongoing' => 'Berlangsung',
                                'finished' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];

                            $total = (int) ($schedule->total_students ?? 0);
                            $finished = (int) ($schedule->finished_count ?? 0);

                            $progress = $total > 0
                                ? min(100, round(($finished / $total) * 100))
                                : 0;

                            $date = !empty($schedule->exam_date)
                                ? \Carbon\Carbon::parse($schedule->exam_date)->format('d/m/Y')
                                : '-';
                        @endphp

                        <tr>
                            <td>
                                <div class="exam-name">
                                    {{ $schedule->exam_title ?? 'Ujian' }}
                                </div>

                                <div class="exam-subtitle">
                                    {{ $schedule->room_name ?? 'Ruang belum ditentukan' }}
                                </div>
                            </td>

                            <td>{{ $schedule->class_name ?? '-' }}</td>

                            <td>{{ $date }}</td>

                            <td>
                                <strong>{{ $total }}</strong>
                                <span class="exam-subtitle">peserta</span>
                            </td>

                            <td class="progress-cell">
                                <div class="progress-value">
                                    {{ $finished }} / {{ $total }} selesai
                                </div>

                                <progress
                                    class="progress-track"
                                    value="{{ $progress }}"
                                    max="100">
                                </progress>
                            </td>

                            <td>
                                <span class="status status-{{ $status }}">
                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('pengawas.monitoring.show', $schedule->id) }}"
                                    class="detail-link">
                                    Detail
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fa-solid fa-calendar-xmark"></i>
                                    </div>

                                    <h4>Belum Ada Jadwal Ujian</h4>

                                    <p>
                                        Belum terdapat jadwal ujian yang dapat
                                        ditampilkan saat ini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- INFORMASI --}}
    <section class="bottom-info">

        <div class="info-card">
            <div class="info-card-icon">
                <i class="fa-solid fa-eye"></i>
            </div>

            <div>
                <h4>Monitoring Peserta</h4>
                <p>
                    Pantau peserta yang sedang mengerjakan ujian,
                    telah menyelesaikan ujian, maupun yang mengalami
                    kendala penguncian sesi.
                </p>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <div>
                <h4>Pengawasan Ujian</h4>
                <p>
                    Gunakan menu monitoring untuk melihat detail
                    pelaksanaan ujian dan aktivitas peserta secara terpusat.
                </p>
            </div>
        </div>

    </section>

</div>

@endsection
