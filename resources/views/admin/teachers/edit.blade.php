@extends('admin.layouts.app')

@section('title', 'Edit Data Guru')
@section('page-title', 'Edit Data Guru')

@section('content')

<style>
    .teacher-page { max-width: 1050px; margin: auto; padding-bottom: 30px; }
    .page-heading { margin-bottom: 22px; }
    .page-heading h1 { color: #17233c; font-size: 25px; font-weight: 750; margin: 0 0 7px; }
    .page-heading p { color: #8792a5; font-size: 13px; margin: 0; }
    .form-card { background: white; border: 1px solid #edf0f5; border-radius: 13px; overflow: hidden; margin-bottom: 20px; box-shadow: 0 3px 12px rgba(20,35,65,.035); }
    .card-header { padding: 20px 24px; border-bottom: 1px solid #edf0f5; }
    .card-header h3 { color: #26334b; font-size: 15px; margin: 0 0 5px; font-weight: 750; }
    .card-header p { color: #98a1b1; font-size: 11px; margin: 0; }
    .card-body { padding: 24px; }
    .form-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 20px; }
    .form-group.full { grid-column: 1/-1; }
    .form-group label { display: block; color: #475467; font-size: 12px; font-weight: 650; margin-bottom: 8px; }
    .required { color: #e04444; }
    .form-control { width: 100%; box-sizing: border-box; padding: 12px 13px; border: 1px solid #e1e6ef; border-radius: 8px; outline: none; color: #344054; font-size: 12px; font-family: inherit; }
    .form-control:focus { border-color: #3157d5; box-shadow: 0 0 0 3px rgba(49,87,213,.08); }
    textarea.form-control { min-height: 95px; resize: vertical; }
    .hint { color: #98a1b1; font-size: 10px; margin-top: 6px; }
    .field-error { color: #d92d20; font-size: 11px; margin-top: 6px; }
    .alert-error { background: #fff0f0; color: #b42318; padding: 14px 17px; border-radius: 9px; margin-bottom: 18px; font-size: 12px; }
    .info-box { background: #edf4ff; color: #3157a5; border: 1px solid #dce8ff; padding: 14px 16px; border-radius: 9px; font-size: 11px; line-height: 1.6; margin-bottom: 20px; }
    .form-actions { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 18px 24px; background: #fafbfc; border-top: 1px solid #edf0f5; }
    .btn { display: inline-flex; align-items: center; justify-content: center; padding: 11px 18px; border-radius: 8px; border: none; text-decoration: none; font-size: 12px; font-weight: 650; cursor: pointer; }
    .btn-back { background: #eef0f4; color: #596579; }
    .btn-submit { background: #3157d5; color: white; }
    @media(max-width:650px) { .form-grid { grid-template-columns: 1fr; } .form-group.full { grid-column: auto; } .card-body { padding: 18px; } }
</style>

<div class="teacher-page">

    <div class="page-heading">
        <h1>Edit Data Guru</h1>
        <p>Perbarui identitas dan informasi akun guru.</p>
    </div>

    @if($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin:8px 0 0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- IDENTITAS GURU --}}
        <div class="form-card">

            <div class="card-header">
                <h3>Identitas Guru</h3>
                <p>Informasi pribadi dan identitas kepegawaian.</p>
            </div>

            <div class="card-body">

                <div class="form-grid">

                    <div class="form-group">
                        <label>NUPTK <span class="required">*</span></label>
                        <input type="text" name="nuptk" class="form-control"
                               value="{{ old('nuptk', $teacher->nuptk) }}" required>
                        @error('nuptk') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="full_name" class="form-control"
                               value="{{ old('full_name', $teacher->full_name) }}" required>
                        @error('full_name') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select name="gender" class="form-control" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" {{ old('gender', $teacher->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('gender', $teacher->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $teacher->phone) }}"
                               placeholder="Masukkan nomor telepon">
                        @error('phone') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full">
                        <label>Alamat</label>
                        <textarea name="address" class="form-control"
                                  placeholder="Masukkan alamat guru">{{ old('address', $teacher->address) }}</textarea>
                        @error('address') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                </div>

            </div>
        </div>

        {{-- AKUN LOGIN --}}
        <div class="form-card">

            <div class="card-header">
                <h3>Informasi Akun Login</h3>
                <p>Perbarui informasi yang digunakan guru untuk masuk ke SIPENA.</p>
            </div>

            <div class="card-body">

                <div class="info-box">
                    <strong>Informasi:</strong>
                    Kosongkan password jika tidak ingin mengubah password lama.
                    Jika guru belum memiliki akun login, password wajib diisi.
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Username <span class="required">*</span></label>
                        <input type="text" name="username" class="form-control"
                               value="{{ old('username', $teacher->username) }}" required>
                        @error('username') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $teacher->email) }}" required>
                        @error('email') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Kosongkan jika tidak diubah">
                        <div class="hint">Minimal 8 karakter jika ingin mengganti password.</div>
                        @error('password') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Ulangi password baru">
                    </div>

                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('admin.teachers.index') }}" class="btn btn-back">Kembali</a>
                <button type="submit" class="btn btn-submit">Simpan Perubahan</button>
            </div>

        </div>

    </form>

</div>

@endsection