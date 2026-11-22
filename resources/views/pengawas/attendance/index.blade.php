
@extends('pengawas.layouts.app')

@section('title', 'Absensi Siswa')
@section('page-title', 'Absensi Siswa')

@section('content')

@php
    use Carbon\Carbon;

    $schedules = collect($schedules ?? []);

    $selectedDate = request('date', '');

    /*
    |--------------------------------------------------------------------------
    | Membentuk tanggal dan waktu ujian
    |--------------------------------------------------------------------------
    */

    $getScheduleDateTime = function ($schedule, $field) {
        $value = $schedule->{$field} ?? null;

        if (!$value) {
            return null;
        }

        $valueString = (string) $value;

        // Jika kolom berisi datetime lengkap.
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $valueString)) {
            return Carbon::parse($valueString, 'Asia/Jakarta');
        }

        // Jika kolom hanya berisi jam.
        if (!$schedule->exam_date) {
            return null;
        }

        $examDate = Carbon::parse(
            $schedule->exam_date,
            'Asia/Jakarta'
        )->toDateString();

        return Carbon::parse(
            $examDate . ' ' . $valueString,
            'Asia/Jakarta'
        );
    };

    /*
    |--------------------------------------------------------------------------
    | Filter berdasarkan tanggal ujian
    |--------------------------------------------------------------------------
    */

    $filteredSchedules = $selectedDate
        ? $schedules->filter(function ($item) use ($selectedDate) {
            if (!$item->exam_date) {
                return false;
            }

            return Carbon::parse(
                $item->exam_date,
                'Asia/Jakarta'
            )->toDateString() === $selectedDate;
        })->values()
        : $schedules->values();

    /*
    |--------------------------------------------------------------------------
    | Status jadwal
    |--------------------------------------------------------------------------
    */

    $getScheduleStatus = function ($schedule) use ($getScheduleDateTime) {
        $status = $schedule->status ?? 'published';

        if (!in_array($status, ['cancelled', 'completed'])) {
            $now = now('Asia/Jakarta');

            $start = $getScheduleDateTime($schedule, 'start_time');
            $end = $getScheduleDateTime($schedule, 'end_time');

            if ($start && $end) {
                if ($now->between($start, $end)) {
                    $status = 'ongoing';
                } elseif ($now->lt($start)) {
                    $status = 'published';
                } else {
                    $status = 'completed';
                }
            }
        }

        return $status;
    };

    /*
    |--------------------------------------------------------------------------
    | Statistik
    |--------------------------------------------------------------------------
    */

    $totalSchedules = $filteredSchedules->count();

    $ongoingCount = $filteredSchedules->filter(
        fn ($item) => $getScheduleStatus($item) === 'ongoing'
    )->count();

    $upcomingCount = $filteredSchedules->filter(
        fn ($item) => $getScheduleStatus($item) === 'published'
    )->count();

    $completedCount = $filteredSchedules->filter(
        fn ($item) => $getScheduleStatus($item) === 'completed'
    )->count();
@endphp

<div class="attendance-page">

    {{-- HEADER --}}
    <div class="attendance-header">
        <div>
            <span class="attendance-eyebrow">PENGELOLAAN PESERTA UJIAN</span>
            <h1>Absensi Siswa</h1>
            <p>
                Kelola dan pantau kehadiran siswa berdasarkan jadwal ujian
                yang menjadi tanggung jawab pengawas.
            </p>
        </div>

        <div class="header-icon">
            <i class="fas fa-clipboard-check"></i>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="attendance-stats">

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <span>Total Jadwal</span>
                <h3>{{ $totalSchedules }}</h3>
                <small>Jadwal sesuai filter</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <span>Jadwal Berlangsung</span>
                <h3>{{ $ongoingCount }}</h3>
                <small>Ujian sedang berlangsung</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <span>Jadwal Mendatang</span>
                <h3>{{ $upcomingCount }}</h3>
                <small>Belum dimulai</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-flag-checkered"></i>
            </div>
            <div>
                <span>Jadwal Selesai</span>
                <h3>{{ $completedCount }}</h3>
                <small>Ujian telah berakhir</small>
            </div>
        </div>

    </div>

    {{-- DAFTAR JADWAL --}}
    <div class="attendance-panel">

        <div class="panel-heading">
            <div>
                <h2>Daftar Jadwal Ujian</h2>
                <p>Pilih tanggal dan jadwal untuk membuka halaman absensi peserta.</p>
            </div>

            <div class="schedule-count">
                <i class="fas fa-list-ul"></i>
                {{ $totalSchedules }} Jadwal
            </div>
        </div>

        {{-- FILTER --}}
        <form method="GET"
              action="{{ url()->current() }}"
              class="attendance-filter">

            <div class="filter-left">

                <div class="date-filter">
                    <label for="dateFilter">
                        <i class="far fa-calendar-alt"></i>
                        Tanggal Ujian
                    </label>

                    <input
                        type="date"
                        name="date"
                        id="dateFilter"
                        value="{{ $selectedDate }}"
                    >
                </div>

                <button type="submit" class="filter-button">
                    <i class="fas fa-filter"></i>
                    Terapkan
                </button>

                @if($selectedDate)
                    <a href="{{ url()->current() }}" class="reset-button">
                        <i class="fas fa-undo"></i>
                        Reset
                    </a>
                @endif

            </div>

            <div class="filter-right">

                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        id="scheduleSearch"
                        placeholder="Cari nama ujian atau kelas..."
                        autocomplete="off"
                    >
                </div>

                <select id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="ongoing">Sedang Berlangsung</option>
                    <option value="published">Akan Datang</option>
                    <option value="completed">Selesai</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>

            </div>

        </form>

        {{-- INFORMASI FILTER TANGGAL --}}
        @if($selectedDate)
            <div class="active-date-info">
                <i class="fas fa-calendar-check"></i>
                Menampilkan jadwal tanggal
                <strong>
                    {{ Carbon::parse($selectedDate)->locale('id')->translatedFormat('d F Y') }}
                </strong>
            </div>
        @endif

        {{-- TABEL --}}
        <div class="table-wrapper">
            <table class="attendance-table">

                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Nama Ujian</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody id="scheduleTableBody">

                    @forelse ($filteredSchedules as $index => $schedule)

                        @php
                            $status = $getScheduleStatus($schedule);

                            $statusLabels = [
                                'ongoing' => 'Berlangsung',
                                'published' => 'Akan Datang',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];

                            $examName = $schedule->exam->name
                                ?? $schedule->exam->title
                                ?? 'Ujian';

                            $className = $schedule->classRoom->name ?? '-';

                            $startTime = $getScheduleDateTime(
                                $schedule,
                                'start_time'
                            );

                            $endTime = $getScheduleDateTime(
                                $schedule,
                                'end_time'
                            );
                        @endphp

                        <tr
                            class="schedule-row"
                            data-search="{{ strtolower($examName . ' ' . $className) }}"
                            data-status="{{ $status }}"
                        >

                            <td class="number-cell">
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <div class="exam-name">
                                    <div class="exam-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>

                                    <div>
                                        <strong>{{ $examName }}</strong>
                                        <small>Jadwal #{{ $schedule->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="class-badge">
                                    {{ $className }}
                                </span>
                            </td>

                            <td>
                                <div class="date-info">
                                    <i class="far fa-calendar"></i>

                                    {{ $schedule->exam_date
                                        ? Carbon::parse($schedule->exam_date)->locale('id')->translatedFormat('d F Y')
                                        : '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="time-info">
                                    <i class="far fa-clock"></i>

                                    {{ $startTime ? $startTime->format('H:i') : '-' }}
                                    –
                                    {{ $endTime ? $endTime->format('H:i') : '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="status-badge status-{{ $status }}">
                                    <span class="status-dot"></span>

                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('pengawas.attendance.show', $schedule->id) }}"
                                    class="action-button"
                                >
                                    <i class="fas fa-clipboard-list"></i>
                                    Kelola Absensi
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr id="emptyScheduleRow">
                            <td colspan="7">

                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-calendar-times"></i>
                                    </div>

                                    <h3>
                                        {{ $selectedDate
                                            ? 'Tidak Ada Jadwal pada Tanggal Ini'
                                            : 'Belum Ada Jadwal Ujian' }}
                                    </h3>

                                    <p>
                                        {{ $selectedDate
                                            ? 'Tidak ditemukan jadwal ujian pada tanggal yang dipilih. Silakan pilih tanggal lainnya.'
                                            : 'Jadwal ujian akan ditampilkan di halaman ini setelah tersedia.' }}
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                    <tr id="noSearchResult" style="display: none;">
                        <td colspan="7">

                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-search"></i>
                                </div>

                                <h3>Jadwal Tidak Ditemukan</h3>
                                <p>Coba gunakan kata kunci atau status lainnya.</p>
                            </div>

                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

        <div class="panel-footer">
            <span>
                <i class="fas fa-info-circle"></i>
                Pilih tombol Kelola Absensi untuk melihat daftar siswa.
            </span>
        </div>

    </div>

</div>

<style>
.attendance-page {
    width: 100%;
    color: #172033;
}

.attendance-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 26px;
}

.attendance-eyebrow {
    display: inline-block;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 8px;
}

.attendance-header h1 {
    margin: 0;
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -.7px;
    color: #172033;
}

.attendance-header p {
    margin: 7px 0 0;
    color: #7b8798;
    font-size: 13px;
}

.header-icon {
    width: 58px;
    height: 58px;
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eef2ff;
    color: #4f46e5;
    font-size: 23px;
    flex-shrink: 0;
}

.attendance-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 23px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 15px;
    padding: 19px;
    min-width: 0;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
}

.stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 13px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 17px;
    flex-shrink: 0;
}

.stat-icon.blue { background: #eff6ff; color: #2563eb; }
.stat-icon.green { background: #ecfdf5; color: #059669; }
.stat-icon.orange { background: #fff7ed; color: #ea580c; }
.stat-icon.purple { background: #f5f3ff; color: #7c3aed; }

.stat-card span {
    color: #718096;
    font-size: 11px;
    font-weight: 600;
}

.stat-card h3 {
    color: #172033;
    font-size: 23px;
    font-weight: 800;
    margin: 3px 0;
}

.stat-card small {
    color: #9aa4b2;
    font-size: 10px;
}

.attendance-panel {
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
}

.panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 22px 23px;
    border-bottom: 1px solid #f0f2f6;
}

.panel-heading h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #172033;
}

.panel-heading p {
    margin: 5px 0 0;
    font-size: 12px;
    color: #8792a2;
}

.schedule-count {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #edf0f5;
    padding: 8px 12px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.attendance-filter {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    padding: 17px 23px;
    flex-wrap: wrap;
}

.filter-left,
.filter-right {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    flex-wrap: wrap;
}

.date-filter {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.date-filter label {
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
}

.date-filter label i {
    margin-right: 5px;
}

.date-filter input {
    height: 40px;
    min-width: 165px;
    border: 1px solid #e8ecf2;
    border-radius: 9px;
    padding: 0 11px;
    color: #475569;
    font-size: 12px;
    outline: none;
}

.date-filter input:focus,
.search-box:focus-within,
.attendance-filter select:focus {
    border-color: #818cf8;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, .08);
}

.filter-button,
.reset-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 40px;
    padding: 0 13px;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.filter-button {
    border: 0;
    background: #4f46e5;
    color: #fff;
}

.filter-button:hover {
    background: #4338ca;
}

.reset-button {
    border: 1px solid #e8ecf2;
    background: #fff;
    color: #64748b;
}

.reset-button:hover {
    background: #f8fafc;
    color: #334155;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 270px;
    max-width: 100%;
    border: 1px solid #e8ecf2;
    background: #fff;
    border-radius: 9px;
    padding: 0 13px;
}

.search-box i {
    color: #9aa4b2;
    font-size: 13px;
}

.search-box input {
    width: 100%;
    height: 39px;
    border: 0;
    outline: none;
    background: transparent;
    color: #334155;
    font-size: 12px;
}

.attendance-filter select {
    height: 40px;
    min-width: 160px;
    border: 1px solid #e8ecf2;
    border-radius: 9px;
    padding: 0 12px;
    background: #fff;
    color: #475569;
    font-size: 12px;
    outline: none;
}

.active-date-info {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0 23px 15px;
    padding: 10px 12px;
    border-radius: 8px;
    background: #eff6ff;
    color: #475569;
    font-size: 11px;
}

.active-date-info i {
    color: #2563eb;
}

.active-date-info strong {
    color: #1d4ed8;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.attendance-table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
}

.attendance-table thead {
    background: #f8fafc;
}

.attendance-table th {
    padding: 13px 15px;
    color: #8792a2;
    font-size: 10px;
    font-weight: 800;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .5px;
    border-top: 1px solid #f0f2f6;
    border-bottom: 1px solid #f0f2f6;
}

.attendance-table td {
    padding: 15px;
    border-bottom: 1px solid #f1f3f7;
    font-size: 12px;
    color: #526074;
}

.attendance-table tbody tr:last-child td {
    border-bottom: none;
}

.attendance-table tbody tr:hover:not(:last-child) {
    background: #fafbff;
}

.number-cell {
    color: #a0a9b7 !important;
    font-weight: 700;
}

.exam-name {
    display: flex;
    align-items: center;
    gap: 10px;
}

.exam-icon {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    background: #eef2ff;
    color: #4f46e5;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.exam-name strong {
    display: block;
    color: #253047;
    font-size: 12px;
    font-weight: 700;
}

.exam-name small {
    display: block;
    color: #9aa4b2;
    margin-top: 3px;
    font-size: 10px;
}

.class-badge {
    display: inline-block;
    background: #f1f5f9;
    color: #475569;
    padding: 6px 10px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
}

.date-info,
.time-info {
    display: flex;
    align-items: center;
    gap: 7px;
}

.date-info i,
.time-info i {
    color: #94a3b8;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status-ongoing { background: #ecfdf5; color: #059669; }
.status-published { background: #eff6ff; color: #2563eb; }
.status-completed { background: #f1f5f9; color: #64748b; }
.status-cancelled { background: #fef2f2; color: #dc2626; }

.action-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 11px;
    background: #4f46e5;
    color: #fff !important;
    border-radius: 8px;
    text-decoration: none !important;
    font-size: 10px;
    font-weight: 700;
    transition: .2s ease;
}

.action-button:hover {
    background: #4338ca;
    transform: translateY(-1px);
}

.empty-state {
    text-align: center;
    padding: 48px 20px;
    white-space: normal;
}

.empty-icon {
    width: 55px;
    height: 55px;
    border-radius: 16px;
    background: #f1f5f9;
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 13px;
    font-size: 21px;
}

.empty-state h3 {
    color: #334155;
    font-size: 14px;
    margin: 0 0 6px;
}

.empty-state p {
    color: #94a3b8;
    font-size: 11px;
    margin: 0;
}

.panel-footer {
    border-top: 1px solid #f0f2f6;
    padding: 13px 22px;
    color: #94a3b8;
    font-size: 10px;
}

.panel-footer i {
    margin-right: 5px;
}

@media (max-width: 1100px) {
    .attendance-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .attendance-filter {
        align-items: stretch;
    }

    .filter-left,
    .filter-right {
        width: 100%;
    }
}

@media (max-width: 650px) {
    .attendance-header h1 {
        font-size: 22px;
    }

    .attendance-header p {
        font-size: 11px;
        line-height: 1.6;
    }

    .header-icon {
        width: 46px;
        height: 46px;
        font-size: 18px;
    }

    .attendance-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .stat-card {
        padding: 13px 10px;
        gap: 9px;
    }

    .stat-icon {
        width: 34px;
        height: 34px;
        font-size: 14px;
    }

    .stat-card h3 {
        font-size: 19px;
    }

    .stat-card span {
        font-size: 10px;
    }

    .stat-card small {
        font-size: 9px;
    }

    .panel-heading {
        padding: 17px 14px;
        align-items: flex-start;
    }

    .panel-heading h2 {
        font-size: 14px;
    }

    .panel-heading p {
        font-size: 10px;
        line-height: 1.5;
    }

    .schedule-count {
        font-size: 9px;
        padding: 7px 8px;
    }

    .attendance-filter {
        flex-direction: column;
        padding: 13px;
    }

    .filter-left,
    .filter-right {
        display: grid;
        grid-template-columns: 1fr 1fr;
        width: 100%;
        gap: 9px;
    }

    .date-filter {
        grid-column: 1 / -1;
    }

    .date-filter input,
    .search-box,
    .attendance-filter select {
        width: 100%;
        min-width: 0;
    }

    .search-box {
        grid-column: 1 / -1;
    }

    .filter-button,
    .reset-button {
        width: 100%;
    }

    .attendance-table {
        min-width: 850px;
    }

    .active-date-info {
        margin: 0 13px 13px;
        flex-wrap: wrap;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('scheduleSearch');
    const statusFilter = document.getElementById('statusFilter');
    const rows = document.querySelectorAll('.schedule-row');
    const noResult = document.getElementById('noSearchResult');

    if (!searchInput || !statusFilter) {
        return;
    }

    function filterSchedules() {
        const keyword = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        let visibleCount = 0;

        rows.forEach(function (row) {
            const searchText = row.dataset.search || '';
            const status = row.dataset.status || '';

            const matchSearch = searchText.includes(keyword);

            const matchStatus = selectedStatus === ''
                || status === selectedStatus;

            const visible = matchSearch && matchStatus;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        if (noResult) {
            noResult.style.display =
                rows.length > 0 && visibleCount === 0 ? '' : 'none';
        }
    }

    searchInput.addEventListener('input', filterSchedules);
    statusFilter.addEventListener('change', filterSchedules);
});
</script>

@endsection