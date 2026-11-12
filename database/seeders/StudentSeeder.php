<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Throwable;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Lokasi file CSV
        $file = database_path(
            'seeders/data/siswa_2026_2027_kelas_benar.csv'
        );

        // Password default seluruh siswa
        $defaultPassword = env('STUDENT_DEFAULT_PASSWORD');

        if (!file_exists($file)) {
            throw new RuntimeException(
                "File CSV tidak ditemukan: {$file}"
            );
        }

        if (empty($defaultPassword)) {
            throw new RuntimeException(
                'STUDENT_DEFAULT_PASSWORD belum diatur di file .env'
            );
        }

        $handle = fopen($file, 'r');

        if (!$handle) {
            throw new RuntimeException(
                'File CSV gagal dibuka.'
            );
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;

        try {

            // Membaca header CSV
            $header = fgetcsv($handle);

            if (!$header) {
                throw new RuntimeException(
                    'Header CSV kosong.'
                );
            }

            // Menghapus BOM UTF-8
            $header[0] = preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                $header[0]
            );

            // Membersihkan nama kolom
            $header = array_map(
                fn ($value) => strtolower(trim($value)),
                $header
            );

            // Kolom wajib CSV
            $requiredColumns = [
                'nipd',
                'full_name',
                'class_name',
                'gender',
            ];

            $missingColumns = array_diff(
                $requiredColumns,
                $header
            );

            if (!empty($missingColumns)) {
                throw new RuntimeException(
                    'Kolom CSV tidak sesuai. Kolom yang kurang: ' .
                    implode(', ', $missingColumns)
                );
            }

            // Mencegah header duplikat
            if (count($header) !== count(array_unique($header))) {
                throw new RuntimeException(
                    'Terdapat nama kolom duplikat di CSV.'
                );
            }

            // Memproses seluruh data dalam transaksi
            DB::transaction(function () use (
                $handle,
                $header,
                $defaultPassword,
                &$created,
                &$updated,
                &$skipped
            ) {

                $line = 1;

                while (($row = fgetcsv($handle)) !== false) {

                    $line++;

                    // Lewati baris kosong
                    if ($row === [null] || $row === []) {
                        continue;
                    }

                    // Periksa jumlah kolom
                    if (count($row) !== count($header)) {
                        $skipped++;

                        $this->command->warn(
                            "Baris {$line} dilewati: jumlah kolom tidak sesuai."
                        );

                        continue;
                    }

                    $data = array_combine($header, $row);

                    // Ambil data CSV
                    $nipd = trim((string) $data['nipd']);
                    $name = trim((string) $data['full_name']);
                    $class = trim((string) $data['class_name']);
                    $gender = strtoupper(trim((string) $data['gender']));

                    // Validasi data
                    if (
                        $nipd === '' ||
                        $name === '' ||
                        $class === '' ||
                        !in_array($gender, ['L', 'P'])
                    ) {
                        $skipped++;

                        $this->command->warn(
                            "Baris {$line} dilewati: data tidak valid."
                        );

                        continue;
                    }

                    // Cari akun berdasarkan NIPD
                    $user = DB::table('users')
                        ->where('username', $nipd)
                        ->first();

                    // Pastikan username tidak dipakai role lain
                    if ($user && $user->role !== 'siswa') {
                        throw new RuntimeException(
                            "NIPD {$nipd} sudah digunakan akun role {$user->role}."
                        );
                    }

                    // Email internal unik berdasarkan NIPD
                    $email = $nipd . '@siswa.cbt.local';

                    // Periksa kemungkinan email sudah digunakan akun lain
                    $emailOwner = DB::table('users')
                        ->where('email', $email)
                        ->first();

                    if ($emailOwner && (!$user || $emailOwner->id != $user->id)) {
                        throw new RuntimeException(
                            "Email internal {$email} sudah digunakan akun lain."
                        );
                    }

                    if ($user) {

                        // Perbarui akun yang sudah ada
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update([
                                'name' => $name,
                                'email' => $email,
                                'updated_at' => now(),
                            ]);

                        $userId = $user->id;

                        $updated++;

                    } else {

                        // Buat akun baru
                        $userId = DB::table('users')->insertGetId([
                            'name' => $name,
                            'username' => $nipd,
                            'email' => $email,
                            'password' => Hash::make($defaultPassword),
                            'role' => 'siswa',
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $created++;
                    }

                    // Cari profil siswa berdasarkan NIPD
                    $student = DB::table('students')
                        ->where('nipd', $nipd)
                        ->first();

                    $studentData = [
                        'user_id' => $userId,
                        'full_name' => $name,
                        'class_name' => $class,
                        'gender' => $gender,
                        'updated_at' => now(),
                    ];

                    if ($student) {

                        // Perbarui profil siswa
                        DB::table('students')
                            ->where('id', $student->id)
                            ->update($studentData);

                    } else {

                        // Buat profil siswa baru
                        $studentData['nipd'] = $nipd;
                        $studentData['created_at'] = now();

                        DB::table('students')->insert($studentData);
                    }
                }
            });

        } catch (Throwable $e) {

            $this->command->error(
                'Import siswa gagal: ' . $e->getMessage()
            );

            throw $e;

        } finally {

            fclose($handle);
        }

        // Laporan hasil import
        $this->command->newLine();

        $this->command->info('================================');
        $this->command->info('     IMPORT SISWA SIPENA CBT');
        $this->command->info('================================');

        $this->command->info("Akun baru       : {$created}");
        $this->command->info("Akun diperbarui : {$updated}");
        $this->command->info("Data dilewati   : {$skipped}");

        $this->command->info('================================');

        $this->command->info(
            'Total akun siswa: ' .
            DB::table('users')->where('role', 'siswa')->count()
        );

        $this->command->info(
            'Total profil siswa: ' .
            DB::table('students')->count()
        );

        $this->command->newLine();
    }
}
