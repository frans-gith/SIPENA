
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Ujian - SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2457d6;
            --primary-dark: #1946b8;
            --primary-soft: #edf3ff;
            --ink: #17233b;
            --muted: #78869d;
            --border: #e8edf5;
            --surface: #ffffff;
            --background: #f5f7fb;
            --green: #16834a;
            --red: #cf4444;
            --amber: #b87914;
            --shadow: 0 8px 28px rgba(31, 53, 94, .055);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
        }

        button, input {
            font-family: inherit;
        }

        /* TOPBAR */

        .topbar {
            min-height: 76px;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px max(5%, calc((100% - 1240px) / 2));
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(14px);
        }

        .brand {
            display: flex;
            align-items: center;
            min-width: 0;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: .2s ease;
        }

        .brand-link:hover {
            transform: translateY(-1px);
        }

        .brand-logo {
            display: block;
            width: auto;
            max-width: 175px;
            height: 48px;
            object-fit: contain;
            object-position: left center;
        }

        .student {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-info {
            text-align: right;
        }

        .student-info strong {
            display: block;
            color: var(--ink);
            font-size: 13px;
            font-weight: 800;
        }

        .student-info small {
            color: var(--muted);
            font-size: 11px;
        }

        .avatar {
            width: 41px;
            height: 41px;
            flex-shrink: 0;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
        }

        .logout {
            border: 1px solid #ffe2e2;
            background: #fff5f5;
            color: #cf4444;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout:hover {
            background: #ffe7e7;
            border-color: #ffd0d0;
        }

        /* MAIN CONTAINER */

        .container {
            max-width: 1240px;
            margin: 34px auto 0;
            padding: 0 28px;
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            min-height: 230px;
            padding: 34px 38px;
            border-radius: 22px;
            background: linear-gradient(115deg, #173b91 0%, #2457d6 58%, #3975ed 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            box-shadow: 0 14px 35px rgba(36, 87, 214, .16);
            margin-bottom: 25px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: 80px;
            top: -185px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -65px;
            bottom: -175px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 690px;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 11px;
            border: 1px solid rgba(255,255,255,.2);
            background: rgba(255,255,255,.11);
            border-radius: 7px;
            color: #e3ebff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            margin-bottom: 17px;
        }

        .hero h1 {
            font-size: clamp(24px, 3vw, 34px);
            line-height: 1.25;
            letter-spacing: -.9px;
            font-weight: 800;
        }

        .hero p {
            max-width: 570px;
            margin-top: 11px;
            color: rgba(255,255,255,.77);
            font-size: 13px;
            line-height: 1.8;
        }

        .hero-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 20px;
        }

        .hero-meta span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 8px;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.12);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .hero-illustration {
            position: relative;
            z-index: 2;
            width: 150px;
            height: 150px;
            flex-shrink: 0;
            border-radius: 30px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            display: grid;
            place-items: center;
            transform: rotate(4deg);
        }

        .hero-illustration span {
            font-size: 68px;
            filter: drop-shadow(0 8px 10px rgba(0,0,0,.13));
        }

        /* SUMMARY */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 27px;
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            min-height: 105px;
            padding: 19px 21px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: .2s ease;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(31,53,94,.08);
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            font-size: 20px;
        }

        .summary-icon.blue {
            color: #2457d6;
            background: #edf3ff;
        }

        .summary-icon.green {
            color: #16834a;
            background: #e8f8ef;
        }

        .summary-icon.orange {
            color: #c17a12;
            background: #fff5e4;
        }

        .summary-text small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .summary-text strong {
            display: block;
            color: var(--ink);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        /* NOTICE */

        .notice {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px 22px;
            margin-bottom: 31px;
            background: #fff;
            border: 1px solid #f0e5c9;
            border-left: 4px solid #e5a43b;
            border-radius: 13px;
            box-shadow: 0 5px 18px rgba(30,60,120,.025);
        }

        .notice-icon {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #fff4df;
            color: #d58a18;
            border-radius: 11px;
            font-size: 19px;
        }

        .notice h3 {
            color: #39445a;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .notice p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* SECTION HEADING */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 17px;
        }

        .section-heading-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-heading-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 17px;
        }

        .section-heading h2 {
            color: var(--ink);
            font-size: 17px;
            font-weight: 800;
        }

        .section-heading p {
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
        }

        .schedule-count {
            padding: 8px 12px;
            border-radius: 8px;
            color: var(--primary);
            background: var(--primary-soft);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* SCHEDULE LIST */

        .schedule-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .schedule-card {
            min-width: 0;
            overflow: hidden;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            transition: .22s ease;
        }

        .schedule-card:hover {
            border-color: #cad8f8;
            box-shadow: 0 12px 30px rgba(31,53,94,.075);
            transform: translateY(-3px);
        }

        .schedule-card-inner {
            padding: 21px;
        }

        .schedule-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 17px;
        }

        .schedule-title {
            min-width: 0;
        }

        .subject-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
            background: #edf2ff;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .schedule-card h3 {
            color: var(--ink);
            font-size: 16px;
            line-height: 1.45;
            font-weight: 800;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .schedule-card .exam-description {
            color: #8993a5;
            font-size: 11px;
            line-height: 1.7;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-scheduled {
            background: #fff4df;
            color: #b87914;
        }

        .status-ongoing {
            background: #e5f8ed;
            color: #21834a;
        }

        .status-finished {
            background: #eef0f4;
            color: #687386;
        }

        .status-cancelled,
        .status-locked {
            background: #fff0f0;
            color: #cf4444;
        }

        .status-resumable {
            background: #eaf0ff;
            color: #2457d6;
        }

        /* DETAILS */

        .schedule-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            padding: 16px 0;
            border-top: 1px solid #edf0f5;
            border-bottom: 1px solid #edf0f5;
        }

        .detail-item {
            min-width: 0;
        }

        .detail-item small {
            display: block;
            color: #8993a5;
            font-size: 10px;
            margin-bottom: 6px;
        }

        .detail-item strong {
            display: block;
            color: #26334b;
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* FOOTER CARD */

        .schedule-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding-top: 16px;
        }

        .token-info {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
            min-width: 0;
        }

        .token-info strong {
            color: #26334b;
            font-size: 11px;
            font-weight: 800;
        }

        /* BUTTON */

        .exam-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            border: 0;
            background: var(--primary);
            color: white;
            border-radius: 9px;
            padding: 10px 15px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .exam-button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .exam-button:disabled {
            background: #edf0f5;
            color: #8993a5;
            cursor: not-allowed;
            transform: none;
        }

        .exam-button.unpublished {
            background: #edf0f5;
            color: #8993a5;
            cursor: not-allowed;
        }

        .exam-button.locked {
            background: #fff0f0;
            color: #cf4444;
            cursor: not-allowed;
        }

        .exam-button.resume {
            background: #16834a;
        }

        .exam-button.resume:hover {
            background: #116b3c;
        }

        /* EMPTY STATE */

        .empty-state {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 65px 22px;
            text-align: center;
            box-shadow: var(--shadow);
        }

        .empty-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: #f0f4ff;
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 28px;
            margin: 0 auto 18px;
        }

        .empty-state h3 {
            color: var(--ink);
            font-size: 17px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #8993a5;
            font-size: 12px;
            line-height: 1.8;
            max-width: 440px;
            margin: auto;
        }

        /* BOTTOM INFORMATION */

        .bottom-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 27px;
        }

        .bottom-info-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 16px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .bottom-info-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: #f0f4ff;
            color: var(--primary);
            font-size: 15px;
        }

        .bottom-info-item strong {
            display: block;
            color: #344158;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .bottom-info-item p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        /* FOOTER */

        .footer {
            max-width: 1240px;
            margin: 0 auto;
            text-align: center;
            color: #a0a9b8;
            font-size: 11px;
            padding: 32px 15px;
        }

        /* TABLET */

        @media (max-width: 950px) {
            .container {
                padding: 0 22px;
            }

            .schedule-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero-illustration {
                width: 125px;
                height: 125px;
            }

            .hero-illustration span {
                font-size: 57px;
            }
        }

        @media (max-width: 700px) {
            .hero {
                padding: 28px;
            }

            .hero-illustration {
                width: 95px;
                height: 95px;
                border-radius: 22px;
            }

            .hero-illustration span {
                font-size: 43px;
            }

            .schedule-list {
                grid-template-columns: 1fr;
            }

            .bottom-info {
                grid-template-columns: 1fr;
            }

            .summary-grid {
                gap: 11px;
            }

            .summary-card {
                padding: 15px;
                gap: 10px;
            }

            .summary-icon {
                width: 39px;
                height: 39px;
            }

            .summary-text strong {
                font-size: 19px;
            }
        }

        /* MOBILE */

        @media (max-width: 600px) {
            .topbar {
                min-height: 66px;
                padding: 10px 16px;
            }

            .brand-logo {
                max-width: 140px;
                height: 40px;
            }

            .student {
                gap: 8px;
            }

            .student-info {
                display: none;
            }

            .avatar {
                width: 35px;
                height: 35px;
                border-radius: 11px;
            }

            .logout {
                padding: 9px 10px;
                font-size: 10px;
            }

            .container {
                margin-top: 20px;
                padding: 0 15px;
            }

            .hero {
                min-height: 0;
                padding: 25px 21px;
                border-radius: 17px;
                margin-bottom: 16px;
            }

            .hero-content {
                max-width: 100%;
            }

            .hero-eyebrow {
                font-size: 9px;
                margin-bottom: 13px;
            }

            .hero h1 {
                font-size: 24px;
            }

            .hero p {
                font-size: 11px;
                line-height: 1.7;
            }

            .hero-meta {
                margin-top: 15px;
                gap: 7px;
            }

            .hero-meta span {
                padding: 7px 9px;
                font-size: 10px;
            }

            .hero-illustration {
                display: none;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 9px;
                margin-bottom: 19px;
            }

            .summary-card {
                min-height: 75px;
                padding: 13px 15px;
            }

            .summary-icon {
                width: 42px;
                height: 42px;
            }

            .summary-text strong {
                font-size: 19px;
            }

            .notice {
                padding: 16px;
                gap: 11px;
                margin-bottom: 24px;
            }

            .notice-icon {
                width: 34px;
                height: 34px;
                font-size: 16px;
            }

            .notice h3 {
                font-size: 12px;
            }

            .notice p {
                font-size: 11px;
            }

            .section-heading {
                align-items: flex-start;
                margin-bottom: 13px;
            }

            .section-heading h2 {
                font-size: 15px;
            }

            .section-heading p {
                font-size: 10px;
            }

            .section-heading-icon {
                width: 35px;
                height: 35px;
            }

            .schedule-count {
                font-size: 10px;
                padding: 7px 9px;
            }

            .schedule-card-inner {
                padding: 17px;
            }

            .schedule-top {
                gap: 9px;
            }

            .schedule-card h3 {
                font-size: 15px;
            }

            .schedule-details {
                gap: 15px 10px;
                padding: 14px 0;
            }

            .detail-item strong {
                font-size: 11px;
            }

            .schedule-footer {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
            }

            .schedule-footer form,
            .schedule-footer .exam-button {
                width: 100%;
            }

            .exam-button {
                min-height: 42px;
            }

            .bottom-info {
                margin-top: 20px;
                gap: 9px;
            }

            .bottom-info-item {
                padding: 13px;
            }

            .footer {
                padding: 25px 15px;
                font-size: 10px;
            }
        }

        @media (max-width: 380px) {
            .brand-logo {
                max-width: 120px;
                height: 36px;
            }

            .hero h1 {
                font-size: 21px;
            }

            .section-heading {
                flex-direction: column;
            }

            .schedule-top {
                flex-direction: column;
            }

            .status {
                align-self: flex-start;
            }
        }
    </style>
</head>

<body>

<header class="topbar">

    {{-- BRAND LOGO SIPENA --}}
    <div class="brand">
        <a href="{{ route('siswa.exam-room') }}" class="brand-link">
            <img
                src="{{ asset('images/sipena-icon.png') }}"
                alt="Logo SIPENA"
                class="brand-logo"
            >
        </a>
    </div>

    {{-- PROFIL SISWA --}}
    <div class="student">

        <div class="student-info">
            <strong>{{ $user->name }}</strong>
            <small>Peserta Ujian</small>
        </div>

        <div class="avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">Keluar</button>
        </form>

    </div>

</header>

<main class="container">

    {{-- HERO / SAMBUTAN --}}
    <section class="hero">

        <div class="hero-content">

            <div class="hero-eyebrow">
                <span>✦</span>
                RUANG PESERTA UJIAN
            </div>

            <h1>Halo, {{ $user->name }} 👋</h1>

            <p>
                Selamat datang di ruang ujian SIPENA. Persiapkan dirimu,
                periksa jadwal yang tersedia, dan kerjakan ujian dengan
                teliti serta penuh percaya diri.
            </p>

            <div class="hero-meta">

                <span>
                    ▣ Kelas:
                    {{ $className ?? ($student->class_name ?? 'Belum terdaftar') }}
                </span>

                <span>
                    ◷ {{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}
                </span>

            </div>

        </div>

        <div class="hero-illustration">
            <span>📚</span>
        </div>

    </section>

    {{-- FILTER JADWAL BERDASARKAN TANGGAL HARI INI + RINGKASAN --}}
    @php
        /*
        |--------------------------------------------------------------------------
        | TANGGAL HARI INI
        |--------------------------------------------------------------------------
        | Zona waktu menggunakan Asia/Jakarta.
        | Contoh: Senin, 23 November 2026.
        */
        $today = now('Asia/Jakarta')->toDateString();

        /*
        |--------------------------------------------------------------------------
        | FILTER JADWAL
        |--------------------------------------------------------------------------
        | Hanya jadwal dengan exam_date yang sama dengan tanggal hari ini
        | yang akan ditampilkan.
        |
        | Jadwal besok dan tanggal berikutnya tidak ikut ditampilkan.
        */
        $scheduleCollection = collect($schedules ?? [])
            ->filter(function ($item) use ($today) {
                if (empty($item->exam_date)) {
                    return false;
                }

                return \Carbon\Carbon::parse($item->exam_date)
                    ->toDateString() === $today;
            })
            ->sortBy(function ($item) {
                return $item->start_time ?? '00:00:00';
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | GUNAKAN KOLEKSI HASIL FILTER
        |--------------------------------------------------------------------------
        | Variabel $schedules dipakai kembali oleh bagian daftar ujian.
        */
        $schedules = $scheduleCollection;

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN JADWAL HARI INI
        |--------------------------------------------------------------------------
        */
        $totalSchedules = $scheduleCollection->count();

        $activeSchedules = $scheduleCollection->filter(function ($item) {
            $session = $item->studentSession ?? null;

            return $session
                && $session->status === 'in_progress'
                && !(bool) $session->is_locked;
        })->count();

        $finishedSchedules = $scheduleCollection->filter(function ($item) {
            $session = $item->studentSession ?? null;

            return $session && $session->status === 'finished';
        })->count();
    @endphp

    {{-- RINGKASAN JADWAL HARI INI --}}
    <section class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon blue">▤</div>

            <div class="summary-text">
                <small>Total Ujian Hari Ini</small>
                <strong>{{ $totalSchedules }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon green">✓</div>

            <div class="summary-text">
                <small>Ujian Selesai</small>
                <strong>{{ $finishedSchedules }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon orange">◷</div>

            <div class="summary-text">
                <small>Sesi Dapat Dilanjutkan</small>
                <strong>{{ $activeSchedules }}</strong>
            </div>
        </div>

    </section>

    {{-- INFORMASI UJIAN --}}
    <section class="notice">

        <div class="notice-icon">ⓘ</div>

        <div>
            <h3>Informasi Pelaksanaan Ujian</h3>

            <p>
                Pastikan kamu membaca jadwal dan ketentuan ujian sebelum memulai.
                Siapkan token ujian yang diberikan oleh guru atau pengawas.
                Jika sesi ujian terkunci, hubungi pengawas. Setelah pengawas
                membuka kunci, kamu dapat melanjutkan ujian dari jawaban terakhir.
            </p>
        </div>

    </section>

    {{-- JADWAL UJIAN --}}
    <div class="section-heading">

        <div class="section-heading-left">

            <div class="section-heading-icon">▤</div>

            <div>
                <h2>Jadwal Ujian Hari Ini</h2>
                <p>
                    Daftar ujian tanggal
                    {{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}
                </p>
            </div>

        </div>

        <span class="schedule-count">
            {{ $totalSchedules }} Jadwal Ditemukan
        </span>

    </div>

    @if($schedules->count() > 0)

        <section class="schedule-list">

            @foreach($schedules as $schedule)

                @php
                    $status = $schedule->status ?? 'scheduled';

                    $statusLabels = [
                        'scheduled' => 'Terjadwal',
                        'ongoing' => 'Sedang Berlangsung',
                        'finished' => 'Selesai',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];

                    $statusClasses = [
                        'scheduled' => 'status-scheduled',
                        'ongoing' => 'status-ongoing',
                        'finished' => 'status-finished',
                        'completed' => 'status-finished',
                        'cancelled' => 'status-cancelled',
                    ];

                    $examStatus = optional($schedule->exam)->status ?? 'draft';

                    $subjectName = optional(optional($schedule->exam)->subject)->name
                        ?? 'Mata Pelajaran';

                    $examTitle = optional($schedule->exam)->title
                        ?? 'Ujian';

                    $duration = optional($schedule->exam)->duration_minutes
                        ?? 0;

                    // Sesi ujian milik siswa untuk jadwal ini.
                    $studentSession = $schedule->studentSession ?? null;

                    $hasActiveSession = $studentSession
                        && $studentSession->status === 'in_progress';

                    $isSessionLocked = $hasActiveSession
                        && (bool) $studentSession->is_locked;

                    $isSessionFinished = $studentSession
                        && $studentSession->status === 'finished';

                    // Status tampilan mengikuti kondisi sesi siswa.
                    if ($isSessionLocked) {
                        $displayStatus = 'Dikunci Pengawas';
                        $displayStatusClass = 'status-locked';
                    } elseif ($hasActiveSession) {
                        $displayStatus = 'Sedang Dikerjakan';
                        $displayStatusClass = 'status-resumable';
                    } elseif ($isSessionFinished) {
                        $displayStatus = 'Ujian Selesai';
                        $displayStatusClass = 'status-finished';
                    } else {
                        $displayStatus = $statusLabels[$status] ?? ucfirst($status);
                        $displayStatusClass = $statusClasses[$status] ?? 'status-scheduled';
                    }
                @endphp

                <article class="schedule-card">

                    <div class="schedule-card-inner">

                        <div class="schedule-top">

                            <div class="schedule-title">

                                <span class="subject-label">
                                    ◈ {{ $subjectName }}
                                </span>

                                <h3>{{ $examTitle }}</h3>

                                <p class="exam-description">
                                    {{ optional($schedule->exam)->description
                                        ?: 'Tidak ada deskripsi tambahan untuk ujian ini.' }}
                                </p>

                            </div>

                            <span class="status {{ $displayStatusClass }}">
                                {{ $displayStatus }}
                            </span>

                        </div>

                        {{-- DETAIL JADWAL --}}
                        <div class="schedule-details">

                            <div class="detail-item">
                                <small>▣ Tanggal Ujian</small>

                                <strong>
                                    {{ $schedule->exam_date
                                        ? \Carbon\Carbon::parse($schedule->exam_date)->format('d-m-Y')
                                        : '-' }}
                                </strong>
                            </div>

                            <div class="detail-item">
                                <small>◷ Waktu Ujian</small>

                                <strong>
                                    {{ $schedule->start_time
                                        ? substr($schedule->start_time, 0, 5)
                                        : '-' }}

                                    -

                                    {{ $schedule->end_time
                                        ? substr($schedule->end_time, 0, 5)
                                        : '-' }}
                                </strong>
                            </div>

                            <div class="detail-item">
                                <small>◴ Durasi</small>
                                <strong>{{ $duration }} Menit</strong>
                            </div>

                            <div class="detail-item">
                                <small>▤ Ruang / Kelas</small>

                                <strong>
                                    {{ optional($schedule->classRoom)->name ?? ($className ?? '-') }}
                                </strong>
                            </div>

                        </div>

                        {{-- FOOTER JADWAL --}}
                        <div class="schedule-footer">

                            <div class="token-info">

                                @if($hasActiveSession)

                                    @if($isSessionLocked)

                                        <strong>Sesi dikunci pengawas</strong><br>
                                        Hubungi pengawas untuk membuka kembali sesi ujian.

                                    @else

                                        <strong>Sesi ujian tersimpan</strong><br>
                                        Kamu dapat melanjutkan dari pengerjaan terakhir.

                                    @endif

                                @elseif($isSessionFinished)

                                    <strong>Ujian telah dikumpulkan</strong><br>
                                    Sesi ujian ini sudah selesai.

                                @elseif($schedule->token_required)

                                    <strong>Token diperlukan</strong><br>
                                    Masukkan token sebelum memulai ujian.

                                @else

                                    <strong>Tanpa token</strong><br>
                                    Ujian ini tidak memerlukan token.

                                @endif

                            </div>

                            {{-- KONDISI 1: SESI SEDANG DIKUNCI --}}
                            @if($isSessionLocked)

                                <button
                                    type="button"
                                    class="exam-button locked"
                                    disabled
                                >
                                    🔒 Dikunci Pengawas
                                </button>

                            {{-- KONDISI 2: SESI MASIH BERLANGSUNG DAN SUDAH DIBUKA --}}
                            @elseif($hasActiveSession)

                                <form
                                    action="{{ route('siswa.exam.start', ['schedule' => $schedule->id]) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button type="submit" class="exam-button resume">
                                        Lanjutkan Ujian →
                                    </button>

                                </form>

                            {{-- KONDISI 3: UJIAN SUDAH SELESAI --}}
                            @elseif($isSessionFinished)

                                <button
                                    type="button"
                                    class="exam-button"
                                    disabled
                                >
                                    Ujian Selesai
                                </button>

                            {{-- KONDISI 4: JADWAL DIBATALKAN --}}
                            @elseif($status === 'cancelled')

                                <button
                                    type="button"
                                    class="exam-button"
                                    disabled
                                >
                                    Ujian Dibatalkan
                                </button>

                            {{-- KONDISI 5: JADWAL SELESAI TANPA SESI AKTIF --}}
                            @elseif(in_array($status, ['completed', 'finished']))

                                <button
                                    type="button"
                                    class="exam-button"
                                    disabled
                                >
                                    Ujian Selesai
                                </button>

                            {{-- KONDISI 6: PAKET BELUM DITERBITKAN --}}
                            @elseif($examStatus !== 'published' && $examStatus !== 'ongoing')

                                <button
                                    type="button"
                                    class="exam-button unpublished"
                                    disabled
                                >
                                    Belum Diterbitkan Guru
                                </button>

                            {{-- KONDISI 7: SISWA BELUM PERNAH MEMULAI UJIAN --}}
                            @else

                                <form
                                    action="{{ route('siswa.exam.start', ['schedule' => $schedule->id]) }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button type="submit" class="exam-button">
                                        Mulai Ujian →
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                </article>

            @endforeach

        </section>

    @else

        {{-- EMPTY STATE --}}
        <section class="empty-state">

            <div class="empty-icon">▤</div>

            <h3>Tidak Ada Jadwal Ujian Hari Ini</h3>

            <p>
                Saat ini tidak ada jadwal ujian untuk kelas
                {{ $className ?? ($student->class_name ?? 'kamu') }}
                pada tanggal
                {{ \Carbon\Carbon::parse($today)->translatedFormat('l, d F Y') }}.

                Silakan periksa kembali pada hari pelaksanaan ujian berikutnya
                atau hubungi guru jika kamu merasa seharusnya memiliki jadwal ujian hari ini.
            </p>

        </section>

    @endif

    {{-- INFORMASI TAMBAHAN --}}
    <section class="bottom-info">

        <div class="bottom-info-item">
            <div class="bottom-info-icon">🔐</div>

            <div>
                <strong>Keamanan Ujian</strong>
                <p>Jaga kerahasiaan token dan jangan membagikannya kepada peserta lain.</p>
            </div>
        </div>

        <div class="bottom-info-item">
            <div class="bottom-info-icon">📝</div>

            <div>
                <strong>Periksa Jawaban</strong>
                <p>Baca setiap soal dengan teliti sebelum memilih jawaban.</p>
            </div>
        </div>

        <div class="bottom-info-item">
            <div class="bottom-info-icon">👨‍🏫</div>

            <div>
                <strong>Butuh Bantuan?</strong>
                <p>Hubungi guru atau pengawas jika mengalami kendala saat ujian.</p>
            </div>
        </div>

    </section>

</main>

<footer class="footer">
    © {{ date('Y') }} SIPENA — Sistem Penilaian dan Evaluasi Akademik
</footer>

</body>
</html>
