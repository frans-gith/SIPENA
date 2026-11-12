
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->restrictOnDelete();

            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->restrictOnDelete();

            $table->foreignId('question_bank_id')
                ->nullable()
                ->constrained('question_banks')
                ->nullOnDelete();

            $table->foreignId('teacher_id')
                ->constrained('teachers')
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->unsignedInteger('duration_minutes')->default(60);

            $table->unsignedInteger('total_questions')->default(0);

            $table->decimal('passing_grade', 5, 2)->default(75);

            $table->enum('question_type', [
                'pilihan_ganda',
                'esai',
                'campuran'
            ])->default('pilihan_ganda');

            $table->boolean('random_questions')->default(false);
            $table->boolean('random_options')->default(false);

            $table->boolean('show_result')->default(false);
            $table->boolean('show_answer')->default(false);

            $table->enum('status', [
                'draft',
                'published',
                'ongoing',
                'finished',
                'cancelled'
            ])->default('draft');

            $table->timestamps();

            $table->index(['teacher_id', 'status']);
            $table->index('academic_year_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
