<x-app>
    <x-slot name="title">Finalizar Compra</x-slot>

    <div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-slate-200">
            <div class="bg-slate-900 px-8 py-10 text-white">
                <h2 class="text-3xl font-extrabold tracking-tight">Finalizar tu suscripción</h2>
                <p class="mt-2 text-slate-400">Estás a un paso de desbloquear todo el potencial de GAPO.</p>
            </div>
            
            <div class="p-8">
                <div class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl border border-slate-100 mb-8">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Plan {{ $planData['name'] }}</h3>
                        <p class="text-sm text-slate-500">Suscripción mensual</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-black text-slate-900">{{ $planData['price'] }}</span>
                        <span class="text-sm text-slate-500 block">/mes</span>
                    </div>
                </div>

                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan" value="{{ $plan }}">
                    
                    <div class="space-y-6">
                        <div class="p-4 bg-blue-50 text-blue-800 rounded-xl text-sm border border-blue-100 flex gap-3">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p>En este prototipo, el proceso de pago está simulado. Al hacer clic en el botón, se te redirigirá a la creación de tu cuenta con el plan seleccionado.</p>
                        </div>

                        <button type="submit" class="w-full py-4 px-6 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-200 transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2">
                            <span>Confirmar y Pagar</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                        
                        <a href="{{ route('pricing') }}" class="block text-center text-sm font-medium text-slate-500 hover:text-slate-700">
                            Cambiar plan
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app>
