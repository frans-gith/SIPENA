
@extends('admin.layouts.app')

@section('title', 'Pengaturan SIPENA')
@section('page-title', 'Pengaturan Sistem')

@section('content')

@php
    $settings = $settings ?? [];

    $getSetting = function ($key, $default = '') use ($settings) {
        return $settings[$key] ?? $default;
    };

    $activeAcademicYear = $academicYears->firstWhere('is_active', 1);
@endphp

<style>
    .settings-page {
        max-width: 1150px;
        margin: 0 auto;
    }

    .settings-heading {
        margin-bottom: 24px;
    }

    .settings-heading h2 {
        margin: 0 0 6px;
        color: #202b40;
        font-size: 23px;
        font-weight: 800;
    }

    .settings-heading p {
        margin: 0;
        color: #8992a3;
        font-size: 13px;
    }

    .settings-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .settings-alert.success {
        background: #ecfdf3;
        color: #18794e;
        border: 1px solid #c6f0d5;
    }

    .settings-alert.error {
        background: #fff1f1;
        color: #c03939;
        border: 1px solid #ffd1d1;
    }

    .settings-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .settings-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .settings-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #eef3ff;
        color: #3157d5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .settings-card-header h3 {
        margin: 0 0 4px;
        color: #202b40;
        font-size: 14px;
        font-weight: 800;
    }

    .settings-card-header p {
        margin: 0;
        color: #929bad;
        font-size: 11px;
    }

    .settings-card-body {
        padding: 22px;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .settings-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .settings-field.full {
        grid-column: 1 / -1;
    }

    .settings-field label {
        color: #465168;
        font-size: 12px;
        font-weight: 700;
    }

    .settings-input,
    .settings-select,
    .settings-textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #dfe4ed;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #263248;
        font-family: inherit;
        font-size: 12px;
        transition: .2s;
    }

    .settings-input:focus,
    .settings-select:focus,
    .settings-textarea:focus {
        border-color: #3157d5;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .08);
    }

    .settings-textarea {
        min-height: 85px;
        resize: vertical;
    }

    .settings-hint {
        color: #929bad;
        font-size: 10px;
        line-height: 1.6;
    }

    .settings-error {
        color: #d04444;
        font-size: 11px;
    }

    .settings-logo-area {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .settings-logo-preview {
        width: 100px;
        height: 100px;
        border: 1px dashed #cbd3e1;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8faff;
        overflow: hidden;
    }

    .settings-logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 8px;
    }

    .settings-logo-placeholder {
        color: #a0a9ba;
        font-size: 11px;
        text-align: center;
    }

    .settings-current-year {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #ecfdf3;
        color: #18794e;
        font-size: 10px;
        font-weight: 700;
    }

    .settings-note {
        padding: 13px 15px;
        border-radius: 9px;
        background: #eef3ff;
        color: #405b9e;
        font-size: 11px;
        line-height: 1.7;
        margin-bottom: 18px;
    }

    .settings-note.warning {
        background: #fff7ed;
        color: #9a681f;
    }

    .settings-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 22px;
        border-top: 1px solid #edf0f5;
    }

    .settings-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border: none;
        border-radius: 8px;
        background: #3157d5;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .settings-btn:hover {
        background: #2445b4;
        color: #fff;
    }

    .settings-btn.secondary {
        background: #f1f3f7;
        color: #58647a;
    }

    .settings-btn.secondary:hover {
        background: #e6eaf1;
    }

    @media(max-width: 650px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }

        .settings-card-body {
            padding: 16px;
        }

        .settings-card-header {
            padding: 16px;
        }

        .settings-footer {
            padding: 15px;
        }

        .settings-footer button {
            width: 100%;
        }
    }
</style>

<div class="settings-page">

    <div class="settings-heading">
        <h2>Pengaturan SIPENA</h2>
        <p>Kelola identitas sekolah, aplikasi, tahun pelajaran, dan konfigurasi sistem.</p>
    </div>

    @if(session('success'))
        <div class="settings-alert success">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="settings-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="settings-alert error">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.settings.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        {{-- PROFIL SEKOLAH --}}
        <div class="settings-card">

            <div class="settings-card-header">
                <div class="settings-icon">🏫</div>
                <div>
                    <h3>Profil Sekolah</h3>
                    <p>Identitas resmi sekolah yang menggunakan SIPENA.</p>
                </div>
            </div>

            <div class="settings-card-body">

                <div class="settings-grid">

                    <div class="settings-field full">
                        <label>Nama Sekolah</label>

                        <input
                            type="text"
                            name="school_name"
                            class="settings-input"
                            value="{{ old('school_name', $getSetting('school_name')) }}"
                            placeholder="Masukkan nama sekolah"
                        >

                        @error('school_name')
                            <div class="settings-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label>NPSN</label>

                        <input
                            type="text"
                            name="school_npsn"
                            class="settings-input"
                            value="{{ old('school_npsn', $getSetting('school_npsn')) }}"
                            placeholder="Masukkan NPSN"
                        >

                        @error('school_npsn')
                            <div class="settings-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label>Email Sekolah</label>

                        <input
                            type="email"
                            name="school_email"
                            class="settings-input"
                            value="{{ old('school_email', $getSetting('school_email')) }}"
                            placeholder="email@sekolah.sch.id"
                        >

                        @error('school_email')
                            <div class="settings-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field">
                        <label>Nomor Telepon</label>

                        <input
                            type="text"
                            name="school_phone"
                            class="settings-input"
                            value="{{ old('school_phone', $getSetting('school_phone')) }}"
                            placeholder="Nomor telepon sekolah"
                        >

                        @error('school_phone')
                            <div class="settings-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field full">
                        <label>Alamat Sekolah</label>

                        <textarea
                            name="school_address"
                            class="settings-textarea"
                            placeholder="Masukkan alamat lengkap sekolah"
                        >{{ old('school_address', $getSetting('school_address')) }}</textarea>

                        @error('school_address')
                            <div class="settings-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field full">
                        <label>Logo Sekolah</label>

                        <div class="settings-logo-area">

                            <div class="settings-logo-preview">
                                @if($getSetting('school_logo'))
                                    <img
                                        src="{{ asset('storage/' . $getSetting('school_logo')) }}"
                                        alt="Logo Sekolah"
                                    >
                                @else
                                    <div class="settings-logo-placeholder">
                                        Belum ada logo
                                    </div>
                                @endif
                            </div>

                            <div style="flex: 1; min-width: 200px;">
                                <input
                                    type="file"
                                    name="school_logo"
                                    class="settings-input"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <div class="settings-hint" style="margin-top: 7px;">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </div>

                                @error('school_logo')
                                    <div class="settings-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- TAHUN PELAJARAN --}}
        <div class="settings-card">

            <div class="settings-card-header">
                <div class="settings-icon">📅</div>
                <div>
                    <h3>Tahun Pelajaran</h3>
                    <p>Tentukan tahun pelajaran yang digunakan oleh sistem.</p>
                </div>
            </div>

            <div class="settings-card-body">

                @if($activeAcademicYear)
                    <div class="settings-current-year">
                        ✓ Tahun aktif saat ini: {{ $activeAcademicYear->name }}
                    </div>
                @else
                    <div class="settings-note warning">
                        Belum ada tahun pelajaran yang aktif.
                    </div>
                @endif

                <div class="settings-field" style="margin-top: 15px;">
                    <label>Tahun Pelajaran Aktif</label>

                    <select
                        name="active_academic_year"
                        class="settings-select"
                    >
                        <option value="">Pilih Tahun Pelajaran</option>

                        @foreach($academicYears as $year)
                            <option
                                value="{{ $year->id }}"
                                {{ (string) old('active_academic_year', $activeAcademicYear?->id) === (string) $year->id ? 'selected' : '' }}
                            >
                                {{ $year->name }}
                                {{ $year->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>

                    <div class="settings-hint">
                        Mengganti tahun aktif akan memengaruhi tahun pelajaran default yang digunakan pada fitur terkait.
                    </div>

                    @error('active_academic_year')
                        <div class="settings-error">{{ $message }}</div>
                    @enderror
                </div>

                @if($academicYears->isEmpty())
                    <div class="settings-note warning" style="margin-top: 15px; margin-bottom: 0;">
                        Data tahun pelajaran belum tersedia. Tambahkan tahun pelajaran terlebih dahulu.
                    </div>
                @endif

            </div>
        </div>

        {{-- IDENTITAS APLIKASI --}}
        <div class="settings-card">

            <div class="settings-card-header">
                <div class="settings-icon">💻</div>
                <div>
                    <h3>Identitas Aplikasi</h3>
                    <p>Atur nama dan logo aplikasi yang ditampilkan pada sistem.</p>
                </div>
            </div>

            <div class="settings-card-body">

                <div class="settings-grid">

                    <div class="settings-field full">
                        <label>Nama Aplikasi</label>

                        <input
                            type="text"
                            name="app_name"
                            class="settings-input"
                            value="{{ old('app_name', $getSetting('app_name', 'SIPENA')) }}"
                            placeholder="SIPENA"
                        >

                        <div class="settings-hint">
                            Nama aplikasi yang akan digunakan sebagai identitas sistem.
                        </div>

                        @error('app_name')
                            <div class="settings-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="settings-field full">
                        <label>Logo Aplikasi</label>

                        <div class="settings-logo-area">

                            <div class="settings-logo-preview">
                                @if($getSetting('app_logo'))
                                    <img
                                        src="{{ asset('storage/' . $getSetting('app_logo')) }}"
                                        alt="Logo Aplikasi"
                                    >
                                @else
                                    <div class="settings-logo-placeholder">
                                        Belum ada logo
                                    </div>
                                @endif
                            </div>

                            <div style="flex: 1; min-width: 200px;">
                                <input
                                    type="file"
                                    name="app_logo"
                                    class="settings-input"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <div class="settings-hint" style="margin-top: 7px;">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </div>

                                @error('app_logo')
                                    <div class="settings-error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- PENGATURAN UJIAN --}}
        <div class="settings-card">

            <div class="settings-card-header">
                <div class="settings-icon">📝</div>
                <div>
                    <h3>Pengaturan Ujian</h3>
                    <p>Atur konfigurasi awal ketika Guru membuat paket ujian.</p>
                </div>
            </div>

            <div class="settings-card-body">

                <div class="settings-grid">

                    <div class="settings-field">
                        <label>Durasi Default Ujian (Menit)</label>

                        <input
                            type="number"
                            name="default_exam_duration"
                            class="settings-input"
                            min="1"
                            max="300"
                            value="{{ old('default_exam_duration', $getSetting('default_exam_duration', 60)) }}"
                            required
                        >

                        <div class="settings-hint">
                            Durasi awal yang otomatis digunakan saat Guru membuat paket ujian. Guru tetap dapat mengubahnya.
                        </div>

                        @error('default_exam_duration')
                            <div class="settings-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- KEAMANAN --}}
        <div class="settings-card">

            <div class="settings-card-header">
                <div class="settings-icon">🔐</div>
                <div>
                    <h3>Keamanan Ujian</h3>
                    <p>Atur batas pelanggaran yang tercatat selama siswa mengerjakan ujian.</p>
                </div>
            </div>

            <div class="settings-card-body">

                <div class="settings-note warning">
                    Batas pelanggaran menentukan jumlah pelanggaran sebelum sesi ujian dikunci otomatis. Pastikan mekanisme pengawasan sudah terhubung dengan pengaturan ini.
                </div>

                <div class="settings-field">
                    <label>Batas Pelanggaran Sebelum Terkunci</label>

                    <input
                        type="number"
                        name="violation_limit"
                        class="settings-input"
                        min="1"
                        max="20"
                        value="{{ old('violation_limit', $getSetting('violation_limit', 3)) }}"
                        required
                    >

                    <div class="settings-hint">
                        Contoh: jika diisi 3, sesi siswa akan dikunci setelah mencapai 3 pelanggaran.
                    </div>

                    @error('violation_limit')
                        <div class="settings-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="settings-card">

            <div class="settings-footer">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="settings-btn secondary"
                >
                    Kembali
                </a>

                <button type="submit" class="settings-btn">
                    💾 Simpan Pengaturan
                </button>

            </div>

        </div>

    </form>

</div>

@endsection
