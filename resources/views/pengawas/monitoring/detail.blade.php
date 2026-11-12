
@extends('pengawas.layouts.app')

@section('title', 'Detail Monitoring Ujian')
@section('page-title', 'Detail Monitoring Ujian')

@section('content')
@php
    $examSchedule = $schedule['schedule'];
    $students = $schedule['students'];
    $summary = $schedule['summary'];
    $activities = $schedule['activities'];

    $examName = $examSchedule->exam->name ?? 'Ujian';
    $className = $examSchedule->classRoom->name ?? '-';

    $subjectName = $examSchedule->exam->subject->name
        ?? $examSchedule->exam->subject_name
        ?? '-';

    $startTime = $examSchedule->start_time;
    $endTime = $examSchedule->end_time;
@endphp

<div class="pm-page">

    {{-- HEADER --}}
    <div class="pm-heading">
        <div>
            <a href="{{ route('pengawas.monitoring.index') }}" class="pm-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Monitoring
            </a>

            <h1>Detail Monitoring Ujian</h1>
            <p>Pantau aktivitas dan perkembangan peserta ujian secara langsung.</p>
        </div>

        <div class="pm-date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- INFORMASI UJIAN --}}
    <div class="pm-exam-card">
        <div class="pm-exam-top">
            <div>
                <span class="pm-eyebrow">INFORMASI UJIAN</span>
                <h2>{{ $examName }}</h2>
                <p>{{ $subjectName }}</p>
            </div>

            <span class="pm-class-badge">{{ $className }}</span>
        </div>

        <div class="pm-exam-info">
            <div>
                <span>Nomor Jadwal</span>
                <strong>#{{ $examSchedule->id }}</strong>
            </div>

            <div>
                <span>Tanggal Ujian</span>
                <strong>
                    {{ $startTime ? \Carbon\Carbon::parse($startTime)->translatedFormat('d F Y') : '-' }}
                </strong>
            </div>

            <div>
                <span>Waktu Mulai</span>
                <strong>
                    {{ $startTime ? \Carbon\Carbon::parse($startTime)->format('H:i') : '-' }}
                </strong>
            </div>

            <div>
                <span>Waktu Selesai</span>
                <strong>
                    {{ $endTime ? \Carbon\Carbon::parse($endTime)->format('H:i') : '-' }}
                </strong>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="pm-stat-grid">

        <div class="pm-stat-card">
            <div class="pm-stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <span>Total Peserta</span>
            <strong>{{ $summary['total'] }}</strong>
            <small>Peserta dengan sesi ujian</small>
        </div>

        <div class="pm-stat-card">
            <div class="pm-stat-icon gray">
                <i class="fas fa-hourglass-start"></i>
            </div>
            <span>Belum Mulai</span>
            <strong>{{ $summary['not_started'] }}</strong>
            <small>Belum memulai pengerjaan</small>
        </div>

        <div class="pm-stat-card">
            <div class="pm-stat-icon orange">
                <i class="fas fa-play-circle"></i>
            </div>
            <span>Sedang Mengerjakan</span>
            <strong>{{ $summary['in_progress'] }}</strong>
            <small>Sesi belum selesai</small>
        </div>

        <div class="pm-stat-card">
            <div class="pm-stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
            <span>Selesai</span>
            <strong>{{ $summary['finished'] }}</strong>
            <small>Sudah menyelesaikan ujian</small>
        </div>

        <div class="pm-stat-card">
            <div class="pm-stat-icon red">
                <i class="fas fa-lock"></i>
            </div>
            <span>Terkunci</span>
            <strong>{{ $summary['locked'] }}</strong>
            <small>Memerlukan perhatian pengawas</small>
        </div>

    </div>

    {{-- DAFTAR PESERTA --}}
    <div class="pm-panel">

        <div class="pm-panel-heading">
            <div>
                <h3>Daftar Peserta Ujian</h3>
                <p>Pantau status dan progres pengerjaan setiap peserta.</p>
            </div>

            <div class="pm-tools">
                <div class="pm-search">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        id="studentSearch"
                        placeholder="Cari nama atau NIPD..."
                    >
                </div>

                <select id="studentStatus">
                    <option value="">Semua Status</option>
                    <option value="not_started">Belum Mulai</option>
                    <option value="in_progress">Sedang Mengerjakan</option>
                    <option value="finished">Selesai</option>
                    <option value="locked">Terkunci</option>
                </select>
            </div>
        </div>

        <div class="pm-table-wrap">
            <table class="pm-table" id="studentTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi Peserta</th>
                        <th>NIPD</th>
                        <th>Waktu Mulai</th>
                        <th>Progres Jawaban</th>
                        <th>Pelanggaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $index => $student)
                        @php
                            $status = $student->monitoring_status;

                            $statusLabels = [
                                'not_started' => 'Belum Mulai',
                                'in_progress' => 'Mengerjakan',
                                'finished' => 'Selesai',
                                'locked' => 'Terkunci',
                            ];

                            $statusClasses = [
                                'not_started' => 'status-gray',
                                'in_progress' => 'status-orange',
                                'finished' => 'status-green',
                                'locked' => 'status-red',
                            ];
                        @endphp

                        <tr
                            class="student-row"
                            data-name="{{ strtolower($student->student_name) }}"
                            data-nipd="{{ strtolower($student->student_nipd) }}"
                            data-status="{{ $status }}"
                        >
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="pm-student">
                                    <div class="pm-avatar">
                                        {{ strtoupper(substr($student->student_name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $student->student_name }}</strong>
                                        <small>{{ $student->student_username }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $student->student_nipd }}</td>

                            <td>
                                @if($student->started_at)
                                    <strong>
                                        {{ \Carbon\Carbon::parse($student->started_at)->format('H:i') }}
                                    </strong>
                                    <small class="pm-subtext">
                                        {{ \Carbon\Carbon::parse($student->started_at)->format('d/m/Y') }}
                                    </small>
                                @else
                                    <span class="pm-muted">Belum mulai</span>
                                @endif
                            </td>

                            <td>
                                <div class="pm-progress-info">
                                    <strong>
                                        {{ $student->answered_count }}/{{ $student->question_total }}
                                    </strong>
                                    <span>{{ $student->progress }}%</span>
                                </div>

                                <div class="pm-progress">
                                    <div
                                        class="pm-progress-bar"
                                        data-progress="{{ $student->progress }}"
                                    ></div>
                                </div>
                            </td>

                            <td>
                                <span class="pm-violation">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    {{ $student->violation_count ?? 0 }}
                                </span>
                            </td>

                            <td>
                                <span class="pm-status {{ $statusClasses[$status] ?? 'status-gray' }}">
                                    <span></span>
                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                </span>
                            </td>

                            {{-- AKSI KUNCI / BUKA KUNCI --}}
                            <td>
                                @if($status === 'locked')
                                    <form
                                        action="{{ route('pengawas.monitoring.sessions.unlock', $student->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Buka kunci ujian siswa {{ addslashes($student->student_name) }}? Siswa dapat melanjutkan dari soal terakhir.')"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="pm-action-btn pm-unlock-btn"
                                        >
                                            <i class="fas fa-unlock"></i>
                                            Buka Kunci
                                        </button>
                                    </form>

                                @elseif($status === 'in_progress')
                                    <form
                                        action="{{ route('pengawas.monitoring.sessions.lock', $student->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Kunci sesi ujian siswa {{ addslashes($student->student_name) }}?')"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="pm-action-btn pm-lock-btn"
                                        >
                                            <i class="fas fa-lock"></i>
                                            Kunci
                                        </button>
                                    </form>

                                @elseif($status === 'finished')
                                    <span class="pm-action-disabled">
                                        <i class="fas fa-check-circle"></i>
                                        Selesai
                                    </span>

                                @else
                                    <span class="pm-action-disabled">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="pm-empty">
                                Belum ada peserta yang memiliki sesi ujian pada jadwal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pm-table-footer">
            <span id="studentCount">
                Menampilkan {{ $students->count() }} peserta.
            </span>
        </div>

    </div>

    {{-- RIWAYAT AKTIVITAS --}}
    <div class="pm-panel pm-activity-panel">

        <div class="pm-panel-heading">
            <div>
                <h3>Riwayat Aktivitas Peserta</h3>
                <p>Catatan aktivitas yang tersimpan selama sesi ujian.</p>
            </div>

            <span class="pm-total-activity">
                {{ $activities->count() }} aktivitas
            </span>
        </div>

        <div class="pm-activity-list">
            @forelse($activities as $activity)
                <div class="pm-activity-item">
                    <div class="pm-activity-icon">
                        <i class="fas fa-history"></i>
                    </div>

                    <div class="pm-activity-content">
                        <div class="pm-activity-top">
                            <strong>
                                {{ $activity->actor_name ?? 'Aktivitas peserta' }}
                            </strong>

                            <small>
                                {{ $activity->logged_at
                                    ? \Carbon\Carbon::parse($activity->logged_at)->format('d/m/Y H:i:s')
                                    : '-' }}
                            </small>
                        </div>

                        <span class="pm-event-type">
                            {{ ucwords(str_replace('_', ' ', $activity->event_type ?? 'Aktivitas')) }}
                        </span>

                        <p>
                            {{ $activity->description ?? 'Tidak ada keterangan aktivitas.' }}
                        </p>

                        @if(!empty($activity->ip_address))
                            <small class="pm-ip">
                                IP: {{ $activity->ip_address }}
                            </small>
                        @endif
                    </div>
                </div>
            @empty
                <div class="pm-empty-activity">
                    <i class="fas fa-clipboard-list"></i>
                    <strong>Belum ada aktivitas</strong>
                    <span>Aktivitas peserta akan muncul setelah tercatat di sistem.</span>
                </div>
            @endforelse
        </div>

    </div>

</div>

<style>
.pm-page {
    color: #172b4d;
    font-family: 'DM Sans', sans-serif;
}

.pm-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 25px;
}

.pm-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #087f75;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 13px;
}

.pm-heading h1 {
    font-size: 24px;
    font-weight: 800;
    color: #102d3c;
    margin: 0 0 6px;
}

.pm-heading p {
    color: #8291a8;
    font-size: 13px;
    margin: 0;
}

.pm-date {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #fff;
    border: 1px solid #e5ebf1;
    border-radius: 11px;
    padding: 11px 15px;
    color: #52647e;
    font-size: 12px;
    white-space: nowrap;
}

.pm-exam-card,
.pm-panel,
.pm-stat-card {
    background: #fff;
    border: 1px solid #e7edf3;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(20, 45, 65, .025);
}

.pm-exam-card {
    padding: 23px;
    margin-bottom: 20px;
}

.pm-exam-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding-bottom: 20px;
    border-bottom: 1px solid #edf1f5;
}

.pm-eyebrow {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #8291a8;
}

.pm-exam-top h2 {
    font-size: 21px;
    margin: 8px 0 4px;
    color: #102d3c;
}

.pm-exam-top p {
    margin: 0;
    font-size: 13px;
    color: #8492a8;
}

.pm-class-badge {
    background: #eaf4f5;
    color: #087f75;
    border-radius: 8px;
    padding: 8px 13px;
    font-size: 12px;
    font-weight: 800;
}

.pm-exam-info {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    padding-top: 20px;
}

.pm-exam-info div {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.pm-exam-info span {
    color: #8a98aa;
    font-size: 11px;
}

.pm-exam-info strong {
    font-size: 13px;
    color: #233b55;
}

.pm-stat-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 22px;
}

.pm-stat-card {
    padding: 18px;
    min-width: 0;
}

.pm-stat-icon {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
    font-size: 14px;
}

.pm-stat-icon.blue {
    background: #eaf2fb;
    color: #3977b9;
}

.pm-stat-icon.gray {
    background: #edf1f5;
    color: #718096;
}

.pm-stat-icon.orange {
    background: #fff2e5;
    color: #e68a28;
}

.pm-stat-icon.green {
    background: #e8f7ef;
    color: #15945b;
}

.pm-stat-icon.red {
    background: #fff0f0;
    color: #d95353;
}

.pm-stat-card > span {
    display: block;
    color: #8190a5;
    font-size: 11px;
    margin-bottom: 7px;
}

.pm-stat-card > strong {
    display: block;
    color: #142e46;
    font-size: 25px;
    font-weight: 800;
}

.pm-stat-card > small {
    display: block;
    color: #9aa6b6;
    font-size: 10px;
    margin-top: 5px;
}

.pm-panel {
    margin-bottom: 22px;
    overflow: hidden;
}

.pm-panel-heading {
    padding: 20px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    border-bottom: 1px solid #edf1f5;
}

.pm-panel-heading h3 {
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 5px;
    color: #18334c;
}

.pm-panel-heading p {
    color: #8b99ad;
    font-size: 11px;
    margin: 0;
}

.pm-tools {
    display: flex;
    gap: 9px;
}

.pm-search {
    position: relative;
}

.pm-search i {
    position: absolute;
    left: 12px;
    top: 12px;
    color: #91a0b2;
    font-size: 12px;
}

.pm-search input,
.pm-tools select {
    height: 38px;
    border: 1px solid #dfe7ef;
    border-radius: 9px;
    background: #fff;
    color: #4c6079;
    outline: none;
    font-family: inherit;
    font-size: 11px;
}

.pm-search input {
    width: 220px;
    padding: 0 12px 0 34px;
}

.pm-tools select {
    padding: 0 12px;
    min-width: 150px;
}

.pm-search input:focus,
.pm-tools select:focus {
    border-color: #0c897d;
}

.pm-table-wrap {
    overflow-x: auto;
}

.pm-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

.pm-table thead {
    background: #f8fafc;
}

.pm-table th {
    padding: 13px 16px;
    text-align: left;
    color: #8795a8;
    font-size: 9px;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.pm-table td {
    padding: 15px 16px;
    border-top: 1px solid #edf1f5;
    color: #50627a;
    font-size: 11px;
    vertical-align: middle;
}

.pm-student {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 170px;
}

.pm-avatar {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #e8f4f2;
    color: #087f75;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 13px;
    font-weight: 800;
}

.pm-student strong,
.pm-student small {
    display: block;
}

.pm-student strong {
    color: #233b55;
    font-size: 11px;
}

.pm-student small,
.pm-subtext {
    color: #97a4b5;
    font-size: 10px;
    margin-top: 4px;
}

.pm-progress-info {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 7px;
    font-size: 10px;
}

.pm-progress-info strong {
    color: #344b65;
}

.pm-progress-info span {
    color: #8190a5;
}

.pm-progress {
    height: 6px;
    width: 110px;
    border-radius: 20px;
    background: #edf1f5;
    overflow: hidden;
}

.pm-progress-bar {
    height: 100%;
    width: 0;
    background: #078b7c;
    border-radius: 20px;
    transition: width .3s ease;
}

.pm-violation {
    color: #d97706;
    font-weight: 700;
}

.pm-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.pm-status > span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.status-gray {
    background: #f0f2f5;
    color: #65758b;
}

.status-gray > span {
    background: #8492a6;
}

.status-orange {
    background: #fff3e7;
    color: #d77b18;
}

.status-orange > span {
    background: #e99531;
}

.status-green {
    background: #e8f7ef;
    color: #16864e;
}

.status-green > span {
    background: #20a464;
}

.status-red {
    background: #fff0f0;
    color: #d34b4b;
}

.status-red > span {
    background: #dc5555;
}

.pm-muted {
    color: #a0aaba;
}

.pm-empty {
    text-align: center;
    padding: 35px !important;
    color: #96a3b3 !important;
}

.pm-table-footer {
    padding: 13px 20px;
    border-top: 1px solid #edf1f5;
    color: #95a2b3;
    font-size: 10px;
}

/* TOMBOL KUNCI DAN BUKA KUNCI */

.pm-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-width: 105px;
    padding: 9px 12px;
    border: none;
    border-radius: 8px;
    font-family: inherit;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
    transition: all .2s ease;
    white-space: nowrap;
}

.pm-action-btn:hover {
    transform: translateY(-1px);
}

.pm-lock-btn {
    background: #fff1e8;
    color: #d97706;
}

.pm-lock-btn:hover {
    background: #ffe4cf;
}

.pm-unlock-btn {
    background: #e8f7ef;
    color: #16864e;
}

.pm-unlock-btn:hover {
    background: #d3f1df;
}

.pm-action-disabled {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #9aa6b6;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

/* RIWAYAT AKTIVITAS */

.pm-total-activity {
    color: #087f75;
    background: #eaf5f3;
    border-radius: 20px;
    padding: 7px 11px;
    font-size: 10px;
    font-weight: 700;
}

.pm-activity-list {
    padding: 5px 22px;
}

.pm-activity-item {
    display: flex;
    gap: 13px;
    padding: 17px 0;
    border-bottom: 1px solid #edf1f5;
}

.pm-activity-item:last-child {
    border-bottom: 0;
}

.pm-activity-icon {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #eaf4f5;
    color: #087f75;
    display: flex;
    justify-content: center;
    align-items: center;
}

.pm-activity-content {
    flex: 1;
    min-width: 0;
}

.pm-activity-top {
    display: flex;
    justify-content: space-between;
    gap: 12px;
}

.pm-activity-top strong {
    font-size: 12px;
    color: #30465e;
}

.pm-activity-top small,
.pm-ip {
    color: #98a5b5;
    font-size: 10px;
}

.pm-event-type {
    display: inline-block;
    color: #087f75;
    font-size: 10px;
    font-weight: 700;
    margin-top: 5px;
}

.pm-activity-content p {
    color: #718096;
    font-size: 11px;
    margin: 5px 0;
}

.pm-empty-activity {
    padding: 35px 15px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: #98a5b5;
}

.pm-empty-activity i {
    font-size: 25px;
    color: #b4c2d0;
}

.pm-empty-activity strong {
    color: #52647b;
    font-size: 13px;
}

.pm-empty-activity span {
    font-size: 11px;
}

@media (max-width: 1100px) {
    .pm-stat-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    .pm-heading {
        flex-direction: column;
    }

    .pm-date {
        white-space: normal;
    }

    .pm-heading h1 {
        font-size: 21px;
    }

    .pm-exam-card {
        padding: 17px;
    }

    .pm-exam-info {
        grid-template-columns: repeat(2, 1fr);
        gap: 17px;
    }

    .pm-stat-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .pm-stat-card {
        padding: 14px;
    }

    .pm-stat-card > strong {
        font-size: 22px;
    }

    .pm-panel-heading {
        align-items: flex-start;
        flex-direction: column;
        padding: 17px;
    }

    .pm-tools {
        width: 100%;
        flex-direction: column;
    }

    .pm-search input,
    .pm-tools select {
        width: 100%;
    }

    .pm-activity-list {
        padding: 5px 16px;
    }

    .pm-activity-top {
        flex-direction: column;
        gap: 4px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Mengatur progres jawaban.
    document.querySelectorAll('.pm-progress-bar').forEach(function (bar) {
        const progress = Number(bar.dataset.progress || 0);

        bar.style.width = Math.min(100, Math.max(0, progress)) + '%';
    });

    // Pencarian dan filter peserta.
    const searchInput = document.getElementById('studentSearch');
    const statusFilter = document.getElementById('studentStatus');
    const rows = Array.from(document.querySelectorAll('.student-row'));
    const countLabel = document.getElementById('studentCount');

    function filterStudents() {
        const keyword = (searchInput.value || '').toLowerCase().trim();
        const selectedStatus = statusFilter.value;

        let visible = 0;

        rows.forEach(function (row) {
            const name = row.dataset.name || '';
            const nipd = row.dataset.nipd || '';
            const status = row.dataset.status || '';

            const matchesKeyword =
                name.includes(keyword) || nipd.includes(keyword);

            const matchesStatus =
                !selectedStatus || status === selectedStatus;

            const show = matchesKeyword && matchesStatus;

            row.style.display = show ? '' : 'none';

            if (show) {
                visible++;
            }
        });

        countLabel.textContent =
            'Menampilkan ' + visible + ' dari ' + rows.length + ' peserta.';
    }

    searchInput.addEventListener('input', filterStudents);
    statusFilter.addEventListener('change', filterStudents);

});
</script>
@endsection
