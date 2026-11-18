
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Ujian - SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #f4f6fa;
            font-family: 'DM Sans', sans-serif;
            color: #172033;
        }

        /* TOPBAR */
        .topbar {
            min-height: 76px;
            background: #fff;
            border-bottom: 1px solid #e9edf3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 7%;
            gap: 15px;
            position: relative;
            z-index: 10;
        }

        /* BRAND LOGO SIPENA */
        .brand {
            display: flex;
            align-items: center;
            min-width: 0;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: transform .2s ease;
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

        /* STUDENT PROFILE */
        .student {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e8efff;
            color: #2457d6;
            font-weight: 800;
        }

        .student-info strong {
            display: block;
            font-size: 13px;
        }

        .student-info small {
            color: #8993a5;
            font-size: 11px;
        }

        /* MAIN CONTAINER */
        .container {
            max-width: 1050px;
            margin: 55px auto;
            padding: 0 22px;
        }

        /* WELCOME */
        .welcome {
            margin-bottom: 30px;
        }

        .welcome small {
            color: #2457d6;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .welcome h1 {
            margin-top: 10px;
            font-size: 30px;
            letter-spacing: -1px;
        }

        .welcome p {
            margin-top: 9px;
            color: #788397;
            font-size: 14px;
            line-height: 1.7;
        }

        .class-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 14px;
            padding: 8px 13px;
            background: #eaf0ff;
            color: #2457d6;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        /* NOTICE */
        .notice {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 17px;
            padding: 25px;
            display: flex;
            gap: 17px;
            margin-bottom: 30px;
            box-shadow: 0 5px 18px rgba(30, 60, 120, .025);
        }

        .notice-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            background: #fff4df;
            color: #d58a18;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .notice h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .notice p {
            font-size: 13px;
            color: #788397;
            line-height: 1.7;
        }

        /* SECTION HEADING */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-size: 18px;
        }

        .section-heading span {
            color: #8993a5;
            font-size: 12px;
        }

        /* SCHEDULE */
        .schedule-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .schedule-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 17px;
            padding: 23px;
            transition: .2s ease;
            box-shadow: 0 5px 18px rgba(30, 60, 120, .025);
        }

        .schedule-card:hover {
            border-color: #cbd8f7;
            box-shadow: 0 8px 25px rgba(30, 60, 120, .06);
            transform: translateY(-2px);
        }

        .schedule-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 18px;
        }

        .subject-label {
            display: inline-block;
            color: #2457d6;
            background: #edf2ff;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .schedule-card h3 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .schedule-card .exam-description {
            color: #8993a5;
            font-size: 12px;
            line-height: 1.6;
        }

        /* STATUS */
        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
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

        .status-cancelled {
            background: #fff0f0;
            color: #cf4444;
        }

        .status-locked {
            background: #fff0f0;
            color: #cf4444;
        }

        .status-resumable {
            background: #eaf0ff;
            color: #2457d6;
        }

        /* SCHEDULE DETAILS */
        .schedule-details {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            padding: 17px 0;
            border-top: 1px solid #edf0f5;
            border-bottom: 1px solid #edf0f5;
        }

        .detail-item small {
            display: block;
            color: #8993a5;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .detail-item strong {
            font-size: 12px;
            color: #26334b;
            font-weight: 700;
        }

        /* SCHEDULE FOOTER */
        .schedule-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }

        .token-info {
            color: #788397;
            font-size: 11px;
            line-height: 1.6;
        }

        .token-info strong {
            color: #26334b;
        }

        /* BUTTON */
        .exam-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            background: #2457d6;
            color: white;
            border-radius: 9px;
            padding: 11px 18px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s ease;
            text-decoration: none;
        }

        .exam-button:hover {
            background: #1946b8;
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
            border: 1px solid #e8edf5;
            border-radius: 17px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 65px;
            height: 65px;
            border-radius: 20px;
            background: #f0f4ff;
            color: #2457d6;
            display: grid;
            place-items: center;
            font-size: 27px;
            margin: 0 auto 18px;
        }

        .empty-state h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #8993a5;
            font-size: 13px;
            line-height: 1.7;
            max-width: 420px;
            margin: auto;
        }

        /* LOGOUT */
        .logout {
            border: 0;
            background: #fff1f1;
            color: #d34b4b;
            border-radius: 9px;
            padding: 10px 15px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .logout:hover {
            background: #ffe2e2;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #a0a9b8;
            font-size: 11px;
            padding: 35px 15px;
        }

        /* TABLET */
        @media (max-width: 900px) {
            .topbar {
                padding-left: 4%;
                padding-right: 4%;
            }

            .container {
                max-width: 100%;
            }
        }

        @media (max-width: 700px) {
            .schedule-details {
                grid-template-columns: repeat(2, 1fr);
                row-gap: 20px;
            }

            .schedule-top {
                flex-direction: column;
            }

            .schedule-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* MOBILE */
        @media (max-width: 600px) {
            .topbar {
                min-height: 66px;
                padding: 10px 18px;
            }

            .brand-logo {
                max-width: 145px;
                height: 42px;
            }

            .student {
                gap: 8px;
            }

            .student-info {
                display: none;
            }

            .avatar {
                width: 34px;
                height: 34px;
            }

            .logout {
                padding: 9px 11px;
                font-size: 11px;
            }

            .container {
                margin-top: 35px;
                padding: 0 16px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .welcome p {
                font-size: 13px;
            }

            .notice {
                padding: 18px;
                gap: 12px;
            }

            .notice-icon {
                width: 38px;
                height: 38px;
            }

            .notice p {
                font-size: 12px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .schedule-card {
                padding: 18px;
            }

            .schedule-footer form,
            .schedule-footer .exam-button {
                width: 100%;
            }

            .footer {
                padding: 25px 15px;
            }
        }

        @media (max-width: 380px) {
            .brand-logo {
                max-width: 125px;
                height: 38px;
            }

            .schedule-details {
                gap: 16px 8px;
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

    {{-- WELCOME --}}
    <section class="welcome">

        <small>Ruang Peserta Ujian</small>

        <h1>Halo, {{ $user->name }} 👋</h1>

        <p>
            Selamat datang di sistem ujian SIPENA.
            Berikut adalah jadwal ujian yang ditujukan untuk kelas kamu.
        </p>

        <div class="class-badge">
            <span>▣</span>
            Kelas: {{ $className ?? ($student->class_name ?? 'Belum terdaftar') }}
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

        <h2>Jadwal Ujian Saya</h2>

        <span>
            {{ isset($schedules) ? $schedules->count() : 0 }} jadwal ditemukan
        </span>

    </div>

    @if(isset($schedules) && $schedules->count() > 0)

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

                    <div class="schedule-top">

                        <div>

                            <span class="subject-label">
                                {{ $subjectName }}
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

                </article>

            @endforeach

        </section>

    @else

        {{-- EMPTY STATE --}}
        <section class="empty-state">

            <div class="empty-icon">▤</div>

            <h3>Belum Ada Jadwal Ujian</h3>

            <p>
                Belum ada jadwal ujian yang diterbitkan untuk kelas
                {{ $className ?? ($student->class_name ?? 'kamu') }}.
                Silakan periksa kembali setelah guru membuat dan menerbitkan jadwal ujian.
            </p>

        </section>

    @endif

</main>

<footer class="footer">
    © {{ date('Y') }} SIPENA — Sistem Penilaian dan Evaluasi Akademik
</footer>

</body>
</html>
