
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_supervisors', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_schedule_id')
                ->constrained('exam_schedules')
                ->cascadeOnDelete();

            $table->foreignId('supervisor_id')
                ->constrained('supervisors')
                ->restrictOnDelete();

            $table->foreignId('exam_room_id')
                ->nullable()
                ->constrained('exam_rooms')
                ->nullOnDelete();

            $table->timestamp('assigned_at')->nullable();

            $table->enum('status', [
                'assigned',
                'present',
                'finished'
            ])->default('assigned');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique([
                'exam_schedule_id',
                'supervisor_id'
            ]);

            $table->index('exam_room_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_supervisors');
    }
};
