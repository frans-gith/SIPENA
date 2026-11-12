
@extends('layouts.app')

@section('title', 'Beranda Proktor')
@section('page-title', 'Beranda Proktor')

@section('content')

<div class="welcome-section">
    <div>
        <span class="section-label">PUSAT KENDALI SISTEM</span>
        <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
        <p>Berikut ringkasan aktivitas sistem ujian hari ini.</p>
    </div>

    <div class="welcome-date">
        {{ now()->translatedFormat('d F Y') }}
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon blue">♙</div>
        <span>Total Siswa</span>
        <h2>{{ $totalSiswa ?? 0 }}</h2>
        <small>Peserta terdaftar</small>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">▤</div>
        <span>Total Guru</span>
        <h2>{{ $totalGuru ?? 0 }}</h2>
        <small>Guru terdaftar</small>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">▣</div>
        <span>Ujian Aktif</span>
        <h2>{{ $ujianAktif ?? 0 }}</h2>
        <small>Ujian berlangsung</small>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">🔒</div>
        <span>Sesi Terkunci</span>
        <h2>{{ $sesiTerkunci ?? 0 }}</h2>
        <small>Memerlukan pemeriksaan</small>
    </div>

</div>

<div class="content-grid">

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3>Jadwal Ujian Hari Ini</h3>
                <p>Daftar pelaksanaan ujian</p>
            </div>
            <a href="#" class="text-link">Lihat semua</a>
        </div>

        <div class="empty-state">
            <div class="empty-icon">▤</div>
            <h4>Belum ada data jadwal</h4>
            <p>Jadwal ujian akan ditampilkan di sini.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3>Aktivitas Sistem</h3>
                <p>Ringkasan aktivitas terbaru</p>
            </div>
        </div>

        <div class="empty-state">
            <div class="empty-icon">◷</div>
            <h4>Belum ada aktivitas</h4>
            <p>Aktivitas sistem akan muncul di sini.</p>
        </div>
    </div>

</div>

@endsection
