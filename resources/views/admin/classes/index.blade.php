
@extends('admin.layouts.app')

@section('title', 'Manajemen Data Kelas')

@section('content')
<div class="class-page">

    <div class="page-header">
        <div>
            <span class="page-label">ADMINISTRATOR SIPENA</span>
            <h1>Manajemen Data Kelas</h1>
            <p>Kelola data kelas dan tahun ajaran sekolah.</p>
        </div>

        <a href="{{ route('admin.classes.create') }}" class="btn-primary">
            <span>＋</span> Tambah Kelas
        </a>
    </div>

    {{-- STATISTIK --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">▦</div>
            <div>
                <span>Total Kelas</span>
                <h2>{{ number_format($totalClasses) }}</h2>
                <small>Seluruh kelas terdaftar</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">♙</div>
            <div>
                <span>Total Siswa</span>
                <h2>{{ number_format($totalStudents) }}</h2>
                <small>Data siswa sekolah</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">▣</div>
            <div>
                <span>Tahun Ajaran Aktif</span>
                <h2 class="academic-value">
                    {{ $activeAcademicYear->name ?? '-' }}
                </h2>
                <small>Tahun ajaran berjalan</small>
            </div>
        </div>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            ⚠ {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- DAFTAR KELAS --}}
    <div class="content-card">

        <div class="content-heading">
            <div>
                <h3>Daftar Kelas</h3>
                <p>Informasi kelas berdasarkan tahun ajaran.</p>
            </div>

            <span class="result-count">
                {{ $classes->total() }} kelas
            </span>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('admin.classes.index') }}"
              method="GET"
              class="filter-form">

            <div class="search-box">
                <span>⌕</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kelas atau tingkat..."
                >
            </div>

            <select name="academic_year_id">
                <option value="">Semua Tahun Ajaran</option>

                @foreach($academicYears as $year)
                    <option
                        value="{{ $year->id }}"
                        {{ request('academic_year_id') == $year->id ? 'selected' : '' }}
                    >
                        {{ $year->name }}
                    </option>
                @endforeach
            </select>

            <select name="level">
                <option value="">Semua Tingkat</option>
                <option value="X" {{ request('level') == 'X' ? 'selected' : '' }}>Kelas X</option>
                <option value="XI" {{ request('level') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                <option value="XII" {{ request('level') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
            </select>

            <button type="submit" class="btn-filter">
                Cari
            </button>

            <a href="{{ route('admin.classes.index') }}" class="btn-reset">
                Reset
            </a>

        </form>

        {{-- TABEL --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="65">NO</th>
                        <th>NAMA KELAS</th>
                        <th>TINGKAT</th>
                        <th>TAHUN AJARAN</th>
                        <th>JUMLAH SISWA</th>
                        <th>STATUS TAHUN AJARAN</th>
                        <th width="190">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($classes as $index => $class)
                        <tr>
                            <td>
                                {{ $classes->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="class-name">
                                    <div class="class-avatar">
                                        {{ strtoupper(substr($class->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $class->name }}</strong>
                                        <small>ID Kelas: #{{ $class->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="level-badge">
                                    {{ $class->level }}
                                </span>
                            </td>

                            <td>
                                {{ $class->academic_year_name ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ number_format($class->students_count ?? 0) }}</strong>
                                <span class="student-label">siswa</span>
                            </td>

                            <td>
                                @if($class->academic_year_active)
                                    <span class="status-badge active">
                                        <span></span> Aktif
                                    </span>
                                @else
                                    <span class="status-badge inactive">
                                        <span></span> Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.classes.show', $class->id) }}"
                                        class="action-btn detail"
                                        title="Detail"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.classes.edit', $class->id) }}"
                                        class="action-btn edit"
                                        title="Edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.classes.destroy', $class->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas {{ $class->name }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete"
                                            title="Hapus"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">▦</div>
                                    <h3>Belum Ada Data Kelas</h3>
                                    <p>
                                        Data kelas tidak ditemukan.
                                        Silakan tambahkan kelas baru.
                                    </p>

                                    <a href="{{ route('admin.classes.create') }}"
                                       class="btn-primary">
                                        ＋ Tambah Kelas
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($classes->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Menampilkan
                    <strong>{{ $classes->firstItem() }}</strong>
                    sampai
                    <strong>{{ $classes->lastItem() }}</strong>
                    dari
                    <strong>{{ $classes->total() }}</strong>
                    data
                </div>

                <div class="pagination-links">
                    @if($classes->onFirstPage())
                        <span class="page-link disabled">‹</span>
                    @else
                        <a href="{{ $classes->previousPageUrl() }}" class="page-link">‹</a>
                    @endif

                    @foreach($classes->getUrlRange(1, $classes->lastPage()) as $page => $url)
                        @if($page == $classes->currentPage())
                            <span class="page-link current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($classes->hasMorePages())
                        <a href="{{ $classes->nextPageUrl() }}" class="page-link">›</a>
                    @else
                        <span class="page-link disabled">›</span>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>

<style>
.class-page {
    color: #263449;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 27px;
}

.page-label {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
    color: #64748b;
}

.page-header h1 {
    margin: 7px 0;
    font-size: 27px;
    font-weight: 800;
    color: #17243a;
}

.page-header p {
    margin: 0;
    color: #8490a2;
    font-size: 13px;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 18px;
    border: none;
    border-radius: 9px;
    background: #315be8;
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.btn-primary:hover {
    background: #2448c4;
    transform: translateY(-2px);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
    margin-bottom: 24px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 13px;
    padding: 21px;
    box-shadow: 0 3px 15px rgba(30, 50, 90, .035);
}

.stat-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 23px;
    font-weight: 700;
}

.stat-icon.blue {
    background: #edf2ff;
    color: #4265dc;
}

.stat-icon.green {
    background: #e9f9f0;
    color: #24a36a;
}

.stat-icon.purple {
    background: #f2edff;
    color: #8060d8;
}

.stat-card span {
    display: block;
    font-size: 12px;
    color: #8290a3;
}

.stat-card h2 {
    margin: 5px 0;
    font-size: 23px;
    color: #24334b;
}

.stat-card small {
    font-size: 11px;
    color: #9aa4b3;
}

.stat-card .academic-value {
    font-size: 19px;
}

.content-card {
    background: white;
    border: 1px solid #edf0f5;
    border-radius: 13px;
    padding: 23px;
    box-shadow: 0 3px 15px rgba(30, 50, 90, .035);
}

.content-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
}

.content-heading h3 {
    margin: 0 0 6px;
    font-size: 17px;
    color: #24334b;
}

.content-heading p {
    margin: 0;
    font-size: 12px;
    color: #8994a5;
}

.result-count {
    background: #eff3ff;
    color: #4262d3 !important;
    border-radius: 20px;
    padding: 7px 12px;
    font-size: 11px !important;
    font-weight: 700;
}

.filter-form {
    display: flex;
    gap: 10px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    min-width: 200px;
    border: 1px solid #e4e9f0;
    border-radius: 8px;
    padding: 0 12px;
}

.search-box span {
    font-size: 22px;
    color: #8491a4;
}

.search-box input {
    width: 100%;
    height: 40px;
    border: none;
    outline: none;
    font-size: 12px;
    color: #344258;
}

.filter-form select {
    min-width: 155px;
    height: 42px;
    border: 1px solid #e4e9f0;
    border-radius: 8px;
    padding: 0 11px;
    background: white;
    color: #59677c;
    font-size: 12px;
    outline: none;
}

.btn-filter,
.btn-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 42px;
    padding: 0 16px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
}

.btn-filter {
    border: none;
    background: #315be8;
    color: white;
}

.btn-reset {
    border: 1px solid #e4e9f0;
    background: white;
    color: #68768b;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
}

thead {
    background: #f7f9fc;
}

th {
    padding: 14px 12px;
    text-align: left;
    color: #8290a3;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .5px;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #f0f2f6;
    color: #536176;
    font-size: 12px;
}

tbody tr:hover {
    background: #fafbfe;
}

.class-name {
    display: flex;
    align-items: center;
    gap: 11px;
}

.class-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 9px;
    background: #edf2ff;
    color: #4262d3;
    font-weight: 800;
}

.class-name strong {
    display: block;
    color: #2d3b51;
    font-size: 12px;
}

.class-name small {
    display: block;
    margin-top: 4px;
    color: #9aa4b3;
    font-size: 10px;
}

.level-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    background: #f0f3f9;
    color: #56657b;
    font-size: 11px;
    font-weight: 800;
}

.student-label {
    color: #a0a9b7;
    font-size: 10px;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.status-badge span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.status-badge.active {
    color: #198754;
    background: #e9f8ef;
}

.status-badge.active span {
    background: #20a464;
}

.status-badge.inactive {
    color: #8a94a4;
    background: #f0f2f5;
}

.status-badge.inactive span {
    background: #9aa3b1;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 5px;
}

.action-buttons form {
    margin: 0;
}

.action-btn {
    display: inline-block;
    border: none;
    border-radius: 6px;
    padding: 7px 9px;
    font-size: 10px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.action-btn.detail {
    color: #4262d3;
    background: #edf2ff;
}

.action-btn.edit {
    color: #b7791f;
    background: #fff5df;
}

.action-btn.delete {
    color: #d14d4d;
    background: #fff0f0;
}

.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}

.alert-success {
    color: #18794e;
    background: #eaf8f0;
}

.alert-error {
    color: #b42318;
    background: #fff0ef;
}

.empty-state {
    text-align: center;
    padding: 55px 15px;
}

.empty-icon {
    font-size: 40px;
    color: #a5b2c7;
}

.empty-state h3 {
    color: #344258;
    margin: 12px 0 7px;
}

.empty-state p {
    color: #8994a5;
    font-size: 12px;
    margin-bottom: 20px;
}

.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-top: 22px;
    flex-wrap: wrap;
}

.pagination-info {
    color: #8792a3;
    font-size: 11px;
}

.pagination-links {
    display: flex;
    gap: 5px;
}

.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 30px;
    height: 30px;
    padding: 0 8px;
    border: 1px solid #e8ecf2;
    border-radius: 6px;
    color: #64748b;
    text-decoration: none;
    font-size: 11px;
}

.page-link.current {
    background: #315be8;
    border-color: #315be8;
    color: white;
}

.page-link.disabled {
    color: #c0c7d1;
    background: #f8f9fb;
}

@media (max-width: 900px) {
    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 600px) {
    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .content-card {
        padding: 15px;
    }

    .filter-form > * {
        width: 100%;
    }

    .search-box {
        flex: auto;
    }
}
</style>
@endsection
