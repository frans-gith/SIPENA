
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

      <link rel="icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
<link rel="shortcut icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
<link rel="apple-touch-icon" href="{{ asset('images/sipena-icon.png') }}">
    <title>@yield('title', 'SIPENA') - SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/cbt.css') }}">

    @stack('styles')

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
        }

        body {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            font-family: 'DM Sans', sans-serif;
        }

        .app-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            max-width: 100%;
            overflow-x: clip;
        }

        .main-area {
            flex: 1 1 0%;
            width: 0;
            min-width: 0;
            max-width: 100%;
            display: flex;
            flex-direction: column;
            overflow-x: clip;
        }

        .page-content {
            flex: 1 1 auto;
            width: 100%;
            min-width: 0;
            max-width: 100%;
            padding: 24px;
            overflow-x: auto;
        }

        .page-content > * {
            max-width: 100%;
        }

        .page-content img,
        .page-content video,
        .page-content iframe {
            max-width: 100%;
        }

        .page-content table {
            max-width: 100%;
        }

        @media (max-width: 768px) {
            .app-container {
                display: flex;
                width: 100%;
                min-width: 0;
            }

            .main-area {
                width: 100%;
                min-width: 0;
            }

            .page-content {
                width: 100%;
                min-width: 0;
                padding: 16px;
            }
        }

        @media (max-width: 480px) {
            .page-content {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
    $role = $user->role ?? 'guest';
@endphp

<div class="app-container">

    @if(in_array($role, ['siswa', 'guru', 'pengawas', 'proktor']))
        @include('partials.sidebar-' . $role)
    @endif

    <div class="main-area">

        @include('partials.navbar')

        <main class="page-content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        @include('partials.footer')

    </div>

</div>

<script>
    const csrfElement = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfElement ? csrfElement.content : '';
</script>

@stack('scripts')

</body>
</html>
