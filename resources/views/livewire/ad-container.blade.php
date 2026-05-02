<div>
    <div @class([
        'ads-container flex items-center justify-center text-slate-400 text-xs tracking-widest uppercase border border-slate-200 border-dashed rounded-xl bg-slate-200/50 transition-all hover:bg-slate-200',
        'min-h-[90px] w-full max-w-[728px] mx-auto' => in_array($position, ['header', 'footer']),
        'min-h-[600px] w-[160px] fixed top-32 -left-4 hidden 2xl:flex' => $position === 'side-left',
        'min-h-[600px] w-[160px] fixed top-32 -right-4 hidden 2xl:flex' => $position === 'side-right',
        'min-h-[250px] w-full' => $position === 'sidebar',
    ])>
        <div class="flex flex-col items-center gap-2">
            <span class="font-bold opacity-50">Publicidad</span>
            <span class="text-[10px] opacity-30">{{ strtoupper($position) }}</span>
        </div>

        {{-- Google AdSense / Carbon Ads Script Injection --}}
        {{-- 
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="ca-pub-XXXXXXXXXXXXXX"
             data-ad-slot="XXXXXXXXXX"
             data-ad-format="auto"
             data-full-width-responsive="true"></ins>
        <script>
             (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
        --}}
    </div>
</div>
