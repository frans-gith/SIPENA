
@extends('layouts.app')

@section('title', 'Paket Ujian dan Token')
@section('page-title', 'Paket Ujian dan Token')

@section('content')
<style>
    .token-wrap{max-width:760px;margin:auto}
    .token-card{background:#fff;border:1px solid #e8edf4;border-radius:14px;padding:24px}
    .token-card h2{font-size:20px;color:#172033;margin:0 0 5px}
    .token-card>p{font-size:13px;color:#8791a3;margin:0 0 22px}
    .token-summary{padding:15px;background:#f8f9fc;border-radius:10px;margin-bottom:21px;display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .token-summary small{display:block;color:#8791a3;font-size:11px;margin-bottom:5px}
    .token-summary strong{font-size:13px;color:#172033}
    .token-group{margin-bottom:17px}
    .token-group label{display:block;font-size:13px;font-weight:650;color:#344054;margin-bottom:7px}
    .token-control{width:100%;padding:12px;border:1px solid #dce2eb;border-radius:8px;font-size:13px;background:#fff}
    .token-help{font-size:12px;color:#8791a3;margin-top:6px}
    .token-actions{display:flex;gap:9px;margin-top:23px}
    .token-btn{padding:11px 16px;border:0;border-radius:8px;font-weight:650;font-size:13px;text-decoration:none;cursor:pointer}
    .token-save{background:#3157d5;color:white}
    .token-back{background:#eef2f8;color:#344054}
    .token-error{font-size:12px;color:#b42318;margin-top:5px}
    @media(max-width:600px){.token-card{padding:17px}.token-summary{grid-template-columns:1fr}.token-actions{flex-wrap:wrap}}
</style>

<div class="token-wrap">
    <div class="token-card">
        <h2>{{ $schedule->exam_schedule_id ? 'Kelola Paket Ujian dan Token' : 'Buat Token Ujian' }}</h2>
        <p>Hubungkan jadwal sekolah dengan paket ujian yang sudah dipublikasikan.</p>

        <div class="token-summary">
            <div>
                <small>Mata Pelajaran</small>
                <strong>{{ $schedule->subject_name }}</strong>
            </div>
            <div>
                <small>Kelas</small>
                <strong>{{ $schedule->class_name }}</strong>
            </div>
            <div>
                <small>Tanggal</small>
                <strong>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('d/m/Y') }}</strong>
            </div>
            <div>
                <small>Waktu</small>
                <strong>{{ substr($schedule->start_time,0,5) }} - {{ substr($schedule->end_time,0,5) }}</strong>
            </div>
        </div>

        @if($exams->isEmpty())
            <div style="padding:15px;background:#fff4df;color:#8a5200;border-radius:9px;font-size:13px">
                Belum ada paket ujian yang dipublikasikan untuk mata pelajaran ini dan dapat Anda kelola. Pastikan paket ujian sudah dibuat, sesuai mata pelajaran, dan berstatus Published.
            </div>
        @else
            <form method="POST" action="{{ route('guru.schedules.imported.token.store', $schedule->id) }}">
                @csrf

                <div class="token-group">
                    <label>Pilih Paket Ujian</label>
                    <select name="exam_id" class="token-control" required>
                        <option value="">-- Pilih paket ujian --</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}"
                                {{ old('exam_id', $schedule->linked_exam_id) == $exam->id ? 'selected' : '' }}>
                                {{ $exam->title }} · {{ $exam->subject->name ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('exam_id')<div class="token-error">{{ $message }}</div>@enderror
                </div>

                <div class="token-group">
                    <label>Token Ujian</label>
                    <input type="text" name="token" class="token-control"
                           value="{{ old('token', $schedule->token) }}"
                           maxlength="20" placeholder="Kosongkan untuk membuat token otomatis">
                    <div class="token-help">Gunakan huruf dan angka saja. Kosongkan jika ingin token dibuat otomatis.</div>
                    @error('token')<div class="token-error">{{ $message }}</div>@enderror
                </div>

                <div class="token-group">
                    <label>Apakah siswa wajib memasukkan token?</label>
                    <select name="token_required" class="token-control" required>
                        <option value="1" {{ old('token_required', $schedule->token_required ?? 1) == 1 ? 'selected' : '' }}>Ya, wajib menggunakan token</option>
                        <option value="0" {{ old('token_required', $schedule->token_required ?? 1) == 0 ? 'selected' : '' }}>Tidak, tanpa token</option>
                    </select>
                </div>

                <div class="token-actions">
                    <button type="submit" class="token-btn token-save">
                        Simpan Paket dan Token
                    </button>
                    <a href="{{ route('guru.schedules.imported.show', $schedule->id) }}" class="token-btn token-back">Kembali</a>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
