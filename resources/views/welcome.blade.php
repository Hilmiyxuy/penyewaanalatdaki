<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
        <title>{{ config('app.name', 'Sagara Outdoor') }} - Rental & Inventaris Alat Pendakian</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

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
    <body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-emerald-500 selection:text-white">
        <!-- Top Navbar -->
        <header class="border-b border-slate-800/80 bg-slate-900/50 backdrop-blur-md sticky top-0 z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <x-application-logo class="h-10 w-auto drop-shadow-sm" />
                    <div class="flex flex-col">
                        <span class="text-base font-extrabold tracking-tight text-white leading-tight">SAGARA OUTDOOR</span>
                        <span class="text-[10px] uppercase tracking-widest text-emerald-400 font-semibold">Sistem Manajemen Rental &amp; Portal</span>
                    </div>
                </div>

                <div class="flex items-center space-x-2 sm:space-x-3">
                    <a href="{{ route('catalog.index') }}"
                       class="text-xs font-semibold text-slate-300 hover:text-white px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                        Alat Sewa
                    </a>
                    <a href="{{ route('shop.index') }}"
                       class="text-xs font-semibold text-amber-300 hover:text-amber-200 px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                        Barang Dijual
                    </a>
                    @php $cartCount = \App\Support\Cart::count(); @endphp
                    <a href="{{ route('cart.index') }}"
                       class="inline-flex items-center text-xs font-bold text-indigo-300 hover:text-white px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                        Keranjang
                        @if($cartCount > 0)
                            <span class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] bg-indigo-600 text-white">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('catalog.availability') }}"
                       class="hidden sm:inline-block text-xs font-semibold text-slate-300 hover:text-white px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                        Cek Jadwal
                    </a>

                    <!-- Theme Toggle -->
                    <x-theme-toggle variant="button" />

                    @auth
                        @if(Auth::user()->isCustomer())
                            <a href="{{ route('my.bookings.index') }}"
                               class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                                Booking Saya
                            </a>
                        @else
                            <a href="{{ url('/dashboard') }}"
                               class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                                Buka Dasbor
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                            Masuk ke Sistem
                            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="flex-1 flex items-center justify-center py-16 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
            <!-- Glow background -->
            <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[700px] h-[700px] bg-emerald-600/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-5xl mx-auto text-center relative z-10">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse mr-2"></span>
                    Sistem Manajemen Rental &amp; Portal Mandiri Siap Digunakan
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight">
                    Sistem Informasi Manajemen Penyewaan &amp; Inventaris Alat Pendakian Gunung
                </h1>

                <p class="mt-6 text-base sm:text-lg text-slate-300 max-w-3xl mx-auto leading-relaxed">
                    Platform komprehensif untuk mendigitalkan pencatatan inventaris alat pendakian, booking rental bebas double-booking, alur serah terima &amp; pengembalian barang, kalkulasi denda otomatis, laporan keuangan, analisis data bisnis, hingga portal pemesanan mandiri pelanggan &amp; notifikasi WhatsApp.
                </p>

                <!-- Action Buttons -->
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('catalog.index') }}"
                       class="px-6 py-3.5 rounded-xl font-bold text-sm text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-xl shadow-emerald-900/40 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        Katalog Alat Sewa
                    </a>

                    <a href="{{ route('shop.index') }}"
                       class="px-6 py-3.5 rounded-xl font-bold text-sm text-white bg-amber-600 hover:bg-amber-500 transition shadow-xl shadow-amber-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Barang Dijual (Beli Putus)
                    </a>

                    <a href="{{ route('catalog.availability') }}"
                       class="px-6 py-3.5 rounded-xl font-semibold text-sm text-slate-200 bg-slate-900 hover:bg-slate-800 border border-slate-700 transition flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Cek Ketersediaan Tanggal
                    </a>

                    <a href="{{ route('login') }}"
                       class="px-6 py-3.5 rounded-xl font-semibold text-sm text-slate-200 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Masuk ke Sistem
                    </a>
                </div>

                <!-- Feature Grid Preview (6 Pillars) -->
                <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-left">
                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-slate-700 transition">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-bold mb-3">01</div>
                        <h3 class="text-sm font-bold text-white">Inventaris Terkendali</h3>
                        <p class="text-xs text-slate-400 mt-1">Pelacakan stok fisik, sedang disewa, rusak ringan/berat, hingga afkir dengan jejak audit log.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-slate-700 transition">
                        <div class="w-8 h-8 rounded-lg bg-teal-500/10 text-teal-400 flex items-center justify-center font-bold mb-3">02</div>
                        <h3 class="text-sm font-bold text-white">Bebas Double-Booking</h3>
                        <p class="text-xs text-slate-400 mt-1">AvailabilityService otomatis memeriksa irisan tanggal sewa untuk menjamin ketersediaan barang.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-slate-700 transition">
                        <div class="w-8 h-8 rounded-lg bg-cyan-500/10 text-cyan-400 flex items-center justify-center font-bold mb-3">03</div>
                        <h3 class="text-sm font-bold text-white">Siklus Sewa &amp; Nota PDF</h3>
                        <p class="text-xs text-slate-400 mt-1">Alur status serah terima, pengembalian, kalkulasi denda telat/rusak, dan cetak faktur PDF resmi.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-slate-700 transition">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center font-bold mb-3">04</div>
                        <h3 class="text-sm font-bold text-white">Laporan Keuangan &amp; Analisis</h3>
                        <p class="text-xs text-slate-400 mt-1">Export Excel/PDF keuangan, visualisasi Chart.js omzet bulanan, dan panel wawasan bisnis cerdas.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-slate-700 transition">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold mb-3">05</div>
                        <h3 class="text-sm font-bold text-white">Portal Booking Mandiri</h3>
                        <p class="text-xs text-slate-400 mt-1">Katalog publik dan form pemesanan mandiri bagi pendaki dengan estimasi biaya dan riwayat sewa.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 hover:border-slate-700 transition">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold mb-3">06</div>
                        <h3 class="text-sm font-bold text-white">Pengingat WhatsApp (wa.me)</h3>
                        <p class="text-xs text-slate-400 mt-1">Notifikasi konfirmasi booking, jadwal pengambilan, batas pengembalian, dan nota instan via link WA.</p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-800/80 py-6 text-center text-xs text-slate-500">
            &copy; 2026 Sagara Outdoor Rental &bull; Jl. Raya Trunojoyo Telang, Depan Greja Telang Kamal &bull; WA: <a href="https://wa.me/6283124956150" target="_blank" class="text-emerald-400 hover:underline">0831-2495-6150</a> &bull; TikTok: <span class="text-emerald-400">@sagara.outdoor</span>
        </footer>
    </body>
</html>
