
@extends('layouts.app')

@section('title', 'Beranda Siswa')
@section('page-title', 'Beranda Siswa')

@section('content')

<div class="welcome-section">
    <div>
        <span class="section-label">RUANG PESERTA UJIAN</span>
        <h2>Halo, {{ auth()->user()->name }}!</h2>
        <p>Selamat datang di ruang ujian digital. Persiapkan diri Anda.</p>
    </div>
</div>



    <div class="banner-decoration">SIPENA</div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon blue">▤</div>
        <span>Ujian Terjadwal</span>
        <h2>{{ $totalUjian ?? 0 }}</h2>
        <small>Seluruh jadwal Anda</small>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✓</div>
        <span>Ujian Selesai</span>
        <h2>{{ $ujianSelesai ?? 0 }}</h2>
        <small>Sudah dikumpulkan</small>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">◷</div>
        <span>Ujian Mendatang</span>
        <h2>{{ $ujianMendatang ?? 0 }}</h2>
        <small>Belum dimulai</small>
    </div>

</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3>Informasi Penting Ujian</h3>
            <p>Perhatikan ketentuan sebelum mengerjakan.</p>
        </div>
    </div>

    <div class="notice-list">
        <div>01. Pastikan perangkat dan koneksi internet stabil.</div>
        <div>02. Kerjakan ujian sesuai jadwal yang ditentukan.</div>
        <div>03. Jangan meninggalkan halaman ujian tanpa izin.</div>
        <div>04. Jika sesi terkunci, hubungi pengawas untuk mendapatkan token.</div>
    </div>
</div>

@endsection
