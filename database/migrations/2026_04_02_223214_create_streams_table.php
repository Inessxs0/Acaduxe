<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('streams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->constrained()->onDelete('cascade');
            $table->string('name');  // Sciences Maths, Sciences Exp, etc.
            $table->string('name_ar')->nullable();
            $table->string('name_fr')->nullable();
            $table->string('code')->unique();  // SM, PC, SVT, ECO
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('grade_id');
            $table->index('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('streams');
    }
};