
@extends('layouts.app')

@section('title', 'Edit Jadwal Ujian')
@section('page-title', 'Edit Jadwal Ujian')

@section('content')

@php
    $examDate = $schedule->exam_date
        ? \Carbon\Carbon::parse($schedule->exam_date)->format('Y-m-d')
        : '';

    $startTime = $schedule->start_time
        ? substr($schedule->start_time, 0, 5)
        : '';

    $endTime = $schedule->end_time
        ? substr($schedule->end_time, 0, 5)
        : '';
@endphp

<style>
    .import-edit {
        max-width: 1000px;
        margin: 0 auto;
    }

    .import-edit-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(16, 24, 40, .035);
    }

    .import-edit-header {
        padding: 25px 28px;
        border-bottom: 1px solid #edf0f5;
    }

    .import-edit-header h2 {
        color: #172033;
        font-size: 20px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .import-edit-header p {
        color: #8791a3;
        font-size: 13px;
        margin: 0;
    }

    .import-edit-body {
        padding: 28px;
    }

    .import-edit-info {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 15px 17px;
        margin-bottom: 25px;
        border: 1px solid #dbeafe;
        background: #eff6ff;
        border-radius: 11px;
    }

    .import-edit-info-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 10px;
        background: #dbeafe;
        color: #2563eb;
    }

    .import-edit-info strong {
        display: block;
        color: #1e40af;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .import-edit-info p {
        color: #3b5b91;
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    .import-edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px;
    }

    .import-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .import-field.full {
        grid-column: 1 / -1;
    }

    .import-field label {
        color: #344054;
        font-size: 13px;
        font-weight: 650;
    }

    .import-field input,
    .import-field select,
    .import-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #dfe4ec;
        border-radius: 9px;
        padding: 12px 13px;
        background: #fff;
        color: #344054;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .import-field input:focus,
    .import-field select:focus,
    .import-field textarea:focus {
        border-color: #3157d5;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .09);
    }

    .import-field textarea {
        min-height: 105px;
        resize: vertical;
    }

    .import-field input:disabled,
    .import-field select:disabled {
        background: #f8fafc;
        cursor: not-allowed;
    }

    .import-field-hint {
        color: #98a2b3;
        font-size: 11px;
        line-height: 1.5;
    }

    .import-error {
        color: #d92d20;
        font-size: 12px;
    }

    .import-validation {
        padding: 14px 17px;
        margin-bottom: 22px;
        border: 1px solid #fecdca;
        border-radius: 10px;
        background: #fff5f4;
        color: #b42318;
        font-size: 13px;
    }

    .import-edit-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px 28px;
        border-top: 1px solid #edf0f5;
        background: #fcfcfd;
    }

    .import-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .import-btn-back {
        color: #475467;
        background: #f0f2f6;
    }

    .import-btn-back:hover {
        background: #e4e7ec;
    }

    .import-btn-save {
        color: white;
        background: #3157d5;
    }

    .import-btn-save:hover {
        background: #2446b5;
    }

    @media(max-width: 650px) {
        .import-edit-header {
            padding: 20px;
        }

        .import-edit-body {
            padding: 20px;
        }

        .import-edit-grid {
            grid-template-columns: 1fr;
        }

        .import-field.full {
            grid-column: auto;
        }

        .import-edit-footer {
            padding: 17px 20px;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .import-btn {
            width: 100%;
        }
    }
</style>

<div class="import-edit">

    <div class="mb-5">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('guru.schedules.index') }}"
               class="hover:text-blue-600">
                Jadwal Ujian
            </a>

            <span>/</span>

            <a href="{{ route('guru.schedules.imported.show', $schedule->id) }}"
               class="hover:text-blue-600">
                Detail Jadwal
            </a>

            <span>/</span>

            <span class="font-medium text-gray-700">
                Edit
            </span>
        </div>

        <h1 class="text-2xl font-bold text-gray-800">
            Edit Jadwal Ujian
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi jadwal ujian yang berasal dari jadwal induk sekolah.
        </p>
    </div>

    <div class="import-edit-card">

        <div class="import-edit-header">
            <h2>Informasi Pelaksanaan Ujian</h2>

            <p>
                Mata pelajaran dan tahun ajaran mengikuti data jadwal induk.
            </p>
        </div>

        <div class="import-edit-body">

            {{-- INFORMASI JADWAL --}}
            <div class="import-edit-info">
                <div class="import-edit-info-icon">
                    <i class="fas fa-info-circle"></i>
                </div>

                <div>
                    <strong>Jadwal Impor Sekolah</strong>

                    <p>
                        Form ini hanya mengubah kelas, tanggal, waktu,
                        ruang ujian, dan catatan. Paket ujian serta token
                        dikelola melalui halaman detail jadwal.
                    </p>
                </div>
            </div>

            {{-- VALIDASI --}}
            @if($errors->any())
                <div class="import-validation">
                    <strong>
                        Terdapat kesalahan pada data:
                    </strong>

                    <ul class="list-disc pl-5 mt-2 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM EDIT JADWAL IMPOR --}}
            <form
                action="{{ route('guru.schedules.imported.update', $schedule->id) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="import-edit-grid">

                    {{-- MATA PELAJARAN --}}
                    <div class="import-field full">
                        <label>Mata Pelajaran</label>

                        <input
                            type="text"
                            value="{{ $schedule->subject_name }}"
                            disabled
                        >

                        <span class="import-field-hint">
                            Mata pelajaran berasal dari jadwal induk dan tidak dapat diubah di sini.
                        </span>
                    </div>

                    {{-- KELAS --}}
                    <div class="import-field full">
                        <label for="class_room_id">
                            Kelas Tujuan <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="class_room_id"
                            id="class_room_id"
                            required
                        >
                            <option value="">
                                Pilih kelas tujuan
                            </option>

                            @foreach($classes as $class)
                                <option
                                    value="{{ $class->id }}"
                                    {{ (string) old('class_room_id', $schedule->class_room_id) === (string) $class->id ? 'selected' : '' }}
                                >
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>

                        <span class="import-field-hint">
                            Pilihan kelas dibatasi pada tahun ajaran jadwal ini.
                        </span>

                        @error('class_room_id')
                            <span class="import-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- TANGGAL --}}
                    <div class="import-field">
                        <label for="exam_date">
                            Tanggal Ujian <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="date"
                            name="exam_date"
                            id="exam_date"
                            value="{{ old('exam_date', $examDate) }}"
                            required
                        >

                        @error('exam_date')
                            <span class="import-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- RUANG --}}
                    <div class="import-field">
                        <label for="exam_room_id">
                            Ruang Ujian
                        </label>

                        <select
                            name="exam_room_id"
                            id="exam_room_id"
                        >
                            <option value="">
                                Belum ditentukan
                            </option>

                            @foreach($examRooms as $room)
                                <option
                                    value="{{ $room->id }}"
                                    {{ (string) old('exam_room_id', $schedule->exam_room_id) === (string) $room->id ? 'selected' : '' }}
                                >
                                    {{ $room->name }}
                                    @if(isset($room->location) && $room->location)
                                        — {{ $room->location }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('exam_room_id')
                            <span class="import-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- JAM MULAI --}}
                    <div class="import-field">
                        <label for="start_time">
                            Jam Mulai <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="time"
                            name="start_time"
                            id="start_time"
                            value="{{ old('start_time', $startTime) }}"
                            required
                        >

                        @error('start_time')
                            <span class="import-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- JAM SELESAI --}}
                    <div class="import-field">
                        <label for="end_time">
                            Jam Selesai <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="time"
                            name="end_time"
                            id="end_time"
                            value="{{ old('end_time', $endTime) }}"
                            required
                        >

                        @error('end_time')
                            <span class="import-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- CATATAN --}}
                    <div class="import-field full">
                        <label for="notes">
                            Catatan / Instruksi Ujian
                        </label>

                        <textarea
                            name="notes"
                            id="notes"
                            placeholder="Tambahkan catatan atau instruksi ujian jika diperlukan..."
                        >{{ old('notes', $schedule->notes) }}</textarea>

                        @error('notes')
                            <span class="import-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="import-edit-footer">

                    <a
                        href="{{ route('guru.schedules.imported.show', $schedule->id) }}"
                        class="import-btn import-btn-back"
                    >
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="import-btn import-btn-save"
                        onclick="return confirm('Simpan perubahan jadwal ujian ini?')"
                    >
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
