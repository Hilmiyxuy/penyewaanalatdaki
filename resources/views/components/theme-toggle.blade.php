@props([
    'variant' => 'button', // 'button', 'sidebar', 'pill'
    'class' => ''
])

@if($variant === 'sidebar')
    <!-- Sidebar Switch Card Variant -->
    <div x-data="{ isDark: document.documentElement.classList.contains('dark') }"
         @theme-changed.window="isDark = ($event.detail.theme === 'dark')"
         class="p-3 mx-3 my-2 rounded-xl bg-slate-800/80 border border-slate-700/60 flex items-center justify-between transition-colors duration-200 {{ $class }}">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors duration-200"
                 :class="isDark ? 'bg-indigo-500/10 text-indigo-400' : 'bg-amber-500/10 text-amber-500'">
                <!-- Moon icon (Dark) -->
                <svg x-show="isDark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <!-- Sun icon (Light) -->
                <svg x-show="!isDark" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-200" x-text="isDark ? 'Mode Gelap' : 'Mode Terang'"></p>
                <p class="text-[10px] text-slate-400" x-text="isDark ? 'Nuansa malam' : 'Nuansa terang'"></p>
            </div>
        </div>

        <!-- Toggle Switch Pill -->
        <button type="button"
                @click="window.toggleTheme()"
                :aria-label="isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'"
                :title="isDark ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'"
                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 focus:ring-offset-slate-900"
                :class="isDark ? 'bg-slate-700' : 'bg-emerald-600'"
                role="switch"
                :aria-checked="isDark">
            <span class="pointer-events-none relative inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                  :class="isDark ? 'translate-x-5' : 'translate-x-0'">
                <span class="absolute inset-0 flex h-full w-full items-center justify-center transition-opacity"
                      :class="isDark ? 'opacity-0 duration-100 ease-out' : 'opacity-100 duration-200 ease-in'">
                    <svg class="h-3 w-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                    </svg>
                </span>
                <span class="absolute inset-0 flex h-full w-full items-center justify-center transition-opacity"
                      :class="isDark ? 'opacity-100 duration-200 ease-in' : 'opacity-0 duration-100 ease-out'">
                    <svg class="h-3 w-3 text-slate-700" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                    </svg>
                </span>
            </span>
        </button>
    </div>

@elseif($variant === 'pill')
    <!-- Pill with Text Variant -->
    <button type="button"
            x-data="{ isDark: document.documentElement.classList.contains('dark') }"
            @theme-changed.window="isDark = ($event.detail.theme === 'dark')"
            @click="window.toggleTheme()"
            :title="isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
            class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700/60 text-slate-200 transition shadow-sm {{ $class }}">
        <div class="relative w-4 h-4 flex items-center justify-center">
            <!-- Moon icon -->
            <svg x-show="isDark" class="w-4 h-4 text-indigo-400 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
            <!-- Sun icon -->
            <svg x-show="!isDark" style="display: none;" class="w-4 h-4 text-amber-500 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
        <span x-text="isDark ? 'Mode Gelap' : 'Mode Terang'"></span>
    </button>

@else
    <!-- Standard Icon Button Variant (Navbar / Header) -->
    <button type="button"
            x-data="{ isDark: document.documentElement.classList.contains('dark') }"
            @theme-changed.window="isDark = ($event.detail.theme === 'dark')"
            @click="window.toggleTheme()"
            :aria-label="isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
            :title="isDark ? 'Ganti ke Mode Terang (Cahaya)' : 'Ganti ke Mode Gelap (Malam)'"
            class="relative p-2 rounded-xl text-slate-300 hover:text-white bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700/60 transition duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm flex items-center justify-center group {{ $class }}">
        <!-- Dark Mode Indicator (Shows Sun to suggest switching to light) -->
        <span class="sr-only" x-text="isDark ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap'"></span>

        <div class="relative w-5 h-5 flex items-center justify-center">
            <!-- Moon Icon (Active when Dark) -->
            <svg x-show="isDark"
                 class="w-5 h-5 text-indigo-400 group-hover:text-indigo-300 transition-all duration-300 transform group-hover:rotate-12 group-hover:scale-110"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>

            <!-- Sun Icon (Active when Light) -->
            <svg x-show="!isDark"
                 style="display: none;"
                 class="w-5 h-5 text-amber-500 group-hover:text-amber-600 transition-all duration-300 transform group-hover:rotate-45 group-hover:scale-110"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
    </button>
@endif
