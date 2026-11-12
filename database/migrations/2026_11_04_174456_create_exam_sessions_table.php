
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained('exams')
                ->restrictOnDelete();

            $table->foreignId('exam_schedule_id')
                ->nullable()
                ->constrained('exam_schedules')
                ->nullOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamp('last_activity_at')->nullable();

            $table->unsignedInteger('remaining_seconds')->nullable();

            // Status ujian
            $table->enum('status', [
                'waiting',
                'in_progress',
                'locked',
                'submitted',
                'finished',
                'expired'
            ])->default('waiting');

            // Status penguncian
            $table->boolean('is_locked')->default(false);

            $table->timestamp('locked_at')->nullable();

            $table->unsignedInteger('lock_count')->default(0);

            $table->unsignedInteger('violation_count')->default(0);

            // Token untuk membuka kembali ujian
            $table->string('reopen_token', 100)->nullable();

            $table->timestamp('reopen_token_expires_at')->nullable();

            $table->timestamp('reopened_at')->nullable();

            $table->foreignId('reopened_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Informasi perangkat
            $table->string('ip_address', 45)->nullable();

            $table->text('user_agent')->nullable();

            $table->timestamps();

            $table->index(['exam_id', 'status']);
            $table->index(['student_id', 'status']);
            $table->index('is_locked');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_sessions');
    }
};
