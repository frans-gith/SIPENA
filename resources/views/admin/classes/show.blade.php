
@extends('admin.layouts.app')

@section('title', 'Detail Kelas')

@section('content')
<div class="class-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAJEMEN AKADEMIK</span>
            <h1>Detail Kelas {{ $class->name }}</h1>
            <p>Informasi kelas dan daftar siswa yang terdaftar.</p>
        </div>

        <div class="heading-actions">
            <a href="{{ route('admin.classes.index') }}" class="btn btn-light">← Kembali</a>
            <a href="{{ route('admin.classes.edit', $class->id) }}" class="btn btn-primary">✏️ Edit Kelas</a>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-card">
            <div class="detail-icon blue">🏫</div>
            <div>
                <span>Nama Kelas</span>
                <h2>{{ $class->name }}</h2>
            </div>
        </div>

        <div class="detail-card">
            <div class="detail-icon purple">📚</div>
            <div>
                <span>Tingkat</span>
                <h2>Kelas {{ $class->level }}</h2>
            </div>
        </div>

        <div class="detail-card">
            <div class="detail-icon green">👨‍🎓</div>
            <div>
                <span>Jumlah Siswa</span>
                <h2>{{ number_format($totalStudents ?? $students->count()) }}</h2>
            </div>
        </div>

        <div class="detail-card">
            <div class="detail-icon orange">📝</div>
            <div>
                <span>Jadwal Ujian</span>
                <h2>{{ number_format($totalSchedules ?? 0) }}</h2>
            </div>
        </div>
    </div>

    <div class="info-card">
        <div class="section-heading">
            <div>
                <h2>Informasi Akademik</h2>
                <p>Informasi tahun ajaran dan identitas kelas.</p>
            </div>
            <span class="status-badge">
                {{ ($class->academic_year_active ?? 0) ? 'Tahun Aktif' : 'Tidak Aktif' }}
            </span>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <span>Nama Kelas</span>
                <strong>{{ $class->name }}</strong>
            </div>

            <div class="info-item">
                <span>Tingkat Kelas</span>
                <strong>{{ $class->level }}</strong>
            </div>

            <div class="info-item">
                <span>Tahun Akademik</span>
                <strong>{{ $class->academic_year_name ?? '-' }}</strong>
            </div>

            <div class="info-item">
                <span>ID Kelas</span>
                <strong>#{{ $class->id }}</strong>
            </div>
        </div>
    </div>

    <div class="info-card student-card">
        <div class="section-heading">
            <div>
                <h2>Daftar Siswa</h2>
                <p>Daftar siswa berdasarkan nama kelas yang tersimpan pada data siswa.</p>
            </div>
            <span class="count-badge">{{ $students->count() }} Siswa</span>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Siswa</th>
                        <th>NIPD</th>
                        <th>Jenis Kelamin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="student-name">
                                    <div class="avatar">
                                        {{ strtoupper(substr($student->full_name ?? 'S', 0, 1)) }}
                                    </div>
                                    <strong>{{ $student->full_name ?? '-' }}</strong>
                                </div>
                            </td>
                            <td>{{ $student->nipd ?? '-' }}</td>
                            <td>
                                @if(($student->gender ?? '') == 'L')
                                    Laki-laki
                                @elseif(($student->gender ?? '') == 'P')
                                    Perempuan
                                @else
                                    {{ $student->gender ?? '-' }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <div>👨‍🎓</div>
                                <strong>Belum ada siswa</strong>
                                <p>Belum ditemukan siswa dengan nama kelas {{ $class->name }}.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
.class-page { max-width:1200px; margin:auto; color:#172033; }
.page-heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:25px; }
.eyebrow { color:#64748b; font-size:11px; font-weight:800; letter-spacing:1.5px; }
.page-heading h1 { margin:7px 0; font-size:27px; font-weight:800; }
.page-heading p,.section-heading p { margin:0; color:#718096; font-size:13px; }
.heading-actions { display:flex; gap:9px; }
.btn { display:inline-flex; align-items:center; justify-content:center; padding:11px 16px; border-radius:9px; text-decoration:none; font-size:13px; font-weight:700; }
.btn-light { background:#f1f5f9; color:#475569; }
.btn-primary { background:#315fca; color:white; }
.btn:hover { opacity:.88; }
.detail-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:15px; margin-bottom:20px; }
.detail-card { display:flex; align-items:center; gap:14px; padding:20px; background:#fff; border:1px solid #e8edf3; border-radius:14px; box-shadow:0 4px 15px rgba(15,23,42,.025); }
.detail-icon { width:45px; height:45px; display:grid; place-items:center; flex-shrink:0; border-radius:12px; font-size:21px; }
.detail-icon.blue { background:#eff6ff; }
.detail-icon.purple { background:#f5f0ff; }
.detail-icon.green { background:#ecfdf3; }
.detail-icon.orange { background:#fff7ed; }
.detail-card span,.info-item span { display:block; color:#718096; font-size:12px; }
.detail-card h2 { margin:5px 0 0; font-size:20px; font-weight:800; }
.info-card { margin-bottom:20px; padding:24px; background:#fff; border:1px solid #e8edf3; border-radius:15px; box-shadow:0 4px 15px rgba(15,23,42,.025); }
.section-heading { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:22px; }
.section-heading h2 { margin:0 0 6px; font-size:17px; font-weight:800; }
.status-badge,.count-badge { padding:7px 11px; border-radius:8px; background:#eff6ff; color:#315fca; font-size:11px; font-weight:800; white-space:nowrap; }
.info-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; }
.info-item { padding:14px; background:#f8fafc; border-radius:10px; }
.info-item strong { display:block; margin-top:7px; font-size:14px; color:#263449; }
.table-wrapper { overflow-x:auto; }
table { width:100%; border-collapse:collapse; text-align:left; }
thead { background:#f8fafc; }
th { padding:13px 15px; color:#64748b; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.4px; }
td { padding:14px 15px; border-bottom:1px solid #edf0f4; color:#475569; font-size:13px; }
tbody tr:last-child td { border-bottom:0; }
.student-name { display:flex; align-items:center; gap:10px; color:#263449; }
.avatar { width:34px; height:34px; display:grid; place-items:center; border-radius:10px; background:#eff6ff; color:#315fca; font-weight:800; }
.empty-state { padding:35px 15px; text-align:center; }
.empty-state div { margin-bottom:8px; font-size:30px; }
.empty-state strong { color:#334155; }
.empty-state p { margin:6px 0 0; color:#94a3b8; }
@media(max-width:900px) { .detail-grid { grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px) { .page-heading { align-items:flex-start; flex-direction:column; } .heading-actions { width:100%; } .detail-grid { grid-template-columns:1fr 1fr; gap:9px; } .detail-card { padding:13px; gap:9px; } .detail-card h2 { font-size:16px; } .detail-icon { width:36px; height:36px; } .info-card { padding:17px; } .info-grid { grid-template-columns:1fr; gap:10px; } }
</style>
@endpush
