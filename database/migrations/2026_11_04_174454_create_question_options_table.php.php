
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();

            $table->string('option_label', 5);

            $table->longText('option_text');

            $table->string('option_image')->nullable();

            $table->boolean('is_correct')->default(false);

            $table->unsignedInteger('order_number')->default(1);

            $table->timestamps();

            $table->unique([
                'question_id',
                'option_label'
            ]);

            $table->index([
                'question_id',
                'order_number'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
