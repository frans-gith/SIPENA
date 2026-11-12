
@extends('layouts.app')

@section('title', 'Bank Soal')
@section('page-title', 'Bank Soal')

@section('content')

@php
    $daftarBank = $questionBanks ?? collect();
    $jumlahBank = $daftarBank->count();
    $jumlahAktif = $daftarBank->where('is_active', true)->count();
    $jumlahNonaktif = $jumlahBank - $jumlahAktif;
@endphp

<style>
    .bank-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172033;
    }

    .bank-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 18px;
        background: linear-gradient(120deg, #172554, #1e40af);
        color: white;
    }

    .bank-hero::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: -65px;
        top: -100px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .bank-hero h2 {
        margin: 0 0 9px;
        font-size: 25px;
        font-weight: 750;
        position: relative;
        z-index: 1;
    }

    .bank-hero p {
        margin: 0;
        max-width: 550px;
        color: #dbeafe;
        font-size: 13px;
        line-height: 1.7;
        position: relative;
        z-index: 1;
    }

    .hero-action {
        margin-top: 20px;
        position: relative;
        z-index: 1;
    }

    .btn-bank {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    .btn-bank-primary {
        background: #fff;
        color: #1e40af;
    }

    .btn-bank-primary:hover {
        background: #eff6ff;
        transform: translateY(-2px);
    }

    .bank-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .bank-stat {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 13px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .bank-stat-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .bank-stat-icon.blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .bank-stat-icon.green {
        background: #ecfdf5;
        color: #059669;
    }

    .bank-stat-icon.orange {
        background: #fff7ed;
        color: #ea580c;
    }

    .bank-stat small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .bank-stat strong {
        font-size: 23px;
        font-weight: 750;
        color: #172033;
    }

    .bank-panel {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        overflow: hidden;
    }

    .bank-panel-header {
        padding: 21px 23px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #edf0f5;
    }

    .bank-panel-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 750;
    }

    .bank-panel-header p {
        margin: 5px 0 0;
        font-size: 12px;
        color: #64748b;
    }

    .bank-toolbar {
        padding: 17px 23px;
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .bank-search {
        width: 320px;
        max-width: 100%;
        position: relative;
    }

    .bank-search input {
        width: 100%;
        height: 40px;
        padding: 0 13px 0 38px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        outline: none;
        font-size: 12px;
        background: #fff;
        box-sizing: border-box;
    }

    .bank-search input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.1);
    }

    .bank-search span {
        position: absolute;
        left: 13px;
        top: 10px;
        color: #94a3b8;
    }

    .bank-table-wrapper {
        overflow-x: auto;
    }

    .bank-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .bank-table th {
        padding: 14px 17px;
        text-align: left;
        font-size: 10px;
        font-weight: 750;
        color: #64748b;
        background: #f8fafc;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .bank-table td {
        padding: 17px;
        border-top: 1px solid #f0f2f6;
        font-size: 12px;
        color: #475569;
        vertical-align: middle;
    }

    .bank-table tbody tr:hover {
        background: #fafcff;
    }

    .bank-name {
        font-weight: 700;
        color: #172033;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .bank-description {
        font-size: 11px;
        color: #94a3b8;
        max-width: 250px;
        line-height: 1.5;
    }

    .bank-subject {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 10px;
        font-weight: 700;
    }

    .bank-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .bank-status.active {
        background: #ecfdf5;
        color: #047857;
    }

    .bank-status.inactive {
        background: #f1f5f9;
        color: #64748b;
    }

    .bank-status i {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .bank-difficulty {
        font-size: 11px;
        font-weight: 650;
        color: #475569;
    }

    .bank-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        border: 1px solid transparent;
        text-decoration: none;
        font-size: 14px;
        cursor: pointer;
        transition: .2s ease;
    }

    .action-view {
        color: #2563eb;
        background: #eff6ff;
    }

    .action-view:hover {
        background: #dbeafe;
    }

    .action-edit {
        color: #b7791f;
        background: #fffbeb;
    }

    .action-edit:hover {
        background: #fef3c7;
    }

    .action-delete {
        color: #dc2626;
        background: #fef2f2;
    }

    .action-delete:hover {
        background: #fee2e2;
    }

    .bank-empty {
        text-align: center;
        padding: 55px 20px !important;
    }

    .bank-empty-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 25px;
    }

    .bank-empty h4 {
        margin: 0 0 7px;
        color: #172033;
        font-size: 15px;
    }

    .bank-empty p {
        margin: 0 auto 17px;
        max-width: 350px;
        font-size: 12px;
        line-height: 1.6;
        color: #94a3b8;
    }

    .bank-footer {
        padding: 15px 23px;
        border-top: 1px solid #edf0f5;
        color: #94a3b8;
        font-size: 11px;
    }

    .bank-alert {
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
    }

    .bank-alert.success {
        color: #047857;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
    }

    .bank-alert.error {
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    @media(max-width: 768px) {
        .bank-stat-grid {
            grid-template-columns: 1fr;
        }

        .bank-hero {
            padding: 23px;
        }

        .bank-hero h2 {
            font-size: 21px;
        }

        .bank-panel-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .bank-toolbar {
            padding: 15px;
        }

        .bank-search {
            width: 100%;
        }
    }
</style>

<div class="bank-page">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bank-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bank-alert error">
            {{ session('error') }}
        </div>
    @endif

    {{-- HERO --}}
    <section class="bank-hero">
        <h2>Bank Soal</h2>

        <p>
            Kelola kumpulan soal ujian berdasarkan mata pelajaran.
            Buat bank soal, periksa kembali pertanyaan, dan persiapkan
            materi untuk pelaksanaan ujian digital.
        </p>

        <div class="hero-action">
            <a href="{{ route('guru.question-banks.create') }}"
               class="btn-bank btn-bank-primary">
                <span>＋</span>
                Buat Bank Soal
            </a>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="bank-stat-grid">

        <div class="bank-stat">
            <div class="bank-stat-icon blue">▤</div>
            <div>
                <small>Total Bank Soal</small>
                <strong>{{ $jumlahBank }}</strong>
            </div>
        </div>

        <div class="bank-stat">
            <div class="bank-stat-icon green">✓</div>
            <div>
                <small>Bank Soal Aktif</small>
                <strong>{{ $jumlahAktif }}</strong>
            </div>
        </div>

        <div class="bank-stat">
            <div class="bank-stat-icon orange">◷</div>
            <div>
                <small>Bank Soal Nonaktif</small>
                <strong>{{ $jumlahNonaktif }}</strong>
            </div>
        </div>

    </section>

    {{-- DAFTAR BANK SOAL --}}
    <section class="bank-panel">

        <div class="bank-panel-header">
            <div>
                <h3>Daftar Bank Soal</h3>
                <p>Seluruh bank soal yang terdaftar pada akun Anda.</p>
            </div>
        </div>

        <div class="bank-toolbar">
            <div class="bank-search">
                <span>⌕</span>
                <input type="text"
                       id="searchBank"
                       placeholder="Cari nama bank soal atau mata pelajaran...">
            </div>
        </div>

        <div class="bank-table-wrapper">
            <table class="bank-table">

                <thead>
                    <tr>
                        <th width="4%">No</th>
                        <th>Nama Bank Soal</th>
                        <th>Mata Pelajaran</th>
                        <th>Tingkat Kesulitan</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th width="130">Tindakan</th>
                    </tr>
                </thead>

                <tbody id="bankTableBody">

                    @forelse($daftarBank as $index => $bank)

                        <tr class="bank-row">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="bank-name">
                                    {{ $bank->name }}
                                </div>

                                <div class="bank-description">
                                    {{ $bank->description ?: 'Tidak ada deskripsi.' }}
                                </div>
                            </td>

                            <td>
                                <span class="bank-subject">
                                    {{ $bank->subject->name ?? 'Belum ditentukan' }}
                                </span>
                            </td>

                            <td>
                                <span class="bank-difficulty">
                                    {{ ucfirst($bank->difficulty ?? 'Umum') }}
                                </span>
                            </td>

                            <td>
                                @if($bank->is_active)
                                    <span class="bank-status active">
                                        <i></i> Aktif
                                    </span>
                                @else
                                    <span class="bank-status inactive">
                                        <i></i> Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $bank->created_at
                                    ? $bank->created_at->format('d M Y')
                                    : '-' }}
                            </td>

                            {{-- TINDAKAN --}}
                            <td>
                                <div class="bank-actions">

                                    {{-- LIHAT DETAIL --}}
                                    <a href="{{ route('guru.question-banks.show', $bank->id) }}"
                                       class="action-btn action-view"
                                       title="Lihat detail"
                                       aria-label="Lihat detail">
                                        ⌕
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('guru.question-banks.edit', $bank->id) }}"
                                       class="action-btn action-edit"
                                       title="Edit bank soal"
                                       aria-label="Edit bank soal">
                                        ✎
                                    </a>

                                    {{-- HAPUS --}}
                                    <form action="{{ route('guru.question-banks.destroy', $bank->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus bank soal {{ addslashes($bank->name) }}? Tindakan ini tidak dapat dibatalkan.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn action-delete"
                                                title="Hapus bank soal"
                                                aria-label="Hapus bank soal">
                                            ×
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="bank-empty">

                                <div class="bank-empty-icon">▤</div>

                                <h4>Belum Ada Bank Soal</h4>

                                <p>
                                    Anda belum membuat bank soal.
                                    Mulai dengan membuat bank soal pertama
                                    untuk menyimpan kumpulan pertanyaan ujian.
                                </p>

                                <a href="{{ route('guru.question-banks.create') }}"
                                   class="btn-bank"
                                   style="background:#2563eb;color:white;">
                                    ＋ Buat Bank Soal
                                </a>

                            </td>
                        </tr>

                    @endforelse

                    <tr id="bankNoResult" style="display:none;">
                        <td colspan="7" class="bank-empty">
                            Tidak ditemukan bank soal yang sesuai.
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

        <div class="bank-footer">
            Menampilkan {{ $jumlahBank }} bank soal.
        </div>

    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const search = document.getElementById('searchBank');
        const rows = document.querySelectorAll('.bank-row');
        const noResult = document.getElementById('bankNoResult');

        if (!search) return;

        search.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();
            let visible = 0;

            rows.forEach(function (row) {

                const match = row.textContent
                    .toLowerCase()
                    .includes(keyword);

                row.style.display = match ? '' : 'none';

                if (match) visible++;
            });

            if (noResult) {
                noResult.style.display =
                    visible === 0 && rows.length > 0 ? '' : 'none';
            }
        });

    });
</script>

@endsection
