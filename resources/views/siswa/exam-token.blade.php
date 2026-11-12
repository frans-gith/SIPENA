
@extends('layouts.siswa')

@section('title', 'Token Ujian')
@section('page-title', 'Verifikasi Token Ujian')

@section('content')
<div class="token-page">
    <div class="token-card">
        <div class="token-icon">🔐</div>

        <span class="eyebrow">VERIFIKASI PESERTA</span>
        <h2>{{ $schedule->exam->title }}</h2>
        <p class="description">
            Masukkan token yang diberikan oleh pengawas untuk membuka akses ujian.
        </p>

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('siswa.exam.start', $schedule->id) }}" method="POST">
            @csrf

            <label for="token">TOKEN UJIAN</label>
            <input
                type="text"
                id="token"
                name="token"
                placeholder="Masukkan token ujian"
                maxlength="20"
                autocomplete="off"
                required
                autofocus
            >

            @error('token')
                <small class="field-error">{{ $message }}</small>
            @enderror

            <button type="submit">Verifikasi & Mulai Ujian →</button>
        </form>

        <a href="{{ route('siswa.exam-room') }}" class="back-link">
            ← Kembali ke ruang ujian
        </a>
    </div>
</div>

<style>
.token-page {
    min-height: 65vh;
    display: grid;
    place-items: center;
    padding: 25px;
}
.token-card {
    width: 100%;
    max-width: 470px;
    padding: 38px;
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 22px;
    text-align: center;
    box-shadow: 0 15px 45px rgba(20, 40, 70, .07);
}
.token-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px;
    display: grid;
    place-items: center;
    border-radius: 20px;
    background: #edf4ff;
    font-size: 28px;
}
.eyebrow {
    color: #3976cf;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}
.token-card h2 {
    margin: 12px 0;
    color: #182b45;
}
.description {
    color: #7b8797;
    line-height: 1.7;
    font-size: 14px;
}
.token-card form {
    margin-top: 28px;
    text-align: left;
}
.token-card label {
    display: block;
    margin-bottom: 9px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
}
.token-card input {
    width: 100%;
    box-sizing: border-box;
    padding: 15px;
    border: 1px solid #dce4ee;
    border-radius: 11px;
    font-size: 17px;
    letter-spacing: 4px;
    text-align: center;
    text-transform: uppercase;
    outline: none;
}
.token-card input:focus {
    border-color: #3976cf;
    box-shadow: 0 0 0 3px rgba(57,118,207,.1);
}
.token-card button {
    width: 100%;
    margin-top: 18px;
    padding: 15px;
    border: 0;
    border-radius: 11px;
    color: white;
    background: #2869c7;
    font-weight: 800;
    cursor: pointer;
}
.token-card button:hover {
    background: #1e56a7;
}
.back-link {
    display: inline-block;
    margin-top: 24px;
    color: #68778b;
    font-size: 13px;
    text-decoration: none;
}
.alert-error {
    margin-top: 20px;
    padding: 12px;
    border-radius: 9px;
    color: #a52828;
    background: #fff0f0;
    font-size: 13px;
}
.field-error {
    color: #c33;
}
</style>
@endsection
