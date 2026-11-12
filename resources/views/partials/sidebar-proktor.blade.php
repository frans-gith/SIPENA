
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i>CB</i>
        </div>
        <div>
            <h2>CBT<span>SEKOLAH</span></h2>
            <small>Sistem Ujian Digital</small>
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="avatar">P</div>
        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <small>Proktor Sistem</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="#" class="menu-item active">
        <span>▦</span> Beranda
    </a>

    <div class="menu-label">MANAJEMEN DATA</div>

    <a href="#" class="menu-item"><span>♙</span> Data Pengguna</a>
    <a href="#" class="menu-item"><span>▤</span> Data Kelas</a>
    <a href="#" class="menu-item"><span>▧</span> Mata Pelajaran</a>
    <a href="#" class="menu-item"><span>▣</span> Ruang Ujian</a>

    <div class="menu-label">MANAJEMEN UJIAN</div>

    <a href="#" class="menu-item"><span>▤</span> Paket Ujian</a>
    <a href="#" class="menu-item"><span>◷</span> Jadwal Ujian</a>
    <a href="#" class="menu-item"><span>♙</span> Jadwal Khusus Siswa</a>
    <a href="#" class="menu-item"><span>◉</span> Monitoring Ujian</a>
    <a href="#" class="menu-item"><span>▤</span> Hasil Ujian</a>
    <a href="#" class="menu-item"><span>▥</span> Laporan</a>

    <div class="sidebar-bottom">
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="menu-item logout-button" type="submit">
                <span>↪</span> Keluar Sistem
            </button>
        </form>
    </div>

</aside>
