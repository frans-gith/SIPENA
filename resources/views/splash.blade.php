
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <title>SIPENA | Welcome</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            min-height: 100svh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            background:
                radial-gradient(
                    ellipse at 50% 45%,
                    #ffffff 0%,
                    #f5f9ff 65%,
                    #edf3fc 100%
                );
        }

        /* BACKGROUND EFFECT */
        .ambient {
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .22;
            pointer-events: none;
        }

        .ambient.blue {
            background: #2686ed;
            top: -160px;
            left: -100px;
            animation: ambientMove 7s ease-in-out infinite alternate;
        }

        .ambient.gold {
            background: #ffc02e;
            right: -150px;
            bottom: -170px;
            animation: ambientMove 8s ease-in-out infinite alternate-reverse;
        }

        /* MAIN CONTENT */
        .content {
            position: relative;
            z-index: 2;
            width: min(1000px, 94vw);
            text-align: center;
            animation: entrance 1.1s cubic-bezier(.2, .8, .2, 1) both;
        }

        /* LOGO */
        .logo-wrap {
            position: relative;
            width: 100%;
            animation: logoFloat 4s ease-in-out 1s infinite;
        }

        .logo {
            display: block;
            width: 100%;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 18px 28px rgba(24, 68, 130, .09));
            animation: logoReveal 1.5s cubic-bezier(.2, .8, .2, 1) both;
        }

        /* SHINE EFFECT */
        .shine {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .shine::after {
            content: "";
            position: absolute;
            top: 0;
            left: -40%;
            width: 25%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, .7),
                transparent
            );
            transform: skewX(-20deg);
            animation: shine 2s 1.1s ease-in-out forwards;
        }

        /* LOADING */
        .loading-area {
            margin: 8px auto 0;
            width: 190px;
            animation: fadeUp 1s .8s both;
        }

        .loading-line {
            height: 3px;
            background: #e4eaf3;
            border-radius: 20px;
            overflow: hidden;
        }

        .loading-line span {
            display: block;
            width: 0;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(
                90deg,
                #0755aa,
                #168ce9,
                #f8ae18
            );
            animation: loading 8s linear forwards;
        }

        .loading-text {
            margin-top: 12px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #71829a;
        }

        /* COPYRIGHT */
        .copyright {
            position: absolute;
            bottom: 25px;
            width: 100%;
            text-align: center;
            color: #9aa8bb;
            font-size: 11px;
            letter-spacing: 1px;
        }

        /* ANIMATIONS */
        @keyframes entrance {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes logoReveal {
            from {
                opacity: 0;
                transform: scale(.88) translateY(24px);
                filter: blur(8px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
                filter: blur(0);
            }
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-7px);
            }
        }

        @keyframes shine {
            from {
                left: -40%;
            }
            to {
                left: 120%;
            }
        }

        @keyframes loading {
            from {
                width: 0;
            }
            to {
                width: 100%;
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes ambientMove {
            from {
                transform: scale(.85);
            }
            to {
                transform: scale(1.2);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .content {
                width: 96vw;
            }

            .loading-area {
                margin-top: 0;
            }

            .copyright {
                font-size: 9px;
                padding: 0 12px;
            }

            .ambient {
                width: 250px;
                height: 250px;
            }
        }

        /* REDUCE MOTION */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body data-login-url="{{ route('login') }}">

    <!-- BACKGROUND -->
    <div class="ambient blue"></div>
    <div class="ambient gold"></div>

    <!-- MAIN CONTENT -->
    <main class="content">

        <!-- LOGO SIPENA -->
        <div class="logo-wrap">
            <img
                src="{{ asset('images/sipena-icon.png') }}"
                alt="SIPENA - Sistem Informasi Penilaian dan Evaluasi Akademik"
                class="logo"
            >

            <div class="shine"></div>
        </div>

        <!-- LOADING BAR -->
        <div class="loading-area">
            <div class="loading-line">
                <span></span>
            </div>

            <p class="loading-text">
                MEMUAT SIPENA
            </p>
        </div>

    </main>

    <!-- COPYRIGHT -->
    <footer class="copyright">
        © {{ date('Y') }} SIPENA · Sistem Informasi Penilaian dan Evaluasi Akademik
    </footer>

    <!-- REDIRECT AFTER LOADING -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const loginUrl = document.body.dataset.loginUrl;

            // Tunggu 8 detik sampai loading selesai
            window.setTimeout(function () {
                window.location.replace(loginUrl);
            }, 8000);

        });
    </script>

</body>
</html>
