
@extends('pengawas.layouts.app')

@section('title', 'Ruang Ujian')
@section('page-title', 'Ruang Ujian')

@section('content')
<style>
    .room-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .room-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .room-heading h1 {
        margin: 0;
        font-size: 25px;
        font-weight: 750;
        color: #172033;
    }

    .room-heading p {
        margin: 7px 0 0;
        color: #778196;
        font-size: 14px;
    }

    .room-total {
        padding: 9px 14px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4338ca;
        font-size: 13px;
        font-weight: 700;
    }

    .room-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .room-card {
        background: #fff;
        border: 1px solid #e8ebf1;
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 4px 15px rgba(20, 30, 55, .035);
        min-width: 0;
    }

    .room-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
    }

    .room-card h3 {
        margin: 0;
        color: #172033;
        font-size: 17px;
        font-weight: 750;
    }

    .room-subtitle {
        margin-top: 6px;
        color: #818a9c;
        font-size: 13px;
    }

    .room-status {
        display: inline-flex;
        padding: 6px 10px;
        border-radius: 20px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .room-status.ongoing {
        background: #dcfce7;
        color: #15803d;
    }

    .room-status.finished {
        background: #e2e8f0;
        color: #475569;
    }

    .room-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        padding: 16px 0;
        border-top: 1px solid #edf0f4;
        border-bottom: 1px solid #edf0f4;
    }

    .room-info-label {
        display: block;
        color: #929bad;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .room-info-value {
        color: #273449;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .room-action {
        display: flex;
        justify-content: flex-end;
        margin-top: 17px;
    }

    .room-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 9px;
        background: #4f46e5;
        color: #fff !important;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .room-button:hover {
        background: #4338ca;
        transform: translateY(-1px);
    }

    .room-empty {
        grid-column: 1 / -1;
        padding: 55px 20px;
        text-align: center;
        background: #fff;
        border: 1px dashed #d8deea;
        border-radius: 16px;
    }

    .room-empty-icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .room-empty h3 {
        color: #273449;
        margin: 0 0 7px;
        font-size: 16px;
    }

    .room-empty p {
        color: #8992a3;
        font-size: 13px;
        margin: 0;
    }

    @media (max-width: 760px) {
        .room-grid {
            grid-template-columns: 1fr;
        }

        .room-heading h1 {
            font-size: 21px;
        }
    }

    @media (max-width: 420px) {
        .room-card {
            padding: 16px;
        }

        .room-info {
            gap: 12px 8px;
        }
    }
</style>

<div class="room-page">

    <div class="room-heading">
        <div>
            <h1>Ruang Ujian</h1>
            <p>Pilih jadwal ujian untuk mengawasi peserta dan memantau aktivitas ujian.</p>
        </div>

        <div class="room-total">
            {{ $schedules->count() }} Jadwal Ujian
        </div>
    </div>

    <div class="room-grid">

        @forelse ($schedules as $schedule)

            @php
                $status = strtolower($schedule->status ?? 'scheduled');

                $statusLabel = match ($status) {
                    'ongoing' => 'Sedang Berlangsung',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    'published' => 'Terjadwal',
                    default => 'Terjadwal',
                };

                $statusClass = match ($status) {
                    'ongoing' => 'ongoing',
                    'completed' => 'finished',
                    default => '',
                };
            @endphp

            <div class="room-card">

                <div class="room-card-top">
                    <div>
                        <h3>
                            {{ $schedule->examRoom->name ?? 'Ruang Ujian' }}
                        </h3>

                        <div class="room-subtitle">
                            {{ $schedule->exam->title ?? 'Ujian' }}
                        </div>
                    </div>

                    <span class="room-status {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="room-info">

                    <div>
                        <span class="room-info-label">Kelas</span>
                        <span class="room-info-value">
                            {{ $schedule->classRoom->name ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="room-info-label">Tanggal</span>
                        <span class="room-info-value">
                            {{ $schedule->exam_date
                                ? \Carbon\Carbon::parse($schedule->exam_date)->translatedFormat('d F Y')
                                : '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="room-info-label">Waktu Mulai</span>
                        <span class="room-info-value">
                            {{ $schedule->start_time ?? '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="room-info-label">Waktu Selesai</span>
                        <span class="room-info-value">
                            {{ $schedule->end_time ?? '-' }}
                        </span>
                    </div>

                </div>

                <div class="room-action">
                    <a
                        href="{{ route('pengawas.monitoring.show', $schedule->id) }}"
                        class="room-button"
                    >
                        Pantau Ruang
                        <span>→</span>
                    </a>
                </div>

            </div>

        @empty

            <div class="room-empty">
                <div class="room-empty-icon">📋</div>
                <h3>Belum Ada Jadwal Ujian</h3>
                <p>Jadwal ujian yang tersedia akan muncul di halaman ini.</p>
            </div>

        @endforelse

    </div>
</div>
@endsection
