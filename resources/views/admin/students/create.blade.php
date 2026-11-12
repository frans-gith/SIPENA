 @extends('admin.layouts.app')

@section('title', 'Tambah Siswa')
@section('page-title', 'Tambah Siswa')

@section('content')

<style>
    .student-create {
        display: flex;
        flex-direction: column;
        gap: 22px;
        max-width: 1050px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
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

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        color: #475569;
        background: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .back-button:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .form-card {
        padding: 25px;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 19px;
    }

    .section-heading h3 {
        margin: 0 0 4px;
        color: #1e293b;
        font-size: 16px;
        font-weight: 800;
    }

    .section-heading p {
        margin: 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .required {
        color: #ef4444;
    }

    .form-control {
        width: 100%;
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        outline: none;
        color: #334155;
        background: #fff;
        font-family: inherit;
        font-size: 13px;
        transition: .2s;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
    }

    .form-control::placeholder {
        color: #b0bac8;
    }

    .form-hint {
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.5;
    }

    .field-error {
        color: #dc2626;
        font-size: 11px;
    }

    .form-control.is-invalid {
        border-color: #ef4444;
    }

    .alert-error {
        padding: 13px 16px;
        border: 1px solid #fecaca;
        border-radius: 9px;
        color: #b91c1c;
        background: #fef2f2;
        font-size: 13px;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 20px;
        margin-top: 22px;
        border-top: 1px solid #edf0f5;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 18px;
        border: none;
        border-radius: 9px;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cancel {
        color: #64748b;
        background: #f1f5f9;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
    }

    .btn-submit {
        color: #fff;
        background: #4f46e5;
    }

    .btn-submit:hover {
        background: #4338ca;
        transform: translateY(-1px);
    }

    @media (max-width: 650px) {
        .form-card {
            padding: 18px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .page-heading h2 {
            font-size: 21px;
        }

        .form-footer {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .form-footer .btn {
            width: 100%;
        }
    }
</style>

<div class="student-create">

    <div class="page-heading">
        <div>
            <h2>Tambah Siswa</h2>
            <p>Tambahkan data siswa sekaligus membuat akun untuk mengakses SIPENA.</p>
        </div>

        <a href="{{ route('admin.students.index') }}" class="back-button">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Data belum berhasil disimpan.</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf

        {{-- DATA SISWA --}}
        <div class="form-card">
            <div class="section-heading">
                <div class="section-icon">♙</div>
                <div>
                    <h3>Informasi Siswa</h3>
                    <p>Masukkan identitas dan informasi akademik siswa.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="nipd">
                        NIPD <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="nipd"
                        name="nipd"
                        class="form-control @error('nipd') is-invalid @enderror"
                        value="{{ old('nipd') }}"
                        placeholder="Contoh: 2026001"
                        required
                    >
                    @error('nipd')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="full_name">
                        Nama Lengkap <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        class="form-control @error('full_name') is-invalid @enderror"
                        value="{{ old('full_name') }}"
                        placeholder="Masukkan nama lengkap siswa"
                        required
                    >
                    @error('full_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="class_name">
                        Kelas <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="class_name"
                        name="class_name"
                        list="class-options"
                        class="form-control @error('class_name') is-invalid @enderror"
                        value="{{ old('class_name') }}"
                        placeholder="Contoh: X IPA 1"
                        required
                    >
                    <datalist id="class-options">
                        @foreach ($classes as $class)
                            <option value="{{ $class }}"></option>
                        @endforeach
                    </datalist>
                    <span class="form-hint">Pilih kelas yang tersedia atau masukkan nama kelas baru.</span>
                    @error('class_name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="gender">
                        Jenis Kelamin <span class="required">*</span>
                    </label>
                    <select
                        id="gender"
                        name="gender"
                        class="form-control @error('gender') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                    @error('gender')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        {{-- AKUN LOGIN --}}
        <div class="form-card" style="margin-top: 20px;">
            <div class="section-heading">
                <div class="section-icon" style="background: #ecfdf5; color: #059669;">
                    🔐
                </div>
                <div>
                    <h3>Akun Login Siswa</h3>
                    <p>Buat kredensial yang akan digunakan siswa untuk masuk ke SIPENA.</p>
                </div>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="username">
                        Username <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        value="{{ old('username') }}"
                        placeholder="Buat username siswa"
                        required
                    >
                    @error('username')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">
                        Email <span class="required">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label for="password">
                        Password <span class="required">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >
                    <span class="form-hint">Password ini akan digunakan siswa untuk login pertama kali.</span>
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-footer">
                <a href="{{ route('admin.students.index') }}" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-submit">
                    + Simpan Data Siswa
                </button>
            </div>
        </div>

    </form>

</div>

@endsection