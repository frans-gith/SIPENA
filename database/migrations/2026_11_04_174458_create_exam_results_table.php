
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_session_id')
                ->unique()
                ->constrained('exam_sessions')
                ->cascadeOnDelete();

            $table->foreignId('exam_id')
                ->constrained('exams')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->unsignedInteger('total_questions')->default(0);

            $table->unsignedInteger('correct_answers')->default(0);

            $table->unsignedInteger('wrong_answers')->default(0);

            $table->unsignedInteger('unanswered')->default(0);

            $table->decimal('total_score', 8, 2)->default(0);

            $table->decimal('final_score', 5, 2)->default(0);

            $table->enum('grade_status', [
                'passed',
                'failed',
                'pending'
            ])->default('pending');

            $table->timestamp('graded_at')->nullable();

            $table->foreignId('graded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('teacher_notes')->nullable();

            $table->timestamps();

            $table->index(['exam_id', 'student_id']);
            $table->index('grade_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_results');
    }
};
