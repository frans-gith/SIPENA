
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon"><i>CB</i></div>
        <div>
            <h2>CBT<span>SEKOLAH</span></h2>
            <small>Sistem Ujian Digital</small>
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="avatar">S</div>
        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <small>Peserta Ujian</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="#" class="menu-item active">▦ &nbsp; Beranda</a>

    <div class="menu-label">AKADEMIK</div>

    <a href="#" class="menu-item">▤ &nbsp; Jadwal Ujian</a>
    <a href="#" class="menu-item">▣ &nbsp; Ujian Saya</a>
    <a href="#" class="menu-item">▥ &nbsp; Hasil Ujian</a>

    <div class="menu-label">INFORMASI</div>

    <a href="#" class="menu-item">◉ &nbsp; Panduan Ujian</a>

    <div class="sidebar-bottom">
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="menu-item logout-button" type="submit">
                ↪ &nbsp; Keluar Sistem
            </button>
        </form>
    </div>

</aside>
