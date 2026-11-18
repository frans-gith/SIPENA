
@extends('pengawas.layouts.app')

@section('title', 'Riwayat Pengawasan')
@section('page-title', 'Riwayat Pengawasan')

@section('content')

@php
    $formatDate = function ($date) {
        return $date
            ? \Carbon\Carbon::parse($date)->translatedFormat('d F Y')
            : '-';
    };

    $formatTime = function ($date) {
        return $date
            ? \Carbon\Carbon::parse($date)->format('H:i')
            : '-';
    };
@endphp

<div class="history-page">

    {{-- HEADER --}}
    <div class="history-header">
        <div>
            <div class="eyebrow">PENGAWASAN UJIAN</div>
            <h1>Riwayat Pengawasan</h1>
            <p>
                Rekap jadwal ujian yang telah selesai atau dibatalkan
                dan aktivitas yang tercatat selama pengawasan.
            </p>
        </div>

        <a href="{{ route('pengawas.dashboard') }}" class="back-button">
            <span>←</span> Dashboard
        </a>
    </div>

    {{-- SUMMARY --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon icon-blue">▤</div>
            <div>
                <span>Total Riwayat</span>
                <strong>{{ number_format($summary['total'] ?? 0) }}</strong>
                <small>Jadwal ujian berlalu</small>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-green">✓</div>
            <div>
                <span>Ujian Selesai</span>
                <strong>{{ number_format($summary['finished'] ?? 0) }}</strong>
                <small>Jadwal selesai</small>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-red">×</div>
            <div>
                <span>Dibatalkan</span>
                <strong>{{ number_format($summary['cancelled'] ?? 0) }}</strong>
                <small>Jadwal dibatalkan</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="filter-card">

        <div class="filter-heading">
            <div>
                <h3>Daftar Riwayat Ujian</h3>
                <p>Cari dan filter riwayat pengawasan.</p>
            </div>
        </div>

        <form method="GET"
              action="{{ route('pengawas.history.index') }}"
              class="filter-form">

            <div class="filter-field search-field">
                <label for="search">Cari ujian atau kelas</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Contoh: UTS Matematika atau X A"
                >
            </div>

            <div class="filter-field">
                <label for="date_from">Dari tanggal</label>
                <input
                    type="date"
                    id="date_from"
                    name="date_from"
                    value="{{ request('date_from') }}"
                >
            </div>

            <div class="filter-field">
                <label for="date_to">Sampai tanggal</label>
                <input
                    type="date"
                    id="date_to"
                    name="date_to"
                    value="{{ request('date_to') }}"
                >
            </div>

            <div class="filter-actions">
                <button type="submit" class="filter-button">
                    Cari
                </button>

                <a href="{{ route('pengawas.history.index') }}"
                   class="reset-button">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- TABLE --}}
    <div class="table-card">

        <div class="table-heading">
            <div>
                <h3>Riwayat Pengawasan</h3>
                <p>
                    Menampilkan {{ $schedules->count() }}
                    dari {{ $schedules->total() }} jadwal.
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>UJIAN</th>
                        <th>KELAS / RUANG</th>
                        <th>WAKTU</th>
                        <th>PESERTA</th>
                        <th>AKTIVITAS</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($schedules as $schedule)

                        @php
                            $cancelled = $schedule->status === 'cancelled';

                            $totalStudents = (int) ($schedule->total_students_count ?? 0);
                            $finishedStudents = (int) ($schedule->finished_students_count ?? 0);
                            $activitiesCount = (int) ($schedule->activities_count ?? 0);

                            $examName = $schedule->exam->name ?? 'Ujian';
                            $className = $schedule->classRoom->name ?? '-';
                            $roomName = $schedule->examRoom->name ?? '-';
                        @endphp

                        <tr>
                            <td>
                                <div class="exam-name">
                                    {{ $examName }}
                                </div>

                                <div class="exam-meta">
                                    ID Jadwal #{{ $schedule->id }}
                                </div>
                            </td>

                            <td>
                                <div class="class-name">
                                    {{ $className }}
                                </div>

                                <div class="exam-meta">
                                    Ruang: {{ $roomName }}
                                </div>
                            </td>

                            <td>
                                <div class="date-main">
                                    {{ $formatDate($schedule->start_time) }}
                                </div>

                                <div class="exam-meta">
                                    {{ $formatTime($schedule->start_time) }}
                                    -
                                    {{ $formatTime($schedule->end_time) }}
                                </div>
                            </td>

                            <td>
                                <div class="participant-count">
                                    {{ $finishedStudents }}/{{ $totalStudents }}
                                </div>

                                <div class="exam-meta">
                                    Siswa selesai
                                </div>
                            </td>

                            <td>
                                <div class="activity-count">
                                    {{ number_format($activitiesCount) }}
                                </div>

                                <div class="exam-meta">
                                    Catatan aktivitas
                                </div>
                            </td>

                            <td>
                                @if($cancelled)
                                    <span class="status-badge status-cancelled">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="status-badge status-finished">
                                        Selesai
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a
                                    href="{{ route('pengawas.monitoring.show', $schedule->id) }}"
                                    class="detail-button"
                                >
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">▤</div>
                                    <h3>Belum Ada Riwayat</h3>
                                    <p>
                                        Belum ditemukan jadwal ujian
                                        yang sesuai dengan pencarian.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if($schedules->hasPages())
            <div class="pagination-wrapper">
                {{ $schedules->links() }}
            </div>
        @endif

    </div>

</div>

<style>
.history-page {
    display: flex;
    flex-direction: column;
    gap: 22px;
    color: #172033;
}

.history-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.eyebrow {
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 7px;
}

.history-header h1 {
    margin: 0;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.7px;
}

.history-header p {
    margin: 7px 0 0;
    color: #718096;
    font-size: 13px;
}

.back-button,
.detail-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    border-radius: 9px;
    transition: .2s ease;
}

.back-button {
    padding: 10px 14px;
    color: #475569;
    background: #fff;
    border: 1px solid #e2e8f0;
}

.back-button:hover {
    background: #f8fafc;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    background: #fff;
    border: 1px solid #e9edf3;
    border-radius: 14px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
}

.summary-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 21px;
    font-weight: 800;
}

.icon-blue {
    color: #2563eb;
    background: #eff6ff;
}

.icon-green {
    color: #059669;
    background: #ecfdf5;
}

.icon-red {
    color: #dc2626;
    background: #fef2f2;
}

.summary-card span {
    display: block;
    color: #64748b;
    font-size: 11px;
    font-weight: 650;
}

.summary-card strong {
    display: block;
    margin-top: 4px;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.2;
}

.summary-card small {
    display: block;
    margin-top: 4px;
    color: #94a3b8;
    font-size: 10px;
}

.filter-card,
.table-card {
    background: #fff;
    border: 1px solid #e9edf3;
    border-radius: 14px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
}

.filter-card {
    padding: 20px;
}

.filter-heading h3,
.table-heading h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 800;
}

.filter-heading p,
.table-heading p {
    margin: 5px 0 0;
    color: #94a3b8;
    font-size: 11px;
}

.filter-form {
    display: flex;
    align-items: end;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
}

.filter-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 150px;
}

.search-field {
    flex: 1;
}

.filter-field label {
    color: #475569;
    font-size: 11px;
    font-weight: 700;
}

.filter-field input {
    width: 100%;
    height: 39px;
    padding: 0 11px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    outline: none;
    color: #334155;
    background: #fff;
    font-family: inherit;
    font-size: 12px;
}

.filter-field input:focus {
    border-color: #64748b;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, .08);
}

.filter-actions {
    display: flex;
    gap: 7px;
}

.filter-button,
.reset-button {
    height: 39px;
    padding: 0 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 8px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 750;
    text-decoration: none;
    cursor: pointer;
}

.filter-button {
    color: #fff;
    background: #1e293b;
}

.filter-button:hover {
    background: #334155;
}

.reset-button {
    color: #475569;
    background: #f1f5f9;
}

.table-card {
    overflow: hidden;
}

.table-heading {
    padding: 19px 20px;
    border-bottom: 1px solid #edf0f4;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
}

thead {
    background: #f8fafc;
}

th {
    padding: 13px 15px;
    color: #64748b;
    text-align: left;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .6px;
}

td {
    padding: 15px;
    border-top: 1px solid #f0f2f5;
    vertical-align: middle;
}

tbody tr:hover {
    background: #fbfcfe;
}

.exam-name,
.class-name,
.date-main {
    color: #1e293b;
    font-size: 12px;
    font-weight: 750;
}

.exam-meta {
    margin-top: 5px;
    color: #94a3b8;
    font-size: 10px;
}

.participant-count,
.activity-count {
    color: #334155;
    font-size: 13px;
    font-weight: 800;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 750;
}

.status-finished {
    color: #047857;
    background: #ecfdf5;
}

.status-cancelled {
    color: #b91c1c;
    background: #fef2f2;
}

.detail-button {
    padding: 8px 11px;
    color: #334155;
    background: #f1f5f9;
}

.detail-button:hover {
    color: #fff;
    background: #334155;
}

.empty-state {
    padding: 55px 20px;
    text-align: center;
    white-space: normal;
}

.empty-icon {
    color: #94a3b8;
    font-size: 35px;
}

.empty-state h3 {
    margin: 10px 0 5px;
    font-size: 14px;
    font-weight: 800;
}

.empty-state p {
    margin: 0;
    color: #94a3b8;
    font-size: 11px;
}

.pagination-wrapper {
    padding: 15px 20px;
    border-top: 1px solid #edf0f4;
}

@media(max-width: 900px) {
    .summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .history-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .history-header h1 {
        font-size: 21px;
    }

    .summary-grid {
        grid-template-columns: 1fr;
    }

    .filter-form {
        align-items: stretch;
        flex-direction: column;
    }

    .filter-field {
        width: 100%;
    }

    .filter-actions {
        width: 100%;
    }

    .filter-button,
    .reset-button {
        flex: 1;
    }
}
</style>

@endsection
