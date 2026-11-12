<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Relasi ke akun login
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Data siswa dari CSV
            $table->string('nipd', 30)->unique();
            $table->string('full_name');
            $table->string('class_name', 50);
            $table->enum('gender', ['L', 'P']);

            $table->timestamps();

            // Index pencarian
            $table->index('class_name');
            $table->index('full_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
