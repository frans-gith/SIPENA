
@extends('layouts.siswa')

@section('title', 'Pengerjaan Ujian')
@section('page-title', 'Pengerjaan Ujian')

@section('content')
<div
    class="exam-container"
    id="examContainer"
    data-answer-url="{{ route('siswa.exam.answer', $session->id) }}"
    data-submit-url="{{ route('siswa.exam.submit', $session->id) }}"
    data-room-url="{{ route('siswa.exam-room') }}"
    data-violation-url="{{ route('siswa.exam.violation', $session->id) }}"
    data-doubtful-url="{{ route('siswa.exam.doubtful', $session->id) }}"
    data-status-url="{{ route('siswa.exam.status', $session->id) }}"
>
    <input type="hidden" id="examCsrf" value="{{ csrf_token() }}">

    {{-- LAYAR KETIKA UJIAN DIKUNCI --}}
    <div id="examLockOverlay" class="exam-lock-overlay" style="display: none;">
        <div class="exam-lock-card">
            <div class="exam-lock-icon">
                <span>!</span>
            </div>

            <span class="exam-lock-label">SISTEM KEAMANAN SIPENA</span>

            <h2>UJIAN DIKUNCI</h2>

            <p>
                Sesi ujian Anda sedang dikunci karena terdeteksi aktivitas
                meninggalkan halaman ujian.
            </p>

            <div class="exam-lock-notice">
                <strong>Silakan hubungi pengawas ujian.</strong>
                <span>
                    Anda hanya dapat melanjutkan ujian setelah pengawas
                    membuka kunci sesi Anda.
                </span>
            </div>

            <div class="exam-lock-status">
                <span class="lock-pulse"></span>
                Menunggu pengawas membuka kunci...
            </div>
        </div>
    </div>

    <div class="exam-topbar">
        <div>
            <span class="exam-label">UJIAN BERLANGSUNG</span>
            <h2>{{ $exam->title }}</h2>
            <p>{{ $questions->count() }} soal · {{ $exam->duration_minutes }} menit</p>
        </div>

        <div class="timer-box">
            <span>SISA WAKTU</span>
            <strong id="examTimer" data-remaining="{{ (int) $remainingSeconds }}">--:--:--</strong>
        </div>
    </div>

    @if(session('error'))
        <div class="exam-alert">{{ session('error') }}</div>
    @endif

    <div class="exam-layout">
        <div class="question-card">

            @forelse($questions as $index => $examQuestion)
                @php
                    $question = $examQuestion->question;
                    $savedAnswer = $answers->firstWhere('question_id', $question->id);

                    $isMultiple = $question->question_type === 'multiple_select';

                    $savedOptionIds = [];

                    if ($isMultiple && $savedAnswer && $savedAnswer->answer_text) {
                        $decoded = json_decode($savedAnswer->answer_text, true);

                        if (is_array($decoded)) {
                            $savedOptionIds = array_map('intval', $decoded);
                        }
                    }

                    $isDoubtful = in_array(
                        (int) $question->id,
                        $doubtfulQuestionIds ?? [],
                        true
                    );
                @endphp

                <div
                    class="question-panel {{ $index === 0 ? 'question-active' : 'question-hidden' }}"
                    data-question="{{ $index }}"
                    data-question-id="{{ $question->id }}"
                    data-question-type="{{ $question->question_type }}"
                    data-doubtful="{{ $isDoubtful ? '1' : '0' }}"
                >
                    <div class="question-number">
                        <strong>SOAL {{ $index + 1 }}</strong>
                        <span>{{ $index + 1 }} / {{ $questions->count() }}</span>
                    </div>

                    <div class="doubtful-control">
                        <label>
                            <input
                                type="checkbox"
                                class="doubtful-checkbox"
                                data-question-id="{{ $question->id }}"
                                {{ $isDoubtful ? 'checked' : '' }}
                            >
                            <span class="doubtful-icon">!</span>
                            <span class="doubtful-label">Tandai soal ini sebagai ragu-ragu</span>
                        </label>
                    </div>

                    @if($isMultiple)
                        <div class="question-type-info">
                            <span>PGK</span>
                            Pilihan Ganda Kompleks — Pilih semua jawaban yang benar.
                        </div>
                    @endif

                    {{-- TEKS SOAL: TETAP DI-ESCAPE, BARIS BARU DIATUR CSS --}}
                    <div class="question-text">
                        {{ $question->question_text }}
                    </div>

                    @if($question->question_image)
                        <img
                            src="{{ asset('storage/' . $question->question_image) }}"
                            class="question-image"
                            alt="Gambar soal"
                        >
                    @endif

                    <div class="option-list">
                        @foreach($question->options as $option)
                            <label class="option-item">
                                <input
                                    type="{{ $isMultiple ? 'checkbox' : 'radio' }}"
                                    name="answer_{{ $question->id }}{{ $isMultiple ? '[]' : '' }}"
                                    value="{{ $option->id }}"
                                    data-question-id="{{ $question->id }}"
                                    data-question-type="{{ $question->question_type }}"
                                    @if($isMultiple)
                                        {{ in_array((int) $option->id, $savedOptionIds, true) ? 'checked' : '' }}
                                    @else
                                        {{ $savedAnswer && (int) $savedAnswer->question_option_id === (int) $option->id ? 'checked' : '' }}
                                    @endif
                                >

                                <span class="option-letter">
                                    {{ $option->option_label }}
                                </span>

                                <span class="option-text">
                                    {{ $option->option_text }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="empty-question">
                    <h3>Belum ada soal</h3>
                    <p>Guru belum menambahkan soal ke dalam ujian ini.</p>
                </div>
            @endforelse

            @if($questions->count() > 0)
                <div class="question-navigation">
                    <button type="button" id="previousQuestion">← Sebelumnya</button>
                    <button type="button" id="nextQuestion">Selanjutnya →</button>
                </div>
            @endif
        </div>

        <aside class="question-sidebar">
            <h3>Navigasi Soal</h3>
            <p>Pilih nomor untuk melihat soal.</p>

            <p id="saveStatus" class="save-status">
                Jawaban tersimpan otomatis.
            </p>

            <div class="number-grid">
                @foreach($questions as $index => $examQuestion)
                    @php
                        $question = $examQuestion->question;
                        $savedAnswer = $answers->firstWhere('question_id', $question->id);

                        $hasSavedAnswer = false;

                        if ($question->question_type === 'multiple_select') {
                            $decoded = json_decode($savedAnswer->answer_text ?? '[]', true);
                            $hasSavedAnswer = is_array($decoded) && count($decoded) > 0;
                        } else {
                            $hasSavedAnswer = $savedAnswer && $savedAnswer->question_option_id;
                        }

                        $isDoubtful = in_array(
                            (int) $question->id,
                            $doubtfulQuestionIds ?? [],
                            true
                        );
                    @endphp

                    <button
                        type="button"
                        class="number-button {{ $index === 0 ? 'active' : '' }} {{ $hasSavedAnswer ? 'answered' : '' }} {{ $isDoubtful ? 'doubtful' : '' }}"
                        data-target="{{ $index }}"
                    >
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>

            <div class="legend">
                <span><i class="legend-active"></i> Soal dibuka</span>
                <span><i class="legend-normal"></i> Belum dijawab</span>
                <span><i class="legend-answered"></i> Sudah dijawab</span>
                <span><i class="legend-doubtful"></i> Ragu-ragu</span>
            </div>

            <button type="button" class="finish-button" id="finishExam">
                Kumpulkan Ujian
            </button>

            <p class="finish-note">
                Jawaban disimpan otomatis setiap kali Anda memilih pilihan jawaban.
            </p>
        </aside>
    </div>
</div>

<style>
.exam-container {
    padding: 20px 0;
}

.exam-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 24px;
    background: white;
    border: 1px solid #e8edf3;
    border-radius: 17px;
    margin-bottom: 22px;
}

.exam-label {
    font-size: 10px;
    color: #2872cf;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.exam-topbar h2 {
    margin: 8px 0;
    color: #1d3049;
}

.exam-topbar p {
    margin: 0;
    color: #8490a0;
    font-size: 13px;
}

.timer-box {
    min-width: 145px;
    padding: 13px 18px;
    border-radius: 12px;
    background: #fff4e9;
    text-align: center;
}

.timer-box span {
    display: block;
    color: #a56a2d;
    font-size: 10px;
    font-weight: 800;
}

.timer-box strong {
    display: block;
    margin-top: 5px;
    color: #b45d20;
    font-size: 23px;
    font-variant-numeric: tabular-nums;
}

.exam-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 290px;
    gap: 20px;
}

.question-card,
.question-sidebar {
    padding: 25px;
    background: white;
    border: 1px solid #e8edf3;
    border-radius: 17px;
}

.question-active {
    display: block;
}

.question-hidden {
    display: none;
}

.question-number {
    display: flex;
    justify-content: space-between;
    color: #3976cf;
    font-size: 12px;
}

.question-number span {
    color: #8995a5;
}

.doubtful-control {
    margin-top: 18px;
    margin-bottom: 12px;
}

.doubtful-control label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border: 1px solid #f1d38b;
    border-radius: 9px;
    background: #fffaf0;
    color: #94620c;
    cursor: pointer;
    transition: .2s ease;
}

.doubtful-control label:hover {
    background: #fff3d5;
    border-color: #e9b949;
}

.doubtful-checkbox {
    width: 16px;
    height: 16px;
    accent-color: #e5a323;
    cursor: pointer;
    flex-shrink: 0;
}

.doubtful-checkbox:disabled {
    cursor: wait;
    opacity: .6;
}

.doubtful-icon {
    display: grid;
    place-items: center;
    width: 21px;
    height: 21px;
    border-radius: 50%;
    background: #e5a323;
    color: white;
    font-size: 13px;
    font-weight: 900;
}

.doubtful-label {
    font-size: 12px;
    font-weight: 700;
}

.question-type-info {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 18px;
    padding: 11px 13px;
    border: 1px solid #dce9fb;
    border-radius: 9px;
    background: #f4f8ff;
    color: #46688f;
    font-size: 12px;
}

.question-type-info span {
    padding: 4px 8px;
    border-radius: 6px;
    background: #3478d0;
    color: white;
    font-size: 10px;
    font-weight: 800;
}

.question-text {
    margin: 25px 0;
    color: #26384f;
    font-size: 16px;
    line-height: 1.8;

    /* Mempertahankan baris baru tanpa menyisipkan tag BR */
    white-space: pre-line;
    overflow-wrap: break-word;
}

/* ==========================================
   MATHJAX / RUMUS MATEMATIKA
========================================== */

.question-text mjx-container,
.option-text mjx-container {
    max-width: 100%;
}

.question-text mjx-container[display="true"],
.option-text mjx-container[display="true"] {
    max-width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    padding: 8px 0;
}

.question-text mjx-container[display="true"] {
    margin: 12px 0 !important;
}

.option-text mjx-container[display="true"] {
    margin: 5px 0 !important;
}

.question-image {
    max-width: 100%;
    max-height: 300px;
    object-fit: contain;
    margin-bottom: 20px;
}

.option-list {
    display: grid;
    gap: 12px;
}

.option-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    border: 1px solid #e4eaf1;
    border-radius: 11px;
    color: #45566c;
    cursor: pointer;
    transition: .2s ease;
}

.option-item:hover {
    border-color: #3478d0;
    background: #f7faff;
}

.option-item:has(input:checked) {
    border-color: #3478d0;
    background: #f0f6ff;
}

.option-item input {
    width: 17px;
    height: 17px;
    accent-color: #3478d0;
    cursor: pointer;
    flex-shrink: 0;
}

.option-letter {
    display: grid;
    place-items: center;
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #edf3fb;
    color: #3976cf;
    font-weight: 800;
}

.option-text {
    min-width: 0;
    overflow-wrap: break-word;
}

.question-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
}

.question-navigation button {
    padding: 11px 17px;
    border: 1px solid #dce4ee;
    border-radius: 9px;
    background: white;
    cursor: pointer;
}

.question-navigation button:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.question-sidebar h3 {
    margin-top: 0;
    color: #24364e;
}

.question-sidebar p {
    color: #8792a1;
    font-size: 12px;
}

.save-status {
    min-height: 18px;
    color: #2872cf !important;
    font-weight: 600;
}

.number-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 9px;
    margin: 20px 0;
}

.number-button {
    padding: 11px 5px;
    border: 1px solid #dfe6ef;
    border-radius: 8px;
    background: white;
    cursor: pointer;
    transition: .2s ease;
}

.number-button.active {
    color: white;
    background: #3478d0;
    border-color: #3478d0;
}

.number-button.answered {
    color: #15945f;
    background: #e7f8ef;
    border-color: #15945f;
    font-weight: 800;
}

.number-button.active.answered {
    color: white;
    background: #3478d0;
    border-color: #3478d0;
}

.number-button.doubtful {
    background: #fff1cc;
    color: #95610a;
    border-color: #e5aa32;
    font-weight: 800;
}

.number-button.doubtful.active {
    background: #3478d0;
    color: white;
    border-color: #3478d0;
}

.number-button.doubtful.answered:not(.active) {
    background: #fff1cc;
    color: #95610a;
    border-color: #e5aa32;
}

.legend {
    display: grid;
    gap: 10px;
    color: #8290a1;
    font-size: 11px;
}

.legend i {
    display: inline-block;
    width: 9px;
    height: 9px;
    margin-right: 7px;
    border-radius: 3px;
}

.legend-active {
    background: #3478d0;
}

.legend-normal {
    background: #dfe6ef;
}

.legend-answered {
    background: #15945f;
}

.legend-doubtful {
    background: #e5aa32;
}

.finish-button {
    width: 100%;
    margin-top: 25px;
    padding: 14px;
    border: 0;
    border-radius: 10px;
    background: #1d9b68;
    color: white;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.finish-button:hover {
    background: #168558;
}

.finish-button:disabled {
    cursor: not-allowed;
    opacity: .55;
}

.finish-note {
    line-height: 1.6;
}

.exam-alert {
    padding: 13px;
    margin-bottom: 15px;
    border-radius: 9px;
    background: #fff0f0;
    color: #a52828;
}

.empty-question {
    padding: 40px 20px;
    text-align: center;
}

/* ==========================================
   OVERLAY UJIAN TERKUNCI
========================================== */

.exam-lock-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(13, 25, 43, .94);
    backdrop-filter: blur(8px);
}

.exam-lock-card {
    width: 100%;
    max-width: 460px;
    padding: 38px 30px;
    border-radius: 20px;
    background: #fff;
    text-align: center;
    box-shadow: 0 25px 80px rgba(0, 0, 0, .3);
    animation: lockAppear .25s ease;
}

.exam-lock-icon {
    display: grid;
    place-items: center;
    width: 76px;
    height: 76px;
    margin: 0 auto 22px;
    border-radius: 50%;
    background: #fff0ed;
    border: 2px solid #ffd0c8;
}

.exam-lock-icon span {
    color: #d94232;
    font-size: 42px;
    font-weight: 900;
}

.exam-lock-label {
    color: #d94232;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 2px;
}

.exam-lock-card h2 {
    margin: 12px 0;
    color: #192c43;
    font-size: 27px;
    font-weight: 900;
}

.exam-lock-card > p {
    color: #718096;
    font-size: 14px;
    line-height: 1.7;
}

.exam-lock-notice {
    display: flex;
    flex-direction: column;
    gap: 7px;
    margin-top: 22px;
    padding: 16px;
    border-radius: 11px;
    background: #fff7ed;
    color: #9a5b20;
    font-size: 12px;
    line-height: 1.6;
}

.exam-lock-notice strong {
    font-size: 13px;
}

.exam-lock-status {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 25px;
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
}

.lock-pulse {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #e5a323;
    animation: lockPulse 1.2s infinite;
}

@keyframes lockPulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: .35;
        transform: scale(.7);
    }
}

@keyframes lockAppear {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media(max-width: 800px) {
    .exam-layout {
        grid-template-columns: 1fr;
    }

    .exam-topbar {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width: 480px) {
    .question-card,
    .question-sidebar {
        padding: 17px;
    }

    .doubtful-control label {
        max-width: 100%;
        flex-wrap: wrap;
    }

    .question-navigation button {
        padding: 10px 12px;
        font-size: 12px;
    }

    .exam-lock-card {
        padding: 30px 20px;
    }

    .exam-lock-card h2 {
        font-size: 23px;
    }
}
</style>

{{-- ==========================================
     KONFIGURASI MATHJAX
========================================== --}}

<script>
window.MathJax = {
    tex: {
        inlineMath: [
            ['\\(', '\\)']
        ],
        displayMath: [
            ['\\[', '\\]']
        ],
        processEscapes: true
    },
    options: {
        skipHtmlTags: [
            'script',
            'noscript',
            'style',
            'textarea',
            'pre',
            'code'
        ]
    },
    chtml: {
        scale: 1,
        matchFontHeight: false
    },
    startup: {
        typeset: true
    }
};
</script>

<script
    defer
    src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js">
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('examContainer');

    if (!container) return;

    const answerUrl = container.dataset.answerUrl;
    const submitUrl = container.dataset.submitUrl;
    const roomUrl = container.dataset.roomUrl;
    const violationUrl = container.dataset.violationUrl;
    const doubtfulUrl = container.dataset.doubtfulUrl;
    const statusUrl = container.dataset.statusUrl;

    const csrfToken = document.getElementById('examCsrf').value;

    const panels = Array.from(document.querySelectorAll('.question-panel'));
    const buttons = Array.from(document.querySelectorAll('.number-button'));

    const previousButton = document.getElementById('previousQuestion');
    const nextButton = document.getElementById('nextQuestion');
    const finishButton = document.getElementById('finishExam');
    const saveStatus = document.getElementById('saveStatus');
    const lockOverlay = document.getElementById('examLockOverlay');

    let currentQuestion = 0;
    let isSubmitting = false;
    let examIsLocked = false;
    let pendingSaves = [];

    const saveQueues = new Map();

    // ==========================================
    // STATUS KUNCI UJIAN
    // ==========================================

    function setExamLocked(locked) {
        examIsLocked = Boolean(locked);

        if (lockOverlay) {
            lockOverlay.style.display = examIsLocked ? 'flex' : 'none';
        }

        container.classList.toggle('exam-is-locked', examIsLocked);

        const controls = container.querySelectorAll(
            '.option-item input, .doubtful-checkbox, ' +
            '.number-button, #previousQuestion, #nextQuestion, #finishExam'
        );

        controls.forEach(function (control) {
            control.disabled = examIsLocked;
        });

        if (!examIsLocked) {
            showQuestion(currentQuestion);

            if (finishButton && !isSubmitting) {
                finishButton.disabled = false;
                finishButton.textContent = 'Kumpulkan Ujian';
            }
        }
    }

    async function checkExamStatus() {
        if (isSubmitting) return;

        try {
            const response = await fetch(statusUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store'
            });

            if (response.status === 401 || response.status === 403) {
                setExamLocked(true);
                return;
            }

            if (!response.ok) return;

            const data = await response.json();

            if (data.status === 'finished') {
                window.location.href = roomUrl;
                return;
            }

            setExamLocked(Boolean(data.is_locked));

        } catch (error) {
            console.error('Gagal memeriksa status ujian:', error);
        }
    }

    checkExamStatus();

    const statusCheckInterval = setInterval(checkExamStatus, 2000);

    // ==========================================
    // DETEKSI PELANGGARAN
    // ==========================================

    let lastTabSwitchTime = 0;
    let pageExitReported = false;

    function reportViolation(eventType) {
        if (isSubmitting) return;

        const now = Date.now();

        if (eventType === 'tab_switch' && now - lastTabSwitchTime < 2000) {
            return;
        }

        if (eventType === 'tab_switch') {
            lastTabSwitchTime = now;

            // Tampilkan overlay seketika.
            setExamLocked(true);
        }

        if (eventType === 'page_exit') {
            if (pageExitReported) return;
            pageExitReported = true;
        }

        const payload = new URLSearchParams();
        payload.append('_token', csrfToken);
        payload.append('event_type', eventType);

        if (navigator.sendBeacon) {
            const sent = navigator.sendBeacon(violationUrl, payload);

            if (sent) return;
        }

        fetch(violationUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: payload.toString(),
            keepalive: true
        }).then(function () {
            checkExamStatus();
        }).catch(function (error) {
            console.error('Gagal mengirim laporan pelanggaran:', error);
        });
    }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'hidden') {
            reportViolation('tab_switch');
        }
    });

    window.addEventListener('pagehide', function () {
        if (!isSubmitting) {
            reportViolation('page_exit');
        }
    });

    // ==========================================
    // NAVIGASI SOAL
    // ==========================================

    function showQuestion(index) {
        if (panels.length === 0 || examIsLocked) return;

        currentQuestion = Math.max(0, Math.min(index, panels.length - 1));

        panels.forEach(function (panel, i) {
            panel.classList.toggle('question-active', i === currentQuestion);
            panel.classList.toggle('question-hidden', i !== currentQuestion);
        });

        buttons.forEach(function (button, i) {
            button.classList.toggle('active', i === currentQuestion);
        });

        if (previousButton) {
            previousButton.disabled = currentQuestion === 0;
        }

        if (nextButton) {
            nextButton.disabled = currentQuestion === panels.length - 1;
        }
    }

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            if (examIsLocked) return;
            showQuestion(Number(button.dataset.target));
        });
    });

    if (previousButton) {
        previousButton.addEventListener('click', function () {
            if (examIsLocked) return;
            showQuestion(currentQuestion - 1);
        });
    }

    if (nextButton) {
        nextButton.addEventListener('click', function () {
            if (examIsLocked) return;
            showQuestion(currentQuestion + 1);
        });
    }

    showQuestion(0);

    // ==========================================
    // STATUS JAWABAN
    // ==========================================

    function updateAnsweredNumbers() {
        buttons.forEach(function (button, index) {
            const panel = panels[index];

            if (!panel) return;

            const checked = panel.querySelector(
                'input[type="radio"]:checked, input[type="checkbox"]:checked'
            );

            button.classList.toggle('answered', !!checked);
        });
    }

    function updateDoubtfulNumber(questionId, isDoubtful) {
        const panelIndex = panels.findIndex(function (panel) {
            return panel.dataset.questionId === String(questionId);
        });

        if (panelIndex === -1) return;

        const button = buttons[panelIndex];
        const panel = panels[panelIndex];

        if (button) {
            button.classList.toggle('doubtful', isDoubtful);
        }

        if (panel) {
            panel.dataset.doubtful = isDoubtful ? '1' : '0';
        }
    }

    // ==========================================
    // SIMPAN STATUS RAGU-RAGU
    // ==========================================

    function saveDoubtfulStatus(checkbox) {
        if (examIsLocked || isSubmitting) {
            return Promise.resolve();
        }

        const questionId = checkbox.dataset.questionId;
        const isDoubtful = checkbox.checked;

        checkbox.disabled = true;

        const request = (async function () {
            saveStatus.textContent = 'Menyimpan status ragu-ragu...';
            saveStatus.style.color = '#d69b25';

            const payload = new URLSearchParams();
            payload.append('_token', csrfToken);
            payload.append('question_id', questionId);
            payload.append('is_doubtful', isDoubtful ? '1' : '0');

            try {
                const response = await fetch(doubtfulUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: payload.toString()
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(
                        data.message || 'Gagal menyimpan status ragu-ragu.'
                    );
                }

                const savedStatus = Boolean(data.is_doubtful);

                checkbox.checked = savedStatus;

                updateDoubtfulNumber(questionId, savedStatus);

                saveStatus.textContent = savedStatus
                    ? '✓ Soal ditandai ragu-ragu'
                    : '✓ Tanda ragu-ragu dihapus';

                saveStatus.style.color = '#15945f';

                return data;

            } catch (error) {
                checkbox.checked = !isDoubtful;

                saveStatus.textContent = error.message;
                saveStatus.style.color = '#c0392b';

                alert(error.message);

                throw error;

            } finally {
                checkbox.disabled = examIsLocked;
            }
        })();

        pendingSaves.push(request);

        request.finally(function () {
            pendingSaves = pendingSaves.filter(function (item) {
                return item !== request;
            });
        }).catch(function () {});

        return request;
    }

    document.querySelectorAll('.doubtful-checkbox').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            if (examIsLocked) return;

            saveDoubtfulStatus(checkbox).catch(function () {});
        });
    });

    // ==========================================
    // SIMPAN JAWABAN PG DAN PGK
    // ==========================================

    function saveAnswer(input) {
        if (examIsLocked || isSubmitting) {
            return Promise.resolve();
        }

        const questionId = input.dataset.questionId;
        const previousRequest = saveQueues.get(questionId) || Promise.resolve();

        const request = previousRequest.catch(function () {
            // Tetap lanjutkan penyimpanan terbaru jika sebelumnya gagal.
        }).then(async function () {
            if (examIsLocked) return;

            const panel = input.closest('.question-panel');

            if (!panel) {
                throw new Error('Panel soal tidak ditemukan.');
            }

            const payload = new URLSearchParams();

            payload.append('_token', csrfToken);
            payload.append('question_id', questionId);

            if (input.dataset.questionType === 'multiple_select') {
                const selectedIds = Array.from(
                    panel.querySelectorAll('input[type="checkbox"]:checked')
                ).map(function (item) {
                    return Number(item.value);
                });

                payload.append(
                    'question_option_ids',
                    JSON.stringify(selectedIds)
                );

            } else {
                const selected = panel.querySelector('input[type="radio"]:checked');

                if (!selected) return;

                payload.append('question_option_id', selected.value);
            }

            saveStatus.textContent = 'Menyimpan jawaban...';
            saveStatus.style.color = '#2872cf';

            const response = await fetch(answerUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: payload.toString()
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal menyimpan jawaban.');
            }

            saveStatus.textContent = '✓ Jawaban berhasil disimpan';
            saveStatus.style.color = '#15945f';

            updateAnsweredNumbers();

            return data;
        });

        saveQueues.set(questionId, request);
        pendingSaves.push(request);

        request.finally(function () {
            pendingSaves = pendingSaves.filter(function (item) {
                return item !== request;
            });

            if (saveQueues.get(questionId) === request) {
                saveQueues.delete(questionId);
            }
        }).catch(function () {});

        return request;
    }

    document.querySelectorAll(
        '.option-item input[type="radio"], .option-item input[type="checkbox"]'
    ).forEach(function (input) {
        input.addEventListener('change', function () {
            if (examIsLocked || isSubmitting) return;

            saveAnswer(input).catch(function (error) {
                saveStatus.textContent = error.message;
                saveStatus.style.color = '#c0392b';
            });

            updateAnsweredNumbers();
        });
    });

    updateAnsweredNumbers();

    // ==========================================
    // KUMPULKAN UJIAN
    // ==========================================

    async function submitExam(autoSubmit = false) {
        if (examIsLocked || isSubmitting) return;

        if (!autoSubmit) {
            const confirmed = confirm(
                'Apakah Anda yakin ingin mengumpulkan ujian? Jawaban tidak dapat diubah setelah dikumpulkan.'
            );

            if (!confirmed) return;
        }

        isSubmitting = true;

        if (finishButton) {
            finishButton.disabled = true;
            finishButton.textContent = 'Mengumpulkan...';
        }

        saveStatus.textContent = 'Memastikan semua jawaban tersimpan...';
        saveStatus.style.color = '#2872cf';

        try {
            while (pendingSaves.length > 0) {
                await Promise.all(pendingSaves);
            }

            const payload = new URLSearchParams();
            payload.append('_token', csrfToken);

            const response = await fetch(submitUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: payload.toString()
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Ujian gagal dikumpulkan.');
            }

            clearInterval(statusCheckInterval);

            alert(
                autoSubmit
                    ? 'Waktu ujian habis. Jawaban Anda telah dikumpulkan.'
                    : 'Ujian berhasil dikumpulkan.'
            );

            window.location.href = data.redirect || roomUrl;

        } catch (error) {
            isSubmitting = false;

            if (finishButton) {
                finishButton.disabled = examIsLocked;
                finishButton.textContent = 'Kumpulkan Ujian';
            }

            saveStatus.textContent = error.message;
            saveStatus.style.color = '#c0392b';

            alert(error.message);
        }
    }

    if (finishButton) {
        finishButton.addEventListener('click', function () {
            submitExam(false);
        });
    }

    // ==========================================
    // TIMER UJIAN
    // ==========================================

    const timerElement = document.getElementById('examTimer');

    if (timerElement) {
        let remaining = Math.max(
            0,
            Number(timerElement.dataset.remaining) || 0
        );

        let timerInterval = null;

        function updateTimer() {
            const hours = Math.floor(remaining / 3600);
            const minutes = Math.floor((remaining % 3600) / 60);
            const seconds = remaining % 60;

            timerElement.textContent =
                String(hours).padStart(2, '0') + ':' +
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            if (remaining <= 0) {
                clearInterval(timerInterval);

                timerElement.textContent = '00:00:00';

                // Jika terkunci, jangan kirim submit otomatis dari sisi siswa.
                // Backend tetap perlu memvalidasi batas waktu ujian.
                if (!examIsLocked) {
                    submitExam(true);
                }

                return;
            }

            remaining--;
        }

        updateTimer();

        timerInterval = setInterval(updateTimer, 1000);
    }
});
</script>
@endsection
