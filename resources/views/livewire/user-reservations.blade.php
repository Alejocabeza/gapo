<div>
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Mis Reservas</h1>
        <p class="text-gray-600">
            Aquí están todas las oportunidades que has reservado. Genera planes MVP para cada una.
        </p>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8">
            <button
                wire:click="$set('activeTab', 'reservations')"
                class="border-indigo-500 text-indigo-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
            >
                Reservas ({{ count($reservations) }})
            </button>
            <button
                wire:click="$set('activeTab', 'plans')"
                class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm"
            >
                Planes MVP ({{ count($mvpPlans) }})
            </button>
        </nav>
    </div>

    <!-- Reservations Tab -->
    <div class="space-y-6">
        @if(count($reservations) > 0)
            @foreach($reservations as $painPoint)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700">
                                Reservada
                            </span>
                            <span class="ml-2 text-xs text-gray-500">
                                {{ $painPoint->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <span class="text-xs text-gray-500">
                            {{ ucfirst($painPoint->source) }}
                        </span>
                    </div>

                    <p class="text-gray-700 mb-4">
                        {{ $painPoint->raw_text }}
                    </p>

                    <!-- MVP Plans for this pain point -->
                    @if($painPoint->mvpPlans->count() > 0)
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <h4 class="font-medium text-gray-900 mb-3">Planes MVP Generados</h4>
                            <div class="space-y-3">
                                @foreach($painPoint->mvpPlans as $plan)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $this->getStatusColor($plan->status) }}">
                                                {{ $this->getStatusLabel($plan->status) }}
                                            </span>
                                            <span class="text-sm text-gray-600">
                                                {{ $plan->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        @if($plan->status === 'completed')
                                            <a href="{{ route('mvp-plan.view', $plan->id) }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                                                Ver Plan →
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <button 
                            wire:click="generateMvp({{ $painPoint->id }})"
                            class="mt-4 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors"
                        >
                            Generar Plan MVP
                        </button>
                    @endif
                </div>
            @endforeach
        @else
            <div class="bg-gray-50 rounded-xl border border-gray-200 p-8 text-center">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No tienes reservas</h3>
                <p class="text-gray-500 mb-4">Explora el feed y reserva oportunidades para crear tus MVPs.</p>
                <a href="{{ route('home') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                    Explorar Feed
                </a>
            </div>
        @endif
    </div>
</div>