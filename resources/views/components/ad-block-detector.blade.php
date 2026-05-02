@feature('is-subscriber')
@else
<div x-data="{ 
    adBlockDetected: false,
    checkAdBlock() {
        const testAd = document.createElement('div');
        testAd.innerHTML = '&nbsp;';
        testAd.className = 'adsbygoogle ad-placement pub_300x250 pub_300x250m pub_728x90 text-ad textAd text_ad text_ads text-ads ad-wrapper';
        testAd.style.position = 'absolute';
        testAd.style.left = '-9999px';
        testAd.style.top = '-9999px';
        document.body.appendChild(testAd);
        
        window.setTimeout(() => {
            if (testAd.offsetHeight === 0 || testAd.clientHeight === 0 || window.getComputedStyle(testAd).display === 'none') {
                this.adBlockDetected = true;
            }
            document.body.removeChild(testAd);
        }, 100);
    }
}" x-init="checkAdBlock()">
    <template x-if="adBlockDetected">
        <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[100] w-[95%] max-w-2xl">
            <div class="bg-slate-900 text-white p-6 rounded-3xl shadow-2xl border border-slate-700 flex flex-col md:flex-row items-center gap-6 animate-in fade-in slide-in-from-bottom-10 duration-700">
                <div class="w-16 h-16 bg-rose-500/20 rounded-2xl flex items-center justify-center text-rose-500 shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="text-center md:text-left">
                    <h3 class="font-bold text-lg mb-1">Detectamos un bloqueador de anuncios</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        GAPO se mantiene gratuito gracias a la publicidad. Por favor, considera desactivar tu bloqueador o actualiza a <span class="text-amber-400 font-bold">Pro</span> para una experiencia libre de anuncios.
                    </p>
                </div>
                <div class="flex gap-3 shrink-0">
                    <a href="{{ route('pricing') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl transition-all">
                        Ver Pro
                    </a>
                    <button @click="adBlockDetected = false" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-bold rounded-xl transition-all">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
@endfeature
