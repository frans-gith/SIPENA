
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Ujian - SIPENA</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 15mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #263247;
            font-size: 10px;
            margin: 0;
            background: #fff;
        }

        .document {
            width: 100%;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #263e68;
            padding-bottom: 13px;
            margin-bottom: 18px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-title {
            text-align: center;
        }

        .header-title h1 {
            margin: 0;
            color: #263e68;
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .header-title h2 {
            margin: 5px 0;
            color: #34445d;
            font-size: 13px;
            font-weight: bold;
        }

        .header-title p {
            margin: 3px 0;
            color: #718096;
            font-size: 9px;
        }

        .report-title {
            text-align: center;
            margin: 18px 0;
        }

        .report-title h2 {
            margin: 0;
            color: #263e68;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .report-title p {
            margin: 6px 0 0;
            color: #718096;
            font-size: 9px;
        }

        .information {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .information td {
            padding: 5px 7px;
            vertical-align: top;
            font-size: 10px;
        }

        .information .label {
            width: 105px;
            color: #718096;
        }

        .information .separator {
            width: 12px;
            text-align: center;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: separate;
            border-spacing: 7px 0;
        }

        .summary td {
            width: 20%;
            padding: 10px 9px;
            border: 1px solid #e5eaf1;
            border-radius: 5px;
            background: #f8fafd;
        }

        .summary-label {
            display: block;
            color: #718096;
            font-size: 8px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .summary-value {
            display: block;
            color: #263e68;
            font-size: 16px;
            font-weight: bold;
        }

        .section-heading {
            margin: 15px 0 8px;
            color: #263e68;
            font-size: 11px;
            font-weight: bold;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        .results-table thead {
            display: table-header-group;
        }

        .results-table th {
            padding: 8px 5px;
            color: #fff;
            background: #263e68;
            border: 1px solid #263e68;
            font-size: 8px;
            text-align: center;
        }

        .results-table td {
            padding: 7px 5px;
            border: 1px solid #dfe5ed;
            font-size: 8px;
            vertical-align: middle;
        }

        .results-table tbody tr:nth-child(even) {
            background: #f7f9fc;
        }

        .center {
            text-align: center;
        }

        .left {
            text-align: left;
        }

        .student-name {
            font-weight: bold;
            color: #34445d;
        }

        .score {
            font-weight: bold;
            color: #263e68;
        }

        .status {
            display: inline-block;
            padding: 4px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
            white-space: nowrap;
        }

        .passed {
            color: #237b51;
            background: #e5f5ec;
        }

        .failed {
            color: #c44752;
            background: #fcebed;
        }

        .pending {
            color: #a87927;
            background: #fff3dc;
        }

        .empty {
            padding: 25px !important;
            text-align: center;
            color: #8994a5;
        }

        .footer {
            width: 100%;
            margin-top: 25px;
            page-break-inside: avoid;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-table td {
            width: 50%;
            vertical-align: top;
            font-size: 9px;
        }

        .signature {
            width: 220px;
            margin-left: auto;
            text-align: center;
            line-height: 1.6;
        }

        .signature-space {
            height: 55px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .footer-note {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #dfe5ed;
            color: #8994a5;
            font-size: 8px;
            text-align: center;
        }

        @media screen {
            body {
                padding: 20px;
            }
        }

        @media print {
            body {
                padding: 0;
            }
        }
    </style>
</head>

<body>

<div class="document">

    {{-- KOP LAPORAN --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="header-title">
                    <h1>SIPENA</h1>
                    <h2>SISTEM INFORMASI PENILAIAN AKADEMIK</h2>
                    <p>LAPORAN RESMI HASIL UJIAN SISWA</p>
                </td>
            </tr>
        </table>
    </div>

    {{-- JUDUL --}}
    <div class="report-title">
        <h2>Laporan Hasil Ujian</h2>
        <p>Rekapitulasi hasil evaluasi akademik peserta didik</p>
    </div>

    {{-- INFORMASI LAPORAN --}}
    <table class="information">
        <tr>
            <td class="label">Jenis Laporan</td>
            <td class="separator">:</td>
            <td>Hasil Ujian Siswa</td>

            <td class="label">Tanggal Cetak</td>
            <td class="separator">:</td>
            <td>
                {{ isset($printedAt) ? $printedAt->format('d-m-Y H:i') : now()->format('d-m-Y H:i') }}
            </td>
        </tr>

        <tr>
            <td class="label">Ujian</td>
            <td class="separator">:</td>
            <td>{{ $examFilter ?? 'Semua Ujian' }}</td>

            <td class="label">Kelas</td>
            <td class="separator">:</td>
            <td>{{ $classFilter ?? 'Semua Kelas' }}</td>
        </tr>
    </table>

    {{-- RINGKASAN --}}
    <div class="section-heading">RINGKASAN HASIL UJIAN</div>

    <table class="summary">
        <tr>
            <td>
                <span class="summary-label">Total Peserta</span>
                <span class="summary-value">
                    {{ number_format($summary->count ?? 0, 0, ',', '.') }}
                </span>
            </td>

            <td>
                <span class="summary-label">Rata-rata Nilai</span>
                <span class="summary-value">
                    {{ number_format($summary->average ?? 0, 2, ',', '.') }}
                </span>
            </td>

            <td>
                <span class="summary-label">Nilai Tertinggi</span>
                <span class="summary-value">
                    {{ number_format($summary->max ?? 0, 2, ',', '.') }}
                </span>
            </td>

            <td>
                <span class="summary-label">Nilai Terendah</span>
                <span class="summary-value">
                    {{ number_format($summary->min ?? 0, 2, ',', '.') }}
                </span>
            </td>

            <td>
                <span class="summary-label">Jumlah Lulus</span>
                <span class="summary-value">
                    {{ number_format($summary->passed ?? 0, 0, ',', '.') }}
                </span>
            </td>
        </tr>
    </table>

    {{-- TABEL HASIL --}}
    <div class="section-heading">DAFTAR HASIL UJIAN PESERTA DIDIK</div>

    <table class="results-table">

        <thead>
            <tr>
                <th width="4%">No.</th>
                <th width="5%">Peringkat</th>
                <th width="17%">Nama Siswa</th>
                <th width="9%">NIPD</th>
                <th width="8%">Kelas</th>
                <th width="15%">Ujian</th>
                <th width="6%">Jumlah Soal</th>
                <th width="6%">Benar</th>
                <th width="6%">Salah</th>
                <th width="6%">Kosong</th>
                <th width="8%">Nilai Akhir</th>
                <th width="10%">Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($results as $index => $result)

                @php
                    $status = strtolower((string) ($result->grade_status ?? 'pending'));

                    $statusLabel = [
                        'passed' => 'LULUS',
                        'failed' => 'TIDAK LULUS',
                        'pending' => 'BELUM DINILAI',
                    ][$status] ?? strtoupper($status);

                    $statusClass = [
                        'passed' => 'passed',
                        'failed' => 'failed',
                        'pending' => 'pending',
                    ][$status] ?? 'pending';
                @endphp

                <tr>
                    <td class="center">{{ $index + 1 }}</td>

                    <td class="center">
                        {{ $result->rank ?? '-' }}
                    </td>

                    <td class="left">
                        <span class="student-name">
                            {{ $result->student_name ?? '-' }}
                        </span>
                    </td>

                    <td class="center">
                        {{ $result->nipd ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $result->class_name ?? '-' }}
                    </td>

                    <td class="left">
                        {{ $result->exam_title ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $result->total_questions ?? 0 }}
                    </td>

                    <td class="center">
                        {{ $result->correct_answers ?? 0 }}
                    </td>

                    <td class="center">
                        {{ $result->wrong_answers ?? 0 }}
                    </td>

                    <td class="center">
                        {{ $result->unanswered ?? 0 }}
                    </td>

                    <td class="center">
                        <span class="score">
                            {{ $result->final_score !== null
                                ? number_format((float) $result->final_score, 2, ',', '.')
                                : '-' }}
                        </span>
                    </td>

                    <td class="center">
                        <span class="status {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="12" class="empty">
                        Belum ada data hasil ujian yang dapat ditampilkan.
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="footer">

        <table class="footer-table">
            <tr>
                <td>
                    <p>
                        Dokumen ini dibuat secara otomatis melalui sistem SIPENA.
                    </p>
                </td>

                <td>
                    <div class="signature">
                        <p>
                            Purwokerto,
                            {{ isset($printedAt) ? $printedAt->format('d F Y') : now()->format('d F Y') }}
                        </p>

                        <p>Administrator SIPENA</p>

                        <div class="signature-space"></div>

                        <p class="signature-name">
                            Admin SIPENA
                        </p>
                    </div>
                </td>
            </tr>
        </table>

    </div>

    <div class="footer-note">
        Laporan ini merupakan dokumen hasil rekapitulasi ujian yang dihasilkan oleh Sistem Informasi Penilaian Akademik (SIPENA).
    </div>

</div>

</body>
</html>
