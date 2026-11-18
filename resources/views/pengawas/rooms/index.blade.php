
@extends('pengawas.layouts.app')

@section('title', 'Ruang Ujian')
@section('page-title', 'Ruang Ujian')

@section('content')
@php
    use Carbon\Carbon;

    $selectedDate = request(
        'date',
        $selectedDate ?? now('Asia/Jakarta')->toDateString()
    );

    $allSchedules = collect($schedules ?? []);
    $manualSchedules = collect($manualSchedules ?? []);
    $rooms = collect($rooms ?? []);
    $availableExams = collect($availableExams ?? []);

    /*
    |--------------------------------------------------------------------------
    | FILTER JADWAL IMPOR HARIAN
    |--------------------------------------------------------------------------
    */

    $dailySchedules = $allSchedules
        ->filter(function ($item) use ($selectedDate) {
            return $item->exam_date &&
                Carbon::parse($item->exam_date)->toDateString() === $selectedDate;
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | FILTER JADWAL MANUAL GURU HARIAN
    |--------------------------------------------------------------------------
    | Tetap digunakan untuk statistik dan kartu ruangan.
    */

    $dailyManualSchedules = $manualSchedules
        ->filter(function ($item) use ($selectedDate) {
            return $item->exam_date &&
                Carbon::parse($item->exam_date)->toDateString() === $selectedDate;
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | SELURUH JADWAL MANUAL GURU
    |--------------------------------------------------------------------------
    | Tidak dibatasi tanggal agar jadwal yang sudah lewat tetap terlihat.
    */

    $visibleManualSchedules = $manualSchedules
        ->sortBy(function ($item) {
            return Carbon::parse($item->exam_date)->format('Y-m-d')
                . ' '
                . $item->start_time;
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | JADWAL IMPOR TANPA PAKET UJIAN VALID
    |--------------------------------------------------------------------------
    */

    $unlinkedSchedules = $dailySchedules
        ->filter(function ($item) {
            return !$item->examSchedule ||
                !$item->examSchedule->exam;
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | JADWAL IMPOR SUDAH TERHUBUNG TETAPI BELUM DISINKRONKAN
    |--------------------------------------------------------------------------
    */

    $unsynchronizedSchedules = $dailySchedules
        ->filter(function ($item) {
            return $item->examSchedule &&
                $item->examSchedule->exam &&
                $item->examSchedule->roomAssignments->isEmpty();
        })
        ->values();

    $pendingSchedules = $unlinkedSchedules
        ->merge($unsynchronizedSchedules)
        ->unique('id')
        ->values();

    /*
    |--------------------------------------------------------------------------
    | STATISTIK JADWAL IMPOR DAN MANUAL
    |--------------------------------------------------------------------------
    */

    $manualOngoingCount = $dailyManualSchedules
        ->where('status', 'ongoing')
        ->count();

    $manualFinishedCount = $dailyManualSchedules
        ->filter(function ($item) {
            return in_array(
                strtolower($item->status ?? ''),
                ['finished', 'completed'],
                true
            );
        })
        ->count();

    $ongoingCount = $dailySchedules
        ->filter(function ($item) {
            return strtolower($item->examSchedule?->status ?? '') === 'ongoing';
        })
        ->count() + $manualOngoingCount;

    $finishedCount = $dailySchedules
        ->filter(function ($item) {
            return in_array(
                strtolower($item->examSchedule?->status ?? ''),
                ['finished', 'completed'],
                true
            );
        })
        ->count() + $manualFinishedCount;

    $activeRooms = $rooms
        ->where('is_active', true)
        ->count();

    $totalAssignedStudents = $dailySchedules
        ->filter(fn ($item) => $item->examSchedule)
        ->flatMap(function ($item) {
            return $item->examSchedule->roomAssignments
                ->pluck('student_id');
        })
        ->merge(
            $dailyManualSchedules->flatMap(function ($item) {
                return $item->roomAssignments->pluck('student_id');
            })
        )
        ->unique()
        ->count();

    $manualUnsynchronizedCount = $dailyManualSchedules
        ->filter(function ($item) {
            return $item->roomAssignments->isEmpty();
        })
        ->count();

    $totalPendingCount =
        $unlinkedSchedules->count()
        + $unsynchronizedSchedules->count()
        + $manualUnsynchronizedCount;

    $formatTime = fn ($time) => substr((string) $time, 0, 5);

    $dayLabel = Carbon::parse($selectedDate)
        ->locale('id')
        ->translatedFormat('l, d F Y');
@endphp

<style>
    .sip-room-page {
        --room-primary: #2457a6;
        --room-primary-dark: #173c78;
        --room-ink: #18263d;
        --room-muted: #8190a5;
        --room-line: #e8edf4;
        --room-surface: #ffffff;
        --room-bg: #f5f7fb;
        display: flex;
        flex-direction: column;
        gap: 23px;
        color: var(--room-ink);
        min-width: 0;
    }

    .sip-room-page * {
        box-sizing: border-box;
    }

    /* Header */

    .sip-room-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 29px;
        border-radius: 19px;
        color: #fff;
        background:
            radial-gradient(circle at 90% 10%, #ffffff1c 0, transparent 25%),
            linear-gradient(115deg, #142d55 0%, #1d477f 54%, #286bb3 100%);
        box-shadow: 0 10px 30px #183d741b;
    }

    .sip-room-hero::before,
    .sip-room-hero::after {
        content: "";
        position: absolute;
        border: 1px solid #ffffff15;
        border-radius: 50%;
        pointer-events: none;
    }

    .sip-room-hero::before {
        width: 270px;
        height: 270px;
        right: -80px;
        top: -155px;
    }

    .sip-room-hero::after {
        width: 190px;
        height: 190px;
        right: 35px;
        bottom: -145px;
    }

    .sip-room-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        flex-wrap: wrap;
    }

    .sip-room-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #c6d9f5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .sip-room-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #69ddb0;
        box-shadow: 0 0 0 4px #69ddb01b;
    }

    .sip-room-hero h1 {
        margin: 0;
        color: #fff;
        font-size: 25px;
        font-weight: 850;
        letter-spacing: -.7px;
    }

    .sip-room-hero p {
        max-width: 550px;
        margin: 8px 0 0;
        color: #d3e0f1;
        font-size: 12px;
        line-height: 1.8;
    }

    .sip-room-date-card {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 210px;
        padding: 13px 15px;
        border: 1px solid #ffffff2c;
        border-radius: 12px;
        background: #ffffff12;
        backdrop-filter: blur(8px);
    }

    .sip-room-date-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #ffffff1c;
        font-size: 18px;
    }

    .sip-room-date-card small {
        display: block;
        margin-bottom: 4px;
        color: #bfd2eb;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .sip-room-date-card strong {
        display: block;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
    }

    /* Alerts */

    .sip-room-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-size: 12px;
        line-height: 1.6;
    }

    .sip-room-alert.success {
        color: #176b45;
        background: #edfaf3;
        border-color: #d4f1df;
    }

    .sip-room-alert.error {
        color: #a52d36;
        background: #fff1f1;
        border-color: #f7dada;
    }

    /* Statistics */

    .sip-room-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .sip-room-stat {
        position: relative;
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 17px;
        overflow: hidden;
        border: 1px solid var(--room-line);
        border-radius: 14px;
        background: var(--room-surface);
        box-shadow: 0 3px 12px #192c4705;
        transition: transform .2s, box-shadow .2s;
    }

    .sip-room-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px #192c470c;
    }

    .sip-room-stat-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 19px;
    }

    .sip-room-stat-icon.blue {
        color: #2864b4;
        background: #edf4ff;
    }

    .sip-room-stat-icon.green {
        color: #16865b;
        background: #eaf8f1;
    }

    .sip-room-stat-icon.orange {
        color: #c17b25;
        background: #fff5e8;
    }

    .sip-room-stat-icon.purple {
        color: #7654bd;
        background: #f3efff;
    }

    .sip-room-stat-value {
        color: var(--room-ink);
        font-size: 24px;
        font-weight: 850;
        line-height: 1.1;
        letter-spacing: -.8px;
    }

    .sip-room-stat-label {
        margin-top: 5px;
        color: var(--room-muted);
        font-size: 10px;
        font-weight: 650;
        line-height: 1.4;
    }

    /* Section heading */

    .sip-room-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .sip-room-section-title {
        margin: 0;
        color: var(--room-ink);
        font-size: 18px;
        font-weight: 850;
        letter-spacing: -.35px;
    }

    .sip-room-section-description {
        margin: 5px 0 0;
        color: var(--room-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .sip-room-date-filter {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 5px;
        border: 1px solid var(--room-line);
        border-radius: 10px;
        background: #fff;
    }

    .sip-room-date-filter input {
        min-width: 145px;
        padding: 7px 8px;
        border: 0;
        outline: none;
        background: transparent;
        color: #34445c;
        font: inherit;
        font-size: 11px;
    }

    .sip-room-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        min-height: 34px;
        padding: 8px 12px;
        border: 1px solid transparent;
        border-radius: 8px;
        text-decoration: none !important;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
        transition: background .18s, border-color .18s, transform .18s;
    }

    .sip-room-btn:hover {
        transform: translateY(-1px);
    }

    .sip-room-btn.primary {
        color: #fff !important;
        background: var(--room-primary);
    }

    .sip-room-btn.primary:hover {
        background: var(--room-primary-dark);
    }

    .sip-room-btn.soft {
        color: #285ba1 !important;
        background: #edf4ff;
        border-color: #e1ebfa;
    }

    .sip-room-btn.neutral {
        color: #526177 !important;
        background: #f4f6f9;
        border-color: #e9edf3;
    }

    .sip-room-btn.danger {
        color: #b43d48 !important;
        background: #fff0f0;
        border-color: #f9dddd;
    }

    .sip-room-btn:disabled {
        opacity: .45;
        cursor: not-allowed;
        transform: none;
    }

    /* Room cards */

    .sip-room-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .sip-room-card {
        min-width: 0;
        padding: 18px;
        border: 1px solid var(--room-line);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 16px #192c4706;
        transition: box-shadow .2s, transform .2s;
    }

    .sip-room-card:hover {
        box-shadow: 0 10px 25px #192c470d;
    }

    .sip-room-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .sip-room-identity {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .sip-room-building-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border: 1px solid #e5edfa;
        border-radius: 12px;
        background: linear-gradient(145deg, #f2f7ff, #eaf1fc);
        color: #2c61a7;
        font-size: 20px;
    }

    .sip-room-name {
        margin: 0;
        color: #1d2c43;
        font-size: 16px;
        font-weight: 850;
        letter-spacing: -.3px;
        overflow-wrap: anywhere;
    }

    .sip-room-location {
        margin-top: 5px;
        color: #8996a8;
        font-size: 10px;
        line-height: 1.5;
    }

    .sip-room-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        padding: 6px 9px;
        border-radius: 20px;
        color: #168354;
        background: #eaf8f1;
        font-size: 9px;
        font-weight: 850;
        white-space: nowrap;
    }

    .sip-room-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .sip-room-status.off {
        color: #a34c53;
        background: #fff0f0;
    }

    /* Capacity */

    .sip-room-capacity {
        margin-top: 17px;
        padding: 15px;
        border: 1px solid #e9eef6;
        border-radius: 12px;
        background: #f9fbfe;
    }

    .sip-room-capacity-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
    }

    .sip-room-capacity-value {
        color: #234c83;
        font-size: 27px;
        font-weight: 900;
        line-height: 1;
        letter-spacing: -1px;
    }

    .sip-room-capacity-value small {
        color: #95a1b2;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0;
    }

    .sip-room-capacity-label {
        margin-top: 6px;
        color: #8794a6;
        font-size: 9px;
    }

    .sip-room-capacity-remaining {
        text-align: right;
    }

    .sip-room-capacity-remaining strong {
        display: block;
        color: #18875b;
        font-size: 18px;
        font-weight: 900;
        line-height: 1.1;
    }

    .sip-room-capacity-remaining span {
        display: block;
        margin-top: 4px;
        color: #8794a6;
        font-size: 9px;
    }

    .sip-room-progress {
        height: 8px;
        margin-top: 14px;
        overflow: hidden;
        border-radius: 20px;
        background: #e8edf4;
    }

    .sip-room-progress-fill {
        width: 0;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #2e75c8, #4c9be1);
        transition: width .3s ease;
    }

    .sip-room-progress-fill.warning {
        background: linear-gradient(90deg, #e49b32, #f2bd61);
    }

    .sip-room-progress-fill.full {
        background: linear-gradient(90deg, #d64d58, #ed777e);
    }

    .sip-room-capacity-meta {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin-top: 8px;
        color: #8996a8;
        font-size: 9px;
    }

    /* Group list */

    .sip-room-groups-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin: 19px 0 10px;
    }

    .sip-room-groups-heading strong {
        color: #43536b;
        font-size: 11px;
        font-weight: 850;
    }

    .sip-room-count {
        padding: 5px 8px;
        border-radius: 7px;
        color: #506b93;
        background: #eef3fa;
        font-size: 9px;
        font-weight: 800;
    }

    .sip-room-slot-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .sip-room-slot {
        overflow: hidden;
        border: 1px solid #e8edf4;
        border-radius: 11px;
        background: #fff;
    }

    .sip-room-slot-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-bottom: 1px solid #edf1f6;
        background: #f8fafd;
    }

    .sip-room-slot-time {
        color: #3c4d65;
        font-size: 10px;
        font-weight: 850;
    }

    .sip-room-slot-total {
        padding: 5px 8px;
        border-radius: 7px;
        color: #3769a7;
        background: #eaf2fd;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .sip-room-slot-body {
        padding: 3px 12px;
    }

    .sip-room-group-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #f0f3f7;
    }

    .sip-room-group-row:last-child {
        border-bottom: 0;
    }

    .sip-room-group-main {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        min-width: 0;
    }

    .sip-room-group-marker {
        width: 4px;
        min-height: 35px;
        flex-shrink: 0;
        border-radius: 8px;
        background: #3978d4;
    }

    .sip-room-group-marker.color-1 { background: #8b65c8; }
    .sip-room-group-marker.color-2 { background: #159b79; }
    .sip-room-group-marker.color-3 { background: #d48a35; }
    .sip-room-group-marker.color-4 { background: #d15e78; }
    .sip-room-group-marker.color-5 { background: #488d9d; }

    .sip-room-group-title {
        margin: 0;
        color: #293b54;
        font-size: 11px;
        font-weight: 850;
        overflow-wrap: anywhere;
    }

    .sip-room-group-package {
        margin-top: 4px;
        color: #8996a8;
        font-size: 9px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .sip-room-group-status {
        display: inline-flex;
        margin-top: 6px;
        padding: 4px 7px;
        border-radius: 20px;
        color: #68788e;
        background: #f0f3f7;
        font-size: 8px;
        font-weight: 850;
    }

    .sip-room-group-status.ongoing {
        color: #168354;
        background: #eaf8f1;
    }

    .sip-room-group-status.finished {
        color: #52647b;
        background: #edf1f5;
    }

    .sip-room-group-status.cancelled {
        color: #b43d48;
        background: #fff0f0;
    }

    .sip-room-group-count {
        flex-shrink: 0;
        text-align: right;
    }

    .sip-room-group-count strong {
        display: block;
        color: #244d83;
        font-size: 17px;
        font-weight: 900;
        line-height: 1.1;
    }

    .sip-room-group-count span {
        color: #95a1b2;
        font-size: 8px;
    }

    .sip-room-slot-actions {
        display: flex;
        gap: 7px;
        padding: 0 12px 10px;
    }

    .sip-room-slot-actions .sip-room-btn {
        flex: 1;
    }

    .sip-room-empty {
        padding: 22px 13px;
        border: 1px dashed #dce4ef;
        border-radius: 11px;
        color: #8b99ab;
        background: #fbfcfe;
        font-size: 10px;
        line-height: 1.7;
        text-align: center;
    }

    .sip-room-empty-icon {
        display: block;
        margin-bottom: 7px;
        font-size: 24px;
    }

    /* Add group */

    .sip-room-add-group {
        margin-top: 15px;
        padding: 14px;
        border: 1px solid #e2eafb;
        border-radius: 12px;
        background: #f7faff;
    }

    .sip-room-add-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 9px;
        margin-bottom: 12px;
    }

    .sip-room-add-head strong {
        color: #28568f;
        font-size: 11px;
        font-weight: 850;
    }

    .sip-room-add-head span {
        color: #8a9ab0;
        font-size: 9px;
    }

    .sip-room-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 10px;
    }

    .sip-room-field label {
        color: #596a82;
        font-size: 9px;
        font-weight: 850;
    }

    .sip-room-field select {
        width: 100%;
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid #dfe7f1;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #34445c;
        font-size: 10px;
    }

    .sip-room-field select:focus {
        border-color: #7da4d6;
        box-shadow: 0 0 0 3px #3978d414;
    }

    .sip-room-hint {
        margin: 2px 0 10px;
        color: #8291a6;
        font-size: 9px;
        line-height: 1.6;
    }

    .sip-room-add-group > .sip-room-btn,
    .sip-room-add-group form > .sip-room-btn {
        width: 100%;
    }

    /* Footer actions */

    .sip-room-footer {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 15px;
        padding-top: 13px;
        border-top: 1px solid #edf1f6;
    }

    .sip-room-footer form {
        display: flex;
        flex: 1;
        min-width: 0;
        margin: 0;
    }

    .sip-room-footer .sip-room-btn {
        flex: 1;
    }

    /* Unassigned */

    .sip-room-unassigned {
        padding: 19px;
        border: 1px solid #f0e2c5;
        border-radius: 15px;
        background: #fffdf8;
    }

    .sip-room-unassigned-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .sip-room-unassigned h3 {
        margin: 0;
        color: #7d5520;
        font-size: 14px;
        font-weight: 850;
    }

    .sip-room-unassigned-description {
        margin: 5px 0 0;
        color: #9a8057;
        font-size: 10px;
        line-height: 1.7;
    }

    .sip-room-unassigned-count {
        flex-shrink: 0;
        padding: 6px 9px;
        border-radius: 8px;
        color: #9a641d;
        background: #fff1d8;
        font-size: 10px;
        font-weight: 850;
    }

    .sip-room-unassigned-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 9px;
    }

    .sip-room-unassigned-item {
        min-width: 0;
        padding: 12px;
        border: 1px solid #f0e7d6;
        border-radius: 10px;
        background: #fff;
    }

    .sip-room-unassigned-item strong {
        display: block;
        color: #46566b;
        font-size: 10px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .sip-room-unassigned-item small {
        display: block;
        margin-top: 6px;
        color: #929daf;
        font-size: 9px;
        line-height: 1.6;
    }

    /* Management */

    .sip-room-management {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        padding: 17px 19px;
        border: 1px solid var(--room-line);
        border-radius: 14px;
        background: #fff;
    }

    .sip-room-management h3 {
        margin: 0;
        color: #293a52;
        font-size: 13px;
        font-weight: 850;
    }

    .sip-room-management p {
        margin: 5px 0 0;
        color: #8b98a9;
        font-size: 10px;
        line-height: 1.6;
    }

    .sip-room-empty-state {
        grid-column: 1 / -1;
        padding: 42px 20px;
        border: 1px dashed #d8e1ed;
        border-radius: 15px;
        background: #fff;
        text-align: center;
    }

    .sip-room-empty-state-icon {
        margin-bottom: 12px;
        color: #7692b8;
        font-size: 34px;
    }

    .sip-room-empty-state h3 {
        margin: 0 0 6px;
        color: #34445c;
        font-size: 14px;
        font-weight: 850;
    }

    .sip-room-empty-state p {
        margin: 0;
        color: #8b98a9;
        font-size: 10px;
        line-height: 1.7;
    }

    /* =========================================================
       JADWAL MANUAL GURU
    ========================================================= */

    .sip-manual-section {
        overflow: hidden;
        border: 1px solid #dce8f7;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 4px 16px #192c4706;
    }

    .sip-manual-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 19px 20px;
        border-bottom: 1px solid #eaf0f7;
        background: linear-gradient(110deg, #f6f9ff, #fff);
    }

    .sip-manual-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .sip-manual-heading-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 12px;
        color: #2457a6;
        background: #eaf2ff;
        font-size: 19px;
    }

    .sip-manual-heading h3 {
        margin: 0;
        color: #203653;
        font-size: 14px;
        font-weight: 850;
    }

    .sip-manual-heading p {
        margin: 5px 0 0;
        color: #8190a5;
        font-size: 10px;
        line-height: 1.6;
    }

    .sip-manual-total {
        flex-shrink: 0;
        padding: 7px 10px;
        border: 1px solid #dce8f7;
        border-radius: 8px;
        color: #285ba1;
        background: #fff;
        font-size: 10px;
        font-weight: 850;
    }

    .sip-manual-list {
        padding: 0 20px;
    }

    .sip-manual-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 17px 0;
        border-bottom: 1px solid #edf1f6;
    }

    .sip-manual-item:last-child {
        border-bottom: 0;
    }

    .sip-manual-main {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
    }

    .sip-manual-item-icon {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 11px;
        color: #2864b4;
        background: #edf4ff;
        font-size: 17px;
    }

    .sip-manual-info {
        min-width: 0;
    }

    .sip-manual-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .sip-manual-title {
        color: #243750;
        font-size: 12px;
        font-weight: 850;
        overflow-wrap: anywhere;
    }

    .sip-manual-badge {
        display: inline-flex;
        padding: 4px 7px;
        border-radius: 20px;
        color: #2563a8;
        background: #edf4ff;
        font-size: 8px;
        font-weight: 850;
    }

    .sip-manual-badge.ongoing {
        color: #168354;
        background: #eaf8f1;
    }

    .sip-manual-badge.finished {
        color: #52647b;
        background: #edf1f5;
    }

    .sip-manual-badge.cancelled {
        color: #b43d48;
        background: #fff0f0;
    }

    .sip-manual-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 14px;
        margin-top: 9px;
        color: #8290a3;
        font-size: 9px;
    }

    .sip-manual-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .sip-manual-meta i {
        color: #5480b8;
    }

    .sip-manual-assignment {
        margin-top: 9px;
        color: #168354;
        font-size: 9px;
        font-weight: 800;
    }

    .sip-manual-assignment.pending {
        color: #b77927;
    }

    .sip-manual-action {
        flex-shrink: 0;
    }

    .sip-manual-action form {
        margin: 0;
    }

    .sip-manual-sync-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 36px;
        padding: 9px 13px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        background: #2457a6;
        font-size: 9px;
        font-weight: 850;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .sip-manual-sync-btn:hover {
        background: #173c78;
        transform: translateY(-1px);
    }

    .sip-manual-sync-btn:disabled {
        opacity: .5;
        cursor: not-allowed;
        transform: none;
    }

    .sip-manual-locked {
        color: #8996a8;
        font-size: 9px;
        font-weight: 750;
    }

    .sip-manual-empty {
        padding: 30px 15px;
        text-align: center;
        color: #8996a8;
        font-size: 10px;
        line-height: 1.7;
    }

    .sip-manual-empty-icon {
        display: block;
        margin-bottom: 8px;
        color: #9aabc1;
        font-size: 27px;
    }

    /* Responsive */

    @media (max-width: 1100px) {
        .sip-room-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .sip-room-grid {
            grid-template-columns: 1fr;
        }

        .sip-room-unassigned-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .sip-manual-item {
            align-items: flex-start;
            flex-direction: column;
        }

        .sip-manual-action,
        .sip-manual-action form,
        .sip-manual-sync-btn {
            width: 100%;
        }
    }

    @media (max-width: 650px) {
        .sip-room-page {
            gap: 17px;
        }

        .sip-room-hero {
            padding: 21px;
            border-radius: 15px;
        }

        .sip-room-hero h1 {
            font-size: 21px;
        }

        .sip-room-date-card {
            width: 100%;
        }

        .sip-room-stats {
            gap: 8px;
        }

        .sip-room-stat {
            gap: 9px;
            padding: 12px 10px;
        }

        .sip-room-stat-icon {
            width: 35px;
            height: 35px;
            font-size: 15px;
        }

        .sip-room-stat-value {
            font-size: 20px;
        }

        .sip-room-stat-label {
            font-size: 9px;
        }

        .sip-room-section-heading {
            align-items: stretch;
        }

        .sip-room-date-filter {
            width: 100%;
        }

        .sip-room-date-filter input {
            flex: 1;
            min-width: 0;
        }

        .sip-room-card {
            padding: 13px;
        }

        .sip-room-name {
            font-size: 14px;
        }

        .sip-room-status {
            padding: 5px 7px;
            font-size: 8px;
        }

        .sip-room-capacity {
            padding: 13px;
        }

        .sip-room-unassigned-grid {
            grid-template-columns: 1fr;
        }

        .sip-room-management {
            align-items: stretch;
        }

        .sip-room-management .sip-room-btn {
            width: 100%;
        }

        .sip-room-footer {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .sip-room-footer form {
            grid-column: 1 / -1;
        }

        .sip-manual-header {
            align-items: flex-start;
            padding: 15px;
        }

        .sip-manual-list {
            padding: 0 14px;
        }

        .sip-manual-meta {
            flex-direction: column;
            gap: 7px;
        }
    }

    @media (max-width: 380px) {
        .sip-room-stat {
            align-items: flex-start;
            flex-direction: column;
        }

        .sip-room-card-top {
            flex-wrap: wrap;
        }

        .sip-room-group-count strong {
            font-size: 15px;
        }

        .sip-room-slot-head {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="sip-room-page">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="sip-room-alert success">
            <span>✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="sip-room-alert error">
            <span>!</span>
            <div>
                <strong>Pengaturan belum berhasil disimpan.</strong>
                <ul style="margin:6px 0 0 17px;padding:0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Hero --}}
    <section class="sip-room-hero">
        <div class="sip-room-hero-content">
            <div>
                <div class="sip-room-eyebrow">
                    <span class="sip-room-eyebrow-dot"></span>
                    SIPENA · PANEL PENGAWAS
                </div>

                <h1>Pusat Pengawasan Ujian</h1>

                <p>
                    Kelola ruang fisik, pantau pembagian peserta berdasarkan
                    ruangan permanen, serta awasi kapasitas dan aktivitas ujian
                    dalam satu halaman.
                </p>
            </div>

            <div class="sip-room-date-card">
                <div class="sip-room-date-icon">▦</div>
                <div>
                    <small>Tanggal operasional</small>
                    <strong>{{ $dayLabel }}</strong>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="sip-room-stats">

        <div class="sip-room-stat">
            <div class="sip-room-stat-icon blue">🏫</div>
            <div>
                <div class="sip-room-stat-value">{{ $rooms->count() }}</div>
                <div class="sip-room-stat-label">Total Ruang Fisik</div>
            </div>
        </div>

        <div class="sip-room-stat">
            <div class="sip-room-stat-icon green">▶</div>
            <div>
                <div class="sip-room-stat-value">{{ $ongoingCount }}</div>
                <div class="sip-room-stat-label">Ujian Berlangsung</div>
            </div>
        </div>

        <div class="sip-room-stat">
            <div class="sip-room-stat-icon orange">◷</div>
            <div>
                <div class="sip-room-stat-value">{{ $totalPendingCount }}</div>
                <div class="sip-room-stat-label">Jadwal Belum Sinkron</div>
            </div>
        </div>

        <div class="sip-room-stat">
            <div class="sip-room-stat-icon purple">✓</div>
            <div>
                <div class="sip-room-stat-value">{{ $finishedCount }}</div>
                <div class="sip-room-stat-label">Ujian Selesai</div>
            </div>
        </div>

    </section>

    {{-- Judul dan filter --}}
    <section class="sip-room-section-heading">
        <div>
            <h2 class="sip-room-section-title">Daftar Ruang Ujian</h2>

            <p class="sip-room-section-description">
                Pantau jadwal ujian dan peserta berdasarkan ruangan permanen
                yang telah ditentukan.
            </p>
        </div>

        <form
            action="{{ route('pengawas.rooms.index') }}"
            method="GET"
            class="sip-room-date-filter">

            <input
                type="date"
                name="date"
                value="{{ $selectedDate }}"
                required>

            <button class="sip-room-btn primary" type="submit">
                Tampilkan
            </button>
        </form>
    </section>

    {{-- Daftar ruangan --}}
    <section class="sip-room-grid">

        @forelse($rooms as $room)

            @php
                /*
                |--------------------------------------------------------------------------
                | JADWAL IMPOR YANG MEMILIKI PESERTA DI RUANGAN INI
                |--------------------------------------------------------------------------
                */

                $importedRoomSchedules = $dailySchedules
                    ->filter(function ($item) use ($room) {
                        $execution = $item->examSchedule;

                        if (!$execution) {
                            return false;
                        }

                        return $execution->roomAssignments
                            ->contains(function ($assignment) use ($room) {
                                return (int) $assignment->exam_room_id ===
                                    (int) $room->id;
                            });
                    })
                    ->values();

                /*
                |--------------------------------------------------------------------------
                | JADWAL MANUAL GURU YANG MEMILIKI PESERTA DI RUANGAN INI
                |--------------------------------------------------------------------------
                */

                $manualRoomSchedules = $dailyManualSchedules
                    ->filter(function ($item) use ($room) {
                        return $item->roomAssignments
                            ->contains(function ($assignment) use ($room) {
                                return (int) $assignment->exam_room_id ===
                                    (int) $room->id;
                            });
                    })
                    ->map(function ($item) {
                        return (object) [
                            'id' => $item->id,
                            'exam_date' => $item->exam_date,
                            'start_time' => $item->start_time,
                            'end_time' => $item->end_time,
                            'examSchedule' => $item,
                            'subject' => $item->exam?->subject,
                            'classRoom' => $item->classRoom,
                            'source' => 'Jadwal Guru',
                        ];
                    })
                    ->values();

                /*
                |--------------------------------------------------------------------------
                | GABUNGKAN JADWAL IMPOR DAN MANUAL
                |--------------------------------------------------------------------------
                */

                $roomSchedules = $importedRoomSchedules
                    ->merge($manualRoomSchedules)
                    ->sortBy('start_time')
                    ->values();

                /*
                |--------------------------------------------------------------------------
                | KELOMPOK WAKTU
                |--------------------------------------------------------------------------
                */

                $timeSlots = $roomSchedules->groupBy(function ($item) use ($formatTime) {
                    return $formatTime($item->start_time) . '|' .
                        $formatTime($item->end_time);
                });

                $slotData = collect();

                foreach ($timeSlots as $slotKey => $slotItems) {

                    $slotAssignments = collect();

                    foreach ($slotItems as $slotItem) {
                        if (!$slotItem->examSchedule) {
                            continue;
                        }

                        $roomAssignments = $slotItem->examSchedule
                            ->roomAssignments
                            ->where('exam_room_id', $room->id);

                        $slotAssignments = $slotAssignments->merge(
                            $roomAssignments
                        );
                    }

                    $slotAssignments = $slotAssignments
                        ->unique('student_id')
                        ->values();

                    $slotData->push([
                        'key' => $slotKey,
                        'items' => $slotItems,
                        'count' => $slotAssignments->count(),
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | ANGGOTA PERMANEN DAN KAPASITAS RUANGAN
                |--------------------------------------------------------------------------
                */

                $permanentMemberCount = $room->members
                    ? $room->members->count()
                    : 0;

                $capacity = max(0, (int) $room->capacity);

                $maximumOccupancy = $permanentMemberCount;

                $percentage = $capacity > 0
                    ? min(100, ($permanentMemberCount / $capacity) * 100)
                    : 0;

                $remaining = max(0, $capacity - $permanentMemberCount);

                $capacityClass = $percentage >= 100
                    ? 'full'
                    : ($percentage >= 80 ? 'warning' : '');

                /*
                |--------------------------------------------------------------------------
                | DATA KELOMPOK
                |--------------------------------------------------------------------------
                */

                $firstRoomSchedule = $roomSchedules
                    ->first(fn ($item) => $item->examSchedule)
                    ?->examSchedule;

                $roomGroupCount = $roomSchedules->count();
            @endphp

            <article class="sip-room-card">

                {{-- Identitas ruangan --}}
                <div class="sip-room-card-top">
                    <div class="sip-room-identity">
                        <div class="sip-room-building-icon">🏫</div>

                        <div>
                            <h3 class="sip-room-name">
                                {{ $room->name }}
                            </h3>

                            <div class="sip-room-location">
                                {{ $room->location ?: 'Lokasi belum ditentukan' }}
                                · Kapasitas {{ $room->capacity }} siswa
                                <br>
                                {{ $permanentMemberCount }} anggota permanen
                            </div>
                        </div>
                    </div>

                    <span class="sip-room-status {{ $room->is_active ? '' : 'off' }}">
                        {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                {{-- Kapasitas anggota permanen --}}
                <div class="sip-room-capacity">
                    <div class="sip-room-capacity-top">
                        <div>
                            <div class="sip-room-capacity-value">
                                {{ $permanentMemberCount }}
                                <small>/ {{ $capacity }}</small>
                            </div>

                            <div class="sip-room-capacity-label">
                                Anggota permanen terdaftar di ruangan
                            </div>
                        </div>

                        <div class="sip-room-capacity-remaining">
                            <strong>{{ $remaining }}</strong>
                            <span>Kursi tersedia</span>
                        </div>
                    </div>

                    <div class="sip-room-progress">
                        <div
                            class="sip-room-progress-fill {{ $capacityClass }}"
                            data-width="{{ $percentage }}">
                        </div>
                    </div>

                    <div class="sip-room-capacity-meta">
                        <span>
                            {{ $roomGroupCount }} kelompok jadwal
                        </span>

                        <span>
                            {{ number_format($percentage, 0) }}% kapasitas terisi
                        </span>
                    </div>
                </div>

                {{-- Kelompok ujian --}}
                <div class="sip-room-groups-heading">
                    <strong>Kelompok ujian dalam ruangan</strong>

                    <span class="sip-room-count">
                        {{ $roomGroupCount }} Kelompok
                    </span>
                </div>

                @if($roomSchedules->isNotEmpty())

                    <div class="sip-room-slot-list">

                        @foreach($slotData as $slot)

                            @php
                                [$slotStart, $slotEnd] = explode('|', $slot['key']);
                            @endphp

                            <div class="sip-room-slot">

                                <div class="sip-room-slot-head">
                                    <span class="sip-room-slot-time">
                                        ◷ {{ $slotStart }} – {{ $slotEnd }}
                                    </span>

                                    <span class="sip-room-slot-total">
                                        {{ $slot['count'] }} siswa ditempatkan
                                    </span>
                                </div>

                                <div class="sip-room-slot-body">

                                    @foreach($slot['items'] as $groupIndex => $item)

                                        @php
                                            $execution = $item->examSchedule;

                                            $status = strtolower(
                                                $execution?->status ?? 'not_linked'
                                            );

                                            $statusLabel = match($status) {
                                                'ongoing' => 'Berlangsung',
                                                'finished', 'completed' => 'Selesai',
                                                'cancelled' => 'Dibatalkan',
                                                'scheduled' => 'Terjadwal',
                                                default => 'Belum terhubung',
                                            };

                                            $statusClass = match($status) {
                                                'ongoing' => 'ongoing',
                                                'finished', 'completed' => 'finished',
                                                'cancelled' => 'cancelled',
                                                default => '',
                                            };

                                            $subjectName = $item->subject->name
                                                ?? $item->subject->nama
                                                ?? 'Mata Pelajaran';

                                            $className = $item->classRoom->name ?? '-';

                                            $examName = $execution?->exam?->title
                                                ?? 'Paket belum dipilih';

                                            $assignedCount = $execution
                                                ? $execution->roomAssignments
                                                    ->where('exam_room_id', $room->id)
                                                    ->unique('student_id')
                                                    ->count()
                                                : 0;
                                        @endphp

                                        <div class="sip-room-group-row">

                                            <div class="sip-room-group-main">

                                                <span class="sip-room-group-marker color-{{ $groupIndex % 6 }}"></span>

                                                <div>
                                                    <h4 class="sip-room-group-title">
                                                        {{ $className }} — {{ $subjectName }}
                                                    </h4>

                                                    <div class="sip-room-group-package">
                                                        {{ $examName }}
                                                    </div>

                                                    <span class="sip-room-group-status {{ $statusClass }}">
                                                        {{ $statusLabel }}
                                                    </span>
                                                </div>

                                            </div>

                                            <div class="sip-room-group-count">
                                                <strong>{{ $assignedCount }}</strong>
                                                <span>siswa</span>
                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                                @foreach($slot['items'] as $item)

                                    @if($item->examSchedule)

                                        <div class="sip-room-slot-actions">
                                            <a
                                                class="sip-room-btn soft"
                                                href="{{ route('pengawas.monitoring.show', $item->examSchedule->id) }}">

                                                Pantau {{ $item->classRoom->name ?? 'Kelompok' }} →

                                            </a>
                                        </div>

                                    @endif

                                @endforeach

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="sip-room-empty">
                        <span class="sip-room-empty-icon">▦</span>

                        Belum ada kelompok ujian di ruangan ini
                        pada tanggal terpilih.
                    </div>

                @endif

                {{-- Informasi penempatan permanen --}}
                <div class="sip-room-add-group">

                    <div class="sip-room-add-head">
                        <strong>Anggota Ruangan Permanen</strong>

                        <span>
                            {{ $permanentMemberCount }} siswa
                        </span>
                    </div>

                    <p class="sip-room-hint" style="margin-bottom:0">
                        Peserta ujian ditempatkan otomatis berdasarkan daftar
                        anggota permanen ruangan ini. Siswa tetap berada di
                        ruangan yang sama pada setiap jadwal ujian.
                    </p>

                </div>

                {{-- Aksi ruangan --}}
                <div class="sip-room-footer">

                    <a
                        href="{{ route('pengawas.rooms.manage', [
                            'id' => $room->id,
                            'schedule_id' => $firstRoomSchedule?->id,
                            'date' => $selectedDate,
                        ]) }}"
                        class="sip-room-btn primary">

                        Kelola Siswa

                    </a>

                    <a
                        href="{{ route('pengawas.rooms.show', [
                            'id' => $room->id,
                            'date' => $selectedDate,
                        ]) }}"
                        class="sip-room-btn soft">

                        Detail Ruangan

                    </a>

                    <a
                        href="{{ route('pengawas.rooms.edit', $room->id) }}"
                        class="sip-room-btn neutral">

                        Edit Ruang

                    </a>

                    @if($room->is_active)

                        <form
                            action="{{ route('pengawas.rooms.destroy', $room->id) }}"
                            method="POST"
                            onsubmit="return confirm('Nonaktifkan ruang ini? Data dan riwayat tetap disimpan.')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="sip-room-btn danger">
                                Nonaktifkan
                            </button>

                        </form>

                    @endif

                </div>

            </article>

        @empty

            <div class="sip-room-empty-state">
                <div class="sip-room-empty-state-icon">🏫</div>

                <h3>Belum Ada Ruang Fisik</h3>

                <p>
                    Belum ada ruang fisik yang terdaftar.
                    Tambahkan ruangan terlebih dahulu untuk mulai
                    mengatur kelompok ujian.
                </p>
            </div>

        @endforelse

    </section>

    {{-- =========================================================
         JADWAL MANUAL DARI GURU
    ========================================================== --}}

    <section class="sip-manual-section">

        <div class="sip-manual-header">

            <div class="sip-manual-heading">

                <div class="sip-manual-heading-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div>
                    <h3>Jadwal Ujian dari Guru</h3>

                    <p>
                        Jadwal yang dibuat Guru melalui menu Jadwal Ujian.
                        Sinkronkan peserta agar masuk ke ruangan permanen masing-masing.
                    </p>
                </div>

            </div>

            <span class="sip-manual-total">
                {{ $visibleManualSchedules->count() }} Jadwal
            </span>

        </div>

        <div class="sip-manual-list">

            @forelse($visibleManualSchedules as $manualSchedule)

                @php
                    $manualExam = $manualSchedule->exam;
                    $manualSubject = $manualExam?->subject;
                    $manualClass = $manualSchedule->classRoom;

                    $manualAssignmentCount = $manualSchedule
                        ->roomAssignments
                        ->unique('student_id')
                        ->count();

                    $manualStatus = strtolower($manualSchedule->status ?? 'scheduled');

                    $manualStatusLabel = match($manualStatus) {
                        'ongoing' => 'Berlangsung',
                        'finished', 'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => 'Terjadwal',
                    };

                    $manualStatusClass = match($manualStatus) {
                        'ongoing' => 'ongoing',
                        'finished', 'completed' => 'finished',
                        'cancelled' => 'cancelled',
                        default => '',
                    };

                    $manualCanSynchronize = in_array(
                        $manualStatus,
                        ['scheduled', 'ongoing'],
                        true
                    );

                    $manualSubjectName = $manualSubject->name
                        ?? $manualSubject->nama
                        ?? 'Mata Pelajaran';
                @endphp

                <article class="sip-manual-item">

                    <div class="sip-manual-main">

                        <div class="sip-manual-item-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>

                        <div class="sip-manual-info">

                            <div class="sip-manual-title-row">

                                <strong class="sip-manual-title">
                                    {{ $manualExam?->title ?? 'Ujian tanpa judul' }}
                                </strong>

                                <span class="sip-manual-badge {{ $manualStatusClass }}">
                                    {{ $manualStatusLabel }}
                                </span>

                            </div>

                            <div class="sip-manual-meta">

                                <span>
                                    <i class="fas fa-book"></i>
                                    {{ $manualSubjectName }}
                                </span>

                                <span>
                                    <i class="fas fa-users"></i>
                                    Kelas {{ $manualClass?->name ?? '-' }}
                                </span>

                                <span>
                                    <i class="fas fa-calendar"></i>
                                    {{ Carbon::parse($manualSchedule->exam_date)->locale('id')->translatedFormat('d F Y') }}
                                </span>

                                <span>
                                    <i class="fas fa-clock"></i>
                                    {{ $formatTime($manualSchedule->start_time) }}
                                    –
                                    {{ $formatTime($manualSchedule->end_time) }}
                                </span>

                            </div>

                            <div class="sip-manual-assignment {{ $manualAssignmentCount === 0 ? 'pending' : '' }}">

                                <i class="fas fa-users"></i>

                                {{ $manualAssignmentCount }}
                                siswa sudah ditempatkan

                            </div>

                        </div>

                    </div>

                    <div class="sip-manual-action">

                        @if($manualCanSynchronize)

                            <form
                                action="{{ route('pengawas.rooms.schedules.synchronize', $manualSchedule->id) }}"
                                method="POST"
                                class="manual-sync-form"
                                data-confirm="{{ 'Sinkronkan peserta kelas ' . ($manualClass?->name ?? '-') . ' ke ruangan permanen masing-masing?' }}">

                                @csrf

                                <button
                                    type="submit"
                                    class="sip-manual-sync-btn">

                                    <i class="fas fa-sync-alt"></i>
                                    Sinkronkan Peserta

                                </button>

                            </form>

                        @else

                            <span class="sip-manual-locked">
                                <i class="fas fa-lock"></i>
                                Jadwal tidak dapat disinkronkan
                            </span>

                        @endif

                    </div>

                </article>

            @empty

                <div class="sip-manual-empty">

                    <span class="sip-manual-empty-icon">
                        <i class="fas fa-calendar-times"></i>
                    </span>

                    <strong>Belum Ada Jadwal Manual Guru</strong>

                    <p>
                        Belum ditemukan jadwal manual Guru.
                        Jadwal akan muncul di sini setelah Guru membuat dan menyimpannya.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- Jadwal belum memiliki paket ujian --}}
    <section class="sip-room-unassigned">

        <div class="sip-room-unassigned-head">

            <div>
                <h3>Jadwal Impor Belum Terhubung</h3>

                <p class="sip-room-unassigned-description">
                    Jadwal berikut belum memiliki paket ujian yang valid.
                    Hubungkan dengan paket ujian yang sesuai sebelum
                    sistem membuat penempatan peserta.
                </p>
            </div>

            <span class="sip-room-unassigned-count">
                {{ $unlinkedSchedules->count() }} Jadwal
            </span>

        </div>

        @if($unlinkedSchedules->isNotEmpty())

            <div class="sip-room-unassigned-grid">

                @foreach($unlinkedSchedules as $item)

                    <div class="sip-room-unassigned-item">

                        <strong>
                            {{ $item->classRoom->name ?? '-' }} —
                            {{ $item->subject->name ?? $item->subject->nama ?? 'Mata Pelajaran' }}
                        </strong>

                        <small>
                            {{ $formatTime($item->start_time) }}–{{ $formatTime($item->end_time) }}

                            <br>

                            {{ $item->source ?: 'Jadwal impor' }}

                            <br>
                            <strong style="color:#b77927">
                                Paket ujian belum terhubung
                            </strong>
                        </small>

                    </div>

                @endforeach

            </div>

        @else

            <div class="sip-room-empty">
                Semua jadwal pada tanggal ini sudah memiliki
                atau tidak memerlukan penghubung paket ujian.
            </div>

        @endif

    </section>

    {{-- Jadwal sudah terhubung tetapi belum disinkronkan --}}
    <section class="sip-room-unassigned">

        <div class="sip-room-unassigned-head">

            <div>
                <h3>Jadwal Menunggu Sinkronisasi Ruangan</h3>

                <p class="sip-room-unassigned-description">
                    Paket ujian sudah terhubung, tetapi belum ditemukan
                    penempatan peserta. Periksa daftar anggota permanen
                    dan jalankan sinkronisasi melalui penghubung jadwal.
                </p>
            </div>

            <span class="sip-room-unassigned-count">
                {{ $unsynchronizedSchedules->count() }} Jadwal
            </span>

        </div>

        @if($unsynchronizedSchedules->isNotEmpty())

            <div class="sip-room-unassigned-grid">

                @foreach($unsynchronizedSchedules as $item)

                    <div class="sip-room-unassigned-item">

                        <strong>
                            {{ $item->classRoom->name ?? '-' }} —
                            {{ $item->subject->name ?? $item->subject->nama ?? 'Mata Pelajaran' }}
                        </strong>

                        <small>
                            {{ $formatTime($item->start_time) }}–{{ $formatTime($item->end_time) }}

                            <br>

                            {{ $item->source ?: 'Jadwal impor' }}

                            <br>

                            Paket:
                            {{ $item->examSchedule?->exam?->title ?? '-' }}

                            <br>

                            <strong style="color:#b77927">
                                Belum ada penempatan peserta
                            </strong>
                        </small>

                    </div>

                @endforeach

            </div>

        @else

            <div class="sip-room-empty">
                Tidak ada jadwal terhubung yang menunggu sinkronisasi
                pada tanggal ini.
            </div>

        @endif

    </section>

    {{-- Penghubung jadwal dengan paket ujian --}}
    <section class="sip-room-management">

        <div>
            <h3>Penghubung Jadwal dan Paket Ujian</h3>

            <p>
                Hubungkan jadwal impor dengan paket ujian yang sesuai.
                Setelah terhubung, sistem akan menempatkan siswa berdasarkan
                daftar ruangan permanen, bukan berdasarkan pilihan ruangan manual.
            </p>
        </div>

    </section>

    @if($pendingSchedules->isNotEmpty())

        <section class="sip-room-grid">

            @foreach($pendingSchedules as $item)

                @php
                    $linkedExamId = $item->examSchedule?->exam_id ?? '';

                    $subjectName = $item->subject->name
                        ?? $item->subject->nama
                        ?? 'Mata Pelajaran';

                    $className = $item->classRoom->name ?? '-';
                @endphp

                <article class="sip-room-card">

                    <div class="sip-room-card-top">

                        <div class="sip-room-identity">

                            <div class="sip-room-building-icon">📋</div>

                            <div>
                                <h3 class="sip-room-name">
                                    {{ $className }} — {{ $subjectName }}
                                </h3>

                                <div class="sip-room-location">
                                    {{ Carbon::parse($item->exam_date)->locale('id')->translatedFormat('l, d F Y') }}
                                    <br>
                                    {{ $formatTime($item->start_time) }}
                                    – {{ $formatTime($item->end_time) }}
                                </div>
                            </div>

                        </div>

                        <span class="sip-room-status off">
                            {{ $linkedExamId ? 'Belum Sinkron' : 'Belum Terhubung' }}
                        </span>

                    </div>

                    <div class="sip-room-add-group">

                        <div class="sip-room-add-head">
                            <strong>Hubungkan Paket Ujian</strong>

                            <span>
                                Jadwal #{{ $item->id }}
                            </span>
                        </div>

                        <form
                            method="POST"
                            action="{{ route('pengawas.rooms.groups.store', $rooms->firstWhere('is_active', true)?->id ?? $rooms->first()?->id) }}"
                            class="add-group-form">

                            @csrf

                            <input
                                type="hidden"
                                name="timetable_id"
                                value="{{ $item->id }}">

                            <div class="sip-room-field">

                                <label>Paket ujian</label>

                                <select
                                    name="exam_id"
                                    class="exam-select"
                                    required>

                                    <option value="">
                                        -- Pilih paket ujian --
                                    </option>

                                    @foreach($availableExams as $exam)

                                        @if((int) $exam->subject_id === (int) $item->subject_id)

                                            <option
                                                value="{{ $exam->id }}"
                                                @selected((string) $linkedExamId === (string) $exam->id)>

                                                {{ $exam->title }}

                                                @if($exam->package_type)
                                                    — {{ ucfirst(str_replace('_', ' ', $exam->package_type)) }}
                                                @endif

                                            </option>

                                        @endif

                                    @endforeach

                                </select>

                            </div>

                            <p class="sip-room-hint">
                                Setelah paket dihubungkan, penempatan siswa
                                akan mengikuti ruangan permanen masing-masing.
                                Pilih salah satu ruangan aktif yang memiliki
                                anggota dari kelas ini untuk menjalankan proses
                                sinkronisasi.
                            </p>

                            <button
                                type="submit"
                                class="sip-room-btn primary"
                                @disabled(!$rooms->where('is_active', true)->isNotEmpty())>

                                Hubungkan dan Sinkronkan

                            </button>

                        </form>

                    </div>

                </article>

            @endforeach

        </section>

    @endif

    {{-- Manajemen ruangan --}}
    <section class="sip-room-management">

        <div>
            <h3>Manajemen Ruang Fisik</h3>

            <p>
                Data ruangan dan anggota permanen tidak berubah setiap hari.
                Jadwal dan pembagian peserta mengikuti jadwal ujian yang aktif.
            </p>
        </div>

        <a
            href="{{ route('pengawas.rooms.create') }}"
            class="sip-room-btn primary">

            ＋ Tambah Ruang Fisik

        </a>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | PROGRESS KAPASITAS
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll(
        '.sip-room-progress-fill[data-width]'
    ).forEach(function (element) {

        const width = Number(element.dataset.width || 0);

        const safeWidth = Number.isFinite(width)
            ? Math.max(0, Math.min(100, width))
            : 0;

        element.style.width = safeWidth + '%';
    });

});
</script>
@endsection
