@extends('layouts.app')

@section('title', 'Edit Jadwal Ujian')
@section('page-title', 'Edit Jadwal Ujian')

@section('content')

<style>
    .schedule-form-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .schedule-form-card {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 13px;
        padding: 25px;
    }

    .schedule-form-heading {
        margin-bottom: 25px;
    }

    .schedule-form-heading h2 {
        margin: 0 0 7px;
        color: #172033;
        font-size: 21px;
    }

    .schedule-form-heading p {
        margin: 0;
        color: #8791a3;
        font-size: 13px;
    }

    .schedule-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 19px;
    }

    .schedule-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .schedule-field.full {
        grid-column: 1 / -1;
    }

    .schedule-field label {
        color: #344054;
        font-size: 13px;
        font-weight: 650;
    }

    .schedule-field input,
    .schedule-field select,
    .schedule-field textarea {
        width: 100%;
        box-sizing: border-box;
        border: 1px solid #dfe4ec;
        border-radius: 8px;
        padding: 11px 12px;
        color: #344054;
        background: white;
        font-size: 13px;
        outline: none;
    }

    .schedule-field input:focus,
    .schedule-field select:focus,
    .schedule-field textarea:focus {
        border-color: #3157d5;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .08);
    }

    .schedule-field textarea {
        min-height: 95px;
        resize: vertical;
    }

    .schedule-error {
        color: #c62828;
        font-size: 12px;
    }

    .schedule-checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #475467;
        font-size: 13px;
    }

    .schedule-checkbox input {
        width: 16px;
        height: 16px;
    }

    .schedule-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #edf0f4;
    }

    .schedule-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: 0;
        border-radius: 8px;
        padding: 11px 17px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
    }

    .schedule-btn-primary {
        background: #3157d5;
        color: white;
    }

    .schedule-btn-secondary {
        background: #f0f2f6;
        color: #475467;
    }

    .schedule-validation {
        padding: 13px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        background: #fff0f0;
        color: #b42318;
        font-size: 13px;
    }

    @media(max-width: 650px) {
        .schedule-form-grid {
            grid-template-columns: 1fr;
        }

        .schedule-field.full {
            grid-column: auto;
        }

        .schedule-form-card {
            padding: 18px;
        }
    }
</style>

<div class="schedule-form-page">

    <div class="schedule-form-card">

        <div class="schedule-form-heading">
            <h2>Edit Jadwal Ujian</h2>
            <p>Perbarui informasi pelaksanaan ujian.</p>
        </div>

        @if($errors->any())
            <div class="schedule-validation">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="margin:8px 0 0;padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('guru.schedules.update', $schedule->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="schedule-form-grid">

                <div class="schedule-field full">
                    <label for="exam_id">Paket Ujian *</label>

                    <select name="exam_id" id="exam_id" required>
                        <option value="">-- Pilih Paket Ujian --</option>

                        @foreach($exams as $exam)
                            <option
                                value="{{ $exam->id }}"
                                data-academic-year="{{ $exam->academic_year_id }}"
                                {{ old('exam_id', $schedule->exam_id) == $exam->id ? 'selected' : '' }}
                            >
                                {{ $exam->title }}
                                — {{ $exam->subject->name ?? 'Tanpa Mata Pelajaran' }}
                            </option>
                        @endforeach
                    </select>

                    @error('exam_id')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field full">
                    <label for="class_room_id">Kelas Tujuan *</label>

                    <select name="class_room_id" id="class_room_id" required>
                        <option value="">-- Pilih Kelas --</option>

                        @foreach($classes as $class)
                            <option
                                value="{{ $class->id }}"
                                data-academic-year="{{ $class->academic_year_id }}"
                                {{ old('class_room_id', $schedule->class_room_id) == $class->id ? 'selected' : '' }}
                            >
                                {{ $class->name }}
                                — {{ $class->academicYear->name ?? 'Tahun ajaran tidak diketahui' }}
                            </option>
                        @endforeach
                    </select>

                    @error('class_room_id')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field">
                    <label for="exam_date">Tanggal Ujian *</label>

                    <input
                        type="date"
                        name="exam_date"
                        id="exam_date"
                        value="{{ old('exam_date', \Carbon\Carbon::parse($schedule->exam_date)->format('Y-m-d')) }}"
                        required
                    >

                    @error('exam_date')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field">
                    <label for="exam_room_id">Ruang Ujian</label>

                    <select name="exam_room_id" id="exam_room_id">
                        <option value="">-- Tidak ditentukan --</option>

                        @foreach($examRooms as $room)
                            <option
                                value="{{ $room->id }}"
                                {{ old('exam_room_id', $schedule->exam_room_id) == $room->id ? 'selected' : '' }}
                            >
                                {{ $room->name }}
                                @if($room->location)
                                    — {{ $room->location }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('exam_room_id')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field">
                    <label for="start_time">Jam Mulai *</label>

                    <input
                        type="time"
                        name="start_time"
                        id="start_time"
                        value="{{ old('start_time', substr($schedule->start_time, 0, 5)) }}"
                        required
                    >

                    @error('start_time')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field">
                    <label for="end_time">Jam Selesai *</label>

                    <input
                        type="time"
                        name="end_time"
                        id="end_time"
                        value="{{ old('end_time', substr($schedule->end_time, 0, 5)) }}"
                        required
                    >

                    @error('end_time')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field full">
                    <label for="status">Status Jadwal</label>

                    <select name="status" id="status" required>
                        <option value="scheduled" {{ old('status', $schedule->status) == 'scheduled' ? 'selected' : '' }}>
                            Terjadwal
                        </option>
                        <option value="ongoing" {{ old('status', $schedule->status) == 'ongoing' ? 'selected' : '' }}>
                            Berlangsung
                        </option>
                        <option value="completed" {{ old('status', $schedule->status) == 'completed' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="cancelled" {{ old('status', $schedule->status) == 'cancelled' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>
                </div>

                <div class="schedule-field full">
                    <label for="token">Token Ujian</label>

                    <input
                        type="text"
                        name="token"
                        id="token"
                        value="{{ old('token', $schedule->token) }}"
                        maxlength="20"
                        placeholder="Kosongkan untuk menggunakan token otomatis"
                    >

                    @error('token')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field full">
                    <label class="schedule-checkbox">
                        <input
                            type="hidden"
                            name="token_required"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            name="token_required"
                            value="1"
                            {{ old('token_required', $schedule->token_required ? '1' : '0') == '1' ? 'checked' : '' }}
                        >

                        Wajib menggunakan token untuk mengikuti ujian
                    </label>
                </div>

                <div class="schedule-field full">
                    <label for="notes">Catatan</label>

                    <textarea
                        name="notes"
                        id="notes"
                        placeholder="Tambahkan instruksi atau catatan ujian (opsional)"
                    >{{ old('notes', $schedule->notes) }}</textarea>

                    @error('notes')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="schedule-form-actions">
                <a
                    href="{{ route('guru.schedules.index') }}"
                    class="schedule-btn schedule-btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="schedule-btn schedule-btn-primary"
                >
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const examSelect = document.getElementById('exam_id');
    const classSelect = document.getElementById('class_room_id');

    function filterClasses() {
        const selectedExam = examSelect.options[examSelect.selectedIndex];
        const academicYear = selectedExam
            ? selectedExam.getAttribute('data-academic-year')
            : null;

        Array.from(classSelect.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
                return;
            }

            const classYear = option.getAttribute('data-academic-year');
            const matches = !academicYear || classYear === academicYear;

            option.hidden = !matches;

            if (!matches && option.selected) {
                classSelect.value = '';
            }
        });
    }

    examSelect.addEventListener('change', filterClasses);
    filterClasses();
});
</script>

@endsection