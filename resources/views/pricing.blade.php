<x-app>
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Elige tu plan</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Desbloquea todo el potencial de GAPO con una suscripción que se adapta a tus necesidades.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
        <!-- Pro Plan -->
        <div class="bg-white rounded-2xl shadow-lg border-2 border-indigo-600 p-8 relative">
            <div class="absolute top-0 right-0 bg-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg rounded-tr-lg">
                POPULAR
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Pro</h3>
            <p class="text-gray-500 mb-6">Para emprendedores</p>
            <div class="mb-6">
                <span class="text-4xl font-bold text-gray-900">$49,99</span>
                <span class="text-gray-500">/mes</span>
            </div>
            <ul class="space-y-4 mb-8">
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600">Feed público de dolencias</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600"><strong>3</strong> reservas activas</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600"><strong>5</strong> planes MVP/mes</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600">Ver puntuación de viabilidad</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600">Experiencia sin anuncios</span>
                </li>
            </ul>
            <a href="{{ route('checkout', ['plan' => 'pro']) }}" class="block w-full py-4 text-center bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-200">
                Seleccionar Pro
            </a>
        </div>

        <!-- Enterprise Plan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Business</h3>
            <p class="text-gray-500 mb-6">Para equipos</p>
            <div class="mb-6">
                <span class="text-4xl font-bold text-gray-900">$100</span>
                <span class="text-gray-500">/mes</span>
            </div>
            <ul class="space-y-4 mb-8">
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600">Todo del plan Pro</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600"><strong>10</strong> reservas activas</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600"><strong>20</strong> planes MVP/mes</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600">Acceso prioritario</span>
                </li>
                <li class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-gray-600">Soporte prioritario</span>
                </li>
            </ul>
            <a href="{{ route('checkout', ['plan' => 'business']) }}" class="block w-full py-4 text-center border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-colors">
                Seleccionar Business
            </a>
        </div>
    </div>
</x-app>
