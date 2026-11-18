
@extends('admin.layouts.app')

@section('title', 'Monitoring Ujian')

@section('content')

@php
    $schedules = $schedules ?? collect();

    $summary = $summary ?? [
        'total_schedules' => 0,
        'total_students' => 0,
        'ongoing' => 0,
        'finished' => 0,
        'locked' => 0,
    ];

    $totalSchedules = $summary['total_schedules'] ?? $schedules->count();
    $totalStudents = $summary['total_students'] ?? 0;
    $ongoingSchedules = $summary['ongoing'] ?? 0;
    $finishedSchedules = $summary['finished'] ?? 0;
    $lockedStudents = $summary['locked'] ?? 0;
@endphp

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
                <span>Total Jadwal Ujian</span>
                <strong>{{ number_format($totalSchedules) }}</strong>
                <small>Seluruh jadwal tercatat</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div>
                <span>Sedang Berlangsung</span>
                <strong>{{ number_format($ongoingSchedules) }}</strong>
                <small>Jadwal sedang aktif</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✓</div>
            <div>
                <span>Sudah Selesai</span>
                <strong>{{ number_format($finishedSchedules) }}</strong>
                <small>Jadwal telah selesai</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon gray">👥</div>
            <div>
                <span>Total Peserta</span>
                <strong>{{ number_format($totalStudents) }}</strong>
                <small>Siswa yang memiliki sesi ujian</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">⚠</div>
            <div>
                <span>Siswa Terkunci</span>
                <strong>{{ number_format($lockedStudents) }}</strong>
                <small>Sesi ujian yang terkunci</small>
            </div>
        </div>

    </div>

    {{-- INFORMASI --}}
    @if($schedules->isEmpty())
        <div class="empty-notice">
            <div class="notice-icon">ℹ️</div>
            <div>
                <strong>Belum ada jadwal ujian</strong>
                <p>
                    Belum terdapat jadwal ujian yang tercatat.
                    Jadwal monitoring akan muncul setelah jadwal ujian dibuat.
                </p>
            </div>
        </div>
    @endif

    {{-- DAFTAR MONITORING --}}
    <div class="content-card">

        <div class="card-heading">
            <div>
                <h2>Daftar Jadwal Ujian</h2>
                <p>Pantau jadwal, jumlah peserta, dan status pengawasan setiap ujian.</p>
            </div>

            <span class="total-badge">
                {{ $schedules->count() }} Jadwal
            </span>
        </div>

        {{-- TABEL --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Informasi Ujian</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total Peserta</th>
                        <th>Siswa Terkunci</th>
                        <th>Waktu Ujian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $index => $schedule)

                        @php
                            $status = $schedule->monitoring_status ?? 'published';

                            $statusLabels = [
                                'ongoing' => 'Sedang Berlangsung',
                                'finished' => 'Selesai',
                                'published' => 'Terjadwal',
                                'cancelled' => 'Dibatalkan',
                            ];

                            $statusLabel = $statusLabels[$status] ?? 'Terjadwal';

                            $statusClass = match ($status) {
                                'ongoing' => 'ongoing',
                                'finished' => 'completed',
                                'cancelled' => 'cancelled',
                                default => 'not_started',
                            };

                            $totalParticipants = (int) ($schedule->total_students ?? 0);
                            $lockedCount = (int) ($schedule->locked_count ?? 0);
                        @endphp

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                {{ $index + 1 }}
                            </td>

                            {{-- INFORMASI UJIAN --}}
                            <td>
                                <div class="student-info">
                                    <strong>
                                        {{ $schedule->exam_name ?? 'Ujian tidak ditemukan' }}
                                    </strong>

                                    <span>
                                        ID Jadwal: #{{ $schedule->id }}
                                    </span>

                                    <span>
                                        {{ $schedule->exam->duration ?? 0 }} Menit
                                    </span>
                                </div>
                            </td>

                            {{-- KELAS --}}
                            <td>
                                <div class="exam-info">
                                    <strong>
                                        {{ $schedule->class_name ?? '-' }}
                                    </strong>

                                    <span>Kelas Peserta</span>
                                </div>
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <div class="time-info">
                                    @if($schedule->exam_date)
                                        <strong>
                                            {{ \Carbon\Carbon::parse($schedule->exam_date)->translatedFormat('d M Y') }}
                                        </strong>
                                    @else
                                        <span class="muted">Belum ditentukan</span>
                                    @endif
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    <span class="status-dot"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- TOTAL PESERTA --}}
                            <td>
                                <div class="activity-info">
                                    <strong>
                                        {{ number_format($totalParticipants) }}
                                    </strong>

                                    <span>Peserta</span>
                                </div>
                            </td>

                            {{-- SISWA TERKUNCI --}}
                            <td>
                                @if($lockedCount > 0)
                                    <span class="violation-badge danger">
                                        🔒 {{ number_format($lockedCount) }}
                                    </span>

                                    <span class="violation-caption">
                                        Perlu diperiksa
                                    </span>
                                @else
                                    <span class="violation-badge safe">
                                        ✓ 0
                                    </span>

                                    <span class="violation-caption">
                                        Tidak ada
                                    </span>
                                @endif
                            </td>

                            {{-- WAKTU UJIAN --}}
                            <td>
                                <div class="time-info">
                                    <strong>
                                        {{ $schedule->start_time
                                            ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i')
                                            : '-' }}
                                        -
                                        {{ $schedule->end_time
                                            ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i')
                                            : '-' }}
                                    </strong>

                                    <span>Waktu ujian</span>
                                </div>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <a
                                    href="{{ route('admin.monitoring.show', $schedule->id) }}"
                                    class="detail-button"
                                >
                                    Pantau Detail
                                    <span>→</span>
                                </a>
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
                                        Jadwal ujian yang tersedia akan ditampilkan di sini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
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
    min-width: 0;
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

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1150px;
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
.activity-info {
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

.status-badge.cancelled {
    background: #fef2f2;
    color: #dc2626;
}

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

.muted {
    color: #94a3b8;
    font-style: italic;
}

.detail-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 12px;
    border-radius: 8px;
    background: #315fca;
    color: #fff !important;
    text-decoration: none !important;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    transition: .2s;
}

.detail-button:hover {
    background: #244ca8;
    transform: translateY(-1px);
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

@media(max-width: 1000px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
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
}
</style>
@endpush
