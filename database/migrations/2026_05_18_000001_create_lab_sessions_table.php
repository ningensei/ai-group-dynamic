<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('topic')->default('Community Budget Allocation – €50,000');
            $table->string('conversation_language', 5)->default('es');
            $table->enum('status', ['pending', 'running', 'completed', 'deadlocked'])->default('pending');
            $table->unsignedInteger('current_round')->default(0);
            $table->unsignedInteger('consecutive_low_urgency_rounds')->default(0);
            $table->text('termination_reason')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_sessions');
    }
};
