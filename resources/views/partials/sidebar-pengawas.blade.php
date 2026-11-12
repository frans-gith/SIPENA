
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon"><i>CB</i></div>
        <div>
            <h2>CBT<span>SEKOLAH</span></h2>
            <small>Sistem Ujian Digital</small>
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="avatar">P</div>
        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <small>Pengawas Ujian</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="#" class="menu-item active">▦ &nbsp; Beranda</a>

    <div class="menu-label">PENGAWASAN</div>

    <a href="#" class="menu-item">◉ &nbsp; Monitoring Ujian</a>
    <a href="#" class="menu-item">♙ &nbsp; Peserta Ujian</a>
    <a href="#" class="menu-item">▣ &nbsp; Ruang Ujian</a>
    <a href="#" class="menu-item">🔒 &nbsp; Sesi Terkunci</a>
    <a href="#" class="menu-item">▤ &nbsp; Riwayat Aktivitas</a>

    <div class="sidebar-bottom">
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="menu-item logout-button" type="submit">
                ↪ &nbsp; Keluar Sistem
            </button>
        </form>
    </div>

</aside>
