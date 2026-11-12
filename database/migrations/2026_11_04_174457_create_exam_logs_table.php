
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_session_id')
                ->constrained('exam_sessions')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('event_type', 100);

            $table->text('description')->nullable();

            $table->json('metadata')->nullable();

            $table->string('ip_address', 45)->nullable();

            $table->timestamp('logged_at');

            $table->timestamps();

            $table->index([
                'exam_session_id',
                'event_type'
            ]);

            $table->index('logged_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_logs');
    }
};
