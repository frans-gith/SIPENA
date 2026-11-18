<?php

namespace App\Console\Commands;

use App\Models\ExamRoom;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class ImportExamRoomMembers extends Command
{
    protected $signature = 'sipena:import-exam-rooms';

    protected $description =
        'Import 290 siswa tervalidasi ke 11 ruangan ujian permanen dari CSV bersih';

    /**
     * Pembagian final berdasarkan CSV bersih dan database.
     */
    private array $roomRules = [
        1  => ['XA' => 13, 'XIB' => 13],
        2  => ['XB' => 13, 'XIC' => 13],
        3  => ['XC' => 12, 'XID' => 13],
        4  => ['XD' => 12, 'XIIA' => 13],
        5  => ['XB' => 13, 'XID' => 14],
        6  => ['XD' => 13, 'XIC' => 13],
        7  => ['XIA' => 10, 'XIIC' => 15],
        8  => ['XA' => 13, 'XIIC' => 14, 'XIIA' => 1],
        9  => ['XIA' => 10, 'XIIB' => 17, 'XB' => 1],
        10 => ['XIB' => 15, 'XIIA' => 9, 'XIIC' => 1],
        11 => ['XC' => 13, 'XIIB' => 16],
    ];

    private const EXPECTED_TOTAL = 290;

    public function handle(): int
    {
        $directory = storage_path('app/room-import-fixed');

        if (!File::isDirectory($directory)) {
            $this->error("Folder CSV bersih tidak ditemukan: {$directory}");
            return self::FAILURE;
        }

        $allStudents = [];
        $roomData = [];
        $errors = [];

        /*
        |--------------------------------------------------------------------------
        | TAHAP 1: BACA DAN VALIDASI SEMUA CSV
        |--------------------------------------------------------------------------
        */

        foreach ($this->roomRules as $roomNumber => $expectedClasses) {
            $path = $directory . DIRECTORY_SEPARATOR
                . "RUANG {$roomNumber}.csv";

            if (!File::exists($path)) {
                $errors[] = "File RUANG {$roomNumber}.csv tidak ditemukan.";
                continue;
            }

            $handle = fopen($path, 'rb');

            if (!$handle) {
                $errors[] = "File RUANG {$roomNumber}.csv tidak bisa dibaca.";
                continue;
            }

            $firstLine = fgets($handle);

            if ($firstLine === false) {
                fclose($handle);
                $errors[] = "File RUANG {$roomNumber}.csv kosong.";
                continue;
            }

            $delimiter = substr_count($firstLine, ';')
                >= substr_count($firstLine, ',')
                ? ';'
                : ',';

            rewind($handle);

            // Dua baris pertama merupakan header.
            $header1 = fgetcsv($handle, 0, $delimiter);
            $header2 = fgetcsv($handle, 0, $delimiter);

            if (!$header1 || !$header2) {
                fclose($handle);
                $errors[] = "Header RUANG {$roomNumber}.csv tidak lengkap.";
                continue;
            }

            $cleanHeader = function ($value) {
                $value = preg_replace(
                    '/^\xEF\xBB\xBF/',
                    '',
                    (string) $value
                );

                return mb_strtolower(trim($value));
            };

            $header1 = array_map($cleanHeader, $header1);
            $header2 = array_map($cleanHeader, $header2);

            $headers = [];
            $maxColumns = max(count($header1), count($header2));

            for ($i = 0; $i < $maxColumns; $i++) {
                $top = $header1[$i] ?? '';
                $bottom = $header2[$i] ?? '';

                $headers[$i] = trim($top . ' ' . $bottom);
            }

            $nipdIndex = null;
            $classIndex = null;

            foreach ($headers as $index => $header) {
                $normalized = preg_replace(
                    '/[^a-z0-9]/',
                    '',
                    $header
                );

                if (in_array($normalized, [
                    'induk',
                    'nipd',
                    'nis',
                    'nomorinduk',
                    'nomorindukpeserta',
                ], true)) {
                    $nipdIndex = $index;
                }

                if (in_array($normalized, [
                    'kelas',
                    'class',
                    'classname',
                ], true)) {
                    $classIndex = $index;
                }
            }

            if ($nipdIndex === null || $classIndex === null) {
                fclose($handle);

                $errors[] = "Kolom Induk/NIPD atau Kelas tidak ditemukan "
                    . "di RUANG {$roomNumber}.csv. Header: "
                    . implode(' | ', $headers);

                continue;
            }

            $roomStudents = [];
            $classCounts = [];

            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                $nipd = trim((string) ($row[$nipdIndex] ?? ''));
                $class = trim((string) ($row[$classIndex] ?? ''));

                if ($nipd === '' && $class === '') {
                    continue;
                }

                if ($nipd === '' || $class === '') {
                    $errors[] = "NIPD atau kelas kosong di RUANG {$roomNumber}.csv.";
                    continue;
                }

                if (!preg_match('/^\d+$/', $nipd)) {
                    $errors[] = "Format NIPD tidak valid: {$nipd} "
                        . "di RUANG {$roomNumber}.csv.";
                    continue;
                }

                $normalizedClass = $this->normalizeClass($class);

                if (!isset($expectedClasses[$normalizedClass])) {
                    $errors[] = "Kelas {$class} tidak sesuai pembagian "
                        . "RUANG {$roomNumber} (NIPD {$nipd}).";
                    continue;
                }

                if (isset($allStudents[$nipd])) {
                    $previousRoom = $allStudents[$nipd]['room'];

                    $errors[] = "NIPD {$nipd} muncul lebih dari satu kali "
                        . "(Ruang {$previousRoom} dan {$roomNumber}).";

                    continue;
                }

                $student = [
                    'nipd' => $nipd,
                    'class' => $normalizedClass,
                    'room' => $roomNumber,
                ];

                $allStudents[$nipd] = $student;
                $roomStudents[] = $student;

                $classCounts[$normalizedClass] =
                    ($classCounts[$normalizedClass] ?? 0) + 1;
            }

            fclose($handle);

            foreach ($expectedClasses as $class => $expectedCount) {
                $actualCount = $classCounts[$class] ?? 0;

                if ($actualCount !== $expectedCount) {
                    $errors[] = "RUANG {$roomNumber}, kelas {$class}: "
                        . "seharusnya {$expectedCount}, ditemukan {$actualCount}.";
                }
            }

            $roomData[$roomNumber] = $roomStudents;
        }

        if (count($allStudents) !== self::EXPECTED_TOTAL) {
            $errors[] = "Total NIPD harus " . self::EXPECTED_TOTAL
                . ", ditemukan " . count($allStudents) . ".";
        }

        if (!empty($errors)) {
            return $this->showErrors(
                'VALIDASI CSV GAGAL. Tidak ada data yang diubah.',
                $errors
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TAHAP 2: COCOKKAN DENGAN DATABASE
        |--------------------------------------------------------------------------
        */

        $students = DB::table('students')
            ->whereIn('nipd', array_keys($allStudents))
            ->get(['id', 'nipd', 'class_name'])
            ->keyBy(fn ($student) => (string) $student->nipd);

        foreach ($allStudents as $nipd => $data) {
            $student = $students->get((string) $nipd);

            if (!$student) {
                $errors[] = "NIPD {$nipd} tidak ditemukan di tabel students.";
                continue;
            }

            $databaseClass = $this->normalizeClass(
                (string) $student->class_name
            );

            if ($databaseClass !== $data['class']) {
                $errors[] = "Kelas database tidak cocok untuk NIPD {$nipd}. "
                    . "Database: {$student->class_name}, CSV: {$data['class']}.";
                continue;
            }

            $allStudents[$nipd]['student_id'] = $student->id;
        }

        if (!empty($errors)) {
            return $this->showErrors(
                'PENCOCOKAN DATABASE GAGAL. Tidak ada data yang diubah.',
                $errors
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TAHAP 3: PERIKSA PENEMPATAN LAMA
        |--------------------------------------------------------------------------
        */

        $studentIds = array_column($allStudents, 'student_id');

        $existingAssignments = DB::table('exam_room_members as members')
            ->join(
                'exam_rooms as rooms',
                'rooms.id',
                '=',
                'members.exam_room_id'
            )
            ->whereIn('members.student_id', $studentIds)
            ->select(
                'members.student_id',
                'members.exam_room_id',
                'rooms.name'
            )
            ->get()
            ->groupBy('student_id');

        foreach ($allStudents as $data) {
            $existing = $existingAssignments->get($data['student_id']);

            if (!$existing || $existing->isEmpty()) {
                continue;
            }

            if ($existing->count() > 1) {
                $errors[] = "NIPD {$data['nipd']} memiliki lebih dari satu "
                    . "keanggotaan ruangan.";
                continue;
            }

            $existingRoom = $existing->first()->name;
            $expectedRoom = "Ruang {$data['room']}";

            if ($existingRoom !== $expectedRoom) {
                $errors[] = "NIPD {$data['nipd']} sudah ditempatkan di "
                    . "{$existingRoom}, seharusnya {$expectedRoom}.";
            }
        }

        // Periksa nama ruangan ganda.
        foreach ($this->roomRules as $roomNumber => $classes) {
            $roomName = "Ruang {$roomNumber}";

            $roomCount = ExamRoom::where('name', $roomName)->count();

            if ($roomCount > 1) {
                $errors[] = "Ditemukan lebih dari satu ruangan bernama {$roomName}.";
            }
        }

        if (!empty($errors)) {
            return $this->showErrors(
                'PEMERIKSAAN PENEMPATAN GAGAL. Import dibatalkan.',
                $errors
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TAHAP 4: TAMPILKAN RINGKASAN
        |--------------------------------------------------------------------------
        */

        $this->newLine();
        $this->info('SEMUA VALIDASI BERHASIL');
        $this->line('Total siswa valid : ' . count($allStudents));
        $this->line('Total ruangan     : ' . count($this->roomRules));
        $this->line('Folder sumber     : room-import-fixed');
        $this->line('Siswa dikecualikan: 0');

        $this->newLine();

        foreach ($roomData as $roomNumber => $members) {
            $this->line(
                "Ruang {$roomNumber}: " . count($members) . ' siswa'
            );
        }

        $this->newLine();

        if (!$this->confirm(
            'Lanjutkan menyimpan 290 keanggotaan ruangan permanen?'
        )) {
            $this->warn('Import dibatalkan. Database tidak diubah.');
            return self::SUCCESS;
        }

        /*
        |--------------------------------------------------------------------------
        | TAHAP 5: SIMPAN DALAM TRANSAKSI
        |--------------------------------------------------------------------------
        */

        try {
            DB::transaction(function () use ($allStudents) {
                $roomIds = [];

                foreach ($this->roomRules as $roomNumber => $classes) {
                    $roomName = "Ruang {$roomNumber}";

                    $room = ExamRoom::firstOrCreate(
                        ['name' => $roomName],
                        [
                            'location' => "Ruang Ujian {$roomNumber}",
                            'capacity' => 30,
                            'description' => 'Penempatan permanen siswa SIPENA',
                            'is_active' => true,
                        ]
                    );

                    $roomIds[$roomNumber] = $room->id;
                }

                foreach ($allStudents as $data) {
                    $studentId = $data['student_id'];
                    $roomId = $roomIds[$data['room']];
                    $expectedRoom = "Ruang {$data['room']}";

                    $existing = DB::table('exam_room_members as members')
                        ->join(
                            'exam_rooms as rooms',
                            'rooms.id',
                            '=',
                            'members.exam_room_id'
                        )
                        ->where('members.student_id', $studentId)
                        ->select('members.id', 'rooms.name')
                        ->get();

                    if ($existing->count() > 1) {
                        throw new RuntimeException(
                            "NIPD {$data['nipd']} memiliki keanggotaan ganda."
                        );
                    }

                    if ($existing->count() === 1) {
                        if ($existing->first()->name !== $expectedRoom) {
                            throw new RuntimeException(
                                "Penempatan NIPD {$data['nipd']} tidak sesuai. "
                                . "Diharapkan {$expectedRoom}."
                            );
                        }

                        // Sudah berada di ruangan yang benar.
                        continue;
                    }

                    DB::table('exam_room_members')->insert([
                        'exam_room_id' => $roomId,
                        'student_id' => $studentId,
                        'assigned_by' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                /*
                 * Verifikasi setiap siswa memiliki tepat satu keanggotaan.
                 */
                foreach ($allStudents as $data) {
                    $saved = DB::table('exam_room_members as members')
                        ->join(
                            'exam_rooms as rooms',
                            'rooms.id',
                            '=',
                            'members.exam_room_id'
                        )
                        ->where('members.student_id', $data['student_id'])
                        ->select('rooms.name')
                        ->get();

                    if ($saved->count() !== 1) {
                        throw new RuntimeException(
                            "Verifikasi gagal untuk NIPD {$data['nipd']}. "
                            . "Jumlah keanggotaan: {$saved->count()}."
                        );
                    }

                    $expectedRoom = "Ruang {$data['room']}";

                    if ($saved->first()->name !== $expectedRoom) {
                        throw new RuntimeException(
                            "Verifikasi ruangan gagal untuk NIPD {$data['nipd']}."
                        );
                    }
                }

                $savedCount = DB::table('exam_room_members')
                    ->whereIn(
                        'student_id',
                        array_column($allStudents, 'student_id')
                    )
                    ->count();

                if ($savedCount !== self::EXPECTED_TOTAL) {
                    throw new RuntimeException(
                        "Verifikasi total gagal. Seharusnya "
                        . self::EXPECTED_TOTAL
                        . ", ditemukan {$savedCount}."
                    );
                }
            });
        } catch (\Throwable $e) {
            $this->newLine();
            $this->error('IMPORT GAGAL. Transaksi dibatalkan.');
            $this->line($e->getMessage());

            return self::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | TAHAP 6: LAPORAN AKHIR
        |--------------------------------------------------------------------------
        */

        $this->newLine();
        $this->info('IMPORT BERHASIL!');
        $this->line('290 siswa telah diverifikasi di 11 ruangan.');
        $this->line('Keanggotaan yang sudah benar tidak dibuat ulang.');
        $this->line('Tidak ada siswa yang dikecualikan.');
        $this->line('Akun testing ke-291 tidak diubah.');
        $this->line('Anggota ruangan lain tidak dihapus.');
        $this->line('Jadwal, jawaban, dan hasil ujian tidak diubah.');

        return self::SUCCESS;
    }

    /**
     * Normalisasi kelas agar XA, X A, dan variasi spasi dianggap sama.
     */
    private function normalizeClass(string $class): string
    {
        return strtoupper(
            preg_replace('/\s+/', '', trim($class))
        );
    }

    /**
     * Tampilkan kesalahan tanpa mengubah database.
     */
    private function showErrors(string $title, array $errors): int
    {
        $this->newLine();
        $this->error($title);

        foreach ($errors as $error) {
            $this->line('- ' . $error);
        }

        $this->newLine();
        $this->warn('Tidak ada data database yang diubah.');

        return self::FAILURE;
    }
}
