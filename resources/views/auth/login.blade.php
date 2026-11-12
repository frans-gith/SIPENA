
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102c60;
            --navy-light: #193f79;
            --blue: #1454d9;
            --blue-light: #3677ed;
            --muted: #7183a5;
            --line: #dce6f7;
            --background: #eef4ff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            background:
                radial-gradient(ellipse at 10% 10%, #ffffff 0%, transparent 40%),
                linear-gradient(135deg, #eaf2ff 0%, #f4f7ff 55%, #e4edff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            overflow-x: hidden;
        }

        button, input {
            font-family: inherit;
        }

        .page {
            width: 100%;
            max-width: 1320px;
            min-height: 720px;
            background: rgba(255,255,255,.34);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 23px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(38, 70, 130, .12);
        }

        /* DECORATIVE BACKGROUND */

        .background-circle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .circle-one {
            width: 560px;
            height: 560px;
            background: rgba(255,255,255,.45);
            right: -180px;
            top: -260px;
        }

        .circle-two {
            width: 430px;
            height: 430px;
            border: 1px solid rgba(74, 132, 220, .12);
            right: 35%;
            bottom: -260px;
        }

        /* HEADER */

        .header {
            position: relative;
            z-index: 3;
            height: 105px;
            padding: 0 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-logo {
            width: 51px;
            height: 51px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.8px;
            color: #102e67;
        }

        .brand-subtitle {
            font-size: 9px;
            color: #58749e;
            margin-top: 3px;
            font-weight: 600;
        }

        .header-links {
            display: flex;
            align-items: center;
            gap: 27px;
            font-size: 10px;
            font-weight: 700;
            color: #3b5787;
        }

        .header-links span {
            position: relative;
        }

        .header-links span:not(:last-child)::after {
            content: "";
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: #8ca4cc;
            position: absolute;
            right: -16px;
            top: 5px;
        }

        /* MAIN CONTENT */

        .main {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 430px;
            gap: 55px;
            align-items: center;
            padding: 5px 58px 95px;
            min-height: 540px;
        }

        /* LEFT SIDE */

        .left-content {
            max-width: 590px;
            padding-top: 15px;
        }

        .intro-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #2562cb;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .intro-label::before {
            content: "";
            width: 24px;
            height: 2px;
            background: #3778e9;
        }

        .left-content h1 {
            font-size: clamp(35px, 4vw, 48px);
            line-height: 1.19;
            letter-spacing: -2px;
            font-weight: 800;
            max-width: 510px;
            color: #12356f;
        }

        .left-content h1 span {
            color: #2868d8;
        }

        .left-description {
            color: #647b9f;
            font-size: 12px;
            line-height: 1.9;
            max-width: 430px;
            margin-top: 18px;
        }

        /* ILLUSTRATION */

        .illustration {
            position: relative;
            width: 100%;
            max-width: 500px;
            height: 255px;
            margin-top: 25px;
        }

        .illustration-glow {
            position: absolute;
            width: 350px;
            height: 220px;
            border-radius: 50%;
            background: rgba(113, 168, 246, .16);
            filter: blur(35px);
            left: 50px;
            top: 20px;
        }

        .illustration svg {
            width: 100%;
            height: 100%;
            position: relative;
            z-index: 1;
            overflow: visible;
        }

        .features {
            display: flex;
            gap: 32px;
            margin-top: 5px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .feature-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            color: #225cc3;
        }

        .feature-icon svg {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.6;
        }

        .feature-text strong {
            display: block;
            font-size: 10px;
            font-weight: 800;
            color: #244779;
        }

        .feature-text small {
            display: block;
            color: #8294b0;
            font-size: 9px;
            margin-top: 3px;
        }

        /* LOGIN CARD */

        .login-card {
            position: relative;
            z-index: 3;
            background: rgba(255,255,255,.94);
            border: 1px solid #e7eefb;
            border-radius: 17px;
            padding: 37px 34px 30px;
            box-shadow: 0 18px 55px rgba(45, 81, 146, .12);
            width: 100%;
        }

        .card-heading {
            margin-bottom: 28px;
        }

        .card-heading h2 {
            font-size: 25px;
            font-weight: 800;
            color: #142f62;
            letter-spacing: -.8px;
        }

        .card-heading p {
            font-size: 11px;
            color: #7c8daa;
            line-height: 1.8;
            margin-top: 9px;
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            color: #334c75;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .input-box {
            display: flex;
            align-items: center;
            gap: 11px;
            height: 48px;
            padding: 0 13px;
            border: 1px solid #dce5f5;
            border-radius: 8px;
            background: #fbfcff;
            transition: .2s ease;
        }

        .input-box:focus-within {
            border-color: #3978e8;
            box-shadow: 0 0 0 3px rgba(57, 120, 232, .09);
            background: #fff;
        }

        .input-box svg {
            width: 17px;
            height: 17px;
            color: #6883af;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #263d67;
            font-size: 11px;
            font-weight: 500;
        }

        .input-box input::placeholder {
            color: #9aaac3;
        }

        .toggle-password {
            border: none;
            background: none;
            color: #5273a6;
            cursor: pointer;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2px 0 24px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 10px;
            color: #667b9d;
            cursor: pointer;
        }

        .remember input {
            accent-color: #1756cf;
            width: 14px;
            height: 14px;
        }

        .forgot {
            color: #1b5ed2;
            text-decoration: none;
            font-size: 10px;
            font-weight: 700;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        .login-button {
            height: 49px;
            width: 100%;
            border: none;
            border-radius: 8px;
            background: #1552cb;
            color: white;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: .2s ease;
        }

        .login-button:hover {
            background: #1044ad;
            box-shadow: 0 7px 18px rgba(21, 82, 203, .2);
        }

        .login-button svg {
            width: 17px;
            height: 17px;
            stroke: white;
            fill: none;
            stroke-width: 2;
        }

        .login-info {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 17px 0 0;
            margin-top: 19px;
            border-top: 1px solid #edf1f8;
        }

        .login-info svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            stroke: #3478e9;
            fill: none;
            stroke-width: 1.8;
        }

        .login-info p {
            color: #8a9ab4;
            font-size: 9px;
            line-height: 1.7;
        }

        .alert {
            padding: 11px 13px;
            border-radius: 7px;
            font-size: 10px;
            line-height: 1.6;
            margin-bottom: 17px;
        }

        .alert-error {
            color: #a42c3d;
            background: #fff0f1;
            border: 1px solid #f8d4d8;
        }

        .alert-success {
            color: #087c53;
            background: #e9f9f0;
            border: 1px solid #ccefdc;
        }

        /* BOTTOM */

        .bottom-decoration {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 75px;
            overflow: hidden;
            pointer-events: none;
        }

        .bottom-decoration svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .footer {
            position: absolute;
            z-index: 4;
            bottom: 0;
            left: 0;
            right: 0;
            min-height: 42px;
            padding: 0 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #7186a8;
            font-size: 9px;
        }

        .footer strong {
            color: #365985;
        }

        /* RESPONSIVE */

        @media (max-width: 1050px) {
            .header {
                padding: 0 35px;
            }

            .main {
                padding-left: 35px;
                padding-right: 35px;
                grid-template-columns: 1fr 390px;
                gap: 30px;
            }

            .footer {
                padding: 0 35px;
            }

            .illustration {
                height: 220px;
            }
        }

        @media (max-width: 820px) {
            body {
                padding: 15px;
            }

            .page {
                min-height: auto;
            }

            .header {
                height: 85px;
                padding: 0 25px;
            }

            .header-links {
                display: none;
            }

            .main {
                grid-template-columns: 1fr;
                padding: 25px 25px 100px;
                gap: 35px;
            }

            .left-content {
                max-width: 600px;
                margin: auto;
                width: 100%;
            }

            .left-content h1 {
                font-size: 36px;
            }

            .illustration {
                max-width: 460px;
                margin: 20px auto 0;
            }

            .features {
                justify-content: center;
                flex-wrap: wrap;
            }

            .login-card {
                max-width: 460px;
                margin: auto;
            }

            .footer {
                padding: 0 25px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 0;
                background: white;
            }

            .page {
                border-radius: 0;
                border: none;
            }

            .header {
                padding: 0 20px;
                height: 75px;
            }

            .brand-logo {
                width: 43px;
                height: 43px;
            }

            .brand-name {
                font-size: 21px;
            }

            .main {
                padding: 25px 20px 100px;
            }

            .left-content h1 {
                font-size: 31px;
            }

            .left-description {
                font-size: 11px;
            }

            .illustration {
                height: 190px;
            }

            .features {
                gap: 15px;
            }

            .feature {
                gap: 5px;
            }

            .feature-text strong {
                font-size: 9px;
            }

            .feature-text small {
                font-size: 8px;
            }

            .login-card {
                padding: 29px 22px 24px;
            }

            .footer {
                padding: 0 20px;
                font-size: 8px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="background-circle circle-one"></div>
    <div class="background-circle circle-two"></div>

    <!-- HEADER -->
    <header class="header">

        <div class="brand">

            <svg class="brand-logo" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M32 4L36 14L32 22L28 14L32 4Z" fill="#F4B72E"/>
                <path d="M32 19C32 19 39 27 38 34C37 39 33 42 32 42C31 42 27 39 26 34C25 27 32 19 32 19Z" fill="#EBAF2D"/>
                <path d="M8 26L29 38V53L8 41V26Z" fill="#2F75D8"/>
                <path d="M56 26L35 38V53L56 41V26Z" fill="#174A9D"/>
                <path d="M8 26L29 38L32 36L35 38L56 26L32 14L8 26Z" fill="#5E9BE9"/>
                <path d="M7 31V44L29 57V44L7 31Z" fill="#1C55AC"/>
                <path d="M57 31V44L35 57V44L57 31Z" fill="#123E85"/>
                <path d="M13 46L29 55V59L13 50V46Z" fill="#6BA4ED"/>
                <path d="M51 46L35 55V59L51 50V46Z" fill="#3978CE"/>
            </svg>

            <div>
                <div class="brand-name">SIPENA</div>
                <div class="brand-subtitle">Sistem Penilaian dan Evaluasi Akademik</div>
            </div>

        </div>

        <div class="header-links">
            <span>Belajar</span>
            <span>Berprestasi</span>
            <span>Maju Bersama</span>
        </div>

    </header>

    <!-- MAIN -->
    <main class="main">

        <!-- LEFT CONTENT -->
        <section class="left-content">

            <div class="intro-label">
                Portal Ujian Digital Sekolah
            </div>

            <h1>
                SIPENA
                <span>Untuk Evaluasi Akademik yang Lebih Baik.</span>
            </h1>

            <p class="left-description">
                Platform ujian digital yang dirancang untuk mendukung
                pelaksanaan evaluasi akademik secara terstruktur,
                transparan, dan akuntabel.
            </p>

            <!-- ILLUSTRATION -->
            <div class="illustration">

                <div class="illustration-glow"></div>

                <svg viewBox="0 0 520 270" xmlns="http://www.w3.org/2000/svg">

                    <defs>
                        <linearGradient id="laptopBody" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#FFFFFF"/>
                            <stop offset="100%" stop-color="#B9D1F1"/>
                        </linearGradient>

                        <linearGradient id="screen" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#183F83"/>
                            <stop offset="100%" stop-color="#3977D5"/>
                        </linearGradient>

                        <linearGradient id="book" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#4D8CE4"/>
                            <stop offset="100%" stop-color="#1F57AC"/>
                        </linearGradient>

                        <filter id="shadow">
                            <feGaussianBlur stdDeviation="7"/>
                        </filter>
                    </defs>

                    <!-- Ground shadow -->
                    <ellipse cx="258" cy="235" rx="190" ry="17" fill="#7FA9E5" opacity=".18" filter="url(#shadow)"/>

                    <!-- Decorative circles -->
                    <circle cx="250" cy="120" r="102" fill="#DCEAFF" opacity=".65"/>
                    <circle cx="250" cy="120" r="80" stroke="#A8C7F4" stroke-width="1" stroke-dasharray="4 7" fill="none" opacity=".7"/>

                    <!-- Small sparkle -->
                    <path d="M105 72L110 85L123 90L110 95L105 108L100 95L87 90L100 85L105 72Z" fill="#78A7EB"/>
                    <path d="M390 40L394 50L404 54L394 58L390 68L386 58L376 54L386 50L390 40Z" fill="#F0B94D"/>

                    <!-- Books -->
                    <g transform="translate(65 170)">
                        <path d="M0 27L92 5L121 18L29 42L0 27Z" fill="#184B98"/>
                        <path d="M0 27V43L29 59V42L0 27Z" fill="#3977C7"/>
                        <path d="M29 42L121 18V35L29 59V42Z" fill="#B8D0EF"/>
                        <path d="M8 15L98 -7L123 6L32 30L8 15Z" fill="#F5B94D"/>
                        <path d="M8 15V27L32 42V30L8 15Z" fill="#E5A737"/>
                        <path d="M32 30L123 6V18L32 42V30Z" fill="#FFE3A4"/>
                    </g>

                    <!-- Laptop screen -->
                    <g transform="translate(150 60)">
                        <path d="M30 0H240C245 0 249 4 249 9V151H21V9C21 4 25 0 30 0Z" fill="#173C77"/>
                        <rect x="29" y="8" width="212" height="133" rx="5" fill="url(#screen)"/>
                        <rect x="42" y="20" width="186" height="110" rx="4" fill="#F8FBFF"/>

                        <!-- Interface header -->
                        <rect x="42" y="20" width="186" height="22" rx="4" fill="#E7F0FF"/>
                        <circle cx="53" cy="31" r="3" fill="#4380D8"/>
                        <circle cx="63" cy="31" r="3" fill="#80A8E3"/>
                        <circle cx="73" cy="31" r="3" fill="#B5C9E8"/>

                        <rect x="54" y="51" width="70" height="7" rx="3.5" fill="#244E8C"/>
                        <rect x="54" y="64" width="128" height="4" rx="2" fill="#D5E0F1"/>

                        <!-- Questions -->
                        <rect x="54" y="78" width="154" height="14" rx="3" fill="#F0F5FC"/>
                        <circle cx="63" cy="85" r="3" fill="#3D79D5"/>
                        <rect x="72" y="82" width="70" height="5" rx="2" fill="#AABCD8"/>

                        <rect x="54" y="98" width="154" height="14" rx="3" fill="#F0F5FC"/>
                        <circle cx="63" cy="105" r="3" fill="#3D79D5"/>
                        <rect x="72" y="102" width="90" height="5" rx="2" fill="#AABCD8"/>

                        <!-- Laptop base -->
                        <path d="M10 151H260L283 169C286 172 283 176 278 176H-8C-13 176 -16 172 -12 169L10 151Z" fill="url(#laptopBody)"/>
                        <path d="M102 153H166L161 160H107L102 153Z" fill="#A7BEDD"/>
                        <path d="M-5 170H278" stroke="#FFFFFF" stroke-width="2" opacity=".8"/>
                    </g>

                    <!-- Clock -->
                    <g transform="translate(388 105)">
                        <circle cx="45" cy="45" r="43" fill="#FFFFFF" stroke="#B8D1F3" stroke-width="5"/>
                        <circle cx="45" cy="45" r="34" fill="#F4F8FF" stroke="#D9E7FA" stroke-width="1.5"/>
                        <path d="M45 23V45L60 55" stroke="#1D5AB5" stroke-width="4" stroke-linecap="round"/>
                        <circle cx="45" cy="45" r="4" fill="#1D5AB5"/>
                        <path d="M45 8V13M82 45H77M45 82V77M8 45H13" stroke="#7D9FCB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M28 0H62" stroke="#3477D4" stroke-width="6" stroke-linecap="round"/>
                    </g>

                    <!-- Floating check -->
                    <g transform="translate(370 205)">
                        <circle cx="20" cy="20" r="20" fill="#FFFFFF" stroke="#D5E5FA"/>
                        <circle cx="20" cy="20" r="13" fill="#E5F8EF"/>
                        <path d="M13 20L18 25L28 15" stroke="#24A36B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>

                </svg>

            </div>

            <!-- FEATURES -->
            <div class="features">

                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 3L20 6V11C20 16 16.5 19.5 12 21C7.5 19.5 4 16 4 11V6L12 3Z"/>
                            <path d="M8.5 12L11 14.5L16 9.5"/>
                        </svg>
                    </div>
                    <div class="feature-text">
                        <strong>Transparan</strong>
                        <small>Proses terstruktur</small>
                    </div>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 3L19 7V17L12 21L5 17V7L12 3Z"/>
                            <path d="M8 12L11 15L16 9"/>
                        </svg>
                    </div>
                    <div class="feature-text">
                        <strong>Terpercaya</strong>
                        <small>Akses terlindungi</small>
                    </div>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M4 20V11H9V20"/>
                            <path d="M10 20V5H15V20"/>
                            <path d="M16 20V9H21V20"/>
                            <path d="M2 20H22"/>
                        </svg>
                    </div>
                    <div class="feature-text">
                        <strong>Profesional</strong>
                        <small>Evaluasi akademik</small>
                    </div>
                </div>

            </div>

        </section>

        <!-- LOGIN FORM -->
        <section class="login-card">

            <div class="card-heading">
                <h2>Selamat Datang</h2>
                <p>Masuk ke akun SIPENA untuk melanjutkan ke ruang ujian.</p>
            </div>

            @if ($errors->has('login'))
                <div class="alert alert-error">
                    {{ $errors->first('login') }}
                </div>
            @endif

            @if ($errors->any() && !$errors->has('login'))
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="username">USERNAME / NOMOR INDUK</label>

                    <div class="input-box">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21C5 16.8 8 14 12 14C16 14 19 16.8 19 21"/>
                        </svg>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username atau nomor induk"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="field">
                    <label for="password">PASSWORD</label>

                    <div class="input-box">
                        <svg viewBox="0 0 24 24">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7A4 4 0 0 1 16 7V10"/>
                            <path d="M12 14V17"/>
                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button type="button" class="toggle-password" id="togglePassword">
                            LIHAT
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya
                    </label>

                    <a href="#" class="forgot" onclick="return false;">
                        Lupa password?
                    </a>
                </div>

                <button type="submit" class="login-button">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M8 12H16M12 8L16 12L12 16"/>
                    </svg>
                    Masuk ke SIPENA
                </button>

            </form>

            <div class="login-info">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11V16M12 8V8.1"/>
                </svg>

                <p>
                    Gunakan akun resmi yang telah diberikan oleh sekolah.
                    Jika mengalami kendala saat masuk, hubungi administrator.
                </p>
            </div>

        </section>

    </main>

    <!-- BOTTOM DECORATION -->
    <div class="bottom-decoration">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 55L40 55L40 35L65 35L65 55L105 55L105 22L130 22L130 55L170 55L170 42L205 42L205 55L250 55L250 27L275 27L275 55L330 55L330 40L370 40L370 55L430 55L430 20L460 20L460 55L520 55L520 35L550 35L550 55L610 55L610 43L645 43L645 55L700 55L700 27L730 27L730 55L790 55L790 38L825 38L825 55L890 55L890 20L920 20L920 55L970 55L970 35L1005 35L1005 55L1060 55L1060 25L1090 25L1090 55L1140 55L1140 42L1175 42L1175 55L1230 55L1230 30L1260 30L1260 55L1320 55L1320 40L1355 40L1355 55L1440 55V90H0V55Z" fill="#C8DAF5" opacity=".3"/>
            <path d="M0 68H1440V90H0V68Z" fill="#D9E6F8" opacity=".5"/>
        </svg>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <span>© {{ date('Y') }} <strong>SIPENA</strong>. Sistem Penilaian dan Evaluasi Akademik.</span>
        <span>Portal Ujian Sekolah</span>
    </footer>

</div>

<script>
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');

    toggle.addEventListener('click', function () {
        const hidden = password.type === 'password';

        password.type = hidden ? 'text' : 'password';
        toggle.textContent = hidden ? 'SEMBUNYIKAN' : 'LIHAT';
    });
</script>

</body>
</html>
