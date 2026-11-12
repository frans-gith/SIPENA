@extends('admin.layouts.app')

@section('title', 'Hasil Ujian')

@section('content')
<div class="admin-results-page">

    {{-- HEADER --}}
    <div class="results-header">
        <div>
            <span class="results-eyebrow">MANAJEMEN AKADEMIK</span>
            <h1>Hasil Ujian</h1>
            <p>Pantau, evaluasi, dan kelola hasil ujian seluruh siswa SIPENA.</p>
        </div>

        <a href="{{ route('admin.results.pdf', request()->only(['exam_id', 'class_name'])) }}"
           target="_blank"
           class="btn-export">
            <i class="fas fa-file-pdf"></i>
            Cetak Laporan
        </a>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="results-stats">

        <div class="stat-card stat-blue">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <span>Total Peserta</span>
                <h2>{{ number_format($summary->total_results ?? 0, 0, ',', '.') }}</h2>
                <small>Data hasil ujian</small>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <span>Rata-rata Nilai</span>
                <h2>{{ number_format($summary->average_score ?? 0, 2, ',', '.') }}</h2>
                <small>Nilai keseluruhan</small>
            </div>
        </div>

        <div class="stat-card stat-green">
            <div class="stat-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-info">
                <span>Nilai Tertinggi</span>
                <h2>{{ number_format($summary->highest_score ?? 0, 2, ',', '.') }}</h2>
                <small>Pencapaian terbaik</small>
            </div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-icon">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="stat-info">
                <span>Nilai Terendah</span>
                <h2>{{ number_format($summary->lowest_score ?? 0, 2, ',', '.') }}</h2>
                <small>Nilai minimum</small>
            </div>
        </div>

    </div>

    {{-- RINGKASAN KELULUSAN --}}
    <div class="results-overview">

        <div class="overview-heading">
            <div>
                <h3>Ringkasan Kelulusan</h3>
                <p>Distribusi status hasil ujian siswa.</p>
            </div>

            <span class="overview-icon">
                <i class="fas fa-chart-pie"></i>
            </span>
        </div>

        <div class="overview-grid">

            <div class="overview-item">
                <span class="overview-dot dot-success"></span>
                <div>
                    <strong>{{ number_format($summary->passed_count ?? 0, 0, ',', '.') }}</strong>
                    <small>Lulus</small>
                </div>
            </div>

            <div class="overview-item">
                <span class="overview-dot dot-danger"></span>
                <div>
                    <strong>{{ number_format($summary->failed_count ?? 0, 0, ',', '.') }}</strong>
                    <small>Tidak Lulus</small>
                </div>
            </div>

            <div class="overview-item">
                <span class="overview-dot dot-warning"></span>
                <div>
                    <strong>{{ number_format($summary->pending_count ?? 0, 0, ',', '.') }}</strong>
                    <small>Belum Dinilai</small>
                </div>
            </div>

        </div>

        @php
            $totalKelulusan = (int) ($summary->total_results ?? 0);
            $totalLulus = (int) ($summary->passed_count ?? 0);

            $persentaseLulus = $totalKelulusan > 0
                ? ($totalLulus / $totalKelulusan) * 100
                : 0;

            $persentaseLulus = min(100, max(0, $persentaseLulus));
        @endphp

        <div class="progress-information">
            <div class="progress-label">
                <span>Persentase Kelulusan</span>
                <strong>{{ number_format($persentaseLulus, 1, ',', '.') }}%</strong>
            </div>

            <progress
                class="progress-bar"
                value="{{ $persentaseLulus }}"
                max="100">
            </progress>
        </div>

    </div>

    {{-- DISTRIBUSI NILAI --}}
    <div class="score-distribution">

        <div class="distribution-heading">
            <div>
                <h3>Distribusi Nilai</h3>
                <p>Pengelompokan berdasarkan pencapaian nilai siswa.</p>
            </div>
        </div>

        <div class="distribution-grid">

            <div class="distribution-item">
                <div class="distribution-icon high">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <strong>{{ number_format($summary->high_count ?? 0, 0, ',', '.') }}</strong>
                    <span>Nilai 80 ke atas</span>
                </div>
            </div>

            <div class="distribution-item">
                <div class="distribution-icon medium">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <strong>{{ number_format($summary->medium_count ?? 0, 0, ',', '.') }}</strong>
                    <span>Nilai 60–79</span>
                </div>
            </div>

            <div class="distribution-item">
                <div class="distribution-icon low">
                    <i class="fas fa-book-reader"></i>
                </div>
                <div>
                    <strong>{{ number_format($summary->low_count ?? 0, 0, ',', '.') }}</strong>
                    <span>Nilai di bawah 60</span>
                </div>
            </div>

        </div>
    </div>

    {{-- FILTER --}}
    <div class="results-filter">

        <div class="filter-heading">
            <div>
                <h3>Filter Hasil Ujian</h3>
                <p>Pilih ujian atau kelas untuk melihat hasil tertentu.</p>
            </div>

            <i class="fas fa-filter"></i>
        </div>

        <form action="{{ route('admin.results.index') }}" method="GET">

            <div class="filter-fields">

                <div class="filter-group">
                    <label for="exam_id">Pilih Ujian</label>

                    <select name="exam_id" id="exam_id">
                        <option value="">Semua Ujian</option>

                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}"
                                {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                {{ $exam->title }}

                                @if(!empty($exam->subject_name))
                                    — {{ $exam->subject_name }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="class_name">Pilih Kelas</label>

                    <select name="class_name" id="class_name">
                        <option value="">Semua Kelas</option>

                        @foreach($classes as $class)
                            <option value="{{ $class }}"
                                {{ request('class_name') == $class ? 'selected' : '' }}>
                                {{ $class }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('admin.results.index') }}" class="btn-reset">
                        <i class="fas fa-undo"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- TABEL HASIL --}}
    <div class="results-table-card">

        <div class="table-heading">
            <div>
                <h3>Daftar Hasil Ujian Siswa</h3>
                <p>Data nilai dan pencapaian peserta ujian.</p>
            </div>

            <span class="data-count">
                <i class="fas fa-database"></i>
                {{ $results->total() }} Data
            </span>
        </div>

        <div class="table-responsive">

            <table class="results-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIPD</th>
                        <th>Kelas</th>
                        <th>Ujian</th>
                        <th>Jumlah Soal</th>
                        <th>Benar</th>
                        <th>Salah</th>
                        <th>Kosong</th>
                        <th>Nilai Akhir</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($results as $index => $result)

                        @php
                            $status = strtolower((string) ($result->grade_status ?? 'pending'));

                            $statusLabel = [
                                'passed' => 'Lulus',
                                'failed' => 'Tidak Lulus',
                                'pending' => 'Belum Dinilai',
                            ][$status] ?? ucfirst($status);

                            $statusClass = [
                                'passed' => 'status-passed',
                                'failed' => 'status-failed',
                                'pending' => 'status-pending',
                            ][$status] ?? 'status-pending';
                        @endphp

                        <tr>

                            <td>{{ $results->firstItem() + $index }}</td>

                            <td>
                                <div class="student-cell">
                                    <div class="student-avatar">
                                        {{ strtoupper(substr($result->student_name ?? 'S', 0, 1)) }}
                                    </div>

                                    <strong>{{ $result->student_name ?? '-' }}</strong>
                                </div>
                            </td>

                            <td>{{ $result->nipd ?? '-' }}</td>

                            <td>
                                <span class="class-badge">
                                    {{ $result->class_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="exam-cell">
                                    <strong>{{ $result->exam_title ?? '-' }}</strong>
                                    <small>{{ $result->subject_name ?? 'Mata pelajaran tidak tersedia' }}</small>
                                </div>
                            </td>

                            <td>{{ $result->total_questions ?? 0 }}</td>

                            <td>
                                <span class="answer-correct">
                                    {{ $result->correct_answers ?? 0 }}
                                </span>
                            </td>

                            <td>
                                <span class="answer-wrong">
                                    {{ $result->wrong_answers ?? 0 }}
                                </span>
                            </td>

                            <td>{{ $result->unanswered ?? 0 }}</td>

                            <td>
                                <strong class="final-score">
                                    {{ $result->final_score !== null
                                        ? number_format((float) $result->final_score, 2, ',', '.')
                                        : '-' }}
                                </strong>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- AKSI DETAIL --}}
                            <td>
                                <a href="{{ route('admin.results.show', $result->id) }}"
                                   class="btn-detail"
                                   title="Lihat detail hasil ujian">

                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="12">
                                <div class="empty-results">
                                    <div class="empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>

                                    <h4>Belum Ada Hasil Ujian</h4>

                                    <p>
                                        Data hasil ujian belum tersedia atau tidak ditemukan berdasarkan filter.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        {{-- PAGINATION --}}
        @if($results->hasPages())
            <div class="results-pagination">
                {{ $results->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

<style>
.admin-results-page {
    color: #243247;
    padding-bottom: 35px;
}

.admin-results-page * {
    box-sizing: border-box;
}

.results-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 27px;
}

.results-eyebrow {
    display: inline-block;
    color: #6478a0;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 8px;
}

.results-header h1 {
    margin: 0;
    color: #192b45;
    font-size: 27px;
    font-weight: 800;
}

.results-header p {
    margin: 7px 0 0;
    color: #8792a5;
    font-size: 13px;
}

.btn-export {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 18px;
    border-radius: 10px;
    background: #263e68;
    color: white !important;
    text-decoration: none !important;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
    white-space: nowrap;
}

.btn-export:hover {
    background: #192e53;
    transform: translateY(-2px);
}

.results-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    min-height: 112px;
    padding: 19px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(31, 48, 75, .035);
}

.stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 45px;
    height: 45px;
    border-radius: 12px;
    font-size: 17px;
}

.stat-blue .stat-icon {
    background: #eaf1ff;
    color: #4777d5;
}

.stat-purple .stat-icon {
    background: #f1edff;
    color: #8464d8;
}

.stat-green .stat-icon {
    background: #e7f8ef;
    color: #31a36b;
}

.stat-orange .stat-icon {
    background: #fff2e5;
    color: #e6943d;
}

.stat-info {
    min-width: 0;
}

.stat-info span {
    display: block;
    color: #8994a7;
    font-size: 11px;
    font-weight: 600;
}

.stat-info h2 {
    margin: 5px 0 3px;
    color: #243752;
    font-size: 23px;
    font-weight: 800;
}

.stat-info small {
    color: #a0a9b8;
    font-size: 10px;
}

.results-overview,
.score-distribution,
.results-filter,
.results-table-card {
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(31, 48, 75, .035);
}

.results-overview {
    padding: 22px;
    margin-bottom: 18px;
}

.overview-heading,
.distribution-heading,
.filter-heading,
.table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.overview-heading h3,
.distribution-heading h3,
.filter-heading h3,
.table-heading h3 {
    margin: 0;
    color: #263750;
    font-size: 15px;
    font-weight: 800;
}

.overview-heading p,
.distribution-heading p,
.filter-heading p,
.table-heading p {
    margin: 5px 0 0;
    color: #939daf;
    font-size: 11px;
}

.overview-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border-radius: 11px;
    background: #eef2fa;
    color: #536d9c;
}

.overview-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-top: 22px;
}

.overview-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 14px;
    background: #f9fafc;
    border-radius: 10px;
}

.overview-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.dot-success {
    background: #2eae72;
}

.dot-danger {
    background: #e45e69;
}

.dot-warning {
    background: #e9a33c;
}

.overview-item strong {
    display: block;
    color: #273b57;
    font-size: 19px;
    font-weight: 800;
}

.overview-item small {
    color: #8d98a9;
    font-size: 10px;
}

.progress-information {
    margin-top: 20px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 9px;
    color: #7d899b;
    font-size: 11px;
}

.progress-label strong {
    color: #2c9b6a;
}

.progress-bar {
    display: block;
    width: 100%;
    height: 9px;
    overflow: hidden;
    appearance: none;
    -webkit-appearance: none;
    border: none;
    border-radius: 20px;
    background: #edf1f5;
}

.progress-bar::-webkit-progress-bar {
    background: #edf1f5;
    border-radius: 20px;
}

.progress-bar::-webkit-progress-value {
    background: linear-gradient(90deg, #2eae72, #78d4a1);
    border-radius: 20px;
}

.progress-bar::-moz-progress-bar {
    background: #2eae72;
    border-radius: 20px;
}

.score-distribution {
    padding: 21px;
    margin-bottom: 18px;
}

.distribution-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 13px;
    margin-top: 19px;
}

.distribution-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    border: 1px solid #edf0f5;
    border-radius: 11px;
}

.distribution-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border-radius: 10px;
}

.distribution-icon.high {
    background: #e7f8ef;
    color: #2eaa70;
}

.distribution-icon.medium {
    background: #fff5e6;
    color: #d99a39;
}

.distribution-icon.low {
    background: #fcebed;
    color: #df6670;
}

.distribution-item strong {
    display: block;
    color: #263a55;
    font-size: 18px;
    font-weight: 800;
}

.distribution-item span {
    display: block;
    margin-top: 3px;
    color: #929daf;
    font-size: 10px;
}

.results-filter {
    padding: 21px;
    margin-bottom: 18px;
}

.filter-heading {
    margin-bottom: 18px;
}

.filter-heading > i {
    color: #8190a8;
    font-size: 17px;
}

.filter-fields {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    align-items: end;
    gap: 13px;
}

.filter-group label {
    display: block;
    margin-bottom: 8px;
    color: #64728a;
    font-size: 11px;
    font-weight: 700;
}

.filter-group select {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    color: #34445d;
    background: #fbfcfe;
    border: 1px solid #e5eaf1;
    border-radius: 8px;
    outline: none;
    font-size: 11px;
}

.filter-group select:focus {
    border-color: #8198c2;
    box-shadow: 0 0 0 3px rgba(76, 112, 173, .08);
}

.filter-actions {
    display: flex;
    gap: 8px;
}

.btn-filter,
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 42px;
    padding: 0 15px;
    border: 0;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
    cursor: pointer;
    white-space: nowrap;
}

.btn-filter {
    background: #2d4774;
    color: #fff;
}

.btn-filter:hover {
    background: #1f365e;
}

.btn-reset {
    background: #f0f2f6;
    color: #65738a !important;
}

.btn-reset:hover {
    background: #e5e9f0;
}

.results-table-card {
    overflow: hidden;
}

.table-heading {
    padding: 21px;
}

.data-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 11px;
    background: #f0f3f8;
    border-radius: 8px;
    color: #61728e;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.results-table {
    width: 100%;
    min-width: 1250px;
    border-collapse: collapse;
}

.results-table thead {
    background: #f7f9fc;
}

.results-table th {
    padding: 13px 12px;
    color: #738199;
    font-size: 10px;
    font-weight: 800;
    text-align: left;
    white-space: nowrap;
    border-top: 1px solid #edf0f5;
    border-bottom: 1px solid #edf0f5;
}

.results-table td {
    padding: 13px 12px;
    color: #68768c;
    font-size: 11px;
    border-bottom: 1px solid #f0f2f6;
    white-space: nowrap;
}

.results-table tbody tr:hover {
    background: #fafbfd;
}

.student-cell {
    display: flex;
    align-items: center;
    gap: 9px;
}

.student-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: #eaf0fb;
    color: #45689f;
    font-size: 11px;
    font-weight: 800;
}

.student-cell strong {
    color: #34445d;
    font-size: 11px;
}

.class-badge {
    display: inline-block;
    padding: 5px 9px;
    background: #f0f3f8;
    border-radius: 6px;
    color: #62738d;
    font-size: 10px;
    font-weight: 700;
}

.exam-cell strong {
    display: block;
    max-width: 190px;
    overflow: hidden;
    color: #34445d;
    text-overflow: ellipsis;
}

.exam-cell small {
    display: block;
    margin-top: 4px;
    color: #9ba5b4;
    font-size: 9px;
}

.answer-correct {
    color: #2d9d6b;
    font-weight: 800;
}

.answer-wrong {
    color: #df6870;
    font-weight: 800;
}

.final-score {
    color: #2d4774;
    font-size: 12px;
    font-weight: 800;
}

.status-badge {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 800;
}

.status-passed {
    background: #e7f7ee;
    color: #278b5c;
}

.status-failed {
    background: #fcebed;
    color: #d45360;
}

.status-pending {
    background: #fff4e3;
    color: #bd8734;
}

/* TOMBOL DETAIL */
.btn-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 8px 12px;
    background: #edf3ff;
    border: 1px solid #dbe7ff;
    border-radius: 7px;
    color: #315b9d !important;
    text-decoration: none !important;
    font-size: 10px;
    font-weight: 800;
    transition: .2s;
}

.btn-detail:hover {
    background: #2d4774;
    border-color: #2d4774;
    color: #fff !important;
    transform: translateY(-1px);
}

.empty-results {
    padding: 48px 20px;
    text-align: center;
    white-space: normal;
}

.empty-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    margin-bottom: 13px;
    border-radius: 17px;
    background: #f0f3f8;
    color: #8392a9;
    font-size: 22px;
}

.empty-results h4 {
    margin: 0;
    color: #34445d;
    font-size: 14px;
}

.empty-results p {
    margin: 7px 0 0;
    color: #929daf;
    font-size: 11px;
}

.results-pagination {
    padding: 17px 21px;
    border-top: 1px solid #edf0f5;
}

.results-pagination nav {
    display: flex;
    justify-content: flex-end;
}

.results-pagination svg {
    width: 17px;
    height: 17px;
}

@media (max-width: 1100px) {
    .results-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .results-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .results-header h1 {
        font-size: 23px;
    }

    .results-stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stat-card {
        min-height: 95px;
        padding: 12px;
        gap: 9px;
    }

    .stat-icon {
        width: 36px;
        height: 36px;
        font-size: 14px;
    }

    .stat-info h2 {
        font-size: 18px;
    }

    .overview-grid,
    .distribution-grid {
        grid-template-columns: 1fr;
    }

    .filter-fields {
        grid-template-columns: 1fr;
    }

    .filter-actions {
        width: 100%;
    }

    .filter-actions > * {
        flex: 1;
    }

    .table-heading {
        align-items: flex-start;
    }
}

@media (max-width: 380px) {
    .results-stats {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
