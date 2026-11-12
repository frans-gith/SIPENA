
@extends('admin.layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="subject-page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">MANAJEMEN AKADEMIK</span>
            <h1>Edit Mata Pelajaran</h1>
            <p>Perbarui informasi {{ $subject->name }}.</p>
        </div>
        <a href="{{ route('admin.subjects.show', $subject->id) }}" class="btn btn-light">← Kembali</a>
    </div>

    <div class="form-card">
        <div class="card-heading">
            <div>
                <h2>Perbarui Informasi</h2>
                <p>Ubah informasi mata pelajaran dan guru pengampu.</p>
            </div>
            <span class="form-icon">✏️</span>
        </div>

        <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label for="code">Kode Mata Pelajaran <span>*</span></label>
                    <input type="text" name="code" id="code"
                        value="{{ old('code', $subject->code) }}"
                        maxlength="50" required>
                    @error('code') <small class="error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="name">Nama Mata Pelajaran <span>*</span></label>
                    <input type="text" name="name" id="name"
                        value="{{ old('name', $subject->name) }}"
                        maxlength="255" required>
                    @error('name') <small class="error">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    placeholder="Tuliskan deskripsi mata pelajaran...">{{ old('description', $subject->description) }}</textarea>
                @error('description') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="teacher-section">
                <div class="teacher-heading">
                    <div>
                        <h3>Guru Pengampu</h3>
                        <p>Centang guru yang ditugaskan mengampu mata pelajaran ini.</p>
                    </div>
                    <span>{{ count($selectedTeachers) }} Terpilih</span>
                </div>

                @error('teacher_ids') <small class="error">{{ $message }}</small> @enderror

                <div class="teacher-list">
                    @forelse($teachers as $teacher)
                        <label class="teacher-option">
                            <input type="checkbox" name="teacher_ids[]" value="{{ $teacher->id }}"
                                {{ in_array($teacher->id, old('teacher_ids', $selectedTeachers)) ? 'checked' : '' }}>
                            <span class="teacher-avatar">
                                {{ strtoupper(substr($teacher->full_name, 0, 1)) }}
                            </span>
                            <span class="teacher-info">
                                <strong>{{ $teacher->full_name }}</strong>
                                <small>NUPTK: {{ $teacher->nuptk ?: '-' }}</small>
                            </span>
                        </label>
                    @empty
                        <p class="empty-teachers">Belum ada data guru yang tersedia.</p>
                    @endforelse
                </div>
                @error('teacher_ids.*') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-info">
                <span>ℹ️</span>
                <p>Guru yang tidak dicentang akan dihapus dari daftar penugasan mata pelajaran ini setelah perubahan disimpan.</p>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.subjects.show', $subject->id) }}" class="btn btn-light">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.subject-page { max-width:1050px; margin:auto; color:#172033; }
.page-heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:25px; }
.eyebrow { color:#64748b; font-size:11px; font-weight:800; letter-spacing:1.5px; }
.page-heading h1 { margin:7px 0; font-size:27px; font-weight:800; }
.page-heading p,.card-heading p { margin:0; color:#718096; font-size:13px; }
.btn { display:inline-flex; align-items:center; justify-content:center; padding:11px 16px; border:0; border-radius:9px; text-decoration:none; font-size:13px; font-weight:700; cursor:pointer; }
.btn-light { background:#f1f5f9; color:#475569; }
.btn-primary { background:#315fca; color:#fff; }
.form-card { padding:28px; background:#fff; border:1px solid #e8edf3; border-radius:16px; }
.card-heading { display:flex; justify-content:space-between; align-items:center; padding-bottom:22px; margin-bottom:24px; border-bottom:1px solid #edf0f4; }
.card-heading h2 { margin:0 0 6px; font-size:18px; font-weight:800; }
.form-icon { width:46px; height:46px; display:grid; place-items:center; background:#eff6ff; border-radius:13px; font-size:22px; }
.form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
.form-group { margin-bottom:21px; }
.form-group label { display:block; margin-bottom:9px; color:#334155; font-size:13px; font-weight:700; }
.form-group label span { color:#ef4444; }
.form-group input,.form-group textarea { width:100%; padding:12px 13px; border:1px solid #dce3ec; border-radius:9px; background:#fff; color:#263449; font-size:13px; outline:none; }
.form-group input { min-height:45px; }
.form-group textarea { resize:vertical; }
.form-group input:focus,.form-group textarea:focus { border-color:#4778dc; box-shadow:0 0 0 3px rgba(71,120,220,.1); }
.error { display:block; margin-top:6px; color:#dc2626; font-size:12px; }
.teacher-section { margin-top:8px; padding:20px; border:1px solid #e8edf3; border-radius:12px; }
.teacher-heading { display:flex; justify-content:space-between; gap:15px; margin-bottom:17px; }
.teacher-heading h3 { margin:0 0 5px; font-size:15px; }
.teacher-heading p { margin:0; color:#718096; font-size:12px; }
.teacher-heading > span { height:fit-content; padding:6px 9px; border-radius:7px; background:#eff6ff; color:#315fca; font-size:10px; font-weight:800; }
.teacher-list { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
.teacher-option { display:flex; align-items:center; gap:11px; padding:12px; border:1px solid #e8edf3; border-radius:10px; cursor:pointer; }
.teacher-option:has(input:checked) { border-color:#7ca2ee; background:#f5f8ff; }
.teacher-option input { accent-color:#315fca; }
.teacher-avatar { width:35px; height:35px; display:grid; place-items:center; border-radius:10px; background:#eff6ff; color:#315fca; font-weight:800; }
.teacher-info strong,.teacher-info small { display:block; }
.teacher-info strong { color:#334155; font-size:12px; }
.teacher-info small { margin-top:4px; color:#94a3b8; font-size:10px; }
.empty-teachers { color:#94a3b8; font-size:13px; }
.form-info { display:flex; gap:10px; margin-top:18px; padding:13px 15px; background:#f5f8ff; border:1px solid #e1eaff; border-radius:10px; color:#526581; font-size:12px; }
.form-info p { margin:0; line-height:1.6; }
.form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:25px; padding-top:20px; border-top:1px solid #edf0f4; }
@media(max-width:650px) { .page-heading { align-items:flex-start; flex-direction:column; } .form-card { padding:18px; } .form-row,.teacher-list { grid-template-columns:1fr; gap:0; } .teacher-option { margin-bottom:9px; } }
</style>
@endpush
