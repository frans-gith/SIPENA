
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
    | PENGURUTAN RUANGAN SECARA NATURAL
    |--------------------------------------------------------------------------
    | Contoh:
    | Ruang 1
    | Ruang 2
    | Ruang 3
    | Ruang 10
    | Ruang 11
    |
    | Pengurutan hanya untuk tampilan, tidak mengubah database.
    */
    $rooms = $rooms
        ->sort(function ($a, $b) {
            return strnatcasecmp(
                trim((string) ($a->name ?? '')),
                trim((string) ($b->name ?? ''))
            );
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | FILTER JADWAL HARIAN
    |--------------------------------------------------------------------------
    */
    $dailySchedules = $allSchedules
        ->filter(fn ($item) => $item->exam_date &&
            Carbon::parse($item->exam_date)->toDateString() === $selectedDate)
        ->values();

    $dailyManualSchedules = $manualSchedules
        ->filter(fn ($item) => $item->exam_date &&
            Carbon::parse($item->exam_date)->toDateString() === $selectedDate)
        ->values();

    $visibleManualSchedules = $dailyManualSchedules
        ->sortBy('start_time')
        ->values();

    /*
    |--------------------------------------------------------------------------
    | STATUS SINKRONISASI
    |--------------------------------------------------------------------------
    */
    $unlinkedSchedules = $dailySchedules
        ->filter(fn ($item) => !$item->examSchedule || !$item->examSchedule->exam)
        ->values();

    $unsynchronizedSchedules = $dailySchedules
        ->filter(fn ($item) => $item->examSchedule &&
            $item->examSchedule->exam &&
            $item->examSchedule->roomAssignments->isEmpty())
        ->values();

    $manualOngoingCount = $dailyManualSchedules
        ->where('status', 'ongoing')
        ->count();

    $manualFinishedCount = $dailyManualSchedules
        ->filter(fn ($item) => in_array(
            strtolower($item->status ?? ''),
            ['finished', 'completed'],
            true
        ))
        ->count();

    $ongoingCount = $dailySchedules
        ->filter(fn ($item) => strtolower($item->examSchedule?->status ?? '') === 'ongoing')
        ->count() + $manualOngoingCount;

    $finishedCount = $dailySchedules
        ->filter(fn ($item) => in_array(
            strtolower($item->examSchedule?->status ?? ''),
            ['finished', 'completed'],
            true
        ))
        ->count() + $manualFinishedCount;

    $totalPendingCount =
        $unlinkedSchedules->count()
        + $unsynchronizedSchedules->count()
        + $dailyManualSchedules->filter(fn ($item) => $item->roomAssignments->isEmpty())->count();

    $formatTime = fn ($time) => substr((string) $time, 0, 5);

    $dayLabel = Carbon::parse($selectedDate)
        ->locale('id')
        ->translatedFormat('l, d F Y');
@endphp

<style>
    .sip-room-page {
        --ink: #1d2d45;
        --muted: #8190a5;
        --line: #e8edf4;
        --primary: #2457a6;
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
        color: var(--ink);
    }

    .sip-room-page * { box-sizing: border-box; }

    /* HERO DAN STATISTIK */
    .sip-room-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 29px;
        border-radius: 17px;
        color: white;
        background: linear-gradient(115deg, #142d55, #1d477f 58%, #286bb3);
        box-shadow: 0 8px 25px #183d7418;
    }

    .sip-room-hero::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -75px;
        top: -150px;
        border: 1px solid #ffffff20;
        border-radius: 50%;
        box-shadow: 0 0 0 35px #ffffff08, 0 0 0 70px #ffffff06;
        pointer-events: none;
    }

    .sip-room-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .sip-room-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: #c6d9f5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
    }

    .sip-room-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #69ddb0;
    }

    .sip-room-hero h1 {
        margin: 0;
        color: #fff;
        font-size: 24px;
        font-weight: 850;
        letter-spacing: -.5px;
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
        padding: 12px 15px;
        border: 1px solid #ffffff2c;
        border-radius: 11px;
        background: #ffffff12;
    }

    .sip-room-date-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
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
    }

    .sip-room-date-card strong {
        color: #fff;
        font-size: 12px;
        font-weight: 800;
    }

    .sip-room-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        border: 1px solid transparent;
        border-radius: 10px;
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

    .sip-room-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .sip-room-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 16px;
        border: 1px solid var(--line);
        border-radius: 13px;
        background: #fff;
    }

    .sip-room-stat-icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 11px;
        font-size: 18px;
    }

    .sip-room-stat-icon.blue { color: #2864b4; background: #edf4ff; }
    .sip-room-stat-icon.green { color: #16865b; background: #eaf8f1; }
    .sip-room-stat-icon.orange { color: #c17b25; background: #fff5e8; }
    .sip-room-stat-icon.purple { color: #7654bd; background: #f3efff; }

    .sip-room-stat-value {
        color: var(--ink);
        font-size: 23px;
        font-weight: 850;
        line-height: 1.1;
    }

    .sip-room-stat-label {
        margin-top: 5px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 650;
    }

    /* HEADING DAN FILTER */
    .sip-room-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .sip-room-section-title {
        margin: 0;
        color: var(--ink);
        font-size: 19px;
        font-weight: 850;
    }

    .sip-room-section-description {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .sip-room-date-filter,
    .sip-manual-filter {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 5px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: #fff;
    }

    .sip-room-date-filter input,
    .sip-manual-filter input {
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
        transition: background .18s, transform .18s;
    }

    .sip-room-btn:hover { transform: translateY(-1px); }
    .sip-room-btn.primary { color: #fff !important; background: var(--primary); }
    .sip-room-btn.primary:hover { background: #173c78; }
    .sip-room-btn.soft { color: #285ba1 !important; background: #edf4ff; border-color: #e1ebfa; }
    .sip-room-btn.neutral { color: #526177 !important; background: #f4f6f9; border-color: #e9edf3; }
    .sip-room-btn.danger { color: #b43d48 !important; background: #fff0f0; border-color: #f9dddd; }
    .sip-room-btn:disabled { opacity: .45; cursor: not-allowed; transform: none; }

    /* DAFTAR RUANG UJIAN */
    .sip-room-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .sip-room-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e3eaf3;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 3px 12px #1c355508;
        transition: box-shadow .2s, transform .2s;
    }

    .sip-room-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 9px 24px #1c355510;
    }

    .sip-room-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 17px;
        border-bottom: 1px solid #edf1f6;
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
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 11px;
        color: #2864b4;
        background: #edf4ff;
        font-size: 19px;
    }

    .sip-room-name {
        margin: 0;
        color: #1d2d45;
        font-size: 15px;
        font-weight: 850;
        overflow-wrap: anywhere;
    }

    .sip-room-location {
        margin-top: 4px;
        color: #8592a4;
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

    .sip-room-card-content { padding: 15px 17px 16px; }

    .sip-room-capacity-panel {
        padding: 13px 14px;
        border: 1px solid #e9eef6;
        border-radius: 11px;
        background: #f8fafd;
    }

    .sip-room-capacity-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .sip-room-capacity-label {
        color: #7e8da2;
        font-size: 9px;
        font-weight: 700;
    }

    .sip-room-capacity-value {
        margin-top: 4px;
        color: #234c83;
        font-size: 24px;
        font-weight: 900;
        line-height: 1;
    }

    .sip-room-capacity-value small {
        color: #97a3b3;
        font-size: 12px;
        font-weight: 700;
    }

    .sip-room-capacity-remaining { text-align: right; }

    .sip-room-capacity-remaining strong {
        display: block;
        color: #168354;
        font-size: 19px;
        font-weight: 900;
    }

    .sip-room-capacity-remaining span {
        color: #8794a6;
        font-size: 9px;
    }

    .sip-room-progress {
        height: 7px;
        margin-top: 13px;
        overflow: hidden;
        border-radius: 20px;
        background: #e7edf5;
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

    .sip-room-schedule-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 17px 0 9px;
    }

    .sip-room-schedule-heading strong {
        color: #40516a;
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

    .sip-room-schedule-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sip-room-schedule-slot {
        overflow: hidden;
        border: 1px solid #e8edf4;
        border-radius: 10px;
    }

    .sip-room-schedule-slot-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 11px;
        background: #f8fafd;
        border-bottom: 1px solid #edf1f6;
    }

    .sip-room-schedule-time {
        color: #3c4d65;
        font-size: 10px;
        font-weight: 850;
    }

    .sip-room-slot-total {
        color: #3769a7;
        font-size: 9px;
        font-weight: 800;
    }

    .sip-room-schedule-entry {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 11px;
        border-bottom: 1px solid #f0f3f7;
    }

    .sip-room-schedule-entry:last-child { border-bottom: 0; }
    .sip-room-entry-info { min-width: 0; }

    .sip-room-entry-title {
        color: #293b54;
        font-size: 10px;
        font-weight: 850;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .sip-room-entry-subtitle {
        margin-top: 3px;
        color: #8996a8;
        font-size: 9px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .sip-room-entry-right {
        flex-shrink: 0;
        text-align: right;
    }

    .sip-room-entry-count {
        display: block;
        color: #244d83;
        font-size: 15px;
        font-weight: 900;
    }

    .sip-room-entry-count-label {
        color: #95a1b2;
        font-size: 8px;
    }

    .sip-room-group-status {
        display: inline-flex;
        margin-top: 5px;
        padding: 4px 7px;
        border-radius: 20px;
        color: #68788e;
        background: #f0f3f7;
        font-size: 8px;
        font-weight: 850;
    }

    .sip-room-group-status.ongoing { color: #168354; background: #eaf8f1; }
    .sip-room-group-status.finished { color: #52647b; background: #edf1f5; }
    .sip-room-group-status.cancelled { color: #b43d48; background: #fff0f0; }

    .sip-room-entry-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 5px;
        color: #2864b4;
        font-size: 9px;
        font-weight: 800;
        text-decoration: none;
    }

    .sip-room-entry-action:hover { text-decoration: underline; }

    .sip-room-empty {
        padding: 18px 12px;
        border: 1px dashed #dce4ef;
        border-radius: 10px;
        color: #8996a8;
        background: #fbfcfe;
        font-size: 10px;
        line-height: 1.7;
        text-align: center;
    }

    .sip-room-empty-icon {
        display: block;
        margin-bottom: 5px;
        font-size: 22px;
    }

    .sip-room-permanent-info {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 13px;
        padding: 10px 11px;
        border-radius: 9px;
        color: #64758c;
        background: #f5f8fc;
        font-size: 9px;
        line-height: 1.6;
    }

    .sip-room-permanent-info span:first-child {
        color: #5480b8;
        font-size: 13px;
    }

    .sip-room-card-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        padding: 12px 17px;
        border-top: 1px solid #edf1f6;
        background: #fbfcfe;
    }

    .sip-room-card-actions .sip-room-btn {
        flex: 1;
        min-width: 90px;
    }

    .sip-room-card-actions form {
        display: flex;
        flex: 1;
        min-width: 90px;
        margin: 0;
    }

    .sip-room-card-actions form button { width: 100%; }

    .sip-room-empty-state {
        grid-column: 1 / -1;
        padding: 42px 20px;
        border: 1px dashed #d8e1ed;
        border-radius: 14px;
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

    .sip-room-management {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        padding: 17px 19px;
        border: 1px solid var(--line);
        border-radius: 13px;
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

    /* PUSAT JADWAL UJIAN */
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

    .sip-manual-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
    }

    .sip-manual-filter { border-color: #dce8f7; border-radius: 9px; }
    .sip-manual-filter input { font-size: 10px; }

    .sip-manual-filter-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 34px;
        padding: 8px 11px;
        border: 1px solid #e5eaf1;
        border-radius: 8px;
        color: #526177;
        background: #f4f6f9;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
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

    .sip-manual-list { padding: 0 20px; }

    .sip-manual-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 17px 0;
        border-bottom: 1px solid #edf1f6;
    }

    .sip-manual-item:last-child { border-bottom: 0; }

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

    .sip-manual-info { min-width: 0; }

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

    .sip-manual-badge.ongoing { color: #168354; background: #eaf8f1; }
    .sip-manual-badge.finished { color: #52647b; background: #edf1f5; }
    .sip-manual-badge.cancelled { color: #b43d48; background: #fff0f0; }
    .sip-manual-badge.pending { color: #a66a1d; background: #fff4df; }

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

    .sip-manual-meta i { color: #5480b8; }

    .sip-manual-assignment {
        margin-top: 9px;
        color: #168354;
        font-size: 9px;
        font-weight: 800;
    }

    .sip-manual-assignment.pending { color: #b77927; }
    .sip-manual-action { flex-shrink: 0; }
    .sip-manual-action form { margin: 0; }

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
    }

    .sip-manual-sync-btn:hover { background: #173c78; }
    .sip-manual-sync-btn:disabled { opacity: .5; cursor: not-allowed; }

    .sip-manual-locked {
        color: #8996a8;
        font-size: 9px;
        font-weight: 750;
    }

    .sip-manual-empty {
        padding: 30px 15px;
        color: #8996a8;
        font-size: 10px;
        line-height: 1.7;
        text-align: center;
    }

    .sip-manual-empty-icon {
        display: block;
        margin-bottom: 8px;
        font-size: 27px;
    }

    .sip-schedule-center { border-color: #dce6f2; }

    .sip-schedule-summary {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px 12px;
    }

    .sip-schedule-summary-label {
        color: #8290a3;
        font-size: 9px;
        font-weight: 700;
    }

    .sip-schedule-summary strong {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #344c6c;
        font-size: 11px;
        font-weight: 850;
    }

    .sip-schedule-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 13px 20px;
        border-bottom: 1px solid #edf1f6;
        background: #fbfcfe;
    }

    .sip-schedule-tabs {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .sip-schedule-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 34px;
        padding: 7px 11px;
        border: 1px solid transparent;
        border-radius: 8px;
        color: #6d7c90;
        background: transparent;
        font: inherit;
        font-size: 9px;
        font-weight: 800;
        cursor: pointer;
    }

    .sip-schedule-tab:hover { color: #2457a6; background: #eef4fc; }
    .sip-schedule-tab.active { color: #2457a6; border-color: #dce8f8; background: #eaf2ff; }

    .sip-schedule-tab span {
        display: inline-grid;
        place-items: center;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        border-radius: 20px;
        color: #61738d;
        background: #edf1f6;
        font-size: 8px;
    }

    .sip-schedule-tab.active span { color: #2457a6; background: #d8e7fb; }

    .sip-schedule-search {
        display: flex;
        align-items: center;
        gap: 8px;
        width: min(100%, 255px);
        min-height: 35px;
        padding: 0 11px;
        border: 1px solid #e3eaf2;
        border-radius: 8px;
        color: #8a98aa;
        background: #fff;
    }

    .sip-schedule-search input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: 0;
        color: #34445c;
        background: transparent;
        font: inherit;
        font-size: 10px;
    }

    .sip-schedule-item[hidden] { display: none !important; }
    .sip-schedule-import-icon { color: #9a6a25; background: #fff5e7; }

    .sip-schedule-source {
        display: inline-flex;
        align-items: center;
        padding: 4px 7px;
        border-radius: 20px;
        color: #94651e;
        background: #fff5e6;
        font-size: 8px;
        font-weight: 850;
    }

    .sip-schedule-source.manual { color: #2864a8; background: #edf4ff; }

    .sip-schedule-import-form {
        display: flex;
        flex-shrink: 0;
        align-items: flex-end;
        gap: 7px;
        width: min(100%, 340px);
    }

    .sip-schedule-import-form form {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 6px;
        width: 100%;
        margin: 0;
    }

    .sip-schedule-import-form label {
        color: #63748a;
        font-size: 9px;
        font-weight: 800;
    }

    .sip-schedule-import-form select {
        width: 100%;
        min-height: 35px;
        padding: 7px 9px;
        border: 1px solid #dfe7f1;
        border-radius: 8px;
        outline: none;
        color: #34445c;
        background: #fff;
        font-size: 10px;
    }

    .sip-schedule-import-form .sip-manual-sync-btn { width: 100%; }

    .sip-schedule-no-result {
        padding: 30px 15px;
        color: #8996a8;
        text-align: center;
    }

    .sip-schedule-no-result i {
        display: block;
        margin-bottom: 8px;
        font-size: 23px;
    }

    .sip-schedule-no-result strong,
    .sip-schedule-no-result span {
        display: block;
        font-size: 10px;
    }

    .sip-schedule-no-result strong {
        margin-bottom: 5px;
        color: #526177;
        font-weight: 850;
    }

    .sip-schedule-footer {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 12px 20px;
        border-top: 1px solid #edf1f6;
        color: #718198;
        background: #fbfcfe;
        font-size: 9px;
        line-height: 1.6;
    }

    .sip-schedule-footer i { margin-top: 1px; color: #4d7eb8; }

    /* RESPONSIVE */
    @media (max-width: 1050px) {
        .sip-room-grid { grid-template-columns: 1fr; }
        .sip-room-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 700px) {
        .sip-room-page { gap: 17px; }
        .sip-room-hero { padding: 21px; }
        .sip-room-hero h1 { font-size: 21px; }
        .sip-room-date-card { width: 100%; }
        .sip-room-section-heading { align-items: stretch; }
        .sip-room-date-filter { width: 100%; }
        .sip-room-date-filter input { flex: 1; min-width: 0; }

        .sip-room-card-header { padding: 13px; }
        .sip-room-card-content { padding: 12px 13px 14px; }
        .sip-room-card-actions { padding: 11px 13px; }

        .sip-room-card-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .sip-room-card-actions form { grid-column: 1 / -1; }
        .sip-room-card-actions .sip-room-btn { width: 100%; }
        .sip-room-management { align-items: stretch; }
        .sip-room-management .sip-room-btn { width: 100%; }

        .sip-schedule-toolbar {
            align-items: stretch;
            flex-direction: column;
            padding: 12px 14px;
        }

        .sip-schedule-tabs {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .sip-schedule-tab {
            justify-content: center;
            padding: 7px 5px;
            font-size: 8px;
        }

        .sip-schedule-search,
        .sip-schedule-import-form { width: 100%; max-width: none; }

        .sip-schedule-summary { justify-content: flex-start; }
        .sip-schedule-footer { padding: 11px 14px; }

        .sip-manual-item {
            align-items: flex-start;
            flex-direction: column;
        }

        .sip-manual-action,
        .sip-manual-action form,
        .sip-manual-sync-btn { width: 100%; }

        .sip-manual-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 15px;
        }

        .sip-manual-header-actions {
            width: 100%;
            align-items: stretch;
            flex-direction: column;
        }

        .sip-manual-filter { width: 100%; }
        .sip-manual-filter input { flex: 1; min-width: 0; }
        .sip-manual-total { align-self: flex-start; }
        .sip-manual-list { padding: 0 14px; }

        .sip-manual-meta {
            flex-direction: column;
            gap: 7px;
        }
    }

    @media (max-width: 430px) {
        .sip-room-stats { gap: 8px; }

        .sip-room-stat {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
            padding: 12px 10px;
        }

        .sip-room-stat-icon { width: 34px; height: 34px; }
        .sip-room-stat-value { font-size: 20px; }
        .sip-room-name { font-size: 13px; }

        .sip-room-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .sip-room-capacity-value { font-size: 21px; }
        .sip-room-schedule-slot-header { align-items: flex-start; }
        .sip-room-entry-count { font-size: 13px; }
    }
</style>

<div class="sip-room-page">

    {{-- NOTIFIKASI --}}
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

    {{-- HERO --}}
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

    {{-- STATISTIK --}}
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

    {{-- JUDUL DAN FILTER DAFTAR RUANG --}}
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

            <input type="date" name="date" value="{{ $selectedDate }}" required>

            <button class="sip-room-btn primary" type="submit">
                Tampilkan
            </button>
        </form>
    </section>

    {{-- DAFTAR RUANGAN --}}
    <section class="sip-room-grid">

        @forelse($rooms as $room)

            @php
                /*
                |--------------------------------------------------------------------------
                | JADWAL IMPOR DI RUANGAN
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
                                return (int) $assignment->exam_room_id === (int) $room->id;
                            });
                    })
                    ->values();

                /*
                |--------------------------------------------------------------------------
                | JADWAL MANUAL GURU DI RUANGAN
                |--------------------------------------------------------------------------
                */
                $manualRoomSchedules = $dailyManualSchedules
                    ->filter(function ($item) use ($room) {
                        return $item->roomAssignments
                            ->contains(function ($assignment) use ($room) {
                                return (int) $assignment->exam_room_id === (int) $room->id;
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

                $roomSchedules = $importedRoomSchedules
                    ->merge($manualRoomSchedules)
                    ->sortBy('start_time')
                    ->values();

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

                        $slotAssignments = $slotAssignments->merge($roomAssignments);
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
                | KAPASITAS RUANGAN
                |--------------------------------------------------------------------------
                */
                $permanentMemberCount = $room->members
                    ? $room->members->count()
                    : 0;

                $capacity = max(0, (int) $room->capacity);

                $percentage = $capacity > 0
                    ? min(100, ($permanentMemberCount / $capacity) * 100)
                    : 0;

                $remaining = max(0, $capacity - $permanentMemberCount);

                $capacityClass = $percentage >= 100
                    ? 'full'
                    : ($percentage >= 80 ? 'warning' : '');

                $firstRoomSchedule = $roomSchedules
                    ->first(fn ($item) => $item->examSchedule)
                    ?->examSchedule;

                $roomGroupCount = $roomSchedules->count();
            @endphp

            <article class="sip-room-card">

                {{-- IDENTITAS RUANGAN --}}
                <div class="sip-room-card-header">
                    <div class="sip-room-identity">
                        <div class="sip-room-building-icon">🏫</div>

                        <div>
                            <h3 class="sip-room-name">{{ $room->name }}</h3>

                            <div class="sip-room-location">
                                {{ $room->location ?: 'Lokasi belum ditentukan' }}
                                · Kapasitas {{ $capacity }} siswa
                            </div>
                        </div>
                    </div>

                    <span class="sip-room-status {{ $room->is_active ? '' : 'off' }}">
                        {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="sip-room-card-content">

                    {{-- KAPASITAS --}}
                    <div class="sip-room-capacity-panel">
                        <div class="sip-room-capacity-top">
                            <div>
                                <div class="sip-room-capacity-label">
                                    Anggota permanen terdaftar
                                </div>

                                <div class="sip-room-capacity-value">
                                    {{ $permanentMemberCount }}
                                    <small>/ {{ $capacity }} siswa</small>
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
                            <span>{{ $permanentMemberCount }} anggota ruangan</span>
                            <span>{{ number_format($percentage, 0) }}% terisi</span>
                        </div>
                    </div>

                    {{-- DAFTAR KELOMPOK UJIAN --}}
                    <div class="sip-room-schedule-heading">
                        <strong>Jadwal di ruangan ini</strong>
                        <span class="sip-room-count">{{ $roomGroupCount }} Kelompok</span>
                    </div>

                    @if($roomSchedules->isNotEmpty())

                        <div class="sip-room-schedule-list">

                            @foreach($slotData as $slot)
                                @php
                                    [$slotStart, $slotEnd] = explode('|', $slot['key']);
                                @endphp

                                <div class="sip-room-schedule-slot">

                                    <div class="sip-room-schedule-slot-header">
                                        <span class="sip-room-schedule-time">
                                            ◷ {{ $slotStart }} – {{ $slotEnd }}
                                        </span>

                                        <span class="sip-room-slot-total">
                                            {{ $slot['count'] }} siswa
                                        </span>
                                    </div>

                                    @foreach($slot['items'] as $item)
                                        @php
                                            $execution = $item->examSchedule;

                                            $status = strtolower($execution?->status ?? 'not_linked');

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

                                        <div class="sip-room-schedule-entry">
                                            <div class="sip-room-entry-info">
                                                <div class="sip-room-entry-title">
                                                    {{ $className }} — {{ $subjectName }}
                                                </div>

                                                <div class="sip-room-entry-subtitle">
                                                    {{ $examName }}
                                                </div>

                                                <span class="sip-room-group-status {{ $statusClass }}">
                                                    {{ $statusLabel }}
                                                </span>

                                                @if($execution)
                                                    <div>
                                                        <a
                                                            href="{{ route('pengawas.monitoring.show', $execution->id) }}"
                                                            class="sip-room-entry-action">
                                                            Pantau ujian <span>→</span>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="sip-room-entry-right">
                                                <strong class="sip-room-entry-count">
                                                    {{ $assignedCount }}
                                                </strong>
                                                <span class="sip-room-entry-count-label">siswa</span>
                                            </div>
                                        </div>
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

                    {{-- INFORMASI ANGGOTA PERMANEN --}}
                    <div class="sip-room-permanent-info">
                        <span>ⓘ</span>
                        <div>
                            <strong>Penempatan permanen.</strong>
                            Peserta ujian ditempatkan berdasarkan anggota
                            permanen ruangan ini. Siswa tetap berada di ruangan
                            yang sama pada setiap jadwal ujian.
                        </div>
                    </div>

                </div>

                {{-- AKSI RUANGAN --}}
                <div class="sip-room-card-actions">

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

    {{-- PUSAT JADWAL UJIAN: IMPOR DAN MANUAL GURU --}}
    <section class="sip-manual-section sip-schedule-center">

        <div class="sip-manual-header">

            <div class="sip-manual-heading">
                <div class="sip-manual-heading-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div>
                    <h3>Pusat Jadwal Ujian</h3>
                    <p>
                        Kelola jadwal dari impor dan jadwal yang dibuat Guru
                        dalam satu tempat. Tanggal mengikuti filter operasional di atas.
                    </p>
                </div>
            </div>

            <div class="sip-schedule-summary">
                <span class="sip-schedule-summary-label">Tanggal ditampilkan</span>
                <strong>
                    <i class="far fa-calendar"></i>
                    {{ Carbon::parse($selectedDate)->locale('id')->translatedFormat('d F Y') }}
                </strong>
                <span class="sip-manual-total">
                    {{ $dailySchedules->count() + $visibleManualSchedules->count() }} Jadwal
                </span>
            </div>

        </div>

        <div class="sip-schedule-toolbar">

            <div class="sip-schedule-tabs" role="tablist" aria-label="Filter jenis jadwal">
                <button type="button" class="sip-schedule-tab active" data-schedule-tab="all">
                    Semua
                    <span>{{ $dailySchedules->count() + $visibleManualSchedules->count() }}</span>
                </button>

                <button type="button" class="sip-schedule-tab" data-schedule-tab="import">
                    <i class="fas fa-file-import"></i>
                    Jadwal Impor
                    <span>{{ $dailySchedules->count() }}</span>
                </button>

                <button type="button" class="sip-schedule-tab" data-schedule-tab="manual">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Manual Guru
                    <span>{{ $visibleManualSchedules->count() }}</span>
                </button>
            </div>

            <div class="sip-schedule-search">
                <i class="fas fa-search"></i>
                <input
                    type="search"
                    id="sipScheduleSearch"
                    placeholder="Cari mapel, kelas, atau paket..."
                    aria-label="Cari jadwal ujian">
            </div>

        </div>

        <div class="sip-manual-list sip-schedule-list" id="sipScheduleList">

            {{-- JADWAL IMPOR --}}
            @foreach($dailySchedules as $item)

                @php
                    $linkedExamId = $item->examSchedule?->exam_id ?? '';

                    $importSubjectName = $item->subject->name
                        ?? $item->subject->nama
                        ?? 'Mata Pelajaran';

                    $importClassName = $item->classRoom->name ?? '-';

                    $importIsLinked = !empty($linkedExamId);
                    $importAssignments = $item->examSchedule
                        ? $item->examSchedule->roomAssignments
                        : collect();

                    $importAssignmentCount = $importAssignments
                        ->unique('student_id')
                        ->count();

                    $importIsSynchronized = $importIsLinked
                        && $importAssignments->isNotEmpty();

                    $importStatusLabel = $importIsSynchronized
                        ? 'Sudah sinkron'
                        : ($importIsLinked ? 'Menunggu sinkronisasi' : 'Belum terhubung');
                @endphp

                <article
                    class="sip-manual-item sip-schedule-item"
                    data-schedule-type="import"
                    data-search="{{ strtolower($importSubjectName . ' ' . $importClassName . ' ' . ($item->source ?? '') . ' ' . ($item->examSchedule?->exam?->title ?? '')) }}">

                    <div class="sip-manual-main">

                        <div class="sip-manual-item-icon sip-schedule-import-icon">
                            <i class="fas fa-file-import"></i>
                        </div>

                        <div class="sip-manual-info">

                            <div class="sip-manual-title-row">
                                <strong class="sip-manual-title">
                                    {{ $importClassName }} — {{ $importSubjectName }}
                                </strong>

                                <span class="sip-manual-badge {{ $importIsSynchronized ? 'finished' : ($importIsLinked ? 'pending' : 'cancelled') }}">
                                    {{ $importStatusLabel }}
                                </span>

                                <span class="sip-schedule-source">IMPOR</span>
                            </div>

                            <div class="sip-manual-meta">
                                <span>
                                    <i class="fas fa-calendar"></i>
                                    {{ Carbon::parse($item->exam_date)->locale('id')->translatedFormat('d F Y') }}
                                </span>

                                <span>
                                    <i class="fas fa-clock"></i>
                                    {{ $formatTime($item->start_time) }} – {{ $formatTime($item->end_time) }}
                                </span>

                                <span>
                                    <i class="fas fa-layer-group"></i>
                                    {{ $item->source ?: 'Jadwal impor' }}
                                </span>

                                @if($importIsLinked)
                                    <span>
                                        <i class="fas fa-book"></i>
                                        {{ $item->examSchedule?->exam?->title ?? 'Paket ujian terhubung' }}
                                    </span>
                                @endif
                            </div>

                            <div class="sip-manual-assignment {{ $importIsSynchronized ? '' : 'pending' }}">
                                <i class="fas {{ $importIsSynchronized ? 'fa-users' : 'fa-info-circle' }}"></i>
                                {{ $importIsSynchronized
                                    ? $importAssignmentCount . ' siswa sudah ditempatkan ke ruang ujian'
                                    : ($importIsLinked
                                        ? 'Paket ujian sudah terhubung, peserta belum ditempatkan'
                                        : 'Pilih paket ujian yang sesuai untuk melanjutkan') }}
                            </div>

                        </div>
                    </div>

                    @if(!$importIsSynchronized)
                        <div class="sip-schedule-import-form">
                            <form
                                method="POST"
                                action="{{ route('pengawas.rooms.groups.store', $rooms->firstWhere('is_active', true)?->id ?? $rooms->first()?->id) }}"
                                class="add-group-form">

                                @csrf

                                <input type="hidden" name="timetable_id" value="{{ $item->id }}">

                                <label for="exam-select-{{ $item->id }}">Paket ujian</label>

                                <select
                                    name="exam_id"
                                    id="exam-select-{{ $item->id }}"
                                    class="exam-select"
                                    required>

                                    <option value="">Pilih paket ujian</option>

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

                                <button
                                    type="submit"
                                    class="sip-manual-sync-btn"
                                    @disabled(!$rooms->where('is_active', true)->isNotEmpty())>

                                    <i class="fas fa-link"></i>
                                    {{ $importIsLinked ? 'Sinkronkan Peserta' : 'Hubungkan & Sinkronkan' }}

                                </button>

                            </form>
                        </div>
                    @else
                        <div class="sip-manual-action">
                            <span class="sip-manual-locked">
                                <i class="fas fa-check-circle"></i>
                                Peserta sudah tersinkron
                            </span>
                        </div>
                    @endif

                </article>

            @endforeach

            {{-- JADWAL MANUAL DARI GURU --}}
            @foreach($visibleManualSchedules as $manualSchedule)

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

                    $manualSearchText = strtolower(
                        ($manualExam?->title ?? '') . ' ' .
                        $manualSubjectName . ' ' .
                        ($manualClass?->name ?? '')
                    );
                @endphp

                <article
                    class="sip-manual-item sip-schedule-item"
                    data-schedule-type="manual"
                    data-search="{{ $manualSearchText }}">

                    <div class="sip-manual-main">

                        <div class="sip-manual-item-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>

                        <div class="sip-manual-info">

                            <div class="sip-manual-title-row">
                                <strong class="sip-manual-title">
                                    {{ $manualExam?->title ?? 'Ujian tanpa judul' }}
                                </strong>

                                <span class="sip-manual-badge {{ $manualStatusClass }}">
                                    {{ $manualStatusLabel }}
                                </span>

                                <span class="sip-schedule-source manual">MANUAL GURU</span>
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
                                    – {{ $formatTime($manualSchedule->end_time) }}
                                </span>
                            </div>

                            <div class="sip-manual-assignment {{ $manualAssignmentCount === 0 ? 'pending' : '' }}">
                                <i class="fas fa-users"></i>
                                {{ $manualAssignmentCount }} siswa sudah ditempatkan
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

                                <button type="submit" class="sip-manual-sync-btn">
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

            @endforeach

            <div class="sip-schedule-no-result" id="sipScheduleNoResult" style="display:none">
                <i class="fas fa-search"></i>
                <strong>Jadwal tidak ditemukan</strong>
                <span>Coba kata kunci lain atau pilih tab jadwal yang berbeda.</span>
            </div>

            @if($dailySchedules->isEmpty() && $visibleManualSchedules->isEmpty())
                <div class="sip-manual-empty">
                    <span class="sip-manual-empty-icon">
                        <i class="fas fa-calendar-times"></i>
                    </span>
                    <strong>Belum Ada Jadwal Ujian</strong>
                    <p>
                        Tidak ditemukan jadwal impor maupun jadwal manual Guru
                        pada {{ Carbon::parse($selectedDate)->locale('id')->translatedFormat('d F Y') }}.
                        Pilih tanggal lain melalui filter tanggal di atas.
                    </p>
                </div>
            @endif

        </div>

        <div class="sip-schedule-footer">
            <i class="fas fa-info-circle"></i>
            Peserta akan ditempatkan berdasarkan anggota ruangan permanen.
            Pastikan paket ujian sudah sesuai sebelum melakukan sinkronisasi.
        </div>

    </section>

    {{-- MANAJEMEN RUANGAN --}}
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
    | PROGRESS KAPASITAS RUANGAN
    |--------------------------------------------------------------------------
    */
    document.querySelectorAll('.sip-room-progress-fill[data-width]')
        .forEach(function (element) {
            const width = Number(element.dataset.width || 0);

            const safeWidth = Number.isFinite(width)
                ? Math.max(0, Math.min(100, width))
                : 0;

            element.style.width = safeWidth + '%';
        });

    /*
    |--------------------------------------------------------------------------
    | FILTER TAB DAN PENCARIAN PUSAT JADWAL
    |--------------------------------------------------------------------------
    */
    const scheduleTabs = document.querySelectorAll('[data-schedule-tab]');
    const scheduleItems = document.querySelectorAll('.sip-schedule-item');
    const scheduleSearch = document.getElementById('sipScheduleSearch');
    const scheduleNoResult = document.getElementById('sipScheduleNoResult');

    let activeScheduleType = 'all';

    function filterScheduleItems() {
        const keyword = (scheduleSearch?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        scheduleItems.forEach(function (item) {
            const type = item.dataset.scheduleType || '';
            const searchableText = item.dataset.search || '';

            const matchesType =
                activeScheduleType === 'all' || type === activeScheduleType;

            const matchesKeyword =
                keyword === '' || searchableText.includes(keyword);

            const isVisible = matchesType && matchesKeyword;

            item.hidden = !isVisible;

            if (isVisible) visibleCount++;
        });

        if (scheduleNoResult) {
            scheduleNoResult.style.display =
                scheduleItems.length > 0 && visibleCount === 0 ? 'block' : 'none';
        }
    }

    scheduleTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activeScheduleType = tab.dataset.scheduleTab || 'all';

            scheduleTabs.forEach(function (otherTab) {
                otherTab.classList.toggle('active', otherTab === tab);
                otherTab.setAttribute(
                    'aria-selected',
                    otherTab === tab ? 'true' : 'false'
                );
            });

            filterScheduleItems();
        });
    });

    if (scheduleSearch) {
        scheduleSearch.addEventListener('input', filterScheduleItems);
    }

});
</script>
@endsection