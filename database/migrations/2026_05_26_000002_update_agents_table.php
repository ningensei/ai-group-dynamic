<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Rebuilds the agents table to:
 *  - Replace the enum('role') + CHECK constraint with a plain varchar
 *  - Drop the unique(lab_session_id, role) index (custom agents share role='custom')
 *  - Add a color column (backfilled from existing role values)
 *
 * SQLite does not support ALTER COLUMN or DROP CONSTRAINT, so we recreate the table.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF');

        DB::statement('CREATE TABLE agents_new (
            "id"                       integer not null primary key autoincrement,
            "lab_session_id"           integer not null,
            "name"                     varchar not null,
            "role"                     varchar not null,
            "color"                    varchar not null default \'blue\',
            "display_name"             varchar not null,
            "system_prompt"            text    not null,
            "current_urgency_score"    integer not null default 50,
            "fatigue_penalty"          integer not null default 0,
            "silence_bonus"            integer not null default 0,
            "turns_since_last_spoke"   integer not null default 0,
            "total_messages_sent"      integer not null default 0,
            "is_active"                tinyint(1) not null default 1,
            "created_at"               datetime null,
            "updated_at"               datetime null,
            foreign key("lab_session_id") references "lab_sessions"("id") on delete cascade
        )');

        DB::statement("
            INSERT INTO agents_new
            SELECT
                id, lab_session_id, name, role,
                CASE role
                    WHEN 'leader'          THEN 'blue'
                    WHEN 'conservative'    THEN 'emerald'
                    WHEN 'risk_taker'      THEN 'amber'
                    WHEN 'technical'       THEN 'violet'
                    WHEN 'devils_advocate' THEN 'rose'
                    ELSE 'zinc'
                END,
                display_name, system_prompt, current_urgency_score,
                fatigue_penalty, silence_bonus, turns_since_last_spoke,
                total_messages_sent, is_active, created_at, updated_at
            FROM agents
        ");

        DB::statement('DROP TABLE agents');
        DB::statement('ALTER TABLE agents_new RENAME TO agents');

        DB::statement('PRAGMA foreign_keys = ON');
    }

    public function down(): void
    {
        // Non-reversible structural change — down() is a no-op for SQLite
    }
};
