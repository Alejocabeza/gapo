<div>
    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-3 tracking-tight">Dashboard</h1>
        <p class="text-lg text-slate-600 max-w-2xl">
            @if($user->is_subscribed)
                Bienvenido de nuevo, <span class="font-medium text-slate-800">{{ $user->name }}</span>. Aquí tienes un resumen de tus oportunidades reservadas.
            @else
                ¡Actualiza tu plan para desbloquear todas las funcionalidades y llevar tus ideas al siguiente nivel!
            @endif
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <!-- Active Reservations -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/70 p-6 relative overflow-hidden group hover:border-indigo-200 transition-colors">
            <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>
            <div class="flex flex-col justify-between h-full relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-100/80 rounded-xl flex items-center justify-center text-indigo-600 shadow-sm border border-indigo-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">Límite: {{ $reservationLimit }}</span>
                </div>
                <div>
                    <p class="text-4xl font-black text-slate-900 mb-1 tracking-tight">{{ count($activeReservations) }}<span class="text-2xl text-slate-400 font-medium">/{{ $reservationLimit }}</span></p>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Reservas Activas</p>
                </div>
            </div>
        </div>

        <!-- Monthly MVP Quota -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/70 p-6 relative overflow-hidden group hover:border-emerald-200 transition-colors">
            <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>
            <div class="flex flex-col justify-between h-full relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-100/80 rounded-xl flex items-center justify-center text-emerald-600 shadow-sm border border-emerald-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-4xl font-black text-slate-900 mb-1 tracking-tight">{{ $currentMonthMvpCount }}<span class="text-2xl text-slate-400 font-medium">/{{ $monthlyMvpLimit }}</span></p>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Planes MVP (Mes)</p>
                </div>
                <!-- Progress Bar -->
                <div class="mt-4 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-emerald-500 h-1.5 rounded-full transition-all duration-500 ease-out" style="width: {{ $this->getQuotaPercentage() }}%"></div>
                </div>
            </div>
        </div>

        <!-- Subscription Status -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/70 p-6 relative overflow-hidden group hover:border-blue-200 transition-colors">
            <div class="absolute right-0 top-0 w-24 h-24 bg-{{ $user->is_subscribed ? 'blue' : 'slate' }}-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>
            <div class="flex flex-col justify-between h-full relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-{{ $user->is_subscribed ? 'blue' : 'slate' }}-100/80 rounded-xl flex items-center justify-center text-{{ $user->is_subscribed ? 'blue' : 'slate' }}-600 shadow-sm border border-{{ $user->is_subscribed ? 'blue' : 'slate' }}-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-3xl font-black mb-1 tracking-tight">
                        @if($user->is_subscribed && $subscription)
                            <span class="text-blue-600">Activa</span>
                        @else
                            <span class="text-slate-400">Inactiva</span>
                        @endif
                    </p>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Suscripción</p>
                </div>
            </div>
        </div>

        <!-- Total Plans Generated -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/70 p-6 relative overflow-hidden group hover:border-purple-200 transition-colors">
            <div class="absolute right-0 top-0 w-24 h-24 bg-purple-50 rounded-bl-full -mr-4 -mt-4 opacity-50 transition-transform group-hover:scale-110"></div>
            <div class="flex flex-col justify-between h-full relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-purple-100/80 rounded-xl flex items-center justify-center text-purple-600 shadow-sm border border-purple-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-4xl font-black text-slate-900 mb-1 tracking-tight">{{ count($mvpPlans) }}</p>
                    <p class="text-sm font-medium text-slate-500 uppercase tracking-wide">Total Planes</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Reservations Section -->
    <div class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Tus Reservas Activas</h2>
            <a href="{{ route('reservations') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold inline-flex items-center gap-1 group">
                Ver todas 
                <svg class="w-4 h-4 transform transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if(count($activeReservations) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($activeReservations as $painPoint)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/70 p-6 flex flex-col hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-4 gap-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Activa
                            </span>
                            <span class="text-xs font-medium text-slate-400">{{ $painPoint->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-700 text-base leading-relaxed mb-6 flex-grow line-clamp-4">
                            {{ $painPoint->raw_text }}
                        </p>
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            @if($painPoint->mvpPlans->count() > 0)
                                <div class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500">
                                    <svg class="w-4 h-4 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                    {{ $painPoint->mvpPlans->count() }} plan(es)
                                </div>
                                <a href="{{ route('mvp-plan.view', $painPoint->mvpPlans->first()->id) }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold">Ver plan</a>
                            @else
                                <button 
                                    wire:click="generateMvpPlan({{ $painPoint->id }})"
                                    @if(!$this->canGenerateMvp()) disabled @endif
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-slate-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
                                >
                                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    Generar MVP con IA
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200/60 p-12 text-center shadow-sm">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-50 mb-6 border border-slate-100">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Aún no tienes reservas</h3>
                <p class="text-slate-500 mb-8 max-w-md mx-auto">Explora el feed de oportunidades, encuentra los problemas más relevantes y resérvalos para crear tus próximos MVPs.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-all hover:shadow-lg hover:shadow-indigo-500/20 active:scale-95">
                    Explorar el Feed
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        @endif
    </div>

    <!-- Upgrade CTA (for non-subscribers) -->
    @if(!$user->is_subscribed)
        <div class="relative overflow-hidden bg-slate-900 rounded-3xl p-8 md:p-12 shadow-xl shadow-indigo-900/10 border border-slate-800">
            <!-- Decorative background elements -->
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left max-w-2xl">
                    <span class="inline-block px-3 py-1 mb-4 text-xs font-bold tracking-wider text-indigo-300 uppercase bg-indigo-500/10 border border-indigo-500/20 rounded-full">
                        Actualiza a Pro
                    </span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4 tracking-tight">Desbloquea todo el potencial de la IA</h2>
                    <p class="text-lg text-slate-300 mb-8 leading-relaxed">
                        Con GAPO Pro puedes reservar hasta 20 oportunidades mensuales, ver análisis predictivos de viabilidad y generar arquitecturas y planes de MVP completos con IA avanzada.
                    </p>
                    <a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-slate-900 font-bold rounded-xl hover:bg-slate-50 transition-all shadow-lg hover:-translate-y-0.5">
                        Ver planes y precios
                    </a>
                </div>
                <div class="hidden lg:block relative shrink-0">
                    <div class="absolute inset-0 bg-indigo-500/20 blur-2xl rounded-full"></div>
                    <div class="relative w-48 h-48 bg-gradient-to-br from-indigo-500/20 to-purple-500/20 backdrop-blur border border-white/10 rounded-3xl flex items-center justify-center transform rotate-6 hover:rotate-12 transition-transform duration-500 shadow-2xl">
                        <svg class="w-24 h-24 text-white/80 drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>