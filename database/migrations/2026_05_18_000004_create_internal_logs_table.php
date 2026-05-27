<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internal_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_session_id')->constrained('lab_sessions')->cascadeOnDelete();
            $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            $table->unsignedInteger('round_number');

            // Raw urgency poll response
            $table->unsignedSmallInteger('raw_urgency_score');       // 1–100 as returned by the API
            $table->unsignedSmallInteger('fatigue_penalty_applied'); // snapshot of penalty at poll time
            $table->unsignedSmallInteger('silence_bonus_applied');   // snapshot of bonus at poll time
            $table->unsignedSmallInteger('modified_urgency_score');  // raw - fatigue + silence

            // Private reasoning the agent provided alongside its score
            $table->text('private_reasoning');

            // Whether this agent was selected as speaker this round
            $table->boolean('was_selected_speaker')->default(false);

            // Fatigue / silence state at the START of this round (for longitudinal analysis)
            $table->unsignedInteger('turns_since_last_spoke_snapshot');

            $table->timestamps();

            $table->index(['lab_session_id', 'round_number']);
            $table->index(['lab_session_id', 'agent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_logs');
    }
};
