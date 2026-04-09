<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stream_subject', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stream_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            // Empêcher les doublons (une matière ne peut être liée deux fois à la même filière)
            $table->unique(['stream_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stream_subject');
    }
};