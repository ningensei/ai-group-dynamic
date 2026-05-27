@php
    $roleColors = \App\Livewire\SimulationView::$roleColors;
    $statusConfig = match($session->status) {
        'running'    => ['dot' => 'bg-emerald-400 animate-pulse', 'label' => __('lab.status_running'),    'badge' => 'text-emerald-400 border-emerald-500/30 bg-emerald-500/10'],
        'completed'  => ['dot' => 'bg-blue-400',                  'label' => __('lab.status_completed'),  'badge' => 'text-blue-400 border-blue-500/30 bg-blue-500/10'],
        'deadlocked' => ['dot' => 'bg-rose-400',                  'label' => __('lab.status_deadlocked'), 'badge' => 'text-rose-400 border-rose-500/30 bg-rose-500/10'],
        default      => ['dot' => 'bg-zinc-500',                  'label' => __('lab.status_pending'),    'badge' => 'text-zinc-400 border-zinc-500/30 bg-zinc-500/10'],
    };
@endphp

<div
    class="h-screen flex flex-col overflow-hidden"
    x-data="{
        autoRunning: @entangle('autoRun'),
        processing: false,
        async tick() {
            if (!this.autoRunning || this.processing) return;
            this.processing = true;
            await $wire.runRound();
            this.processing = false;
            if (this.autoRunning) {
                await new Promise(r => setTimeout(r, 600));
                this.tick();
            }
        }
    }"
    x-effect="if (autoRunning) tick()"
>

    {{-- ══════════════════ TOP BAR ══════════════════ --}}
    <header class="shrink-0 flex items-center gap-4 px-5 py-3 border-b border-zinc-800/60 bg-zinc-950/80 backdrop-blur-sm z-10">

        {{-- Back --}}
        <a href="{{ route('sessions.index') }}" wire:navigate
           class="flex items-center gap-1.5 text-zinc-500 hover:text-zinc-300 transition-colors text-xs">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            {{ __('lab.all_sessions') }}
        </a>

        <div class="w-px h-4 bg-zinc-800"></div>

        {{-- Logo micro --}}
        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-violet-500 to-blue-500 flex items-center justify-center shrink-0">
            <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
            </svg>
        </div>

        {{-- Title + round --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-baseline gap-2">
                <span class="text-xs font-mono text-zinc-600">#{{ $session->id }}</span>
                <h1 class="text-sm font-semibold text-zinc-200 truncate">{{ $session->topic }}</h1>
            </div>
        </div>

        {{-- Language badge --}}
        @php $langLabel = \App\Services\GroupDynamicsService::SUPPORTED_LANGUAGES[$session->conversation_language] ?? strtoupper($session->conversation_language); @endphp
        <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-violet-500/10 border border-violet-500/20 text-xs text-violet-400 font-medium">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m10.5 21 5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 0 1 6-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 0 1-3.827-5.802" />
            </svg>
            {{ $langLabel }}
        </div>

        {{-- Round badge --}}
        <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-900 border border-zinc-800 text-xs">
            <span class="text-zinc-500">{{ __('lab.round_label') }}</span>
            <span class="font-bold text-zinc-200 tabular-nums">{{ $session->current_round }}</span>
        </div>

        {{-- Status badge --}}
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium {{ $statusConfig['badge'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $statusConfig['dot'] }}"></span>
            {{ $statusConfig['label'] }}
        </span>

    </header>

    {{-- ══════════════════ MAIN GRID ══════════════════ --}}
    <div class="flex-1 flex overflow-hidden">

        {{-- ── LEFT: PUBLIC CHAT ── --}}
        <div class="flex-1 flex flex-col min-w-0 border-r border-zinc-800/60">

            {{-- Column header --}}
            <div class="shrink-0 px-5 py-2.5 border-b border-zinc-800/40 flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-widest text-zinc-600">{{ __('lab.public_debate') }}</span>
                <span class="text-xs text-zinc-700 tabular-nums">
                    {{ __('lab.messages', ['count' => $messages->count()]) }}
                </span>
            </div>

            {{-- Messages feed --}}
            <div
                class="flex-1 overflow-y-auto px-5 py-4 space-y-3 scroll-smooth"
                x-ref="feed"
                x-init="$el.scrollTop = $el.scrollHeight"
                x-effect="$nextTick(() => $el.scrollTop = $el.scrollHeight)"
            >
                @if($messages->isEmpty())
                    <div class="flex flex-col items-center justify-center h-full gap-3 text-center">
                        <div class="w-12 h-12 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center">
                            <svg class="w-5 h-5 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                        </div>
                        <p class="text-zinc-600 text-sm">{{ __('lab.no_messages_yet') }}</p>
                    </div>
                @else
                    @foreach($messages as $msg)
                    @php $color = $roleColors[$msg->agent->role] ?? 'zinc'; @endphp
                    <div class="animate-fade-in group flex gap-3">
                        {{-- Avatar --}}
                        <div class="shrink-0 w-8 h-8 rounded-full bg-{{ $color }}-500/20 border border-{{ $color }}-500/30 flex items-center justify-center text-{{ $color }}-300 text-xs font-bold">
                            {{ substr($msg->agent->display_name, 0, 1) }}
                        </div>
                        {{-- Bubble --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-semibold text-{{ $color }}-400">{{ $msg->agent->display_name }}</span>
                                <span class="text-xs text-zinc-700 tabular-nums">R{{ $msg->round_number }}</span>
                                @if($msg->proposal_tag)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-zinc-800 text-zinc-500 border border-zinc-700">
                                    {{ $msg->proposal_tag }}
                                </span>
                                @endif
                            </div>
                            <div class="text-sm text-zinc-300 leading-relaxed border-l-2 border-{{ $color }}-500/40 pl-3">
                                {{ $msg->content }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif

                {{-- Processing indicator --}}
                <div wire:loading wire:target="runRound" class="flex gap-3 animate-fade-in">
                    <div class="w-8 h-8 rounded-full bg-zinc-800 border border-zinc-700 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-zinc-500 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                    </div>
                    <div class="flex-1 pt-1">
                        <div class="flex gap-1 mt-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-zinc-600 animate-bounce" style="animation-delay:0ms"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-zinc-600 animate-bounce" style="animation-delay:150ms"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-zinc-600 animate-bounce" style="animation-delay:300ms"></span>
                        </div>
                        <p class="text-xs text-zinc-600 mt-1">{{ __('lab.polling_agents') }}</p>
                    </div>
                </div>
            </div>

            {{-- ── CONTROLS BAR ── --}}
            <div class="shrink-0 px-5 py-3 border-t border-zinc-800/60 bg-zinc-950/60 backdrop-blur-sm flex items-center gap-3">

                @if($session->status === 'pending')
                    <button
                        wire:click="startSession"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-500 rounded-lg text-xs font-semibold text-white transition-all duration-150 shadow-lg shadow-emerald-500/20"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                        </svg>
                        {{ __('lab.start_simulation') }}
                    </button>

                @elseif($session->isRunning())
                    {{-- Run Round --}}
                    <button
                        wire:click="runRound"
                        wire:loading.attr="disabled"
                        :disabled="autoRunning"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-violet-600 hover:bg-violet-500 disabled:opacity-40 disabled:cursor-not-allowed rounded-lg text-xs font-semibold text-white transition-all duration-150 shadow-lg shadow-violet-500/20"
                    >
                        <span wire:loading.remove wire:target="runRound">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061A1.125 1.125 0 0 1 3 16.811V8.69ZM12.75 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 0 1 0 1.954l-7.108 4.061a1.125 1.125 0 0 1-1.683-.977V8.69Z" />
                            </svg>
                        </span>
                        <span wire:loading wire:target="runRound">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                        </span>
                        <span wire:loading.remove wire:target="runRound">{{ __('lab.run_round') }}</span>
                        <span wire:loading wire:target="runRound">{{ __('lab.processing') }}</span>
                    </button>

                    {{-- Auto-Run toggle --}}
                    <button
                        @click="autoRunning = !autoRunning"
                        :class="autoRunning
                            ? 'bg-amber-500/15 border-amber-500/40 text-amber-400'
                            : 'bg-zinc-900 border-zinc-700 text-zinc-400 hover:text-zinc-200 hover:border-zinc-600'"
                        class="inline-flex items-center gap-2 px-3 py-2 border rounded-lg text-xs font-medium transition-all duration-150"
                    >
                        <span x-show="!autoRunning" x-cloak>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </span>
                        <span x-show="autoRunning" x-cloak>
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                        </span>
                        <span x-text="autoRunning ? '{{ __('lab.stop_auto_run') }}' : '{{ __('lab.auto_run') }}'"></span>
                    </button>

                @else
                    <div class="flex items-center gap-2 text-xs text-zinc-500">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        {{ __('lab.simulation_ended') }}
                    </div>
                @endif

                <div class="flex-1"></div>

                {{-- Export JSON --}}
                <a
                    href="{{ route('sessions.export', $session) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 hover:border-zinc-600 rounded-lg text-xs font-medium text-zinc-400 hover:text-zinc-200 transition-all duration-150"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    {{ __('lab.export_json') }}
                </a>
            </div>
        </div>

        {{-- ── RIGHT: AGENT PANEL ── --}}
        <div class="w-80 shrink-0 flex flex-col overflow-hidden">

            {{-- Column header --}}
            <div class="shrink-0 px-4 py-2.5 border-b border-zinc-800/40 flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-widest text-zinc-600">{{ __('lab.agents_panel') }}</span>
                @if($session->current_round > 0)
                <span class="text-xs text-zinc-700">{{ __('lab.round_scores', ['round' => $session->current_round]) }}</span>
                @endif
            </div>

            {{-- Agent list --}}
            <div class="flex-1 overflow-y-auto p-3 space-y-2">
                @foreach($agents as $agent)
                @php
                    $color = $roleColors[$agent->role] ?? 'zinc';
                    $log   = $latestLogs[$agent->id] ?? null;
                    $score = $log ? $log->modified_urgency_score : $agent->current_urgency_score;
                    $isSelected = $log && $log->was_selected_speaker;
                    $roleKey = 'role_' . $agent->role;
                @endphp
                <div class="rounded-xl border bg-zinc-900/60
                    {{ $isSelected ? "border-{$color}-500/50 shadow-lg shadow-{$color}-500/10" : 'border-zinc-800' }}
                    p-3 transition-all duration-300">

                    {{-- Agent header --}}
                    <div class="flex items-start justify-between gap-2 mb-2.5">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="w-7 h-7 rounded-full bg-{{ $color }}-500/20 border border-{{ $color }}-500/30 flex items-center justify-center text-{{ $color }}-300 text-xs font-bold shrink-0">
                                {{ substr($agent->display_name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-zinc-200 leading-none truncate">{{ $agent->display_name }}</p>
                                <p class="text-[10px] text-zinc-600 mt-0.5">{{ __('lab.'.$roleKey) }}</p>
                            </div>
                        </div>
                        @if($isSelected)
                        <span class="shrink-0 inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-{{ $color }}-500/15 border border-{{ $color }}-500/30 text-{{ $color }}-400 text-[10px] font-semibold">
                            <span class="w-1 h-1 rounded-full bg-{{ $color }}-400 animate-pulse"></span>
                            {{ __('lab.spoke_badge') }}
                        </span>
                        @endif
                    </div>

                    {{-- Urgency bar --}}
                    <div class="mb-2">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[10px] text-zinc-600 uppercase tracking-wider">{{ __('lab.urgency') }}</span>
                            <span class="text-xs font-bold tabular-nums text-{{ $color }}-400">{{ $score }}</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-zinc-800 overflow-hidden">
                            <div
                                class="h-full rounded-full bg-{{ $color }}-500 transition-all duration-700 ease-out"
                                style="width: {{ $score }}%"
                            ></div>
                        </div>
                    </div>

                    {{-- Score details --}}
                    @if($log)
                    <div class="grid grid-cols-3 gap-1.5 mt-2.5 text-center">
                        <div class="rounded-lg bg-zinc-950/60 border border-zinc-800/60 py-1.5">
                            <p class="text-[10px] text-zinc-600 leading-none">{{ __('lab.raw') }}</p>
                            <p class="text-xs font-semibold text-zinc-400 tabular-nums mt-0.5">{{ $log->raw_urgency_score }}</p>
                        </div>
                        <div class="rounded-lg bg-zinc-950/60 border border-zinc-800/60 py-1.5">
                            <p class="text-[10px] text-zinc-600 leading-none">{{ __('lab.fatigue') }}</p>
                            <p class="text-xs font-semibold {{ $log->fatigue_penalty_applied > 0 ? 'text-rose-400' : 'text-zinc-600' }} tabular-nums mt-0.5">
                                {{ $log->fatigue_penalty_applied > 0 ? '-'.$log->fatigue_penalty_applied : '—' }}
                            </p>
                        </div>
                        <div class="rounded-lg bg-zinc-950/60 border border-zinc-800/60 py-1.5">
                            <p class="text-[10px] text-zinc-600 leading-none">{{ __('lab.silence') }}</p>
                            <p class="text-xs font-semibold {{ $log->silence_bonus_applied > 0 ? 'text-emerald-400' : 'text-zinc-600' }} tabular-nums mt-0.5">
                                {{ $log->silence_bonus_applied > 0 ? '+'.$log->silence_bonus_applied : '—' }}
                            </p>
                        </div>
                    </div>

                    {{-- Private reasoning (collapsed) --}}
                    <details class="mt-2 group">
                        <summary class="text-[10px] text-zinc-600 hover:text-zinc-400 cursor-pointer list-none flex items-center gap-1 transition-colors">
                            <svg class="w-2.5 h-2.5 transition-transform group-open:rotate-90" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                            {{ __('lab.private_reasoning') }}
                        </summary>
                        <p class="text-[11px] text-zinc-500 leading-relaxed mt-1.5 pl-3 border-l border-zinc-800">
                            {{ $log->private_reasoning }}
                        </p>
                    </details>
                    @else
                    <p class="text-[10px] text-zinc-700 mt-1.5">{{ __('lab.no_round_data') }}</p>
                    @endif

                    {{-- Messages sent --}}
                    <div class="mt-2 pt-2 border-t border-zinc-800/60 flex items-center justify-between">
                        <span class="text-[10px] text-zinc-700">{{ __('lab.messages_sent') }}</span>
                        <span class="text-[10px] font-semibold tabular-nums text-zinc-500">{{ $agent->total_messages_sent }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Termination reason --}}
            @if($session->termination_reason)
            <div class="shrink-0 m-3 p-3 rounded-xl border
                {{ $session->status === 'deadlocked' ? 'border-rose-500/30 bg-rose-500/10' : 'border-blue-500/30 bg-blue-500/10' }}">
                <p class="text-[10px] font-semibold uppercase tracking-wider mb-1
                    {{ $session->status === 'deadlocked' ? 'text-rose-400' : 'text-blue-400' }}">
                    {{ $session->status === 'deadlocked' ? __('lab.deadlock_title') : __('lab.consensus_title') }}
                </p>
                <p class="text-[11px] text-zinc-400 leading-relaxed">{{ $session->termination_reason }}</p>
            </div>
            @endif

        </div>{{-- /right --}}
    </div>{{-- /main grid --}}
</div>
