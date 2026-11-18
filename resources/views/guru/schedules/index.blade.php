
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

    .schedule-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 14px;
        overflow: hidden;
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

        {{-- TOMBOL BUAT JADWAL MANUAL --}}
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

    {{-- DAFTAR JADWAL --}}
    <div class="schedule-card">

        <div class="schedule-card-header">
            <div>
                <h3>Daftar Jadwal Ujian</h3>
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

                                        {{-- DETAIL --}}
                                        <a
                                            class="schedule-action action-detail"
                                            href="{{ route('guru.schedules.imported.show', $schedule->id) }}"
                                        >
                                            Detail
                                        </a>

                                        {{-- EDIT JADWAL IMPOR --}}
                                        <a
                                            class="schedule-action action-edit"
                                            href="{{ route('guru.schedules.imported.edit', $schedule->id) }}"
                                        >
                                            Edit
                                        </a>

                                        {{-- KELOLA TOKEN: BUKA HALAMAN DETAIL --}}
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
