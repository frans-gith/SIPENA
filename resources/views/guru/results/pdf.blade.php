```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Hasil Ujian SIPENA</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .header h1 {
            font-size: 19px;
            margin: 0 0 5px;
            color: #1e3a8a;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .report-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin: 15px 0;
            text-transform: uppercase;
        }

        .identity {
            width: 100%;
            margin-bottom: 15px;
        }

        .identity td {
            padding: 5px;
            vertical-align: top;
        }

        .statistics {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .statistics td {
            width: 20%;
            border: 1px solid #d1d5db;
            padding: 10px 5px;
            text-align: center;
        }

        .statistics .label {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .statistics .value {
            font-size: 17px;
            font-weight: bold;
            color: #1e3a8a;
        }

        h3 {
            font-size: 12px;
            margin: 15px 0 8px;
            color: #1e3a8a;
        }

        .result-table {
            width: 100%;
            border-collapse: collapse;
        }

        .result-table th {
            background: #1e3a8a;
            color: white;
            padding: 8px 5px;
            border: 1px solid #1e3a8a;
            font-size: 9px;
            text-align: center;
        }

        .result-table td {
            padding: 7px 5px;
            border: 1px solid #d1d5db;
            font-size: 9px;
        }

        .center {
            text-align: center;
        }

        .score {
            font-weight: bold;
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #6b7280;
            text-align: right;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #6b7280;
        }

        .signature {
            width: 100%;
            margin-top: 35px;
        }

        .signature td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 5px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>SIPENA</h1>
        <p>Sistem Informasi Penilaian dan Evaluasi Akademik</p>
        <p>Laporan Rekapitulasi Hasil Ujian</p>
    </div>

    <div class="report-title">
        Rekapitulasi Hasil Ujian
    </div>

    <table class="identity">
        <tr>
            <td width="15%">Paket Ujian</td>
            <td width="35%">: {{ $examFilter }}</td>

            <td width="15%">Kelas</td>
            <td width="35%">: {{ $classFilter }}</td>
        </tr>

        <tr>
            <td>Tanggal Cetak</td>
            <td>: {{ $printedAt->format('d-m-Y H:i') }}</td>

            <td>Jumlah Peserta</td>
            <td>: {{ $summary->total_results }} siswa</td>
        </tr>
    </table>

    <h3>Ringkasan Nilai</h3>

    <table class="statistics">
        <tr>
            <td>
                <div class="label">Jumlah Peserta</div>
                <div class="value">
                    {{ $summary->total_results }}
                </div>
            </td>

            <td>
                <div class="label">Nilai Rata-rata</div>
                <div class="value">
                    {{ number_format($summary->average_score, 2, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="label">Nilai Tertinggi</div>
                <div class="value">
                    {{ number_format($summary->highest_score, 2, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="label">Nilai Terendah</div>
                <div class="value">
                    {{ number_format($summary->lowest_score, 2, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="label">Lulus</div>
                <div class="value">
                    {{ $summary->passed_count }}
                </div>
            </td>
        </tr>
    </table>

    <table class="statistics">
        <tr>
            <td>
                <div class="label">Tidak Lulus</div>
                <div class="value">
                    {{ $summary->failed_count }}
                </div>
            </td>

            <td>
                <div class="label">Belum Dinilai</div>
                <div class="value">
                    {{ $summary->pending_count }}
                </div>
            </td>

            <td>
                <div class="label">Kategori Tinggi (≥80)</div>
                <div class="value">
                    {{ $results->where('score_category', 'Tinggi')->count() }}
                </div>
            </td>

            <td>
                <div class="label">Kategori Sedang (60–79,99)</div>
                <div class="value">
                    {{ $results->where('score_category', 'Sedang')->count() }}
                </div>
            </td>

            <td>
                <div class="label">Kategori Rendah (&lt;60)</div>
                <div class="value">
                    {{ $results->where('score_category', 'Rendah')->count() }}
                </div>
            </td>
        </tr>
    </table>

    <h3>Daftar Rekapitulasi dan Peringkat Siswa</h3>

    <table class="result-table">
        <thead>
            <tr>
                <th width="5%">Peringkat</th>
                <th width="15%">Nama Siswa</th>
                <th width="8%">NIS</th>
                <th width="7%">Kelas</th>
                <th width="13%">Paket Ujian</th>
                <th width="10%">Mata Pelajaran</th>
                <th width="6%">Benar</th>
                <th width="6%">Salah</th>
                <th width="6%">Kosong</th>
                <th width="7%">Nilai</th>
                <th width="8%">Kategori</th>
                <th width="9%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($results as $result)
                <tr>
                    <td class="center">
                        {{ $result->rank }}
                    </td>

                    <td>
                        {{ $result->student_name }}
                    </td>

                    <td class="center">
                        {{ $result->nipd ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $result->class_name ?? '-' }}
                    </td>

                    <td>
                        {{ $result->exam_title }}
                    </td>

                    <td>
                        {{ $result->subject_name ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $result->correct_answers }}
                    </td>

                    <td class="center">
                        {{ $result->wrong_answers }}
                    </td>

                    <td class="center">
                        {{ $result->unanswered }}
                    </td>

                    <td class="score">
                        {{ number_format((float) $result->final_score, 2, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $result->score_category }}
                    </td>

                    <td class="center">
                        @if ($result->grade_status === 'passed')
                            Lulus
                        @elseif ($result->grade_status === 'failed')
                            Tidak Lulus
                        @else
                            Menunggu
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="empty">
                        Belum ada data hasil ujian untuk filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td>
                Dicetak melalui SIPENA
            </td>

            <td>
                Mengetahui,<br>
                Guru Mata Pelajaran
                <br><br><br><br>
                (........................................)
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen dibuat secara otomatis oleh SIPENA.
    </div>

</body>
</html>
```