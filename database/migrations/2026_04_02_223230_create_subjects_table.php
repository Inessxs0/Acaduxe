<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Mathématiques, Physique, etc.
            $table->string('name_ar')->nullable();
            $table->string('name_fr')->nullable();
            $table->string('code')->unique();  // MATH, PHYS, SVT
            $table->decimal('coefficient', 5, 2)->default(1.00);  // Coefficient
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};