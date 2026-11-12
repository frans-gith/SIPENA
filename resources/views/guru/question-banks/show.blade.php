
@extends('layouts.app')

@section('title', 'Detail Bank Soal')
@section('page-title', 'Detail Bank Soal')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

<style>
    .detail-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .detail-header h2 {
        margin: 0 0 6px;
        font-size: 23px;
        color: #172033;
    }

    .detail-header p {
        margin: 0;
        color: #8992a3;
        font-size: 13px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        padding: 11px 17px;
        border-radius: 9px;
        background: #f1f3f8;
        color: #374151;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #e5e9f2;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #e8ebf2;
        border-radius: 13px;
        padding: 23px;
    }

    .detail-card h3 {
        margin: 0 0 20px;
        font-size: 16px;
        color: #172033;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .info-item small {
        display: block;
        color: #8992a3;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .info-item strong {
        color: #273449;
        font-size: 14px;
    }

    .description {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #edf0f5;
    }

    .description small {
        color: #8992a3;
        font-size: 12px;
    }

    .description p {
        color: #475166;
        font-size: 13px;
        line-height: 1.7;
    }

    .question-card {
        border: 1px solid #e8ebf2;
        border-radius: 11px;
        padding: 20px;
        margin-bottom: 16px;
    }

    .question-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .question-number {
        font-size: 13px;
        font-weight: 700;
        color: #5267d9;
    }

    .question-score {
        font-size: 12px;
        color: #7b8496;
    }

    .question-text {
        color: #263247;
        font-size: 14px;
        line-height: 1.8;
        white-space: pre-line;
        margin-bottom: 15px;
        overflow-wrap: anywhere;
    }

    .question-media-wrapper {
        margin: 15px 0 20px;
    }

    .question-media {
        display: block;
        max-width: 100%;
        max-height: 420px;
        width: auto;
        height: auto;
        border-radius: 9px;
        object-fit: contain;
        background: #f5f6fa;
    }

    .media-label {
        display: block;
        color: #8992a3;
        font-size: 11px;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .media-error {
        padding: 12px 14px;
        border-radius: 8px;
        background: #fff5f5;
        border: 1px solid #fecaca;
        color: #b42318;
        font-size: 12px;
    }

    .option-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .option-item {
        padding: 12px 14px;
        border: 1px solid #e8ebf2;
        border-radius: 8px;
        color: #475166;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .option-item.correct {
        background: #edfaf2;
        border-color: #a7e4bc;
        color: #187443;
    }

    .correct-label {
        display: inline-block;
        margin-left: 8px;
        font-size: 10px;
        font-weight: 700;
    }

    .explanation {
        margin-top: 16px;
        padding: 14px;
        background: #f6f7fb;
        border-radius: 8px;
        font-size: 13px;
        color: #566176;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .empty-state {
        padding: 35px;
        text-align: center;
        color: #8992a3;
        background: #f8f9fc;
        border-radius: 10px;
        font-size: 13px;
    }

    .success-message {
        padding: 13px 16px;
        border-radius: 9px;
        background: #edfaf2;
        color: #187443;
        font-size: 13px;
    }

    .question-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #edf0f5;
    }

    .btn-delete-question {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 14px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fff5f5;
        color: #dc2626;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-delete-question:hover {
        background: #fee2e2;
        border-color: #fca5a5;
    }

    .btn-delete-question:active {
        transform: scale(0.97);
    }

    /* TAMPILAN EQUATION */
    .question-text mjx-container,
    .option-item mjx-container,
    .explanation mjx-container,
    .description mjx-container {
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }

    mjx-container[display="true"] {
        margin: 14px 0 !important;
        overflow-x: auto;
        overflow-y: hidden;
        max-width: 100%;
        padding: 4px 0;
    }

    @media(max-width: 650px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 16px;
        }

        .question-card {
            padding: 15px;
        }

        .question-media {
            max-height: 300px;
        }
    }
</style>

<div class="detail-page">

    {{-- HEADER --}}
    <div class="detail-header">
        <div>
            <h2>Detail Bank Soal</h2>
            <p>Informasi bank soal dan daftar pertanyaan.</p>
        </div>

        <a href="{{ route('guru.question-banks.index') }}"
           class="btn-back">
            ← Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="media-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- INFORMASI BANK --}}
    <div class="detail-card">

        <h3>Informasi Bank Soal</h3>

        <div class="info-grid">

            <div class="info-item">
                <small>Nama Bank Soal</small>
                <strong>{{ $bank->name }}</strong>
            </div>

            <div class="info-item">
                <small>Mata Pelajaran</small>
                <strong>{{ $bank->subject->name ?? '-' }}</strong>
            </div>

            <div class="info-item">
                <small>Tingkat Kesulitan</small>
                <strong>{{ ucfirst($bank->difficulty ?? '-') }}</strong>
            </div>

            <div class="info-item">
                <small>Jumlah Pertanyaan</small>
                <strong>{{ $questions->count() }} soal</strong>
            </div>

            <div class="info-item">
                <small>Status</small>
                <strong>
                    {{ $bank->is_active ? 'Aktif' : 'Tidak Aktif' }}
                </strong>
            </div>

            <div class="info-item">
                <small>Tanggal Dibuat</small>
                <strong>
                    {{ $bank->created_at
                        ? $bank->created_at->format('d-m-Y H:i')
                        : '-' }}
                </strong>
            </div>

        </div>

        @if($bank->description)
            <div class="description">
                <small>Deskripsi</small>
                <p>{{ $bank->description }}</p>
            </div>
        @endif

    </div>

    {{-- DAFTAR PERTANYAAN --}}
    <div class="detail-card">

        <h3>
            Daftar Pertanyaan ({{ $questions->count() }})
        </h3>

        @forelse($questions as $index => $question)

            <div class="question-card">

                <div class="question-top">
                    <span class="question-number">
                        Pertanyaan {{ $index + 1 }}
                    </span>

                    <span class="question-score">
                        Nilai: {{ $question->score ?? 1 }}
                    </span>
                </div>

                {{-- TEKS SOAL --}}
                <div class="question-text math-content">
                    {{ $question->question_text }}
                </div>

                {{-- MEDIA SOAL --}}
                @if(!empty($question->question_image))

                    @php
                        $mediaPath = $question->question_image;
                        $mediaType = $question->question_media_type;

                        $mediaExists = Storage::disk('public')->exists($mediaPath);

                        $mediaUrl = $mediaExists
                            ? Storage::disk('public')->url($mediaPath)
                            : null;

                        $extension = strtolower(
                            pathinfo($mediaPath, PATHINFO_EXTENSION)
                        );
                    @endphp

                    <div class="question-media-wrapper">

                        <span class="media-label">
                            MEDIA PERTANYAAN
                        </span>

                        @if(!$mediaExists)

                            <div class="media-error">
                                File media tidak ditemukan di penyimpanan.
                                <br>
                                <strong>Path:</strong> {{ $mediaPath }}
                            </div>

                        @elseif($mediaType === 'image')

                            <img
                                src="{{ $mediaUrl }}"
                                alt="Gambar pertanyaan {{ $index + 1 }}"
                                class="question-media"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                            >

                            <div class="media-error" style="display:none;">
                                Gambar gagal dimuat oleh browser.
                                Periksa symbolic link storage dan URL file.
                            </div>

                        @elseif($mediaType === 'video')

                            <video
                                class="question-media"
                                controls
                                preload="metadata"
                            >
                                <source
                                    src="{{ $mediaUrl }}"
                                    type="{{ $extension === 'webm' ? 'video/webm' : ($extension === 'ogg' ? 'video/ogg' : 'video/mp4') }}"
                                >

                                Browser tidak mendukung pemutaran video.
                            </video>

                        @else

                            <div class="media-error">
                                Jenis media tidak dikenali.
                                <br>
                                <strong>Jenis:</strong> {{ $mediaType ?? '-' }}
                            </div>

                        @endif

                    </div>

                @endif

                {{-- PILIHAN JAWABAN --}}
                @if($question->options && $question->options->count() > 0)

                    <div class="option-list">

                        @foreach($question->options as $option)

                            <div class="option-item math-content {{ $option->is_correct ? 'correct' : '' }}">

                                <strong>
                                    {{ $option->option_label }}.
                                </strong>

                                {{ $option->option_text }}

                                @if($option->is_correct)
                                    <span class="correct-label">
                                        JAWABAN BENAR
                                    </span>
                                @endif

                            </div>

                        @endforeach

                    </div>

                @endif

                {{-- PEMBAHASAN --}}
                @if($question->explanation)

                    <div class="explanation math-content">
                        <strong>Pembahasan:</strong>

                        <p style="margin:6px 0 0;">
                            {{ $question->explanation }}
                        </p>
                    </div>

                @endif

                {{-- TOMBOL HAPUS PERTANYAAN --}}
                <div class="question-actions">

                    <form
                        action="{{ route(
                            'guru.question-banks.questions.destroy',
                            [
                                'questionBank' => $bank->id,
                                'question' => $question->id
                            ]
                        ) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertanyaan nomor {{ $index + 1 }}? Pilihan jawaban dan media pertanyaan ini juga akan dihapus. Tindakan ini tidak dapat dibatalkan.');"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn-delete-question"
                        >
                            <i class="fas fa-trash-alt"></i>
                            Hapus Pertanyaan
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="empty-state">
                Belum ada pertanyaan di bank soal ini.
            </div>

        @endforelse

    </div>

</div>

@endsection

{{-- MATHJAX EQUATION RENDERER --}}
@push('scripts')

<script>
    window.MathJax = {
        tex: {
            inlineMath: [
                ['\\(', '\\)'],
                ['$', '$']
            ],
            displayMath: [
                ['\\[', '\\]'],
                ['$$', '$$']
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
    id="MathJax-script"
    src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js">
</script>

@endpush
