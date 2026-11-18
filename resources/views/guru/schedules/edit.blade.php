 @extends('layouts.app')

@section('title', 'Edit Jadwal Ujian')
@section('page-title', 'Edit Jadwal Ujian')

@section('content')

@php
    $selectedExamId = old('exam_id', $schedule->exam_id);
    $selectedClassId = old('class_room_id', $schedule->class_room_id);

    $selectedStatus = old('status', $schedule->status);

    $examDate = old(
        'exam_date',
        $schedule->exam_date
            ? \Illuminate\Support\Carbon::parse($schedule->exam_date)->format('Y-m-d')
            : ''
    );

    $startTime = old('start_time', substr((string) $schedule->start_time, 0, 5));
    $endTime = old('end_time', substr((string) $schedule->end_time, 0, 5));

    $tokenRequiredValue = old(
        'token_required',
        $schedule->token_required ? '1' : '0'
    );
@endphp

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

    .schedule-field input[readonly] {
        background: #f8f9fc;
        color: #3157d5;
        font-weight: 650;
        cursor: default;
    }

    .schedule-field textarea {
        min-height: 95px;
        resize: vertical;
    }

    .schedule-error {
        color: #c62828;
        font-size: 12px;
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

    .schedule-token-wrapper {
        display: flex;
        gap: 9px;
        align-items: stretch;
    }

    .schedule-token-wrapper input {
        flex: 1;
        min-width: 0;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 700;
    }

    .schedule-token-button {
        border: 1px solid #dfe4ec;
        background: #f8f9fc;
        color: #3157d5;
        padding: 0 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        white-space: nowrap;
    }

    .schedule-token-button:hover {
        background: #eef2ff;
        border-color: #3157d5;
    }

    .schedule-token-info {
        color: #8791a3;
        font-size: 12px;
        line-height: 1.6;
    }

    .schedule-token-status {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 14px;
        background: #f5f7ff;
        border: 1px solid #e1e7ff;
        border-radius: 8px;
        color: #3157d5;
        font-size: 12px;
    }

    .schedule-token-status input {
        width: 16px;
        height: 16px;
        margin: 0;
        accent-color: #3157d5;
    }

    .schedule-token-status label {
        margin: 0;
        color: #3157d5;
    }

    .schedule-btn:disabled {
        opacity: .5;
        cursor: not-allowed;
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

        .schedule-token-wrapper {
            flex-wrap: wrap;
        }

        .schedule-token-wrapper input {
            width: 100%;
            flex-basis: 100%;
        }

        .schedule-token-button {
            min-height: 40px;
        }
    }
</style>

<div class="schedule-form-page">

    <div class="schedule-form-card">

        <div class="schedule-form-heading">
            <h2>Edit Jadwal Ujian</h2>
            <p>Perbarui informasi pelaksanaan ujian untuk kelas yang dipilih.</p>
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

        @if($exams->isEmpty())
            <div class="schedule-validation">
                Tidak ada Paket Ujian yang tersedia untuk akun Guru ini.
            </div>
        @endif

        @if($classes->isEmpty())
            <div class="schedule-validation">
                Belum ada data kelas yang tersedia.
            </div>
        @endif

        <form
            action="{{ route('guru.schedules.update', $schedule->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            {{-- Pertahankan ruang ujian yang sudah tersimpan --}}
            <input
                type="hidden"
                name="exam_room_id"
                value="{{ old('exam_room_id', $schedule->exam_room_id) }}"
            >

            <div class="schedule-form-grid">

                <div class="schedule-field full">
                    <label for="exam_id">Paket Ujian *</label>

                    <select name="exam_id" id="exam_id" required>
                        <option value="">-- Pilih Paket Ujian --</option>

                        @foreach($exams as $exam)
                            <option
                                value="{{ $exam->id }}"
                                data-academic-year="{{ $exam->academic_year_id }}"
                                {{ (string) $selectedExamId === (string) $exam->id ? 'selected' : '' }}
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
                                data-class-name="{{ $class->name }}"
                                {{ (string) $selectedClassId === (string) $class->id ? 'selected' : '' }}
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

                <div class="schedule-field full">
                    <label for="room_preview">Ruang Ujian</label>

                    <input
                        type="text"
                        id="room_preview"
                        value=""
                        placeholder="Pilih kelas terlebih dahulu"
                        readonly
                    >

                    <small style="color:#8791a3;font-size:12px;">
                        Ruang ujian otomatis mengikuti kelas tujuan.
                    </small>
                </div>

                <div class="schedule-field">
                    <label for="exam_date">Tanggal Ujian *</label>

                    <input
                        type="date"
                        name="exam_date"
                        id="exam_date"
                        value="{{ $examDate }}"
                        required
                    >

                    @error('exam_date')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field">
                    <label for="start_time">Jam Mulai *</label>

                    <input
                        type="time"
                        name="start_time"
                        id="start_time"
                        value="{{ $startTime }}"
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
                        value="{{ $endTime }}"
                        required
                    >

                    @error('end_time')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field full">
                    <label for="status">Status Jadwal</label>

                    <select name="status" id="status" required>
                        <option value="scheduled" {{ $selectedStatus === 'scheduled' ? 'selected' : '' }}>
                            Terjadwal
                        </option>

                        <option value="ongoing" {{ $selectedStatus === 'ongoing' ? 'selected' : '' }}>
                            Berlangsung
                        </option>

                        <option value="finished" {{ $selectedStatus === 'finished' ? 'selected' : '' }}>
                            Selesai
                        </option>

                        <option value="cancelled" {{ $selectedStatus === 'cancelled' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>

                    @error('status')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- PENGATURAN TOKEN UJIAN --}}

                <div class="schedule-field full">
                    <label for="token">Token Ujian</label>

                    <div class="schedule-token-wrapper">
                        <input
                            type="password"
                            name="token"
                            id="token"
                            value="{{ old('token', $schedule->token) }}"
                            maxlength="20"
                            placeholder="Contoh: BIO2026"
                            autocomplete="off"
                        >

                        <button
                            type="button"
                            class="schedule-token-button"
                            id="generateToken"
                        >
                            <span>⟳</span> Buat Token
                        </button>

                        <button
                            type="button"
                            class="schedule-token-button"
                            id="toggleToken"
                        >
                            Lihat Token
                        </button>
                    </div>

                    <small class="schedule-token-info">
                        Token lama akan tetap digunakan jika tidak diubah.
                        Kamu dapat memasukkan token baru atau membuat token otomatis.
                    </small>

                    @error('token')
                        <span class="schedule-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="schedule-field full">
                    <div class="schedule-token-status">
                        <input
                            type="hidden"
                            name="token_required"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            name="token_required"
                            id="token_required"
                            value="1"
                            {{ (string) $tokenRequiredValue === '1' ? 'checked' : '' }}
                        >

                        <label for="token_required">
                            Wajib menggunakan token untuk mengikuti ujian
                        </label>
                    </div>

                    <small class="schedule-token-info" id="tokenRequiredInfo">
                        Siswa harus memasukkan token sebelum dapat mengerjakan ujian.
                    </small>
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
                    {{ $exams->isEmpty() || $classes->isEmpty() ? 'disabled' : '' }}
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
    const roomPreview = document.getElementById('room_preview');

    const tokenInput = document.getElementById('token');
    const generateTokenButton = document.getElementById('generateToken');
    const toggleTokenButton = document.getElementById('toggleToken');

    const tokenRequired = document.getElementById('token_required');
    const tokenRequiredInfo = document.getElementById('tokenRequiredInfo');

    // RUANG UJIAN OTOMATIS

    function updateRoomPreview() {
        const selectedClass = classSelect.options[classSelect.selectedIndex];

        if (!selectedClass || !selectedClass.value) {
            roomPreview.value = '';
            roomPreview.placeholder = 'Pilih kelas terlebih dahulu';
            return;
        }

        const className = selectedClass.getAttribute('data-class-name');

        roomPreview.value = className || selectedClass.text.trim();
    }

    // FILTER KELAS BERDASARKAN TAHUN AJARAN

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

        updateRoomPreview();
    }

    // MEMBUAT TOKEN OTOMATIS

    function generateToken() {
        const characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        let token = '';

        for (let i = 0; i < 6; i++) {
            token += characters.charAt(
                Math.floor(Math.random() * characters.length)
            );
        }

        tokenInput.value = token;
    }

    generateTokenButton.addEventListener('click', generateToken);

    // TAMPILKAN / SEMBUNYIKAN TOKEN

    toggleTokenButton.addEventListener('click', function () {
        if (tokenInput.type === 'password') {
            tokenInput.type = 'text';
            toggleTokenButton.textContent = 'Sembunyikan Token';
        } else {
            tokenInput.type = 'password';
            toggleTokenButton.textContent = 'Lihat Token';
        }
    });

    // STATUS WAJIB TOKEN

    function updateTokenStatus() {
        if (tokenRequired.checked) {
            tokenRequiredInfo.textContent =
                'Siswa harus memasukkan token sebelum dapat mengerjakan ujian.';

            tokenRequiredInfo.style.color = '#3157d5';
        } else {
            tokenRequiredInfo.textContent =
                'Siswa dapat langsung mengerjakan ujian tanpa memasukkan token.';

            tokenRequiredInfo.style.color = '#8791a3';
        }
    }

    tokenRequired.addEventListener('change', updateTokenStatus);

    // EVENT UTAMA

    examSelect.addEventListener('change', filterClasses);
    classSelect.addEventListener('change', updateRoomPreview);

    filterClasses();
    updateRoomPreview();
    updateTokenStatus();

});
</script>

@endsection