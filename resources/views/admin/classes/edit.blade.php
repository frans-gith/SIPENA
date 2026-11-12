
@extends('admin.layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="class-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAJEMEN AKADEMIK</span>
            <h1>Edit Kelas</h1>
            <p>Perbarui informasi kelas {{ $class->name }}.</p>
        </div>

        <a href="{{ route('admin.classes.index') }}" class="btn btn-light">
            ← Kembali
        </a>
    </div>

    <div class="form-card">
        <div class="card-heading">
            <div>
                <h2>Perbarui Informasi Kelas</h2>
                <p>Ubah informasi kelas melalui formulir berikut.</p>
            </div>
            <span class="form-icon">✏️</span>
        </div>

        <form action="{{ route('admin.classes.update', $class->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="academic_year_id">Tahun Akademik <span>*</span></label>
                <select name="academic_year_id" id="academic_year_id" required>
                    <option value="">-- Pilih Tahun Akademik --</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}"
                            {{ old('academic_year_id', $class->academic_year_id) == $year->id ? 'selected' : '' }}>
                            {{ $year->name }}
                            {{ $year->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="level">Tingkat Kelas <span>*</span></label>
                    <select name="level" id="level" required>
                        <option value="">-- Pilih Tingkat --</option>
                        <option value="X" {{ old('level', $class->level) == 'X' ? 'selected' : '' }}>Kelas X</option>
                        <option value="XI" {{ old('level', $class->level) == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                        <option value="XII" {{ old('level', $class->level) == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                    </select>
                    @error('level')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="name">Nama Kelas <span>*</span></label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $class->name) }}"
                        placeholder="Contoh: X A"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-info">
                <span>ℹ️</span>
                <p>Perubahan nama kelas perlu diperhatikan karena pencocokan jumlah siswa saat ini menggunakan nama kelas pada data siswa.</p>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.classes.show', $class->id) }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.class-page { max-width:1050px; margin:auto; color:#172033; }
.page-heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:26px; }
.eyebrow { color:#64748b; font-size:11px; font-weight:800; letter-spacing:1.5px; }
.page-heading h1 { margin:7px 0; font-size:27px; font-weight:800; }
.page-heading p,.card-heading p { margin:0; color:#718096; font-size:13px; }
.form-card { background:#fff; border:1px solid #e8edf3; border-radius:16px; padding:28px; box-shadow:0 5px 20px rgba(15,23,42,.035); }
.card-heading { display:flex; justify-content:space-between; align-items:center; padding-bottom:22px; margin-bottom:24px; border-bottom:1px solid #edf0f4; }
.card-heading h2 { margin:0 0 6px; font-size:18px; font-weight:800; }
.form-icon { width:46px; height:46px; display:grid; place-items:center; background:#eff6ff; border-radius:13px; font-size:22px; }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
.form-group { margin-bottom:21px; }
.form-group label { display:block; margin-bottom:9px; font-size:13px; font-weight:700; color:#334155; }
.form-group label span { color:#ef4444; }
.form-group input,.form-group select { width:100%; min-height:45px; padding:11px 13px; border:1px solid #dce3ec; border-radius:9px; background:#fff; color:#263449; font-size:13px; outline:none; }
.form-group input:focus,.form-group select:focus { border-color:#4778dc; box-shadow:0 0 0 3px rgba(71,120,220,.1); }
.error { display:block; margin-top:6px; color:#dc2626; font-size:12px; }
.form-info { display:flex; gap:10px; align-items:flex-start; padding:13px 15px; background:#f5f8ff; border:1px solid #e1eaff; border-radius:10px; color:#526581; font-size:12px; }
.form-info p { margin:0; line-height:1.6; }
.form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:25px; padding-top:20px; border-top:1px solid #edf0f4; }
.btn { display:inline-flex; align-items:center; justify-content:center; padding:11px 17px; border:0; border-radius:9px; text-decoration:none; font-size:13px; font-weight:700; cursor:pointer; }
.btn-light { background:#f1f5f9; color:#475569; }
.btn-primary { background:#315fca; color:white; }
.btn:hover { opacity:.88; }
@media(max-width:650px) { .page-heading { align-items:flex-start; flex-direction:column; } .form-card { padding:19px; } .form-row { grid-template-columns:1fr; gap:0; } }
</style>
@endpush
