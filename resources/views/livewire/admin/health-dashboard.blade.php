<div class="max-w-screen-xl mx-auto py-10 px-4">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Monitor de Salud (Staff)</h1>
            <p class="text-slate-500 font-medium">Supervisión en tiempo real de scrapers, circuit breakers y sistema.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/horizon" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Abrir Laravel Horizon
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        @foreach([
            ['label' => 'Usuarios', 'value' => $stats['total_users'], 'color' => 'blue', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ['label' => 'Suscripciones', 'value' => $stats['active_subscriptions'], 'color' => 'emerald', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            ['label' => 'Créditos IA (Mes)', 'value' => $stats['ai_credits_month'], 'color' => 'purple', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['label' => 'Circuit Breakers', 'value' => $stats['active_circuit_breakers'], 'color' => 'rose', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
        ] as $stat)
            <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 flex items-center gap-5">
                <div class="w-12 h-12 bg-{{ $stat['color'] }}-50 rounded-2xl flex items-center justify-center text-{{ $stat['color'] }}-600 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $stat['label'] }}</div>
                    <div class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($stat['value']) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Scrapers Health -->
        <div class="lg:col-span-2 space-y-10">
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Estado de Scrapers</h2>
                    <span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold uppercase tracking-wider rounded-md animate-pulse">Live</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-white">
                                <th class="px-8 py-4">Plataforma</th>
                                <th class="px-8 py-4">Estado</th>
                                <th class="px-8 py-4">Fallos</th>
                                <th class="px-8 py-4">Última Actividad</th>
                                <th class="px-8 py-4 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($scrapingHealth as $health)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500">
                                                <span class="font-bold text-xs">{{ substr($health->source, 0, 1) }}</span>
                                            </div>
                                            <span class="font-bold text-slate-900">{{ ucfirst($health->source) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        @if($health->isPaused())
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Pausado ({{ $health->getRemainingPauseMinutes() }}m)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Activo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 font-mono text-sm">
                                        <span class="{{ $health->failure_count > 0 ? 'text-rose-600 font-bold' : 'text-slate-400' }}">
                                            {{ $health->failure_count }}/3
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-slate-500">
                                        {{ $health->last_success_at ? $health->last_success_at->diffForHumans() : 'Nunca' }}
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <button 
                                            wire:click="resetHealth({{ $health->id }})"
                                            class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all"
                                            title="Reiniciar salud"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Latest Subscriptions -->
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Últimas Suscripciones</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-white">
                                <th class="px-8 py-4">Usuario</th>
                                <th class="px-8 py-4">Plan</th>
                                <th class="px-8 py-4">Estado</th>
                                <th class="px-8 py-4">Fecha</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($latestSubscriptions as $sub)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-8 py-5">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-slate-900">{{ $sub->user->name }}</span>
                                            <span class="text-xs text-slate-400">{{ $sub->user->email }}</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                                            {{ $sub->plan->name }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5">
                                        <span @class([
                                            'px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-widest',
                                            'bg-emerald-100 text-emerald-700' => $sub->status === 'active',
                                            'bg-amber-100 text-amber-700' => $sub->status === 'pending' || $sub->status === 'past_due',
                                            'bg-rose-100 text-rose-700' => $sub->status === 'cancelled',
                                        ])>
                                            {{ $sub->status }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-slate-500">
                                        {{ $sub->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-10 text-center text-slate-400 italic">No hay suscripciones registradas aún.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Source Configs -->
        <div class="lg:col-span-1">
            <section class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Configuración de Fuentes</h2>
                </div>
                <div class="p-6 space-y-4">
                    @foreach($sourceConfigs as $source)
                        <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 hover:border-slate-200 transition-all">
                            <div>
                                <h4 class="font-bold text-slate-900">{{ ucfirst($source->platform_name) }}</h4>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                                    {{ count($source->search_queries) }} Queries activas
                                </p>
                            </div>
                            <button 
                                wire:click="toggleSource({{ $source->id }})"
                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $source->is_enabled ? 'bg-indigo-600' : 'bg-slate-200' }}"
                            >
                                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $source->is_enabled ? 'translate-x-5' : 'translate-x-0' }}"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
                <div class="p-8 bg-slate-50 border-t border-slate-100">
                    <p class="text-xs text-slate-500 leading-relaxed">
                        <svg class="w-3.5 h-3.5 inline mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Desactivar una fuente pausará inmediatamente todos los jobs de scraping asociados en la próxima ejecución.
                    </p>
                </div>
            </section>
        </div>
    </div>
</div>
