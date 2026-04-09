<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['email', 'sms', 'push', 'all'])->default('all');
            $table->enum('target', ['all', 'students', 'admins', 'specific'])->default('all');
            $table->json('target_users')->nullable();
            $table->json('filters')->nullable();
            $table->string('image_url')->nullable();
            $table->string('action_url')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->integer('total_sent')->default(0);
            $table->integer('total_delivered')->default(0);
            $table->integer('total_failed')->default(0);
            $table->integer('total_opened')->default(0);
            $table->enum('status', ['pending', 'processing', 'sent', 'failed'])->default('pending');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};