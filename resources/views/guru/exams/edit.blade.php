@extends('layouts.app')

@section('title', 'Edit Paket Ujian')
@section('page-title', 'Edit Paket Ujian')

@section('content')

<style>
    .exam-edit-page {
        max-width: 1050px;
        margin: 0 auto;
    }

    .exam-edit-heading {
        margin-bottom: 22px;
    }

    .exam-edit-heading h2 {
        margin: 0 0 6px;
        color: #202b40;
        font-size: 22px;
        font-weight: 800;
    }

    .exam-edit-heading p {
        margin: 0;
        color: #8992a3;
        font-size: 13px;
    }

    .exam-edit-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .exam-edit-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .exam-edit-card-header h3 {
        margin: 0 0 5px;
        color: #202b40;
        font-size: 15px;
        font-weight: 800;
    }

    .exam-edit-card-header p {
        margin: 0;
        color: #929bad;
        font-size: 11px;
    }

    .exam-edit-body {
        padding: 22px;
    }

    .exam-edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .exam-edit-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .exam-edit-field.full {
        grid-column: 1 / -1;
    }

    .exam-edit-field label {
        color: #465168;
        font-size: 12px;
        font-weight: 700;
    }

    .exam-edit-field label span {
        color: #dc5656;
    }

    .exam-edit-input,
    .exam-edit-select,
    .exam-edit-textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #dfe4ed;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #263248;
        font-family: inherit;
        font-size: 12px;
    }

    .exam-edit-input:focus,
    .exam-edit-select:focus,
    .exam-edit-textarea:focus {
        border-color: #3157d5;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .08);
    }

    .exam-edit-textarea {
        min-height: 90px;
        resize: vertical;
    }

    .exam-edit-error {
        color: #d04444;
        font-size: 11px;
    }

    .exam-edit-checkbox-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .exam-edit-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px;
        border: 1px solid #e7ebf2;
        border-radius: 9px;
        cursor: pointer;
    }

    .exam-edit-checkbox input {
        margin-top: 3px;
        accent-color: #3157d5;
    }

    .exam-edit-checkbox strong {
        display: block;
        color: #364258;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .exam-edit-checkbox small {
        display: block;
        color: #929bad;
        font-size: 10px;
        line-height: 1.5;
    }

    .exam-edit-info {
        padding: 13px 15px;
        border-radius: 9px;
        background: #eef3ff;
        color: #405b9e;
        font-size: 11px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .exam-edit-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 17px 22px;
        border-top: 1px solid #edf0f5;
    }

    .exam-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 17px;
        border-radius: 8px;
        border: none;
        background: #3157d5;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .exam-edit-btn:hover {
        background: #2445b4;
        color: #fff;
    }

    .exam-edit-btn.secondary {
        background: #f1f3f7;
        color: #58647a;
    }

    @media(max-width: 650px) {
        .exam-edit-grid,
        .exam-edit-checkbox-grid {
            grid-template-columns: 1fr;
        }

        .exam-edit-body {
            padding: 16px;
        }
    }
</style>

<div class="exam-edit-page">

    <div class="exam-edit-heading">
        <h2>Edit Paket Ujian</h2>
        <p>Perbarui informasi dan konfigurasi paket ujian.</p>
    </div>

    <div class="exam-edit-info">
        <strong>Status paket:</strong> {{ ucfirst($exam->status) }}
        <br>
        Jumlah soal saat ini: {{ $exam->total_questions }} soal.
        Jika Bank Soal diganti, daftar soal paket ini akan disesuaikan dengan soal aktif dari Bank Soal baru.
    </div>

    <form action="{{ route('guru.exams.update', $exam->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="exam-edit-card">
            <div class="exam-edit-card-header">
                <h3>Informasi Dasar</h3>
                <p>Informasi utama paket ujian.</p>
            </div>

            <div class="exam-edit-body">
                <div class="exam-edit-grid">

                    <div class="exam-edit-field full">
                        <label>Nama Paket Ujian <span>*</span></label>
                        <input
                            type="text"
                            name="title"
                            class="exam-edit-input"
                            value="{{ old('title', $exam->title) }}"
                            required
                        >
                        @error('title')
                            <div class="exam-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="exam-edit-field full">
                        <label>Deskripsi</label>
                        <textarea
                            name="description"
                            class="exam-edit-textarea"
                        >{{ old('description', $exam->description) }}</textarea>
                        @error('description')
                            <div class="exam-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="exam-edit-field">
                        <label>Mata Pelajaran <span>*</span></label>
                        <select
                            name="subject_id"
                            id="subject_id"
                            class="exam-edit-select"
                            required
                        >
                            <option value="">Pilih mata pelajaran</option>

                            @foreach($subjects as $subject)
                                <option
                                    value="{{ $subject->id }}"
                                    {{ old('subject_id', $exam->subject_id) == $subject->id ? 'selected' : '' }}
                                >
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <div class="exam-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="exam-edit-field">
                        <label>Bank Soal <span>*</span></label>
                        <select
                            name="question_bank_id"
                            id="question_bank_id"
                            class="exam-edit-select"
                            required
                        >
                            <option value="">Pilih Bank Soal</option>

                            @foreach($questionBanks as $bank)
                                <option
                                    value="{{ $bank->id }}"
                                    data-subject="{{ $bank->subject_id }}"
                                    {{ old('question_bank_id', $exam->question_bank_id) == $bank->id ? 'selected' : '' }}
                                >
                                    {{ $bank->name }} ({{ $bank->questions_count }} soal)
                                </option>
                            @endforeach
                        </select>
                        @error('question_bank_id')
                            <div class="exam-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="exam-edit-card">
            <div class="exam-edit-card-header">
                <h3>Pengaturan Ujian</h3>
                <p>Atur durasi, nilai kelulusan, dan tipe soal.</p>
            </div>

            <div class="exam-edit-body">
                <div class="exam-edit-grid">

                    <div class="exam-edit-field">
                        <label>Durasi Ujian (Menit) <span>*</span></label>
                        <input
                            type="number"
                            name="duration_minutes"
                            class="exam-edit-input"
                            min="1"
                            max="600"
                            value="{{ old('duration_minutes', $exam->duration_minutes) }}"
                            required
                        >
                        @error('duration_minutes')
                            <div class="exam-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="exam-edit-field">
                        <label>Nilai Kelulusan <span>*</span></label>
                        <input
                            type="number"
                            name="passing_grade"
                            class="exam-edit-input"
                            min="0"
                            max="100"
                            step="0.01"
                            value="{{ old('passing_grade', $exam->passing_grade) }}"
                            required
                        >
                        @error('passing_grade')
                            <div class="exam-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="exam-edit-field full">
                        <label>Tipe Soal <span>*</span></label>
                        <select name="question_type" class="exam-edit-select" required>
                            <option value="pilihan_ganda" {{ old('question_type', $exam->question_type) == 'pilihan_ganda' ? 'selected' : '' }}>
                                Pilihan Ganda
                            </option>
                            <option value="esai" {{ old('question_type', $exam->question_type) == 'esai' ? 'selected' : '' }}>
                                Esai
                            </option>
                            <option value="campuran" {{ old('question_type', $exam->question_type) == 'campuran' ? 'selected' : '' }}>
                                Campuran
                            </option>
                        </select>
                        @error('question_type')
                            <div class="exam-edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        <div class="exam-edit-card">
            <div class="exam-edit-card-header">
                <h3>Pengaturan Tambahan</h3>
                <p>Atur pengacakan soal dan tampilan hasil ujian.</p>
            </div>

            <div class="exam-edit-body">
                <div class="exam-edit-checkbox-grid">

                    <label class="exam-edit-checkbox">
                        <input
                            type="checkbox"
                            name="random_questions"
                            value="1"
                            {{ old('random_questions', $exam->random_questions) ? 'checked' : '' }}
                        >
                        <span>
                            <strong>Acak Urutan Soal</strong>
                            <small>Urutan soal diacak ketika ujian dikerjakan.</small>
                        </span>
                    </label>

                    <label class="exam-edit-checkbox">
                        <input
                            type="checkbox"
                            name="random_options"
                            value="1"
                            {{ old('random_options', $exam->random_options) ? 'checked' : '' }}
                        >
                        <span>
                            <strong>Acak Pilihan Jawaban</strong>
                            <small>Urutan pilihan jawaban dibuat berbeda.</small>
                        </span>
                    </label>

                    <label class="exam-edit-checkbox">
                        <input
                            type="checkbox"
                            name="show_result"
                            value="1"
                            {{ old('show_result', $exam->show_result) ? 'checked' : '' }}
                        >
                        <span>
                            <strong>Tampilkan Hasil</strong>
                            <small>Siswa dapat melihat hasil setelah ujian selesai.</small>
                        </span>
                    </label>

                    <label class="exam-edit-checkbox">
                        <input
                            type="checkbox"
                            name="show_answer"
                            value="1"
                            {{ old('show_answer', $exam->show_answer) ? 'checked' : '' }}
                        >
                        <span>
                            <strong>Tampilkan Pembahasan</strong>
                            <small>Siswa dapat melihat jawaban atau pembahasan.</small>
                        </span>
                    </label>

                </div>
            </div>
        </div>

        <div class="exam-edit-card">
            <div class="exam-edit-footer">
                <a href="{{ route('guru.exams.index') }}" class="exam-edit-btn secondary">
                    Batal
                </a>

                <button type="submit" class="exam-edit-btn">
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const subjectSelect = document.getElementById('subject_id');
    const bankSelect = document.getElementById('question_bank_id');

    if (!subjectSelect || !bankSelect) {
        return;
    }

    const allOptions = Array.from(bankSelect.options).slice(1);
    const originalBank = "{{ old('question_bank_id', $exam->question_bank_id) }}";

    function filterBanks() {
        const subjectId = subjectSelect.value;
        const selectedBank = bankSelect.value;

        allOptions.forEach(function (option) {
            const matches = subjectId &&
                option.dataset.subject === subjectId;

            option.hidden = !matches;
            option.disabled = !matches;
        });

        const selectedOption = allOptions.find(function (option) {
            return option.value === selectedBank &&
                option.dataset.subject === subjectId;
        });

        if (!selectedOption) {
            bankSelect.value = '';

            const previous = allOptions.find(function (option) {
                return option.value === originalBank &&
                    option.dataset.subject === subjectId;
            });

            if (previous) {
                bankSelect.value = originalBank;
            }
        }
    }

    subjectSelect.addEventListener('change', function () {
        bankSelect.value = '';
        filterBanks();
    });

    filterBanks();
});
</script>

@endsection