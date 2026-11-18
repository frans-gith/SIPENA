
@extends('admin.layouts.app')

@section('title', 'Detail Monitoring Ujian')
@section('page-title', 'Detail Monitoring Ujian')

@section('content')
@php
    $schedule = $schedule ?? null;
    $students = $students ?? collect();
    $activities = $activities ?? ($logs ?? collect());
    $summary = $summary ?? [];

    $exam = $schedule->exam ?? null;
    $classRoom = $schedule->classRoom ?? null;

    $total = $summary['total'] ?? $students->count();
    $notStarted = $summary['not_started'] ?? 0;
    $inProgress = $summary['in_progress'] ?? 0;
    $finished = $summary['finished'] ?? 0;
    $locked = $summary['locked'] ?? 0;

    $date = $schedule->start_time ?? $schedule->exam_date ?? null;
    $startTime = $schedule->start_time ?? null;
    $endTime = $schedule->end_time ?? null;
@endphp

<div class="monitoring-detail">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <a href="{{ route('admin.monitoring.index') }}" class="back-link">
                <span>←</span> Kembali ke Monitoring
            </a>

            <h1>Detail Monitoring Ujian</h1>
            <p>Pantau aktivitas dan progres seluruh peserta ujian.</p>
        </div>

        <div class="header-status">
            <span class="live-dot"></span>
            Monitoring Peserta
        </div>
    </div>

    {{-- INFORMASI UJIAN --}}
    <div class="exam-card">
        <div class="exam-card-header">
            <div class="exam-icon">📝</div>

            <div class="exam-heading">
                <span class="section-eyebrow">INFORMASI UJIAN</span>
                <h2>{{ $exam->name ?? 'Ujian' }}</h2>
                <p>{{ $classRoom->name ?? '-' }}</p>
            </div>

            @php
                $now = now();
                $monitoringStatus = $schedule->monitoring_status ?? 'published';
            @endphp

            <span class="status-badge status-{{ $monitoringStatus }}">
                {{ ucfirst(str_replace('_', ' ', $monitoringStatus)) }}
            </span>
        </div>

        <div class="exam-information">
            <div class="information-item">
                <span class="information-label">Tanggal Ujian</span>
                <strong>
                    @if($date)
                        {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                    @else
                        -
                    @endif
                </strong>
            </div>

            <div class="information-item">
                <span class="information-label">Waktu Mulai</span>
                <strong>
                    @if($startTime)
                        {{ \Carbon\Carbon::parse($startTime)->format('H:i') }}
                    @else
                        -
                    @endif
                </strong>
            </div>

            <div class="information-item">
                <span class="information-label">Waktu Selesai</span>
                <strong>
                    @if($endTime)
                        {{ \Carbon\Carbon::parse($endTime)->format('H:i') }}
                    @else
                        -
                    @endif
                </strong>
            </div>

            <div class="information-item">
                <span class="information-label">Durasi</span>
                <strong>{{ $exam->duration ?? 0 }} menit</strong>
            </div>

            <div class="information-item">
                <span class="information-label">Jumlah Soal</span>
                <strong>{{ $exam->total_questions ?? 0 }} soal</strong>
            </div>

            <div class="information-item">
                <span class="information-label">Jumlah Peserta</span>
                <strong>{{ $total }} siswa</strong>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="statistics-grid">
        <div class="stat-card stat-total">
            <div class="stat-top">
                <span class="stat-label">Total Peserta</span>
                <span class="stat-icon">👥</span>
            </div>
            <div class="stat-value">{{ $total }}</div>
            <span class="stat-description">Peserta terdaftar dalam sesi ujian</span>
        </div>

        <div class="stat-card stat-not-started">
            <div class="stat-top">
                <span class="stat-label">Belum Mulai</span>
                <span class="stat-icon">◷</span>
            </div>
            <div class="stat-value">{{ $notStarted }}</div>
            <span class="stat-description">Belum memulai pengerjaan</span>
        </div>

        <div class="stat-card stat-progress">
            <div class="stat-top">
                <span class="stat-label">Sedang Mengerjakan</span>
                <span class="stat-icon">✎</span>
            </div>
            <div class="stat-value">{{ $inProgress }}</div>
            <span class="stat-description">Sedang mengerjakan soal ujian</span>
        </div>

        <div class="stat-card stat-finished">
            <div class="stat-top">
                <span class="stat-label">Selesai</span>
                <span class="stat-icon">✓</span>
            </div>
            <div class="stat-value">{{ $finished }}</div>
            <span class="stat-description">Telah menyelesaikan ujian</span>
        </div>

        <div class="stat-card stat-locked">
            <div class="stat-top">
                <span class="stat-label">Terkunci</span>
                <span class="stat-icon">🔒</span>
            </div>
            <div class="stat-value">{{ $locked }}</div>
            <span class="stat-description">Sesi membutuhkan tindakan pengawas</span>
        </div>
    </div>

    {{-- DAFTAR PESERTA --}}
    <div class="content-card">
        <div class="content-card-header">
            <div>
                <h3>Daftar Peserta Ujian</h3>
                <p>Informasi status pengerjaan seluruh peserta.</p>
            </div>

            <span class="participant-count">{{ $students->count() }} Peserta</span>
        </div>

        <div class="table-wrapper">
            <table class="participant-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIPD</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Progres</th>
                        <th>Pelanggaran</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $index => $session)
                        @php
                            $status = $session->monitoring_status ?? 'not_started';

                            $progress = (int) ($session->progress ?? 0);
                            $progress = max(0, min(100, $progress));

                            $statusLabels = [
                                'not_started' => 'Belum Mulai',
                                'in_progress' => 'Mengerjakan',
                                'finished' => 'Selesai',
                                'locked' => 'Terkunci',
                            ];

                            $statusLabel = $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
                        @endphp

                        <tr>
                            <td class="number-cell">{{ $index + 1 }}</td>

                            <td>
                                <div class="student-name">
                                    {{ $session->student_name ?? 'Peserta tanpa nama' }}
                                </div>
                                <div class="student-username">
                                    {{ $session->student_username ?? '-' }}
                                </div>
                            </td>

                            <td>{{ $session->student_nipd ?? '-' }}</td>

                            <td>
                                <span class="class-badge">
                                    {{ $session->student_class ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="participant-status status-{{ $status }}">
                                    <span class="status-indicator"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <div class="progress-container">
                                    <progress
                                        class="progress-bar"
                                        value="{{ $progress }}"
                                        max="100"
                                    >{{ $progress }}%</progress>

                                    <span class="progress-label">
                                        {{ $progress }}%
                                    </span>
                                </div>

                                <div class="answer-count">
                                    {{ $session->answered_count ?? 0 }}
                                    / {{ $session->question_total ?? 0 }} soal
                                </div>
                            </td>

                            <td>
                                @php
                                    $violations = (int) ($session->violation_count ?? 0);
                                @endphp

                                <span class="violation-badge {{ $violations > 0 ? 'has-violation' : '' }}">
                                    {{ $violations }} kali
                                </span>
                            </td>

                            <td>
                                <span class="time-value">
                                    {{ $session->started_at
                                        ? \Carbon\Carbon::parse($session->started_at)->format('H:i:s')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="time-value">
                                    {{ $session->finished_at
                                        ? \Carbon\Carbon::parse($session->finished_at)->format('H:i:s')
                                        : '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div class="empty-icon">👥</div>
                                    <strong>Belum ada peserta</strong>
                                    <p>Belum ada siswa yang membuat sesi ujian pada jadwal ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RIWAYAT AKTIVITAS --}}
    <div class="content-card activity-card">
        <div class="content-card-header">
            <div>
                <h3>Riwayat Aktivitas Ujian</h3>
                <p>Catatan aktivitas yang tercatat selama sesi ujian.</p>
            </div>

            <span class="activity-count">
                {{ $activities->count() }} Aktivitas
            </span>
        </div>

        <div class="activity-list">
            @forelse($activities as $activity)
                @php
                    $event = $activity->event
                        ?? $activity->event_type
                        ?? $activity->action
                        ?? 'Aktivitas';

                    $eventText = ucwords(str_replace(['_', '-'], ' ', $event));

                    $activityTime = $activity->logged_at
                        ?? $activity->created_at
                        ?? null;
                @endphp

                <div class="activity-item">
                    <div class="activity-marker"></div>

                    <div class="activity-content">
                        <div class="activity-title">
                            {{ $eventText }}
                        </div>

                        @if(!empty($activity->description))
                            <p>{{ $activity->description }}</p>
                        @elseif(!empty($activity->detail))
                            <p>{{ $activity->detail }}</p>
                        @else
                            <p>Aktivitas tercatat dalam sistem monitoring.</p>
                        @endif

                        <div class="activity-meta">
                            <span>
                                {{ $activity->actor_name ?? 'Sistem / Peserta' }}
                            </span>

                            <span>
                                @if($activityTime)
                                    {{ \Carbon\Carbon::parse($activityTime)->format('d/m/Y H:i:s') }}
                                @else
                                    Waktu tidak tersedia
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state activity-empty">
                    <div class="empty-icon">📋</div>
                    <strong>Belum ada aktivitas</strong>
                    <p>Riwayat aktivitas akan ditampilkan apabila tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

<style>
    .monitoring-detail {
        width: 100%;
        color: #172033;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 24px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .back-link:hover {
        color: #2563eb;
    }

    .page-header h1 {
        margin: 0;
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -0.7px;
        color: #172033;
    }

    .page-header p {
        margin: 7px 0 0;
        color: #8490a3;
        font-size: 13px;
    }

    .header-status {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 10px 14px;
        border: 1px solid #dbeafe;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #3b82f6;
    }

    .exam-card,
    .content-card {
        background: #ffffff;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.025);
    }

    .exam-card {
        padding: 23px;
        margin-bottom: 20px;
    }

    .exam-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .exam-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #eff6ff;
        font-size: 22px;
        flex-shrink: 0;
    }

    .exam-heading {
        flex: 1;
        min-width: 0;
    }

    .section-eyebrow {
        color: #8b95a7;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .exam-heading h2 {
        margin: 4px 0;
        font-size: 19px;
        font-weight: 750;
        color: #172033;
    }

    .exam-heading p {
        margin: 0;
        color: #8490a3;
        font-size: 12px;
    }

    .status-badge,
    .participant-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-ongoing,
    .status-in_progress {
        background: #eff6ff;
        color: #2563eb;
    }

    .status-published,
    .status-not_started {
        background: #f1f5f9;
        color: #64748b;
    }

    .status-finished {
        background: #ecfdf5;
        color: #059669;
    }

    .status-locked {
        background: #fff1f2;
        color: #e11d48;
    }

    .status-cancelled {
        background: #fef2f2;
        color: #dc2626;
    }

    .exam-information {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        padding-top: 21px;
    }

    .information-item {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .information-label {
        color: #94a0b1;
        font-size: 11px;
        font-weight: 600;
    }

    .information-item strong {
        color: #273449;
        font-size: 13px;
        font-weight: 700;
    }

    .statistics-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 21px;
    }

    .stat-card {
        min-width: 0;
        padding: 17px;
        background: #ffffff;
        border: 1px solid #e9edf3;
        border-radius: 13px;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .stat-label {
        color: #778397;
        font-size: 11px;
        font-weight: 650;
    }

    .stat-icon {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #f1f5f9;
        font-size: 14px;
    }

    .stat-value {
        margin-top: 12px;
        color: #172033;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .stat-description {
        display: block;
        margin-top: 5px;
        color: #9aa4b3;
        font-size: 10px;
        line-height: 1.5;
    }

    .stat-not-started .stat-icon {
        background: #f1f5f9;
    }

    .stat-progress .stat-icon {
        background: #eff6ff;
    }

    .stat-finished .stat-icon {
        background: #ecfdf5;
    }

    .stat-locked .stat-icon {
        background: #fff1f2;
    }

    .content-card {
        margin-bottom: 20px;
        overflow: hidden;
    }

    .content-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .content-card-header h3 {
        margin: 0;
        color: #172033;
        font-size: 15px;
        font-weight: 750;
    }

    .content-card-header p {
        margin: 5px 0 0;
        color: #94a0b1;
        font-size: 11px;
    }

    .participant-count,
    .activity-count {
        padding: 7px 11px;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .participant-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .participant-table th {
        padding: 13px 15px;
        background: #fafbfd;
        color: #8792a4;
        font-size: 10px;
        font-weight: 750;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #edf0f5;
    }

    .participant-table td {
        padding: 15px;
        border-bottom: 1px solid #f0f2f6;
        color: #536176;
        font-size: 11px;
        vertical-align: middle;
    }

    .participant-table tbody tr:last-child td {
        border-bottom: none;
    }

    .participant-table tbody tr:hover {
        background: #fafcff;
    }

    .number-cell {
        color: #9aa4b3 !important;
        font-weight: 700;
    }

    .student-name {
        color: #273449;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .student-username {
        margin-top: 4px;
        color: #9aa4b3;
        font-size: 10px;
    }

    .class-badge {
        display: inline-block;
        padding: 5px 8px;
        background: #f1f5f9;
        border-radius: 6px;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
    }

    .status-indicator {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .progress-container {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 130px;
    }

    .progress-bar {
        display: block;
        width: 90px;
        height: 7px;
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        appearance: none;
        -webkit-appearance: none;
        background: #e9eef5;
    }

    .progress-bar::-webkit-progress-bar {
        background: #e9eef5;
        border-radius: 20px;
    }

    .progress-bar::-webkit-progress-value {
        background: #3b82f6;
        border-radius: 20px;
    }

    .progress-bar::-moz-progress-bar {
        background: #3b82f6;
        border-radius: 20px;
    }

    .progress-label {
        color: #536176;
        font-size: 10px;
        font-weight: 750;
    }

    .answer-count {
        margin-top: 5px;
        color: #9aa4b3;
        font-size: 9px;
    }

    .violation-badge {
        display: inline-block;
        padding: 6px 9px;
        background: #ecfdf5;
        color: #059669;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .violation-badge.has-violation {
        background: #fff1f2;
        color: #e11d48;
    }

    .time-value {
        color: #64748b;
        font-size: 10px;
        white-space: nowrap;
    }

    .empty-state {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-icon {
        margin-bottom: 10px;
        font-size: 27px;
    }

    .empty-state strong {
        display: block;
        color: #475569;
        font-size: 13px;
    }

    .empty-state p {
        margin: 6px 0 0;
        color: #9aa4b3;
        font-size: 11px;
    }

    .activity-list {
        padding: 20px 23px;
    }

    .activity-item {
        position: relative;
        display: flex;
        gap: 14px;
        padding-bottom: 22px;
    }

    .activity-item:last-child {
        padding-bottom: 0;
    }

    .activity-item:not(:last-child)::before {
        position: absolute;
        content: "";
        left: 5px;
        top: 12px;
        bottom: 0;
        width: 1px;
        background: #e8edf4;
    }

    .activity-marker {
        position: relative;
        z-index: 1;
        width: 11px;
        height: 11px;
        margin-top: 3px;
        flex-shrink: 0;
        border: 2px solid #bfdbfe;
        border-radius: 50%;
        background: #3b82f6;
    }

    .activity-content {
        flex: 1;
        min-width: 0;
    }

    .activity-title {
        color: #334155;
        font-size: 12px;
        font-weight: 750;
    }

    .activity-content p {
        margin: 5px 0 8px;
        color: #8792a4;
        font-size: 11px;
        line-height: 1.6;
    }

    .activity-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        color: #a0aaba;
        font-size: 10px;
    }

    .activity-empty {
        padding: 25px 15px;
    }

    @media (max-width: 1100px) {
        .statistics-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header h1 {
            font-size: 21px;
        }

        .exam-card {
            padding: 17px;
        }

        .exam-card-header {
            flex-wrap: wrap;
        }

        .exam-heading {
            width: calc(100% - 65px);
        }

        .exam-card-header .status-badge {
            margin-left: 63px;
        }

        .exam-information {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .statistics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 14px;
        }

        .stat-value {
            font-size: 24px;
        }

        .content-card-header {
            align-items: flex-start;
            padding: 17px;
        }

        .activity-list {
            padding: 18px;
        }
    }

    @media (max-width: 380px) {
        .statistics-grid {
            grid-template-columns: 1fr;
        }

        .exam-information {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>
@endsection
