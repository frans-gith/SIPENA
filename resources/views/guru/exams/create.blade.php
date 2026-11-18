
@extends('layouts.app')

@section('title', 'Buat Paket Ujian')
@section('page-title', 'Buat Paket Ujian')

@section('content')

@php
    $selectedSubject = old('subject_id');

    if (!$selectedSubject && $subjects->count() === 1) {
        $selectedSubject = (string) $subjects->first()->id;
    }

    $selectedBank = old('question_bank_id');
    $defaultExamDuration = $defaultExamDuration ?? 60;
@endphp

<style>
    .exam-form-page {
        max-width: 1050px;
        margin: 0 auto;
    }

    .exam-form-heading {
        margin-bottom: 22px;
    }

    .exam-form-heading h2 {
        margin: 0 0 6px;
        color: #202b40;
        font-size: 22px;
        font-weight: 800;
    }

    .exam-form-heading p {
        margin: 0;
        color: #8992a3;
        font-size: 13px;
    }

    .exam-form-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .exam-form-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .exam-form-card-header h3 {
        margin: 0 0 5px;
        color: #202b40;
        font-size: 15px;
        font-weight: 800;
    }

    .exam-form-card-header p {
        margin: 0;
        color: #929bad;
        font-size: 11px;
    }

    .exam-form-card-body {
        padding: 22px;
    }

    .exam-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .exam-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .exam-field.full {
        grid-column: 1 / -1;
    }

    .exam-field label {
        color: #465168;
        font-size: 12px;
        font-weight: 700;
    }

    .exam-field label span {
        color: #dc5656;
    }

    .exam-input,
    .exam-select,
    .exam-textarea {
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
        transition: .2s;
    }

    .exam-input:focus,
    .exam-select:focus,
    .exam-textarea:focus {
        border-color: #3157d5;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .08);
    }

    .exam-textarea {
        min-height: 90px;
        resize: vertical;
    }

    .exam-hint {
        color: #929bad;
        font-size: 10px;
        line-height: 1.5;
    }

    .exam-error {
        color: #d04444;
        font-size: 11px;
    }

    .exam-checkbox-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .exam-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px;
        border: 1px solid #e7ebf2;
        border-radius: 9px;
        cursor: pointer;
    }

    .exam-checkbox input {
        margin-top: 3px;
        accent-color: #3157d5;
    }

    .exam-checkbox strong {
        display: block;
        color: #364258;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .exam-checkbox small {
        display: block;
        color: #929bad;
        font-size: 10px;
        line-height: 1.5;
    }

    .exam-info {
        padding: 13px 15px;
        border-radius: 9px;
        background: #eef3ff;
        color: #405b9e;
        font-size: 11px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .exam-category-info {
        padding: 13px 15px;
        border-radius: 9px;
        background: #f5f7fb;
        border: 1px solid #e7ebf2;
        color: #536078;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 3px;
    }

    .exam-category-info strong {
        color: #263248;
    }

    .exam-category-info.asas {
        background: #eff6ff;
        border-color: #d7e6ff;
        color: #3157a4;
    }

    .exam-category-info.trial {
        background: #f8f7ff;
        border-color: #e7e2ff;
        color: #6655a5;
    }

    .exam-bank-info {
        display: none;
        padding: 13px 15px;
        border: 1px solid #d8e5ff;
        background: #f3f7ff;
        color: #405b9e;
        border-radius: 9px;
        margin-top: 10px;
        font-size: 11px;
        line-height: 1.7;
    }

    .exam-bank-info strong {
        color: #263f83;
    }

    .exam-bank-empty {
        padding: 12px;
        border-radius: 8px;
        background: #fff7ed;
        color: #9a681f;
        font-size: 11px;
        line-height: 1.6;
    }

    .exam-form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 17px 22px;
        border-top: 1px solid #edf0f5;
    }

    .exam-btn {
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

    .exam-btn:hover {
        background: #2445b4;
        color: #fff;
    }

    .exam-btn.secondary {
        background: #f1f3f7;
        color: #58647a;
    }

    .exam-btn.secondary:hover {
        background: #e6eaf1;
    }

    .exam-no-year {
        padding: 14px;
        border-radius: 8px;
        background: #fff4e5;
        color: #9a681f;
        font-size: 12px;
        margin-bottom: 18px;
    }

    @media(max-width: 650px) {
        .exam-form-grid,
        .exam-checkbox-grid {
            grid-template-columns: 1fr;
        }

        .exam-form-card-body {
            padding: 16px;
        }

        .exam-form-footer {
            padding: 15px;
        }
    }
</style>

<div class="exam-form-page">

    <div class="exam-form-heading">
        <h2>Buat Paket Ujian Baru</h2>
        <p>Lengkapi informasi ujian dan pilih Bank Soal yang akan digunakan.</p>
    </div>

    @if(!$academicYear)

        <div class="exam-no-year">
            <strong>Tahun ajaran aktif belum tersedia.</strong>
            <br>
            Silakan aktifkan tahun ajaran terlebih dahulu sebelum membuat paket ujian.
        </div>

    @else

        <div class="exam-info">
            <strong>Tahun Ajaran Aktif:</strong>
            {{ $academicYear->name }}
            <br>
            Soal aktif dari Bank Soal yang dipilih akan dimasukkan ke paket ujian.
        </div>

        <form action="{{ route('guru.exams.store') }}" method="POST">
            @csrf

            {{-- INFORMASI DASAR --}}
            <div class="exam-form-card">

                <div class="exam-form-card-header">
                    <h3>Informasi Dasar</h3>
                    <p>Informasi utama paket ujian yang akan dibuat.</p>
                </div>

                <div class="exam-form-card-body">

                    <div class="exam-form-grid">

                        <div class="exam-field full">
                            <label>Nama Paket Ujian <span>*</span></label>

                            <input
                                type="text"
                                name="title"
                                class="exam-input"
                                value="{{ old('title') }}"
                                placeholder="Contoh: ASAS Gasal Informatika"
                                required
                            >

                            @error('title')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- KATEGORI PAKET --}}
                        <div class="exam-field full">
                            <label>Kategori Paket Ujian <span>*</span></label>

                            <select
                                name="package_type"
                                id="package_type"
                                class="exam-select"
                                required
                            >
                                <option
                                    value="uji_coba"
                                    {{ old('package_type', 'uji_coba') === 'uji_coba' ? 'selected' : '' }}
                                >
                                    Uji Coba
                                </option>

                                <option
                                    value="asas"
                                    {{ old('package_type') === 'asas' ? 'selected' : '' }}
                                >
                                    ASAS
                                </option>
                            </select>

                            <div
                                class="exam-category-info trial"
                                id="category-info"
                            >
                                <strong>Uji Coba</strong>
                                <br>
                                Paket ini digunakan untuk latihan, simulasi, atau pengujian sistem.
                                Paket kategori ini tidak akan ditawarkan sebagai paket ASAS pada jadwal impor ASAS.
                            </div>

                            @error('package_type')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="exam-field full">
                            <label>Deskripsi</label>

                            <textarea
                                name="description"
                                class="exam-textarea"
                                placeholder="Tuliskan keterangan atau petunjuk ujian..."
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- MATA PELAJARAN --}}
                        <div class="exam-field">

                            <label>Mata Pelajaran <span>*</span></label>

                            <select
                                name="subject_id"
                                id="subject_id"
                                class="exam-select"
                                required
                            >
                                <option value="">Pilih mata pelajaran</option>

                                @foreach($subjects as $subject)
                                    <option
                                        value="{{ $subject->id }}"
                                        {{ (string) $selectedSubject === (string) $subject->id ? 'selected' : '' }}
                                    >
                                        {{ $subject->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('subject_id')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- BANK SOAL --}}
                        <div class="exam-field">

                            <label>Bank Soal <span>*</span></label>

                            <select
                                name="question_bank_id"
                                id="question_bank_id"
                                class="exam-select"
                                data-old-bank="{{ $selectedBank }}"
                                required
                            >
                                <option value="">Pilih Bank Soal</option>

                                @foreach($questionBanks as $bank)
                                    <option
                                        value="{{ $bank->id }}"
                                        data-subject="{{ $bank->subject_id }}"
                                        data-count="{{ $bank->questions_count }}"
                                        {{ (string) $selectedBank === (string) $bank->id ? 'selected' : '' }}
                                    >
                                        {{ $bank->name }} ({{ $bank->questions_count }} soal)
                                    </option>
                                @endforeach

                            </select>

                            <div class="exam-hint" id="bank-hint">
                                Pilih mata pelajaran untuk melihat Bank Soal yang tersedia.
                            </div>

                            <div class="exam-bank-info" id="bank-info">
                                <strong id="bank-info-name"></strong>
                                <br>
                                Jumlah soal aktif:
                                <strong id="bank-info-count">0</strong>
                                soal
                            </div>

                            @if($questionBanks->isEmpty())
                                <div class="exam-bank-empty">
                                    Belum ada Bank Soal aktif milik Anda.
                                    Silakan buat Bank Soal terlebih dahulu.
                                </div>
                            @endif

                            @error('question_bank_id')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>

                </div>
            </div>

            {{-- PENGATURAN UJIAN --}}
            <div class="exam-form-card">

                <div class="exam-form-card-header">
                    <h3>Pengaturan Ujian</h3>
                    <p>Atur durasi, nilai kelulusan, dan tipe soal.</p>
                </div>

                <div class="exam-form-card-body">

                    <div class="exam-form-grid">

                        <div class="exam-field">
                            <label>Durasi Ujian (Menit) <span>*</span></label>

                            <input
                                type="number"
                                name="duration_minutes"
                                class="exam-input"
                                min="1"
                                max="600"
                                value="{{ old('duration_minutes', $defaultExamDuration) }}"
                                required
                            >

                            <div class="exam-hint">
                                Durasi awal mengikuti pengaturan Admin ({{ $defaultExamDuration }} menit).
                                Guru tetap dapat mengubah durasi sesuai kebutuhan ujian.
                            </div>

                            @error('duration_minutes')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="exam-field">
                            <label>Nilai Kelulusan <span>*</span></label>

                            <input
                                type="number"
                                name="passing_grade"
                                class="exam-input"
                                min="0"
                                max="100"
                                step="0.01"
                                value="{{ old('passing_grade', 75) }}"
                                required
                            >

                            @error('passing_grade')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="exam-field full">
                            <label>Tipe Soal <span>*</span></label>

                            <select name="question_type" class="exam-select" required>
                                <option value="pilihan_ganda" {{ old('question_type', 'pilihan_ganda') == 'pilihan_ganda' ? 'selected' : '' }}>
                                    Pilihan Ganda
                                </option>

                                <option value="esai" {{ old('question_type') == 'esai' ? 'selected' : '' }}>
                                    Esai
                                </option>

                                <option value="campuran" {{ old('question_type') == 'campuran' ? 'selected' : '' }}>
                                    Campuran
                                </option>
                            </select>

                            @error('question_type')
                                <div class="exam-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                </div>
            </div>

            {{-- PENGATURAN TAMBAHAN --}}
            <div class="exam-form-card">

                <div class="exam-form-card-header">
                    <h3>Pengaturan Tambahan</h3>
                    <p>Atur perilaku soal dan informasi hasil ujian.</p>
                </div>

                <div class="exam-form-card-body">

                    <div class="exam-checkbox-grid">

                        <label class="exam-checkbox">
                            <input
                                type="checkbox"
                                name="random_questions"
                                value="1"
                                {{ old('random_questions') ? 'checked' : '' }}
                            >

                            <span>
                                <strong>Acak Urutan Soal</strong>
                                <small>Urutan soal diacak ketika ujian dikerjakan.</small>
                            </span>
                        </label>

                        <label class="exam-checkbox">
                            <input
                                type="checkbox"
                                name="random_options"
                                value="1"
                                {{ old('random_options') ? 'checked' : '' }}
                            >

                            <span>
                                <strong>Acak Pilihan Jawaban</strong>
                                <small>Urutan pilihan jawaban dibuat berbeda.</small>
                            </span>
                        </label>

                        <label class="exam-checkbox">
                            <input
                                type="checkbox"
                                name="show_result"
                                value="1"
                                {{ old('show_result') ? 'checked' : '' }}
                            >

                            <span>
                                <strong>Tampilkan Hasil</strong>
                                <small>Siswa dapat melihat hasil ujian setelah selesai.</small>
                            </span>
                        </label>

                        <label class="exam-checkbox">
                            <input
                                type="checkbox"
                                name="show_answer"
                                value="1"
                                {{ old('show_answer') ? 'checked' : '' }}
                            >

                            <span>
                                <strong>Tampilkan Pembahasan</strong>
                                <small>Siswa dapat melihat jawaban atau pembahasan.</small>
                            </span>
                        </label>

                    </div>

                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="exam-form-card">

                <div class="exam-form-footer">

                    <a
                        href="{{ route('guru.exams.index') }}"
                        class="exam-btn secondary"
                    >
                        Batal
                    </a>

                    <button type="submit" class="exam-btn">
                        Simpan Paket Ujian
                    </button>

                </div>

            </div>

        </form>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const subjectSelect = document.getElementById('subject_id');
    const bankSelect = document.getElementById('question_bank_id');
    const bankHint = document.getElementById('bank-hint');

    const bankInfo = document.getElementById('bank-info');
    const bankInfoName = document.getElementById('bank-info-name');
    const bankInfoCount = document.getElementById('bank-info-count');

    const categorySelect = document.getElementById('package_type');
    const categoryInfo = document.getElementById('category-info');

    if (categorySelect && categoryInfo) {

        function updateCategoryInfo() {

            if (categorySelect.value === 'asas') {

                categoryInfo.className = 'exam-category-info asas';

                categoryInfo.innerHTML =
                    '<strong>ASAS</strong><br>' +
                    'Paket ini ditujukan untuk Asesmen Sumatif Akhir Semester. ' +
                    'Paket ASAS akan tersedia untuk dipilih pada pengaturan jadwal impor ASAS.';

            } else {

                categoryInfo.className = 'exam-category-info trial';

                categoryInfo.innerHTML =
                    '<strong>Uji Coba</strong><br>' +
                    'Paket ini digunakan untuk latihan, simulasi, atau pengujian sistem. ' +
                    'Paket kategori ini tidak akan ditawarkan sebagai paket ASAS pada jadwal impor ASAS.';

            }
        }

        categorySelect.addEventListener('change', updateCategoryInfo);
        updateCategoryInfo();
    }

    if (!subjectSelect || !bankSelect) {
        return;
    }

    const allOptions = Array.from(bankSelect.options).slice(1);

    const oldBank = bankSelect.getAttribute('data-old-bank') || '';

    function updateBankInfo() {

        const selectedOption = bankSelect.options[bankSelect.selectedIndex];

        if (
            !selectedOption ||
            !selectedOption.value ||
            selectedOption.disabled
        ) {
            bankInfo.style.display = 'none';
            return;
        }

        bankInfoName.textContent = selectedOption.textContent.trim();
        bankInfoCount.textContent = selectedOption.dataset.count || '0';

        bankInfo.style.display = 'block';
    }

    function filterBanks(preserveSelection) {

        const subjectId = subjectSelect.value;

        const previousBank = preserveSelection
            ? bankSelect.value
            : '';

        let visibleCount = 0;

        allOptions.forEach(function (option) {

            const matches =
                subjectId !== '' &&
                option.dataset.subject === subjectId;

            option.hidden = !matches;
            option.disabled = !matches;

            if (matches) {
                visibleCount++;
            }

        });

        let bankToSelect = previousBank || oldBank;

        const matchingOption = allOptions.find(function (option) {
            return option.value === bankToSelect &&
                option.dataset.subject === subjectId &&
                !option.disabled;
        });

        bankSelect.value = matchingOption ? matchingOption.value : '';

        if (!subjectId) {

            bankHint.textContent =
                'Pilih mata pelajaran terlebih dahulu.';

        } else if (visibleCount === 0) {

            bankHint.textContent =
                'Belum ada Bank Soal aktif untuk mata pelajaran ini.';

        } else {

            bankHint.textContent =
                visibleCount + ' Bank Soal tersedia untuk mata pelajaran ini.';

        }

        updateBankInfo();
    }

    subjectSelect.addEventListener('change', function () {
        filterBanks(false);
    });

    bankSelect.addEventListener('change', function () {
        updateBankInfo();
    });

    filterBanks(false);

});
</script>

@endsection
