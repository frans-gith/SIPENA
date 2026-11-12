
@extends('admin.layouts.app')

@section('title', 'Manajemen Siswa')
@section('page-title', 'Manajemen Siswa')

@section('content')

<style>
    .students-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172033;
    }

    .students-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .students-heading h2 {
        margin: 0 0 6px;
        font-size: 23px;
        font-weight: 800;
    }

    .students-heading p {
        margin: 0;
        color: #718096;
        font-size: 13px;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border: none;
        border-radius: 10px;
        background: #3157d5;
        color: white;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary:hover {
        background: #2445b5;
        color: white;
        transform: translateY(-1px);
    }

    .students-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .summary-card {
        padding: 19px;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(20, 35, 70, .035);
    }

    .summary-card span {
        display: block;
        margin-bottom: 9px;
        color: #718096;
        font-size: 12px;
        font-weight: 600;
    }

    .summary-card strong {
        font-size: 25px;
        font-weight: 800;
        color: #172033;
    }

    .filter-card,
    .table-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(20, 35, 70, .035);
    }

    .filter-card {
        padding: 18px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) 220px auto auto;
        gap: 12px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        margin-bottom: 7px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        background: #fff;
        color: #172033;
        font-size: 13px;
        outline: none;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: #3157d5;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .09);
    }

    .btn-filter,
    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 16px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-filter {
        border: none;
        background: #172b57;
        color: white;
    }

    .btn-filter:hover {
        background: #243f78;
    }

    .btn-reset {
        border: 1px solid #dce3ed;
        background: white;
        color: #64748b;
    }

    .table-card {
        overflow: hidden;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f5;
    }

    .table-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
    }

    .table-header span {
        color: #718096;
        font-size: 12px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .students-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .students-table th {
        padding: 13px 16px;
        background: #f8faff;
        color: #64748b;
        text-align: left;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .students-table td {
        padding: 14px 16px;
        border-top: 1px solid #edf0f5;
        color: #334155;
        font-size: 12px;
        vertical-align: middle;
    }

    .students-table tbody tr:hover {
        background: #fafbff;
    }

    .student-name {
        color: #172033;
        font-weight: 700;
    }

    .student-username {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 11px;
    }

    .class-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 7px;
        background: #eef2ff;
        color: #4058b8;
        font-size: 11px;
        font-weight: 700;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-unknown {
        background: #f1f5f9;
        color: #64748b;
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
        min-width: 32px;
        height: 30px;
        padding: 0 9px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: white;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .action-btn:hover {
        background: #f1f5f9;
        color: #1e40af;
    }

    .action-btn.danger {
        border-color: #fecaca;
        color: #dc2626;
    }

    .action-btn.success {
        border-color: #bbf7d0;
        color: #15803d;
    }

    .action-btn.delete {
        border-color: #fecaca;
        background: #fff;
        color: #dc2626;
    }

    .action-btn.delete:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state strong {
        display: block;
        margin-bottom: 6px;
        color: #475569;
        font-size: 14px;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        border-top: 1px solid #edf0f5;
    }

    .pagination-info {
        color: #718096;
        font-size: 12px;
    }

    .pagination-links {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        padding: 0 10px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: white;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .page-link:hover {
        background: #f1f5f9;
        color: #3157d5;
    }

    .page-link.active {
        border-color: #3157d5;
        background: #3157d5;
        color: white;
    }

    .page-link.disabled {
        opacity: .4;
        pointer-events: none;
    }

    .alert-success {
        padding: 13px 16px;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
    }

    .alert-error {
        padding: 13px 16px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 13px;
    }

    @media (max-width: 850px) {
        .filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .students-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 550px) {
        .students-heading {
            align-items: stretch;
            flex-direction: column;
        }

        .students-heading .btn-primary {
            width: 100%;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .students-summary {
            grid-template-columns: 1fr;
        }

        .pagination-wrapper {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="students-page">

    <div class="students-heading">
        <div>
            <h2>Manajemen Siswa</h2>
            <p>Kelola data siswa dan akun yang digunakan untuk masuk ke SIPENA.</p>
        </div>

        <a href="{{ route('admin.students.create') }}" class="btn-primary">
            + Tambah Siswa
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 7px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="students-summary">
        <div class="summary-card">
            <span>Total Siswa Ditampilkan</span>
            <strong>{{ number_format($students->total(), 0, ',', '.') }}</strong>
        </div>

        <div class="summary-card">
            <span>Halaman Saat Ini</span>
            <strong>{{ $students->currentPage() }} / {{ $students->lastPage() }}</strong>
        </div>

        <div class="summary-card">
            <span>Jumlah Data Per Halaman</span>
            <strong>{{ $students->count() }}</strong>
        </div>
    </div>

    <div class="filter-card">
        <form action="{{ route('admin.students.index') }}" method="GET" class="filter-form">

            <div class="filter-group">
                <label for="search">Cari Siswa</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Nama, NIPD, atau username..."
                >
            </div>

            <div class="filter-group">
                <label for="class_name">Filter Kelas</label>
                <select name="class_name" id="class_name">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                        <option
                            value="{{ $class }}"
                            {{ ($className ?? request('class_name')) == $class ? 'selected' : '' }}
                        >
                            {{ $class }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-filter">
                Cari Data
            </button>

            <a href="{{ route('admin.students.index') }}" class="btn-reset">
                Reset
            </a>

        </form>
    </div>

    <div class="table-card">

        <div class="table-header">
            <h3>Daftar Seluruh Siswa</h3>
            <span>Menampilkan {{ $students->count() }} dari {{ $students->total() }} data</span>
        </div>

        <div class="table-responsive">
            <table class="students-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>NIPD</th>
                        <th>Kelas</th>
                        <th>Username</th>
                        <th>Status Akun</th>
                        <th>Login Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $index => $student)
                        <tr>
                            <td>
                                {{ $students->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="student-name">
                                    {{ $student->full_name }}
                                </div>
                            </td>

                            <td>{{ $student->nipd }}</td>

                            <td>
                                <span class="class-badge">
                                    {{ $student->class_name ?: 'Belum diatur' }}
                                </span>
                            </td>

                            <td>
                                {{ $student->username ?: '-' }}
                            </td>

                            <td>
                                @if($student->is_active === null)
                                    <span class="status-badge status-unknown">
                                        Belum Ada Akun
                                    </span>
                                @elseif($student->is_active)
                                    <span class="status-badge status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $student->last_login_at
                                    ? \Carbon\Carbon::parse($student->last_login_at)->format('d/m/Y H:i')
                                    : 'Belum pernah login'
                                }}
                            </td>

                            <td>
                                <div class="action-group">

                                    <a
                                        href="{{ route('admin.students.show', $student->id) }}"
                                        class="action-btn"
                                        title="Detail siswa"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.students.edit', $student->id) }}"
                                        class="action-btn"
                                        title="Edit siswa"
                                    >
                                        Edit
                                    </a>

                                    @if($student->is_active !== null)
                                        <form
                                            action="{{ route('admin.students.toggle-status', $student->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin mengubah status akun siswa ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="action-btn {{ $student->is_active ? 'danger' : 'success' }}"
                                            >
                                                {{ $student->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif

                                    <form
                                        action="{{ route('admin.students.destroy', $student->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus siswa {{ addslashes($student->full_name) }}? Data yang sudah dihapus tidak dapat dikembalikan.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete"
                                            title="Hapus siswa"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <strong>Data siswa tidak ditemukan</strong>
                                    Coba ubah kata kunci pencarian atau filter kelas.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan {{ $students->firstItem() }}–{{ $students->lastItem() }}
                    dari {{ $students->total() }} siswa
                </div>

                <div class="pagination-links">

                    @if($students->onFirstPage())
                        <span class="page-link disabled">Sebelumnya</span>
                    @else
                        <a href="{{ $students->previousPageUrl() }}" class="page-link">
                            Sebelumnya
                        </a>
                    @endif

                    @foreach($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                        <a
                            href="{{ $url }}"
                            class="page-link {{ $students->currentPage() == $page ? 'active' : '' }}"
                        >
                            {{ $page }}
                        </a>
                    @endforeach

                    @if($students->hasMorePages())
                        <a href="{{ $students->nextPageUrl() }}" class="page-link">
                            Selanjutnya
                        </a>
                    @else
                        <span class="page-link disabled">Selanjutnya</span>
                    @endif

                </div>

            </div>
        @endif

    </div>

</div>

@endsection
