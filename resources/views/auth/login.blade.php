
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Peserta | SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #103875;
            --navy-dark: #092956;
            --blue: #1762d5;
            --blue-light: #4288ee;
            --gold: #f2b83f;
            --text: #173866;
            --muted: #7285a3;
            --line: #dce7f7;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #edf3fc;
            color: var(--text);
        }

        button, input {
            font: inherit;
        }

        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #f4f8ff;
        }

        /* HEADER */

        .header {
            min-height: 112px;
            padding: 12px 5.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-bottom: 4px solid var(--blue);
            position: relative;
            z-index: 5;
        }

        .header::after {
            content: "";
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--gold) 0 8%, var(--blue) 8% 91%, var(--gold) 91%);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 20px;
            min-width: 0;
        }

        /* LOGO SMA, STIKOM, DAN SIPENA */

        .institution-logos {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
        }

        .institution-logo {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            flex-shrink: 0;
        }

        .institution-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .institution-logo.sipena-logo {
            width: 125px;
            height: 65px;
        }

        .brand-divider {
            width: 2px;
            height: 52px;
            background: #174b96;
            opacity: .8;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 31px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -1.2px;
            color: var(--navy);
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 600;
            margin-top: 6px;
            color: #557198;
        }

        .academic-year {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            border: 1px solid #d4e3fa;
            background: #f7faff;
            border-radius: 50px;
            color: var(--blue);
            flex-shrink: 0;
        }

        .academic-year svg {
            width: 25px;
            height: 25px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }

        .academic-year small {
            display: block;
            font-size: 10px;
            color: #7185a5;
        }

        .academic-year strong {
            display: block;
            font-size: 14px;
            color: var(--navy);
        }

        /* MAIN */

        .main {
            flex: 1;
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(390px, .8fr);
            min-height: 650px;
        }

        /* HERO */

        .hero {
            position: relative;
            min-height: 650px;
            display: flex;
            align-items: center;
            padding: 65px 8%;
            color: #fff;
            overflow: hidden;
            background:
                linear-gradient(
                    90deg,
                    rgba(5, 32, 72, .92) 0%,
                    rgba(8, 48, 99, .82) 48%,
                    rgba(12, 56, 111, .50) 100%
                ),
                url('https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1800&q=85')
                center / cover no-repeat;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 85% 15%, rgba(87, 153, 244, .28), transparent 35%),
                linear-gradient(0deg, rgba(5, 30, 68, .28), transparent 55%);
            pointer-events: none;
        }

        .hero::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 9px;
            background: linear-gradient(90deg, var(--gold), #ffd77b 28%, #7caef2 28%, #2c70d4);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 660px;
        }

        .intro-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 17px;
            border-radius: 50px;
            background: rgba(48, 125, 231, .88);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        .intro-label svg {
            width: 18px;
            height: 18px;
            stroke: white;
            fill: none;
            stroke-width: 2.5;
        }

        .hero h1 {
            max-width: 620px;
            font-size: clamp(38px, 4.3vw, 62px);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -2.5px;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero-description {
            max-width: 530px;
            margin-top: 25px;
            font-size: 14px;
            line-height: 1.9;
            color: rgba(255,255,255,.88);
        }

        /* FEATURES */

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin-top: 40px;
            max-width: 600px;
        }

        .feature {
            text-align: center;
            padding: 0 12px;
            border-right: 1px solid rgba(255,255,255,.35);
        }

        .feature:last-child {
            border: none;
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 12px;
            display: grid;
            place-items: center;
            background: rgba(255,255,255,.94);
            color: var(--blue);
            border-radius: 50%;
        }

        .feature-icon svg {
            width: 27px;
            height: 27px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .feature strong {
            display: block;
            font-size: 11px;
            line-height: 1.5;
            color: white;
        }

        /* LOGIN AREA */

        .login-area {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 8%;
            position: relative;
            background:
                radial-gradient(circle at 90% 90%, #e1edff, transparent 40%),
                #f4f8ff;
        }

        .login-card {
            width: 100%;
            max-width: 490px;
            padding: 38px 36px 30px;
            border-radius: 20px;
            background: #fff;
            border: 1px solid #e1eaf7;
            box-shadow: 0 18px 55px rgba(27, 70, 135, .13);
        }

        /* LOGO STIKOM DAN BRUDERAN DI ATAS LOGIN PESERTA */

        .login-institution-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            margin: 0 auto 22px;
        }

        .login-institution-logos img {
            width: 82px;
            height: 82px;
            object-fit: contain;
            display: block;
        }

        .card-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .card-heading h2 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--navy);
        }

        .card-heading p {
            margin-top: 9px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* ALERT */

        .alert {
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 11px;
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

        /* FORM */

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            color: #334c75;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .input-box {
            height: 53px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            border: 1px solid #d9e4f5;
            border-radius: 10px;
            background: #fbfcff;
            transition: .2s ease;
        }

        .input-box:focus-within {
            border-color: var(--blue-light);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(55, 119, 220, .09);
        }

        .input-box > svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            color: #5577aa;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .input-box input {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            color: #263d67;
            font-size: 12px;
            font-weight: 500;
        }

        .input-box input::placeholder {
            color: #9aaac3;
        }

        .toggle-password {
            flex-shrink: 0;
            border: none;
            background: transparent;
            color: #376bb3;
            cursor: pointer;
            font-size: 10px;
            font-weight: 800;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 3px 0 23px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            color: #657a9b;
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--blue);
        }

        .login-button {
            width: 100%;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 11px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(110deg, #123e83, #1762d5);
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 7px 18px rgba(21, 82, 203, .15);
            transition: .2s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(21, 82, 203, .23);
        }

        .login-button svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: white;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .login-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border-top: 1px solid #edf1f8;
            padding-top: 18px;
            margin-top: 21px;
        }

        .login-info svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            fill: none;
            stroke: #3478e9;
            stroke-width: 1.8;
        }

        .login-info p {
            color: #8798b2;
            font-size: 10px;
            line-height: 1.8;
        }

        /* FOOTER */

        .footer {
            min-height: 72px;
            padding: 15px 5.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            background: #103c7c;
            color: rgba(255,255,255,.85);
            font-size: 10px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-mark {
            width: 34px;
            height: 34px;
            border: 1px solid rgba(255,255,255,.5);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 17px;
        }

        .footer strong {
            color: white;
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .header {
                padding-left: 3%;
                padding-right: 3%;
            }

            .brand {
                gap: 13px;
            }

            .institution-logos {
                gap: 10px;
            }

            .institution-logo {
                width: 55px;
                height: 55px;
            }

            .institution-logo.sipena-logo {
                width: 105px;
                height: 55px;
            }

            .brand-name {
                font-size: 27px;
            }

            .brand-subtitle {
                font-size: 9px;
            }
        }

        @media (max-width: 1050px) {
            .header {
                padding: 0 35px;
            }

            .main {
                grid-template-columns: 1fr 410px;
            }

            .hero {
                padding: 50px 7%;
            }

            .login-area {
                padding: 40px 25px;
            }

            .login-card {
                padding: 32px 27px;
            }
        }

        @media (max-width: 820px) {
            .header {
                min-height: 90px;
                padding: 12px 25px;
            }

            .institution-logo {
                width: 46px;
                height: 46px;
            }

            .institution-logo.sipena-logo {
                width: 90px;
                height: 46px;
            }

            .institution-logos {
                gap: 7px;
            }

            .brand {
                gap: 10px;
            }

            .brand-divider {
                height: 42px;
            }

            .brand-name {
                font-size: 23px;
            }

            .brand-subtitle {
                font-size: 8px;
                max-width: 180px;
            }

            .academic-year {
                padding: 9px 13px;
            }

            .main {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: 550px;
                padding: 65px 8%;
            }

            .hero-content {
                max-width: 650px;
                margin: auto;
            }

            .login-area {
                padding: 55px 25px;
            }

            .login-card {
                max-width: 480px;
            }
        }

        @media (max-width: 520px) {
            .header {
                min-height: 78px;
                height: auto;
                padding: 10px 12px;
                gap: 8px;
            }

            .brand {
                gap: 7px;
                min-width: 0;
            }

            .institution-logos {
                gap: 4px;
            }

            .institution-logo {
                width: 34px;
                height: 38px;
            }

            .institution-logo.sipena-logo {
                width: 65px;
                height: 38px;
            }

            .brand-divider {
                height: 35px;
            }

            .brand-name {
                font-size: 17px;
                letter-spacing: -.6px;
            }

            .brand-subtitle {
                max-width: 115px;
                font-size: 6px;
                line-height: 1.4;
                margin-top: 3px;
            }

            .academic-year {
                gap: 5px;
                padding: 7px 8px;
            }

            .academic-year svg {
                width: 17px;
                height: 17px;
            }

            .academic-year small {
                font-size: 7px;
            }

            .academic-year strong {
                font-size: 9px;
            }

            .login-institution-logos {
                gap: 20px;
                margin-bottom: 18px;
            }

            .login-institution-logos img {
                width: 70px;
                height: 70px;
            }

            .hero {
                min-height: 500px;
                padding: 48px 23px;
            }

            .intro-label {
                font-size: 9px;
                padding: 8px 12px;
            }

            .hero h1 {
                font-size: 37px;
                letter-spacing: -1.7px;
            }

            .hero-description {
                font-size: 12px;
                margin-top: 18px;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
                gap: 25px 5px;
                margin-top: 32px;
            }

            .feature {
                border: none;
            }

            .feature-icon {
                width: 47px;
                height: 47px;
                margin-bottom: 8px;
            }

            .feature strong {
                font-size: 10px;
            }

            .login-area {
                padding: 35px 16px;
            }

            .login-card {
                padding: 29px 21px 24px;
                border-radius: 16px;
            }

            .card-heading h2 {
                font-size: 24px;
            }

            .card-heading p {
                font-size: 11px;
            }

            .footer {
                min-height: 65px;
                padding: 12px 18px;
                font-size: 8px;
            }

            .footer-mark {
                width: 28px;
                height: 28px;
            }
        }

        @media (max-width: 360px) {
            .institution-logo {
                width: 29px;
                height: 33px;
            }

            .institution-logo.sipena-logo {
                width: 55px;
                height: 33px;
            }

            .brand-subtitle {
                max-width: 95px;
                font-size: 5.5px;
            }

            .academic-year {
                padding: 6px;
            }

            .login-institution-logos img {
                width: 62px;
                height: 62px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- HEADER -->
    <header class="header">

        <div class="brand">

            <!-- LOGO INSTITUSI -->
            <div class="institution-logos">

                <!-- LOGO SMA BRUDERAN -->
                <div class="institution-logo">
                    <img
                        src="{{ asset('images/bruderan.jpg') }}"
                        alt="Logo SMA Bruderan Purwokerto"
                    >
                </div>

                <!-- LOGO STIKOM YOS SUDARSO -->
                <div class="institution-logo">
                    <img
                        src="{{ asset('images/stikom.png') }}"
                        alt="Logo STIKOM Yos Sudarso"
                    >
                </div>

                <!-- LOGO SIPENA -->
                <div class="institution-logo sipena-logo">
                    <img
                        src="{{ asset('images/sipena-icon.png') }}"
                        alt="Logo SIPENA"
                    >
                </div>

            </div>

            <div class="brand-divider"></div>

            <div>
                <div class="brand-name">SIPENA</div>
                <div class="brand-subtitle">
                    Sistem Informasi Penilaian dan Evaluasi Akademik
                </div>
            </div>

        </div>

        <div class="academic-year">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M16 3V7M8 3V7M3 10H21"/>
                <path d="M8 14H8.01M12 14H12.01M16 14H16.01M8 17H8.01M12 17H12.01"/>
            </svg>
            <div>
                <small>Tahun Ajaran</small>
                <strong>2026 / 2027</strong>
            </div>
        </div>

    </header>

    <!-- MAIN -->
    <main class="main">

        <!-- HERO / LEFT -->
        <section class="hero">

            <div class="hero-content">

                <div class="intro-label">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M7 12L10.5 15.5L17 8.5"/>
                    </svg>
                    PORTAL UJIAN SEKOLAH
                </div>

                <h1>
                    SIPENA
                    Untuk <span>Evaluasi Akademik</span>
                    yang Lebih Baik
                </h1>

                <p class="hero-description">
                    Platform ujian digital yang dirancang untuk mendukung
                    pelaksanaan evaluasi akademik secara terstruktur,
                    transparan, dan akuntabel.
                </p>

                <div class="features">

                    <div class="feature">
                        <div class="feature-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 3L20 6V11C20 16 16.5 19.5 12 21C7.5 19.5 4 16 4 11V6L12 3Z"/>
                                <path d="M8.5 12L11 14.5L16 9.5"/>
                            </svg>
                        </div>
                        <strong>Aman &amp;<br>Terpercaya</strong>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M13 2L4 14H11L10 22L20 9H13L13 2Z"/>
                            </svg>
                        </div>
                        <strong>Cepat &amp;<br>Efisien</strong>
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
                        <strong>Transparan &amp;<br>Akuntabel</strong>
                    </div>

                    <div class="feature">
                        <div class="feature-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="13" rx="2"/>
                                <path d="M8 21H16M12 17V21"/>
                            </svg>
                        </div>
                        <strong>Berbasis<br>Digital</strong>
                    </div>

                </div>

            </div>

        </section>

        <!-- LOGIN FORM -->
        <section class="login-area">

            <div class="login-card">

                <!-- LOGO STIKOM DAN SMA BRUDERAN -->
                <div class="login-institution-logos">

                    <img
                        src="{{ asset('images/stikom.png') }}"
                        alt="Logo STIKOM Yos Sudarso"
                    >

                    <img
                        src="{{ asset('images/bruderan.jpg') }}"
                        alt="Logo SMA Bruderan Purwokerto"
                    >

                </div>

                <div class="card-heading">
                    <h2>Login Peserta</h2>
                    <p>Masukkan akun Anda untuk mengakses<br>sistem ujian SIPENA.</p>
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
                                placeholder="Username / NIPD / NUPTK / NIP"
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

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                            >
                                LIHAT
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" name="remember" value="1">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="login-button">
                        <svg viewBox="0 0 24 24">
                            <path d="M10 17L15 12L10 7"/>
                            <path d="M15 12H3"/>
                            <path d="M12 3H19C20.1 3 21 3.9 21 5V19C21 20.1 20.1 21 19 21H12"/>
                        </svg>
                        Masuk Ujian
                    </button>

                </form>

                <div class="login-info">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11V16M12 8V8.1"/>
                    </svg>
                    <p>
                        Pastikan data akun Anda benar sebelum memulai.
                        Gunakan akun resmi yang telah diberikan oleh sekolah.
                        Jika mengalami kendala, hubungi administrator.
                    </p>
                </div>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-brand">
            <div class="footer-mark">✦</div>
            <span>
                <strong>SIPENA</strong> © {{ date('Y') }}
                · Sistem Informasi Penilaian dan Evaluasi Akademik
            </span>
        </div>

        <span>PORTAL UJIAN SEKOLAH</span>

    </footer>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {
        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';
        togglePassword.textContent = isHidden ? 'SEMBUNYIKAN' : 'LIHAT';
        togglePassword.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
</script>

</body>
</html>
