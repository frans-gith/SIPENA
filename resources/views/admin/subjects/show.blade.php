
@extends('admin.layouts.app')

@section('title', 'Detail Mata Pelajaran')

@section('content')
<div class="subject-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAJEMEN AKADEMIK</span>
            <h1>Detail Mata Pelajaran</h1>
            <p>Informasi lengkap mata pelajaran {{ $subject->name }}.</p>
        </div>

        <div class="heading-actions">
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-light">← Kembali</a>
            <a href="{{ route('admin.subjects.edit', $subject->id) }}" class="btn btn-primary">✏️ Edit Mata Pelajaran</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="detail-banner">
        <div class="subject-symbol">📚</div>
        <div class="banner-info">
            <span>KODE {{ $subject->code }}</span>
            <h2>{{ $subject->name }}</h2>
            <p>{{ $subject->description ?: 'Belum ada deskripsi mata pelajaran.' }}</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">👨‍🏫</div>
            <div>
                <span>Guru Pengampu</span>
                <strong>{{ number_format($teachers->count()) }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple">📝</div>
            <div>
                <span>Bank Soal</span>
                <strong>{{ number_format($totalQuestionBanks) }}</strong>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="section-heading">
            <div>
                <h2>Guru Pengampu</h2>
                <p>Daftar guru yang ditugaskan mengajar mata pelajaran ini.</p>
            </div>
            <span class="count-badge">{{ $teachers->count() }} Guru</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Guru</th>
                        <th>NUPTK</th>
                        <th>Username</th>
                        <th>Nomor Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $index => $teacher)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="teacher-name">
                                    <div class="avatar">
                                        {{ strtoupper(substr($teacher->full_name, 0, 1)) }}
                                    </div>
                                    <strong>{{ $teacher->full_name }}</strong>
                                </div>
                            </td>
                            <td>{{ $teacher->nuptk ?: '-' }}</td>
                            <td>{{ $teacher->username ?: '-' }}</td>
                            <td>{{ $teacher->phone ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <div>👨‍🏫</div>
                                <strong>Belum ada guru pengampu</strong>
                                <p>Silakan edit mata pelajaran untuk menambahkan guru pengampu.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="danger-card">
        <div>
            <h3>Hapus Mata Pelajaran</h3>
            <p>Penghapusan hanya dapat dilakukan jika mata pelajaran belum digunakan pada bank soal.</p>
        </div>

        <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST"
            onsubmit="return confirm('Yakin ingin menghapus mata pelajaran {{ addslashes($subject->name) }}? Tindakan ini tidak dapat dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus Mata Pelajaran</button>
        </form>
    </div>

</div>
@endsection

@push('styles')
<style>
.subject-page { max-width:1200px; margin:auto; color:#172033; }
.page-heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:25px; }
.eyebrow { color:#64748b; font-size:11px; font-weight:800; letter-spacing:1.5px; }
.page-heading h1 { margin:7px 0; font-size:27px; font-weight:800; }
.page-heading p,.section-heading p { margin:0; color:#718096; font-size:13px; }
.heading-actions { display:flex; gap:9px; }
.btn { display:inline-flex; align-items:center; justify-content:center; padding:11px 16px; border:0; border-radius:9px; text-decoration:none; font-size:13px; font-weight:700; cursor:pointer; }
.btn-light { background:#f1f5f9; color:#475569; }
.btn-primary { background:#315fca; color:#fff; }
.btn-danger { background:#dc2626; color:#fff; }
.btn:hover { opacity:.88; }
.alert { padding:13px 16px; margin-bottom:18px; border-radius:10px; font-size:13px; }
.alert-success { background:#ecfdf3; color:#15803d; border:1px solid #bbf7d0; }
.alert-error { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; }
.detail-banner { display:flex; align-items:center; gap:20px; padding:25px; margin-bottom:20px; background:linear-gradient(120deg,#eff6ff,#f8faff); border:1px solid #dce8ff; border-radius:15px; }
.subject-symbol { width:65px; height:65px; display:grid; place-items:center; flex-shrink:0; background:#fff; border-radius:16px; font-size:30px; box-shadow:0 3px 12px rgba(15,23,42,.05); }
.banner-info > span { color:#315fca; font-size:11px; font-weight:800; letter-spacing:1px; }
.banner-info h2 { margin:5px 0; color:#1e293b; font-size:23px; font-weight:800; }
.banner-info p { margin:0; color:#64748b; font-size:13px; line-height:1.6; }
.stats-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:15px; margin-bottom:20px; }
.stat-card { display:flex; align-items:center; gap:15px; padding:20px; background:#fff; border:1px solid #e8edf3; border-radius:14px; }
.stat-icon { width:46px; height:46px; display:grid; place-items:center; border-radius:12px; font-size:21px; }
.stat-icon.blue { background:#eff6ff; }
.stat-icon.purple { background:#f5f0ff; }
.stat-card span { display:block; color:#718096; font-size:12px; }
.stat-card strong { display:block; margin-top:5px; font-size:23px; font-weight:800; }
.content-card { padding:24px; margin-bottom:20px; background:#fff; border:1px solid #e8edf3; border-radius:15px; }
.section-heading { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:20px; }
.section-heading h2 { margin:0 0 6px; font-size:17px; font-weight:800; }
.count-badge { padding:7px 10px; border-radius:7px; background:#eff6ff; color:#315fca; font-size:11px; font-weight:800; white-space:nowrap; }
.table-wrapper { overflow-x:auto; }
table { width:100%; border-collapse:collapse; text-align:left; }
thead { background:#f8fafc; }
th { padding:13px 12px; color:#64748b; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.4px; white-space:nowrap; }
td { padding:14px 12px; border-bottom:1px solid #edf0f4; color:#475569; font-size:13px; }
tbody tr:last-child td { border-bottom:0; }
.teacher-name { display:flex; align-items:center; gap:10px; color:#263449; }
.avatar { width:35px; height:35px; display:grid; place-items:center; border-radius:10px; background:#eff6ff; color:#315fca; font-weight:800; }
.empty-state { padding:40px 15px; text-align:center; }
.empty-state div { font-size:30px; margin-bottom:8px; }
.empty-state strong { color:#334155; }
.empty-state p { margin:6px 0 0; color:#94a3b8; }
.danger-card { display:flex; justify-content:space-between; align-items:center; gap:20px; padding:20px; background:#fff; border:1px solid #fee2e2; border-radius:13px; }
.danger-card h3 { margin:0 0 6px; color:#991b1b; font-size:14px; }
.danger-card p { margin:0; color:#718096; font-size:12px; line-height:1.6; }
@media(max-width:650px) {
    .page-heading { align-items:flex-start; flex-direction:column; }
    .heading-actions { width:100%; flex-wrap:wrap; }
    .detail-banner { align-items:flex-start; padding:18px; }
    .subject-symbol { width:48px; height:48px; font-size:23px; }
    .banner-info h2 { font-size:19px; }
    .stats-grid { grid-template-columns:1fr; }
    .content-card { padding:16px; }
    .danger-card { align-items:flex-start; flex-direction:column; }
}
</style>
@endpush
