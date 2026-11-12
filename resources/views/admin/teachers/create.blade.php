@extends('admin.layouts.app')

@section('title', 'Tambah Guru')
@section('page-title', 'Tambah Guru')

@section('content')

<style>
    .teacher-form-page {
        max-width: 1050px;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    .page-heading {
        margin-bottom: 22px;
    }

    .page-heading h1 {
        color: #17233c;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .page-heading p {
        color: #8792a5;
        font-size: 13px;
        margin: 0;
    }

    .form-card {
        background: #fff;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(20, 35, 65, .035);
        margin-bottom: 20px;
    }

    .form-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .form-card-header h3 {
        margin: 0 0 5px;
        color: #26334b;
        font-size: 15px;
        font-weight: 750;
    }

    .form-card-header p {
        margin: 0;
        color: #98a1b1;
        font-size: 11px;
    }

    .form-card-body {
        padding: 24px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 2px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        color: #475467;
        font-size: 12px;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .required {
        color: #e04444;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 13px;
        border: 1px solid #e1e6ef;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #344054;
        font-family: inherit;
        font-size: 12px;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #3157d5;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .08);
    }

    .form-control::placeholder {
        color: #b2bac7;
    }

    textarea.form-control {
        min-height: 95px;
        resize: vertical;
    }

    .form-hint {
        color: #98a1b1;
        font-size: 10px;
        margin-top: 6px;
    }

    .field-error {
        color: #d92d20;
        font-size: 11px;
        margin-top: 6px;
    }

    .info-box {
        display: flex;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 9px;
        background: #edf4ff;
        border: 1px solid #dce8ff;
        color: #3157a5;
        font-size: 11px;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .info-icon {
        font-size: 17px;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 18px 24px;
        background: #fafbfc;
        border-top: 1px solid #edf0f5;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 8px;
        border: none;
        text-decoration: none;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        transition: .2s;
    }

    .btn-back {
        background: #eef0f4;
        color: #596579;
    }

    .btn-submit {
        background: #3157d5;
        color: #fff;
    }

    .btn-submit:hover {
        background: #2445b5;
        transform: translateY(-1px);
    }

    .btn-back:hover {
        background: #e2e5eb;
    }

    @media(max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-card-body {
            padding: 18px;
        }

        .form-actions {
            padding: 15px 18px;
        }
    }
</style>

<div class="teacher-form-page">

    <div class="page-heading">
        <h1>Tambah Guru</h1>
        <p>Masukkan identitas guru dan buat akun untuk mengakses SIPENA.</p>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div style="background:#fff0f0;color:#b42318;padding:14px 17px;border-radius:9px;margin-bottom:18px;font-size:12px;">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:8px 0 0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.teachers.store') }}" method="POST">
        @csrf

        {{-- IDENTITAS GURU --}}
        <div class="form-card">

            <div class="form-card-header">
                <h3>Identitas Guru</h3>
                <p>Informasi pribadi dan identitas kepegawaian guru.</p>
            </div>

            <div class="form-card-body">

                <div class="form-grid">

                    <div class="form-group">
                        <label>NUPTK <span class="required">*</span></label>

                        <input
                            type="text"
                            name="nuptk"
                            class="form-control"
                            value="{{ old('nuptk') }}"
                            placeholder="Masukkan NUPTK"
                            required
                        >

                        @error('nuptk')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>

                        <input
                            type="text"
                            name="full_name"
                            class="form-control"
                            value="{{ old('full_name') }}"
                            placeholder="Masukkan nama lengkap guru"
                            required
                        >

                        @error('full_name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin <span class="required">*</span></label>

                        <select name="gender" class="form-control" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>

                        @error('gender')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone') }}"
                            placeholder="Contoh: 081234567890"
                        >

                        @error('phone')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Alamat</label>

                        <textarea
                            name="address"
                            class="form-control"
                            placeholder="Masukkan alamat guru"
                        >{{ old('address') }}</textarea>

                        @error('address')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>
        </div>

        {{-- AKUN LOGIN --}}
        <div class="form-card">

            <div class="form-card-header">
                <h3>Informasi Akun Login</h3>
                <p>Informasi yang digunakan guru untuk masuk ke sistem SIPENA.</p>
            </div>

            <div class="form-card-body">

                <div class="info-box">
                    <span class="info-icon">ℹ️</span>
                    <div>
                        Akun akan otomatis dibuat dengan role <strong>Guru</strong>.
                        Setelah berhasil disimpan, guru dapat menggunakan username
                        dan password untuk masuk ke sistem.
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Username <span class="required">*</span></label>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="{{ old('username') }}"
                            placeholder="Contoh: guru123"
                            required
                        >

                        @error('username')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="guru@email.com"
                            required
                        >

                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            required
                        >

                        <div class="form-hint">
                            Gunakan password minimal 8 karakter.
                        </div>

                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password <span class="required">*</span></label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            required
                        >
                    </div>

                </div>

            </div>

            <div class="form-actions">

                <a href="{{ route('admin.teachers.index') }}" class="btn btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn btn-submit">
                    Simpan Data Guru
                </button>

            </div>

        </div>

    </form>

</div>

@endsection