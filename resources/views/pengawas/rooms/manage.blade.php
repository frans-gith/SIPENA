
@extends('pengawas.layouts.app')

@section('title', 'Kelola Peserta Ruangan')

@section('content')
@php
    $schedules = $schedules ?? collect();
    $assignments = $assignments ?? collect();
    $students = $students ?? collect();

    $selectedSchedule = $selectedSchedule ?? null;

    $roomStudentCount = (int) ($roomStudentCount ?? $assignments->count());
    $remainingCapacity = max(0, (int) ($remainingCapacity ?? $room->capacity));

    // Kapasitas berdasarkan seluruh kelas yang jadwalnya berlangsung bersamaan.
    $occupiedCapacity = max(0, (int) $room->capacity - $remainingCapacity);

    $capacityPercentage = $room->capacity > 0
        ? min(100, ($occupiedCapacity / $room->capacity) * 100)
        : 0;

    $selectedScheduleId = $selectedSchedule?->id;
@endphp

<div class="room-manage-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <a href="{{ route('pengawas.rooms.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Daftar Ruangan
            </a>

            <div class="page-heading">
                <div class="heading-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div>
                    <h1>Kelola Peserta Ruangan</h1>
                    <p>Atur penempatan siswa berdasarkan kelompok jadwal ujian di ruangan ini.</p>
                </div>
            </div>
        </div>

        <div class="room-status {{ $room->is_active ? 'active' : 'inactive' }}">
            <span class="status-dot"></span>
            {{ $room->is_active ? 'Ruangan Aktif' : 'Ruangan Nonaktif' }}
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- INFORMASI RUANGAN --}}
    <div class="room-overview">
        <div class="room-info">
            <div class="room-label">INFORMASI RUANGAN</div>

            <h2>{{ $room->name }}</h2>

            <div class="room-meta">
                <span>
                    <i class="fas fa-map-marker-alt"></i>
                    {{ $room->location ?: 'Lokasi belum ditentukan' }}
                </span>

                <span>
                    <i class="fas fa-door-open"></i>
                    Kapasitas {{ $room->capacity }} siswa
                </span>
            </div>

            @if($room->description)
                <p class="room-description">{{ $room->description }}</p>
            @endif
        </div>

        <div class="room-statistics">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>

                <div>
                    <span class="stat-label">Peserta Ditempatkan</span>
                    <strong>{{ $roomStudentCount }}</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-chair"></i>
                </div>

                <div>
                    <span class="stat-label">Sisa Kapasitas Bersamaan</span>
                    <strong>{{ $remainingCapacity }}</strong>
                </div>
            </div>
        </div>

        <div class="capacity-section">
            <div class="capacity-heading">
                <span>Penggunaan Kapasitas Ruangan</span>
                <strong>{{ number_format($capacityPercentage, 0) }}%</strong>
            </div>

            <progress
                class="capacity-progress {{ $capacityPercentage >= 100 ? 'full' : '' }}"
                value="{{ $capacityPercentage }}"
                max="100"
            >
                {{ number_format($capacityPercentage, 0) }}%
            </progress>

            <div class="capacity-caption">
                @if($selectedSchedule)
                    Perkiraan {{ $occupiedCapacity }} dari {{ $room->capacity }} siswa
                    menggunakan ruangan pada waktu yang bersamaan.
                @else
                    Pilih jadwal untuk melihat penggunaan kapasitas berdasarkan
                    seluruh kelompok ujian yang waktunya bersamaan.
                @endif
            </div>
        </div>
    </div>

    {{-- INFORMASI PENTING --}}
    <div class="notice-global">
        <div class="notice-global-icon">
            <i class="fas fa-info-circle"></i>
        </div>

        <div>
            <strong>Informasi Penempatan Peserta</strong>
            <p>
                Penempatan siswa di halaman ini hanya digunakan untuk pengawasan
                dan pengaturan tempat duduk. Semua siswa dari kelas yang tercantum
                pada jadwal ujian tetap dapat memulai ujian, meskipun belum
                dimasukkan ke daftar penempatan ruangan.
            </p>
        </div>
    </div>

    {{-- PILIH JADWAL --}}
    <div class="content-card schedule-selector-card">
        <div class="card-header">
            <div>
                <h3>
                    <i class="fas fa-calendar-alt"></i>
                    Pilih Kelompok Jadwal
                </h3>

                <p>Pilih kelompok kelas dan jadwal ujian yang akan dikelola.</p>
            </div>

            <span class="count-badge">
                {{ $schedules->count() }} Jadwal
            </span>
        </div>

        <div class="schedule-selector-content">
            @if($schedules->isEmpty())
                <div class="empty-state compact">
                    <i class="fas fa-calendar-times"></i>
                    <strong>Belum Ada Kelompok Jadwal</strong>
                    <p>
                        Belum ada kelompok ujian yang ditetapkan ke ruangan ini.
                        Tambahkan kelompok melalui halaman daftar ruangan.
                    </p>

                    <a href="{{ route('pengawas.rooms.index') }}" class="empty-action">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Daftar Ruangan
                    </a>
                </div>
            @else
                <form
                    action="{{ route('pengawas.rooms.manage', $room->id) }}"
                    method="GET"
                    class="schedule-form"
                >
                    <div class="schedule-select-group">
                        <label for="schedule_id">Jadwal yang akan dikelola</label>

                        <select
                            name="schedule_id"
                            id="schedule_id"
                            required
                        >
                            <option value="">-- Pilih jadwal ujian --</option>

                            @foreach($schedules as $schedule)
                                @php
                                    $examDate = $schedule->exam_date
                                        ? \Carbon\Carbon::parse($schedule->exam_date)->translatedFormat('d M Y')
                                        : '-';

                                    $className = $schedule->classRoom->name ?? 'Kelas tidak diketahui';
                                    $examTitle = $schedule->exam->title ?? 'Ujian';

                                    $startTime = substr((string) $schedule->start_time, 0, 5);
                                    $endTime = substr((string) $schedule->end_time, 0, 5);
                                @endphp

                                <option
                                    value="{{ $schedule->id }}"
                                    {{ (string) $selectedScheduleId === (string) $schedule->id ? 'selected' : '' }}
                                >
                                    {{ $examDate }}
                                    — {{ $className }}
                                    — {{ $examTitle }}
                                    ({{ $startTime }}–{{ $endTime }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-search schedule-submit">
                        <i class="fas fa-arrow-right"></i>
                        Tampilkan Jadwal
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($selectedSchedule)

        {{-- INFORMASI JADWAL TERPILIH --}}
        <div class="selected-schedule">
            <div class="selected-schedule-icon">
                <i class="fas fa-file-alt"></i>
            </div>

            <div class="selected-schedule-info">
                <span class="selected-label">KELOMPOK JADWAL TERPILIH</span>

                <h3>
                    {{ $selectedSchedule->exam->title ?? 'Ujian' }}
                </h3>

                <div class="selected-meta">
                    <span>
                        <i class="fas fa-users"></i>
                        Kelas {{ $selectedSchedule->classRoom->name ?? '-' }}
                    </span>

                    <span>
                        <i class="fas fa-calendar"></i>
                        {{ \Carbon\Carbon::parse($selectedSchedule->exam_date)->translatedFormat('d F Y') }}
                    </span>

                    <span>
                        <i class="fas fa-clock"></i>
                        {{ substr((string) $selectedSchedule->start_time, 0, 5) }}
                        –
                        {{ substr((string) $selectedSchedule->end_time, 0, 5) }}
                    </span>
                </div>
            </div>

            <div class="selected-badge">
                <i class="fas fa-check-circle"></i>
                Aktif dipilih
            </div>
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="management-grid">

            {{-- PESERTA --}}
            <div class="content-card assigned-card">
                <div class="card-header">
                    <div>
                        <h3>
                            <i class="fas fa-clipboard-list"></i>
                            Peserta Ditempatkan
                        </h3>

                        <p>Daftar siswa yang ditempatkan untuk pengawasan dan tempat duduk.</p>
                    </div>

                    <span class="count-badge">
                        {{ $roomStudentCount }} Siswa
                    </span>
                </div>

                <div class="table-wrapper">
                    @if($assignments->isNotEmpty())
                        <table class="student-table">
                            <thead>
                                <tr>
                                    <th width="55">No.</th>
                                    <th>Nama Siswa</th>
                                    <th>NIPD</th>
                                    <th>Kelas</th>
                                    <th>Username</th>
                                    <th width="110">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($assignments as $index => $assignment)
                                    @php
                                        $student = $assignment->student;
                                        $user = $student?->user;
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <div class="student-name">
                                                <div class="student-avatar">
                                                    {{ strtoupper(substr($student->full_name ?? 'S', 0, 1)) }}
                                                </div>

                                                <strong>
                                                    {{ $student->full_name ?? '-' }}
                                                </strong>
                                            </div>
                                        </td>

                                        <td>{{ $student->nipd ?? '-' }}</td>

                                        <td>
                                            <span class="class-badge">
                                                {{ $student->class_name ?? '-' }}
                                            </span>
                                        </td>

                                        <td>{{ $user->username ?? '-' }}</td>

                                        <td>
                                            <form
                                                action="{{ route('pengawas.rooms.students.remove', ['roomId' => $room->id, 'assignmentId' => $assignment->id]) }}"
                                                method="POST"
                                                class="remove-form"
                                                data-student-name="{{ $student->full_name ?? 'siswa ini' }}"
                                                onsubmit="return confirmRemoveStudent(this)"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn-remove"
                                                    title="Keluarkan siswa"
                                                    {{ !$room->is_active ? 'disabled' : '' }}
                                                >
                                                    <i class="fas fa-user-minus"></i>
                                                    <span>Keluarkan</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-users"></i>
                            </div>

                            <h4>Belum Ada Peserta Ditempatkan</h4>
                            <p>
                                Belum ada siswa yang dimasukkan ke daftar penempatan
                                pengawasan untuk kelompok jadwal ini.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- TAMBAH SISWA --}}
            <div class="content-card add-card">
                <div class="card-header">
                    <div>
                        <h3>
                            <i class="fas fa-user-plus"></i>
                            Tambahkan Siswa
                        </h3>

                        <p>Atur penempatan siswa dari kelas jadwal terpilih.</p>
                    </div>
                </div>

                <div class="add-content">

                    <div class="notice-box">
                        <i class="fas fa-info-circle"></i>

                        <div>
                            <strong>Penempatan Berdasarkan Kelas</strong>
                            <p>
                                Hanya siswa dari kelas
                                <strong>{{ $selectedSchedule->classRoom->name ?? '-' }}</strong>
                                yang dapat ditempatkan pada kelompok jadwal ini.
                                Penempatan ini tidak menentukan hak siswa untuk
                                memulai ujian.
                            </p>
                        </div>
                    </div>

                    {{-- PENCARIAN SISWA --}}
                    <form
                        action="{{ route('pengawas.rooms.manage', $room->id) }}"
                        method="GET"
                        class="search-form"
                    >
                        <input
                            type="hidden"
                            name="schedule_id"
                            value="{{ $selectedSchedule->id }}"
                        >

                        <label for="student-search">Cari Siswa</label>

                        <div class="search-input-wrapper">
                            <i class="fas fa-search"></i>

                            <input
                                type="text"
                                id="student-search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Nama, NIPD, atau username..."
                            >

                            @if(request('search'))
                                <a
                                    href="{{ route('pengawas.rooms.manage', ['id' => $room->id, 'schedule_id' => $selectedSchedule->id]) }}"
                                    class="clear-search"
                                    title="Hapus pencarian"
                                >
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn-search">
                            <i class="fas fa-search"></i>
                            Cari Siswa
                        </button>
                    </form>

                    {{-- SISWA TERSEDIA --}}
                    <div class="available-heading">
                        <strong>Siswa Tersedia</strong>
                        <span>
                            {{ method_exists($students, 'total') ? $students->total() : $students->count() }}
                            siswa ditemukan
                        </span>
                    </div>

                    @if(!$room->is_active)
                        <div class="empty-state compact">
                            <i class="fas fa-lock"></i>
                            <strong>Ruangan Nonaktif</strong>
                            <p>
                                Aktifkan ruangan terlebih dahulu sebelum mengubah
                                penempatan siswa.
                            </p>
                        </div>

                    @elseif($remainingCapacity <= 0)
                        <div class="empty-state compact">
                            <i class="fas fa-users-slash"></i>
                            <strong>Kapasitas Ruangan Penuh</strong>
                            <p>
                                Perkiraan jumlah seluruh siswa dari kelompok jadwal
                                yang berlangsung bersamaan sudah mencapai kapasitas.
                            </p>
                        </div>

                    @elseif($students->isEmpty())
                        <div class="empty-state compact">
                            <i class="fas fa-search"></i>
                            <strong>Siswa Tidak Ditemukan</strong>
                            <p>
                                Tidak ada siswa tersedia dari kelas ini
                                yang cocok dengan pencarian.
                            </p>
                        </div>

                    @else
                        <div class="available-list">
                            @foreach($students as $student)
                                <div class="available-student">
                                    <div class="available-student-info">
                                        <div class="student-avatar">
                                            {{ strtoupper(substr($student->full_name ?? 'S', 0, 1)) }}
                                        </div>

                                        <div class="available-student-detail">
                                            <strong>{{ $student->full_name }}</strong>

                                            <span>
                                                {{ $student->nipd }}
                                                <span class="separator">•</span>
                                                Kelas {{ $student->class_name }}
                                            </span>
                                        </div>
                                    </div>

                                    <form
                                        action="{{ route('pengawas.rooms.students.assign', ['roomId' => $room->id]) }}"
                                        method="POST"
                                        class="assign-form"
                                        data-student-name="{{ $student->full_name }}"
                                        data-room-name="{{ $room->name }}"
                                        onsubmit="return confirmAddStudent(this)"
                                    >
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="exam_schedule_id"
                                            value="{{ $selectedSchedule->id }}"
                                        >

                                        <input
                                            type="hidden"
                                            name="student_id"
                                            value="{{ $student->id }}"
                                        >

                                        <button type="submit" class="btn-add">
                                            <i class="fas fa-plus"></i>
                                            <span>Tambah</span>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>

                        @if(method_exists($students, 'hasPages') && $students->hasPages())
                            <div class="pagination-wrapper">
                             
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

    @else

        <div class="content-card choose-schedule">
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <h4>Pilih Kelompok Jadwal Terlebih Dahulu</h4>

                <p>
                    Pilih salah satu kelompok jadwal di atas untuk melihat peserta,
                    mengatur tempat duduk, dan menempatkan siswa ke ruangan ini.
                </p>
            </div>
        </div>

    @endif

</div>

<style>
    .room-manage-page {
        color: #172033;
        padding-bottom: 35px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 25px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-size: 13px;
        text-decoration: none;
        margin-bottom: 16px;
        font-weight: 600;
    }

    .back-link:hover {
        color: #2563eb;
    }

    .page-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .heading-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 15px;
        font-size: 21px;
        flex-shrink: 0;
    }

    .page-heading h1 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 5px;
        letter-spacing: -.5px;
    }

    .page-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .room-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .room-status.active {
        background: #ecfdf5;
        color: #047857;
    }

    .room-status.inactive {
        background: #fef2f2;
        color: #b91c1c;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .alert {
        padding: 14px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
    }

    .alert-success {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .alert-danger {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .room-overview {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 18px;
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 22px;
        align-items: center;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .room-label {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 7px;
    }

    .room-info h2 {
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 11px;
    }

    .room-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        color: #64748b;
        font-size: 12px;
    }

    .room-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .room-meta i {
        color: #2563eb;
    }

    .room-description {
        color: #64748b;
        font-size: 12px;
        margin: 12px 0 0;
    }

    .room-statistics {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        border: 1px solid #edf0f5;
        border-radius: 12px;
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .stat-icon.blue {
        color: #2563eb;
        background: #eff6ff;
    }

    .stat-icon.green {
        color: #059669;
        background: #ecfdf5;
    }

    .stat-label {
        display: block;
        color: #94a3b8;
        font-size: 10px;
        margin-bottom: 3px;
    }

    .stat-card strong {
        display: block;
        font-size: 22px;
        font-weight: 800;
    }

    .capacity-section {
        grid-column: 1 / -1;
        padding-top: 17px;
        border-top: 1px solid #edf0f5;
    }

    .capacity-heading {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        margin-bottom: 9px;
    }

    .capacity-heading span {
        color: #64748b;
    }

    .capacity-heading strong {
        color: #2563eb;
    }

    .capacity-progress {
        display: block;
        width: 100%;
        height: 9px;
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        appearance: none;
        -webkit-appearance: none;
        background: #f1f5f9;
    }

    .capacity-progress::-webkit-progress-bar {
        background: #f1f5f9;
        border-radius: 20px;
    }

    .capacity-progress::-webkit-progress-value {
        background: #2563eb;
        border-radius: 20px;
    }

    .capacity-progress::-moz-progress-bar {
        background: #2563eb;
        border-radius: 20px;
    }

    .capacity-progress.full::-webkit-progress-value {
        background: #ef4444;
    }

    .capacity-progress.full::-moz-progress-bar {
        background: #ef4444;
    }

    .capacity-caption {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .notice-global {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        border: 1px solid #dbeafe;
        background: #eff6ff;
        border-radius: 12px;
        margin-bottom: 22px;
        color: #1d4ed8;
    }

    .notice-global-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        border-radius: 9px;
    }

    .notice-global strong {
        display: block;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .notice-global p {
        color: #3b82f6;
        font-size: 11px;
        line-height: 1.65;
        margin: 0;
    }

    .content-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
        margin-bottom: 20px;
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .card-header h3 {
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .card-header h3 i {
        color: #2563eb;
        margin-right: 7px;
    }

    .card-header p {
        color: #94a3b8;
        font-size: 11px;
        margin: 0;
        line-height: 1.5;
    }

    .count-badge {
        padding: 7px 10px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .schedule-selector-content {
        padding: 20px;
    }

    .schedule-form {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    .schedule-select-group {
        flex: 1;
        min-width: 0;
    }

    .schedule-select-group label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 8px;
    }

    .schedule-select-group select {
        width: 100%;
        height: 43px;
        padding: 0 12px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        outline: none;
        color: #334155;
        font-size: 12px;
    }

    .schedule-select-group select:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .07);
    }

    .btn-search {
        height: 40px;
        border: 0;
        background: #2563eb;
        color: white;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        padding: 0 15px;
    }

    .btn-search:hover {
        background: #1d4ed8;
    }

    .schedule-submit {
        height: 43px;
        white-space: nowrap;
    }

    .selected-schedule {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .selected-schedule-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 13px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .selected-schedule-info {
        flex: 1;
        min-width: 0;
    }

    .selected-label {
        display: block;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .selected-schedule-info h3 {
        margin: 0 0 8px;
        color: #172033;
        font-size: 16px;
        font-weight: 800;
    }

    .selected-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        color: #64748b;
        font-size: 11px;
    }

    .selected-meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .selected-meta i {
        color: #2563eb;
    }

    .selected-badge {
        color: #047857;
        background: #ecfdf5;
        border-radius: 30px;
        padding: 8px 11px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .management-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(310px, .85fr);
        gap: 20px;
        align-items: start;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .student-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .student-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .student-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-size: 12px;
    }

    .student-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .student-table tbody tr:hover {
        background: #fafcff;
    }

    .student-name,
    .available-student-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .student-name strong {
        color: #334155;
        font-size: 12px;
    }

    .student-avatar {
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
    }

    .class-badge {
        display: inline-block;
        padding: 5px 8px;
        background: #f1f5f9;
        border-radius: 6px;
        color: #475569;
        font-size: 10px;
        font-weight: 700;
    }

    .btn-remove {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: 0;
        background: #fff1f2;
        color: #e11d48;
        border-radius: 7px;
        padding: 7px 9px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-remove:hover {
        background: #ffe4e6;
    }

    .btn-remove:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .add-content {
        padding: 18px;
    }

    .notice-box {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        color: #1d4ed8;
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 18px;
    }

    .notice-box > i {
        margin-top: 2px;
    }

    .notice-box strong {
        display: block;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .notice-box p {
        font-size: 10px;
        line-height: 1.6;
        margin: 0;
        color: #3b82f6;
    }

    .search-form {
        margin-bottom: 20px;
    }

    .search-form label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper > i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 12px;
    }

    .search-input-wrapper input {
        width: 100%;
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0 35px;
        outline: none;
        font-size: 11px;
        color: #334155;
        box-sizing: border-box;
    }

    .search-input-wrapper input:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .07);
    }

    .clear-search {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .search-form .btn-search {
        width: 100%;
        margin-top: 9px;
    }

    .available-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #edf0f5;
        margin-bottom: 5px;
    }

    .available-heading strong {
        font-size: 12px;
        color: #334155;
    }

    .available-heading span {
        color: #94a3b8;
        font-size: 10px;
    }

    .available-student {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .available-student:last-child {
        border-bottom: 0;
    }

    .available-student-info {
        min-width: 0;
    }

    .available-student-detail {
        min-width: 0;
    }

    .available-student-detail strong {
        display: block;
        color: #334155;
        font-size: 11px;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .available-student-detail span {
        display: block;
        color: #94a3b8;
        font-size: 10px;
    }

    .separator {
        display: inline !important;
        padding: 0 3px;
    }

    .btn-add {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 10px;
        background: #ecfdf5;
        color: #059669;
        border: 0;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-add:hover {
        background: #d1fae5;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px;
    }

    .empty-state.compact {
        padding: 30px 12px;
    }

    .empty-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 12px;
        background: #f1f5f9;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        font-size: 21px;
    }

    .empty-state > i {
        display: block;
        font-size: 24px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    .empty-state h4,
    .empty-state strong {
        display: block;
        color: #475569;
        font-size: 13px;
        margin: 0 0 6px;
    }

    .empty-state p {
        color: #94a3b8;
        font-size: 11px;
        margin: 0;
        line-height: 1.6;
    }

    .empty-action {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 15px;
        color: #2563eb;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
    }

    .empty-action:hover {
        color: #1d4ed8;
    }

    .choose-schedule {
        margin-top: 20px;
    }

    .pagination-wrapper {
        padding-top: 15px;
        overflow-x: auto;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: center;
    }

    @media (max-width: 1100px) {
        .management-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-heading h1 {
            font-size: 20px;
        }

        .page-heading p {
            line-height: 1.5;
        }

        .room-overview {
            grid-template-columns: 1fr;
            padding: 17px;
        }

        .room-statistics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .card-header {
            padding: 16px;
        }

        .schedule-form {
            flex-direction: column;
            align-items: stretch;
        }

        .schedule-submit {
            width: 100%;
        }

        .selected-schedule {
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .selected-badge {
            margin-left: 63px;
        }

        .add-content {
            padding: 14px;
        }

        .available-student {
            align-items: flex-start;
        }

        .btn-add {
            padding: 8px;
        }

        .btn-add span {
            display: none;
        }
    }

    @media (max-width: 400px) {
        .room-statistics {
            grid-template-columns: 1fr;
        }

        .page-heading {
            align-items: flex-start;
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
        }

        .available-student-detail strong {
            font-size: 10px;
        }

        .selected-meta {
            flex-direction: column;
            gap: 7px;
        }
    }
</style>

<script>
    function confirmAddStudent(form) {
        const studentName = form.dataset.studentName;
        const roomName = form.dataset.roomName;

        return window.confirm(
            'Tempatkan ' + studentName +
            ' ke daftar pengawasan dan tempat duduk di ' + roomName + '?'
        );
    }

    function confirmRemoveStudent(form) {
        const studentName = form.dataset.studentName;

        return window.confirm(
            'Keluarkan ' + studentName +
            ' dari daftar penempatan pengawasan ruangan ini?'
        );
    }
</script>
@endsection
