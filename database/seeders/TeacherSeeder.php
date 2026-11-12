<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;

class TeacherSeeder extends Seeder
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
            throw new RuntimeException(
                'Sheet Lengkap Gukar tidak ditemukan.'
            );
        }

        $total = 0;
        $created = 0;
        $updated = 0;

        DB::transaction(function () use (
            $sheet,
            &$total,
            &$created,
            &$updated
        ) {
            for ($row = 8; $row <= 32; $row++) {

                // NUPTK kolom C
                $nuptk = preg_replace(
                    '/\D/',
                    '',
                    (string) $sheet
                        ->getCell("C{$row}")
                        ->getFormattedValue()
                );

                // Nama guru kolom F
                $name = trim(
                    (string) $sheet
                        ->getCell("F{$row}")
                        ->getValue()
                );

                // Jenis kelamin kolom G
                $gender = strtoupper(
                    trim(
                        (string) $sheet
                            ->getCell("G{$row}")
                            ->getValue()
                    )
                );

                // Lewati baris kosong
                if ($nuptk === '' && $name === '') {
                    continue;
                }

                if (strlen($nuptk) !== 16 || $name === '') {
                    throw new RuntimeException(
                        "Data guru baris {$row} tidak valid."
                    );
                }

                $email = $nuptk . '@guru.cbt.local';

                // Cari akun berdasarkan username
                $user = DB::table('users')
                    ->where('username', $nuptk)
                    ->first();

                if ($user) {

                    // Jangan mengubah akun dengan role berbeda
                    if ($user->role !== 'guru') {
                        throw new RuntimeException(
                            "Username {$nuptk} sudah digunakan "
                            . "oleh akun dengan role {$user->role}."
                        );
                    }

                    // Perbarui nama tanpa mengubah password
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update([
                            'name' => $name,
                            'updated_at' => now(),
                        ]);

                    $userId = $user->id;
                    $updated++;

                } else {

                    // Pastikan email belum dipakai akun lain
                    $emailExists = DB::table('users')
                        ->where('email', $email)
                        ->exists();

                    if ($emailExists) {
                        throw new RuntimeException(
                            "Email {$email} sudah digunakan akun lain."
                        );
                    }

                    // Buat akun login guru baru
                    $userId = DB::table('users')->insertGetId([
                        'name' => $name,
                        'username' => $nuptk,
                        'email' => $email,
                        'password' => Hash::make('CBT2026@Guru'),
                        'role' => 'guru',
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $created++;
                }

                // Periksa NUPTK duplikat
                $duplicate = DB::table('teachers')
                    ->where('nuptk', $nuptk)
                    ->where('user_id', '!=', $userId)
                    ->exists();

                if ($duplicate) {
                    throw new RuntimeException(
                        "NUPTK {$nuptk} sudah digunakan akun lain."
                    );
                }

                // Periksa profil berdasarkan user_id
                $teacher = DB::table('teachers')
                    ->where('user_id', $userId)
                    ->first();

                if ($teacher && $teacher->nuptk !== $nuptk) {
                    throw new RuntimeException(
                        "Akun {$nuptk} sudah terhubung dengan NUPTK lain."
                    );
                }

                $teacherData = [
                    'user_id' => $userId,
                    'nuptk' => $nuptk,
                    'full_name' => $name,
                    'gender' => in_array($gender, ['L', 'P'], true)
                        ? $gender
                        : null,
                    'updated_at' => now(),
                ];

                if ($teacher) {
                    DB::table('teachers')
                        ->where('user_id', $userId)
                        ->update($teacherData);
                } else {
                    $teacherData['created_at'] = now();

                    DB::table('teachers')->insert($teacherData);
                }

                $total++;
            }
        });

        $this->command->info("Total guru diproses: {$total}");
        $this->command->info("Akun baru dibuat: {$created}");
        $this->command->info("Akun lama diperbarui: {$updated}");
        $this->command->info('Seeder guru berhasil.');
    }
}
