<div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
    <!-- Sidebar with Filters and Ads -->
    <aside class="xl:col-span-1 order-2 xl:order-1">
        <div class="sticky top-28 space-y-6">
            <!-- Search -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <h3 class="font-semibold text-slate-900 mb-3 text-sm uppercase tracking-wider">Buscar</h3>
                <div class="relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search"
                        placeholder="Ej. necesito ayuda con..." 
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder:text-slate-400"
                    />
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <!-- Source Filter -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
                <h3 class="font-semibold text-slate-900 mb-3 text-sm uppercase tracking-wider">Fuentes de datos</h3>
                <div class="space-y-1.5">
                    @foreach($this->getSources() as $sourceItem)
                        <button 
                            wire:click="$set('source', '{{ $sourceItem['value'] }}')"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-sm font-medium transition-all {{ $source === $sourceItem['value'] ? 'bg-indigo-50 text-indigo-700 shadow-sm ring-1 ring-indigo-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            {{ $sourceItem['label'] }}
                            @if($source === $sourceItem['value'])
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Sidebar Ad (only for non-subscribers) -->
            @feature('is-subscriber')
            @else
                <div class="mt-6">
                    <livewire:ad-container position="sidebar" />
                </div>
            @endfeature
        </div>
    </aside>

    <!-- Main Feed -->
    <div class="xl:col-span-3 order-1 xl:order-2">
        <!-- Feed Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                    @if($source && is_string($source))
                        Dolencias de {{ ucfirst($source) }}
                    @else
                        Últimas oportunidades descubiertas
                    @endif
                </h2>
                <p class="text-sm text-slate-500 mt-1">Resultados ordenados por viabilidad</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 text-slate-700 rounded-lg text-sm font-medium border border-slate-200">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                {{ number_format($painPoints->total()) }} hallazgos
            </span>
        </div>

        <!-- Pain Points List -->
        <div class="space-y-5">
            @forelse($painPoints as $painPoint)
                <livewire:pain-point-card :key="$painPoint->id" :pain-point="$painPoint" />
            @empty
                <div class="text-center py-16 bg-white rounded-3xl border border-slate-200 border-dashed">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 text-slate-400 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-1">Sin resultados</h3>
                    <p class="text-slate-500 max-w-sm mx-auto">No encontramos problemas que coincidan con tu búsqueda actual. Intenta con otros términos.</p>
                    
                    @if($search || $source)
                        <button wire:click="$set('search', ''); $set('source', '')" class="mt-6 text-indigo-600 font-medium hover:text-indigo-700 transition-colors">
                            Limpiar todos los filtros
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination / Infinite Scroll Trigger -->
        @if($painPoints->hasMorePages())
            <div 
                x-data 
                x-intersect="$wire.loadMore()"
                class="mt-10 text-center py-10"
            >
                <div wire:loading wire:target="loadMore" class="flex flex-col items-center gap-3">
                    <div class="w-10 h-10 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin"></div>
                    <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">Escaneando más oportunidades...</p>
                </div>

                <button 
                    wire:click="loadMore"
                    wire:loading.remove
                    class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-slate-300 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 hover:text-indigo-600 transition-all shadow-sm focus:ring-4 focus:ring-indigo-500/10"
                >
                    Cargar más oportunidades
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>
        @else
            <div class="mt-16 text-center">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-slate-100 text-slate-500 text-xs font-bold uppercase tracking-widest rounded-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Has llegado al final del radar
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Load AdSense script -->
@feature('is-subscriber')
@else
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
@endfeature