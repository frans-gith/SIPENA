
@extends('layouts.app')

@section('title', 'Detail Hasil Ujian')
@section('page-title', 'Detail Hasil Ujian')

@section('content')

<style>
    .detail-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
        color: #172033;
    }

    .detail-header,
    .detail-card,
    .question-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .035);
    }

    .detail-header {
        padding: 22px;
    }

    .detail-header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .detail-header h2 {
        margin: 0;
        font-size: 21px;
        font-weight: 800;
    }

    .detail-header p {
        margin: 6px 0 0;
        color: #8791a2;
        font-size: 12px;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 15px;
        border: 1px solid #e1e6ef;
        border-radius: 9px;
        color: #596579;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .back-button:hover {
        background: #f7f8fc;
        color: #315bea;
    }

    .student-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-top: 22px;
    }

    .student-info {
        padding: 14px;
        border: 1px solid #edf0f5;
        border-radius: 11px;
    }

    .student-info span {
        display: block;
        color: #929bad;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .student-info strong {
        font-size: 13px;
        color: #263247;
        overflow-wrap: anywhere;
    }

    .score-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .summary-item {
        padding: 18px;
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 13px;
    }

    .summary-item span {
        display: block;
        color: #8791a2;
        font-size: 11px;
        font-weight: 600;
    }

    .summary-item strong {
        display: block;
        margin-top: 8px;
        font-size: 24px;
        font-weight: 800;
    }

    .text-blue { color: #315bea; }
    .text-green { color: #159765; }
    .text-red { color: #dc4c4c; }
    .text-orange { color: #d18a24; }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .section-heading h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
    }

    .section-heading p {
        margin: 5px 0 0;
        color: #929bad;
        font-size: 12px;
    }

    .question-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .question-card {
        overflow: hidden;
    }

    .question-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 15px 19px;
        background: #fafbfe;
        border-bottom: 1px solid #edf0f5;
    }

    .question-number {
        font-size: 13px;
        font-weight: 800;
    }

    .question-type {
        margin-left: 8px;
        color: #929bad;
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-correct {
        background: #e8f8f0;
        color: #159765;
    }

    .status-wrong {
        background: #fff0f0;
        color: #dc4c4c;
    }

    .status-unanswered {
        background: #fff6e7;
        color: #bd801c;
    }

    .status-ungraded {
        background: #eef2ff;
        color: #5365b5;
    }

    .question-body {
        padding: 20px;
    }

    .question-text {
        color: #263247;
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .question-image {
        display: block;
        max-width: 100%;
        max-height: 350px;
        margin-top: 15px;
        border-radius: 10px;
        border: 1px solid #e9edf3;
    }

    .options-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 20px;
    }

    .option-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 13px 14px;
        border: 1px solid #e9edf3;
        border-radius: 10px;
        background: #fff;
    }

    .option-item.option-selected {
        border-color: #315bea;
        background: #f5f7ff;
    }

    .option-item.option-correct {
        border-color: #20a477;
        background: #f0fbf5;
    }

    .option-label {
        display: flex;
        flex: 0 0 27px;
        width: 27px;
        height: 27px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f0f2f6;
        color: #596579;
        font-size: 11px;
        font-weight: 800;
    }

    .option-item.option-correct .option-label {
        background: #d9f5e7;
        color: #128456;
    }

    .option-content {
        flex: 1;
        min-width: 0;
        color: #475467;
        font-size: 12px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .option-flags {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 7px;
    }

    .mini-flag {
        display: inline-block;
        padding: 4px 7px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
    }

    .flag-selected {
        background: #e8edff;
        color: #315bea;
    }

    .flag-correct {
        background: #dff7e9;
        color: #128456;
    }

    .option-image {
        display: block;
        max-width: 220px;
        max-height: 160px;
        margin-top: 8px;
        border-radius: 8px;
    }

    .answer-box {
        margin-top: 18px;
        padding: 15px;
        border: 1px solid #e9edf3;
        border-radius: 10px;
        background: #fafbfe;
    }

    .answer-box h4 {
        margin: 0 0 8px;
        color: #344054;
        font-size: 12px;
        font-weight: 800;
    }

    .answer-box p {
        margin: 0;
        color: #596579;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .answer-box.correct {
        border-color: #c9edda;
        background: #f2fbf6;
    }

    .answer-box.wrong {
        border-color: #f4d1d1;
        background: #fff7f7;
    }

    .explanation-box {
        margin-top: 12px;
        padding: 15px;
        border-radius: 10px;
        background: #f5f7ff;
    }

    .explanation-box h4 {
        margin: 0 0 8px;
        color: #315bea;
        font-size: 12px;
        font-weight: 800;
    }

    .explanation-box p {
        margin: 0;
        color: #596579;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
    }

    .empty-questions {
        padding: 40px 20px;
        text-align: center;
        color: #929bad;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .student-grid,
        .score-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 560px) {
        .student-grid,
        .score-summary {
            grid-template-columns: 1fr 1fr;
        }

        .detail-header,
        .question-body {
            padding: 15px;
        }

        .question-top {
            padding: 13px 15px;
        }
    }
</style>

@php
    /*
    |--------------------------------------------------------------------------
    | DATA DARI RESULT CONTROLLER
    |--------------------------------------------------------------------------
    */

    $questions = $questionDetails ?? collect();

    $correctCount = $detailSummary['correct'] ?? 0;
    $wrongCount = $detailSummary['wrong'] ?? 0;
    $unansweredCount = $detailSummary['unanswered'] ?? 0;

    $statusText = [
        'correct' => 'BENAR',
        'wrong' => 'SALAH',
        'unanswered' => 'TIDAK DIJAWAB',
        'ungraded' => 'BELUM DINILAI',
    ];

    $statusClass = [
        'correct' => 'status-correct',
        'wrong' => 'status-wrong',
        'unanswered' => 'status-unanswered',
        'ungraded' => 'status-ungraded',
    ];

    $typeText = [
        'pilihan_ganda' => 'Pilihan Ganda',
        'multiple_choice' => 'Pilihan Ganda',
        'pilihan_ganda_kompleks' => 'Pilihan Ganda Kompleks',
        'multiple_answer' => 'Pilihan Ganda Kompleks',
        'multiple_select' => 'Pilihan Ganda Kompleks',
        'checkbox' => 'Pilihan Ganda Kompleks',
        'essay' => 'Esai',
        'esai' => 'Esai',
        'isian' => 'Isian',
    ];
@endphp

<div class="detail-page">

    {{-- INFORMASI SISWA DAN UJIAN --}}
    <div class="detail-header">

        <div class="detail-header-top">
            <div>
                <h2>Detail Pengerjaan Ujian</h2>
                <p>Periksa soal, jawaban siswa, kunci jawaban, dan pembahasan.</p>
            </div>

            <a href="{{ route('guru.results.index', request()->only(['exam_id', 'class_name', 'page'])) }}"
               class="back-button">
                ← Kembali ke Hasil Ujian
            </a>
        </div>

        <div class="student-grid">

            <div class="student-info">
                <span>Nama Siswa</span>
                <strong>{{ $result->student_name }}</strong>
            </div>

            <div class="student-info">
                <span>NIS</span>
                <strong>{{ $result->nipd ?? '-' }}</strong>
            </div>

            <div class="student-info">
                <span>Kelas</span>
                <strong>{{ $result->class_name ?? '-' }}</strong>
            </div>

            <div class="student-info">
                <span>Paket Ujian</span>
                <strong>{{ $result->exam_title }}</strong>
            </div>

            <div class="student-info">
                <span>Mata Pelajaran</span>
                <strong>{{ $result->subject_name ?? '-' }}</strong>
            </div>

            <div class="student-info">
                <span>Tanggal Pengerjaan</span>
                <strong>
                    {{ $result->created_at
                        ? \Carbon\Carbon::parse($result->created_at)->format('d/m/Y H:i')
                        : '-' }}
                </strong>
            </div>

            <div class="student-info">
                <span>Jumlah Soal</span>
                <strong>{{ $questions->count() }}</strong>
            </div>

            <div class="student-info">
                <span>Nilai Akhir</span>
                <strong>
                    {{ number_format((float) $result->final_score, 2, ',', '.') }}
                </strong>
            </div>

        </div>
    </div>

    {{-- RINGKASAN NILAI --}}
    <div class="score-summary">

        <div class="summary-item">
            <span>Jawaban Benar</span>
            <strong class="text-green">{{ $correctCount }}</strong>
        </div>

        <div class="summary-item">
            <span>Jawaban Salah</span>
            <strong class="text-red">{{ $wrongCount }}</strong>
        </div>

        <div class="summary-item">
            <span>Tidak Dijawab</span>
            <strong class="text-orange">{{ $unansweredCount }}</strong>
        </div>

        <div class="summary-item">
            <span>Nilai Akhir</span>
            <strong class="text-blue">
                {{ number_format((float) $result->final_score, 2, ',', '.') }}
            </strong>
        </div>

    </div>

    {{-- DAFTAR SOAL DAN JAWABAN --}}
    <div class="detail-card">

        <div class="section-heading">
            <div>
                <h3>Seluruh Soal dan Jawaban Siswa</h3>
                <p>
                    Menampilkan {{ $questions->count() }} soal sesuai urutan paket ujian.
                </p>
            </div>
        </div>

        <div style="padding:20px;">

            @forelse($questions as $index => $question)

                @php
                    /*
                    |--------------------------------------------------------------------------
                    | NORMALISASI DATA JAWABAN SISWA
                    |--------------------------------------------------------------------------
                    */

                    $options = collect($question->options ?? [])
                        ->sortBy('order_number')
                        ->values();

                    $studentTextAnswer = trim(
                        (string) ($question->student_text_answer ?? '')
                    );

                    // Ambil ID pilihan dari controller.
                    $selectedOptionIds = collect(
                        $question->selected_option_ids ?? []
                    );

                    // Ambil ID pilihan dari relasi answers jika tersedia.
                    if (isset($question->answers)) {
                        $answerOptionIds = collect($question->answers)
                            ->pluck('question_option_id')
                            ->filter();

                        $selectedOptionIds = $selectedOptionIds->merge(
                            $answerOptionIds
                        );
                    }

                    /*
                     * Jika jawaban tersimpan dalam bentuk JSON:
                     * [151,152]
                     * ubah menjadi array ID.
                     */
                    $decodedStudentAnswer = json_decode(
                        $studentTextAnswer,
                        true
                    );

                    if (is_array($decodedStudentAnswer)) {
                        $selectedOptionIds = $selectedOptionIds->merge(
                            collect($decodedStudentAnswer)->flatten()
                        );
                    } elseif (is_numeric($studentTextAnswer)) {
                        $selectedOptionIds->push($studentTextAnswer);
                    }

                    // Bersihkan dan samakan tipe ID menjadi integer.
                    $selectedOptionIds = $selectedOptionIds
                        ->filter(fn ($id) => is_numeric($id))
                        ->map(fn ($id) => (int) $id)
                        ->unique()
                        ->values()
                        ->all();

                    // Normalisasi ID kunci jawaban.
                    $correctOptionIds = collect(
                        $question->correct_option_ids ?? []
                    )
                        ->map(fn ($id) => (int) $id)
                        ->unique()
                        ->values()
                        ->all();

                    /*
                    |--------------------------------------------------------------------------
                    | STATUS JAWABAN
                    |--------------------------------------------------------------------------
                    */

                    if (!$question->is_answered) {
                        $answerStatus = 'unanswered';
                    } elseif ($question->is_correct === true) {
                        $answerStatus = 'correct';
                    } elseif ($question->is_correct === false) {
                        $answerStatus = 'wrong';
                    } else {
                        $answerStatus = 'ungraded';
                    }

                    $type = strtolower(
                        trim((string) $question->question_type)
                    );

                    $typeLabel = $typeText[$type]
                        ?? ucfirst(str_replace('_', ' ', $type));

                    $isMultiple = in_array($type, [
                        'pilihan_ganda_kompleks',
                        'multiple_answer',
                        'multiple_select',
                        'checkbox',
                    ], true);

                    /*
                    |--------------------------------------------------------------------------
                    | KONVERSI ID MENJADI LABEL A, B, C, D, E
                    |--------------------------------------------------------------------------
                    */

                    $selectedLabels = $options
                        ->filter(function ($option) use ($selectedOptionIds) {
                            return in_array(
                                (int) $option->id,
                                $selectedOptionIds,
                                true
                            );
                        })
                        ->pluck('option_label')
                        ->filter()
                        ->implode(', ');

                    $correctLabels = $options
                        ->filter(function ($option) use ($correctOptionIds) {
                            return in_array(
                                (int) $option->id,
                                $correctOptionIds,
                                true
                            );
                        })
                        ->pluck('option_label')
                        ->filter()
                        ->implode(', ');

                    /*
                    |--------------------------------------------------------------------------
                    | FALLBACK JIKA DATA ID TIDAK DITEMUKAN
                    |--------------------------------------------------------------------------
                    | Jangan tampilkan JSON ID mentah kepada guru.
                    */

                    $hasSelectedOptions = count($selectedOptionIds) > 0;

                    $displayStudentAnswer = $selectedLabels;

                    if (!$hasSelectedOptions && $studentTextAnswer !== '') {
                        // Jawaban teks esai/isian tetap ditampilkan.
                        if (!is_array($decodedStudentAnswer)
                            && !is_numeric($studentTextAnswer)) {
                            $displayStudentAnswer = $studentTextAnswer;
                        }
                    }
                @endphp

                <div class="question-list">

                    <article class="question-card">

                        {{-- HEADER SOAL --}}
                        <div class="question-top">

                            <div>
                                <span class="question-number">
                                    Soal {{ $question->number ?? ($index + 1) }}
                                </span>

                                <span class="question-type">
                                    {{ $typeLabel }}

                                    @if($isMultiple)
                                        · Bisa memilih lebih dari satu
                                    @endif
                                </span>
                            </div>

                            <span class="status-badge {{ $statusClass[$answerStatus] ?? 'status-ungraded' }}">
                                {{ $statusText[$answerStatus] ?? 'BELUM DINILAI' }}
                            </span>

                        </div>

                        {{-- ISI SOAL --}}
                        <div class="question-body">

                            <div class="question-text">
                                {!! nl2br(e($question->question_text)) !!}
                            </div>

                            {{-- GAMBAR SOAL --}}
                            @if($question->question_image)
                                <img
                                    src="{{ asset('storage/' . ltrim($question->question_image, '/')) }}"
                                    alt="Gambar soal {{ $index + 1 }}"
                                    class="question-image"
                                >
                            @endif

                            {{-- PILIHAN JAWABAN --}}
                            @if($options->count())

                                <div class="options-list">

                                    @foreach($options as $option)

                                        @php
                                            $isSelected = in_array(
                                                (int) $option->id,
                                                $selectedOptionIds,
                                                true
                                            );

                                            $isCorrectOption = in_array(
                                                (int) $option->id,
                                                $correctOptionIds,
                                                true
                                            );

                                            $optionClasses = [];

                                            if ($isSelected) {
                                                $optionClasses[] = 'option-selected';
                                            }

                                            if ($isCorrectOption) {
                                                $optionClasses[] = 'option-correct';
                                            }
                                        @endphp

                                        <div class="option-item {{ implode(' ', $optionClasses) }}">

                                            <div class="option-label">
                                                {{ $option->option_label }}
                                            </div>

                                            <div class="option-content">

                                                {!! nl2br(e($option->option_text)) !!}

                                                @if($option->option_image)
                                                    <img
                                                        src="{{ asset('storage/' . ltrim($option->option_image, '/')) }}"
                                                        alt="Gambar pilihan {{ $option->option_label }}"
                                                        class="option-image"
                                                    >
                                                @endif

                                                <div class="option-flags">

                                                    @if($isSelected)
                                                        <span class="mini-flag flag-selected">
                                                            DIPILIH SISWA
                                                        </span>
                                                    @endif

                                                    @if($isCorrectOption)
                                                        <span class="mini-flag flag-correct">
                                                            KUNCI JAWABAN
                                                        </span>
                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @endif

                            {{-- JAWABAN SISWA --}}
                            <div class="answer-box {{ $answerStatus === 'correct' ? 'correct' : ($answerStatus === 'wrong' ? 'wrong' : '') }}">

                                <h4>Jawaban Siswa</h4>

                                @if($displayStudentAnswer !== '')
                                    <p>{{ $displayStudentAnswer }}</p>
                                @elseif($hasSelectedOptions)
                                    <p>Label pilihan tidak ditemukan pada opsi soal.</p>
                                @else
                                    <p>Siswa tidak mengisi jawaban.</p>
                                @endif

                            </div>

                            {{-- KUNCI JAWABAN --}}
                            @if($options->count())

                                <div class="answer-box correct">

                                    <h4>Kunci Jawaban</h4>

                                    <p>
                                        {{ $correctLabels !== '' ? $correctLabels : 'Belum tersedia' }}
                                    </p>

                                </div>

                            @endif

                            {{-- PEMBAHASAN --}}
                            @if($question->explanation)

                                <div class="explanation-box">

                                    <h4>Pembahasan</h4>

                                    <p>{{ $question->explanation }}</p>

                                </div>

                            @endif

                        </div>

                    </article>

                </div>

            @empty

                <div class="empty-questions">
                    Belum ada soal yang terhubung dengan paket ujian ini.
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
