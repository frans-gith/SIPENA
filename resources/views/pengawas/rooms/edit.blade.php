
@extends('pengawas.layouts.app')

@section('content')
<div class="room-page">
    <div class="page-heading">
        <div>
            <a href="{{ route('pengawas.rooms.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke ruang ujian
            </a>
            <h1>Edit Ruang Ujian</h1>
            <p>Perbarui informasi ruang {{ $room->name }}.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="form-card">
        <div class="form-card-heading">
            <div class="heading-icon">
                <i class="fas fa-edit"></i>
            </div>
            <div>
                <h2>Informasi Ruang</h2>
                <p>Ubah informasi sesuai kebutuhan.</p>
            </div>
        </div>

        <form action="{{ route('pengawas.rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nama Ruang <span>*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $room->name) }}"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="location">Lokasi Ruang</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location', $room->location) }}"
                        maxlength="255"
                        placeholder="Contoh: Lantai 1, Gedung Utama"
                    >
                    @error('location')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="capacity">Kapasitas Siswa <span>*</span></label>
                    <input
                        type="number"
                        id="capacity"
                        name="capacity"
                        value="{{ old('capacity', $room->capacity) }}"
                        min="1"
                        max="1000"
                        required
                    >
                    <small class="field-help">
                        Kapasitas tidak boleh lebih kecil dari jumlah penempatan siswa yang sudah ada.
                    </small>
                    @error('capacity')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="description">Keterangan</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="1000"
                    >{{ old('description', $room->description) }}</textarea>
                    @error('description')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label class="toggle-label">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $room->is_active) ? 'checked' : '' }}
                        >
                        <span>
                            <strong>Ruang aktif</strong>
                            <small>Jika dinonaktifkan, ruang tidak dapat menerima penempatan siswa baru.</small>
                        </span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('pengawas.rooms.index') }}" class="btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.room-page{max-width:1050px;margin:0 auto;padding:24px;color:#172033}
.page-heading{margin-bottom:24px}
.back-link{display:inline-flex;gap:8px;align-items:center;color:#64748b;text-decoration:none;font-size:13px;margin-bottom:14px}
.back-link:hover{color:#2563eb}
.page-heading h1{font-size:27px;font-weight:750;margin:0 0 7px}
.page-heading p,.form-card-heading p{margin:0;color:#718096;font-size:14px}
.form-card{background:#fff;border:1px solid #e8edf3;border-radius:16px;padding:26px;box-shadow:0 5px 22px rgba(15,23,42,.04)}
.form-card-heading{display:flex;gap:14px;align-items:center;padding-bottom:22px;border-bottom:1px solid #edf0f4;margin-bottom:24px}
.heading-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:13px;background:#eff6ff;color:#2563eb;font-size:20px}
.form-card-heading h2{font-size:18px;margin:0 0 5px;font-weight:700}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.form-group{display:flex;flex-direction:column;gap:8px}
.form-group label{font-size:13px;font-weight:650;color:#344054}
.form-group label span{color:#dc2626}
.form-group input:not([type=checkbox]),.form-group textarea{width:100%;border:1px solid #dce2ea;border-radius:9px;padding:12px 13px;font:inherit;font-size:14px;color:#172033;background:#fff;outline:none;box-sizing:border-box}
.form-group input:focus,.form-group textarea:focus{border-color:#6095f5;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
.form-group textarea{resize:vertical}
.full-width{grid-column:1/-1}
.field-help{font-size:12px;color:#8490a2}
.field-error{font-size:12px;color:#dc2626}
.toggle-label{display:flex;align-items:flex-start;gap:12px;padding:15px;border:1px solid #e5eaf0;border-radius:10px;cursor:pointer}
.toggle-label input{margin-top:3px;width:16px;height:16px;accent-color:#2563eb}
.toggle-label span{display:flex;flex-direction:column;gap:5px}
.toggle-label strong{font-size:13px}
.toggle-label small{font-size:12px;color:#718096;font-weight:400}
.form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:28px;padding-top:20px;border-top:1px solid #edf0f4}
.btn-primary,.btn-secondary{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 17px;border-radius:9px;font-size:13px;font-weight:650;text-decoration:none;cursor:pointer;border:0}
.btn-primary{background:#2563eb;color:#fff}
.btn-primary:hover{background:#1d4ed8}
.btn-secondary{background:#f1f5f9;color:#475569}
.alert{padding:14px 17px;border-radius:10px;margin-bottom:20px;font-size:13px}
.alert-danger{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
.alert ul{margin:8px 0 0;padding-left:20px}
@media(max-width:650px){.room-page{padding:16px}.form-card{padding:18px}.form-grid{grid-template-columns:1fr}.full-width{grid-column:auto}.page-heading h1{font-size:23px}.form-actions{flex-direction:column-reverse}.form-actions>*{width:100%;box-sizing:border-box}}
</style>
@endsection
