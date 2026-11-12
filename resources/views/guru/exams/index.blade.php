
@extends('layouts.app')

@section('title', 'Paket Ujian')
@section('page-title', 'Paket Ujian')

@section('content')

<style>
    .exam-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .exam-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .exam-heading h2 {
        margin: 0 0 6px;
        font-size: 23px;
        font-weight: 800;
        color: #172033;
    }

    .exam-heading p {
        margin: 0;
        color: #7b8496;
        font-size: 13px;
    }

    .exam-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        background: #3157d5;
        color: #fff;
        text-decoration: none;
        border: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .exam-btn:hover {
        background: #2445b4;
        color: #fff;
        transform: translateY(-1px);
    }

    .exam-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }

    .exam-stat {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        padding: 19px;
    }

    .exam-stat-label {
        font-size: 12px;
        color: #7b8496;
        margin-bottom: 10px;
    }

    .exam-stat-value {
        font-size: 25px;
        font-weight: 800;
        color: #172033;
    }

    .exam-stat small {
        display: block;
        margin-top: 5px;
        color: #929bad;
        font-size: 11px;
    }

    .exam-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        overflow: hidden;
    }

    .exam-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .exam-card-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #172033;
    }

    .exam-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .exam-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    .exam-table th {
        padding: 14px 18px;
        background: #f8f9fc;
        color: #7b8496;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .exam-table td {
        padding: 16px 18px;
        border-top: 1px solid #f0f2f6;
        color: #475166;
        font-size: 12px;
        vertical-align: middle;
    }

    .exam-title {
        color: #202b40;
        font-weight: 800;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .exam-subtitle {
        color: #929bad;
        font-size: 11px;
    }

    .exam-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-draft {
        background: #fff5df;
        color: #b7791f;
    }

    .status-published {
        background: #e8f0ff;
        color: #3157d5;
    }

    .status-ongoing {
        background: #e5f8ef;
        color: #168653;
    }

    .status-finished {
        background: #edf0f5;
        color: #647084;
    }

    .status-cancelled {
        background: #ffebeb;
        color: #c34444;
    }

    .exam-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .exam-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 10px;
        border-radius: 7px;
        border: 1px solid #e5e9f0;
        background: #fff;
        color: #526078;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .exam-action:hover {
        background: #f5f7fb;
    }

    .exam-action.delete {
        color: #d04444;
    }

    /* TOMBOL TERBITKAN */
    .exam-action.publish {
        background: #e8f0ff;
        border-color: #d5e1ff;
        color: #3157d5;
    }

    .exam-action.publish:hover {
        background: #3157d5;
        border-color: #3157d5;
        color: #fff;
    }

    .exam-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .exam-empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #eef2ff;
        color: #3157d5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        margin: 0 auto 15px;
    }

    .exam-empty h3 {
        margin: 0 0 7px;
        color: #202b40;
        font-size: 16px;
    }

    .exam-empty p {
        margin: 0 0 18px;
        color: #929bad;
        font-size: 12px;
    }

    @media(max-width: 900px) {
        .exam-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 520px) {
        .exam-stats {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .exam-stat {
            padding: 14px;
        }

        .exam-stat-value {
            font-size: 21px;
        }
    }
</style>

@php
    $totalExams = $exams->count();
    $draftCount = $exams->where('status', 'draft')->count();
    $publishedCount = $exams->where('status', 'published')->count();
    $finishedCount = $exams->where('status', 'finished')->count();

    $statusLabels = [
        'draft' => 'Draft',
        'published' => 'Dipublikasikan',
        'ongoing' => 'Sedang Berlangsung',
        'finished' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

<div class="exam-page">

    <div class="exam-header">
        <div class="exam-heading">
            <h2>Manajemen Paket Ujian</h2>
            <p>Kelola paket ujian dan persiapkan evaluasi pembelajaran siswa.</p>
        </div>

        <a href="{{ route('guru.exams.create') }}" class="exam-btn">
            <span>＋</span> Buat Paket Ujian
        </a>
    </div>

    <div class="exam-stats">
        <div class="exam-stat">
            <div class="exam-stat-label">Total Paket Ujian</div>
            <div class="exam-stat-value">{{ $totalExams }}</div>
            <small>Seluruh paket yang dibuat</small>
        </div>

        <div class="exam-stat">
            <div class="exam-stat-label">Draft</div>
            <div class="exam-stat-value">{{ $draftCount }}</div>
            <small>Belum dipublikasikan</small>
        </div>

        <div class="exam-stat">
            <div class="exam-stat-label">Dipublikasikan</div>
            <div class="exam-stat-value">{{ $publishedCount }}</div>
            <small>Siap dijadwalkan</small>
        </div>

        <div class="exam-stat">
            <div class="exam-stat-label">Selesai</div>
            <div class="exam-stat-value">{{ $finishedCount }}</div>
            <small>Ujian telah selesai</small>
        </div>
    </div>

    <div class="exam-card">

        <div class="exam-card-header">
            <h3>Daftar Paket Ujian</h3>
            <span class="exam-subtitle">{{ $totalExams }} paket</span>
        </div>

        @if($exams->isEmpty())

            <div class="exam-empty">
                <div class="exam-empty-icon">▤</div>
                <h3>Belum Ada Paket Ujian</h3>
                <p>Mulai buat paket ujian menggunakan Bank Soal yang sudah tersedia.</p>

                <a href="{{ route('guru.exams.create') }}" class="exam-btn">
                    ＋ Buat Paket Ujian Pertama
                </a>
            </div>

        @else

            <div class="exam-table-wrap">
                <table class="exam-table">
                    <thead>
                        <tr>
                            <th>Nama Paket</th>
                            <th>Mata Pelajaran</th>
                            <th>Bank Soal</th>
                            <th>Jumlah Soal</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($exams as $exam)
                            <tr>
                                <td>
                                    <div class="exam-title">
                                        {{ $exam->title }}
                                    </div>
                                    <div class="exam-subtitle">
                                        Dibuat {{ $exam->created_at->format('d/m/Y') }}
                                    </div>
                                </td>

                                <td>
                                    {{ $exam->subject->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $exam->questionBank->name ?? 'Bank soal dihapus' }}
                                </td>

                                <td>
                                    <strong>{{ $exam->questions_count }}</strong> soal
                                </td>

                                <td>
                                    {{ $exam->duration_minutes }} menit
                                </td>

                                <td>
                                    <span class="exam-status status-{{ $exam->status }}">
                                        {{ $statusLabels[$exam->status] ?? ucfirst($exam->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="exam-actions">

                                        {{-- TOMBOL TERBITKAN --}}
                                        @if($exam->status === 'draft')
                                            <form
                                                action="{{ route('guru.exams.publish', $exam->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Publikasikan paket ujian ini?')"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="exam-action publish"
                                                >
                                                    Terbitkan
                                                </button>
                                            </form>
                                        @endif

                                        @if(!in_array($exam->status, ['ongoing', 'finished']))
                                            <a
                                                href="{{ route('guru.exams.edit', $exam->id) }}"
                                                class="exam-action"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('guru.exams.destroy', $exam->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus paket ujian ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="exam-action delete">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="exam-subtitle">Terkunci</span>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

    </div>

</div>

@endsection
