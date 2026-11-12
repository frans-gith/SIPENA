
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('question_bank_id')
                ->constrained('question_banks')
                ->cascadeOnDelete();

            $table->text('question_text');

            $table->string('question_type')->default('multiple_choice');

            $table->string('question_image')->nullable();

            $table->text('explanation')->nullable();

            $table->unsignedInteger('points')->default(1);

            $table->unsignedInteger('order_number')->default(1);

            $table->timestamps();

            $table->index(['question_bank_id', 'order_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
