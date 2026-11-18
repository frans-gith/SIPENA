
@extends('layouts.app')

@section('title', 'Detail Jadwal Ujian')

@section('content')

@php
    $hasLinkedSchedule = $linkedSchedule !== null;

    $tokenRequired = $hasLinkedSchedule
        ? (bool) $linkedSchedule->token_required
        : (bool) $schedule->token_required;

    $token = $hasLinkedSchedule
        ? $linkedSchedule->token
        : $schedule->token;

    $status = $hasLinkedSchedule ? $linkedSchedule->status : null;

    $statusLabels = [
        'scheduled' => 'Terjadwal',
        'ongoing' => 'Sedang Berlangsung',
        'finished' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $statusColors = [
        'scheduled' => 'blue',
        'ongoing' => 'green',
        'finished' => 'gray',
        'cancelled' => 'red',
    ];

    $examRoomName = $hasLinkedSchedule
        ? optional($linkedSchedule->examRoom)->name
        : null;
@endphp

<style>
    .gs-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 28px 30px 45px;
        color: #172033;
        font-family: inherit;
    }

    .gs-page * {
        box-sizing: border-box;
    }

    .gs-topbar {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .gs-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 10px;
        color: #8993a5;
        font-size: 12px;
    }

    .gs-breadcrumb a {
        color: #64748b;
        text-decoration: none;
    }

    .gs-breadcrumb a:hover {
        color: #2563eb;
    }

    .gs-heading {
        margin: 0;
        color: #172033;
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -0.6px;
    }

    .gs-subheading {
        margin: 7px 0 0;
        color: #8791a3;
        font-size: 13px;
        line-height: 1.6;
    }

    .gs-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .gs-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .gs-btn-primary {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 3px 8px rgba(37, 99, 235, .15);
    }

    .gs-btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    .gs-btn-light {
        background: #fff;
        color: #475569;
        border-color: #e2e8f0;
    }

    .gs-btn-light:hover {
        background: #f8fafc;
        color: #1e293b;
    }

    .gs-alert {
        padding: 13px 16px;
        margin-bottom: 17px;
        border: 1px solid;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.6;
    }

    .gs-alert-success {
        color: #047857;
        background: #ecfdf5;
        border-color: #a7f3d0;
    }

    .gs-alert-error {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .gs-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .gs-card {
        overflow: hidden;
        margin-bottom: 20px;
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .gs-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
    }

    .gs-card-title {
        margin: 0;
        color: #1e293b;
        font-size: 16px;
        font-weight: 750;
    }

    .gs-card-description {
        margin: 5px 0 0;
        color: #94a0b2;
        font-size: 12px;
        line-height: 1.5;
    }

    .gs-card-body {
        padding: 23px;
    }

    .gs-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .gs-tag-indigo {
        color: #4338ca;
        background: #eef2ff;
    }

    .gs-tag-blue {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .gs-tag-green {
        color: #047857;
        background: #d1fae5;
    }

    .gs-tag-gray {
        color: #475569;
        background: #f1f5f9;
    }

    .gs-tag-red {
        color: #b91c1c;
        background: #fee2e2;
    }

    .gs-tag-amber {
        color: #b45309;
        background: #fef3c7;
    }

    .gs-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .gs-info-item {
        min-width: 0;
        padding: 17px;
        background: #f8fafc;
        border: 1px solid #f0f3f7;
        border-radius: 11px;
    }

    .gs-info-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #8793a5;
        font-size: 11px;
        font-weight: 600;
    }

    .gs-info-label i {
        width: 16px;
        font-size: 13px;
        color: #64748b;
    }

    .gs-info-value {
        color: #253248;
        font-size: 13px;
        font-weight: 750;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .gs-info-note {
        margin-top: 4px;
        color: #94a0b2;
        font-size: 11px;
    }

    .gs-divider {
        height: 1px;
        margin: 22px 0;
        background: #edf0f5;
    }

    .gs-linked {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 17px;
        margin-bottom: 17px;
        background: #f0fdf7;
        border: 1px solid #bbf7d0;
        border-radius: 11px;
    }

    .gs-linked-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        color: #059669;
        background: #d1fae5;
        border-radius: 10px;
        font-size: 17px;
    }

    .gs-linked-title {
        color: #047857;
        font-size: 13px;
        font-weight: 750;
    }

    .gs-linked-description {
        margin-top: 4px;
        color: #38856d;
        font-size: 11px;
    }

    .gs-linked-exam {
        margin-top: 10px;
        color: #1e293b;
        font-size: 14px;
        font-weight: 750;
    }

    .gs-token-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .gs-token-box {
        padding: 17px;
        border: 1px solid #e8edf4;
        border-radius: 11px;
    }

    .gs-token-label {
        margin-bottom: 12px;
        color: #8793a5;
        font-size: 11px;
        font-weight: 600;
    }

    .gs-token-value {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .gs-token-code {
        color: #1d4ed8;
        font-family: monospace;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: 5px;
    }

    .gs-warning {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px;
        margin-bottom: 20px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 11px;
    }

    .gs-warning-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        color: #d97706;
        background: #fef3c7;
        border-radius: 10px;
    }

    .gs-warning-title {
        color: #92400e;
        font-size: 13px;
        font-weight: 750;
    }

    .gs-warning-text {
        margin-top: 5px;
        color: #a16207;
        font-size: 12px;
        line-height: 1.6;
    }

    .gs-form-title {
        margin: 0;
        color: #253248;
        font-size: 14px;
        font-weight: 750;
    }

    .gs-form-description {
        margin: 5px 0 19px;
        color: #94a0b2;
        font-size: 12px;
    }

    .gs-form-group {
        margin-bottom: 17px;
    }

    .gs-label {
        display: block;
        margin-bottom: 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .gs-control {
        display: block;
        width: 100%;
        min-height: 43px;
        padding: 10px 13px;
        color: #334155;
        background: #fff;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
        transition: .2s ease;
    }

    .gs-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .gs-control::placeholder {
        color: #a0aaba;
    }

    .gs-help {
        margin-top: 7px;
        color: #94a0b2;
        font-size: 11px;
        line-height: 1.5;
    }

    .gs-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 11px;
    }

    .gs-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-top: 15px;
        border-top: 1px solid #edf0f5;
    }

    .gs-form-hint {
        color: #94a0b2;
        font-size: 11px;
        line-height: 1.6;
    }

    .gs-empty {
        padding: 28px 20px;
        text-align: center;
        background: #f8fafc;
        border: 1px dashed #dbe2ec;
        border-radius: 11px;
    }

    .gs-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        color: #94a3b8;
        background: #eef2f7;
        border-radius: 50%;
        font-size: 18px;
    }

    .gs-empty-title {
        color: #334155;
        font-size: 14px;
        font-weight: 750;
    }

    .gs-empty-text {
        max-width: 420px;
        margin: 7px auto 15px;
        color: #94a0b2;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 1100px) {
        .gs-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .gs-page {
            padding: 20px 15px 35px;
        }

        .gs-topbar {
            flex-direction: column;
        }

        .gs-actions {
            width: 100%;
        }

        .gs-actions .gs-btn {
            flex: 1;
        }

        .gs-heading {
            font-size: 21px;
        }

        .gs-card-header,
        .gs-card-body {
            padding: 17px;
        }

        .gs-info-grid,
        .gs-token-grid {
            grid-template-columns: 1fr;
        }

        .gs-form-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .gs-form-footer .gs-btn {
            width: 100%;
        }
    }

    @media (max-width: 380px) {
        .gs-page {
            padding-right: 11px;
            padding-left: 11px;
        }

        .gs-token-code {
            font-size: 21px;
        }
    }
</style>

<div class="gs-page">

    {{-- HEADER --}}
    <div class="gs-topbar">
        <div>
            <div class="gs-breadcrumb">
                <a href="{{ route('guru.schedules.index') }}">Jadwal Ujian</a>
                <span>/</span>
                <span>Detail Jadwal</span>
            </div>

            <h1 class="gs-heading">Detail Jadwal Ujian</h1>

            <p class="gs-subheading">
                Informasi jadwal ujian berdasarkan jadwal induk sekolah.
            </p>
        </div>

        <div class="gs-actions">
            <a href="{{ route('guru.schedules.index') }}" class="gs-btn gs-btn-light">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>

            <a href="{{ route('guru.schedules.imported.edit', $schedule->id) }}"
               class="gs-btn gs-btn-primary">
                <i class="fas fa-edit"></i>
                Edit Jadwal
            </a>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="gs-alert gs-alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="gs-alert gs-alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="gs-alert gs-alert-error">
            <strong>Terdapat kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI JADWAL --}}
    <div class="gs-card">
        <div class="gs-card-header">
            <div>
                <h2 class="gs-card-title">Informasi Jadwal</h2>
                <p class="gs-card-description">
                    Data jadwal ujian yang diimpor dari sekolah.
                </p>
            </div>

            <span class="gs-tag gs-tag-indigo">
                <i class="fas fa-file-import"></i>
                Jadwal Impor
            </span>
        </div>

        <div class="gs-card-body">
            <div class="gs-info-grid">

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-book"></i>
                        Mata Pelajaran
                    </div>
                    <div class="gs-info-value">{{ $schedule->subject_name }}</div>
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-users"></i>
                        Kelas
                    </div>
                    <div class="gs-info-value">{{ $schedule->class_name }}</div>
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-calendar"></i>
                        Tanggal Ujian
                    </div>
                    <div class="gs-info-value">
                        {{ \Carbon\Carbon::parse($schedule->exam_date)->translatedFormat('d F Y') }}
                    </div>
                    <div class="gs-info-note">{{ $schedule->day_name }}</div>
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-clock"></i>
                        Jam Mulai
                    </div>
                    <div class="gs-info-value">
                        {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} WIB
                    </div>
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-hourglass-end"></i>
                        Jam Selesai
                    </div>
                    <div class="gs-info-value">
                        {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }} WIB
                    </div>
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-file-import"></i>
                        Sumber Jadwal
                    </div>
                    <div class="gs-info-value">
                        {{ $schedule->source ?? 'Impor Sekolah' }}
                    </div>
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-door-open"></i>
                        Ruang Ujian
                    </div>
                    <div class="gs-info-value">
                        {{ $examRoomName ?? 'Belum ditentukan' }}
                    </div>
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-info-circle"></i>
                        Status Jadwal
                    </div>

                    @if($hasLinkedSchedule)
                        <span class="gs-tag gs-tag-{{ $statusColors[$status] ?? 'gray' }}">
                            {{ $statusLabels[$status] ?? ucfirst($status) }}
                        </span>
                    @else
                        <span class="gs-tag gs-tag-amber">
                            Belum dihubungkan
                        </span>
                    @endif
                </div>

                <div class="gs-info-item">
                    <div class="gs-info-label">
                        <i class="fas fa-sticky-note"></i>
                        Catatan
                    </div>
                    <div class="gs-info-value">
                        {{ $schedule->notes ?: 'Tidak ada catatan.' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- PAKET UJIAN DAN TOKEN --}}
    <div class="gs-card">
        <div class="gs-card-header">
            <div>
                <h2 class="gs-card-title">Paket Ujian dan Token</h2>
                <p class="gs-card-description">
                    Hubungkan jadwal sekolah dengan paket ujian agar dapat digunakan siswa.
                </p>
            </div>
        </div>

        <div class="gs-card-body">

            @if($hasLinkedSchedule)

                <div class="gs-linked">
                    <div class="gs-linked-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>

                    <div>
                        <div class="gs-linked-title">
                            Jadwal sudah terhubung dengan paket ujian
                        </div>

                        <div class="gs-linked-description">
                            Paket ujian telah terhubung ke sistem ujian siswa.
                        </div>

                        <div class="gs-linked-exam">
                            {{ optional($linkedSchedule->exam)->title ?? 'Paket ujian tidak ditemukan' }}
                        </div>

                        <div class="gs-info-note">
                            {{ optional(optional($linkedSchedule->exam)->subject)->name ?? $schedule->subject_name }}
                        </div>
                    </div>
                </div>

                <div class="gs-token-grid">

                    <div class="gs-token-box">
                        <div class="gs-token-label">Persyaratan Token</div>

                        @if($tokenRequired)
                            <span class="gs-tag gs-tag-green">
                                <i class="fas fa-lock"></i>
                                Token diwajibkan
                            </span>
                        @else
                            <span class="gs-tag gs-tag-gray">
                                <i class="fas fa-unlock"></i>
                                Tanpa token
                            </span>
                        @endif
                    </div>

                    <div class="gs-token-box">
                        <div class="gs-token-label">Token Ujian</div>

                        @if($tokenRequired && $token)
                            <div class="gs-token-value">
                                <span class="gs-token-code">{{ $token }}</span>

                                <button
                                    type="button"
                                    class="gs-btn gs-btn-light copy-token-button"
                                    data-token="{{ $token }}"
                                >
                                    <i class="fas fa-copy"></i>
                                    <span>Salin</span>
                                </button>
                            </div>
                        @else
                            <div class="gs-info-value">
                                Token tidak digunakan.
                            </div>
                        @endif
                    </div>

                </div>

            @else

                <div class="gs-warning">
                    <div class="gs-warning-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>

                    <div>
                        <div class="gs-warning-title">
                            Paket ujian belum dihubungkan
                        </div>

                        <p class="gs-warning-text">
                            Pilih paket ujian yang sesuai dengan mata pelajaran jadwal ini
                            untuk mengaktifkan jadwal ujian siswa.
                        </p>
                    </div>
                </div>

            @endif

            <div class="gs-divider"></div>

            {{-- FORM PAKET UJIAN --}}
            <div>
                <h3 class="gs-form-title">
                    {{ $hasLinkedSchedule ? 'Ganti Paket Ujian atau Perbarui Token' : 'Hubungkan Paket Ujian' }}
                </h3>

                <p class="gs-form-description">
                    Pilih paket ujian dengan mata pelajaran dan tahun ajaran yang sesuai.
                </p>

                @if($exams->count() > 0)

                    <form
                        action="{{ route('guru.schedules.imported.token', $schedule->id) }}"
                        method="POST"
                    >
                        @csrf

                        <div class="gs-form-group">
                            <label class="gs-label">Paket Ujian</label>

                            <select name="exam_id" class="gs-control" required>
                                <option value="">Pilih paket ujian</option>

                                @foreach($exams as $exam)
                                    <option
                                        value="{{ $exam->id }}"
                                        {{ $hasLinkedSchedule && $linkedSchedule->exam_id == $exam->id ? 'selected' : '' }}
                                    >
                                        {{ $exam->title }} — {{ $exam->subject->name ?? '' }}
                                    </option>
                                @endforeach
                            </select>

                            @error('exam_id')
                                <div class="gs-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="gs-form-group">
                            <label class="gs-label">Penggunaan Token</label>

                            <select
                                name="token_required"
                                id="token_required"
                                class="gs-control"
                                required
                            >
                                <option value="1" {{ $tokenRequired ? 'selected' : '' }}>
                                    Wajib menggunakan token
                                </option>

                                <option value="0" {{ !$tokenRequired ? 'selected' : '' }}>
                                    Tidak menggunakan token
                                </option>
                            </select>
                        </div>

                        <div class="gs-form-group" id="token-field">
                            <label class="gs-label">Token Ujian</label>

                            <input
                                type="text"
                                name="token"
                                value="{{ old('token', $tokenRequired ? $token : '') }}"
                                maxlength="20"
                                minlength="4"
                                autocomplete="off"
                                placeholder="Kosongkan untuk membuat token otomatis"
                                class="gs-control"
                                style="font-family: monospace; letter-spacing: 2px; text-transform: uppercase;"
                            >

                            <p class="gs-help">
                                Kosongkan jika ingin sistem membuat token secara otomatis.
                            </p>

                            @error('token')
                                <div class="gs-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="gs-form-footer">
                            <div class="gs-form-hint">
                                <i class="fas fa-info-circle"></i>
                                Menyimpan form ini akan menghubungkan atau memperbarui jadwal aktif.
                            </div>

                            <button
                                type="submit"
                                onclick="return confirm('Simpan paket ujian dan pengaturan token untuk jadwal ini?')"
                                class="gs-btn gs-btn-primary"
                            >
                                <i class="fas fa-key"></i>
                                {{ $hasLinkedSchedule ? 'Simpan Perubahan Token' : 'Hubungkan dan Buat Token' }}
                            </button>
                        </div>

                    </form>

                @else

                    <div class="gs-empty">
                        <div class="gs-empty-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>

                        <div class="gs-empty-title">
                            Belum Ada Paket Ujian
                        </div>

                        <p class="gs-empty-text">
                            Belum ditemukan paket ujian berstatus diterbitkan atau berlangsung
                            untuk mata pelajaran dan tahun ajaran ini.
                        </p>

                        <a href="{{ route('guru.exams.create') }}" class="gs-btn gs-btn-primary">
                            <i class="fas fa-plus"></i>
                            Buat Paket Ujian
                        </a>
                    </div>

                @endif
            </div>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Pengaturan tampilan input token
    const tokenSelect = document.getElementById('token_required');
    const tokenField = document.getElementById('token-field');

    if (tokenSelect && tokenField) {
        function toggleTokenField() {
            tokenField.style.display =
                tokenSelect.value === '1' ? 'block' : 'none';
        }

        tokenSelect.addEventListener('change', toggleTokenField);
        toggleTokenField();
    }

    // Tombol salin token
    document.querySelectorAll('.copy-token-button').forEach(function (button) {

        button.addEventListener('click', async function () {

            const tokenValue = this.dataset.token || '';
            const label = this.querySelector('span');
            const icon = this.querySelector('i');

            if (!tokenValue) {
                alert('Token tidak ditemukan.');
                return;
            }

            try {
                await navigator.clipboard.writeText(tokenValue);

                if (label) label.textContent = 'Tersalin';

                if (icon) {
                    icon.classList.remove('fa-copy');
                    icon.classList.add('fa-check');
                }

                setTimeout(() => {
                    if (label) label.textContent = 'Salin';

                    if (icon) {
                        icon.classList.remove('fa-check');
                        icon.classList.add('fa-copy');
                    }
                }, 2000);

            } catch (error) {
                alert('Gagal menyalin token. Silakan salin token secara manual.');
            }
        });

    });

});
</script>

@endsection
