<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_questions', function (Blueprint $table) {
            $table->id();
            $table->text('question');  // Question en anglais
            $table->text('question_ar')->nullable();  // Question en arabe
            $table->text('question_fr')->nullable();  // Question en français
            $table->enum('category', ['personality', 'interest', 'cognitive']);  // Catégorie
            $table->string('subcategory')->nullable();  // extraversion, realistic, etc.
            $table->integer('weight')->default(1);  // Poids dans le calcul
            $table->enum('type', ['likert_5', 'likert_7', 'multiple_choice', 'text'])->default('likert_5');
            $table->json('options')->nullable();  // Options pour les choix multiples
            $table->integer('order')->default(0);  // Ordre d'affichage
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_questions');
    }
};