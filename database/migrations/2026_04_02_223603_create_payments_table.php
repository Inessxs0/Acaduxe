<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('payment_id')->unique();  // ID unique de transaction
            $table->decimal('amount', 10, 2);  // Montant
            $table->string('currency')->default('MAD');  // Devise
            $table->enum('payment_method', ['cmi', 'payzone', 'stripe', 'paypal'])->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->json('payment_details')->nullable();  // Détails de la transaction
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('payment_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};