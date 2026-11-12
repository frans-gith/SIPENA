
@extends('admin.layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<div class="admin-dashboard">

    <div class="welcome-section">
        <div>
            <span class="welcome-label">ADMINISTRATOR SIPENA</span>
            <h1>Selamat Datang, {{ $user->name }} 👋</h1>
            <p>Kelola dan pantau seluruh aktivitas sistem ujian sekolah melalui satu dashboard.</p>
        </div>

        <div class="date-card">
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            <strong>{{ now()->format('H:i') }}</strong>
        </div>
    </div>

    <div class="stat-grid">

        <div class="stat-card">
            <div class="stat-icon purple">♙</div>
            <div>
                <span>Total Siswa</span>
                <h2>{{ number_format($totalStudents, 0, ',', '.') }}</h2>
                <small>Data seluruh siswa</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">♧</div>
            <div>
                <span>Total Guru</span>
                <h2>{{ number_format($totalTeachers, 0, ',', '.') }}</h2>
                <small>Data seluruh guru</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">▤</div>
            <div>
                <span>Total Ujian</span>
                <h2>{{ number_format($totalExams, 0, ',', '.') }}</h2>
                <small>Paket ujian sekolah</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">◷</div>
            <div>
                <span>Ujian Berlangsung</span>
                <h2>{{ number_format($ongoingExams, 0, ',', '.') }}</h2>
                <small>Ujian sedang berjalan</small>
            </div>
        </div>

    </div>

    <div class="section-heading">
        <div>
            <h2>Pusat Administrasi</h2>
            <p>Akses cepat untuk mengelola sistem SIPENA.</p>
        </div>
    </div>

    <div class="management-grid">

        <a href="{{ route('admin.students.index') }}" class="management-card">
            <div class="management-icon purple">♙</div>
            <div>
                <h3>Manajemen Siswa</h3>
                <p>Kelola akun, identitas, dan data seluruh siswa.</p>
            </div>
            <span class="card-arrow">→</span>
        </a>

        <a href="#" class="management-card">
            <div class="management-icon blue">♧</div>
            <div>
                <h3>Manajemen Guru</h3>
                <p>Kelola akun guru dan hak akses sistem.</p>
            </div>
            <span class="card-arrow">→</span>
        </a>

        <a href="" class="management-card">
            <div class="management-icon orange">▤</div>
            <div>
                <h3>Monitoring Ujian</h3>
                <p>Pantau siswa yang belum mulai, sedang mengerjakan, dan selesai.</p>
            </div>
            <span class="card-arrow">→</span>
        </a>

        <a href="#" class="management-card">
            <div class="management-icon green">▣</div>
            <div>
                <h3>Data Ujian</h3>
                <p>Pantau paket ujian dan jadwal ujian seluruh guru.</p>
            </div>
            <span class="card-arrow">→</span>
        </a>

    </div>

    <div class="system-information">
        <div class="system-indicator"></div>
        <div>
            <strong>Sistem SIPENA Aktif</strong>
            <p>Administrator berhasil masuk ke panel pengelolaan.</p>
        </div>
    </div>

</div>

<style>
.admin-dashboard {
    display: flex;
    flex-direction: column;
    gap: 28px;
    color: #182338;
}

.welcome-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 30px;
    border-radius: 18px;
    background: linear-gradient(120deg, #172554, #263f78);
    color: white;
}

.welcome-label {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
    color: #a9c5ff;
}

.welcome-section h1 {
    margin: 12px 0 7px;
    font-size: 27px;
    font-weight: 800;
}

.welcome-section p {
    margin: 0;
    color: #d5def1;
    font-size: 13px;
}

.date-card {
    min-width: 150px;
    padding: 15px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 13px;
    background: rgba(255,255,255,.09);
    text-align: center;
}

.date-card span,
.date-card strong {
    display: block;
}

.date-card span {
    font-size: 11px;
    color: #d5def1;
}

.date-card strong {
    margin-top: 7px;
    font-size: 27px;
}

.stat-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 21px;
    background: white;
    border: 1px solid #e8edf4;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(20, 40, 80, .035);
}

.stat-icon,
.management-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 25px;
}

.stat-icon {
    width: 48px;
    height: 48px;
}

.purple {
    color: #7255d9;
    background: #f0ebff;
}

.blue {
    color: #3277d5;
    background: #eaf2ff;
}

.orange {
    color: #d88932;
    background: #fff3e5;
}

.green {
    color: #269b70;
    background: #e7f8f0;
}

.stat-card span {
    color: #718096;
    font-size: 12px;
    font-weight: 600;
}

.stat-card h2 {
    margin: 5px 0;
    font-size: 25px;
    font-weight: 800;
}

.stat-card small {
    color: #98a2b3;
    font-size: 10px;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-heading h2 {
    margin: 0;
    font-size: 19px;
    font-weight: 800;
}

.section-heading p {
    margin: 6px 0 0;
    color: #8993a4;
    font-size: 12px;
}

.management-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.management-card {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 22px;
    background: white;
    border: 1px solid #e8edf4;
    border-radius: 15px;
    color: inherit;
    text-decoration: none;
    transition: .2s ease;
}

.management-card:hover {
    transform: translateY(-3px);
    border-color: #b8c9ed;
    box-shadow: 0 10px 25px rgba(20, 40, 80, .07);
}

.management-icon {
    width: 53px;
    height: 53px;
}

.management-card h3 {
    margin: 0 0 6px;
    font-size: 14px;
    font-weight: 800;
}

.management-card p {
    margin: 0;
    color: #8792a3;
    font-size: 11px;
    line-height: 1.6;
}

.card-arrow {
    margin-left: auto;
    color: #8290a5;
    font-size: 23px;
}

.system-information {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 18px 20px;
    background: #effaf5;
    border: 1px solid #d8f1e5;
    border-radius: 13px;
}

.system-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #20ad75;
    box-shadow: 0 0 0 5px #d6f4e5;
}

.system-information strong {
    font-size: 12px;
    color: #16764f;
}

.system-information p {
    margin: 4px 0 0;
    color: #63927c;
    font-size: 11px;
}

@media (max-width: 900px) {
    .stat-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .welcome-section {
        align-items: flex-start;
        flex-direction: column;
    }

    .management-grid,
    .stat-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
