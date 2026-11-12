
@extends('admin.layouts.app')

@section('title', 'Detail Hasil Ujian')

@section('content')

<div class="result-detail-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <span class="eyebrow">MANAJEMEN AKADEMIK</span>
            <h1>Detail Hasil Ujian</h1>
            <p>Periksa hasil ujian dan lakukan koreksi jawaban siswa.</p>
        </div>

        <a href="{{ route('admin.results.index') }}" class="btn-back">
            <span>&larr;</span> Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            <span>✓</span>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- IDENTITAS SISWA --}}
    <div class="panel student-panel">
        <div class="section-heading">
            <div class="section-icon">01</div>
            <div>
                <h2>Informasi Peserta</h2>
                <p>Identitas siswa yang mengikuti ujian.</p>
            </div>
        </div>

        <div class="student-info-grid">
            <div class="info-item">
                <span>Nama Siswa</span>
                <strong>{{ $result->student_name }}</strong>
            </div>

            <div class="info-item">
                <span>NIPD</span>
                <strong>{{ $result->nipd }}</strong>
            </div>

            <div class="info-item">
                <span>Kelas</span>
                <strong>{{ $result->class_name }}</strong>
            </div>

            <div class="info-item">
                <span>Mata Pelajaran</span>
                <strong>{{ $result->subject_name ?? '-' }}</strong>
            </div>

            <div class="info-item">
                <span>Paket Ujian</span>
                <strong>{{ $result->exam_title }}</strong>
            </div>

            <div class="info-item">
                <span>Durasi Ujian</span>
                <strong>{{ $result->duration_minutes }} menit</strong>
            </div>
        </div>
    </div>

    {{-- RINGKASAN NILAI --}}
    <div class="score-grid">

        <div class="score-card score-main">
            <span>Nilai Akhir</span>
            <strong>{{ number_format($summary->final_score, 2) }}</strong>
            <small>
                Batas kelulusan:
                {{ number_format((float) $result->passing_grade, 2) }}
            </small>
        </div>

        <div class="score-card">
            <span>Total Soal</span>
            <strong>{{ $summary->total_questions }}</strong>
            <small>Soal dalam ujian</small>
        </div>

        <div class="score-card">
            <span>Jawaban Benar</span>
            <strong class="text-success">{{ $summary->correct_answers }}</strong>
            <small>Jawaban tepat</small>
        </div>

        <div class="score-card">
            <span>Jawaban Salah</span>
            <strong class="text-danger">{{ $summary->wrong_answers }}</strong>
            <small>Jawaban tidak tepat</small>
        </div>

        <div class="score-card">
            <span>Tidak Dijawab</span>
            <strong class="text-muted">{{ $summary->unanswered }}</strong>
            <small>Jawaban kosong</small>
        </div>

    </div>

    {{-- STATUS KELULUSAN --}}
    <div class="status-panel">
        <div>
            <span class="status-label">STATUS KELULUSAN</span>

            @if($result->grade_status === 'passed')
                <span class="status-badge passed">LULUS</span>
            @elseif($result->grade_status === 'failed')
                <span class="status-badge failed">TIDAK LULUS</span>
            @else
                <span class="status-badge pending">MENUNGGU PENILAIAN</span>
            @endif
        </div>

        <div class="status-description">
            Nilai akhir akan diperbarui otomatis setelah koreksi disimpan.
        </div>
    </div>

    {{-- CATATAN KOREKSI --}}
    <div class="panel notes-panel">
        <div class="section-heading">
            <div class="section-icon">02</div>
            <div>
                <h2>Catatan Penilaian Admin</h2>
                <p>Catatan terakhir yang tersimpan untuk hasil ujian ini.</p>
            </div>
        </div>

        <div class="notes-content">
            {{ $result->teacher_notes ?: 'Belum ada catatan koreksi.' }}
        </div>

        @if($result->graded_at)
            <div class="graded-info">
                Terakhir dinilai:
                {{ \Carbon\Carbon::parse($result->graded_at)->format('d/m/Y H:i') }}
            </div>
        @endif
    </div>

    {{-- DAFTAR SOAL --}}
    <div class="panel questions-panel">

        <div class="section-heading">
            <div class="section-icon">03</div>
            <div>
                <h2>Analisis Jawaban dan Koreksi</h2>
                <p>Periksa jawaban siswa dan sesuaikan penilaian jika diperlukan.</p>
            </div>
        </div>

        @if($questions->isEmpty())

            <div class="empty-state">
                <div class="empty-icon">!</div>
                <h3>Data soal tidak ditemukan</h3>
                <p>Bank soal untuk ujian ini belum tersedia atau tidak memiliki soal.</p>
            </div>

        @else

            @foreach($questions as $index => $question)

                @php
                    $hasAnswer = !$question->is_unanswered;
                    $answerStatus = $question->answer_status;

                    $answerValue = $question->answer_is_correct;

                    $isCorrect = $answerValue !== null
                        ? (int) $answerValue === 1
                        : false;
                @endphp

                <div class="question-card">

                    <div class="question-top">
                        <div class="question-number">
                            SOAL {{ $index + 1 }}
                        </div>

                        <div class="question-meta">
                            <span>{{ ucfirst(str_replace('_', ' ', $question->type)) }}</span>
                            <span>{{ $question->question_score }} poin</span>
                        </div>
                    </div>

                    <div class="question-text">
                        {!! nl2br(e($question->question_text)) !!}
                    </div>

                    @if($question->question_image)
                        <div class="question-image">
                            <img
                                src="{{ asset('storage/' . $question->question_image) }}"
                                alt="Gambar soal"
                            >
                        </div>
                    @endif

                    {{-- PILIHAN JAWABAN --}}
                    <div class="options-list">

                        @foreach($question->options as $option)

                            @php
                                $isSelected = (int) ($question->question_option_id ?? 0)
                                    === (int) $option->id;

                                $isAnswerKey = (bool) $option->is_correct;
                            @endphp

                            <div class="option-item
                                {{ $isSelected ? 'selected-option' : '' }}
                                {{ $isAnswerKey ? 'correct-option' : '' }}">

                                <div class="option-label">
                                    {{ $option->option_label }}
                                </div>

                                <div class="option-content">
                                    {{ $option->option_text }}

                                    @if($isSelected)
                                        <small class="option-tag">Jawaban Siswa</small>
                                    @endif

                                    @if($isAnswerKey)
                                        <small class="option-tag correct-tag">Kunci Jawaban</small>
                                    @endif
                                </div>

                                @if($isSelected)
                                    <span class="option-check">✓</span>
                                @endif

                            </div>

                        @endforeach

                    </div>

                    {{-- JAWABAN TEKS --}}
                    @if(!empty($question->answer_text))
                        <div class="text-answer">
                            <span>Jawaban teks siswa</span>
                            <p>{{ $question->answer_text }}</p>
                        </div>
                    @endif

                    {{-- STATUS JAWABAN --}}
                    <div class="answer-status-row">

                        <span class="answer-status-label">Status Penilaian</span>

                        @if(!$hasAnswer)
                            <span class="answer-badge unanswered">Tidak Dijawab</span>
                        @elseif($answerStatus === 'correct')
                            <span class="answer-badge correct">Benar</span>
                        @elseif($answerStatus === 'wrong')
                            <span class="answer-badge wrong">Salah</span>
                        @else
                            <span class="answer-badge pending">Belum Dinilai</span>
                        @endif

                    </div>

                    {{-- FORM KOREKSI --}}
                    @if($hasAnswer && !empty($question->answer_id))

                        <form
                            action="{{ route('admin.results.answers.update', $result->id) }}"
                            method="POST"
                            class="correction-form"
                        >
                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="question_id"
                                value="{{ $question->id }}"
                            >

                            <div class="correction-heading">
                                <div>
                                    <strong>Koreksi Jawaban</strong>
                                    <p>Tentukan penilaian akhir untuk jawaban siswa.</p>
                                </div>
                            </div>

                            <div class="correction-options">

                                <label class="correction-choice">
                                    <input
                                        type="radio"
                                        name="is_correct"
                                        value="1"
                                        {{ $answerValue !== null && (int) $answerValue === 1 ? 'checked' : '' }}
                                        required
                                    >
                                    <span class="choice-content">
                                        <span class="choice-icon">✓</span>
                                        <span>
                                            <strong>Benar</strong>
                                            <small>Nilai 1 poin</small>
                                        </span>
                                    </span>
                                </label>

                                <label class="correction-choice">
                                    <input
                                        type="radio"
                                        name="is_correct"
                                        value="0"
                                        {{ $answerValue !== null && (int) $answerValue === 0 ? 'checked' : '' }}
                                        required
                                    >
                                    <span class="choice-content">
                                        <span class="choice-icon">×</span>
                                        <span>
                                            <strong>Salah</strong>
                                            <small>Nilai 0 poin</small>
                                        </span>
                                    </span>
                                </label>

                            </div>

                            <div class="correction-note">
                                <label for="teacher_notes_{{ $question->id }}">
                                    Catatan Admin
                                </label>

                                <textarea
                                    id="teacher_notes_{{ $question->id }}"
                                    name="teacher_notes"
                                    rows="2"
                                    maxlength="2000"
                                    placeholder="Tuliskan alasan atau catatan koreksi..."
                                >{{ old('question_id') == $question->id ? old('teacher_notes') : ($result->teacher_notes ?? '') }}</textarea>
                            </div>

                            <div class="correction-footer">
                                <button type="submit" class="btn-save-correction">
                                    Simpan Koreksi
                                </button>
                            </div>

                        </form>

                    @elseif(!$hasAnswer)

                        <div class="not-answered-info">
                            Soal ini tidak dijawab siswa sehingga tidak tersedia formulir koreksi.
                        </div>

                    @else

                        <div class="not-answered-info">
                            Data jawaban tidak ditemukan sehingga koreksi tidak dapat dilakukan.
                        </div>

                    @endif

                </div>

            @endforeach

        @endif

    </div>

    {{-- FOOTER --}}
    <div class="page-footer">
        <a href="{{ route('admin.results.index') }}" class="btn-back">
            &larr; Kembali ke Hasil Ujian
        </a>
    </div>

</div>

<style>
.result-detail-page {
    color: #1e293b;
    padding-bottom: 35px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.eyebrow {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #64748b;
}

.page-header h1 {
    font-size: 27px;
    font-weight: 800;
    margin: 7px 0;
    color: #172554;
}

.page-header p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 17px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    color: #334155;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    background: #fff;
}

.btn-back:hover {
    background: #f8fafc;
}

.panel {
    background: #fff;
    border: 1px solid #e8edf4;
    border-radius: 15px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 22px;
}

.section-icon {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 12px;
    font-weight: 800;
}

.section-heading h2 {
    margin: 0 0 4px;
    font-size: 16px;
    font-weight: 800;
    color: #1e293b;
}

.section-heading p {
    margin: 0;
    font-size: 12px;
    color: #94a3b8;
}

.student-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.info-item span {
    display: block;
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 7px;
}

.info-item strong {
    color: #334155;
    font-size: 13px;
}

.score-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}

.score-card {
    background: #fff;
    border: 1px solid #e8edf4;
    border-radius: 13px;
    padding: 19px;
}

.score-card span {
    display: block;
    font-size: 11px;
    color: #64748b;
    margin-bottom: 12px;
}

.score-card strong {
    display: block;
    font-size: 25px;
    font-weight: 800;
    color: #1e293b;
}

.score-card small {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-top: 7px;
}

.score-main {
    background: #eff6ff;
    border-color: #dbeafe;
}

.score-main strong {
    color: #1d4ed8;
    font-size: 30px;
}

.text-success {
    color: #059669 !important;
}

.text-danger {
    color: #dc2626 !important;
}

.text-muted {
    color: #64748b !important;
}

.status-panel {
    background: #fff;
    border: 1px solid #e8edf4;
    border-radius: 13px;
    padding: 18px 22px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.status-label {
    display: block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #94a3b8;
    margin-bottom: 8px;
}

.status-badge,
.answer-badge {
    display: inline-block;
    border-radius: 30px;
    padding: 6px 12px;
    font-size: 10px;
    font-weight: 800;
}

.passed,
.correct {
    color: #047857;
    background: #d1fae5;
}

.failed,
.wrong {
    color: #b91c1c;
    background: #fee2e2;
}

.pending {
    color: #92400e;
    background: #fef3c7;
}

.unanswered {
    color: #475569;
    background: #e2e8f0;
}

.status-description {
    color: #64748b;
    font-size: 12px;
}

.notes-content {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px;
    color: #475569;
    font-size: 13px;
    white-space: pre-line;
}

.graded-info {
    margin-top: 12px;
    color: #94a3b8;
    font-size: 11px;
}

.question-card {
    border: 1px solid #e2e8f0;
    border-radius: 13px;
    padding: 21px;
    margin-bottom: 18px;
    background: #fff;
}

.question-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 17px;
}

.question-number {
    font-size: 11px;
    font-weight: 800;
    color: #2563eb;
    letter-spacing: .5px;
}

.question-meta {
    display: flex;
    gap: 8px;
}

.question-meta span {
    background: #f1f5f9;
    color: #64748b;
    padding: 5px 9px;
    border-radius: 6px;
    font-size: 10px;
}

.question-text {
    font-size: 14px;
    line-height: 1.8;
    font-weight: 600;
    color: #334155;
    margin-bottom: 18px;
}

.question-image img {
    max-width: 100%;
    max-height: 280px;
    object-fit: contain;
    border-radius: 9px;
    margin-bottom: 18px;
}

.options-list {
    display: grid;
    gap: 9px;
}

.option-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    background: #fff;
}

.selected-option {
    border-color: #93c5fd;
    background: #eff6ff;
}

.correct-option {
    border-color: #86efac;
    background: #f0fdf4;
}

.option-label {
    min-width: 29px;
    height: 29px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 8px;
    background: #f1f5f9;
    font-weight: 800;
    font-size: 11px;
    color: #475569;
}

.option-content {
    flex: 1;
    font-size: 12px;
    color: #475569;
    line-height: 1.6;
}

.option-tag {
    display: inline-block;
    margin-left: 7px;
    color: #1d4ed8;
    font-size: 9px;
    font-weight: 800;
}

.correct-tag {
    color: #047857;
}

.option-check {
    color: #2563eb;
    font-weight: 900;
}

.text-answer {
    margin-top: 15px;
    padding: 14px;
    background: #f8fafc;
    border-radius: 9px;
}

.text-answer span {
    display: block;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 7px;
}

.text-answer p {
    margin: 0;
    font-size: 13px;
    color: #334155;
    white-space: pre-line;
}

.answer-status-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #e2e8f0;
    margin-top: 12px;
}

.answer-status-label {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
}

.correction-form {
    margin-top: 18px;
    padding: 18px;
    border: 1px solid #dbeafe;
    border-radius: 11px;
    background: #f8fbff;
}

.correction-heading {
    margin-bottom: 15px;
}

.correction-heading strong {
    display: block;
    font-size: 13px;
    color: #1e3a8a;
}

.correction-heading p {
    margin: 5px 0 0;
    color: #64748b;
    font-size: 11px;
}

.correction-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.correction-choice {
    cursor: pointer;
}

.correction-choice input {
    position: absolute;
    opacity: 0;
}

.choice-content {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    background: #fff;
    transition: .2s;
}

.correction-choice input:checked + .choice-content {
    border-color: #2563eb;
    background: #eff6ff;
}

.choice-icon {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    border-radius: 8px;
    font-weight: 900;
    color: #475569;
}

.choice-content strong {
    display: block;
    color: #334155;
    font-size: 12px;
}

.choice-content small {
    display: block;
    margin-top: 3px;
    color: #94a3b8;
    font-size: 10px;
}

.correction-note {
    margin-top: 15px;
}

.correction-note label {
    display: block;
    margin-bottom: 7px;
    font-size: 11px;
    font-weight: 700;
    color: #475569;
}

.correction-note textarea {
    width: 100%;
    resize: vertical;
    min-height: 65px;
    padding: 11px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    font-size: 12px;
}

.correction-note textarea:focus {
    border-color: #60a5fa;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
}

.correction-footer {
    display: flex;
    justify-content: flex-end;
    margin-top: 13px;
}

.btn-save-correction {
    border: none;
    background: #2563eb;
    color: #fff;
    padding: 10px 17px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
}

.btn-save-correction:hover {
    background: #1d4ed8;
}

.not-answered-info {
    margin-top: 14px;
    padding: 12px;
    border-radius: 8px;
    background: #f8fafc;
    color: #64748b;
    font-size: 11px;
}

.empty-state {
    text-align: center;
    padding: 45px 15px;
}

.empty-icon {
    width: 45px;
    height: 45px;
    margin: 0 auto 13px;
    border-radius: 50%;
    background: #fef3c7;
    color: #92400e;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 800;
}

.empty-state h3 {
    font-size: 15px;
    color: #334155;
}

.empty-state p {
    font-size: 12px;
    color: #94a3b8;
}

.alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 12px;
}

.alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #047857;
}

.alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
}

.alert ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

.page-footer {
    margin-top: 22px;
}

@media (max-width: 900px) {
    .score-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .student-info-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .panel {
        padding: 16px;
    }

    .score-grid {
        grid-template-columns: 1fr 1fr;
    }

    .student-info-grid {
        grid-template-columns: 1fr;
    }

    .status-panel {
        align-items: flex-start;
        flex-direction: column;
    }

    .correction-options {
        grid-template-columns: 1fr;
    }

    .question-card {
        padding: 14px;
    }
}
</style>

@endsection
