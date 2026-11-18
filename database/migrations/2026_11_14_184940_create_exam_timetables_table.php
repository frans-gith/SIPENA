
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_timetables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->restrictOnDelete();

            $table->foreignId('class_room_id')
                ->constrained('class_rooms')
                ->restrictOnDelete();

            $table->date('exam_date');
            $table->string('day_name', 20);
            $table->time('start_time');
            $table->time('end_time');

            $table->string('source')->default('ASAS Gasal 2026/2027');

            $table->timestamps();

            $table->unique(
                ['class_room_id', 'exam_date', 'start_time', 'end_time'],
                'exam_timetable_class_date_time_unique'
            );

            $table->index(['exam_date', 'class_room_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_timetables');
    }
};
