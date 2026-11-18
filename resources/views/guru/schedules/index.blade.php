
@extends('layouts.app')

@section('title', 'Jadwal Ujian')
@section('page-title', 'Jadwal Ujian')

@section('content')

<style>
    .schedule-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .schedule-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .schedule-header h2 {
        margin: 0 0 5px;
        font-size: 23px;
        color: #172033;
    }

    .schedule-header p {
        margin: 0;
        color: #778196;
        font-size: 14px;
    }

    .schedule-create-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: #2453b8;
        color: #fff;
        border: 1px solid #2453b8;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
        box-shadow: 0 3px 8px rgba(36, 83, 184, .15);
    }

    .schedule-create-btn:hover {
        background: #19449f;
        border-color: #19449f;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(36, 83, 184, .2);
    }

    .schedule-create-btn svg {
        width: 17px;
        height: 17px;
    }

    /* MENU NAVIGASI JADWAL */
    .schedule-navigation {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .schedule-nav-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px 18px;
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        color: #344054;
        text-decoration: none;
        transition: .2s ease;
    }

    .schedule-nav-item:hover {
        border-color: #2453b8;
        background: #f8faff;
        color: #2453b8;
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(36, 83, 184, .07);
    }

    .schedule-nav-item.active {
        border-color: #2453b8;
        background: #eff5ff;
        color: #2453b8;
    }

    .schedule-nav-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #eaf1ff;
        color: #2453b8;
    }

    .schedule-nav-icon.manual {
        background: #e8f8ef;
        color: #187345;
    }

    .schedule-nav-icon svg {
        width: 21px;
        height: 21px;
    }

    .schedule-nav-content {
        flex: 1;
        min-width: 0;
    }

    .schedule-nav-content strong {
        display: block;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .schedule-nav-content span {
        display: block;
        font-size: 12px;
        color: #8791a3;
    }

    .schedule-nav-count {
        padding: 5px 10px;
        background: #eaf1ff;
        color: #2453b8;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .schedule-nav-count.manual {
        background: #e8f8ef;
        color: #187345;
    }

    .schedule-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        overflow: hidden;
        scroll-margin-top: 24px;
    }

    .schedule-card-header {
        padding: 19px 21px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .schedule-card-header h3 {
        margin: 0;
        font-size: 16px;
        color: #172033;
    }

    .schedule-card-header p {
        margin: 5px 0 0;
        color: #8791a3;
        font-size: 12px;
    }

    .schedule-count {
        padding: 6px 11px;
        background: #eaf1ff;
        color: #2453b8;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .schedule-count.manual {
        background: #e8f8ef;
        color: #187345;
    }

    .schedule-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .schedule-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .schedule-table th {
        padding: 14px 16px;
        background: #f8f9fc;
        color: #778196;
        font-size: 11px;
        text-align: left;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .schedule-table td {
        padding: 15px 16px;
        border-top: 1px solid #edf0f4;
        color: #465168;
        font-size: 13px;
        vertical-align: middle;
    }

    .schedule-main {
        color: #172033;
        font-weight: 650;
        margin-bottom: 4px;
    }

    .schedule-sub {
        color: #8791a3;
        font-size: 12px;
    }

    .schedule-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-imported {
        color: #6941c6;
        background: #f2edff;
    }

    .status-ready {
        color: #187345;
        background: #e8f8ef;
    }

    .status-pending {
        color: #a45b08;
        background: #fff4df;
    }

    .status-ongoing {
        color: #175cd3;
        background: #eff8ff;
    }

    .status-finished {
        color: #475467;
        background: #f2f4f7;
    }

    .status-cancelled {
        color: #b42318;
        background: #fff0f0;
    }

    .schedule-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .schedule-action {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 7px 10px;
        border: 0;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s ease;
    }

    .schedule-action:hover {
        filter: brightness(.96);
        transform: translateY(-1px);
    }

    .action-detail {
        background: #f2edff;
        color: #6941c6;
    }

    .action-edit {
        background: #eaf1ff;
        color: #2453b8;
    }

    .action-token {
        background: #e8f8ef;
        color: #187345;
    }

    .action-delete {
        background: #fff0f0;
        color: #b42318;
    }

    .schedule-delete-form {
        display: inline;
    }

    .schedule-empty {
        padding: 45px 20px;
        text-align: center;
        color: #8791a3;
    }

    .schedule-empty strong {
        display: block;
        margin-bottom: 7px;
        color: #344054;
        font-size: 15px;
    }

    .schedule-alert {
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
    }

    .schedule-alert.success {
        background: #e8f8ef;
        color: #187345;
    }

    .schedule-alert.error {
        background: #fff0f0;
        color: #b42318;
    }

    .schedule-info {
        padding: 13px 17px;
        background: #f8f9fc;
        border-top: 1px solid #edf0f4;
        color: #778196;
        font-size: 12px;
        line-height: 1.6;
    }

    @media(max-width: 768px) {
        .schedule-header {
            align-items: flex-start;
        }

        .schedule-header h2 {
            font-size: 20px;
        }

        .schedule-create-btn {
            width: 100%;
        }

        .schedule-card {
            border-radius: 10px;
        }

        .schedule-card-header {
            padding: 16px;
        }

        .schedule-navigation {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .schedule-nav-item {
            padding: 13px;
        }
    }
</style>

<div class="schedule-page">

    {{-- HEADER --}}
    <div class="schedule-header">
        <div>
            <h2>Jadwal Ujian Sekolah</h2>
            <p>
                Kelola jadwal ujian resmi sesuai mata pelajaran yang Anda ampu.
            </p>
        </div>

        <a
            href="{{ route('guru.schedules.create') }}"
            class="schedule-create-btn"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 5v14m7-7H5"
                />
            </svg>
            Buat Jadwal
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="schedule-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="schedule-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="schedule-alert error">
            <strong>Terjadi kesalahan:</strong>

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- MENU NAVIGASI JADWAL --}}
    <div class="schedule-navigation">

        <a href="#jadwal-manual" class="schedule-nav-item">
            <div class="schedule-nav-icon manual">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7h8M8 12h8M8 17h5M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                </svg>
            </div>

            <div class="schedule-nav-content">
                <strong>Jadwal Manual</strong>
                <span>Jadwal yang dibuat langsung oleh Guru</span>
            </div>

            <span class="schedule-nav-count manual">
                {{ $manualSchedules->count() }}
            </span>
        </a>

        <a href="#jadwal-impor" class="schedule-nav-item">
            <div class="schedule-nav-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 16V4m0 0L7 9m5-5 5 5M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/>
                </svg>
            </div>

            <div class="schedule-nav-content">
                <strong>Jadwal Impor</strong>
                <span>Jadwal resmi dari data sekolah</span>
            </div>

            <span class="schedule-nav-count">
                {{ $importedSchedules->count() }}
            </span>
        </a>

    </div>

    {{-- ================================================= --}}
    {{-- JADWAL MANUAL --}}
    {{-- ================================================= --}}

    <div class="schedule-card" id="jadwal-manual">

        <div class="schedule-card-header">
            <div>
                <h3>Jadwal Manual</h3>
                <p>
                    Jadwal yang dibuat langsung oleh Guru melalui tombol Buat Jadwal.
                </p>
            </div>

            <span class="schedule-count manual">
                {{ $manualSchedules->count() }} Jadwal
            </span>
        </div>

        <div class="schedule-table-wrapper">

            @if($manualSchedules->count())

                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Paket / Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Hari / Tanggal</th>
                            <th>Waktu</th>
                            <th>Token</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($manualSchedules as $index => $schedule)

                            @php
                                $dayNames = [
                                    'Sunday' => 'Minggu',
                                    'Monday' => 'Senin',
                                    'Tuesday' => 'Selasa',
                                    'Wednesday' => 'Rabu',
                                    'Thursday' => 'Kamis',
                                    'Friday' => 'Jumat',
                                    'Saturday' => 'Sabtu',
                                ];

                                $dayName = $dayNames[
                                    \Carbon\Carbon::parse($schedule->exam_date)->format('l')
                                ] ?? '-';

                                $status = $schedule->status;

                                $statusClass = match($status) {
                                    'ongoing' => 'status-ongoing',
                                    'finished' => 'status-finished',
                                    'cancelled' => 'status-cancelled',
                                    default => 'status-imported',
                                };

                                $statusLabel = match($status) {
                                    'ongoing' => 'Berlangsung',
                                    'finished' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                    default => 'Terjadwal',
                                };
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="schedule-main">
                                        {{ $schedule->exam->subject->name ?? $schedule->exam->title ?? 'Mata pelajaran tidak tersedia' }}
                                    </div>

                                    <div class="schedule-sub">
                                        {{ $schedule->exam->title ?? 'Paket ujian' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="schedule-main">
                                        {{ $schedule->classRoom->name ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="schedule-main">
                                        {{ $dayName }}
                                    </div>

                                    <div class="schedule-sub">
                                        {{ \Carbon\Carbon::parse($schedule->exam_date)->format('d/m/Y') }}
                                    </div>
                                </td>

                                <td>
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>

                                <td>
                                    @if($schedule->token_required && $schedule->token)
                                        <span class="schedule-status status-ready">
                                            Token tersedia
                                        </span>
                                    @elseif($schedule->token_required)
                                        <span class="schedule-status status-pending">
                                            Belum dibuat
                                        </span>
                                    @else
                                        <span class="schedule-status status-ready">
                                            Tanpa token
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="schedule-status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="schedule-actions">

                                        <a
                                            class="schedule-action action-edit"
                                            href="{{ route('guru.schedules.edit', $schedule->id) }}"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            class="schedule-delete-form"
                                            action="{{ route('guru.schedules.destroy', $schedule->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="schedule-action action-delete"
                                            >
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>

            @else

                <div class="schedule-empty">
                    <strong>Belum ada jadwal manual</strong>
                    Jadwal yang dibuat melalui tombol Buat Jadwal akan muncul di sini.
                </div>

            @endif

        </div>

        <div class="schedule-info">
            Jadwal manual tersimpan pada data jadwal ujian dan dapat dikelola melalui tombol Edit.
        </div>

    </div>

    {{-- ================================================= --}}
    {{-- JADWAL IMPOR --}}
    {{-- ================================================= --}}

    <div class="schedule-card" id="jadwal-impor">

        <div class="schedule-card-header">
            <div>
                <h3>Jadwal Impor</h3>
                <p>
                    Jadwal impor dapat dilihat, diedit, dan dihubungkan dengan paket ujian.
                </p>
            </div>

            <span class="schedule-count">
                {{ $importedSchedules->count() }} Jadwal
            </span>
        </div>

        <div class="schedule-table-wrapper">

            @if($importedSchedules->count())

                <table class="schedule-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Hari / Tanggal</th>
                            <th>Waktu</th>
                            <th>Token</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($importedSchedules as $index => $schedule)

                            @php
                                $status = $schedule->schedule_status;

                                $statusClass = match($status) {
                                    'ongoing' => 'status-ongoing',
                                    'finished' => 'status-finished',
                                    'cancelled' => 'status-cancelled',
                                    'scheduled' => 'status-imported',
                                    default => 'status-imported',
                                };

                                $statusLabel = match($status) {
                                    'ongoing' => 'Berlangsung',
                                    'finished' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                    'scheduled' => 'Terjadwal',
                                    default => 'Jadwal impor',
                                };
                            @endphp

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <div class="schedule-main">
                                        {{ $schedule->subject_name }}
                                    </div>

                                    <div class="schedule-sub">
                                        {{ $schedule->source ?? 'Jadwal Sekolah' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="schedule-main">
                                        {{ $schedule->class_name }}
                                    </span>
                                </td>

                                <td>
                                    <div class="schedule-main">
                                        {{ $schedule->day_name }}
                                    </div>

                                    <div class="schedule-sub">
                                        {{ \Carbon\Carbon::parse($schedule->exam_date)->format('d/m/Y') }}
                                    </div>
                                </td>

                                <td>
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>

                                <td>
                                    @if($schedule->exam_schedule_id && $schedule->token_required)
                                        <span class="schedule-status status-ready">
                                            Token tersedia
                                        </span>

                                    @elseif($schedule->exam_schedule_id)
                                        <span class="schedule-status status-ready">
                                            Tanpa token
                                        </span>

                                    @else
                                        <span class="schedule-status status-pending">
                                            Belum dibuat
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="schedule-status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="schedule-actions">

                                        <a
                                            class="schedule-action action-detail"
                                            href="{{ route('guru.schedules.imported.show', $schedule->id) }}"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            class="schedule-action action-edit"
                                            href="{{ route('guru.schedules.imported.edit', $schedule->id) }}"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            class="schedule-action action-token"
                                            href="{{ route('guru.schedules.imported.show', $schedule->id) }}"
                                        >
                                            {{ $schedule->exam_schedule_id ? 'Kelola Token' : 'Buat Token' }}
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="schedule-empty">
                    <strong>Belum ada jadwal impor</strong>
                    Jadwal mata pelajaran yang Anda ampu belum tersedia.
                </div>

            @endif

        </div>

        <div class="schedule-info">
            Jadwal di atas berasal dari jadwal resmi sekolah.
            Perubahan yang Anda simpan akan disinkronkan ke jadwal ujian siswa
            jika paket ujian sudah dihubungkan.
        </div>

    </div>

</div>

@endsection
