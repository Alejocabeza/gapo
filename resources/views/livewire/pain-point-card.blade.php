<div class="group bg-white rounded-3xl p-6 md:p-8 transition-all hover:shadow-xl hover:shadow-indigo-500/5 border border-slate-200/60 relative overflow-hidden">
    <!-- Subtle gradient background that appears on hover -->
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/0 to-purple-50/0 group-hover:from-indigo-50/50 group-hover:to-purple-50/50 transition-colors pointer-events-none"></div>

    <div class="relative z-10">
        <!-- Header -->
        <div class="flex items-start justify-between mb-5 gap-4">
            <!-- Source Badge -->
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold tracking-wide uppercase shadow-sm {{ $this->getSourceColor() }}">
                @switch($this->getSourceIcon())
                    @case('reddit')
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 0 1-2.498.056l-2.597-.547-.8 3.747c1.824.07 3.48.632 4.674 1.488.308-.309.73-.491 1.207-.491.968 0 1.754.786 1.754 1.754 0 .716-.435 1.333-1.01 1.614a3.111 3.111 0 0 1 .042.52c0 2.694-3.13 4.87-7.004 4.87-3.874 0-7.004-2.176-7.004-4.87 0-.183.015-.366.043-.534A1.748 1.748 0 0 1 4.028 12c0-.968.786-1.754 1.754-1.754.463 0 .898.196 1.207.49 1.207-.883 2.878-1.43 4.744-1.487l.885-4.182a.342.342 0 0 1 .14-.197.35.35 0 0 1 .238-.042l2.906.617a1.214 1.214 0 0 1 1.108-.701zM9.25 12C8.561 12 8 12.562 8 13.25c0 .687.561 1.248 1.25 1.248.687 0 1.248-.561 1.248-1.249 0-.688-.561-1.249-1.249-1.249zm5.5 0c-.687 0-1.248.561-1.248 1.25 0 .687.561 1.248 1.249 1.248.688 0 1.249-.561 1.249-1.249 0-.687-.562-1.249-1.25-1.249zm-5.466 3.99a.327.327 0 0 0-.231.094.33.33 0 0 0 0 .463c.842.842 2.484.913 2.961.913.477 0 2.105-.056 2.961-.913a.361.361 0 0 0 .029-.463.33.33 0 0 0-.464 0c-.547.533-1.684.73-2.512.73-.828 0-1.979-.196-2.512-.73a.326.326 0 0 0-.232-.095z"/></svg>
                        @break
                    @case('twitter')
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        @break
                    @case('tiktok')
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.39-.02-8.79.02-12.24z"/></svg>
                        @break
                    @default
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                @endswitch
                {{ ucfirst($painPoint->source) }}
            </span>

            <!-- Viability Score (visible for subscribers) -->
            @if(auth()->check() && auth()->user()->is_subscribed && $painPoint->score_v)
                <button 
                    wire:click="$toggle('showViabilityScore')"
                    class="group/score flex flex-col items-end text-right transition-transform hover:scale-105"
                    title="Ver detalles de viabilidad"
                >
                    <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium mb-1">
                        Viabilidad
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover/score:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="inline-flex items-center justify-center px-3 py-1 rounded-lg text-lg font-black tracking-tight shadow-inner {{ $this->getViabilityColor() }}">
                        {{ number_format($painPoint->score_v, 1) }}
                    </div>
                </button>
            @endif
        </div>

        <!-- Content -->
        <div class="relative">
            <svg class="absolute -top-2 -left-3 w-8 h-8 text-slate-100 -z-10 transform -rotate-12" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
            <p class="text-slate-800 text-lg md:text-xl font-medium leading-relaxed mb-6">
                {{ $painPoint->raw_text }}
            </p>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-between pt-5 border-t border-slate-100">
            <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $painPoint->created_at->diffForHumans() }}
            </div>

            <!-- Reserve Button (only for authenticated subscribers) -->
            @auth
                @if(auth()->user()->is_subscribed && !$painPoint->is_reserved)
                    <button 
                        wire:click="reserve"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all hover:shadow-lg hover:shadow-indigo-500/20 active:scale-95"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Reservar idea
                    </button>
                @elseif($painPoint->is_reserved && $painPoint->user_id === auth()->id())
                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-50 text-emerald-700 text-sm font-semibold rounded-xl ring-1 ring-emerald-500/20">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Reservada por ti
                    </span>
                @endif
            @else
                <a 
                    href="{{ route('login') }}" 
                    class="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 text-slate-700 text-sm font-semibold rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors border border-slate-200"
                >
                    Inicia sesión para reservar
                </a>
            @endauth
        </div>

        <!-- Viability Details (expandable) -->
        @if($showViabilityScore && auth()->check() && auth()->user()->is_subscribed)
            <div class="mt-6 p-5 bg-gradient-to-b from-slate-50 to-slate-100/50 rounded-2xl border border-slate-200/60 shadow-inner">
                <h4 class="font-semibold text-slate-900 mb-4 flex items-center gap-2 text-sm uppercase tracking-wider">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Análisis de Viabilidad
                </h4>
                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-white p-3 rounded-xl border border-slate-100 text-center shadow-sm">
                        <div class="text-2xl font-black text-indigo-600 mb-1">Alta</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Frecuencia</div>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-100 text-center shadow-sm">
                        <div class="text-2xl font-black text-indigo-600 mb-1">Media</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Dificultad</div>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-100 text-center shadow-sm">
                        <div class="text-2xl font-black text-indigo-600 mb-1">{{ $this->getViabilityLabel() }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Sentimiento</div>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mt-4 leading-relaxed bg-indigo-50/50 p-3 rounded-lg border border-indigo-100/50">
                    Esta puntuación representa la viabilidad de esta oportunidad de negocio basada en nuestro algoritmo de IA: <br>
                    <code class="font-mono text-indigo-700 bg-indigo-100 px-1 py-0.5 rounded mt-1 inline-block">V = (F × 0.5) + (D × 0.3) + (S × 0.2)</code>
                </p>
            </div>
        @endif
    </div>
</div>
