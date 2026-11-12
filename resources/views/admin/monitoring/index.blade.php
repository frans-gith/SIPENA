
@extends('admin.layouts.app')

@section('title', 'Monitoring Ujian')

@section('content')
<div class="monitoring-page">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <span class="eyebrow">PUSAT PENGAWASAN AKADEMIK</span>
            <h1>Monitoring Ujian</h1>
            <p>Pantau aktivitas dan progres pengerjaan ujian seluruh siswa SIPENA.</p>
        </div>

        <div class="live-indicator">
            <span class="live-dot"></span>
            Data Monitoring
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div>
                <span>Total Sesi Ujian</span>
                <strong>{{ number_format($totalSessions) }}</strong>
                <small>Seluruh sesi tercatat</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div>
                <span>Sedang Mengerjakan</span>
                <strong>{{ number_format($ongoingSessions) }}</strong>
                <small>Sesi belum dikumpulkan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✓</div>
            <div>
                <span>Sudah Selesai</span>
                <strong>{{ number_format($completedSessions) }}</strong>
                <small>Ujian telah dikumpulkan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon gray">○</div>
            <div>
                <span>Belum Dimulai</span>
                <strong>{{ number_format($notStartedSessions) }}</strong>
                <small>Sesi belum dimulai</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">⚠</div>
            <div>
                <span>Total Pelanggaran</span>
                <strong>{{ number_format($totalViolations) }}</strong>
                <small>Seluruh pelanggaran tercatat</small>
            </div>
        </div>

    </div>

    {{-- INFORMASI --}}
    @if($totalSessions == 0)
        <div class="empty-notice">
            <div class="notice-icon">ℹ️</div>
            <div>
                <strong>Belum ada aktivitas ujian</strong>
                <p>
                    Belum terdapat sesi ujian yang tercatat.
                    Data monitoring akan muncul ketika siswa mulai mengerjakan ujian.
                </p>
            </div>
        </div>
    @endif

    {{-- DAFTAR MONITORING --}}
    <div class="content-card">

        <div class="card-heading">
            <div>
                <h2>Aktivitas Siswa</h2>
                <p>Daftar sesi ujian, progres jawaban, dan aktivitas siswa.</p>
            </div>

            <span class="total-badge">
                {{ $sessions->total() }} Sesi
            </span>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('admin.monitoring.index') }}"
              method="GET"
              class="filter-form">

            <div class="search-box">
                <span>⌕</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama siswa, NIPD, kelas, atau ujian..."
                >
            </div>

            <select name="status" class="status-select">
                <option value="">Semua Status</option>

                <option value="ongoing"
                    {{ request('status') == 'ongoing' ? 'selected' : '' }}>
                    Sedang Mengerjakan
                </option>

                <option value="completed"
                    {{ request('status') == 'completed' ? 'selected' : '' }}>
                    Sudah Selesai
                </option>

                <option value="not_started"
                    {{ request('status') == 'not_started' ? 'selected' : '' }}>
                    Belum Dimulai
                </option>
            </select>

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.monitoring.index') }}" class="btn btn-light">
                    Reset
                </a>
            @endif

        </form>

        {{-- TABEL --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Identitas Siswa</th>
                        <th>Ujian</th>
                        <th>Status</th>
                        <th>Progres Jawaban</th>
                        <th>Waktu Mulai</th>
                        <th>Aktivitas</th>
                        <th>Pelanggaran</th>
                        <th>Aktivitas Terakhir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sessions as $index => $session)

                        @php
                            if ($session->finished_at) {
                                $status = 'completed';
                                $statusLabel = 'Selesai';
                            } elseif ($session->started_at) {
                                $status = 'ongoing';
                                $statusLabel = 'Sedang Mengerjakan';
                            } else {
                                $status = 'not_started';
                                $statusLabel = 'Belum Dimulai';
                            }

                            $totalQuestions = (int) ($session->total_questions ?? 0);
                            $answered = (int) ($session->answered_count ?? 0);
                            $violations = (int) ($session->violation_count ?? 0);

                            $progress = $totalQuestions > 0
                                ? min(100, round(($answered / $totalQuestions) * 100))
                                : 0;

                            $eventLabels = [
                                'tab_switch' => 'Berpindah Tab',
                                'page_exit' => 'Meninggalkan Halaman',
                                'student_logout' => 'Keluar dari Akun',
                                'exam_resumed' => 'Melanjutkan Ujian',
                                'exam_started' => 'Memulai Ujian',
                                'answer_saved' => 'Menyimpan Jawaban',
                                'exam_submitted' => 'Mengumpulkan Ujian',
                            ];

                            $latestEvent = $session->latest_event ?? null;

                            $latestEventLabel = $latestEvent
                                ? ($eventLabels[$latestEvent] ?? ucwords(str_replace('_', ' ', $latestEvent)))
                                : 'Belum ada aktivitas';

                            $isViolationEvent = in_array($latestEvent, [
                                'tab_switch',
                                'page_exit',
                            ]);
                        @endphp

                        <tr>
                            {{-- NOMOR --}}
                            <td>
                                {{ $sessions->firstItem() + $index }}
                            </td>

                            {{-- IDENTITAS SISWA --}}
                            <td>
                                <div class="student-info">
                                    <strong>
                                        {{ $session->full_name ?? 'Siswa tidak ditemukan' }}
                                    </strong>

                                    <span>
                                        NIPD: {{ $session->nipd ?? '-' }}
                                    </span>

                                    <span>
                                        Kelas: {{ $session->class_name ?? '-' }}
                                    </span>
                                </div>
                            </td>

                            {{-- INFORMASI UJIAN --}}
                            <td>
                                <div class="exam-info">
                                    <strong>
                                        {{ $session->exam_title ?? 'Ujian tidak ditemukan' }}
                                    </strong>

                                    <span>
                                        {{ $totalQuestions }} Soal
                                        ·
                                        {{ $session->duration_minutes ?? 0 }} Menit
                                    </span>
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="status-badge {{ $status }}">
                                    <span class="status-dot"></span>
                                    {{ $statusLabel }}
                                </span>

                                @if($session->is_locked)
                                    <span class="locked-label">
                                        Terkunci
                                    </span>
                                @endif
                            </td>

                            {{-- PROGRES JAWABAN --}}
                            <td>
                                <div class="progress-info">
                                    <div class="progress-label">
                                        <strong>
                                            {{ $answered }}/{{ $totalQuestions }}
                                        </strong>

                                        <span>
                                            {{ $progress }}%
                                        </span>
                                    </div>

                                    <div class="progress-track">
                                        <div
                                            class="progress-fill"
                                            @style(['width: ' . $progress . '%'])
                                        ></div>
                                    </div>
                                </div>
                            </td>

                            {{-- WAKTU MULAI --}}
                            <td>
                                <div class="time-info">
                                    @if($session->started_at)
                                        <strong>
                                            {{ \Carbon\Carbon::parse($session->started_at)->format('d/m/Y') }}
                                        </strong>

                                        <span>
                                            {{ \Carbon\Carbon::parse($session->started_at)->format('H:i') }}
                                        </span>
                                    @else
                                        <span class="muted">
                                            Belum dimulai
                                        </span>
                                    @endif

                                    @if($session->finished_at)
                                        <span class="finished-time">
                                            Selesai:
                                            {{ \Carbon\Carbon::parse($session->finished_at)->format('H:i') }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- JUMLAH AKTIVITAS --}}
                            <td>
                                <div class="activity-info">
                                    <strong>
                                        {{ number_format($session->activity_count ?? 0) }}
                                    </strong>

                                    <span>Aktivitas</span>
                                </div>
                            </td>

                            {{-- JUMLAH PELANGGARAN --}}
                            <td>
                                @if($violations > 0)
                                    <span class="violation-badge danger">
                                        ⚠ {{ number_format($violations) }}
                                    </span>
                                @else
                                    <span class="violation-badge safe">
                                        ✓ 0
                                    </span>
                                @endif

                                <span class="violation-caption">
                                    {{ $violations > 0 ? 'Terdeteksi' : 'Tidak ada' }}
                                </span>
                            </td>

                            {{-- AKTIVITAS TERAKHIR --}}
                            <td>
                                <div class="last-activity">
                                    <span class="event-label {{ $isViolationEvent ? 'event-warning' : '' }}">
                                        {{ $latestEventLabel }}
                                    </span>

                                    @if($session->latest_event_at)
                                        <span class="event-time">
                                            {{ \Carbon\Carbon::parse($session->latest_event_at)->format('d/m/Y H:i:s') }}
                                        </span>
                                    @else
                                        <span class="event-time">
                                            Belum ada catatan
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div>📋</div>

                                    <strong>
                                        Belum ada data monitoring
                                    </strong>

                                    <p>
                                        Belum ditemukan sesi ujian sesuai pencarian atau filter.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="pagination-wrapper">
            {{ $sessions->links() }}
        </div>

    </div>

</div>
@endsection

@push('styles')
<style>
.monitoring-page {
    max-width: 1400px;
    margin: auto;
    color: #172033;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.eyebrow {
    color: #64748b;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.page-heading h1 {
    margin: 7px 0;
    font-size: 27px;
    font-weight: 800;
}

.page-heading p,
.card-heading p {
    margin: 0;
    color: #718096;
    font-size: 13px;
}

.live-indicator {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid #bbf7d0;
    border-radius: 30px;
    background: #f0fdf4;
    color: #15803d;
    font-size: 12px;
    font-weight: 700;
}

.live-dot,
.status-dot {
    width: 8px;
    height: 8px;
    display: inline-block;
    border-radius: 50%;
    background: currentColor;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 14px;
}

.stat-icon {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 21px;
}

.stat-icon.blue {
    background: #eff6ff;
    color: #315fca;
}

.stat-icon.orange {
    background: #fff7ed;
    color: #ea580c;
}

.stat-icon.green {
    background: #ecfdf3;
    color: #16a34a;
}

.stat-icon.gray {
    background: #f1f5f9;
    color: #64748b;
}

.stat-icon.red {
    background: #fef2f2;
    color: #dc2626;
}

.stat-card span {
    display: block;
    color: #718096;
    font-size: 12px;
}

.stat-card strong {
    display: block;
    margin-top: 4px;
    font-size: 25px;
    font-weight: 800;
}

.stat-card small {
    display: block;
    margin-top: 4px;
    color: #94a3b8;
    font-size: 10px;
}

.empty-notice {
    display: flex;
    gap: 13px;
    align-items: flex-start;
    padding: 17px;
    margin-bottom: 20px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
}

.notice-icon {
    font-size: 22px;
}

.empty-notice strong {
    color: #1e40af;
    font-size: 13px;
}

.empty-notice p {
    margin: 5px 0 0;
    color: #475569;
    font-size: 12px;
    line-height: 1.6;
}

.content-card {
    padding: 24px;
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 15px;
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.card-heading h2 {
    margin: 0 0 6px;
    font-size: 17px;
    font-weight: 800;
}

.total-badge {
    padding: 7px 10px;
    border-radius: 7px;
    background: #eff6ff;
    color: #315fca;
    font-size: 11px;
    font-weight: 800;
}

.filter-form {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.search-box {
    display: flex;
    align-items: center;
    flex: 1;
    gap: 10px;
    padding: 0 13px;
    border: 1px solid #dce3ec;
    border-radius: 9px;
}

.search-box span {
    font-size: 22px;
    color: #94a3b8;
}

.search-box input {
    width: 100%;
    height: 43px;
    border: 0;
    outline: 0;
    font-size: 13px;
}

.status-select {
    height: 45px;
    min-width: 175px;
    padding: 0 12px;
    border: 1px solid #dce3ec;
    border-radius: 9px;
    background: #fff;
    color: #475569;
    font-size: 12px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 16px;
    border: 0;
    border-radius: 9px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.btn-primary {
    background: #315fca;
    color: #fff;
}

.btn-light {
    background: #f1f5f9;
    color: #475569;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1350px;
    border-collapse: collapse;
    text-align: left;
}

thead {
    background: #f8fafc;
}

th {
    padding: 13px 12px;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
}

td {
    padding: 14px 12px;
    border-bottom: 1px solid #edf0f4;
    color: #475569;
    font-size: 12px;
    vertical-align: middle;
}

tbody tr:last-child td {
    border-bottom: 0;
}

.student-info,
.exam-info,
.time-info,
.activity-info,
.last-activity {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.student-info strong,
.exam-info strong,
.time-info strong,
.activity-info strong {
    color: #263449;
    font-size: 12px;
}

.student-info span,
.exam-info span,
.time-info span,
.activity-info span {
    color: #94a3b8;
    font-size: 10px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-badge.ongoing {
    background: #fff7ed;
    color: #c2410c;
}

.status-badge.completed {
    background: #ecfdf3;
    color: #15803d;
}

.status-badge.not_started {
    background: #f1f5f9;
    color: #64748b;
}

.locked-label {
    display: block;
    margin-top: 5px;
    color: #dc2626;
    font-size: 10px;
    font-weight: 800;
}

.progress-info {
    min-width: 115px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: 7px;
}

.progress-label strong {
    color: #334155;
    font-size: 11px;
}

.progress-label span {
    color: #315fca;
    font-size: 10px;
    font-weight: 800;
}

.progress-track {
    height: 7px;
    overflow: hidden;
    border-radius: 20px;
    background: #e9eef5;
}

.progress-fill {
    height: 100%;
    border-radius: 20px;
    background: #315fca;
}

.finished-time {
    color: #15803d !important;
}

.muted {
    color: #94a3b8;
    font-style: italic;
}

/* PELANGGARAN */
.violation-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7px 10px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.violation-badge.danger {
    background: #fef2f2;
    color: #dc2626;
}

.violation-badge.safe {
    background: #ecfdf3;
    color: #15803d;
}

.violation-caption {
    display: block;
    margin-top: 5px;
    color: #94a3b8;
    font-size: 10px;
}

/* AKTIVITAS TERAKHIR */
.event-label {
    display: inline-flex;
    width: fit-content;
    max-width: 180px;
    padding: 6px 8px;
    border-radius: 7px;
    background: #eff6ff;
    color: #315fca;
    font-size: 10px;
    font-weight: 800;
}

.event-label.event-warning {
    background: #fef2f2;
    color: #dc2626;
}

.event-time {
    color: #94a3b8;
    font-size: 10px;
    white-space: nowrap;
}

.empty-state {
    padding: 45px 15px;
    text-align: center;
}

.empty-state div {
    margin-bottom: 10px;
    font-size: 32px;
}

.empty-state strong {
    color: #334155;
    font-size: 14px;
}

.empty-state p {
    margin: 6px 0 0;
    color: #94a3b8;
    font-size: 12px;
}

.pagination-wrapper {
    margin-top: 20px;
}

.pagination-wrapper svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    display: inline-block !important;
}

@media(max-width: 1000px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-form {
        flex-wrap: wrap;
    }

    .search-box {
        flex-basis: 100%;
    }
}

@media(max-width: 650px) {
    .page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .content-card {
        padding: 16px;
    }

    .status-select {
        flex: 1;
    }
}
</style>
@endpush
