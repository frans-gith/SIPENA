 @extends('admin.layouts.app')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')

@section('content')

<style>
    .student-detail {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-heading h2 {
        margin: 0 0 7px;
        color: #172033;
        font-size: 25px;
        font-weight: 800;
    }

    .page-heading p {
        margin: 0;
        color: #8490a3;
        font-size: 13px;
    }

    .heading-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 15px;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-back {
        color: #475569;
        background: #fff;
        border: 1px solid #e2e8f0;
    }

    .btn-back:hover {
        background: #f8fafc;
    }

    .btn-edit {
        color: #fff;
        background: #4f46e5;
        border: 1px solid #4f46e5;
    }

    .btn-edit:hover {
        background: #4338ca;
    }

    .profile-card {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 25px;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
    }

    .profile-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 76px;
        height: 76px;
        flex-shrink: 0;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        font-size: 29px;
        font-weight: 800;
    }

    .profile-info {
        flex: 1;
        min-width: 0;
    }

    .profile-info h3 {
        margin: 0 0 7px;
        color: #172033;
        font-size: 21px;
        font-weight: 800;
    }

    .profile-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        color: #8490a3;
        font-size: 12px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
    }

    .status-active {
        color: #047857;
        background: #d1fae5;
    }

    .status-inactive {
        color: #b91c1c;
        background: #fee2e2;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-card {
        padding: 23px;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 17px;
        margin-bottom: 5px;
        border-bottom: 1px solid #edf0f5;
    }

    .card-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 37px;
        height: 37px;
        border-radius: 10px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 17px;
    }

    .card-heading h3 {
        margin: 0;
        color: #1e293b;
        font-size: 14px;
        font-weight: 800;
    }

    .card-heading p {
        margin: 4px 0 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .detail-list {
        display: flex;
        flex-direction: column;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #94a3b8;
        font-size: 12px;
    }

    .detail-value {
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .activity-card {
        padding: 23px;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
    }

    .activity-placeholder {
        padding: 25px 15px;
        color: #94a3b8;
        background: #f8fafc;
        border: 1px dashed #dce3ed;
        border-radius: 10px;
        text-align: center;
        font-size: 12px;
        line-height: 1.7;
    }

    @media (max-width: 700px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .profile-card {
            align-items: flex-start;
            padding: 18px;
        }

        .profile-avatar {
            width: 58px;
            height: 58px;
            border-radius: 15px;
            font-size: 23px;
        }

        .profile-info h3 {
            font-size: 17px;
        }

        .page-heading h2 {
            font-size: 21px;
        }
    }

    @media (max-width: 430px) {
        .profile-card {
            flex-direction: column;
        }

        .heading-actions {
            width: 100%;
        }

        .heading-actions .btn {
            flex: 1;
        }
    }
</style>

<div class="student-detail">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <h2>Detail Siswa</h2>
            <p>Informasi lengkap profil dan akun siswa SIPENA.</p>
        </div>

        <div class="heading-actions">
            <a href="{{ route('admin.students.index') }}" class="btn btn-back">
                ← Kembali
            </a>

            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-edit">
                ✎ Edit Siswa
            </a>
        </div>
    </div>

    {{-- PROFIL --}}
    <div class="profile-card">
        <div class="profile-avatar">
            {{ strtoupper(substr($student->full_name ?? 'S', 0, 1)) }}
        </div>

        <div class="profile-info">
            <h3>{{ $student->full_name }}</h3>

            <div class="profile-meta">
                <span>NIPD: {{ $student->nipd }}</span>
                <span>•</span>
                <span>Kelas {{ $student->class_name }}</span>
            </div>

            <div style="margin-top: 12px;">
                @if(isset($student->is_active) && $student->is_active)
                    <span class="status-badge status-active">● Akun Aktif</span>
                @else
                    <span class="status-badge status-inactive">● Akun Nonaktif</span>
                @endif
            </div>
        </div>
    </div>

    {{-- INFORMASI --}}
    <div class="detail-grid">

        {{-- IDENTITAS --}}
        <div class="detail-card">
            <div class="card-heading">
                <div class="card-icon">♙</div>
                <div>
                    <h3>Identitas Siswa</h3>
                    <p>Data pribadi dan akademik siswa.</p>
                </div>
            </div>

            <div class="detail-list">
                <div class="detail-item">
                    <span class="detail-label">Nama Lengkap</span>
                    <span class="detail-value">{{ $student->full_name }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">NIPD</span>
                    <span class="detail-value">{{ $student->nipd }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Kelas</span>
                    <span class="detail-value">{{ $student->class_name }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Jenis Kelamin</span>
                    <span class="detail-value">
                        @if($student->gender === 'L')
                            Laki-laki
                        @elseif($student->gender === 'P')
                            Perempuan
                        @else
                            {{ $student->gender ?? '-' }}
                        @endif
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Terdaftar Sejak</span>
                    <span class="detail-value">
                        {{ $student->created_at ? \Carbon\Carbon::parse($student->created_at)->format('d/m/Y H:i') : '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- AKUN --}}
        <div class="detail-card">
            <div class="card-heading">
                <div class="card-icon" style="background:#ecfdf5;color:#059669;">🔐</div>
                <div>
                    <h3>Informasi Akun</h3>
                    <p>Informasi akses siswa ke sistem SIPENA.</p>
                </div>
            </div>

            <div class="detail-list">
                <div class="detail-item">
                    <span class="detail-label">Username</span>
                    <span class="detail-value">{{ $student->username ?? '-' }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $student->email ?? '-' }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Role</span>
                    <span class="detail-value">Siswa</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Status Akun</span>
                    <span class="detail-value">
                        @if(isset($student->is_active) && $student->is_active)
                            <span style="color:#059669;">Aktif</span>
                        @else
                            <span style="color:#dc2626;">Nonaktif / Belum memiliki akun</span>
                        @endif
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Login Terakhir</span>
                    <span class="detail-value">
                        {{ $student->last_login_at ? \Carbon\Carbon::parse($student->last_login_at)->format('d/m/Y H:i') : 'Belum pernah login' }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- AKTIVITAS UJIAN --}}
    <div class="activity-card">
        <div class="card-heading">
            <div class="card-icon" style="background:#fff7ed;color:#ea580c;">▤</div>
            <div>
                <h3>Aktivitas Ujian</h3>
                <p>Riwayat pengerjaan ujian siswa.</p>
            </div>
        </div>

        <div class="activity-placeholder">
            <strong>Riwayat ujian belum ditampilkan.</strong><br>
            Bagian ini akan kita hubungkan dengan data sesi ujian dan hasil ujian
            pada tahap Monitoring Ujian Admin.
        </div>
    </div>

</div>

@endsection