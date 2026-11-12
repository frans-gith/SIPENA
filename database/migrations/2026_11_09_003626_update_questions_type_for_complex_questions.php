<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('questions')) {
            throw new RuntimeException(
                'Tabel questions belum tersedia.'
            );
        }

        if (!Schema::hasColumn('questions', 'question_type')) {
            throw new RuntimeException(
                'Kolom question_type tidak ditemukan.'
            );
        }

        /*
         * MySQL/MariaDB menggunakan VARCHAR(255).
         * Kolom ini sudah mendukung tipe:
         * - pilihan_ganda
         * - pilihan_ganda_kompleks
         * - esai
         *
         * Tidak perlu rebuild tabel atau menghapus data.
         */
        if (in_array(
            DB::connection()->getDriverName(),
            ['mysql', 'mariadb', 'sqlite']
        )) {
            return;
        }

        throw new RuntimeException(
            'Database driver tidak didukung.'
        );
    }

    public function down(): void
    {
        /*
         * Tidak perlu rollback struktur.
         * Kolom VARCHAR tetap mendukung tipe soal kompleks.
         */
    }
};
