<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GAPO - Marketplace de Oportunidades y Generador de MVPs para Emprendedores">
    <title>{{ config('app.name', 'GAPO') }} - {{ $title ?? 'Radar de Oportunidades' }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Mermaid.js for Architecture Diagrams -->
    <script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>
    <script>
        mermaid.initialize({
            startOnLoad: true,
            theme: 'default',
            securityLevel: 'loose',
        });
    </script>

    <!-- Slot for page-specific scripts -->
    {{ $head ?? '' }}
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">
    <!-- Header -->
    @include('partials.header')

    @feature('is-subscriber')
    @else
        <!-- Side Banners (Non-Subscribers Only) -->
        <livewire:ad-container position="side-left" />
        <livewire:ad-container position="side-right" />

        <div class="w-full bg-slate-100 border-b border-slate-200 py-3 text-center flex justify-center items-center">
            <div class="max-w-screen-xl mx-auto px-4 w-full overflow-hidden flex justify-center">
                <livewire:ad-container position="header" />
            </div>
        </div>
    @endfeature

    <!-- Main Content -->
    <main class="flex-grow w-full max-w-screen-xl mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <x-ad-block-detector />
    <x-toasts />

    <!-- Slot for page-specific scripts -->
    {{ $scripts ?? '' }}
</body>
</html>
