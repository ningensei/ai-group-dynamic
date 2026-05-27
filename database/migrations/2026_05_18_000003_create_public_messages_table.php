<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_session_id')->constrained('lab_sessions')->cascadeOnDelete();
            $table->foreignId('agent_id')->constrained('agents')->cascadeOnDelete();
            $table->unsignedInteger('round_number');
            $table->text('content');
            $table->string('proposal_tag')->nullable(); // e.g. 'security', 'garden', 'playground', 'analysis', 'challenge'
            $table->timestamps();

            $table->index(['lab_session_id', 'round_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_messages');
    }
};
