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
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('full_name')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->enum('school_type', ['public', 'private'])->nullable();
            $table->string('phone')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('city')->nullable();
            $table->timestamps();
            
            // Index pour accélérer les recherches
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};