<!-- Header -->
<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
    <!-- Navigation -->
    <nav class="max-w-screen-xl mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md shadow-indigo-200 group-hover:scale-105 transition-transform">
                    <span class="text-white font-bold text-xl leading-none">G</span>
                </div>
                <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-slate-900 to-slate-700 tracking-tight">GAPO</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors">
                    Feed
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors">
                        Dashboard
                    </a>
                    <a href="{{ route('reservations') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors">
                        Mis Reservas
                    </a>
                    @feature('is-staff')
                        <a href="{{ route('admin.health') }}" class="text-sm font-bold text-rose-500 hover:text-rose-600 transition-colors flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            Staff
                        </a>
                    @endfeature
                @endauth
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-4">
                @auth
                    <div class="flex items-center gap-3">
                        @if(auth()->user()->is_subscribed)
                            <span class="hidden sm:inline-flex items-center gap-1 px-3 py-1 bg-gradient-to-r from-amber-200 to-yellow-400 text-amber-900 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Pro
                            </span>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                        Iniciar Sesión
                    </a>
                    <a href="{{ route('pricing') }}" class="px-5 py-2.5 bg-slate-900 text-white text-sm font-medium rounded-xl hover:bg-slate-800 shadow-sm shadow-slate-300 transition-all hover:-translate-y-0.5">
                        Comenzar
                    </a>
                @endauth

            </div>
        </div>
    </nav>
</header>
