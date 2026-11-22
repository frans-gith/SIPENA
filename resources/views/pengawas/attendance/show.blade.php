
@extends('pengawas.layouts.app')

@section('title', 'Kelola Absensi')
@section('page-title', 'Kelola Absensi')

@section('content')
<style>
    .attendance-page {
        width: 100%;
        color: #172033;
    }

    .attendance-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .attendance-heading h1 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .attendance-heading p {
        color: #718096;
        margin: 0;
        font-size: 14px;
    }

    .attendance-back {
        display: inline-flex;
        text-decoration: none;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .attendance-info {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .attendance-info h2 {
        font-size: 18px;
        margin: 0 0 14px;
        font-weight: 800;
    }

    .attendance-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .info-label {
        display: block;
        color: #8792a2;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 700;
    }

    .attendance-summary {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        padding: 15px;
    }

    .summary-card span {
        display: block;
        font-size: 12px;
        color: #788496;
        margin-bottom: 8px;
    }

    .summary-card strong {
        font-size: 25px;
        font-weight: 800;
    }

    .attendance-alert {
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .attendance-alert.success {
        color: #166534;
        background: #dcfce7;
    }

    .attendance-alert.error {
        color: #991b1b;
        background: #fee2e2;
    }

    .attendance-table-wrap {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        overflow: hidden;
    }

    .attendance-table-header {
        padding: 19px 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .attendance-table-header h2 {
        font-size: 16px;
        margin: 0;
        font-weight: 800;
    }

    .attendance-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .attendance-hint {
        color: #8792a2;
        font-size: 12px;
    }

    .btn-all-present {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid #bbf7d0;
        border-radius: 9px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-all-present:hover {
        background: #16a34a;
        border-color: #16a34a;
        color: #fff;
    }

    .btn-all-present:active {
        transform: scale(.97);
    }

    .attendance-table {
        width: 100%;
        border-collapse: collapse;
    }

    .attendance-table th {
        background: #f8fafc;
        color: #718096;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .04em;
        text-align: left;
        padding: 13px 16px;
        white-space: nowrap;
    }

    .attendance-table td {
        padding: 16px;
        border-top: 1px solid #edf0f4;
        font-size: 13px;
        vertical-align: middle;
    }

    .student-name {
        font-weight: 800;
        color: #172033;
    }

    .student-nipd {
        color: #8a94a5;
        font-size: 11px;
        margin-top: 4px;
    }

    .status-options {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .status-option {
        position: relative;
        cursor: pointer;
    }

    .status-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .status-option span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        border-radius: 7px;
        padding: 8px 11px;
        font-size: 11px;
        font-weight: 800;
        transition: .15s ease;
        white-space: nowrap;
    }

    .status-option input:checked + span {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
        box-shadow: 0 0 0 1px #2563eb inset;
    }

    .status-option.hadir input:checked + span {
        border-color: #16a34a;
        background: #f0fdf4;
        color: #15803d;
        box-shadow: 0 0 0 1px #16a34a inset;
    }

    .status-option.sakit input:checked + span {
        border-color: #d97706;
        background: #fffbeb;
        color: #b45309;
        box-shadow: 0 0 0 1px #d97706 inset;
    }

    .status-option.izin input:checked + span {
        border-color: #2563eb;
        background: #eff6ff;
        color: #1d4ed8;
        box-shadow: 0 0 0 1px #2563eb inset;
    }

    .status-option.alpha input:checked + span {
        border-color: #dc2626;
        background: #fef2f2;
        color: #b91c1c;
        box-shadow: 0 0 0 1px #dc2626 inset;
    }

    .attendance-note {
        width: 150px;
        max-width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        padding: 8px 9px;
        font-size: 12px;
        outline: none;
    }

    .attendance-note:focus {
        border-color: #2563eb;
    }

    .attendance-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border-top: 1px solid #edf0f4;
        flex-wrap: wrap;
    }

    .save-attendance {
        border: 0;
        background: #2563eb;
        color: #fff;
        padding: 12px 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s ease;
    }

    .save-attendance:hover {
        background: #1d4ed8;
    }

    .empty-attendance {
        padding: 35px 20px;
        text-align: center;
        color: #8792a2;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .attendance-summary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .attendance-info-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 650px) {
        .attendance-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .attendance-info-grid {
            grid-template-columns: 1fr;
        }

        .attendance-table-wrap {
            overflow-x: auto;
        }

        .attendance-table {
            min-width: 850px;
        }

        .attendance-heading h1 {
            font-size: 21px;
        }

        .attendance-footer {
            align-items: stretch;
        }

        .save-attendance {
            width: 100%;
        }

        .attendance-table-header {
            align-items: flex-start;
        }

        .attendance-header-actions {
            width: 100%;
        }

        .btn-all-present {
            width: 100%;
        }
    }
</style>

<div class="attendance-page">

    <a href="{{ route('pengawas.attendance.index') }}" class="attendance-back">
        ← Kembali ke Daftar Absensi
    </a>

    <div class="attendance-heading">
        <div>
            <h1>Kelola Absensi Siswa</h1>
            <p>Tentukan status kehadiran siswa secara manual.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="attendance-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="attendance-alert error">
            <strong>Absensi belum berhasil disimpan.</strong>
            <ul style="margin:7px 0 0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="attendance-info">
        <h2>{{ $schedule->exam->name ?? 'Ujian' }}</h2>

        <div class="attendance-info-grid">
            <div>
                <span class="info-label">Kelas</span>
                <span class="info-value">
                    {{ $schedule->classRoom->name ?? '-' }}
                </span>
            </div>

            <div>
                <span class="info-label">Tanggal Ujian</span>
                <span class="info-value">
                    {{ $schedule->start_time
                        ? \Carbon\Carbon::parse($schedule->start_time)->format('d/m/Y')
                        : '-' }}
                </span>
            </div>

            <div>
                <span class="info-label">Jumlah Siswa</span>
                <span class="info-value">{{ $summary['total'] }} siswa</span>
            </div>
        </div>
    </div>

    <div class="attendance-summary">
        <div class="summary-card">
            <span>Total Siswa</span>
            <strong>{{ $summary['total'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Hadir</span>
            <strong style="color:#16a34a">{{ $summary['hadir'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Sakit</span>
            <strong style="color:#d97706">{{ $summary['sakit'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Izin</span>
            <strong style="color:#2563eb">{{ $summary['izin'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Alpha</span>
            <strong style="color:#dc2626">{{ $summary['alpha'] }}</strong>
        </div>
    </div>

    <form
        action="{{ route('pengawas.attendance.save', $schedule->id) }}"
        method="POST"
        id="attendanceForm"
    >
        @csrf

        <div class="attendance-table-wrap">

            <div class="attendance-table-header">
                <h2>Daftar Kehadiran Siswa</h2>

                <div class="attendance-header-actions">
                    <span class="attendance-hint">
                        Pilih status untuk setiap siswa
                    </span>

                    @if($students->count())
                        <button
                            type="button"
                            class="btn-all-present"
                            id="markAllPresent"
                        >
                            <i class="fas fa-check-double"></i>
                            Hadirkan Semua Siswa
                        </button>
                    @endif
                </div>
            </div>

            @if($students->count())

                <div style="overflow-x:auto;">
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th style="width:55px;">No.</th>
                                <th>Nama Siswa</th>
                                <th>Status Kehadiran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($students as $index => $student)
                                <tr>
                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <div class="student-name">
                                            {{ $student->full_name }}
                                        </div>

                                        <div class="student-nipd">
                                            NIPD: {{ $student->nipd ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="status-options">

                                            @foreach([
                                                'hadir' => 'Hadir',
                                                'sakit' => 'Sakit',
                                                'izin' => 'Izin',
                                                'alpha' => 'Alpha',
                                            ] as $value => $label)

                                                <label class="status-option {{ $value }}">
                                                    <input
                                                        type="radio"
                                                        name="attendance[{{ $student->id }}]"
                                                        value="{{ $value }}"
                                                        {{ old(
                                                            'attendance.'.$student->id,
                                                            $student->attendance_status
                                                        ) === $value ? 'checked' : '' }}
                                                        required
                                                    >

                                                    <span>{{ $label }}</span>
                                                </label>

                                            @endforeach

                                        </div>
                                    </td>

                                    <td>
                                        <input
                                            type="text"
                                            class="attendance-note"
                                            name="notes[{{ $student->id }}]"
                                            placeholder="Opsional..."
                                            value="{{ old(
                                                'notes.'.$student->id,
                                                $student->attendance_notes
                                            ) }}"
                                        >
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="attendance-footer">
                    <span class="attendance-hint">
                        Pastikan seluruh siswa sudah dipilih statusnya sebelum menyimpan.
                    </span>

                    <button type="submit" class="save-attendance">
                        <i class="fas fa-save"></i>
                        Simpan Absensi
                    </button>
                </div>

            @else

                <div class="empty-attendance">
                    Tidak ada data siswa untuk kelas ini.
                </div>

            @endif

        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const markAllButton = document.getElementById('markAllPresent');

    if (!markAllButton) {
        return;
    }

    markAllButton.addEventListener('click', function () {
        const presentRadios = document.querySelectorAll(
            'input[type="radio"][value="hadir"]'
        );

        if (!presentRadios.length) {
            return;
        }

        presentRadios.forEach(function (radio) {
            radio.checked = true;

            radio.dispatchEvent(new Event('change', {
                bubbles: true
            }));
        });

        markAllButton.innerHTML =
            '<i class="fas fa-check-circle"></i> Semua Siswa Hadir';

        markAllButton.style.background = '#16a34a';
        markAllButton.style.borderColor = '#16a34a';
        markAllButton.style.color = '#ffffff';
    });
});
</script>
@endsection
