@extends('admin.layouts.app')

@section('title', 'Manajemen Akun Guru')
@section('page-title', 'Manajemen Akun Guru')

@section('content')

<style>
    .teacher-page {
        padding: 4px 0 30px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .page-heading h1 {
        font-size: 25px;
        font-weight: 750;
        color: #17233c;
        margin: 0 0 6px;
    }

    .page-heading p {
        color: #8490a5;
        font-size: 13px;
        margin: 0;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        background: #3157d5;
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        border: none;
        transition: .2s;
    }

    .btn-primary:hover {
        background: #2445b5;
        transform: translateY(-1px);
    }

    .alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-success {
        background: #e9f9ef;
        color: #187443;
        border: 1px solid #c9efd7;
    }

    .alert-error {
        background: #fff0f0;
        color: #b42318;
        border: 1px solid #ffd5d5;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 19px;
        box-shadow: 0 3px 12px rgba(20, 35, 65, .035);
    }

    .stat-label {
        color: #8792a5;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .stat-value {
        color: #1d2a43;
        font-size: 27px;
        font-weight: 750;
    }

    .stat-description {
        color: #a0a9b8;
        font-size: 11px;
        margin-top: 5px;
    }

    .content-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(20, 35, 65, .035);
        overflow: hidden;
    }

    .filter-section {
        padding: 19px;
        border-bottom: 1px solid #edf0f5;
    }

    .filter-form {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) 190px auto auto;
        gap: 10px;
    }

    .filter-form input,
    .filter-form select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #e1e6ef;
        border-radius: 8px;
        outline: none;
        color: #344054;
        font-size: 12px;
        background: white;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #3157d5;
    }

    .btn-filter {
        padding: 10px 17px;
        border: none;
        border-radius: 8px;
        background: #3157d5;
        color: white;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        border-radius: 8px;
        background: #f1f3f7;
        color: #596579;
        font-size: 12px;
        text-decoration: none;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .teacher-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .teacher-table th {
        background: #f8f9fc;
        color: #8792a5;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        padding: 14px 17px;
        text-align: left;
        white-space: nowrap;
    }

    .teacher-table td {
        padding: 15px 17px;
        border-top: 1px solid #f0f2f6;
        color: #46536a;
        font-size: 12px;
        vertical-align: middle;
    }

    .teacher-table tbody tr:hover {
        background: #fafbfe;
    }

    .teacher-name {
        color: #25334d;
        font-weight: 700;
        font-size: 12px;
    }

    .teacher-email {
        color: #98a1b1;
        font-size: 11px;
        margin-top: 4px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-active {
        color: #16804b;
        background: #e8f8ef;
    }

    .badge-inactive {
        color: #b54747;
        background: #fff0f0;
    }

    .badge-unlinked {
        color: #986a12;
        background: #fff7df;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .action-group form {
        margin: 0;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 10px;
        border-radius: 6px;
        border: none;
        text-decoration: none;
        font-size: 10px;
        font-weight: 650;
        cursor: pointer;
    }

    .action-detail {
        background: #edf3ff;
        color: #3157d5;
    }

    .action-edit {
        background: #fff5e5;
        color: #a66a0b;
    }

    .action-toggle {
        background: #f0f2f5;
        color: #596579;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px !important;
        color: #98a1b1 !important;
    }

    .empty-state strong {
        display: block;
        color: #46536a;
        margin-bottom: 6px;
    }

    .pagination-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding: 17px 19px;
        border-top: 1px solid #edf0f5;
    }

    .pagination-info {
        color: #8993a5;
        font-size: 11px;
    }

    .pagination-links {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .page-link {
        min-width: 31px;
        height: 31px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 9px;
        border: 1px solid #e7eaf0;
        border-radius: 6px;
        color: #596579;
        text-decoration: none;
        font-size: 11px;
    }

    .page-link.active {
        background: #3157d5;
        color: white;
        border-color: #3157d5;
    }

    .page-link.disabled {
        opacity: .4;
        pointer-events: none;
    }

    @media(max-width: 1000px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width: 550px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .stat-card {
            padding: 13px;
        }

        .stat-value {
            font-size: 22px;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="teacher-page">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <h1>Manajemen Akun Guru</h1>
            <p>Kelola data guru dan akses akun ke dalam sistem SIPENA.</p>
        </div>

        <a href="{{ route('admin.teachers.create') }}" class="btn-primary">
            <span>＋</span>
            Tambah Guru
        </a>
    </div>

    {{-- ALERT --}}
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

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-label">Total Guru</div>
            <div class="stat-value">
                {{ number_format($totalTeachers, 0, ',', '.') }}
            </div>
            <div class="stat-description">Seluruh data guru</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Akun Aktif</div>
            <div class="stat-value">
                {{ number_format($activeAccounts, 0, ',', '.') }}
            </div>
            <div class="stat-description">Dapat mengakses sistem</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Akun Nonaktif</div>
            <div class="stat-value">
                {{ number_format($inactiveAccounts, 0, ',', '.') }}
            </div>
            <div class="stat-description">Akses login dinonaktifkan</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Belum Terhubung</div>
            <div class="stat-value">
                {{ number_format($unlinkedAccounts, 0, ',', '.') }}
            </div>
            <div class="stat-description">Belum memiliki akun login</div>
        </div>

    </div>

    {{-- TABEL GURU --}}
    <div class="content-card">

        {{-- FILTER --}}
        <div class="filter-section">
            <form action="{{ route('admin.teachers.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, NUPTK, telepon, username..."
                >

                <select name="gender">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="L" {{ request('gender') === 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="P" {{ request('gender') === 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>

                <button type="submit" class="btn-filter">
                    Cari Data
                </button>

                <a href="{{ route('admin.teachers.index') }}" class="btn-reset">
                    Reset
                </a>

            </form>
        </div>

        {{-- TABLE --}}
        <div class="table-wrapper">
            <table class="teacher-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>NUPTK</th>
                        <th>Jenis Kelamin</th>
                        <th>Telepon</th>
                        <th>Akun Login</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($teachers as $index => $teacher)

                        <tr>
                            <td>
                                {{ $teachers->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="teacher-name">
                                    {{ $teacher->full_name }}
                                </div>

                                <div class="teacher-email">
                                    {{ $teacher->email ?? 'Belum ada email' }}
                                </div>
                            </td>

                            <td>
                                {{ $teacher->nuptk ?: '-' }}
                            </td>

                            <td>
                                @if($teacher->gender === 'L')
                                    Laki-laki
                                @elseif($teacher->gender === 'P')
                                    Perempuan
                                @else
                                    {{ $teacher->gender ?: '-' }}
                                @endif
                            </td>

                            <td>
                                {{ $teacher->phone ?: '-' }}
                            </td>

                            <td>
                                {{ $teacher->username ?: 'Belum ada akun' }}
                            </td>

                            <td>
                                @if(!$teacher->user_id)
                                    <span class="badge badge-unlinked">
                                        Belum Terhubung
                                    </span>
                                @elseif($teacher->is_active)
                                    <span class="badge badge-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge badge-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">

                                    <a href="{{ route('admin.teachers.show', $teacher->id) }}"
                                       class="action-btn action-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.teachers.edit', $teacher->id) }}"
                                       class="action-btn action-edit">
                                        Edit
                                    </a>

                                    @if($teacher->user_id)
                                        <form
                                            action="{{ route('admin.teachers.toggle-status', $teacher->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin mengubah status akun guru ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="action-btn action-toggle">
                                                {{ $teacher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">
                                <strong>Belum ada data guru</strong>
                                Coba ubah kata pencarian atau tambahkan data guru baru.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($teachers->hasPages())
            <div class="pagination-area">

                <div class="pagination-info">
                    Menampilkan {{ $teachers->firstItem() }}
                    sampai {{ $teachers->lastItem() }}
                    dari {{ $teachers->total() }} guru
                </div>

                <div class="pagination-links">

                    <a href="{{ $teachers->previousPageUrl() ?? '#' }}"
                       class="page-link {{ $teachers->onFirstPage() ? 'disabled' : '' }}">
                        Sebelumnya
                    </a>

                    @foreach($teachers->getUrlRange(1, $teachers->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           class="page-link {{ $teachers->currentPage() == $page ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $teachers->nextPageUrl() ?? '#' }}"
                       class="page-link {{ $teachers->hasMorePages() ? '' : 'disabled' }}">
                        Selanjutnya
                    </a>

                </div>
            </div>
        @endif

    </div>
</div>

@endsection