
@extends('pengawas.layouts.app')

@section('title', 'Riwayat Pengawasan')
@section('page-title', 'Riwayat Pengawasan')

@section('content')

@php
    use Carbon\Carbon;

    $schedules = $schedules ?? collect();
    $summary = $summary ?? [];

    $formatDate = function ($date) {
        if (!$date) {
            return '-';
        }

        try {
            return Carbon::parse($date, 'Asia/Jakarta')
                ->locale('id')
                ->translatedFormat('d F Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $formatTime = function ($time) {
        if (!$time) {
            return '-';
        }

        try {
            return Carbon::parse($time, 'Asia/Jakarta')->format('H:i');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $totalHistory = (int) ($summary['total'] ?? 0);
    $totalFinished = (int) ($summary['finished'] ?? 0);
    $totalCancelled = (int) ($summary['cancelled'] ?? 0);

    $dateFrom = request('date_from');
    $dateTo = request('date_to');
@endphp

<div class="history-page">

    {{-- HEADER --}}
    <div class="history-header">
        <div class="header-content">
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                PUSAT PENGAWASAN
            </div>

            <h1>Riwayat Pengawasan</h1>

            <p>
                Lihat kembali jadwal ujian yang telah selesai atau dibatalkan,
                termasuk jumlah peserta dan aktivitas selama pengawasan.
            </p>
        </div>

        <a href="{{ route('pengawas.dashboard') }}" class="back-button">
            <span class="back-icon">←</span>
            <span>Dashboard</span>
        </a>
    </div>

    {{-- SUMMARY --}}
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon icon-blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                    <path d="M8 8h8M8 12h8M8 16h5"/>
                </svg>
            </div>

            <div class="summary-info">
                <span>Total Riwayat</span>
                <strong>{{ number_format($totalHistory) }}</strong>
                <small>Seluruh jadwal dalam riwayat</small>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 2.5 2.5L16 9"/>
                </svg>
            </div>

            <div class="summary-info">
                <span>Ujian Selesai</span>
                <strong>{{ number_format($totalFinished) }}</strong>
                <small>Jadwal yang telah diselesaikan</small>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon icon-red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m9 9 6 6m0-6-6 6"/>
                </svg>
            </div>

            <div class="summary-info">
                <span>Dibatalkan</span>
                <strong>{{ number_format($totalCancelled) }}</strong>
                <small>Jadwal yang dibatalkan</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="filter-card">

        <div class="section-heading">
            <div class="section-heading-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 5h16M7 12h10m-7 7h4"/>
                </svg>
            </div>

            <div>
                <h3>Filter Riwayat</h3>
                <p>Atur pencarian berdasarkan nama ujian, kelas, dan rentang tanggal.</p>
            </div>
        </div>

        <form method="GET"
              action="{{ route('pengawas.history.index') }}"
              class="filter-form">

            {{-- PENCARIAN --}}
            <div class="filter-field search-field">
                <label for="search">Pencarian</label>

                <div class="input-wrapper">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama ujian atau kelas..."
                    >
                </div>
            </div>

            {{-- TANGGAL MULAI --}}
            <div class="filter-field date-field">
                <label for="date_from">Dari tanggal</label>

                <div class="date-input-wrapper">
                    <input
                        type="date"
                        id="date_from"
                        name="date_from"
                        value="{{ $dateFrom }}"
                    >
                </div>
            </div>

            {{-- TANGGAL SELESAI --}}
            <div class="filter-field date-field">
                <label for="date_to">Sampai tanggal</label>

                <div class="date-input-wrapper">
                    <input
                        type="date"
                        id="date_to"
                        name="date_to"
                        value="{{ $dateTo }}"
                    >
                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="filter-actions">
                <button type="submit" class="filter-button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>
                    Terapkan
                </button>

                <a href="{{ route('pengawas.history.index') }}" class="reset-button">
                    Reset
                </a>
            </div>

        </form>

        @if($dateFrom || $dateTo)
            <div class="active-filter">
                <span class="active-filter-dot"></span>
                Periode:
                <strong>{{ $dateFrom ? $formatDate($dateFrom) : 'Awal' }}</strong>
                sampai
                <strong>{{ $dateTo ? $formatDate($dateTo) : 'Akhir' }}</strong>
            </div>
        @endif

    </div>

    {{-- TABLE --}}
    <div class="table-card">

        <div class="table-heading">
            <div>
                <h3>Daftar Riwayat Ujian</h3>
                <p>Rekap pelaksanaan ujian yang tercatat dalam sistem.</p>
            </div>

            <div class="result-counter">
                <span class="counter-dot"></span>
                {{ $schedules->count() }} data ditampilkan
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>UJIAN</th>
                        <th>KELAS / RUANG</th>
                        <th>TANGGAL & WAKTU</th>
                        <th>PESERTA</th>
                        <th>AKTIVITAS</th>
                        <th>STATUS</th>
                        <th>DETAIL</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $schedule)

                        @php
                            $cancelled = $schedule->status === 'cancelled';

                            $totalStudents = (int) ($schedule->total_students_count ?? 0);
                            $finishedStudents = (int) ($schedule->finished_students_count ?? 0);
                            $activitiesCount = (int) ($schedule->activities_count ?? 0);

                            $examName = $schedule->exam->name
                                ?? $schedule->exam->title
                                ?? 'Ujian';

                            $className = $schedule->classRoom->name ?? '-';
                            $roomName = $schedule->examRoom->name ?? '-';

                            $examDate = $schedule->exam_date
                                ?? $schedule->start_time
                                ?? null;

                            $completionPercentage = $totalStudents > 0
                                ? min(100, round(($finishedStudents / $totalStudents) * 100))
                                : 0;
                        @endphp

                        <tr>
                            <td>
                                <div class="exam-cell">
                                    <div class="exam-avatar">
                                        {{ strtoupper(substr($examName, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="exam-name">{{ $examName }}</div>
                                        <div class="exam-meta">Jadwal #{{ $schedule->id }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="class-name">{{ $className }}</div>

                                <div class="exam-meta room-meta">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 21V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v16"/>
                                        <path d="M3 21h18M9 21v-5h6v5M8 8h2m4 0h2m-8 4h2m4 0h2"/>
                                    </svg>
                                    {{ $roomName }}
                                </div>
                            </td>

                            <td>
                                <div class="date-main">{{ $formatDate($examDate) }}</div>

                                <div class="exam-meta time-meta">
                                    {{ $formatTime($schedule->start_time) }}
                                    <span>—</span>
                                    {{ $formatTime($schedule->end_time) }}
                                </div>
                            </td>

                            <td>
                                <div class="participant-count">
                                    {{ number_format($finishedStudents) }}
                                    <span>/ {{ number_format($totalStudents) }}</span>
                                </div>

                                <div class="exam-meta">Peserta selesai</div>

                                @if($totalStudents > 0)
                                    <div class="participant-progress">
                                        <div
                                            class="participant-progress-fill"
                                            data-progress="{{ $completionPercentage }}"
                                        ></div>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="activity-count">{{ number_format($activitiesCount) }}</div>
                                <div class="exam-meta">Catatan aktivitas</div>
                            </td>

                            <td>
                                @if($cancelled)
                                    <span class="status-badge status-cancelled">
                                        <span></span>Dibatalkan
                                    </span>
                                @else
                                    <span class="status-badge status-finished">
                                        <span></span>Selesai
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a
                                    href="{{ route('pengawas.monitoring.show', $schedule->id) }}"
                                    class="detail-button"
                                    title="Lihat detail pengawasan"
                                >
                                    Detail
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14m-6-6 6 6-6 6"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <rect x="4" y="3" width="16" height="18" rx="2"/>
                                            <path d="M8 8h8M8 12h8M8 16h4"/>
                                        </svg>
                                    </div>

                                    <h3>Belum Ada Riwayat</h3>

                                    <p>
                                        Tidak ditemukan jadwal ujian yang sesuai
                                        dengan filter pencarian.
                                    </p>

                                    @if(request()->hasAny(['search', 'date_from', 'date_to']))
                                        <a href="{{ route('pengawas.history.index') }}" class="empty-reset">
                                            Hapus filter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($schedules, 'hasPages') && $schedules->hasPages())
            <div class="pagination-wrapper">
                {{ $schedules->links() }}
            </div>
        @endif

        <div class="table-footer">
            <div>Data riwayat pengawasan SIPENA</div>

            <div>
                Total:
                <strong>
                    {{ number_format(method_exists($schedules, 'total') ? $schedules->total() : $schedules->count()) }}
                </strong>
                jadwal
            </div>
        </div>

    </div>

    {{-- INFORMATION --}}
    <div class="history-note">
        <div class="note-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5m0-8h.01"/>
            </svg>
        </div>

        <div>
            <strong>Informasi riwayat</strong>
            <p>
                Riwayat ini menampilkan rekap jadwal ujian. Untuk melihat catatan
                kejadian, kendala, atau tindakan selama pengawasan, buka detail
                monitoring pada jadwal yang bersangkutan.
            </p>
        </div>
    </div>

</div>

<style>
/* =====================================================
   BASE
===================================================== */

.history-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
    color: #172033;
}

.history-page *,
.history-page *::before,
.history-page *::after {
    box-sizing: border-box;
}

/* =====================================================
   HEADER
===================================================== */

.history-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.eyebrow-dot,
.counter-dot {
    width: 7px;
    height: 7px;
    flex: 0 0 7px;
    border-radius: 50%;
    background: #64748b;
}

.history-header h1 {
    margin: 0;
    color: #172033;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.7px;
}

.history-header p {
    max-width: 620px;
    margin: 7px 0 0;
    color: #718096;
    font-size: 12px;
    line-height: 1.7;
}

.back-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    flex-shrink: 0;
    padding: 10px 14px;
    color: #475569;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    text-decoration: none;
    font-size: 11px;
    font-weight: 750;
    transition: .2s ease;
}

.back-button:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

.back-icon {
    font-size: 17px;
    line-height: 1;
}

/* =====================================================
   SUMMARY
===================================================== */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    padding: 19px;
    background: #fff;
    border: 1px solid #e9edf3;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
}

.summary-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
}

.summary-icon svg {
    display: block;
    width: 21px;
    height: 21px;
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

.summary-info {
    min-width: 0;
}

.summary-info span {
    display: block;
    color: #64748b;
    font-size: 11px;
    font-weight: 650;
}

.summary-info strong {
    display: block;
    margin-top: 4px;
    color: #172033;
    font-size: 24px;
    font-weight: 800;
    line-height: 1.2;
}

.summary-info small {
    display: block;
    margin-top: 4px;
    color: #94a3b8;
    font-size: 10px;
}

/* =====================================================
   FILTER CARD
===================================================== */

.filter-card,
.table-card {
    background: #fff;
    border: 1px solid #e9edf3;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
}

.filter-card {
    padding: 20px;
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 11px;
}

.section-heading-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #475569;
    background: #f1f5f9;
    border-radius: 10px;
}

.section-heading-icon svg {
    display: block;
    width: 19px;
    height: 19px;
}

.section-heading h3,
.table-heading h3 {
    margin: 0;
    color: #1e293b;
    font-size: 14px;
    font-weight: 800;
}

.section-heading p,
.table-heading p {
    margin: 5px 0 0;
    color: #94a3b8;
    font-size: 10px;
    line-height: 1.5;
}

/* =====================================================
   FILTER FORM - GRID LAYOUT
===================================================== */

.filter-form {
    display: grid;
    grid-template-columns: minmax(220px, 1fr) minmax(150px, 190px) minmax(150px, 190px) auto;
    align-items: end;
    gap: 12px;
    margin-top: 22px;
}

.filter-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
}

.filter-field label {
    display: block;
    color: #475569;
    font-size: 10px;
    font-weight: 750;
}

.filter-field input {
    display: block;
    width: 100%;
    max-width: 100%;
    height: 42px;
    min-width: 0;
    padding: 0 12px;
    color: #334155;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    font-size: 12px;
    font-weight: 400;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.filter-field input::placeholder {
    color: #94a3b8;
    opacity: 1;
}

.filter-field input:focus {
    border-color: #64748b;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, .08);
}

/* SEARCH */

.input-wrapper {
    position: relative;
    width: 100%;
    min-width: 0;
}

.input-wrapper > svg {
    position: absolute;
    top: 50%;
    left: 12px;
    display: block;
    width: 16px;
    height: 16px;
    color: #94a3b8;
    transform: translateY(-50%);
    pointer-events: none;
}

.input-wrapper input {
    padding-left: 37px;
}

/* DATE INPUT - FIX IKON KALENDER */

.date-input-wrapper {
    position: relative;
    display: block;
    width: 100%;
    min-width: 0;
}

.date-input-wrapper input[type="date"] {
    display: block;
    width: 100%;
    height: 42px;
    min-width: 0;
    padding: 0 10px;
    color: #334155;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 400;
    line-height: normal;
    cursor: pointer;
    appearance: auto;
    -webkit-appearance: auto;
}

.date-input-wrapper input[type="date"]:focus {
    border-color: #64748b;
    outline: none;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, .08);
}

/* Ukuran ikon kalender Chrome / Edge */
.date-input-wrapper input[type="date"]::-webkit-calendar-picker-indicator {
    display: block;
    width: 15px;
    height: 15px;
    margin: 0;
    padding: 0;
    cursor: pointer;
    opacity: .7;
}

.date-input-wrapper input[type="date"]::-webkit-datetime-edit {
    padding: 0;
}

.date-input-wrapper input[type="date"]::-webkit-datetime-edit-fields-wrapper {
    padding: 0;
}

/* FILTER BUTTONS */

.filter-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: max-content;
}

.filter-button,
.reset-button {
    height: 42px;
    padding: 0 15px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border: none;
    border-radius: 8px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s ease;
}

.filter-button {
    color: #fff;
    background: #1e293b;
}

.filter-button svg {
    display: block;
    width: 15px;
    height: 15px;
}

.filter-button:hover {
    background: #334155;
}

.reset-button {
    color: #475569;
    background: #f1f5f9;
}

.reset-button:hover {
    background: #e2e8f0;
}

/* ACTIVE FILTER */

.active-filter {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 15px;
    padding: 10px 12px;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #edf0f4;
    border-radius: 8px;
    font-size: 10px;
}

.active-filter strong {
    color: #334155;
}

.active-filter-dot {
    width: 7px;
    height: 7px;
    margin-right: 3px;
    border-radius: 50%;
    background: #64748b;
}

/* =====================================================
   TABLE
===================================================== */

.table-card {
    overflow: hidden;
}

.table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 18px 20px;
    border-bottom: 1px solid #edf0f4;
}

.result-counter {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 10px;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #edf0f4;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.counter-dot {
    background: #94a3b8;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.history-page table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
    white-space: nowrap;
}

.history-page thead {
    background: #f8fafc;
}

.history-page th {
    padding: 13px 15px;
    color: #64748b;
    text-align: left;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .55px;
}

.history-page td {
    padding: 14px 15px;
    border-top: 1px solid #f0f2f5;
    vertical-align: middle;
}

.history-page tbody tr {
    transition: background .15s ease;
}

.history-page tbody tr:hover {
    background: #fbfcfe;
}

.exam-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.exam-avatar {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #475569;
    background: #f1f5f9;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 800;
}

.exam-name,
.class-name,
.date-main {
    color: #1e293b;
    font-size: 11px;
    font-weight: 750;
}

.exam-meta {
    margin-top: 5px;
    color: #94a3b8;
    font-size: 10px;
}

.room-meta,
.time-meta {
    display: flex;
    align-items: center;
    gap: 5px;
}

.room-meta svg {
    display: block;
    width: 12px;
    height: 12px;
    flex-shrink: 0;
}

.time-meta span {
    color: #cbd5e1;
}

.participant-count,
.activity-count {
    color: #334155;
    font-size: 13px;
    font-weight: 800;
}

.participant-count span {
    color: #94a3b8;
    font-size: 11px;
    font-weight: 600;
}

.participant-progress {
    width: 75px;
    height: 4px;
    margin-top: 7px;
    overflow: hidden;
    background: #e2e8f0;
    border-radius: 5px;
}

.participant-progress-fill {
    width: 0;
    height: 100%;
    background: #10b981;
    border-radius: inherit;
    transition: width .4s ease;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 750;
}

.status-badge > span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.status-finished {
    color: #047857;
    background: #ecfdf5;
}

.status-finished > span {
    background: #10b981;
}

.status-cancelled {
    color: #b91c1c;
    background: #fef2f2;
}

.status-cancelled > span {
    background: #ef4444;
}

.detail-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 8px 10px;
    color: #334155;
    background: #f1f5f9;
    border-radius: 7px;
    text-decoration: none;
    font-size: 10px;
    font-weight: 750;
    transition: .2s ease;
}

.detail-button:hover {
    color: #fff;
    background: #334155;
}

.detail-button svg {
    display: block;
    width: 13px;
    height: 13px;
}

/* EMPTY STATE */

.empty-state {
    padding: 55px 20px;
    text-align: center;
    white-space: normal;
}

.empty-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    color: #94a3b8;
    background: #f1f5f9;
    border-radius: 14px;
}

.empty-icon svg {
    display: block;
    width: 24px;
    height: 24px;
}

.empty-state h3 {
    margin: 0 0 6px;
    color: #334155;
    font-size: 13px;
    font-weight: 800;
}

.empty-state p {
    margin: 0;
    color: #94a3b8;
    font-size: 11px;
}

.empty-reset {
    display: inline-block;
    margin-top: 13px;
    color: #334155;
    font-size: 11px;
    font-weight: 750;
    text-decoration: none;
}

/* PAGINATION */

.pagination-wrapper {
    padding: 15px 20px;
    border-top: 1px solid #edf0f4;
}

.table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 20px;
    color: #94a3b8;
    background: #fafbfc;
    border-top: 1px solid #edf0f4;
    font-size: 10px;
}

.table-footer strong {
    color: #475569;
}

/* =====================================================
   INFORMATION
===================================================== */

.history-note {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 14px 16px;
    background: #f8fafc;
    border: 1px solid #e9edf3;
    border-radius: 11px;
}

.note-icon {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #64748b;
    background: #e2e8f0;
    border-radius: 8px;
}

.note-icon svg {
    display: block;
    width: 16px;
    height: 16px;
}

.history-note strong {
    display: block;
    color: #475569;
    font-size: 10px;
    font-weight: 800;
}

.history-note p {
    margin: 4px 0 0;
    color: #8491a4;
    font-size: 10px;
    line-height: 1.7;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1100px) {
    .filter-form {
        grid-template-columns: minmax(220px, 1fr) minmax(140px, 1fr);
    }

    .search-field {
        grid-column: 1 / -1;
    }

    .filter-actions {
        justify-content: flex-start;
    }
}

@media (max-width: 900px) {
    .summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .history-page {
        gap: 15px;
    }

    .history-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .history-header h1 {
        font-size: 21px;
    }

    .back-button {
        align-self: flex-start;
    }

    .summary-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .summary-card {
        padding: 15px;
    }

    .filter-card {
        padding: 16px;
    }

    .filter-form {
        grid-template-columns: minmax(0, 1fr);
        gap: 13px;
    }

    .search-field {
        grid-column: auto;
    }

    .filter-field {
        width: 100%;
        min-width: 0;
    }

    .filter-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 100%;
    }

    .filter-button,
    .reset-button {
        width: 100%;
    }

    .table-heading {
        align-items: flex-start;
        flex-direction: column;
        padding: 16px;
    }

    .table-footer {
        align-items: flex-start;
        flex-direction: column;
        padding: 12px 16px;
    }

    .history-note {
        padding: 12px;
    }
}

@media (max-width: 380px) {
    .summary-card {
        gap: 11px;
        padding: 13px;
    }

    .summary-info strong {
        font-size: 21px;
    }

    .filter-card {
        padding: 13px;
    }

    .section-heading p {
        max-width: 230px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.participant-progress-fill').forEach(function (bar) {
        const progress = Number(bar.dataset.progress || 0);
        const safeProgress = Math.min(100, Math.max(0, progress));

        bar.style.width = safeProgress + '%';
    });
});
</script>

@endsection
