
@extends('layouts.app')

@section('title', 'Edit Bank Soal')
@section('page-title', 'Edit Bank Soal')

@section('content')
@php
    $editorText = '';
    $existingQuestionData = [];

    foreach ($questions as $index => $question) {
        $editorText .= ($index + 1) . '. ' . $question->question_text . "\n";

        foreach ($question->options as $option) {
            $editorText .= $option->option_label . '. ' . $option->option_text . "\n";
        }

        $correctOption = $question->options->firstWhere('is_correct', true);

        $editorText .= 'Kunci: ' . ($correctOption->option_label ?? '') . "\n";
        $editorText .= 'Pembahasan: ' . ($question->explanation ?? '') . "\n";
        $editorText .= 'Nilai: ' . ($question->score ?? 1) . "\n";
        $editorText .= 'Kesulitan: ' . ($question->difficulty ?? 'sedang') . "\n";
        $editorText .= 'ID: ' . $question->id . "\n\n";

        $existingQuestionData[] = [
            'id' => (int) $question->id,
            'media' => $question->question_image,
            'media_type' => $question->question_media_type,
        ];
    }

    $editorText = old('bulk_questions', $editorText);

    $existingQuestionJson = json_encode(
        $existingQuestionData,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    );
@endphp

<div class="qb-page">

    <div class="qb-heading">
        <div>
            <a href="{{ route('guru.question-banks.show', $bank->id) }}" class="qb-back">
                ← Kembali ke Detail Bank Soal
            </a>

            <h1>Edit Bank Soal</h1>

            <p>
                Ubah teks soal, pilihan jawaban, kunci jawaban,
                pembahasan, nilai, dan media.
            </p>
        </div>

        <div class="qb-heading-icon">✎</div>
    </div>

    @if ($errors->any())
        <div class="qb-alert">
            <strong>Bank soal belum dapat diperbarui.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="qb-alert">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="qb-success">
            {{ session('success') }}
        </div>
    @endif

    <form
        action="{{ route('guru.question-banks.update', $bank->id) }}"
        method="POST"
        enctype="multipart/form-data"
        id="questionBankForm"
    >
        @csrf
        @method('PUT')

        {{-- INFORMASI BANK SOAL --}}
        <section class="qb-card">

            <div class="qb-section-heading">
                <span class="qb-step">01</span>

                <div>
                    <h2>Informasi Bank Soal</h2>
                    <p>Perbarui informasi dasar bank soal.</p>
                </div>
            </div>

            <div class="qb-grid">

                <div class="qb-field">
                    <label>Nama Bank Soal <span>*</span></label>

                    <input
                        type="text"
                        name="name"
                        maxlength="150"
                        value="{{ old('name', $bank->name) }}"
                        placeholder="Nama bank soal"
                        required
                    >
                </div>

                <div class="qb-field">
                    <label>Mata Pelajaran <span>*</span></label>

                    <select name="subject_id" required>
                        <option value="">Pilih mata pelajaran</option>

                        @foreach ($subjects as $subject)
                            <option
                                value="{{ $subject->id }}"
                                {{ old('subject_id', $bank->subject_id) == $subject->id ? 'selected' : '' }}
                            >
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="qb-field">
                    <label>Tingkat Kesulitan <span>*</span></label>

                    <select name="difficulty" required>
                        @foreach ([
                            'campuran' => 'Campuran',
                            'mudah' => 'Mudah',
                            'sedang' => 'Sedang',
                            'sulit' => 'Sulit'
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                {{ old('difficulty', $bank->difficulty) == $value ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="qb-field">
                    <label>Status Bank Soal <span>*</span></label>

                    <select name="is_active" required>
                        <option
                            value="1"
                            {{ (string) old('is_active', $bank->is_active) === '1' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="0"
                            {{ (string) old('is_active', $bank->is_active) === '0' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="qb-field qb-full">
                    <label>Deskripsi Bank Soal</label>

                    <textarea
                        name="description"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tuliskan deskripsi bank soal..."
                    >{{ old('description', $bank->description) }}</textarea>
                </div>

            </div>
        </section>

        {{-- EDITOR PERTANYAAN --}}
        <section class="qb-card">

            <div class="qb-section-heading">
                <span class="qb-step">02</span>

                <div>
                    <h2>Editor Pertanyaan</h2>
                    <p>
                        Kamu dapat mengubah soal lama, kunci jawaban,
                        pilihan, atau menambahkan soal baru.
                    </p>
                </div>
            </div>

            <div class="qb-format">

                <div class="qb-format-heading">
                    <strong>Format penulisan soal</strong>
                    <span>EDITOR SOAL</span>
                </div>

                <pre>1. Apa ibu kota Indonesia?
A. Bandung
B. Jakarta
C. Surabaya
D. Semarang
Kunci: B
Pembahasan: Jakarta merupakan ibu kota Indonesia.
Nilai: 1
Kesulitan: mudah
ID: 123</pre>

                <div class="qb-format-note">
                    Ubah teks pertanyaan, pilihan, dan Kunci sesuai kebutuhan.
                    Baris ID pada soal lama jangan dihapus.
                    Soal baru tidak perlu menggunakan ID.
                </div>

            </div>

            <div class="qb-field">
                <label>Daftar Pertanyaan <span>*</span></label>

                <textarea
                    id="bulkQuestions"
                    rows="22"
                    spellcheck="false"
                    placeholder="1. Tuliskan pertanyaan...
A. Pilihan pertama
B. Pilihan kedua
C. Pilihan ketiga
D. Pilihan keempat
Kunci: A
Pembahasan: Penjelasan jawaban
Nilai: 1
Kesulitan: sedang"
                >{{ $editorText }}</textarea>

                <div class="qb-footer">
                    <span>
                        Kunci jawaban dapat diubah melalui baris Kunci.
                    </span>

                    <span id="characterCount">0 karakter</span>
                </div>
            </div>

            <div class="qb-actions">
                <button
                    type="button"
                    id="parseQuestions"
                    class="qb-button qb-button-primary"
                >
                    ⚡ Proses dan Periksa Soal
                </button>

                <span id="parseStatus">
                    Proses soal sebelum menyimpan perubahan.
                </span>
            </div>

            <div id="parseErrors" class="qb-errors" hidden></div>

        </section>

        {{-- PRATINJAU --}}
        <section class="qb-card">

            <div class="qb-section-heading">
                <span class="qb-step">03</span>

                <div>
                    <h2>Pratinjau dan Media Soal</h2>
                    <p>
                        Periksa hasil perubahan sebelum disimpan.
                    </p>
                </div>

                <strong id="totalQuestions">
                    {{ $questions->count() }} soal
                </strong>
            </div>

            <div id="questionPreview" class="qb-preview-list"></div>

        </section>

        {{-- PENGATURAN --}}
        <section class="qb-card">

            <div class="qb-section-heading">
                <span class="qb-step">04</span>

                <div>
                    <h2>Pengaturan Soal</h2>
                    <p>
                        Atur perilaku soal ketika digunakan dalam ujian.
                    </p>
                </div>
            </div>

            <label class="qb-switch-row">
                <span>
                    <strong>Acak urutan soal</strong>
                    <small>
                        Urutan pertanyaan diacak ketika ujian berlangsung.
                    </small>
                </span>

                <input
                    type="checkbox"
                    name="shuffle_questions"
                    value="1"
                    {{ old('shuffle_questions', $bank->shuffle_questions) ? 'checked' : '' }}
                >

                <span class="qb-switch"></span>
            </label>

            <label class="qb-switch-row">
                <span>
                    <strong>Acak pilihan jawaban</strong>
                    <small>
                        Urutan pilihan jawaban diacak ketika ujian berlangsung.
                    </small>
                </span>

                <input
                    type="checkbox"
                    name="shuffle_options"
                    value="1"
                    {{ old('shuffle_options', $bank->shuffle_options) ? 'checked' : '' }}
                >

                <span class="qb-switch"></span>
            </label>

        </section>

        {{-- DATA UNTUK JAVASCRIPT --}}
        <textarea id="existingQuestionsData" hidden>{{ $existingQuestionJson }}</textarea>

        <div
            id="questionBankConfig"
            data-storage-url="{{ asset('storage') }}"
        ></div>

        {{-- JSON SOAL YANG DIKIRIM KE CONTROLLER --}}
        <input
            type="hidden"
            name="questions_json"
            id="questionsJson"
        >

        <div class="qb-submit-area">

            <div>
                <strong>Simpan perubahan bank soal?</strong>
                <p>
                    Pastikan teks soal dan kunci jawaban sudah benar.
                </p>
            </div>

            <button
                type="submit"
                id="saveBankButton"
                class="qb-button qb-button-primary qb-save-button"
                disabled
            >
                Simpan Perubahan →
            </button>

        </div>

    </form>
</div>
@endsection

@push('styles')
<style>
.qb-page {
    max-width: 1120px;
    margin: 0 auto;
    padding-bottom: 35px;
    color: #172033;
}

.qb-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.qb-back {
    display: inline-block;
    margin-bottom: 12px;
    color: #64748b;
    font-size: 13px;
    text-decoration: none;
}

.qb-back:hover {
    color: #2859ad;
}

.qb-heading h1 {
    margin: 0;
    font-size: 27px;
    font-weight: 750;
}

.qb-heading p {
    margin-top: 7px;
    color: #8490a2;
    font-size: 13px;
}

.qb-heading-icon {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #eaf1ff;
    color: #315fbd;
    font-size: 23px;
}

.qb-card {
    padding: 24px;
    margin-bottom: 19px;
    border: 1px solid #e8ecf2;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(20,35,60,.025);
}

.qb-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
}

.qb-section-heading h2 {
    margin: 0 0 5px;
    font-size: 17px;
    font-weight: 750;
}

.qb-section-heading p {
    margin: 0;
    color: #8993a3;
    font-size: 12px;
    line-height: 1.6;
}

.qb-step {
    display: grid;
    place-items: center;
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #edf3ff;
    color: #315fbd;
    font-size: 12px;
    font-weight: 800;
}

.qb-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.qb-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.qb-full {
    grid-column: 1 / -1;
}

.qb-field label {
    color: #344054;
    font-size: 13px;
    font-weight: 650;
}

.qb-field label span {
    color: #d94848;
}

.qb-field input,
.qb-field select,
.qb-field textarea {
    box-sizing: border-box;
    width: 100%;
    padding: 12px;
    border: 1px solid #dfe4ec;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #253247;
    font-family: inherit;
    font-size: 13px;
}

.qb-field textarea {
    resize: vertical;
    line-height: 1.7;
}

.qb-field input:focus,
.qb-field select:focus,
.qb-field textarea:focus {
    border-color: #7195df;
    box-shadow: 0 0 0 3px #edf3ff;
}

.qb-alert,
.qb-errors {
    padding: 14px;
    margin-bottom: 17px;
    border: 1px solid #f3d0ce;
    border-radius: 9px;
    background: #fff4f3;
    color: #a83232;
    font-size: 12px;
    line-height: 1.8;
}

.qb-alert ul {
    margin-bottom: 0;
}

.qb-success {
    padding: 14px;
    margin-bottom: 17px;
    border: 1px solid #c8ebd3;
    border-radius: 9px;
    background: #effaf3;
    color: #237647;
    font-size: 13px;
}

.qb-format {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid #e5eaf1;
    border-radius: 9px;
    background: #f8fafc;
}

.qb-format-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.qb-format-heading strong {
    font-size: 12px;
}

.qb-format-heading span {
    padding: 6px 9px;
    border-radius: 20px;
    background: #edf3ff;
    color: #315fbd;
    font-size: 10px;
    font-weight: 700;
}

.qb-format pre {
    padding: 12px 0;
    margin: 0;
    color: #475569;
    font-family: Consolas, monospace;
    font-size: 12px;
    line-height: 1.8;
    white-space: pre-wrap;
}

.qb-format-note {
    padding-top: 10px;
    border-top: 1px solid #e5eaf1;
    color: #8993a3;
    font-size: 11px;
    line-height: 1.7;
}

.qb-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    color: #8993a3;
    font-size: 11px;
}

.qb-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 18px;
}

.qb-actions span {
    color: #8993a3;
    font-size: 12px;
}

.qb-button {
    padding: 12px 18px;
    border: 0;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.qb-button-primary {
    background: #2859ad;
    color: #fff;
}

.qb-button-primary:hover {
    background: #1e478e;
    transform: translateY(-1px);
}

.qb-button:disabled {
    opacity: .4;
    cursor: not-allowed;
    transform: none;
}

.qb-preview-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.qb-question {
    padding: 17px;
    border: 1px solid #e8ecf2;
    border-radius: 10px;
    background: #fff;
}

.qb-question-top {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
    color: #315fbd;
    font-size: 12px;
    font-weight: 800;
}

.qb-question-text {
    margin-bottom: 12px;
    color: #253247;
    font-size: 14px;
    font-weight: 650;
    line-height: 1.7;
    white-space: pre-wrap;
}

.qb-option {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 9px 11px;
    margin-top: 6px;
    border: 1px solid #edf0f4;
    border-radius: 7px;
    color: #526075;
    font-size: 12px;
    line-height: 1.6;
}

.qb-option.correct {
    border-color: #c8ebd3;
    background: #effaf3;
    color: #237647;
}

.qb-answer {
    margin-top: 12px;
    color: #237647;
    font-size: 11px;
    font-weight: 700;
}

.qb-explanation {
    margin-top: 7px;
    color: #788496;
    font-size: 12px;
    line-height: 1.6;
    white-space: pre-wrap;
}

.qb-media {
    padding-top: 13px;
    margin-top: 14px;
    border-top: 1px dashed #e2e7ef;
}

.qb-media strong {
    font-size: 12px;
}

.qb-media small {
    display: block;
    margin-top: 5px;
    color: #8993a3;
    font-size: 11px;
}

.qb-media-existing {
    margin: 10px 0;
}

.qb-media-existing img,
.qb-media-existing video,
.qb-file-preview img,
.qb-file-preview video {
    display: block;
    max-width: 100%;
    max-height: 230px;
    margin-top: 10px;
    border-radius: 8px;
}

.qb-upload {
    display: block;
    margin-top: 10px;
    color: #344054;
    font-size: 12px;
}

.qb-upload input {
    display: block;
    max-width: 100%;
    margin-top: 8px;
}

.qb-remove-media {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 10px;
    color: #b54747;
    font-size: 11px;
}

.qb-remove-media input {
    width: auto;
}

.qb-switch-row {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-top: 1px solid #f0f2f6;
    cursor: pointer;
}

.qb-switch-row strong {
    display: block;
    font-size: 13px;
}

.qb-switch-row small {
    display: block;
    margin-top: 5px;
    color: #8993a3;
    font-size: 11px;
}

.qb-switch-row input {
    position: absolute;
    right: 0;
    width: 40px;
    height: 22px;
    opacity: 0;
    cursor: pointer;
}

.qb-switch {
    position: relative;
    width: 39px;
    height: 22px;
    flex-shrink: 0;
    border-radius: 20px;
    background: #cbd2dd;
    transition: .2s;
}

.qb-switch:after {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #fff;
    content: "";
    transition: .2s;
}

.qb-switch-row input:checked + .qb-switch {
    background: #315fbd;
}

.qb-switch-row input:checked + .qb-switch:after {
    transform: translateX(17px);
}

.qb-submit-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 20px 0 35px;
}

.qb-submit-area strong {
    font-size: 14px;
}

.qb-submit-area p {
    margin: 5px 0;
    color: #8993a3;
    font-size: 12px;
}

.qb-save-button {
    min-width: 190px;
}

@media(max-width: 700px) {
    .qb-card {
        padding: 16px;
    }

    .qb-grid {
        grid-template-columns: 1fr;
    }

    .qb-full {
        grid-column: auto;
    }

    .qb-submit-area {
        align-items: flex-start;
        flex-direction: column;
    }

    .qb-heading h1 {
        font-size: 22px;
    }

    .qb-section-heading {
        align-items: flex-start;
    }

    .qb-footer {
        flex-direction: column;
    }
}
</style>
@endpush

@push('scripts')
<script>
(function () {
    function initializeQuestionEditor() {

        const textarea = document.getElementById('bulkQuestions');
        const preview = document.getElementById('questionPreview');
        const hidden = document.getElementById('questionsJson');
        const saveButton = document.getElementById('saveBankButton');
        const errorsBox = document.getElementById('parseErrors');
        const status = document.getElementById('parseStatus');
        const form = document.getElementById('questionBankForm');

        const existingDataElement = document.getElementById('existingQuestionsData');
        const configElement = document.getElementById('questionBankConfig');

        if (
            !textarea ||
            !preview ||
            !hidden ||
            !saveButton ||
            !errorsBox ||
            !status ||
            !form ||
            !existingDataElement ||
            !configElement
        ) {
            console.error('Elemen Editor Bank Soal tidak ditemukan.');
            return;
        }

        let existingQuestions = [];

        try {
            existingQuestions = JSON.parse(existingDataElement.value || '[]');
        } catch (error) {
            console.error('Data soal lama tidak dapat dibaca:', error);
            alert('Data soal lama tidak dapat dibaca. Muat ulang halaman.');
            return;
        }

        const storageUrl = configElement.dataset.storageUrl || '';

        let parsedQuestions = [];

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function parseQuestions(source) {

            const lines = source.replace(/\r/g, '').split('\n');
            const blocks = [];
            let current = null;

            lines.forEach(function (line) {

                const value = line.trim();

                const start = value.match(/^(\d+)[.)-]\s*(.*)$/);

                if (start) {
                    if (current) {
                        blocks.push(current);
                    }

                    current = {
                        question_text: start[2],
                        options: [],
                        answer: '',
                        explanation: '',
                        score: 1,
                        difficulty: 'sedang',
                        question_id: null
                    };

                    return;
                }

                if (!current || !value) {
                    return;
                }

                let match;

                if ((match = value.match(/^ID\s*:\s*(\d+)$/i))) {

                    current.question_id = Number(match[1]);

                } else if (
                    (match = value.match(/^Nilai\s*:\s*(\d+(?:\.\d+)?)$/i))
                ) {

                    current.score = Number(match[1]);

                } else if (
                    (match = value.match(/^Kesulitan\s*:\s*(mudah|sedang|sulit)$/i))
                ) {

                    current.difficulty = match[1].toLowerCase();

                } else if (
                    (match = value.match(/^(?:Kunci(?:\s+Jawaban)?|Jawaban)\s*:\s*([A-E])$/i))
                ) {

                    current.answer = match[1].toUpperCase();

                } else if (
                    (match = value.match(/^Pembahasan\s*:\s*(.*)$/i))
                ) {

                    current.explanation = match[1];

                } else if (
                    (match = value.match(/^([A-E])[.)]\s*(.*)$/i))
                ) {

                    current.options.push({
                        label: match[1].toUpperCase(),
                        text: match[2]
                    });

                } else if (current.options.length === 0) {

                    current.question_text += '\n' + value;

                } else if (current.explanation) {

                    current.explanation += '\n' + value;

                } else {

                    current.options[current.options.length - 1].text += '\n' + value;
                }
            });

            if (current) {
                blocks.push(current);
            }

            return blocks;
        }

        function mediaUrl(path) {
            return storageUrl.replace(/\/$/, '') + '/' +
                String(path).split('/').map(function (part) {
                    return encodeURIComponent(part);
                }).join('/');
        }

        function handleFilePreview(input, holder) {

            const file = input.files[0];

            holder.innerHTML = '';

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'video/mp4',
                'video/webm',
                'video/ogg'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format media tidak didukung.');
                input.value = '';
                return;
            }

            if (file.size > 50 * 1024 * 1024) {
                alert('Ukuran file maksimal 50 MB.');
                input.value = '';
                return;
            }

            const url = URL.createObjectURL(file);

            if (file.type.startsWith('image/')) {

                const image = document.createElement('img');
                image.src = url;
                image.alt = 'Pratinjau media';

                holder.appendChild(image);

            } else {

                const video = document.createElement('video');
                video.src = url;
                video.controls = true;

                holder.appendChild(video);
            }
        }

        function renderPreview() {

            preview.innerHTML = '';

            parsedQuestions.forEach(function (question, index) {

                const oldQuestion = question.question_id
                    ? existingQuestions.find(function (item) {
                        return Number(item.id) === Number(question.question_id);
                    })
                    : null;

                let mediaHtml = '<small>Belum ada media tersimpan.</small>';

                if (oldQuestion && oldQuestion.media) {

                    const url = mediaUrl(oldQuestion.media);

                    if (oldQuestion.media_type === 'video') {

                        mediaHtml =
                            '<video src="' + escapeHtml(url) + '" controls></video>';

                    } else {

                        mediaHtml =
                            '<img src="' + escapeHtml(url) + '" alt="Media soal">';
                    }
                }

                const optionsHtml = question.options.map(function (option) {

                    const correct = option.label === question.answer;

                    return `
                        <div class="qb-option ${correct ? 'correct' : ''}">
                            <strong>${escapeHtml(option.label)}.</strong>
                            <span>${escapeHtml(option.text)}</span>
                            ${correct ? '<strong>✓</strong>' : ''}
                        </div>
                    `;

                }).join('');

                const card = document.createElement('div');

                card.className = 'qb-question';

                card.innerHTML = `
                    <div class="qb-question-top">
                        <span>SOAL ${index + 1}</span>
                        <span>${question.question_id ? 'SOAL LAMA' : 'SOAL BARU'}</span>
                    </div>

                    <div class="qb-question-text">
                        ${escapeHtml(question.question_text)}
                    </div>

                    ${optionsHtml}

                    <div class="qb-answer">
                        ✓ Kunci jawaban: ${escapeHtml(question.answer)}
                    </div>

                    <div class="qb-explanation">
                        Pembahasan: ${escapeHtml(question.explanation || '-')}
                    </div>

                    <div class="qb-explanation">
                        Nilai: ${escapeHtml(question.score)}
                        · Kesulitan: ${escapeHtml(question.difficulty)}
                    </div>

                    <div class="qb-media">
                        <strong>Media soal ${index + 1}</strong>

                        <div class="qb-media-existing">
                            ${mediaHtml}
                        </div>

                        <label class="qb-upload">
                            ${oldQuestion && oldQuestion.media
                                ? 'Ganti media (opsional)'
                                : 'Tambah gambar/video (opsional)'
                            }

                            <input
                                type="file"
                                name="question_media[${index}]"
                                accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/ogg"
                            >
                        </label>

                        ${oldQuestion && oldQuestion.media ? `
                            <label class="qb-remove-media">
                                <input
                                    type="checkbox"
                                    name="remove_media[${index}]"
                                    value="1"
                                >
                                Hapus media lama
                            </label>
                        ` : ''}

                        <div class="qb-file-preview"></div>
                    </div>
                `;

                const fileInput = card.querySelector('input[type="file"]');
                const filePreview = card.querySelector('.qb-file-preview');

                fileInput.addEventListener('change', function () {
                    handleFilePreview(this, filePreview);
                });

                preview.appendChild(card);
            });

            document.getElementById('totalQuestions').textContent =
                parsedQuestions.length + ' soal';

            hidden.value = JSON.stringify(parsedQuestions);

            saveButton.disabled = parsedQuestions.length === 0;
        }

        function processQuestions() {

            errorsBox.hidden = true;
            errorsBox.innerHTML = '';

            const blocks = parseQuestions(textarea.value);
            const errors = [];

            if (blocks.length === 0) {
                errors.push('Tidak ditemukan soal bernomor.');
            }

            blocks.forEach(function (question, index) {

                const number = index + 1;

                const labels = question.options.map(function (option) {
                    return option.label;
                });

                if (!question.question_text.trim()) {
                    errors.push(`Soal ${number}: pertanyaan belum diisi.`);
                }

                if (question.options.length < 2) {
                    errors.push(`Soal ${number}: minimal dua pilihan jawaban.`);
                }

                if (new Set(labels).size !== labels.length) {
                    errors.push(`Soal ${number}: label pilihan duplikat.`);
                }

                if (question.options.some(function (option) {
                    return !option.text.trim();
                })) {
                    errors.push(`Soal ${number}: terdapat pilihan kosong.`);
                }

                if (!question.answer || !labels.includes(question.answer)) {
                    errors.push(`Soal ${number}: kunci jawaban tidak valid.`);
                }

                if (!(Number(question.score) > 0)) {
                    errors.push(`Soal ${number}: nilai harus lebih dari 0.`);
                }

                if (!['mudah', 'sedang', 'sulit'].includes(question.difficulty)) {
                    errors.push(`Soal ${number}: tingkat kesulitan tidak valid.`);
                }

                if (
                    question.question_id !== null &&
                    question.question_id !== undefined
                ) {

                    const questionId = Number(question.question_id);

                    if (!Number.isInteger(questionId) || questionId <= 0) {

                        errors.push(`Soal ${number}: format ID soal tidak valid.`);

                    } else {

                        const exists = existingQuestions.some(function (item) {
                            return Number(item.id) === questionId;
                        });

                        if (!exists) {
                            errors.push(
                                `Soal ${number}: ID ${questionId} tidak ditemukan dalam bank soal ini.`
                            );
                        }

                        question.question_id = questionId;
                    }
                }
            });

            const ids = blocks
                .filter(function (question) {
                    return question.question_id !== null;
                })
                .map(function (question) {
                    return Number(question.question_id);
                });

            if (new Set(ids).size !== ids.length) {
                errors.push('Ada ID soal yang digunakan lebih dari satu kali.');
            }

            if (errors.length > 0) {

                errorsBox.hidden = false;

                errorsBox.innerHTML =
                    '<strong>Periksa kembali format soal:</strong><ul>' +
                    errors.map(function (error) {
                        return '<li>' + escapeHtml(error) + '</li>';
                    }).join('') +
                    '</ul>';

                hidden.value = '';
                saveButton.disabled = true;

                status.textContent = 'Ada kesalahan pada soal.';

                return;
            }

            parsedQuestions = blocks;

            renderPreview();

            status.textContent =
                blocks.length + ' soal berhasil diproses dan siap disimpan.';
        }

        document.getElementById('parseQuestions').addEventListener(
            'click',
            processQuestions
        );

        textarea.addEventListener('input', function () {

            document.getElementById('characterCount').textContent =
                this.value.length.toLocaleString('id-ID') + ' karakter';

            hidden.value = '';
            saveButton.disabled = true;

            status.textContent =
                'Soal berubah. Proses kembali sebelum menyimpan.';
        });

        document.getElementById('characterCount').textContent =
            textarea.value.length.toLocaleString('id-ID') + ' karakter';

        // Proses otomatis ketika halaman pertama kali dibuka.
        processQuestions();

        form.addEventListener('submit', function (event) {

            if (!hidden.value || parsedQuestions.length === 0) {
                event.preventDefault();
                alert('Proses dan periksa soal terlebih dahulu.');
                return;
            }

            if (!confirm(
                `Simpan perubahan dengan ${parsedQuestions.length} soal?`
            )) {
                event.preventDefault();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeQuestionEditor);
    } else {
        initializeQuestionEditor();
    }
})();
</script>
@endpush
