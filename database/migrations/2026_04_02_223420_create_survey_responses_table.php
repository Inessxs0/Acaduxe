<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained('survey_questions')->onDelete('cascade');
            $table->integer('answer_value')->nullable();  // Pour les échelles de Likert (1-5)
            $table->text('answer_text')->nullable();  // Pour les réponses textuelles
            $table->json('answer_options')->nullable();  // Pour les choix multiples
            $table->string('session_id')->nullable();  // Pour identifier une session de test
            $table->timestamps();
            
            // Index pour accélérer les recherches
            $table->index('user_id');
            $table->index('question_id');
            $table->index('session_id');
            $table->index(['user_id', 'session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
    }
};