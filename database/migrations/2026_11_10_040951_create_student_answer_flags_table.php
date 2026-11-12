
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_answer_flags', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_session_id')
                ->constrained('exam_sessions')
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();

            $table->boolean('is_doubtful')->default(true);

            $table->timestamps();

            $table->unique(
                ['exam_session_id', 'question_id'],
                'student_answer_flags_session_question_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_answer_flags');
    }
};
