<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TeacherSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path(
            'seeders/data/Data_Guru_2026_2027_Angka_Normal.xlsx'
        );

        if (!file_exists($file)) {
            throw new RuntimeException(
                'File Excel guru tidak ditemukan: ' . $file
            );
        }

        $spreadsheet = IOFactory::load($file);

        $sheet = $spreadsheet->getSheetByName('Lengkap Gukar ');

        if (!$sheet) {
            throw new RuntimeException('Sheet Lengkap Gukar tidak ditemukan.');
        }

        $jumlahGuru = 0;
        $jumlahMapel = 0;

        DB::transaction(function () use (
            $sheet,
            &$jumlahGuru,
            &$jumlahMapel
        ) {
            for ($row = 8; $row <= 32; $row++) {

                // NUPTK dari kolom C
                $nuptk = trim(
                    (string) $sheet->getCell("C{$row}")->getFormattedValue()
                );

                // Nama guru dari kolom F
                $nama = trim(
                    (string) $sheet->getCell("F{$row}")->getValue()
                );

                // Mata pelajaran dari kolom H
                $namaMapel = trim(
                    (string) $sheet->getCell("H{$row}")->getValue()
                );

                if ($nuptk === '' || $nama === '') {
                    continue;
                }

                if ($namaMapel === '' || $namaMapel === '-') {
                    continue;
                }

                // Cari data guru berdasarkan NUPTK
                $teacher = DB::table('teachers')
                    ->where('nuptk', $nuptk)
                    ->first();

                if (!$teacher) {
                    throw new RuntimeException(
                        "Guru {$nama} dengan NUPTK {$nuptk} belum terdaftar."
                    );
                }

                // Buat kode mata pelajaran yang konsisten
                $code = 'MAPEL-' . strtoupper(
                    substr(hash('sha256', mb_strtoupper($namaMapel)), 0, 10)
                );

                // Cari atau buat mata pelajaran
                $subject = DB::table('subjects')
                    ->where('name', $namaMapel)
                    ->first();

                if (!$subject) {
                    $subjectId = DB::table('subjects')->insertGetId([
                        'code' => $code,
                        'name' => $namaMapel,
                        'description' => 'Mata pelajaran ' . $namaMapel,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $jumlahMapel++;
                } else {
                    $subjectId = $subject->id;
                }

                // Hubungkan guru dengan mata pelajaran
                DB::table('teacher_subject')->insertOrIgnore([
                    'teacher_id' => $teacher->id,
                    'subject_id' => $subjectId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $jumlahGuru++;
            }
        });

        $this->command->info('Import penugasan guru berhasil.');
        $this->command->info("Penugasan diproses: {$jumlahGuru}");
        $this->command->info("Mata pelajaran baru: {$jumlahMapel}");
        $this->command->info(
            'Total mata pelajaran: ' . DB::table('subjects')->count()
        );
        $this->command->info(
            'Total relasi guru-mapel: ' . DB::table('teacher_subject')->count()
        );
    }
}