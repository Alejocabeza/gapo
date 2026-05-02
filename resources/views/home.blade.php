<x-app>
    <div class="relative overflow-hidden mb-12 rounded-3xl bg-slate-900 border border-slate-800 isolate">
        <!-- Background decorative elements -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-indigo-500/20 blur-3xl rounded-full pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-500/20 blur-3xl rounded-full pointer-events-none"></div>
        
        <div class="relative z-10 px-8 py-16 md:py-20 md:px-12 max-w-3xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/10 text-indigo-300 border border-indigo-500/20 mb-6">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Radar en tiempo real
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 tracking-tight leading-tight">
                Convierte <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">frustraciones</span> en tu próximo negocio
            </h1>
            <p class="text-lg text-slate-300 mb-8 leading-relaxed max-w-2xl">
                Escaneamos millones de conversaciones en redes sociales para encontrar problemas reales que la gente está desesperada por resolver.
            </p>
            @guest
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('pricing') }}" class="px-6 py-3 bg-white text-slate-900 font-semibold rounded-xl hover:bg-slate-50 transition-colors shadow-lg shadow-white/10">
                    Comenzar
                </a>
                <a href="#feed" class="px-6 py-3 bg-slate-800 text-white font-medium rounded-xl hover:bg-slate-700 transition-colors border border-slate-700">
                    Explorar ideas
                </a>
            </div>
            @endguest
        </div>
    </div>

    <div id="feed">
        <livewire:pain-point-feed />
    </div>
</x-app>