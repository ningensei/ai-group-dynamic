<?php

return [

    // ── App shell ───────────────────────────────────────────────────────────
    'app_name'       => 'Laboratorio de Dinámica Grupal con IA',
    'app_subtitle'   => 'Anthropic Claude · Investigación Multi-Agente',
    'app_version'    => 'Instrumento de Investigación · v1.0',

    // ── Landing page ────────────────────────────────────────────────────────
    'hero_headline'   => 'Observa cómo los grupos<br>toman decisiones',
    'hero_body'       => 'Agentes Claude independientes con roles diferenciados debaten cualquier <span class="text-zinc-200 font-medium">tema o decisión grupal</span>. Observa cómo emergen en tiempo real la normalización, la polarización y el desplazamiento al riesgo.',
    'new_simulation'  => 'Nueva Simulación',
    'init_agents'     => 'Iniciando agentes…',
    'past_sessions'   => 'Sesiones Anteriores',
    'total'           => 'en total',
    'no_sessions'     => 'Aún no hay simulaciones. Inicia la primera arriba.',

    // ── Session status labels ────────────────────────────────────────────────
    'status_running'    => 'En curso',
    'status_completed'  => 'Completada',
    'status_deadlocked' => 'Bloqueada',
    'status_pending'    => 'Pendiente',

    // ── Session card meta ────────────────────────────────────────────────────
    'round'    => 'Ronda',
    'messages' => ':count mensajes',

    // ── Simulation view: header / nav ────────────────────────────────────────
    'all_sessions'   => 'Todas las sesiones',
    'round_label'    => 'Ronda',

    // ── Simulation view: panels ──────────────────────────────────────────────
    'public_debate'       => 'Debate Público',
    'agents_panel'        => 'Agentes',
    'round_scores'        => 'Puntuaciones de la ronda :round',
    'no_messages_yet'     => 'El debate aún no ha comenzado.',
    'polling_agents'      => 'Consultando urgencia a los agentes…',

    // ── Simulation view: controls ────────────────────────────────────────────
    'start_simulation' => 'Iniciar Simulación',
    'run_round'        => 'Ejecutar Ronda',
    'processing'       => 'Procesando…',
    'auto_run'         => 'Automático',
    'stop_auto_run'    => 'Detener Automático',
    'simulation_ended' => 'Simulación finalizada',
    'export_json'      => 'Exportar JSON',

    // ── Agent card ───────────────────────────────────────────────────────────
    'urgency'          => 'Urgencia',
    'raw'              => 'Base',
    'fatigue'          => 'Fatiga',
    'silence'          => 'Silencio',
    'private_reasoning'=> 'Razonamiento privado',
    'no_round_data'    => 'Sin datos de ronda todavía.',
    'messages_sent'    => 'Mensajes enviados',
    'spoke_badge'      => 'HABLÓ',

    // ── Termination banners ──────────────────────────────────────────────────
    'deadlock_title'   => 'Bloqueo Detectado',
    'consensus_title'  => 'Consenso Alcanzado',

    // ── Language picker ──────────────────────────────────────────────────────
    'debate_language'      => 'Idioma del debate',
    'debate_language_hint' => 'Los agentes hablarán en este idioma',

    // ── Agent role labels ────────────────────────────────────────────────────
    'role_leader'          => 'Líder',
    'role_conservative'    => 'Conservador',
    'role_risk_taker'      => 'Arriesgado',
    'role_technical'       => 'Técnico',
    'role_devils_advocate' => 'Abogado del Diablo',
    'role_mediator'        => 'Mediador',
    'role_visionary'       => 'Visionario',
    'role_pragmatist'      => 'Pragmático',
    'role_custom'          => 'Personalizado',

    // ── Session creation form ────────────────────────────────────────────────
    'debate_topic'             => 'Tema del debate',
    'debate_topic_placeholder' => 'Ej. Distribución del presupuesto comunitario – €50.000',
    'agent_templates'          => 'Plantillas de agente',
    'agents_selected'          => 'agentes seleccionados',
    'agents_in_debate'         => 'Agentes en el debate',
    'agent_name'               => 'Nombre',
    'agent_color'              => 'Color',
    'agent_prompt'             => 'Perfil del agente (system prompt)',
    'add_custom_agent'         => 'Añadir agente personalizado',
    'unnamed_agent'            => 'Sin nombre',
    'edit_agent'               => 'Editar',
    'collapse'                 => 'Colapsar',
    'cancel'                   => 'Cancelar',

    // ── Validation messages ──────────────────────────────────────────────────
    'topic_required'       => 'El tema del debate es obligatorio.',
    'topic_min'            => 'El tema debe tener al menos 5 caracteres.',
    'agents_required'      => 'Selecciona al menos un agente.',
    'agent_name_required'  => 'Cada agente necesita un nombre.',
    'agent_prompt_required'=> 'Cada agente necesita un perfil (system prompt).',
    'agent_prompt_min'     => 'El perfil del agente debe tener al menos 20 caracteres.',

    // ── Auth ─────────────────────────────────────────────────────────────────
    'logout' => 'Cerrar sesión',

];
