
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained('exams')
                ->cascadeOnDelete();

            $table->foreignId('class_room_id')
                ->constrained('class_rooms')
                ->restrictOnDelete();

            $table->foreignId('exam_room_id')
                ->nullable()
                ->constrained('exam_rooms')
                ->nullOnDelete();

            $table->date('exam_date');

            $table->time('start_time');
            $table->time('end_time');

            $table->string('token', 20)->nullable();

            $table->boolean('token_required')->default(true);

            $table->enum('status', [
                'scheduled',
                'ongoing',
                'finished',
                'cancelled'
            ])->default('scheduled');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['exam_date', 'status']);
            $table->index(['exam_id', 'class_room_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_schedules');
    }
};
