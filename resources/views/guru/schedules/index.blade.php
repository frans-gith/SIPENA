
@extends('layouts.app')

@section('title', 'Jadwal Ujian')
@section('page-title', 'Jadwal Ujian')

@section('content')

<style>
    .schedule-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .schedule-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .schedule-header h2 {
        margin: 0 0 6px;
        font-size: 23px;
        color: #172033;
    }

    .schedule-header p {
        margin: 0;
        color: #778196;
        font-size: 14px;
    }

    .schedule-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: #3157d5;
        color: white;
        border-radius: 9px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .schedule-button:hover {
        background: #2445b5;
        color: white;
    }

    .schedule-alert {
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 14px;
    }

    .schedule-alert.success {
        background: #e8f8ef;
        color: #187345;
    }

    .schedule-alert.error {
        background: #fff0f0;
        color: #b42318;
    }

    .schedule-card {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 13px;
        overflow: hidden;
    }

    .schedule-card-header {
        padding: 19px 21px;
        border-bottom: 1px solid #edf0f4;
    }

    .schedule-card-header h3 {
        margin: 0;
        font-size: 16px;
        color: #172033;
    }

    .schedule-table-wrapper {
        overflow-x: auto;
    }

    .schedule-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .schedule-table th {
        padding: 14px 17px;
        background: #f8f9fc;
        color: #778196;
        font-size: 12px;
        text-align: left;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .schedule-table td {
        padding: 16px 17px;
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
    }

    .status-scheduled {
        color: #2453b8;
        background: #eaf1ff;
    }

    .status-ongoing {
        color: #a45b08;
        background: #fff4df;
    }

    .status-completed {
        color: #187345;
        background: #e8f8ef;
    }

    .status-cancelled {
        color: #b42318;
        background: #fff0f0;
    }

    .schedule-actions {
        display: flex;
        gap: 7px;
    }

    .schedule-action {
        border: 0;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .schedule-edit {
        color: #2453b8;
        background: #eaf1ff;
    }

    .schedule-delete {
        color: #b42318;
        background: #fff0f0;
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

    .schedule-pagination {
        padding: 16px 20px;
    }
</style>

<div class="schedule-page">

    <div class="schedule-header">
        <div>
            <h2>Jadwal Ujian</h2>
            <p>Atur waktu pelaksanaan ujian untuk setiap kelas.</p>
        </div>

        <a href="{{ route('guru.schedules.create') }}" class="schedule-button">
            + Buat Jadwal Ujian
        </a>
    </div>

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

    <div class="schedule-card">

        <div class="schedule-card-header">
            <h3>Daftar Jadwal Ujian</h3>
        </div>

        <div class="schedule-table-wrapper">

            @if($schedules->count() > 0)

                <table class="schedule-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Paket Ujian</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Ruang Ujian</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($schedules as $index => $schedule)
                            <tr>
                                <td>
                                    {{ $schedules->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="schedule-main">
                                        {{ $schedule->exam->title ?? 'Paket tidak ditemukan' }}
                                    </div>

                                    <div class="schedule-sub">
                                        {{ $schedule->exam->subject->name ?? 'Mata pelajaran tidak tersedia' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $schedule->classRoom->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $schedule->exam_date
                                        ? \Carbon\Carbon::parse($schedule->exam_date)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ substr($schedule->start_time, 0, 5) }}
                                    -
                                    {{ substr($schedule->end_time, 0, 5) }}
                                </td>

                                <td>
                                    {{ $schedule->classRoom->name ?? 'Kelas belum ditentukan' }}
                                </td>

                                <td>
                                    <span class="schedule-status status-{{ $schedule->status }}">
                                        @if($schedule->status === 'scheduled')
                                            Terjadwal
                                        @elseif($schedule->status === 'ongoing')
                                            Berlangsung
                                        @elseif($schedule->status === 'completed')
                                            Selesai
                                        @else
                                            Dibatalkan
                                        @endif
                                    </span>
                                </td>

                                <td>
                                    <div class="schedule-actions">
                                        <a
                                            href="{{ route('guru.schedules.edit', $schedule->id) }}"
                                            class="schedule-action schedule-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('guru.schedules.destroy', $schedule->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jadwal ujian ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="schedule-action schedule-delete"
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
                    <strong>Belum ada jadwal ujian</strong>
                    Jadwal ujian yang kamu buat akan muncul di halaman ini.
                </div>

            @endif

        </div>

        @if($schedules->hasPages())
            <div class="schedule-pagination">
                {{ $schedules->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
