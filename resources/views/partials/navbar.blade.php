
<header class="topbar">

    <div class="topbar-left">
        <button class="mobile-menu" type="button" onclick="document.querySelector('.sidebar').classList.toggle('show')">
            ☰
        </button>

        <div>
            <h3>@yield('page-title', 'Beranda')</h3>
            <p>Sistem Ujian Digital Sekolah</p>
        </div>
    </div>

    <div class="topbar-right">

        <div class="topbar-date">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>

        <div class="notification">
            <span>♧</span>
        </div>

        <div class="topbar-user">
            <div class="avatar small-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ ucfirst($role) }}</small>
            </div>
        </div>

    </div>

</header>
