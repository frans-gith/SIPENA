
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_room_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_room_id')
                ->constrained('exam_rooms')
                ->cascadeOnDelete();

            $table->foreignId('student_id')
                ->unique()
                ->constrained('students')
                ->cascadeOnDelete();

            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('exam_room_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_room_members');
    }
};
