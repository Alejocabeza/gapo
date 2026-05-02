<div class="max-w-5xl mx-auto py-10 px-4">
    <!-- Breadcrumbs -->
    <nav class="flex mb-8 text-sm font-medium text-slate-500" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2">
            <li>
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition-colors">Dashboard</a>
            </li>
            <li>
                <svg class="w-5 h-5 text-slate-300" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                </svg>
            </li>
            <li class="text-slate-900 truncate">Plan MVP #{{ $mvpPlan->id }}</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-10">
        <div class="p-8 md:p-10 border-b border-slate-100 bg-gradient-to-br from-white to-slate-50/50">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex-grow">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $this->getStatusColor() }}">
                            {{ $this->getStatusLabel() }}
                        </span>
                        <span class="text-sm text-slate-400 font-medium">{{ $mvpPlan->created_at->format('d M, Y') }}</span>
                    </div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight leading-tight">
                        {{ $mvpPlan->plan_content['vision']['overview'] ?? 'Generando Plan MVP...' }}
                    </h1>
                </div>
                <div class="shrink-0 flex items-center gap-3">
                    <button class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Descargar PDF">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </button>
                    <button class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" title="Compartir">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Original Pain Point Context -->
        <div class="bg-indigo-50/50 p-8 md:p-10">
            <h3 class="text-sm font-bold text-indigo-900 uppercase tracking-widest mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Contexto de la Dolencia
            </h3>
            <p class="text-indigo-900/80 text-lg italic leading-relaxed font-medium">
                "{{ $mvpPlan->painPoint->raw_text }}"
            </p>
            <div class="mt-4 flex items-center gap-4 text-xs font-bold text-indigo-400">
                <span class="uppercase">Fuente: {{ strtoupper($mvpPlan->painPoint->source) }}</span>
                <span class="uppercase">Viabilidad: {{ $mvpPlan->painPoint->score_v }}/10</span>
            </div>
        </div>
    </div>

    @if($mvpPlan->status === \App\Models\MvpPlan::STATUS_COMPLETED)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Left Content Area -->
            <div class="lg:col-span-2 space-y-10">
                <!-- Vision & Value Proposition -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 md:p-10">
                    <h2 class="text-2xl font-black text-slate-900 mb-6 tracking-tight">Propuesta de Valor</h2>
                    <div class="prose prose-slate prose-indigo max-w-none">
                        <p class="text-slate-600 text-lg leading-relaxed mb-6">
                            {{ $mvpPlan->plan_content['vision']['differential_value'] ?? '' }}
                        </p>
                    </div>
                </section>

                <!-- Core Functionalities -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 md:p-10">
                    <h2 class="text-2xl font-black text-slate-900 mb-8 tracking-tight">Superpoderes (MVP Core)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($mvpPlan->plan_content['functionalities'] ?? [] as $feature)
                            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:border-indigo-200 transition-colors">
                                <div class="flex items-start justify-between mb-4">
                                    <h4 class="font-bold text-slate-900">{{ $feature['name'] }}</h4>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider 
                                        {{ $feature['priority'] === 'high' ? 'bg-rose-100 text-rose-700' : 
                                           ($feature['priority'] === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                                        {{ $feature['priority'] }}
                                    </span>
                                </div>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $feature['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Architecture Diagram -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 md:p-10">
                    <h2 class="text-2xl font-black text-slate-900 mb-8 tracking-tight">Arquitectura Técnica</h2>
                    @if($mvpPlan->architecture_diagram)
                        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100 overflow-x-auto">
                            <div class="mermaid flex justify-center">
                                {{ $mvpPlan->architecture_diagram }}
                            </div>
                        </div>
                    @else
                        <p class="text-slate-500 italic">Diagrama no disponible.</p>
                    @endif
                </section>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-10">
                <!-- Stack Table -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                    <h2 class="text-xl font-black text-slate-900 mb-6 tracking-tight">Tech Stack</h2>
                    <div class="space-y-4">
                        @foreach($mvpPlan->plan_content['architecture']['recommended_stack'] ?? [] as $label => $value)
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $label }}</span>
                                <span class="text-slate-900 font-semibold">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- User Journey / Flows -->
                <section class="bg-slate-900 rounded-3xl shadow-xl p-8 text-white">
                    <h2 class="text-xl font-black mb-6 tracking-tight">User Journey</h2>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">
                        {{ $mvpPlan->plan_content['flows']['user_journey'] ?? '' }}
                    </p>
                    <div class="space-y-3">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Pantallas Clave</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($mvpPlan->plan_content['flows']['key_screens'] ?? [] as $screen)
                                <span class="px-3 py-1 bg-white/10 rounded-lg text-xs font-medium">{{ $screen }}</span>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- Folder Structure -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                    <h2 class="text-xl font-black text-slate-900 mb-6 tracking-tight">Estructura</h2>
                    <div class="bg-slate-950 rounded-xl p-4 font-mono text-xs text-indigo-400 overflow-x-auto leading-relaxed">
                        <pre>{{ $mvpPlan->plan_content['architecture']['folder_structure'] ?? '' }}</pre>
                    </div>
                </section>
            </div>
        </div>
    @elseif($mvpPlan->status === \App\Models\MvpPlan::STATUS_FAILED)
        <div class="bg-rose-50 border border-rose-100 rounded-3xl p-12 text-center">
            <div class="w-16 h-16 bg-rose-100 rounded-2xl flex items-center justify-center text-rose-600 mx-auto mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-rose-900 mb-2">Error en la Generación</h3>
            <p class="text-rose-700 max-w-md mx-auto mb-8">Hubo un problema procesando tu plan con la IA. No te preocupes, no se ha descontado de tu cuota mensual.</p>
            <button wire:click="$parent.generateMvpPlan({{ $mvpPlan->pain_point_id }})" class="px-6 py-3 bg-rose-600 text-white font-bold rounded-xl hover:bg-rose-700 transition-all">
                Intentar de nuevo
            </button>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-20 text-center shadow-sm">
            <div class="relative w-20 h-20 mx-auto mb-8">
                <div class="absolute inset-0 bg-indigo-500 rounded-2xl animate-ping opacity-20"></div>
                <div class="relative bg-indigo-600 rounded-2xl w-20 h-20 flex items-center justify-center text-white">
                    <svg class="w-10 h-10 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            </div>
            <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight">Analizando la dolencia...</h3>
            <p class="text-slate-500 max-w-sm mx-auto leading-relaxed">
                Nuestra IA está diseñando la arquitectura, definiendo las funcionalidades clave y trazando el roadmap de tu MVP. Esto suele tardar unos 30-60 segundos.
            </p>
            <div class="mt-10 flex justify-center gap-1.5" wire:poll.5s>
                <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0s"></div>
                <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0.1s"></div>
                <div class="w-2 h-2 rounded-full bg-indigo-600 animate-bounce" style="animation-delay: 0.2s"></div>
            </div>
        </div>
    @endif
</div>

@script
<script>
    document.addEventListener('livewire:navigated', () => {
        if (typeof mermaid !== 'undefined') {
            mermaid.init(undefined, document.querySelectorAll('.mermaid'));
        }
    });
</script>
@endscript
