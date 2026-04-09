<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Tronc Commun, 1ère Bac, 2ème Bac
            $table->string('name_ar')->nullable();  // الجذع المشترك, الأولى باك
            $table->string('name_fr')->nullable();  // Tronc Commun, 1ère Bac
            $table->integer('order')->default(0);   // Pour ordonner les niveaux
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};