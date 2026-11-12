@extends('admin.layouts.app')

@section('title', 'Detail Guru')
@section('page-title', 'Detail Guru')

@section('content')

<style>
    .teacher-detail { max-width: 1100px; margin: auto; padding-bottom: 30px; }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .detail-heading h1 {
        color: #17233c;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .detail-heading p {
        color: #8792a5;
        font-size: 13px;
        margin: 0;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 650;
    }

    .btn-back { background: #eef0f4; color: #596579; }
    .btn-edit { background: #3157d5; color: white; }

    .profile-card {
        display: flex;
        align-items: center;
        gap: 20px;
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(20,35,65,.035);
    }

    .avatar {
        width: 68px;
        height: 68px;
        min-width: 68px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eaf0ff;
        color: #3157d5;
        font-size: 27px;
        font-weight: 750;
    }

    .profile-info h2 {
        color: #24334d;
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 6px;
    }

    .profile-info p {
        color: #8792a5;
        font-size: 12px;
        margin: 0 0 10px;
    }

    .badge {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .badge-active { background: #e8f8ef; color: #16804b; }
    .badge-inactive { background: #fff0f0; color: #b54747; }
    .badge-unlinked { background: #fff7df; color: #986a12; }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 18px;
    }

    .detail-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(20,35,65,.035);
    }

    .detail-card-header {
        padding: 17px 21px;
        border-bottom: 1px solid #edf0f5;
    }

    .detail-card-header h3 {
        color: #26334b;
        font-size: 14px;
        font-weight: 750;
        margin: 0;
    }

    .detail-card-body { padding: 8px 21px; }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid #f0f2f6;
    }

    .detail-row:last-child { border-bottom: none; }

    .detail-label {
        color: #98a1b1;
        font-size: 11px;
    }

    .detail-value {
        color: #344054;
        font-size: 12px;
        font-weight: 650;
        text-align: right;
        word-break: break-word;
    }

    .full-width { grid-column: 1/-1; }

    .empty-note {
        padding: 20px;
        color: #98a1b1;
        font-size: 12px;
        text-align: center;
    }

    @media(max-width:700px) {
        .detail-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: auto; }
        .profile-card { align-items: flex-start; padding: 18px; }
    }
</style>

<div class="teacher-detail">

    {{-- HEADER --}}
    <div class="detail-heading">
        <div>
            <h1>Detail Guru</h1>
            <p>Informasi lengkap guru dan akun SIPENA.</p>
        </div>

        <div style="display:flex;gap:8px;">
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-back">
                Kembali
            </a>

            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-edit">
                Edit Guru
            </a>
        </div>
    </div>

    {{-- PROFIL --}}
    <div class="profile-card">

        <div class="avatar">
            {{ strtoupper(substr($teacher->full_name ?? 'G', 0, 1)) }}
        </div>

        <div class="profile-info">
            <h2>{{ $teacher->full_name }}</h2>

            <p>
                NUPTK: {{ $teacher->nuptk ?: '-' }}
            </p>

            @if(!$teacher->user_id)
                <span class="badge badge-unlinked">Belum Terhubung ke Akun</span>
            @elseif($teacher->is_active)
                <span class="badge badge-active">Akun Aktif</span>
            @else
                <span class="badge badge-inactive">Akun Nonaktif</span>
            @endif
        </div>

    </div>

    <div class="detail-grid">

        {{-- IDENTITAS --}}
        <div class="detail-card">

            <div class="detail-card-header">
                <h3>Identitas Guru</h3>
            </div>

            <div class="detail-card-body">

                <div class="detail-row">
                    <span class="detail-label">Nama Lengkap</span>
                    <span class="detail-value">{{ $teacher->full_name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">NUPTK</span>
                    <span class="detail-value">{{ $teacher->nuptk ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Jenis Kelamin</span>
                    <span class="detail-value">
                        @if($teacher->gender === 'L')
                            Laki-laki
                        @elseif($teacher->gender === 'P')
                            Perempuan
                        @else
                            {{ $teacher->gender ?: '-' }}
                        @endif
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Nomor Telepon</span>
                    <span class="detail-value">{{ $teacher->phone ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Alamat</span>
                    <span class="detail-value">{{ $teacher->address ?: '-' }}</span>
                </div>

            </div>
        </div>

        {{-- AKUN LOGIN --}}
        <div class="detail-card">

            <div class="detail-card-header">
                <h3>Informasi Akun Login</h3>
            </div>

            <div class="detail-card-body">

                <div class="detail-row">
                    <span class="detail-label">Username</span>
                    <span class="detail-value">{{ $teacher->username ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $teacher->email ?: '-' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Role</span>
                    <span class="detail-value">
                        {{ $teacher->role ? ucfirst($teacher->role) : '-' }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status Akun</span>
                    <span class="detail-value">
                        @if(!$teacher->user_id)
                            Belum memiliki akun
                        @elseif($teacher->is_active)
                            Aktif
                        @else
                            Nonaktif
                        @endif
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Login Terakhir</span>
                    <span class="detail-value">
                        {{ $teacher->last_login_at
                            ? \Carbon\Carbon::parse($teacher->last_login_at)->format('d-m-Y H:i')
                            : 'Belum pernah login' }}
                    </span>
                </div>

            </div>
        </div>

        {{-- INFORMASI SISTEM --}}
        <div class="detail-card full-width">

            <div class="detail-card-header">
                <h3>Informasi Data</h3>
            </div>

            <div class="detail-card-body">

                <div class="detail-row">
                    <span class="detail-label">ID Guru</span>
                    <span class="detail-value">#{{ $teacher->id }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Tanggal Terdaftar</span>
                    <span class="detail-value">
                        {{ $teacher->created_at
                            ? \Carbon\Carbon::parse($teacher->created_at)->format('d F Y, H:i')
                            : '-' }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Terakhir Diperbarui</span>
                    <span class="detail-value">
                        {{ $teacher->updated_at
                            ? \Carbon\Carbon::parse($teacher->updated_at)->format('d F Y, H:i')
                            : '-' }}
                    </span>
                </div>

            </div>
        </div>

    </div>

</div>

@endsection