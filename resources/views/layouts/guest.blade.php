<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sagara Outdoor') }} - Masuk Sistem</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Theme Initialization (Prevent Flash) -->
        <script>
            (function() {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                    document.documentElement.classList.remove('light');
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                }
            })();
        </script>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-slate-900 selection:bg-emerald-500 selection:text-white min-h-screen relative overflow-x-hidden">
        <!-- Subtle background pattern & glow -->
        <div class="fixed inset-0 pointer-events-none opacity-25">
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-emerald-600 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 -right-40 w-96 h-96 bg-teal-500 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 w-96 h-96 bg-indigo-600 rounded-full blur-3xl"></div>
        </div>

        <!-- Top Right Theme Toggle -->
        <div class="absolute top-4 right-4 z-20">
            <x-theme-toggle variant="button" />
        </div>

        <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4 sm:px-6 relative z-10">
            <div class="flex flex-col items-center mb-6 text-center">
                <a href="/" class="flex items-center space-x-3 group">
                    <x-application-logo class="h-16 w-auto drop-shadow-md group-hover:scale-105 transition-transform duration-200" />
                    <div class="text-left">
                        <span class="block text-2xl font-bold tracking-tight text-white">SAGARA OUTDOOR</span>
                        <span class="block text-xs uppercase tracking-widest text-emerald-400 font-semibold">Sistem Manajemen Rental & Inventaris</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md bg-slate-800/90 border border-slate-700/80 backdrop-blur-xl shadow-2xl rounded-2xl p-6 sm:p-8 text-slate-100">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} Sagara Outdoor Rental. Hak cipta dilindungi.
            </div>
        </div>
    </body>
</html>
