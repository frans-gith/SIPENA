
@extends('layouts.app')

@section('title', 'Hasil Ujian')
@section('page-title', 'Hasil Ujian')

@section('content')

<style>
    .results-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .results-heading h2 {
        margin: 0;
        font-size: 23px;
        font-weight: 800;
        color: #172033;
    }

    .results-heading p {
        margin: 6px 0 0;
        color: #7b8496;
        font-size: 13px;
    }

    .result-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .result-stat,
    .analysis-card,
    .results-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .035);
    }

    .result-stat {
        padding: 20px;
    }

    .result-stat-label,
    .analysis-box-label {
        color: #7b8496;
        font-size: 12px;
        font-weight: 600;
    }

    .result-stat-value {
        margin-top: 11px;
        color: #172033;
        font-size: 27px;
        font-weight: 800;
    }

    .result-stat small,
    .analysis-box small {
        display: block;
        margin-top: 5px;
        color: #9aa3b2;
        font-size: 11px;
    }

    .analysis-card,
    .results-card {
        overflow: hidden;
    }

    .analysis-header,
    .results-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .analysis-header h3,
    .results-card-header h3 {
        margin: 0;
        color: #172033;
        font-size: 16px;
        font-weight: 800;
    }

    .analysis-header p,
    .results-card-header p {
        margin: 5px 0 0;
        color: #8a93a3;
        font-size: 12px;
    }

    .analysis-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .analysis-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .analysis-box {
        padding: 18px;
        border: 1px solid #edf0f5;
        border-radius: 13px;
    }

    .analysis-box-value {
        margin-top: 9px;
        color: #172033;
        font-size: 25px;
        font-weight: 800;
    }

    .analysis-section-title {
        margin: 0 0 13px;
        color: #172033;
        font-size: 14px;
        font-weight: 800;
    }

    .distribution-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .distribution-item {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .distribution-info {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #596579;
        font-size: 12px;
    }

    .distribution-info strong {
        color: #172033;
    }

    .progress-track {
        width: 100%;
        height: 9px;
        overflow: hidden;
        border-radius: 20px;
        background: #edf0f5;
    }

    .progress-fill {
        width: 0;
        height: 100%;
        border-radius: 20px;
        transition: width .5s ease;
    }

    .fill-high,
    .fill-easy {
        background: #20a477;
    }

    .fill-medium,
    .fill-moderate {
        background: #e7a638;
    }

    .fill-low,
    .fill-hard {
        background: #e15c5c;
    }

    .question-highlight-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .question-highlight {
        padding: 17px;
        border: 1px solid #edf0f5;
        border-radius: 12px;
    }

    .question-highlight-label {
        color: #929bad;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .question-highlight p {
        margin: 9px 0;
        color: #344054;
        font-size: 12px;
        line-height: 1.6;
    }

    .question-highlight strong {
        color: #172033;
        font-size: 13px;
    }

    .analysis-note {
        padding: 13px 15px;
        border-radius: 10px;
        background: #f5f7ff;
        color: #596579;
        font-size: 12px;
        line-height: 1.7;
    }

    /* FILTER ANALISIS */
    .analysis-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .035);
    }

    .analysis-filter select {
        min-width: 190px;
        height: 42px;
        padding: 0 13px;
        border: 1px solid #e0e5ed;
        border-radius: 9px;
        background: #fff;
        color: #344054;
        font-size: 13px;
        outline: none;
    }

    .analysis-filter button,
    .analysis-filter a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 42px;
        padding: 0 18px;
        border: 0;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .apply-filter {
        background: #315bea;
        color: #fff;
    }

    .apply-filter:hover {
        background: #2448c7;
    }

    .reset-filter {
        border: 1px solid #e0e5ed !important;
        background: #fff;
        color: #596579;
    }

    .reset-filter:hover {
        background: #f5f7fa;
    }

    .print-analysis {
        background: #159765;
        color: #fff;
    }

    .print-analysis:hover {
        background: #117b53;
    }

    .print-only {
        display: none;
    }

    .results-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    /* TOMBOL PDF */
    .pdf-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        background: #dc2626;
        color: #fff;
        text-decoration: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
        white-space: nowrap;
    }

    .pdf-button:hover {
        background: #b91c1c;
        color: #fff;
        transform: translateY(-2px);
    }

    /* TOMBOL EXCEL */
    .excel-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        background: #159765;
        color: #fff;
        text-decoration: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
        white-space: nowrap;
    }

    .excel-button:hover {
        background: #117b53;
        color: #fff;
        transform: translateY(-2px);
    }

    .export-buttons {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .detail-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #dbe5ff;
        border-radius: 8px;
        background: #eff4ff;
        color: #315bea;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s ease;
    }

    .detail-button:hover {
        background: #315bea;
        border-color: #315bea;
        color: #fff;
        transform: translateY(-1px);
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .results-table,
    .question-table {
        width: 100%;
        border-collapse: collapse;
    }

    .results-table {
        min-width: 1050px;
    }

    .question-table {
        min-width: 760px;
    }

    .results-table th,
    .question-table th {
        padding: 14px 18px;
        background: #f8f9fc;
        color: #7b8496;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .results-table td,
    .question-table td {
        padding: 15px 18px;
        border-bottom: 1px solid #f0f2f6;
        color: #344054;
        font-size: 12px;
        vertical-align: middle;
    }

    .results-table tbody tr:hover,
    .question-table tbody tr:hover {
        background: #fafbff;
    }

    .student-name {
        color: #172033;
        font-size: 13px;
        font-weight: 700;
    }

    .student-identity {
        margin-top: 4px;
        color: #929bad;
        font-size: 11px;
    }

    .exam-name {
        color: #344054;
        font-weight: 700;
    }

    .score {
        font-size: 17px;
        font-weight: 800;
    }

    .score-pass {
        color: #159765;
    }

    .score-fail {
        color: #e05252;
    }

    .score-pending {
        color: #d18a24;
    }

    .result-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-pass,
    .badge-high,
    .badge-easy {
        background: #e8f8f0;
        color: #159765;
    }

    .badge-fail,
    .badge-low,
    .badge-hard {
        background: #fff0f0;
        color: #dc4c4c;
    }

    .badge-pending,
    .badge-medium,
    .badge-moderate {
        background: #fff6e7;
        color: #bd801c;
    }

    .badge-no-data {
        background: #f0f2f5;
        color: #727b8b;
    }

    .question-progress {
        width: 110px;
        height: 7px;
        display: inline-block;
        margin-right: 7px;
        vertical-align: middle;
        background: #edf0f5;
        border-radius: 20px;
        overflow: hidden;
    }

    .question-progress span {
        display: block;
        width: 0;
        height: 100%;
        background: #315bea;
        border-radius: 20px;
    }

    .empty-results {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #f0f3ff;
        color: #315bea;
        font-size: 25px;
    }

    .empty-results h4 {
        margin: 0;
        color: #344054;
        font-size: 15px;
    }

    .empty-results p {
        margin: 7px 0 0;
        color: #929bad;
        font-size: 12px;
    }

    .results-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 22px;
    }

    .results-footer p {
        margin: 0;
        color: #929bad;
        font-size: 12px;
    }

    .pagination-wrapper nav > div:first-child {
        display: none;
    }

    .pagination-wrapper nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pagination-wrapper nav span,
    .pagination-wrapper nav a {
        padding: 7px 11px;
        border: 1px solid #e5e9f0;
        border-radius: 7px;
        color: #596579;
        font-size: 12px;
        text-decoration: none;
    }

    .pagination-wrapper nav span[aria-current="page"] span {
        background: #315bea;
        color: #fff;
        border-color: #315bea;
    }

    @media (max-width: 1000px) {
        .result-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .analysis-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .result-stats,
        .analysis-grid,
        .question-highlight-grid {
            grid-template-columns: 1fr;
        }

        .analysis-filter {
            flex-direction: column;
            align-items: stretch;
        }

        .analysis-filter select,
        .analysis-filter button,
        .analysis-filter a {
            width: 100%;
        }

        .results-card-header {
            align-items: stretch;
            flex-direction: column;
        }

        .export-buttons {
            flex-direction: column;
            width: 100%;
        }

        .results-card-header .pdf-button,
        .results-card-header .excel-button {
            width: 100%;
        }
    }

    /* TAMPILAN CETAK KHUSUS ANALISIS */
    @media print {
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body * {
            visibility: hidden !important;
        }

        #question-analysis-print,
        #question-analysis-print * {
            visibility: visible !important;
        }

        #question-analysis-print {
            display: block !important;
            position: absolute !important;
            top: 0;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            background: #fff;
        }

        #question-analysis-print .print-only {
            display: block !important;
        }

        #question-analysis-print .analysis-card {
            border: none !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        #question-analysis-print .analysis-header {
            padding: 12px 0;
        }

        #question-analysis-print .analysis-body {
            padding: 12px 0;
        }

        #question-analysis-print .table-wrapper {
            overflow: visible !important;
        }

        #question-analysis-print .question-table {
            min-width: 0 !important;
            width: 100% !important;
            border-collapse: collapse !important;
        }

        #question-analysis-print .question-table th,
        #question-analysis-print .question-table td {
            padding: 8px;
            border: 1px solid #d5d9e0 !important;
            color: #222 !important;
            font-size: 9px !important;
        }

        #question-analysis-print .question-table th {
            background: #edf0f5 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        #question-analysis-print .result-badge {
            border: 1px solid #ccc;
            background: #fff !important;
            color: #222 !important;
        }

        #question-analysis-print tr {
            page-break-inside: avoid;
        }

        #question-analysis-print .progress-track,
        #question-analysis-print .question-progress {
            display: none !important;
        }
    }
</style>

@php
    $totalResults = (int) ($summary->total_results ?? 0);
    $averageScore = (float) ($summary->average_score ?? 0);
    $highestScore = (float) ($summary->highest_score ?? 0);
    $lowestScore = (float) ($summary->lowest_score ?? 0);

    $highCount = (int) ($summary->high_count ?? 0);
    $mediumCount = (int) ($summary->medium_count ?? 0);
    $lowCount = (int) ($summary->low_count ?? 0);

    $passedCount = (int) ($summary->passed_count ?? 0);
    $failedCount = (int) ($summary->failed_count ?? 0);
    $pendingCount = (int) ($summary->pending_count ?? 0);

    $highPercent = $totalResults > 0
        ? ($highCount / $totalResults) * 100 : 0;

    $mediumPercent = $totalResults > 0
        ? ($mediumCount / $totalResults) * 100 : 0;

    $lowPercent = $totalResults > 0
        ? ($lowCount / $totalResults) * 100 : 0;

    $selectedExam = request('exam_id')
        ? $exams->firstWhere('id', request('exam_id'))
        : null;
@endphp

<div class="results-page">

    <div class="results-heading">
        <div>
            <h2>Hasil Ujian Siswa</h2>
            <p>Pantau nilai, perkembangan siswa, dan analisis otomatis hasil ujian.</p>
        </div>
    </div>

    {{-- FILTER PAKET UJIAN DAN KELAS --}}
    <form action="{{ route('guru.results.index') }}"
          method="GET"
          class="analysis-filter">

        <select name="exam_id">
            <option value="">Semua Paket Ujian</option>

            @foreach($exams as $exam)
                <option value="{{ $exam->id }}"
                    {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                    {{ $exam->title }}
                </option>
            @endforeach
        </select>

        <select name="class_name">
            <option value="">Semua Kelas</option>

            @foreach($classes as $class)
                <option value="{{ $class }}"
                    {{ request('class_name') == $class ? 'selected' : '' }}>
                    {{ $class }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="apply-filter">
            Terapkan Filter
        </button>

        <a href="{{ route('guru.results.index') }}" class="reset-filter">
            Reset
        </a>

        <button type="button"
                class="print-analysis"
                onclick="window.print()">
            Cetak Analisis
        </button>
    </form>

    {{-- STATISTIK UTAMA --}}
    <div class="result-stats">

        <div class="result-stat">
            <div class="result-stat-label">Total Hasil Ujian</div>
            <div class="result-stat-value">
                {{ number_format($totalResults, 0, ',', '.') }}
            </div>
            <small>Seluruh data sesuai filter</small>
        </div>

        <div class="result-stat">
            <div class="result-stat-label">Rata-rata Nilai</div>
            <div class="result-stat-value">
                {{ number_format($averageScore, 2, ',', '.') }}
            </div>
            <small>Seluruh hasil sesuai filter</small>
        </div>

        <div class="result-stat">
            <div class="result-stat-label">Nilai Tertinggi</div>
            <div class="result-stat-value" style="color:#159765">
                {{ number_format($highestScore, 2, ',', '.') }}
            </div>
            <small>Nilai tertinggi peserta</small>
        </div>

        <div class="result-stat">
            <div class="result-stat-label">Nilai Terendah</div>
            <div class="result-stat-value" style="color:#dc4c4c">
                {{ number_format($lowestScore, 2, ',', '.') }}
            </div>
            <small>Nilai terendah peserta</small>
        </div>

    </div>

    {{-- ANALISIS NILAI SISWA --}}
    <div class="analysis-card">

        <div class="analysis-header">
            <h3>Analisis Otomatis Nilai Siswa</h3>
            <p>Pengelompokan siswa berdasarkan nilai akhir ujian.</p>
        </div>

        <div class="analysis-body">

            <div class="analysis-grid">

                <div class="analysis-box">
                    <div class="analysis-box-label">Nilai Tinggi</div>
                    <div class="analysis-box-value" style="color:#159765">
                        {{ $highCount }}
                    </div>
                    <small>Nilai 80–100</small>
                </div>

                <div class="analysis-box">
                    <div class="analysis-box-label">Nilai Sedang</div>
                    <div class="analysis-box-value" style="color:#d18a24">
                        {{ $mediumCount }}
                    </div>
                    <small>Nilai 60–79,99</small>
                </div>

                <div class="analysis-box">
                    <div class="analysis-box-label">Nilai Rendah</div>
                    <div class="analysis-box-value" style="color:#dc4c4c">
                        {{ $lowCount }}
                    </div>
                    <small>Nilai di bawah 60</small>
                </div>

            </div>

            <div>
                <h4 class="analysis-section-title">Distribusi Nilai Siswa</h4>

                @if($totalResults > 0)

                    <div class="distribution-list">

                        <div class="distribution-item">
                            <div class="distribution-info">
                                <span>Nilai Tinggi</span>
                                <strong>
                                    {{ $highCount }} siswa
                                    ({{ number_format($highPercent, 1) }}%)
                                </strong>
                            </div>

                            <div class="progress-track">
                                <div class="progress-fill fill-high"
                                     data-progress-width="{{ $highPercent }}"></div>
                            </div>
                        </div>

                        <div class="distribution-item">
                            <div class="distribution-info">
                                <span>Nilai Sedang</span>
                                <strong>
                                    {{ $mediumCount }} siswa
                                    ({{ number_format($mediumPercent, 1) }}%)
                                </strong>
                            </div>

                            <div class="progress-track">
                                <div class="progress-fill fill-medium"
                                     data-progress-width="{{ $mediumPercent }}"></div>
                            </div>
                        </div>

                        <div class="distribution-item">
                            <div class="distribution-info">
                                <span>Nilai Rendah</span>
                                <strong>
                                    {{ $lowCount }} siswa
                                    ({{ number_format($lowPercent, 1) }}%)
                                </strong>
                            </div>

                            <div class="progress-track">
                                <div class="progress-fill fill-low"
                                     data-progress-width="{{ $lowPercent }}"></div>
                            </div>
                        </div>

                    </div>

                @else
                    <div class="empty-results">
                        <h4>Belum Ada Data Nilai</h4>
                        <p>Analisis nilai akan muncul setelah siswa menyelesaikan ujian.</p>
                    </div>
                @endif
            </div>

            <div class="analysis-note">
                <strong>Ringkasan:</strong>
                Dari {{ $totalResults }} hasil ujian,
                terdapat {{ $highCount }} siswa dengan nilai tinggi,
                {{ $mediumCount }} siswa dengan nilai sedang,
                dan {{ $lowCount }} siswa dengan nilai rendah.
                Status kelulusan tetap mengikuti aturan kelulusan sistem.
            </div>

        </div>
    </div>

    {{-- AREA CETAK ANALISIS SOAL --}}
    <div id="question-analysis-print">

        {{-- INFORMASI KHUSUS LAPORAN CETAK --}}
        <div class="print-only" style="margin-bottom:20px;">
            <h2 style="margin:0 0 8px; color:#172033; font-size:20px;">
                LAPORAN ANALISIS TINGKAT KESULITAN SOAL
            </h2>

            <p style="margin:4px 0; font-size:12px;">
                Paket Ujian:
                <strong>
                    {{ $selectedExam->title ?? 'Semua Paket Ujian' }}
                </strong>
            </p>

            <p style="margin:4px 0; font-size:12px;">
                Kelas:
                <strong>{{ request('class_name') ?: 'Semua Kelas' }}</strong>
            </p>

            <p style="margin:4px 0; font-size:12px;">
                Tanggal Cetak:
                <strong>{{ now()->format('d-m-Y H:i') }}</strong>
            </p>

            <hr style="margin-top:15px; border:0; border-top:1px solid #ccc;">
        </div>

        {{-- ANALISIS KESULITAN SOAL --}}
        <div class="analysis-card">

            <div class="analysis-header">
                <h3>Analisis Tingkat Kesulitan Soal</h3>
                <p>
                    Persentase dihitung dari jumlah peserta yang menjawab benar
                    dibandingkan dengan jumlah peserta yang memiliki hasil ujian.
                </p>
            </div>

            <div class="analysis-body">

                <div class="analysis-grid">

                    <div class="analysis-box">
                        <div class="analysis-box-label">Soal Mudah</div>
                        <div class="analysis-box-value" style="color:#159765">
                            {{ $easyQuestions }}
                        </div>
                        <small>Persentase benar minimal 70%</small>
                    </div>

                    <div class="analysis-box">
                        <div class="analysis-box-label">Soal Sedang</div>
                        <div class="analysis-box-value" style="color:#d18a24">
                            {{ $mediumQuestions }}
                        </div>
                        <small>Persentase benar 30–69,99%</small>
                    </div>

                    <div class="analysis-box">
                        <div class="analysis-box-label">Soal Sulit</div>
                        <div class="analysis-box-value" style="color:#dc4c4c">
                            {{ $hardQuestions }}
                        </div>
                        <small>Persentase benar di bawah 30%</small>
                    </div>

                </div>

                <div class="question-highlight-grid">

                    <div class="question-highlight">
                        <div class="question-highlight-label">Soal Paling Mudah</div>

                        @if($easiestQuestion)
                            <p>
                                {{ \Illuminate\Support\Str::limit($easiestQuestion->question_text, 150) }}
                            </p>

                            <strong>
                                {{ number_format($easiestQuestion->correct_percentage, 1) }}%
                                menjawab benar
                            </strong>
                        @else
                            <p>Belum ada data jawaban untuk dianalisis.</p>
                        @endif
                    </div>

                    <div class="question-highlight">
                        <div class="question-highlight-label">Soal Paling Sulit</div>

                        @if($hardestQuestion)
                            <p>
                                {{ \Illuminate\Support\Str::limit($hardestQuestion->question_text, 150) }}
                            </p>

                            <strong>
                                {{ number_format($hardestQuestion->correct_percentage, 1) }}%
                                menjawab benar
                            </strong>
                        @else
                            <p>Belum ada data jawaban untuk dianalisis.</p>
                        @endif
                    </div>

                </div>

                @if($noDataQuestions > 0)
                    <div class="analysis-note">
                        Ada {{ $noDataQuestions }} soal yang belum memiliki
                        data peserta sehingga belum dapat dikategorikan.
                    </div>
                @endif

                <div>
                    <h4 class="analysis-section-title">
                        Rincian Analisis Setiap Soal
                    </h4>

                    @if($questionAnalysis->count() > 0)

                        <div class="table-wrapper">
                            <table class="question-table">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Paket Ujian</th>
                                        <th>Soal</th>
                                        <th>Peserta</th>
                                        <th>Benar</th>
                                        <th>Persentase Benar</th>
                                        <th>Tingkat Kesulitan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($questionAnalysis as $index => $question)

                                        @php
                                            $difficultyClass = match($question->difficulty) {
                                                'Mudah' => 'badge-easy',
                                                'Sedang' => 'badge-moderate',
                                                'Sulit' => 'badge-hard',
                                                default => 'badge-no-data',
                                            };
                                        @endphp

                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>
                                                {{ $question->exam_title }}
                                            </td>

                                            <td>
                                                {{ \Illuminate\Support\Str::limit($question->question_text, 100) }}
                                            </td>

                                            <td>
                                                {{ $question->participant_count }}
                                            </td>

                                            <td>
                                                {{ $question->correct_count }}
                                            </td>

                                            <td>
                                                @if($question->correct_percentage !== null)
                                                    <div class="question-progress">
                                                        <span data-progress-width="{{ $question->correct_percentage }}"></span>
                                                    </div>

                                                    {{ number_format($question->correct_percentage, 1) }}%
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>
                                                <span class="result-badge {{ $difficultyClass }}">
                                                    {{ strtoupper($question->difficulty) }}
                                                </span>
                                            </td>
                                        </tr>

                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    @else

                        <div class="empty-results">
                            <div class="empty-icon">▤</div>

                            <h4>Belum Ada Data Analisis Soal</h4>

                            <p>
                                Analisis akan muncul setelah soal masuk ke paket ujian
                                dan jawaban siswa tersimpan.
                            </p>
                        </div>

                    @endif
                </div>

            </div>
        </div>

    </div>

    {{-- DAFTAR HASIL UJIAN --}}
    <div class="results-card">

        <div class="results-card-header">
            <div>
                <h3>Daftar Hasil Ujian</h3>
                <p>Data hasil ujian berdasarkan paket ujian dan kelas yang dipilih.</p>
            </div>

            {{-- TOMBOL CETAK PDF DAN EXCEL --}}
            <div class="export-buttons">

                <a href="{{ route('guru.results.pdf', request()->only(['exam_id', 'class_name'])) }}"
                   target="_blank"
                   class="pdf-button">
                    📄 Cetak PDF
                </a>

                <a href="{{ route('guru.results.excel', request()->only(['exam_id', 'class_name'])) }}"
                   class="excel-button">
                    📊 Cetak Excel
                </a>

            </div>
        </div>

        {{-- TABEL HASIL --}}
        <div class="table-wrapper">

            <table class="results-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Paket Ujian</th>
                        <th>Benar</th>
                        <th>Salah</th>
                        <th>Kosong</th>
                        <th>Nilai</th>
                        <th>Kategori Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($results as $index => $result)

                        @php
                            $status = $result->grade_status ?? 'pending';
                            $score = (float) ($result->final_score ?? 0);

                            $categoryClass = match($result->score_category) {
                                'Tinggi' => 'badge-high',
                                'Sedang' => 'badge-medium',
                                default => 'badge-low',
                            };
                        @endphp

                        <tr>
                            <td>
                                {{ $results->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="student-name">
                                    {{ $result->student_name }}
                                </div>

                                <div class="student-identity">
                                    NIS: {{ $result->nipd ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $result->class_name ?? '-' }}
                            </td>

                            <td>
                                <div class="exam-name">
                                    {{ $result->exam_title }}
                                </div>

                                <div class="student-identity">
                                    {{ $result->subject_name ?? 'Mata pelajaran' }}
                                </div>
                            </td>

                            <td>{{ $result->correct_answers }}</td>
                            <td>{{ $result->wrong_answers }}</td>
                            <td>{{ $result->unanswered }}</td>

                            <td>
                                <span class="score
                                    {{ $status === 'passed' ? 'score-pass' : ($status === 'failed' ? 'score-fail' : 'score-pending') }}">
                                    {{ number_format($score, 2, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="result-badge {{ $categoryClass }}">
                                    {{ strtoupper($result->score_category) }}
                                </span>
                            </td>

                            <td>
                                @if($status === 'passed')
                                    <span class="result-badge badge-pass">
                                        LULUS
                                    </span>
                                @elseif($status === 'failed')
                                    <span class="result-badge badge-fail">
                                        TIDAK LULUS
                                    </span>
                                @else
                                    <span class="result-badge badge-pending">
                                        MENUNGGU
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('guru.results.detail', $result->id) }}"
                                   class="detail-button">
                                    <span>◉</span>
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="11">
                                <div class="empty-results">
                                    <div class="empty-icon">▤</div>

                                    <h4>Belum Ada Hasil Ujian</h4>

                                    <p>
                                        Hasil ujian siswa akan muncul di sini
                                        setelah siswa menyelesaikan ujian.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER DAN PAGINATION --}}
        @if($results->count())

            <div class="results-footer">

                <p>
                    Menampilkan {{ $results->firstItem() }}
                    sampai {{ $results->lastItem() }}
                    dari {{ $results->total() }} hasil ujian
                </p>

                <div class="pagination-wrapper">
                    {{ $results->links() }}
                </div>

            </div>

        @endif

    </div>

</div>

{{-- MENGATUR LEBAR GRAFIK --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-progress-width]').forEach(function (element) {
            let width = parseFloat(
                element.getAttribute('data-progress-width')
            );

            if (Number.isNaN(width)) {
                width = 0;
            }

            width = Math.max(0, Math.min(100, width));

            element.style.width = width + '%';
        });
    });
</script>

@endsection
