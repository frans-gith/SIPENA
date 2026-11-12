
@extends('pengawas.layouts.app')

@section('title', 'Monitoring Ujian')
@section('page-title', 'Monitoring Ujian')

@section('content')

@php
    $schedules = collect($schedules ?? []);

    $totalSchedules = $totalSchedules ?? $schedules->count();
    $totalParticipants = $totalParticipants ?? $schedules->sum('total_students');
    $totalOngoing = $totalOngoing ?? $schedules->where('status', 'ongoing')->count();
    $totalFinished = $totalFinished ?? $schedules->where('status', 'finished')->count();
    $totalLocked = $totalLocked ?? $schedules->sum('locked_count');
@endphp

<style>
    .monitoring-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172033;
    }

    .monitoring-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .monitoring-heading h2 {
        margin: 0 0 6px;
        font-size: 23px;
        font-weight: 750;
        letter-spacing: -.5px;
    }

    .monitoring-heading p {
        margin: 0;
        color: #788397;
        font-size: 13px;
    }

    .monitoring-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 11px;
        color: #536176;
        font-size: 12px;
        font-weight: 600;
    }

    .monitoring-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
    }

    .monitoring-stat {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        padding: 18px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .monitoring-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 15px;
    }

    .monitoring-stat-label {
        color: #778397;
        font-size: 12px;
        font-weight: 600;
    }

    .monitoring-stat-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #edf4f7;
        color: #176b68;
        font-size: 15px;
    }

    .monitoring-stat-value {
        font-size: 26px;
        line-height: 1;
        font-weight: 800;
        color: #172033;
    }

    .monitoring-stat-note {
        margin-top: 9px;
        color: #9aa4b2;
        font-size: 11px;
    }

    .monitoring-panel {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .monitoring-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f4;
        flex-wrap: wrap;
    }

    .monitoring-panel-title {
        margin: 0;
        font-size: 15px;
        font-weight: 750;
        color: #202b3d;
    }

    .monitoring-panel-subtitle {
        margin: 5px 0 0;
        color: #8b95a5;
        font-size: 12px;
    }

    .monitoring-filters {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .monitoring-search {
        position: relative;
    }

    .monitoring-search input {
        width: 230px;
        height: 38px;
        padding: 0 12px 0 35px;
        border: 1px solid #e3e8ef;
        border-radius: 9px;
        outline: none;
        color: #344054;
        font-size: 12px;
        background: #fff;
    }

    .monitoring-search input:focus,
    .monitoring-select:focus {
        border-color: #438d88;
        box-shadow: 0 0 0 3px rgba(67, 141, 136, .09);
    }

    .monitoring-search span {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #98a2b3;
        font-size: 13px;
    }

    .monitoring-select {
        height: 38px;
        padding: 0 28px 0 11px;
        border: 1px solid #e3e8ef;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #536176;
        font-size: 12px;
        cursor: pointer;
    }

    .monitoring-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .monitoring-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .monitoring-table th {
        padding: 13px 18px;
        background: #f8fafc;
        color: #8993a3;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .65px;
        text-align: left;
        white-space: nowrap;
    }

    .monitoring-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f0f2f5;
        font-size: 12px;
        color: #536176;
        vertical-align: middle;
    }

    .monitoring-table tbody tr:last-child td {
        border-bottom: none;
    }

    .monitoring-table tbody tr:hover {
        background: #fbfcfd;
    }

    .exam-name {
        color: #202b3d;
        font-size: 13px;
        font-weight: 700;
    }

    .exam-meta {
        margin-top: 5px;
        color: #98a2b3;
        font-size: 11px;
    }

    .class-label {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #536176;
        font-size: 11px;
        font-weight: 700;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-ongoing {
        color: #087e63;
        background: #e8f7f1;
    }

    .status-finished {
        color: #64748b;
        background: #eef2f6;
    }

    .status-published {
        color: #2563a6;
        background: #edf5ff;
    }

    .status-pending {
        color: #a16b12;
        background: #fff6e5;
    }

    .status-cancelled {
        color: #c24141;
        background: #fff0f0;
    }

    .participant-number {
        color: #263449;
        font-weight: 750;
        font-variant-numeric: tabular-nums;
    }

    .participant-number small {
        color: #98a2b3;
        font-weight: 500;
    }

    .locked-number {
        color: #d97706;
        font-weight: 750;
    }

    .monitoring-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 11px;
        border-radius: 8px;
        background: #edf5f4;
        color: #176b68;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
    }

    .monitoring-action:hover {
        background: #176b68;
        color: #fff;
    }

    .monitoring-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .monitoring-empty-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        margin: 0 auto 15px;
        border-radius: 17px;
        background: #f1f5f9;
        color: #94a3b8;
        font-size: 23px;
    }

    .monitoring-empty h3 {
        margin: 0 0 7px;
        color: #344054;
        font-size: 14px;
    }

    .monitoring-empty p {
        max-width: 360px;
        margin: auto;
        color: #98a2b3;
        font-size: 12px;
        line-height: 1.7;
    }

    .monitoring-no-result {
        display: none;
        padding: 30px;
        text-align: center;
        color: #98a2b3;
        font-size: 12px;
    }

    .monitoring-footer {
        padding: 13px 20px;
        border-top: 1px solid #edf0f4;
        color: #98a2b3;
        font-size: 11px;
    }

    @media (max-width: 1100px) {
        .monitoring-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .monitoring-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .monitoring-stat {
            padding: 14px;
        }

        .monitoring-stat-value {
            font-size: 22px;
        }

        .monitoring-panel-header {
            align-items: stretch;
            padding: 16px;
        }

        .monitoring-filters {
            width: 100%;
        }

        .monitoring-search {
            flex: 1;
            min-width: 0;
        }

        .monitoring-search input {
            width: 100%;
        }

        .monitoring-select {
            flex: 1;
            min-width: 0;
        }

        .monitoring-heading h2 {
            font-size: 20px;
        }
    }
</style>

<div class="monitoring-page">

    <div class="monitoring-heading">
        <div>
            <h2>Monitoring Ujian</h2>
            <p>Pantau pelaksanaan ujian dan aktivitas peserta secara terpusat.</p>
        </div>

        <div class="monitoring-date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- Statistik --}}
    <div class="monitoring-stats">

        <div class="monitoring-stat">
            <div class="monitoring-stat-top">
                <span class="monitoring-stat-label">Total Jadwal</span>
                <span class="monitoring-stat-icon"><i class="fas fa-calendar-alt"></i></span>
            </div>
            <div class="monitoring-stat-value">{{ number_format($totalSchedules) }}</div>
            <div class="monitoring-stat-note">Seluruh jadwal ujian</div>
        </div>

        <div class="monitoring-stat">
            <div class="monitoring-stat-top">
                <span class="monitoring-stat-label">Peserta</span>
                <span class="monitoring-stat-icon"><i class="fas fa-users"></i></span>
            </div>
            <div class="monitoring-stat-value">{{ number_format($totalParticipants) }}</div>
            <div class="monitoring-stat-note">Total peserta terdaftar</div>
        </div>

        <div class="monitoring-stat">
            <div class="monitoring-stat-top">
                <span class="monitoring-stat-label">Sedang Berlangsung</span>
                <span class="monitoring-stat-icon"><i class="fas fa-play-circle"></i></span>
            </div>
            <div class="monitoring-stat-value">{{ number_format($totalOngoing) }}</div>
            <div class="monitoring-stat-note">Jadwal ujian aktif</div>
        </div>

        <div class="monitoring-stat">
            <div class="monitoring-stat-top">
                <span class="monitoring-stat-label">Selesai</span>
                <span class="monitoring-stat-icon"><i class="fas fa-check-circle"></i></span>
            </div>
            <div class="monitoring-stat-value">{{ number_format($totalFinished) }}</div>
            <div class="monitoring-stat-note">Jadwal telah selesai</div>
        </div>

        <div class="monitoring-stat">
            <div class="monitoring-stat-top">
                <span class="monitoring-stat-label">Peserta Terkunci</span>
                <span class="monitoring-stat-icon"><i class="fas fa-lock"></i></span>
            </div>
            <div class="monitoring-stat-value">{{ number_format($totalLocked) }}</div>
            <div class="monitoring-stat-note">Memerlukan perhatian Pengawas</div>
        </div>

    </div>

    {{-- Daftar jadwal --}}
    <div class="monitoring-panel">

        <div class="monitoring-panel-header">
            <div>
                <h3 class="monitoring-panel-title">Daftar Jadwal Ujian</h3>
                <p class="monitoring-panel-subtitle">
                    Pilih jadwal untuk melihat detail aktivitas peserta.
                </p>
            </div>

            <div class="monitoring-filters">
                <div class="monitoring-search">
                    <span><i class="fas fa-search"></i></span>
                    <input
                        type="text"
                        id="monitoringSearch"
                        placeholder="Cari ujian atau kelas..."
                    >
                </div>

                <select id="monitoringStatus" class="monitoring-select">
                    <option value="">Semua Status</option>
                    <option value="ongoing">Berlangsung</option>
                    <option value="finished">Selesai</option>
                    <option value="published">Dijadwalkan</option>
                    <option value="pending">Menunggu</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
            </div>
        </div>

        @if($schedules->isEmpty())

            <div class="monitoring-empty">
                <div class="monitoring-empty-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3>Belum Ada Jadwal Ujian</h3>
                <p>
                    Belum terdapat jadwal ujian yang dapat dimonitor.
                    Jadwal ujian akan muncul di halaman ini setelah dibuat
                    dan tersimpan di sistem SIPENA.
                </p>
            </div>

        @else

            <div class="monitoring-table-wrap">
                <table class="monitoring-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Informasi Ujian</th>
                            <th>Kelas</th>
                            <th>Waktu Ujian</th>
                            <th>Peserta</th>
                            <th>Terkunci</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="monitoringTableBody">
                        @foreach($schedules as $index => $schedule)

                            @php
                                $status = strtolower((string) data_get($schedule, 'status', 'pending'));

                                $statusLabels = [
                                    'ongoing' => 'Berlangsung',
                                    'finished' => 'Selesai',
                                    'published' => 'Dijadwalkan',
                                    'pending' => 'Menunggu',
                                    'cancelled' => 'Dibatalkan',
                                    'completed' => 'Selesai',
                                ];

                                $statusClass = match($status) {
                                    'ongoing' => 'status-ongoing',
                                    'finished', 'completed' => 'status-finished',
                                    'published' => 'status-published',
                                    'cancelled' => 'status-cancelled',
                                    default => 'status-pending',
                                };

                                $examName = data_get($schedule, 'exam_name')
                                    ?? data_get($schedule, 'name')
                                    ?? data_get($schedule, 'exam.title')
                                    ?? 'Ujian';

                                $className = data_get($schedule, 'class_name')
                                    ?? data_get($schedule, 'classRoom.name')
                                    ?? data_get($schedule, 'class_room.name')
                                    ?? '-';

                                $examDate = data_get($schedule, 'exam_date')
                                    ?? data_get($schedule, 'start_time')
                                    ?? data_get($schedule, 'start_at');

                                $startTime = data_get($schedule, 'start_time')
                                    ?? data_get($schedule, 'start_at');

                                $endTime = data_get($schedule, 'end_time')
                                    ?? data_get($schedule, 'end_at');

                                $participantCount = (int) data_get($schedule, 'total_students', 0);
                                $lockedCount = (int) data_get($schedule, 'locked_count', 0);

                                $scheduleId = data_get($schedule, 'id');
                            @endphp

                            <tr
                                class="monitoring-row"
                                data-search="{{ strtolower($examName . ' ' . $className) }}"
                                data-status="{{ $status }}"
                            >
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="exam-name">{{ $examName }}</div>
                                    <div class="exam-meta">
                                        ID Jadwal: {{ $scheduleId ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="class-label">{{ $className }}</span>
                                </td>

                                <td>
                                    @if($examDate)
                                        <div style="font-weight: 650; color: #344054;">
                                            {{ \Carbon\Carbon::parse($examDate)->translatedFormat('d M Y') }}
                                        </div>
                                    @else
                                        <div>-</div>
                                    @endif

                                    <div class="exam-meta">
                                        @if($startTime && $endTime)
                                            {{ \Carbon\Carbon::parse($startTime)->format('H:i') }}
                                            – {{ \Carbon\Carbon::parse($endTime)->format('H:i') }}
                                        @else
                                            Waktu belum tersedia
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <span class="participant-number">
                                        {{ number_format($participantCount) }}
                                        <small>orang</small>
                                    </span>
                                </td>

                                <td>
                                    <span class="locked-number">
                                        <i class="fas fa-lock"></i>
                                        {{ number_format($lockedCount) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </span>
                                </td>

                                <td>
                                    @if($scheduleId)
                                        <a
                                            href="{{ route('pengawas.monitoring.show', $scheduleId) }}"
                                            class="monitoring-action"
                                        >
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="exam-meta">Tidak tersedia</span>
                                    @endif
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            <div id="monitoringNoResult" class="monitoring-no-result">
                Tidak ada jadwal yang cocok dengan pencarian.
            </div>

            <div class="monitoring-footer">
                Menampilkan {{ $schedules->count() }} jadwal ujian.
            </div>

        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('monitoringSearch');
    const statusSelect = document.getElementById('monitoringStatus');
    const rows = document.querySelectorAll('.monitoring-row');
    const noResult = document.getElementById('monitoringNoResult');

    function filterSchedules() {
        if (!searchInput || !statusSelect) return;

        const keyword = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusSelect.value;

        let visibleCount = 0;

        rows.forEach(function (row) {
            const searchText = row.dataset.search || '';
            const status = row.dataset.status || '';

            const matchesSearch = searchText.includes(keyword);
            const matchesStatus = !selectedStatus || status === selectedStatus;

            const visible = matchesSearch && matchesStatus;

            row.style.display = visible ? '' : 'none';

            if (visible) visibleCount++;
        });

        if (noResult) {
            noResult.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterSchedules);
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', filterSchedules);
    }
});
</script>
@endpush
