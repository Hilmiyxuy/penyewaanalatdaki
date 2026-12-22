<header class="h-16 bg-slate-900/90 border-b border-slate-800 sticky top-0 z-30 backdrop-blur-md px-4 sm:px-6 lg:px-8 flex items-center justify-between">
    <!-- Left: Mobile Toggle & Page Title / Breadcrumbs -->
    <div class="flex items-center space-x-3">
        <button @click="sidebarOpen = true"
                class="lg:hidden p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <span class="sr-only">Buka menu samping</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div class="flex items-center space-x-2">
            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hidden sm:inline-block">
                Sagara Outdoor
            </span>
            <h1 class="text-base sm:text-lg font-bold text-white tracking-tight">
                {{ $title ?? 'Sistem Informasi Rental Alat Pendakian' }}
            </h1>
        </div>
    </div>

    <!-- Right: Cart, Theme Switcher, Current Date & User Profile Dropdown -->
    <div class="flex items-center space-x-2 sm:space-x-3">
        @php $navCartCount = \App\Support\Cart::count(); @endphp
        <a href="{{ route('cart.index') }}"
           class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold {{ $navCartCount > 0 ? 'bg-indigo-600 text-white hover:bg-indigo-500' : 'bg-slate-800 text-slate-300 hover:bg-slate-700 border border-slate-700' }} transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="hidden sm:inline">Keranjang</span>
            @if($navCartCount > 0)
                <span class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-white text-indigo-700">{{ $navCartCount }}</span>
            @endif
        </a>

        <!-- Theme Toggle Button -->
        <x-theme-toggle variant="button" />

        <!-- Current Date Pill -->
        <div class="hidden md:flex items-center text-xs text-slate-400 bg-slate-800/80 border border-slate-700/60 px-3 py-1.5 rounded-lg">
            <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span>{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</span>
        </div>

        <!-- User Dropdown (Alpine) -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                    @click.away="open = false"
                    class="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-slate-800 transition focus:outline-none">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-white text-xs {{ Auth::user()->role === 'admin' ? 'bg-gradient-to-tr from-emerald-600 to-teal-400' : (Auth::user()->role === 'staff' ? 'bg-gradient-to-tr from-blue-600 to-cyan-400' : 'bg-gradient-to-tr from-purple-600 to-indigo-400') }}">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left">
                    <span class="block text-xs font-semibold text-slate-200">{{ Auth::user()->name }}</span>
                    <span class="block text-[10px] text-slate-400 capitalize">{{ Auth::user()->role === 'admin' ? 'Administrator' : (Auth::user()->role === 'staff' ? 'Staf Konter' : 'Pelanggan') }}</span>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-52 rounded-xl bg-slate-800 border border-slate-700 shadow-xl py-2 z-50 text-slate-200"
                 style="display: none;">
                <div class="px-4 py-2 border-b border-slate-700/60">
                    <p class="text-xs text-slate-400">Masuk sebagai:</p>
                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->email }}</p>
                    <span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold {{ Auth::user()->role === 'admin' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-cyan-500/20 text-cyan-300' }}">
                        {{ Auth::user()->role === 'admin' ? 'Admin / Pemilik' : 'Staf Konter' }}
                    </span>
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="flex items-center px-4 py-2 text-xs hover:bg-slate-700/70 hover:text-white transition">
                    <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profil Saya
                </a>

                <button type="button"
                        @click="window.toggleTheme()"
                        class="w-full flex items-center px-4 py-2 text-xs hover:bg-slate-700/70 hover:text-white transition text-left">
                    <svg class="w-4 h-4 mr-2 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Ganti Mode Gelap / Terang
                </button>

                <div class="border-t border-slate-700/60 my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center px-4 py-2 text-xs text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition text-left">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
