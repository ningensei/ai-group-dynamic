<?php

return [

    // ── App shell ───────────────────────────────────────────────────────────
    'app_name'       => 'AI Group Dynamics Lab',
    'app_subtitle'   => 'Anthropic Claude · Multi-Agent Research',
    'app_version'    => 'Research Instrument · v1.0',

    // ── Landing page ────────────────────────────────────────────────────────
    'hero_headline'   => 'Observe how groups<br>make decisions',
    'hero_body'       => 'Independent Claude agents with differentiated roles debate any <span class="text-zinc-200 font-medium">topic or group decision</span>. Watch normalization, polarization, and risk diffusion emerge in real time.',
    'new_simulation'  => 'New Simulation',
    'init_agents'     => 'Initialising agents…',
    'past_sessions'   => 'Past Sessions',
    'total'           => 'total',
    'no_sessions'     => 'No simulations yet. Start your first one above.',

    // ── Session status labels ────────────────────────────────────────────────
    'status_running'    => 'Running',
    'status_completed'  => 'Completed',
    'status_deadlocked' => 'Deadlocked',
    'status_pending'    => 'Pending',

    // ── Session card meta ────────────────────────────────────────────────────
    'round'    => 'Round',
    'messages' => ':count messages',

    // ── Simulation view: header / nav ────────────────────────────────────────
    'all_sessions'   => 'All sessions',
    'round_label'    => 'Round',

    // ── Simulation view: panels ──────────────────────────────────────────────
    'public_debate'       => 'Public Debate',
    'agents_panel'        => 'Agents',
    'round_scores'        => 'Round :round scores',
    'no_messages_yet'     => 'The debate hasn\'t started yet.',
    'polling_agents'      => 'Polling agents for urgency scores…',

    // ── Simulation view: controls ────────────────────────────────────────────
    'start_simulation' => 'Start Simulation',
    'run_round'        => 'Run Round',
    'processing'       => 'Processing…',
    'auto_run'         => 'Auto-Run',
    'stop_auto_run'    => 'Stop Auto-Run',
    'simulation_ended' => 'Simulation ended',
    'export_json'      => 'Export JSON',

    // ── Agent card ───────────────────────────────────────────────────────────
    'urgency'          => 'Urgency',
    'raw'              => 'Raw',
    'fatigue'          => 'Fatigue',
    'silence'          => 'Silence',
    'private_reasoning'=> 'Private reasoning',
    'no_round_data'    => 'No round data yet.',
    'messages_sent'    => 'Messages sent',
    'spoke_badge'      => 'SPOKE',

    // ── Termination banners ──────────────────────────────────────────────────
    'deadlock_title'   => 'Deadlock Detected',
    'consensus_title'  => 'Consensus Reached',

    // ── Language picker ──────────────────────────────────────────────────────
    'debate_language'      => 'Debate language',
    'debate_language_hint' => 'Agents will speak in this language',

    // ── Agent role labels ────────────────────────────────────────────────────
    'role_leader'          => 'Leader',
    'role_conservative'    => 'Conservative',
    'role_risk_taker'      => 'Risk-Taker',
    'role_technical'       => 'Technical',
    'role_devils_advocate' => "Devil's Advocate",
    'role_mediator'        => 'Mediator',
    'role_visionary'       => 'Visionary',
    'role_pragmatist'      => 'Pragmatist',
    'role_custom'          => 'Custom',

    // ── Session creation form ────────────────────────────────────────────────
    'debate_topic'             => 'Debate topic',
    'debate_topic_placeholder' => 'E.g. Community budget allocation – €50,000',
    'agent_templates'          => 'Agent templates',
    'agents_selected'          => 'agents selected',
    'agents_in_debate'         => 'Agents in the debate',
    'agent_name'               => 'Name',
    'agent_color'              => 'Color',
    'agent_prompt'             => 'Agent profile (system prompt)',
    'add_custom_agent'         => 'Add custom agent',
    'unnamed_agent'            => 'Unnamed',
    'edit_agent'               => 'Edit',
    'collapse'                 => 'Collapse',
    'cancel'                   => 'Cancel',

    // ── Validation messages ──────────────────────────────────────────────────
    'topic_required'       => 'A debate topic is required.',
    'topic_min'            => 'The topic must be at least 5 characters.',
    'agents_required'      => 'Select at least one agent.',
    'agent_name_required'  => 'Each agent needs a name.',
    'agent_prompt_required'=> 'Each agent needs a profile (system prompt).',
    'agent_prompt_min'     => 'The agent profile must be at least 20 characters.',

    // ── Auth ─────────────────────────────────────────────────────────────────
    'logout' => 'Log out',

];
