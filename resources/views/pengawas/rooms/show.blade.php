
@extends('pengawas.layouts.app')

@section('title', 'Detail Ruang Ujian')
@section('page-title', 'Detail Ruang Ujian')

@section('content')
@php
    use Carbon\Carbon;

    $groups = collect(data_get($monitoring, 'groups', []));
    $summary = data_get($monitoring, 'summary', []);
    $activities = collect(data_get($monitoring, 'activities', []));

    // Anggota permanen ruangan dari exam_room_members.
    $permanentMembers = collect($permanentMembers ?? []);

    $selectedDate = $selectedDate
        ?? data_get($monitoring, 'date')
        ?? now('Asia/Jakarta')->toDateString();

    $roomName = data_get($room, 'name', data_get($room, 'room_name', 'Ruang Ujian'));
    $roomCapacity = max(1, (int) data_get($room, 'capacity', data_get($room, 'max_students', 36)));

    // Jumlah penghuni dihitung dari keanggotaan permanen,
    // bukan dari penempatan jadwal ujian.
    $totalStudents = $permanentMembers->count();
    $remainingSeats = max(0, $roomCapacity - $totalStudents);
    $occupancy = min(100, (int) round(($totalStudents / $roomCapacity) * 100));

    $groupColors = [
        'blue',
        'purple',
        'green',
        'orange',
        'pink',
        'cyan',
    ];

    /*
    |--------------------------------------------------------------------------
    | INDEKS DATA MONITORING BERDASARKAN ID SISWA
    |--------------------------------------------------------------------------
    |
    | Data monitoring hanya dipakai untuk informasi ujian.
    | Daftar siswa tetap bersumber dari exam_room_members.
    |
    */

    $monitoringStudents = collect();

    foreach ($groups as $groupIndex => $group) {
        foreach (collect(data_get($group, 'students', [])) as $monitoringStudent) {
            $monitoringStudentId =
                data_get($monitoringStudent, 'student_id')
                ?? data_get($monitoringStudent, 'student.id')
                ?? data_get($monitoringStudent, 'id');

            if ($monitoringStudentId) {
                $monitoringStudents->put((string) $monitoringStudentId, [
                    'student' => $monitoringStudent,
                    'group' => $group,
                    'group_index' => $groupIndex,
                ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ROSTER DAN DENAH TEMPAT DUDUK
    |--------------------------------------------------------------------------
    */

    $roster = [];
    $seatMap = [];

    foreach ($permanentMembers as $index => $member) {
        $student = $member->student ?? null;

        if (!$student) {
            continue;
        }

        $studentId = (string) $student->id;
        $monitoringData = $monitoringStudents->get($studentId);

        $monitoringStudent = data_get($monitoringData, 'student');
        $group = data_get($monitoringData, 'group');

        $groupIndex = data_get($monitoringData, 'group_index');

        $color = $groupIndex !== null
            ? $groupColors[$groupIndex % count($groupColors)]
            : $groupColors[$index % count($groupColors)];

        $roster[] = [
            'student' => $student,
            'member' => $member,
            'group' => $group,
            'monitoring' => $monitoringStudent,
            'color' => $color,
        ];

        if (count($seatMap) < $roomCapacity) {
            $seatMap[] = $color;
        }
    }

    while (count($seatMap) < $roomCapacity) {
        $seatMap[] = null;
    }

    $dateLabel = Carbon::parse($selectedDate)->translatedFormat('l, d F Y');

    $statusLabel = function ($status) {
        return match (strtolower((string) $status)) {
            'in_progress', 'ongoing', 'berlangsung' => 'Sedang Mengerjakan',
            'finished', 'completed', 'selesai' => 'Selesai',
            'locked', 'terkunci' => 'Terkunci',
            'not_started', 'pending', 'belum_mulai' => 'Belum Mulai',
            default => ucfirst(str_replace('_', ' ', (string) ($status ?: 'Belum Mulai'))),
        };
    };

    $statusClass = function ($status) {
        return match (strtolower((string) $status)) {
            'in_progress', 'ongoing', 'berlangsung' => 'in-progress',
            'finished', 'completed', 'selesai' => 'finished',
            'locked', 'terkunci' => 'locked',
            default => 'not-started',
        };
    };
@endphp

<style>
    .room-detail {
        --room-primary: #1769e8;
        --room-navy: #10254b;
        --room-muted: #71809b;
        --room-border: #e3eaf5;
        display: flex;
        flex-direction: column;
        gap: 20px;
        color: var(--room-navy);
    }

    .room-detail * {
        box-sizing: border-box;
    }

    .room-detail .room-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        color: #71809b;
        font-size: 13px;
    }

    .room-detail .room-breadcrumb a {
        color: var(--room-primary);
        text-decoration: none;
        font-weight: 600;
    }

    .room-detail .room-card {
        background: #fff;
        border: 1px solid var(--room-border);
        border-radius: 17px;
        box-shadow: 0 5px 20px rgba(27, 65, 125, .045);
    }

    .room-detail .room-overview {
        display: grid;
        grid-template-columns: minmax(230px, 1.5fr) repeat(3, minmax(120px, .8fr)) minmax(130px, .8fr);
        align-items: center;
        padding: 19px;
        gap: 0;
    }

    .room-detail .room-identity {
        display: flex;
        align-items: center;
        gap: 17px;
        min-width: 0;
        padding-right: 20px;
    }

    .room-detail .room-identity-icon {
        width: 104px;
        height: 94px;
        border-radius: 14px;
        background: linear-gradient(145deg, #e4efff, #f1f6ff);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1769e8;
        flex-shrink: 0;
    }

    .room-detail .room-identity-icon svg {
        width: 48px;
        height: 48px;
    }

    .room-detail .room-name {
        font-size: 25px;
        line-height: 1.2;
        font-weight: 800;
        color: #10254b;
        margin: 0 0 9px;
    }

    .room-detail .room-location {
        font-size: 13px;
        color: #687895;
        margin-top: 5px;
    }

    .room-detail .room-active {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 30px;
        background: #dcf8eb;
        color: #07945b;
        font-size: 11px;
        font-weight: 800;
        margin-top: 10px;
    }

    .room-detail .room-metric {
        min-height: 85px;
        padding: 10px 16px;
        border-left: 1px solid var(--room-border);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .room-detail .metric-label {
        font-size: 12px;
        color: #71809b;
        margin-bottom: 5px;
    }

    .room-detail .metric-value {
        font-size: 27px;
        font-weight: 800;
        line-height: 1.2;
        color: #10254b;
    }

    .room-detail .metric-unit {
        font-size: 12px;
        color: #71809b;
        margin-top: 3px;
    }

    .room-detail .occupancy-ring {
        width: 78px;
        height: 78px;
        display: block;
        margin: 0 auto 5px;
    }

    .room-detail .occupancy-ring svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .room-detail .occupancy-ring .ring-track {
        fill: none;
        stroke: #e8edf6;
        stroke-width: 8;
    }

    .room-detail .occupancy-ring .ring-value {
        fill: none;
        stroke: #13b981;
        stroke-width: 8;
        stroke-linecap: round;
        stroke-dasharray: var(--occupancy-value) 100;
    }

    .room-detail .occupancy-text {
        font-size: 17px;
        font-weight: 800;
        text-align: center;
        margin-top: -49px;
        position: relative;
        pointer-events: none;
    }

    .room-detail .room-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .room-detail .room-date-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .room-detail .room-date-form input {
        border: 1px solid var(--room-border);
        background: #fff;
        border-radius: 9px;
        padding: 9px 12px;
        color: #263b5d;
        font: inherit;
        font-size: 13px;
    }

    .room-detail .room-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 1px solid transparent;
        border-radius: 9px;
        padding: 9px 14px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
        font-family: inherit;
    }

    .room-detail .room-button-primary {
        background: #1769e8;
        color: #fff;
    }

    .room-detail .room-button-primary:hover {
        background: #0e55c5;
        color: #fff;
    }

    .room-detail .room-button-outline {
        background: #fff;
        border-color: #cbdcf8;
        color: #1769e8;
    }

    .room-detail .room-button-outline:hover {
        background: #eff5ff;
    }

    .room-detail .room-button svg {
        width: 15px;
        height: 15px;
    }

    .room-detail .room-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(280px, 1fr);
        gap: 16px;
        align-items: stretch;
    }

    .room-detail .room-panel {
        padding: 18px;
        min-width: 0;
    }

    .room-detail .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
    }

    .room-detail .panel-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 16px;
        font-weight: 800;
        margin: 0;
        color: #10254b;
    }

    .room-detail .panel-title svg {
        color: #1769e8;
        width: 20px;
        height: 20px;
    }

    .room-detail .room-legend {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        font-size: 11px;
        color: #5e6e89;
    }

    .room-detail .legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .room-detail .legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
    }

    .room-detail .legend-dot.blue { background: #2879ed; }
    .room-detail .legend-dot.purple { background: #8950df; }
    .room-detail .legend-dot.green { background: #12a978; }
    .room-detail .legend-dot.orange { background: #ed9a30; }
    .room-detail .legend-dot.pink { background: #dc5b9a; }
    .room-detail .legend-dot.cyan { background: #159eb8; }

    .room-detail .floor-plan {
        border: 1px solid #dce6f6;
        border-radius: 12px;
        padding: 13px;
        background: #f9fbff;
    }

    .room-detail .floor-board {
        border: 3px solid #8594ad;
        border-radius: 5px;
        min-height: 290px;
        padding: 12px;
        background: #fff;
        position: relative;
        display: flex;
        flex-direction: column;
    }

    .room-detail .floor-board::before {
        content: "PAPAN TULIS";
        position: absolute;
        top: 8px;
        left: 25%;
        width: 50%;
        text-align: center;
        background: #eaf0fa;
        color: #64748b;
        border-radius: 5px;
        padding: 6px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .room-detail .floor-teacher {
        display: flex;
        justify-content: center;
        padding-top: 42px;
        padding-bottom: 12px;
    }

    .room-detail .teacher-seat {
        background: #fff0d9;
        border: 1px solid #f5d8a9;
        border-radius: 8px;
        padding: 7px 16px;
        color: #a86b12;
        font-size: 10px;
        font-weight: 800;
        text-align: center;
    }

    .room-detail .seat-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 9px;
        margin: 5px auto 0;
        width: 100%;
        max-width: 590px;
    }

    .room-detail .seat {
        height: 35px;
        border-radius: 7px 7px 4px 4px;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        border: 1px solid transparent;
    }

    .room-detail .seat::after {
        content: "";
        position: absolute;
        width: 68%;
        height: 5px;
        bottom: -5px;
        border-radius: 0 0 5px 5px;
        background: rgba(20, 40, 80, .13);
    }

    .room-detail .seat svg {
        width: 17px;
        height: 17px;
        color: #fff;
    }

    .room-detail .seat.blue { background: #3181ef; border-color: #1c6bdc; }
    .room-detail .seat.purple { background: #8953df; border-color: #7740d0; }
    .room-detail .seat.green { background: #16a879; border-color: #0e9569; }
    .room-detail .seat.orange { background: #e99b38; border-color: #d78725; }
    .room-detail .seat.pink { background: #db619b; border-color: #c64d88; }
    .room-detail .seat.cyan { background: #159eb8; border-color: #108ba3; }

    .room-detail .seat.empty {
        background: #edf1f7;
        border: 1px dashed #c8d1df;
    }

    .room-detail .seat.empty svg {
        color: #aab5c6;
    }

    .room-detail .floor-footer {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
    }

    .room-detail .floor-group-label {
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        text-align: center;
        min-width: 140px;
    }

    .room-detail .floor-group-label.blue { color: #145cc4; background: #e5efff; }
    .room-detail .floor-group-label.purple { color: #7140be; background: #f0e8ff; }
    .room-detail .floor-group-label.green { color: #087e59; background: #e1f8ef; }
    .room-detail .floor-group-label.orange { color: #a6640d; background: #fff2dd; }
    .room-detail .floor-group-label.pink { color: #b13e78; background: #ffebf4; }
    .room-detail .floor-group-label.cyan { color: #087f96; background: #e2f7fb; }

    .room-detail .group-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .room-detail .group-card {
        display: grid;
        grid-template-columns: 105px minmax(0, 1fr) 70px auto;
        align-items: center;
        gap: 12px;
        border: 1px solid var(--room-border);
        border-radius: 12px;
        padding: 13px;
        background: #fff;
        border-left: 4px solid #2879ed;
    }

    .room-detail .group-card.blue { border-left-color: #2879ed; }
    .room-detail .group-card.purple { border-left-color: #8950df; }
    .room-detail .group-card.green { border-left-color: #12a978; }
    .room-detail .group-card.orange { border-left-color: #ed9a30; }
    .room-detail .group-card.pink { border-left-color: #dc5b9a; }
    .room-detail .group-card.cyan { border-left-color: #159eb8; }

    .room-detail .group-time {
        font-size: 12px;
        font-weight: 800;
        color: #344c71;
    }

    .room-detail .group-time small {
        display: block;
        color: #8290a7;
        font-weight: 500;
        margin-top: 5px;
    }

    .room-detail .group-subject {
        font-size: 14px;
        font-weight: 800;
        color: #172e55;
    }

    .room-detail .group-meta {
        color: #71809b;
        font-size: 11px;
        margin-top: 4px;
    }

    .room-detail .group-count {
        text-align: center;
        font-size: 20px;
        font-weight: 800;
        color: #1769e8;
    }

    .room-detail .group-count small {
        display: block;
        font-size: 10px;
        font-weight: 500;
        color: #71809b;
    }

    .room-detail .room-summary-groups {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .room-detail .summary-group {
        padding: 14px;
        border-radius: 12px;
        min-width: 0;
    }

    .room-detail .summary-group.blue { background: #eaf2ff; color: #145cc4; }
    .room-detail .summary-group.purple { background: #f2ebff; color: #7140be; }
    .room-detail .summary-group.green { background: #e4f8ef; color: #087e59; }
    .room-detail .summary-group.orange { background: #fff3e1; color: #a6640d; }
    .room-detail .summary-group.pink { background: #ffedf5; color: #b13e78; }
    .room-detail .summary-group.cyan { background: #e4f8fb; color: #087f96; }

    .room-detail .summary-group strong {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .room-detail .summary-group span {
        display: block;
        font-size: 11px;
        line-height: 1.6;
    }

    .room-detail .summary-total {
        margin-top: 17px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .room-detail .summary-number {
        border-top: 1px solid var(--room-border);
        padding-top: 13px;
    }

    .room-detail .summary-number span {
        color: #71809b;
        font-size: 11px;
        display: block;
    }

    .room-detail .summary-number strong {
        font-size: 21px;
        display: block;
        margin-top: 4px;
    }

    .room-detail .capacity-progress {
        margin-top: 18px;
    }

    .room-detail .capacity-progress-head {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: #71809b;
        margin-bottom: 8px;
    }

    .room-detail .capacity-progress progress {
        width: 100%;
        height: 9px;
        display: block;
        appearance: none;
        border: 0;
        border-radius: 30px;
        overflow: hidden;
        background: #e9eef7;
    }

    .room-detail .capacity-progress progress::-webkit-progress-bar {
        background: #e9eef7;
        border-radius: 30px;
    }

    .room-detail .capacity-progress progress::-webkit-progress-value {
        background: linear-gradient(90deg, #2879ed, #15b98b);
        border-radius: 30px;
    }

    .room-detail .capacity-progress progress::-moz-progress-bar {
        background: #2879ed;
        border-radius: 30px;
    }

    .room-detail .room-roster {
        overflow: hidden;
    }

    .room-detail .roster-tools {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
        margin-bottom: 13px;
    }

    .room-detail .roster-search {
        flex: 1;
        min-width: 180px;
        position: relative;
    }

    .room-detail .roster-search input {
        width: 100%;
        padding: 10px 12px 10px 35px;
        border: 1px solid var(--room-border);
        border-radius: 9px;
        outline: none;
        font: inherit;
        font-size: 12px;
    }

    .room-detail .roster-search svg {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        color: #8290a7;
    }

    .room-detail .table-wrap {
        overflow-x: auto;
        border: 1px solid var(--room-border);
        border-radius: 10px;
    }

    .room-detail .roster-table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
        font-size: 11px;
    }

    .room-detail .roster-table th {
        background: #f1f5fc;
        color: #344c71;
        font-weight: 800;
        text-align: left;
        padding: 11px 10px;
        white-space: nowrap;
    }

    .room-detail .roster-table td {
        padding: 10px;
        border-top: 1px solid #edf1f7;
        color: #344c71;
        vertical-align: middle;
    }

    .room-detail .roster-table tbody tr:hover {
        background: #f8faff;
    }

    .room-detail .class-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .room-detail .class-pill.blue { color: #145cc4; background: #e5efff; }
    .room-detail .class-pill.purple { color: #7140be; background: #f0e8ff; }
    .room-detail .class-pill.green { color: #087e59; background: #e1f8ef; }
    .room-detail .class-pill.orange { color: #a6640d; background: #fff2dd; }
    .room-detail .class-pill.pink { color: #b13e78; background: #ffebf4; }
    .room-detail .class-pill.cyan { color: #087f96; background: #e2f7fb; }

    .room-detail .student-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .room-detail .student-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #a0aec0;
    }

    .room-detail .student-status.in-progress { color: #07945b; }
    .room-detail .student-status.in-progress::before { background: #13b981; }
    .room-detail .student-status.finished { color: #1769e8; }
    .room-detail .student-status.finished::before { background: #1769e8; }
    .room-detail .student-status.locked { color: #d34a4a; }
    .room-detail .student-status.locked::before { background: #e45b5b; }
    .room-detail .student-status.not-started { color: #8a6a27; }
    .room-detail .student-status.not-started::before { background: #e7ad37; }

    .room-detail .room-bottom-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(280px, 1fr);
        gap: 16px;
    }

    .room-detail .activity-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .room-detail .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 11px;
        color: #5d6e89;
        padding-bottom: 10px;
        border-bottom: 1px solid #edf1f7;
    }

    .room-detail .activity-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .room-detail .activity-dot {
        width: 8px;
        height: 8px;
        background: #2879ed;
        border-radius: 50%;
        margin-top: 4px;
        flex-shrink: 0;
    }

    .room-detail .activity-item strong {
        display: block;
        color: #263d62;
        margin-bottom: 3px;
    }

    .room-detail .empty-state {
        text-align: center;
        padding: 30px 15px;
        color: #8492a9;
        font-size: 12px;
    }

    .room-detail .room-footer-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
    }

    @media (max-width: 1100px) {
        .room-detail .room-overview {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .room-detail .room-identity {
            grid-column: 1 / -1;
            padding: 0 0 15px;
            border-bottom: 1px solid var(--room-border);
            margin-bottom: 10px;
        }

        .room-detail .room-metric:first-of-type {
            border-left: 0;
        }

        .room-detail .room-main-grid,
        .room-detail .room-bottom-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .room-detail {
            gap: 13px;
        }

        .room-detail .room-overview {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            padding: 14px;
        }

        .room-detail .room-identity {
            gap: 12px;
        }

        .room-detail .room-identity-icon {
            width: 75px;
            height: 75px;
        }

        .room-detail .room-name {
            font-size: 20px;
        }

        .room-detail .room-metric {
            border-left: 0;
            border-top: 1px solid var(--room-border);
            min-height: 75px;
        }

        .room-detail .room-metric:nth-of-type(even) {
            border-left: 1px solid var(--room-border);
        }

        .room-detail .metric-value {
            font-size: 23px;
        }

        .room-detail .room-toolbar {
            align-items: stretch;
        }

        .room-detail .room-date-form {
            width: 100%;
        }

        .room-detail .room-date-form input {
            flex: 1;
            min-width: 0;
        }

        .room-detail .room-panel {
            padding: 13px;
        }

        .room-detail .panel-title {
            font-size: 14px;
        }

        .room-detail .floor-board {
            min-height: 240px;
            padding: 9px;
        }

        .room-detail .seat-grid {
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 7px;
        }

        .room-detail .seat {
            height: 26px;
        }

        .room-detail .seat svg {
            width: 13px;
            height: 13px;
        }

        .room-detail .group-card {
            grid-template-columns: 1fr auto;
            gap: 8px;
        }

        .room-detail .group-time {
            grid-column: 1;
        }

        .room-detail .group-subject {
            grid-column: 1;
        }

        .room-detail .group-count {
            grid-column: 2;
            grid-row: 1 / span 2;
        }

        .room-detail .group-card .room-button {
            grid-column: 1 / -1;
            width: 100%;
        }

        .room-detail .room-summary-groups {
            grid-template-columns: 1fr 1fr;
        }

        .room-detail .room-footer-actions {
            justify-content: stretch;
        }

        .room-detail .room-footer-actions .room-button {
            flex: 1;
        }
    }
</style>

<div class="room-detail">

    {{-- BREADCRUMB --}}
    <div class="room-breadcrumb">
        <a href="{{ route('pengawas.rooms.index') }}">Ruang Ujian</a>
        <span>/</span>
        <span>Detail Ruangan</span>
        <span>/</span>
        <strong>{{ $roomName }}</strong>
    </div>

    {{-- INFORMASI UTAMA RUANGAN --}}
    <section class="room-card room-overview">
        <div class="room-identity">
            <div class="room-identity-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01"/>
                </svg>
            </div>

            <div>
                <h1 class="room-name">{{ $roomName }}</h1>
                <div class="room-location">
                    {{ data_get($room, 'location', data_get($room, 'description', 'Ruangan ujian SIPENA')) }}
                </div>
                <span class="room-active">
                    <span>●</span>
                    {{ data_get($room, 'is_active', true) ? 'Ruangan Aktif' : 'Tidak Aktif' }}
                </span>
            </div>
        </div>

        <div class="room-metric">
            <span class="metric-label">Kapasitas Ruangan</span>
            <span class="metric-value">{{ $roomCapacity }}</span>
            <span class="metric-unit">kursi</span>
        </div>

        <div class="room-metric">
            <span class="metric-label">Anggota Permanen</span>
            <span class="metric-value">{{ $totalStudents }}</span>
            <span class="metric-unit">siswa terdaftar</span>
        </div>

        <div class="room-metric">
            <span class="metric-label">Persentase Terisi</span>
            <div class="occupancy-ring">
                <svg viewBox="0 0 36 36" role="img" aria-label="Persentase kapasitas terisi">
                    <circle class="ring-track" cx="18" cy="18" r="15.9"></circle>
                    <circle
                        class="ring-value"
                        cx="18"
                        cy="18"
                        r="15.9"
                        pathLength="100"
                        style="--occupancy-value: {{ $occupancy }};"
                    ></circle>
                </svg>
                <div class="occupancy-text">{{ $occupancy }}%</div>
            </div>
        </div>

        <div class="room-metric">
            <span class="metric-label">Sisa Kursi</span>
            <span class="metric-value">{{ $remainingSeats }}</span>
            <span class="metric-unit">kursi tersedia</span>
        </div>
    </section>

    {{-- FILTER TANGGAL --}}
    <div class="room-toolbar">
        <div>
            <div style="font-size:15px;font-weight:800;color:#10254b;">Aktivitas Ruangan</div>
            <div style="font-size:12px;color:#71809b;margin-top:4px;">{{ $dateLabel }}</div>
        </div>

        <form action="{{ route('pengawas.rooms.show', $room->id) }}" method="GET" class="room-date-form">
            <input type="date" name="date" value="{{ $selectedDate }}">
            <button type="submit" class="room-button room-button-primary">Tampilkan</button>
        </form>
    </div>

    {{-- DENAH DAN RINGKASAN --}}
    <div class="room-main-grid">

        <section class="room-card room-panel">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"/>
                    </svg>
                    Denah Tempat Duduk
                </h2>

                <div class="room-legend">
                    @forelse($groups as $index => $group)
                        @php
                            $color = $groupColors[$index % count($groupColors)];
                            $className = data_get($group, 'class_name', data_get($group, 'class_room.name', 'Kelompok ' . ($index + 1)));
                        @endphp

                        <span class="legend-item">
                            <span class="legend-dot {{ $color }}"></span>
                            {{ $className }}
                        </span>
                    @empty
                        <span class="legend-item">
                            <span class="legend-dot blue"></span>
                            Anggota permanen
                        </span>
                    @endforelse

                    <span class="legend-item">
                        <span class="legend-dot" style="background:#cbd5e1;"></span>
                        Kosong
                    </span>
                </div>
            </div>

            <div class="floor-plan">
                <div class="floor-board">
                    <div class="floor-teacher">
                        <div class="teacher-seat">
                            <div style="font-size:18px;">♟</div>
                            PENGAWAS
                        </div>
                    </div>

                    <div class="seat-grid">
                        @foreach($seatMap as $seatIndex => $seatColor)
                            <div
                                class="seat {{ $seatColor ?? 'empty' }}"
                                title="{{ $seatColor ? 'Kursi ' . ($seatIndex + 1) . ' - Terisi' : 'Kursi ' . ($seatIndex + 1) . ' - Kosong' }}"
                            >
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="12" cy="7" r="4"/>
                                    <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8H4z"/>
                                </svg>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="floor-footer">
                    @forelse($groups as $index => $group)
                        @php
                            $color = $groupColors[$index % count($groupColors)];
                            $className = data_get($group, 'class_name', data_get($group, 'class_room.name', 'Kelompok ' . ($index + 1)));
                            $subjectName = data_get($group, 'subject.name', data_get($group, 'subject', '-'));
                            $studentCount = collect(data_get($group, 'students', []))->count();
                        @endphp

                        <div class="floor-group-label {{ $color }}">
                            {{ $className }}
                            <br>
                            {{ $studentCount }} siswa ujian
                            <br>
                            <span style="font-weight:500;">{{ $subjectName }}</span>
                        </div>
                    @empty
                        <div class="floor-group-label blue">
                            {{ $totalStudents }} siswa permanen
                            <br>
                            <span style="font-weight:500;">Belum ada kelompok ujian</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="room-card room-panel">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h18v18H3zM8 16v-4m4 4V8m4 8v-6"/>
                    </svg>
                    Ringkasan Ruangan
                </h2>
            </div>

            <div class="room-summary-groups">
                @forelse($groups as $index => $group)
                    @php
                        $color = $groupColors[$index % count($groupColors)];
                        $className = data_get($group, 'class_name', data_get($group, 'class_room.name', 'Kelompok ' . ($index + 1)));
                        $subjectName = data_get($group, 'subject.name', data_get($group, 'subject', '-'));
                        $studentCount = collect(data_get($group, 'students', []))->count();
                    @endphp

                    <div class="summary-group {{ $color }}">
                        <strong>{{ $className }}</strong>
                        <span>{{ $studentCount }} siswa ujian</span>
                        <span>{{ $subjectName }}</span>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column:1/-1;">
                        Belum ada kelompok ujian pada tanggal ini.
                        <br>
                        Anggota permanen ruangan tetap ditampilkan pada daftar siswa.
                    </div>
                @endforelse
            </div>

            <div class="summary-total">
                <div class="summary-number">
                    <span>Total Kelompok Ujian</span>
                    <strong>{{ $groups->count() }}</strong>
                </div>

                <div class="summary-number">
                    <span>Anggota Permanen</span>
                    <strong>{{ $totalStudents }}</strong>
                </div>

                <div class="summary-number">
                    <span>Kapasitas</span>
                    <strong>{{ $roomCapacity }}</strong>
                </div>

                <div class="summary-number">
                    <span>Sisa Kursi</span>
                    <strong>{{ $remainingSeats }}</strong>
                </div>
            </div>

            <div class="capacity-progress">
                <div class="capacity-progress-head">
                    <span>Kapasitas Terpakai</span>
                    <strong>{{ $occupancy }}%</strong>
                </div>
                <progress max="100" value="{{ $occupancy }}">{{ $occupancy }}%</progress>
            </div>
        </section>
    </div>

    {{-- DAFTAR KELOMPOK UJIAN --}}
    <section class="room-card room-panel">
        <div class="panel-heading">
            <h2 class="panel-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 17h7"/>
                </svg>
                Kelompok Ujian di Ruangan Ini
            </h2>

            <span style="font-size:11px;color:#71809b;">
                {{ $groups->count() }} kelompok
            </span>
        </div>

        <div class="group-list">
            @forelse($groups as $index => $group)
                @php
                    $color = $groupColors[$index % count($groupColors)];
                    $groupStudents = collect(data_get($group, 'students', []));
                    $schedule = data_get($group, 'schedule');
                    $scheduleId = data_get($schedule, 'id');

                    $className = data_get($group, 'class_name', data_get($group, 'class_room.name', '-'));
                    $subjectName = data_get($group, 'subject.name', data_get($group, 'subject', '-'));
                    $examName = data_get($group, 'exam_name', '-');
                    $startTime = data_get($group, 'start_time', data_get($schedule, 'start_time'));
                    $endTime = data_get($group, 'end_time', data_get($schedule, 'end_time'));
                    $monitoringStatus = data_get($group, 'monitoring_status', 'Belum dimulai');
                @endphp

                <div class="group-card {{ $color }}">
                    <div class="group-time">
                        {{ $startTime ? substr((string) $startTime, 0, 5) : '--:--' }}
                        –
                        {{ $endTime ? substr((string) $endTime, 0, 5) : '--:--' }}
                        <small>{{ $statusLabel($monitoringStatus) }}</small>
                    </div>

                    <div>
                        <div class="group-subject">{{ $subjectName }}</div>
                        <div class="group-meta">
                            {{ $className }}
                            @if($examName && $examName !== '-')
                                · {{ $examName }}
                            @endif
                        </div>
                    </div>

                    <div class="group-count">
                        {{ $groupStudents->count() }}
                        <small>siswa</small>
                    </div>

                    @if(data_get($group, 'is_linked') && $scheduleId)
                        <a href="{{ route('pengawas.monitoring.show', $scheduleId) }}" class="room-button room-button-outline">
                            Pantau Ujian
                        </a>
                    @else
                        <span class="room-button room-button-outline" style="opacity:.55;cursor:default;">
                            Belum Terhubung
                        </span>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    Tidak ada jadwal atau kelompok ujian untuk ruangan ini pada tanggal yang dipilih.
                    <br>
                    Daftar anggota permanen tetap tersedia di bawah.
                </div>
            @endforelse
        </div>
    </section>

    {{-- DAFTAR ANGGOTA PERMANEN --}}
    <section class="room-card room-panel room-roster">
        <div class="panel-heading">
            <h2 class="panel-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM20 8v6M23 11h-6"/>
                </svg>
                Daftar Seluruh Siswa di {{ $roomName }}
            </h2>

            <span style="font-size:11px;color:#71809b;">
                {{ count($roster) }} anggota permanen
            </span>
        </div>

        <div class="roster-tools">
            <div class="roster-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>
                <input
                    type="text"
                    id="roomStudentSearch"
                    placeholder="Cari nama siswa, NIPD, kelas, atau mata pelajaran..."
                >
            </div>
        </div>

        <div class="table-wrap">
            <table class="roster-table" id="roomStudentTable">
                <thead>
                    <tr>
                        <th style="width:45px;">No.</th>
                        <th>Nama Siswa</th>
                        <th>NIPD</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Waktu Ujian</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roster as $index => $item)
                        @php
                            $student = $item['student'];
                            $group = $item['group'];
                            $monitoringStudent = $item['monitoring'];
                            $color = $item['color'];

                            // Data identitas dari tabel students dan relasi users.
                            $studentName = data_get($student, 'full_name')
                                ?? data_get($student, 'user.name')
                                ?? data_get($student, 'student_name')
                                ?? data_get($student, 'name')
                                ?? '-';

                            $studentNipd = data_get($student, 'nipd')
                                ?? data_get($student, 'user.username')
                                ?? '-';

                            $studentClass = data_get($student, 'class_name')
                                ?? data_get($monitoringStudent, 'student_class')
                                ?? data_get($group, 'class_name')
                                ?? data_get($group, 'class_room.name')
                                ?? '-';

                            // Data ujian hanya tersedia jika siswa sudah masuk
                            // ke penempatan jadwal ujian.
                            $subjectName = data_get($group, 'subject.name')
                                ?? data_get($group, 'subject')
                                ?? '-';

                            $startTime = data_get($group, 'start_time')
                                ?? data_get($group, 'schedule.start_time');

                            $endTime = data_get($group, 'end_time')
                                ?? data_get($group, 'schedule.end_time');

                            $studentStatus = data_get($monitoringStudent, 'monitoring_status')
                                ?? data_get($monitoringStudent, 'status')
                                ?? 'not_started';

                            $hasExamAssignment = $monitoringStudent !== null;
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td style="font-weight:700;color:#263d62;">
                                {{ $studentName }}
                            </td>

                            <td>{{ $studentNipd }}</td>

                            <td>
                                <span class="class-pill {{ $color }}">
                                    {{ $studentClass }}
                                </span>
                            </td>

                            <td>{{ $subjectName }}</td>

                            <td>
                                @if($hasExamAssignment && ($startTime || $endTime))
                                    {{ $startTime ? substr((string) $startTime, 0, 5) : '--:--' }}
                                    –
                                    {{ $endTime ? substr((string) $endTime, 0, 5) : '--:--' }}
                                @else
                                    <span style="color:#9aa6b8;">Belum ada jadwal</span>
                                @endif
                            </td>

                            <td>
                                @if($hasExamAssignment)
                                    <span class="student-status {{ $statusClass($studentStatus) }}">
                                        {{ $statusLabel($studentStatus) }}
                                    </span>
                                @else
                                    <span class="student-status not-started">
                                        Belum Ada Ujian
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    Belum ada anggota permanen yang terdaftar di ruangan ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- AKTIVITAS DAN STATUS --}}
    <div class="room-bottom-grid">
        <section class="room-card room-panel">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 8v4l3 2M21 12a9 9 0 1 1-2.64-6.36"/>
                        <path d="M21 3v6h-6"/>
                    </svg>
                    Aktivitas Terbaru
                </h2>
            </div>

            <div class="activity-list">
                @forelse($activities->take(6) as $activity)
                    <div class="activity-item">
                        <span class="activity-dot"></span>
                        <div>
                            <strong>
                                {{ data_get($activity, 'actor_name', data_get($activity, 'description', 'Aktivitas ujian')) }}
                            </strong>

                            <span>
                                {{ data_get($activity, 'description', data_get($activity, 'event', 'Aktivitas tercatat')) }}
                            </span>

                            @if(data_get($activity, 'created_at'))
                                <div style="margin-top:4px;color:#9aa6b8;">
                                    {{ Carbon::parse(data_get($activity, 'created_at'))->format('H:i:s') }}
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        Belum ada aktivitas tercatat untuk tanggal ini.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="room-card room-panel">
            <div class="panel-heading">
                <h2 class="panel-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M8 2v4M16 2v4M3 10h18"/>
                    </svg>
                    Status Pelaksanaan
                </h2>
            </div>

            <div class="summary-total" style="margin-top:0;">
                <div class="summary-number">
                    <span>Belum Mulai</span>
                    <strong>{{ data_get($summary, 'not_started', 0) }}</strong>
                </div>

                <div class="summary-number">
                    <span>Sedang Mengerjakan</span>
                    <strong style="color:#07945b;">{{ data_get($summary, 'in_progress', 0) }}</strong>
                </div>

                <div class="summary-number">
                    <span>Selesai</span>
                    <strong style="color:#1769e8;">{{ data_get($summary, 'finished', 0) }}</strong>
                </div>

                <div class="summary-number">
                    <span>Terkunci</span>
                    <strong style="color:#d34a4a;">{{ data_get($summary, 'locked', 0) }}</strong>
                </div>
            </div>

            <div style="margin-top:18px;padding:13px;border-radius:10px;background:#eff5ff;color:#47618a;font-size:11px;line-height:1.7;">
                <strong style="color:#1769e8;">Informasi</strong><br>
                Jumlah anggota dan kapasitas ruangan dihitung dari data keanggotaan permanen. Status pengerjaan, kelompok ujian, dan aktivitas mengikuti data monitoring sesi ujian pada tanggal yang dipilih.
            </div>
        </section>
    </div>

    <div class="room-footer-actions">
        <a href="{{ route('pengawas.rooms.index') }}" class="room-button room-button-outline">
            Kembali ke Daftar Ruang
        </a>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('roomStudentSearch');
    const table = document.getElementById('roomStudentTable');

    if (!searchInput || !table) {
        return;
    }

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
});
</script>
@endsection
