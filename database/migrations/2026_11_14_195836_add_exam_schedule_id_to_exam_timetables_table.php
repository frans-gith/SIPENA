
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_timetables', function (Blueprint $table) {
            $table->unsignedBigInteger('exam_schedule_id')
                ->nullable()
                ->after('source');

            $table->foreign('exam_schedule_id')
                ->references('id')
                ->on('exam_schedules')
                ->nullOnDelete();

            $table->unique('exam_schedule_id');
        });
    }

    public function down(): void
    {
        Schema::table('exam_timetables', function (Blueprint $table) {
            $table->dropUnique(['exam_schedule_id']);
            $table->dropForeign(['exam_schedule_id']);
            $table->dropColumn('exam_schedule_id');
        });
    }
};
