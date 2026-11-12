
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_schedule_id')
                ->constrained('exam_schedules')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->cascadeOnDelete();

            $table->enum('status', [
                'hadir',
                'sakit',
                'izin',
                'alpha',
            ])->default('hadir');

            $table->text('notes')->nullable();

            $table->foreignId('marked_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['exam_schedule_id', 'student_id'],
                'exam_attendance_schedule_student_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_attendances');
    }
};
