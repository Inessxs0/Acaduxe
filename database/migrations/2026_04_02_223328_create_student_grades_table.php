<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('stream_id')->constrained()->onDelete('cascade');
            $table->decimal('score', 5, 2);  // Note sur 20
            $table->integer('semester')->default(1);  // 1er ou 2ème semestre
            $table->integer('academic_year')->nullable();  // Année scolaire (2024-2025)
            $table->timestamps();
            
            // Index pour accélérer les recherches
            $table->index('user_id');
            $table->index('subject_id');
            $table->index('stream_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};