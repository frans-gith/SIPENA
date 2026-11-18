
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

     <link rel="icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
     <link rel="shortcut icon" type="image/png" href="{{ asset('images/sipena-icon.png') }}?v=2">
     <link rel="apple-touch-icon" href="{{ asset('images/sipena-icon.png') }}">
    <title>@yield('title', 'Ujian Siswa') - SIPENA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/cbt.css') }}">

    @stack('styles')
</head>
<body>

    <main style="min-height:100vh;">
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

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    </script>

    @stack('scripts')

</body>
</html>
