
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_room_students', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_schedule_id')
                ->constrained('exam_schedules')
                ->cascadeOnDelete();

            $table->foreignId('exam_room_id')
                ->constrained('exam_rooms')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Satu siswa hanya boleh berada di satu ruang
            // untuk jadwal ujian yang sama.
            $table->unique(
                ['exam_schedule_id', 'student_id'],
                'exam_schedule_student_unique'
            );

            $table->index(
                ['exam_room_id', 'exam_schedule_id'],
                'exam_room_schedule_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_room_students');
    }
};
