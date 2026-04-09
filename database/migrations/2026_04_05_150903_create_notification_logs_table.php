<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('channel', ['email', 'sms', 'push']);
            $table->string('recipient');
            $table->enum('status', ['pending', 'delivered', 'failed', 'opened']);
            $table->text('error_message')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamps();
            
            $table->index(['notification_id', 'user_id']);
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification_logs');
    }
};