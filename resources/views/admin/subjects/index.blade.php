
@extends('admin.layouts.app')

@section('title', 'Manajemen Mata Pelajaran')

@section('content')
<div class="subject-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAJEMEN AKADEMIK</span>
            <h1>Mata Pelajaran</h1>
            <p>Kelola data mata pelajaran dan guru pengampu di SIPENA.</p>
        </div>

        <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
            + Tambah Mata Pelajaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">📚</div>
            <div>
                <span>Total Mata Pelajaran</span>
                <strong>{{ number_format($totalSubjects) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">👨‍🏫</div>
            <div>
                <span>Total Penugasan Guru</span>
                <strong>{{ number_format($totalAssignments) }}</strong>
            </div>
        </div>
    </div>

    <div class="content-card">

        <div class="card-heading">
            <div>
                <h2>Daftar Mata Pelajaran</h2>
                <p>Data mata pelajaran yang terdaftar dalam sistem.</p>
            </div>

            <span class="total-badge">
                {{ number_format($subjects->total()) }} Data
            </span>
        </div>

        {{-- PENCARIAN DAN JUMLAH DATA --}}
        <form action="{{ route('admin.subjects.index') }}"
              method="GET"
              class="search-form">

            <div class="search-box">
                <span>⌕</span>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode atau nama mata pelajaran..."
                >
            </div>

            <div class="per-page-box">
                <label for="per_page">Tampilkan</label>

                <select name="per_page" id="per_page" onchange="this.form.submit()">
                    @foreach([15, 30, 50, 100] as $limit)
                        <option value="{{ $limit }}"
                            {{ $perPage == $limit ? 'selected' : '' }}>
                            {{ $limit }}
                        </option>
                    @endforeach
                </select>

                <span>data</span>
            </div>

            <button type="submit" class="btn btn-primary">Cari</button>

            @if(request('search'))
                <a href="{{ route('admin.subjects.index', ['per_page' => $perPage]) }}"
                   class="btn btn-light">
                    Reset
                </a>
            @endif
        </form>

        {{-- INFORMASI DATA --}}
        <div class="table-information">
            <span>
                Menampilkan
                <strong>{{ $subjects->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $subjects->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ number_format($subjects->total()) }}</strong>
                mata pelajaran
            </span>

            <span class="page-indicator">
                Halaman {{ $subjects->currentPage() }}
                dari {{ $subjects->lastPage() }}
            </span>
        </div>

        {{-- TABEL --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Deskripsi</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subjects as $index => $subject)
                        <tr>
                            <td>
                                {{ $subjects->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="code-badge">
                                    {{ $subject->code }}
                                </span>
                            </td>

                            <td>
                                <strong class="subject-name">
                                    {{ $subject->name }}
                                </strong>
                            </td>

                            <td>
                                <span class="teacher-count">
                                    👨‍🏫
                                    {{ number_format($subject->teachers_count ?? 0) }}
                                    Guru
                                </span>
                            </td>

                            <td class="description-cell">
                                {{ $subject->description ?: 'Belum ada deskripsi' }}
                            </td>

                            <td>
                                <div class="action-group">

                                    <a href="{{ route('admin.subjects.show', $subject->id) }}"
                                       class="action-btn detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.subjects.edit', $subject->id) }}"
                                       class="action-btn edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.subjects.destroy', $subject->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus mata pelajaran {{ addslashes($subject->name) }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <div>📚</div>
                                <strong>Belum ada mata pelajaran</strong>
                                <p>Tambahkan mata pelajaran atau ubah kata pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($subjects->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Halaman {{ $subjects->currentPage() }}
                    dari {{ $subjects->lastPage() }}
                </div>

                <div class="pagination-links">
                    {{ $subjects->links() }}
                </div>
            </div>
        @endif

    </div>
</div>
@endsection

@push('styles')
<style>
.subject-page {
    width:100%;
    max-width:1400px;
    margin:0 auto;
    color:#172033;
}

.page-heading {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:25px;
}

.eyebrow {
    color:#64748b;
    font-size:11px;
    font-weight:800;
    letter-spacing:1.5px;
}

.page-heading h1 {
    margin:7px 0;
    font-size:27px;
    font-weight:800;
}

.page-heading p,
.card-heading p {
    margin:0;
    color:#718096;
    font-size:13px;
}

.btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:11px 16px;
    border:0;
    border-radius:9px;
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    cursor:pointer;
    white-space:nowrap;
}

.btn-primary {
    background:#315fca;
    color:#fff;
}

.btn-light {
    background:#f1f5f9;
    color:#475569;
}

.btn:hover,
.action-btn:hover {
    opacity:.85;
}

.alert {
    padding:13px 16px;
    margin-bottom:18px;
    border-radius:10px;
    font-size:13px;
}

.alert-success {
    background:#ecfdf3;
    color:#15803d;
    border:1px solid #bbf7d0;
}

.alert-error {
    background:#fef2f2;
    color:#b91c1c;
    border:1px solid #fecaca;
}

.stats-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
    margin-bottom:20px;
}

.stat-card {
    display:flex;
    align-items:center;
    gap:15px;
    padding:20px;
    background:#fff;
    border:1px solid #e8edf3;
    border-radius:14px;
}

.stat-icon {
    width:46px;
    height:46px;
    display:grid;
    place-items:center;
    border-radius:12px;
    font-size:21px;
    flex-shrink:0;
}

.stat-icon.blue {
    background:#eff6ff;
}

.stat-icon.green {
    background:#ecfdf3;
}

.stat-card span {
    display:block;
    color:#718096;
    font-size:12px;
}

.stat-card strong {
    display:block;
    margin-top:5px;
    font-size:23px;
    font-weight:800;
}

.content-card {
    padding:24px;
    background:#fff;
    border:1px solid #e8edf3;
    border-radius:15px;
}

.card-heading {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:20px;
}

.card-heading h2 {
    margin:0 0 6px;
    font-size:17px;
    font-weight:800;
}

.total-badge,
.code-badge {
    display:inline-block;
    padding:7px 10px;
    border-radius:7px;
    background:#eff6ff;
    color:#315fca;
    font-size:11px;
    font-weight:800;
}

.search-form {
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:18px;
}

.search-box {
    display:flex;
    align-items:center;
    flex:1;
    gap:10px;
    padding:0 13px;
    border:1px solid #dce3ec;
    border-radius:9px;
    min-width:180px;
}

.search-box span {
    font-size:22px;
    color:#94a3b8;
}

.search-box input {
    width:100%;
    height:43px;
    border:0;
    outline:0;
    font-size:13px;
    background:transparent;
}

.per-page-box {
    display:flex;
    align-items:center;
    gap:7px;
    color:#64748b;
    font-size:12px;
    white-space:nowrap;
}

.per-page-box select {
    height:40px;
    padding:0 25px 0 10px;
    border:1px solid #dce3ec;
    border-radius:8px;
    color:#334155;
    background:#fff;
    font-size:13px;
    cursor:pointer;
}

.table-information {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-bottom:12px;
    color:#718096;
    font-size:12px;
}

.table-information strong {
    color:#334155;
}

.page-indicator {
    color:#64748b;
}

.table-wrapper {
    width:100%;
    overflow-x:auto;
    border:1px solid #edf0f4;
    border-radius:10px;
}

table {
    width:100%;
    min-width:950px;
    border-collapse:collapse;
    text-align:left;
}

thead {
    background:#f8fafc;
}

th {
    padding:14px 12px;
    color:#64748b;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.4px;
    white-space:nowrap;
}

td {
    padding:14px 12px;
    border-bottom:1px solid #edf0f4;
    color:#475569;
    font-size:13px;
    vertical-align:middle;
}

tbody tr:hover {
    background:#fafcff;
}

tbody tr:last-child td {
    border-bottom:0;
}

.subject-name {
    color:#263449;
}

.teacher-count {
    color:#475569;
    white-space:nowrap;
}

.description-cell {
    max-width:230px;
    color:#718096;
}

.action-group {
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:5px;
}

.action-group form {
    margin:0;
}

.action-btn {
    display:inline-flex;
    padding:7px 9px;
    border:0;
    border-radius:7px;
    text-decoration:none;
    font-size:11px;
    font-weight:700;
    cursor:pointer;
    white-space:nowrap;
}

.action-btn.detail {
    background:#eff6ff;
    color:#315fca;
}

.action-btn.edit {
    background:#fff7ed;
    color:#c26a12;
}

.action-btn.delete {
    background:#fef2f2;
    color:#dc2626;
}

.empty-state {
    padding:40px 15px;
    text-align:center;
}

.empty-state div {
    font-size:30px;
    margin-bottom:8px;
}

.empty-state strong {
    color:#334155;
}

.empty-state p {
    color:#94a3b8;
    margin:6px 0 0;
}

.pagination-wrapper {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    margin-top:22px;
    padding-top:18px;
    border-top:1px solid #edf0f4;
}

.pagination-info {
    color:#718096;
    font-size:12px;
}

.pagination-links nav {
    display:flex;
    align-items:center;
    justify-content:flex-end;
}

.pagination-links nav > div:first-child {
    display:none;
}

.pagination-links nav > div:last-child > span,
.pagination-links nav > div:last-child > a {
    display:inline-flex;
    align-items:center;
    gap:5px;
    margin-left:4px;
    padding:8px 11px;
    border:1px solid #e2e8f0;
    border-radius:7px;
    color:#475569;
    background:#fff;
    text-decoration:none;
    font-size:12px;
}

.pagination-links nav > div:last-child span[aria-current="page"] {
    background:#315fca;
    color:#fff;
    border-color:#315fca;
}

.pagination-links nav > div:last-child a:hover {
    background:#eff6ff;
    color:#315fca;
}

@media(max-width:800px) {
    .search-form {
        flex-wrap:wrap;
    }

    .search-box {
        flex-basis:100%;
    }

    .per-page-box {
        margin-right:auto;
    }
}

@media(max-width:650px) {
    .page-heading {
        align-items:flex-start;
        flex-direction:column;
    }

    .stats-grid {
        grid-template-columns:1fr;
    }

    .content-card {
        padding:16px;
    }

    .card-heading {
        align-items:flex-start;
    }

    .table-information {
        align-items:flex-start;
        flex-direction:column;
    }

    .pagination-wrapper {
        align-items:flex-start;
        flex-direction:column;
    }

    .pagination-links {
        max-width:100%;
        overflow-x:auto;
    }
}
</style>
@endpush
