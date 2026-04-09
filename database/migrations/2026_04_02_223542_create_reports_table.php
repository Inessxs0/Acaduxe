<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->json('strengths')->nullable();  // Points forts (JSON)
            $table->json('weaknesses')->nullable();  // Points faibles (JSON)
            $table->json('personality_profile')->nullable();  // Profil Big Five (JSON)
            $table->json('interest_profile')->nullable();  // Profil RIASEC (JSON)
            $table->json('recommended_paths')->nullable();  // Parcours recommandés
            $table->json('recommended_careers')->nullable();  // Métiers recommandés
            $table->longText('ai_explanation')->nullable();  // Explication IA
            $table->longText('improvement_roadmap')->nullable();  // Plan d'amélioration
            $table->string('pdf_path')->nullable();  // Chemin du PDF généré
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};