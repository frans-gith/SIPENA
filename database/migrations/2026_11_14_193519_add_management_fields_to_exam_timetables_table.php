
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_timetables', function (Blueprint $table) {
            $table->unsignedBigInteger('exam_room_id')
                ->nullable()
                ->after('end_time');

            $table->string('token', 20)
                ->nullable()
                ->after('exam_room_id');

            $table->boolean('token_required')
                ->default(false)
                ->after('token');

            $table->text('notes')
                ->nullable()
                ->after('token_required');
        });
    }

    public function down(): void
    {
        Schema::table('exam_timetables', function (Blueprint $table) {
            $table->dropColumn([
                'exam_room_id',
                'token',
                'token_required',
                'notes',
            ]);
        });
    }
};
