<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['twk', 'tiu', 'tkp']);
            $table->text('question_text');
            $table->json('options');        // {"A":"...","B":"...","C":"...","D":"...","E":"..."}
            $table->char('correct_answer', 1);
            $table->json('weights')->nullable(); // khusus TKP: {"A":5,"B":4,"C":3,"D":2,"E":1}
            $table->timestamps();

            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
