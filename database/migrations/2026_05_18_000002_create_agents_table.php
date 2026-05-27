<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_session_id')->constrained('lab_sessions')->cascadeOnDelete();
            $table->string('name');
            $table->enum('role', ['leader', 'conservative', 'risk_taker', 'technical', 'devils_advocate']);
            $table->string('display_name');
            $table->text('system_prompt');
            $table->unsignedSmallInteger('current_urgency_score')->default(50);
            $table->unsignedSmallInteger('fatigue_penalty')->default(0);
            $table->unsignedSmallInteger('silence_bonus')->default(0);
            $table->unsignedInteger('turns_since_last_spoke')->default(0);
            $table->unsignedInteger('total_messages_sent')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['lab_session_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
