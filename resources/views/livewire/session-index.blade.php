<div class="min-h-screen flex flex-col">

    {{-- ── Header ── --}}
    <header class="border-b border-zinc-800/60 px-8 py-5">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-blue-500 flex items-center justify-center shadow-lg shadow-violet-500/20">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-semibold text-zinc-100 leading-none">{{ __('lab.app_name') }}</h1>
                    <p class="text-xs text-zinc-500 mt-0.5">{{ __('lab.app_subtitle') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-zinc-500">{{ auth()->user()->name }}</span>
                <button
                    wire:click="logout"
                    class="text-xs text-zinc-500 hover:text-zinc-300 transition-colors"
                >
                    {{ __('lab.logout') }}
                </button>
            </div>
        </div>
    </header>

    @if(!$creating)
    {{-- ── Hero (default view) ── --}}
    <section class="max-w-5xl mx-auto w-full px-8 pt-16 pb-10">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-violet-500/10 border border-violet-500/20 text-violet-400 text-xs font-medium mb-5">
                <span class="w-1.5 h-1.5 rounded-full bg-violet-400 animate-pulse-slow"></span>
                {{ __('lab.app_version') }}
            </div>
            <h2 class="text-4xl font-bold text-zinc-50 leading-tight tracking-tight">
                {!! __('lab.hero_headline') !!}
            </h2>
            <p class="mt-4 text-zinc-400 text-lg leading-relaxed max-w-xl">
                {!! __('lab.hero_body') !!}
            </p>
        </div>
        <div class="mt-8">
            <button
                wire:click="openCreateForm"
                class="group inline-flex items-center gap-2.5 px-6 py-3 bg-violet-600 hover:bg-violet-500 rounded-xl text-sm font-semibold text-white transition-all duration-150 shadow-lg shadow-violet-500/25 hover:shadow-violet-500/40 hover:-translate-y-px active:translate-y-0"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('lab.new_simulation') }}
            </button>
        </div>
    </section>

    @else
    {{-- ── Creation form ── --}}
    <section class="max-w-5xl mx-auto w-full px-8 pt-10 pb-16">
        <div class="rounded-2xl border border-zinc-800 bg-zinc-900/60 overflow-hidden">

            {{-- Form header --}}
            <div class="flex items-center justify-between px-7 py-5 border-b border-zinc-800">
                <h2 class="text-base font-semibold text-zinc-100">{{ __('lab.new_simulation') }}</h2>
                <button wire:click="cancelCreate" class="p-1.5 rounded-lg hover:bg-zinc-800 text-zinc-500 hover:text-zinc-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-7 py-7 space-y-8">

                {{-- ── Topic ── --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest text-zinc-400 mb-2">
                        {{ __('lab.debate_topic') }}
                    </label>
                    <input
                        type="text"
                        wire:model="topic"
                        placeholder="{{ __('lab.debate_topic_placeholder') }}"
                        class="w-full bg-zinc-950 border border-zinc-700 focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30 rounded-xl px-4 py-3 text-sm text-zinc-100 placeholder-zinc-600 transition-colors outline-none"
                    >
                    @error('topic')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Language ── --}}
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest text-zinc-400 mb-2">
                        {{ __('lab.debate_language') }}
                        <span class="normal-case font-normal text-zinc-600 ml-1">· {{ __('lab.debate_language_hint') }}</span>
                    </label>
                    <div class="flex flex-wrap gap-2">
                        @foreach(\App\Services\GroupDynamicsService::SUPPORTED_LANGUAGES as $code => $label)
                        <button
                            type="button"
                            wire:click="$set('conversationLanguage', '{{ $code }}')"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg border text-sm font-medium transition-all duration-150
                                {{ $conversationLanguage === $code
                                    ? 'bg-violet-600 border-violet-500 text-white shadow-md shadow-violet-500/20'
                                    : 'bg-zinc-900 border-zinc-700 text-zinc-400 hover:border-zinc-500 hover:text-zinc-200' }}"
                        >{{ $label }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- ── Agent templates ── --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-xs font-semibold uppercase tracking-widest text-zinc-400">
                            {{ __('lab.agent_templates') }}
                        </label>
                        <span class="text-xs px-2 py-0.5 rounded-full border
                            {{ count($selectedAgents) >= 5 ? 'border-amber-500/30 bg-amber-500/10 text-amber-400' : 'border-zinc-700 text-zinc-500' }}">
                            {{ count($selectedAgents) }}/5 {{ __('lab.agents_selected') }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach($templates as $template)
                        @php
                            $isSelected = collect($selectedAgents)->contains('template_id', $template->id);
                            $isFull     = count($selectedAgents) >= 5 && !$isSelected;
                        @endphp
                        <button
                            type="button"
                            wire:click="toggleTemplate({{ $template->id }})"
                            @disabled($isFull)
                            class="relative text-left p-3 rounded-xl border transition-all duration-150
                                {{ $isSelected
                                    ? 'border-' . $template->color . '-500/60 bg-' . $template->color . '-500/10 ring-1 ring-' . $template->color . '-500/20'
                                    : ($isFull ? 'border-zinc-800 opacity-40 cursor-not-allowed' : 'border-zinc-800 hover:border-zinc-600 bg-zinc-900/40 hover:bg-zinc-900') }}"
                        >
                            @if($isSelected)
                            <span class="absolute top-2 right-2 w-4 h-4 rounded-full bg-{{ $template->color }}-500 flex items-center justify-center">
                                <svg class="w-2.5 h-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            </span>
                            @endif
                            <div class="w-2 h-2 rounded-full bg-{{ $template->color }}-400 mb-2"></div>
                            <p class="text-xs font-semibold text-zinc-200 leading-tight">{{ $template->name }}</p>
                            <p class="text-xs text-zinc-500 mt-0.5 leading-tight">{{ $template->description }}</p>
                        </button>
                        @endforeach
                    </div>
                </div>

                {{-- ── Selected agents (editable) ── --}}
                @if(count($selectedAgents) > 0)
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest text-zinc-400 mb-3">
                        {{ __('lab.agents_in_debate') }}
                    </label>

                    <div class="space-y-2">
                        @foreach($selectedAgents as $idx => $agent)
                        <div
                            wire:key="agent-{{ $idx }}-{{ $agent['template_id'] ?? 'custom' }}"
                            x-data="{ open: {{ is_null($agent['template_id']) ? 'true' : 'false' }} }"
                            class="rounded-xl border border-zinc-800 overflow-hidden"
                        >
                            {{-- Row header --}}
                            <div class="flex items-center gap-3 px-4 py-3">
                                <div class="w-2.5 h-2.5 rounded-full flex-shrink-0 bg-{{ $agent['color'] }}-400"></div>
                                <span class="text-sm font-medium text-zinc-200 flex-1 min-w-0 truncate">
                                    {{ $agent['name'] ?: __('lab.unnamed_agent') }}
                                </span>
                                <span class="text-xs text-zinc-600 font-mono">{{ $agent['role'] }}</span>
                                <button
                                    type="button"
                                    @click="open = !open"
                                    class="p-1 rounded-lg hover:bg-zinc-800 text-zinc-500 hover:text-zinc-300 transition-colors"
                                    :title="open ? '{{ __('lab.collapse') }}' : '{{ __('lab.edit_agent') }}'"
                                >
                                    <svg class="w-3.5 h-3.5 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    wire:click="removeAgent({{ $idx }})"
                                    class="p-1 rounded-lg hover:bg-rose-500/10 text-zinc-600 hover:text-rose-400 transition-colors"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            {{-- Expandable edit section --}}
                            <div x-show="open" x-show x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="border-t border-zinc-800 px-4 py-4 bg-zinc-950/40 space-y-3">

                                {{-- Name + Color row --}}
                                <div class="flex gap-3">
                                    <div class="flex-1">
                                        <label class="block text-xs text-zinc-500 mb-1">{{ __('lab.agent_name') }}</label>
                                        <input
                                            type="text"
                                            wire:model="selectedAgents.{{ $idx }}.name"
                                            class="w-full bg-zinc-900 border border-zinc-700 focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30 rounded-lg px-3 py-2 text-sm text-zinc-100 outline-none transition-colors"
                                        >
                                        @error("selectedAgents.{$idx}.name")
                                            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="shrink-0">
                                        <label class="block text-xs text-zinc-500 mb-1">{{ __('lab.agent_color') }}</label>
                                        <div class="flex gap-1.5 mt-1.5">
                                            @foreach(['blue','emerald','amber','violet','rose','sky','teal','orange','zinc'] as $c)
                                            <button
                                                type="button"
                                                wire:click="$set('selectedAgents.{{ $idx }}.color', '{{ $c }}')"
                                                class="w-5 h-5 rounded-full bg-{{ $c }}-400 ring-2 ring-offset-2 ring-offset-zinc-950 transition-all
                                                    {{ $agent['color'] === $c ? 'ring-white scale-110' : 'ring-transparent hover:ring-zinc-500' }}"
                                            ></button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                {{-- System prompt --}}
                                <div>
                                    <label class="block text-xs text-zinc-500 mb-1">{{ __('lab.agent_prompt') }}</label>
                                    <textarea
                                        wire:model="selectedAgents.{{ $idx }}.system_prompt"
                                        rows="6"
                                        class="w-full bg-zinc-900 border border-zinc-700 focus:border-violet-500 focus:ring-1 focus:ring-violet-500/30 rounded-lg px-3 py-2 text-xs text-zinc-300 font-mono outline-none transition-colors resize-y leading-relaxed"
                                    ></textarea>
                                    @error("selectedAgents.{$idx}.system_prompt")
                                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Add custom agent --}}
                    @if(count($selectedAgents) < 5)
                    <button
                        type="button"
                        wire:click="addCustomAgent"
                        class="mt-2.5 w-full flex items-center justify-center gap-2 py-2.5 rounded-xl border border-dashed border-zinc-700 hover:border-zinc-500 text-xs text-zinc-500 hover:text-zinc-300 transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        {{ __('lab.add_custom_agent') }}
                    </button>
                    @endif

                    @error('selectedAgents')
                        <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                @endif

            </div>{{-- /form body --}}

            {{-- ── Form footer / actions ── --}}
            <div class="flex items-center justify-between px-7 py-5 border-t border-zinc-800 bg-zinc-950/30">
                <button
                    type="button"
                    wire:click="cancelCreate"
                    class="px-4 py-2 rounded-lg text-sm text-zinc-400 hover:text-zinc-200 hover:bg-zinc-800 transition-colors"
                >
                    {{ __('lab.cancel') }}
                </button>
                <button
                    type="button"
                    wire:click="createSession"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2.5 px-6 py-2.5 bg-violet-600 hover:bg-violet-500 disabled:opacity-60 disabled:cursor-not-allowed rounded-xl text-sm font-semibold text-white transition-all duration-150 shadow-lg shadow-violet-500/25"
                >
                    <span wire:loading.remove wire:target="createSession">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                        </svg>
                    </span>
                    <span wire:loading wire:target="createSession">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                    </span>
                    <span wire:loading.remove wire:target="createSession">{{ __('lab.start_simulation') }}</span>
                    <span wire:loading wire:target="createSession">{{ __('lab.init_agents') }}</span>
                </button>
            </div>

        </div>
    </section>
    @endif

    {{-- ── Sessions list ── --}}
    @if(!$creating)
    <section class="max-w-5xl mx-auto w-full px-8 pb-16 flex-1">
        @if($sessions->isEmpty())
            <div class="rounded-2xl border border-zinc-800 bg-zinc-900/40 p-10 text-center">
                <p class="text-zinc-500 text-sm">{{ __('lab.no_sessions') }}</p>
            </div>
        @else
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-semibold uppercase tracking-widest text-zinc-500">{{ __('lab.past_sessions') }}</h3>
                <span class="text-xs text-zinc-600">{{ $sessions->count() }} {{ __('lab.total') }}</span>
            </div>
            <div class="space-y-3">
                @foreach($sessions as $session)
                @php
                    $statusConfig = match($session->status) {
                        'running'    => ['dot' => 'bg-emerald-400 animate-pulse', 'label' => __('lab.status_running'),    'badge' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'],
                        'completed'  => ['dot' => 'bg-blue-400',                  'label' => __('lab.status_completed'),  'badge' => 'bg-blue-500/10 text-blue-400 border-blue-500/20'],
                        'deadlocked' => ['dot' => 'bg-rose-400',                  'label' => __('lab.status_deadlocked'), 'badge' => 'bg-rose-500/10 text-rose-400 border-rose-500/20'],
                        default      => ['dot' => 'bg-zinc-500',                  'label' => __('lab.status_pending'),    'badge' => 'bg-zinc-500/10 text-zinc-400 border-zinc-500/20'],
                    };
                @endphp
                <a
                    href="{{ route('sessions.show', $session) }}"
                    wire:navigate
                    class="group flex items-center gap-5 px-5 py-4 rounded-xl border border-zinc-800 bg-zinc-900/40 hover:bg-zinc-900 hover:border-zinc-700 transition-all duration-150"
                >
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2.5 mb-1">
                            <span class="text-xs font-mono text-zinc-600">#{{ $session->id }}</span>
                            <h4 class="text-sm font-medium text-zinc-200 truncate">{{ $session->topic }}</h4>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-zinc-500 flex-wrap">
                            {{-- Agent avatars --}}
                            @php $agentColors = $session->agents->pluck('color')->unique()->take(5); @endphp
                            <div class="flex -space-x-1">
                                @foreach($agentColors as $c)
                                <div class="w-4 h-4 rounded-full bg-{{ $c }}-400/80 border border-zinc-900 ring-1 ring-zinc-800"></div>
                                @endforeach
                            </div>
                            <span>{{ __('lab.round') }} {{ $session->current_round }}</span>
                            <span>·</span>
                            <span>{{ __('lab.messages', ['count' => $session->publicMessages()->count()]) }}</span>
                            <span>·</span>
                            <span class="uppercase font-mono text-zinc-600">{{ $session->conversation_language }}</span>
                            @if($session->ended_at)
                            <span>·</span>
                            <span>{{ $session->started_at?->diffForHumans($session->ended_at, true) }}</span>
                            @endif
                            @if($session->started_at)
                            <span>·</span>
                            <span>{{ $session->started_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-xs font-medium {{ $statusConfig['badge'] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $statusConfig['dot'] }}"></span>
                            {{ $statusConfig['label'] }}
                        </span>
                        <svg class="w-4 h-4 text-zinc-600 group-hover:text-zinc-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </section>
    @endif

</div>
