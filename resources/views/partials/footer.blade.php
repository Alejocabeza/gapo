<!-- Footer with Ads -->
<footer class="bg-slate-950 text-slate-400 py-12 mt-auto border-t border-slate-900">
    <!-- Footer Ads Container -->
    @feature('is-subscriber')
    @else
        <div class="max-w-screen-xl mx-auto px-4 mb-12 flex justify-center">
            <livewire:ad-container position="footer" />
        </div>
    @endfeature

    <div class="max-w-screen-xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold">G</span>
                    </div>
                    <span class="text-white font-bold text-lg">GAPO</span>
                </div>
                <p class="text-sm">
                    El radar global que escanea redes sociales para identificar frustraciones reales de usuarios y convertirlas en oportunidades de negocio.
                </p>
            </div>

            <!-- Links -->
            <div>
                <h4 class="text-white font-semibold mb-4">Producto</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Feed</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-white transition-colors">Precios</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Cómo funciona</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">Términos</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Privacidad</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Contacto</a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-8 text-sm text-center">
            <p>&copy; {{ date('Y') }} GAPO. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<!-- Load AdSense script only for non-subscribers -->
@feature('is-subscriber')
@else
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXXXXXXXXXXXX" crossorigin="anonymous"></script>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
@endfeature
