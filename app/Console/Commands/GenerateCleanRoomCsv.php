<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class GenerateCleanRoomCsv extends Command
{
    protected $signature = 'sipena:generate-clean-room-csv';

    protected $description = 'Membuat 11 CSV ruang ujian berdasarkan data siswa di database';

    public function handle(): int
    {
        $sourceDir = storage_path('app/room-import');
        $outputDir = storage_path('app/room-import-fixed');

        if (!File::isDirectory($sourceDir)) {
            $this->error("Folder sumber tidak ditemukan: {$sourceDir}");
            return self::FAILURE;
        }

        // Pastikan seluruh 11 CSV sumber tersedia.
        for ($i = 1; $i <= 11; $i++) {
            $path = $sourceDir . DIRECTORY_SEPARATOR . "RUANG {$i}.csv";

            if (!File::exists($path)) {
                $this->error("File tidak ditemukan: RUANG {$i}.csv");
                return self::FAILURE;
            }
        }

        // Ambil identitas siswa dari database.
        $students = DB::table('students')
            ->get(['nipd', 'full_name', 'class_name', 'gender']);

        $studentMap = [];

        foreach ($students as $student) {
            $nipd = trim((string) $student->nipd);

            if ($nipd !== '') {
                $studentMap[$nipd] = $student;
            }
        }

        $roomData = [];
        $missing = [];
        $seen = [];
        $totalMatched = 0;

        // Baca dan cocokkan seluruh CSV sebelum menulis hasil.
        for ($room = 1; $room <= 11; $room++) {
            $path = $sourceDir . DIRECTORY_SEPARATOR . "RUANG {$room}.csv";

            $handle = fopen($path, 'r');

            if (!$handle) {
                $this->error("Gagal membaca RUANG {$room}.csv");
                return self::FAILURE;
            }

            $firstLine = fgets($handle);

            if ($firstLine === false) {
                fclose($handle);
                $this->error("RUANG {$room}.csv kosong.");
                return self::FAILURE;
            }

            // Deteksi delimiter.
            $delimiter = substr_count($firstLine, ';') >=
                substr_count($firstLine, ',') ? ';' : ',';

            rewind($handle);

            $rows = [];

            while (($columns = fgetcsv($handle, 0, $delimiter, '"', '\\')) !== false) {
                // Data lama memiliki kolom:
                // Nomor, NIPD, Nama, JK, Kelas.
                if (count($columns) < 5) {
                    continue;
                }

                $nipd = trim((string) ($columns[1] ?? ''));

                // Lewati header, baris kosong, dan keterangan.
                if ($nipd === '' || !ctype_digit($nipd)) {
                    continue;
                }

                $originalName = trim((string) ($columns[2] ?? ''));

                if (!isset($studentMap[$nipd])) {
                    $missing[] = [
                        $room,
                        $nipd,
                        $originalName,
                        'NIPD tidak ditemukan di database',
                    ];

                    continue;
                }

                // Cegah siswa masuk ke lebih dari satu ruang.
                if (isset($seen[$nipd])) {
                    fclose($handle);

                    $this->error(
                        "NIPD {$nipd} ditemukan lebih dari sekali. "
                        . "Ruang sebelumnya: {$seen[$nipd]}, ruang sekarang: {$room}."
                    );

                    $this->error('Tidak ada CSV hasil yang ditulis.');
                    return self::FAILURE;
                }

                $seen[$nipd] = $room;
                $student = $studentMap[$nipd];

                $rows[] = [
                    'nipd' => $nipd,
                    'name' => trim((string) $student->full_name),
                    'gender' => trim((string) ($student->gender ?? '')),
                    'class' => trim((string) $student->class_name),
                ];

                $totalMatched++;
            }

            fclose($handle);

            $roomData[$room] = $rows;
        }

        // Siapkan folder keluaran tanpa menghapus file sumber.
        File::ensureDirectoryExists($outputDir);

        // Tulis 11 CSV baru.
        for ($room = 1; $room <= 11; $room++) {
            $outputPath = $outputDir
                . DIRECTORY_SEPARATOR
                . "RUANG {$room}.csv";

            $handle = fopen($outputPath, 'w');

            if (!$handle) {
                $this->error("Gagal membuat RUANG {$room}.csv");
                return self::FAILURE;
            }

            // Dua baris header agar kompatibel dengan format lama.
            fputcsv($handle, ['Nomor', '', 'Nama', 'L/P', 'Kelas'], ';', '"', '\\');
            fputcsv($handle, ['Urut', 'Induk', '', '', ''], ';', '"', '\\');

            foreach ($roomData[$room] as $index => $student) {
                fputcsv($handle, [
                    $index + 1,
                    $student['nipd'],
                    $student['name'],
                    $student['gender'],
                    $student['class'],
                ], ';', '"', '\\');
            }

            fclose($handle);
        }

        // Buat laporan siswa yang tidak ditemukan.
        $reportPath = $outputDir . DIRECTORY_SEPARATOR . 'SISWA_TIDAK_DITEMUKAN.csv';
        $report = fopen($reportPath, 'w');

        fputcsv($report, [
            'Ruang',
            'NIPD',
            'Nama pada CSV lama',
            'Keterangan',
        ]);

        foreach ($missing as $item) {
            fputcsv($report, $item);
        }

        fclose($report);

        // Ringkasan jumlah per ruang.
        $this->newLine();
        $this->info('PEMBUATAN CSV SELESAI');
        $this->line('-----------------------------------');

        for ($room = 1; $room <= 11; $room++) {
            $this->line(
                "Ruang {$room}: " . count($roomData[$room]) . ' siswa'
            );
        }

        $this->line('-----------------------------------');
        $this->info("Total cocok dengan database: {$totalMatched}");
        $this->warn("Total tidak ditemukan: " . count($missing));
        $this->info("Hasil tersimpan di: {$outputDir}");

        return self::SUCCESS;
    }
}
