<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Barang Dijual (Beli Putus) - {{ config('app.name', 'Sagara Outdoor') }}</title>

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
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col selection:bg-amber-500 selection:text-white">

    <!-- Top Navigation Header -->
    <header class="border-b border-slate-800/80 bg-slate-900/70 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" class="flex items-center space-x-3">
                    <x-application-logo class="h-10 w-auto drop-shadow-sm" />
                    <div class="flex flex-col">
                        <span class="text-base font-extrabold tracking-tight text-white leading-tight">SAGARA OUTDOOR</span>
                        <span class="text-[10px] uppercase tracking-widest text-amber-400 font-semibold">Perlengkapan Dijual &amp; Beli Putus</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center space-x-2 sm:space-x-3">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-emerald-300 bg-emerald-950/40 border border-emerald-500/30 hover:bg-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Katalog Alat Sewa ({{ $rentItemsCount ?? 0 }})
                </a>

                <a href="{{ route('catalog.availability') }}"
                   class="hidden md:inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    Cek Jadwal Sewa
                </a>

                @php $cartCount = \App\Support\Cart::count(); @endphp
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 transition shadow-lg shadow-indigo-900/30">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Keranjang</span>
                    @if($cartCount > 0)
                        <span class="ml-1.5 px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-white text-indigo-700">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- Theme Toggle -->
                <x-theme-toggle variant="button" />

                @auth
                    @if(Auth::user()->isCustomer())
                        <a href="{{ route('my.purchases.index') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-500 transition shadow-lg shadow-amber-900/30">
                            Pembelian Saya
                        </a>
                    @else
                        <a href="{{ route('sales.index') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-500 transition shadow-lg shadow-amber-900/30">
                            Kasir Penjualan
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-500 transition shadow-lg shadow-amber-900/30">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
        @if(session('cart_success'))
            <div class="mb-6 p-4 rounded-2xl bg-amber-500/15 border border-amber-500/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span class="text-xs sm:text-sm font-semibold text-amber-200">{{ session('cart_success') }}</span>
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shadow transition whitespace-nowrap">
                    Lihat Keranjang &amp; Checkout &rarr;
                </a>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-500/15 border border-rose-500/40 text-xs sm:text-sm font-semibold text-rose-300">
                {{ session('error') }}
            </div>
        @endif

        <!-- Hero Section -->
        <div class="mb-10 text-center relative">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20 mb-4">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse mr-2"></span>
                Perlengkapan Habis Pakai &amp; Dijual Lepas
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
                Barang Dijual (Beli Putus)
            </h1>
            <p class="mt-3 text-sm sm:text-base text-slate-400 max-w-2xl mx-auto">
                Perlengkapan pendakian habis pakai dan darurat (Jas Hujan, Hand Warmer, Emergency Blanket, Baterai) untuk dibeli langsung menjadi milik Anda — tidak perlu dikembalikan.
            </p>

            <!-- Switcher Tab: Sewa vs Barang Dijual -->
            <div class="mt-6 inline-flex p-1.5 rounded-2xl bg-slate-900 border border-slate-800 shadow-lg">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-slate-300 hover:text-emerald-300 hover:bg-slate-800 transition">
                    <svg class="w-4 h-4 mr-2 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Alat Sewa ({{ $rentItemsCount ?? 0 }})
                </a>
                <a href="{{ route('shop.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold bg-amber-600 text-white shadow-md shadow-amber-950/40 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Barang Dijual / Beli Putus ({{ $items->total() }})
                </a>
            </div>
        </div>

        <!-- Info Banner -->
        <div class="mb-8 rounded-2xl bg-gradient-to-r from-amber-950/50 via-slate-900 to-slate-900 border border-amber-500/30 p-5 sm:p-6 shadow-xl">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/40">
                        Beli Putus &bull; Tanpa Tarif Harian
                    </span>
                    <h2 class="text-lg sm:text-xl font-black text-white">
                        Perlengkapan Pendakian Sekali Pakai &amp; Darurat
                    </h2>
                    <p class="text-xs text-slate-300">
                        Pembelian dapat dipesan secara online lalu dibayar via <strong>QRIS</strong> atau <strong>Tunai di Basecamp</strong> saat pengambilan.
                    </p>
                </div>

                @auth
                    <a href="{{ Auth::user()->isCustomer() ? route('my.purchases.create') : route('sales.create') }}"
                       class="inline-flex items-center px-5 py-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shadow-lg shadow-amber-950/40 transition shrink-0">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Buat Pesanan Pembelian
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-5 py-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shadow-lg shadow-amber-950/40 transition shrink-0">
                        Masuk untuk Beli Online
                    </a>
                @endauth
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="mb-8 bg-slate-900/80 border border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xl">
            <form method="GET" action="{{ route('shop.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <svg class="w-4 h-4 absolute left-3.5 top-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari Jas Hujan, Hand Warmer, Emergency Blanket, Baterai..."
                           class="w-full pl-10 pr-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div class="w-full md:w-48">
                    <select name="sort"
                            onchange="this.form.submit()"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 focus:ring-amber-500 focus:border-amber-500">
                        <option value="default" {{ $sortBy === 'default' ? 'selected' : '' }}>Urutan Bawaan</option>
                        <option value="price_asc" {{ $sortBy === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ $sortBy === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="name_asc" {{ $sortBy === 'name_asc' ? 'selected' : '' }}>Nama A - Z</option>
                    </select>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold transition shadow-lg shadow-amber-900/20 whitespace-nowrap">
                        Cari Barang
                    </button>
                    @if($search || $categoryId || $sortBy !== 'default')
                        <a href="{{ route('shop.index') }}"
                           class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white text-xs transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Shop Product Grid -->
        @if($items->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($items as $item)
                    @php
                        $readyStock = max(0, (int) $item->total_stock - (int) $item->damaged_stock);
                    @endphp
                    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden hover:border-amber-500/40 transition flex flex-col shadow-xl group">
                        <!-- Image / Header -->
                        <div class="h-44 bg-slate-950 relative overflow-hidden flex items-center justify-center p-4 border-b border-slate-800/80">
                            @if($item->photo_url)
                                <img src="{{ $item->photo_url }}"
                                     alt="{{ $item->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                            @endif

                            <!-- Dijual Badge -->
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-amber-500/90 text-slate-950 shadow">
                                DIJUAL
                            </span>

                            <!-- Code Badge -->
                            <span class="absolute top-3 right-3 px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-slate-950/85 text-amber-400 border border-amber-500/30">
                                {{ $item->code }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider font-semibold text-slate-400">
                                    {{ $item->category?->name ?? 'Perlengkapan' }}
                                </span>

                                <h3 class="font-bold text-white text-base leading-snug mt-0.5 group-hover:text-amber-400 transition">
                                    {{ $item->name }}
                                </h3>

                                @if($item->size)
                                    <div class="mt-1.5">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                            Ukuran: {{ $item->size }}
                                        </span>
                                    </div>
                                @endif

                                <p class="text-xs text-slate-400 mt-2 line-clamp-2 leading-relaxed">
                                    {{ $item->description ?: 'Perlengkapan pendakian sekali pakai / beli putus.' }}
                                </p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-800/80">
                                <div class="flex items-baseline justify-between mb-3">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Harga Jual</span>
                                        <div class="text-lg font-extrabold text-amber-400">
                                            Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                                            <span class="text-xs font-normal text-slate-400">/ pcs</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Stok Ready</span>
                                        <div class="text-xs font-bold {{ $readyStock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                            @if($readyStock > 0)
                                                {{ $readyStock }} pcs
                                            @else
                                                Habis
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($readyStock > 0)
                                    <form method="POST" action="{{ route('cart.add') }}" class="space-y-2">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">

                                        @if(count($item->available_sizes) > 0)
                                            <select name="selected_size"
                                                    required
                                                    class="w-full px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-950 border border-indigo-500/50 text-white focus:border-indigo-500">
                                                @foreach($item->available_sizes as $sz)
                                                    <option value="{{ $sz }}">Pilih Ukuran: {{ $sz }}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                        <div class="flex items-center gap-2">
                                            <input type="number"
                                                   name="quantity"
                                                   value="1"
                                                   min="1"
                                                   max="{{ $readyStock }}"
                                                   class="w-16 px-2 py-2.5 rounded-xl text-center text-xs font-bold bg-slate-950 border border-slate-700 text-white focus:border-amber-500">

                                            <button type="submit"
                                                    class="flex-1 px-3 py-2.5 rounded-xl text-center text-xs font-bold text-white bg-amber-600 hover:bg-amber-500 shadow-md shadow-amber-950/40 transition">
                                                + Keranjang
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <button disabled
                                            class="block w-full px-3 py-2.5 rounded-xl text-center text-xs font-bold text-slate-500 bg-slate-800/80 cursor-not-allowed border border-slate-700/50">
                                        Stok Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $items->links() }}
            </div>
        @else
            <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-12 text-center max-w-md mx-auto">
                <h4 class="text-base font-bold text-white">Tidak ada barang ditemukan</h4>
                <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian Anda.</p>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="py-6 px-6 border-t border-slate-800 text-center text-xs text-slate-400 bg-slate-900/40 mt-12">
        <p class="font-bold text-slate-300">SAGARA OUTDOOR 2026 &bull; Rental &amp; Perlengkapan Pendakian</p>
        <p class="text-[11px] text-slate-400 mt-1">
            Jl. Raya Trunojoyo Telang, Depan Greja Telang Kamal &bull;
            WhatsApp: <a href="https://wa.me/6283124956150" target="_blank" class="text-emerald-400 hover:underline font-mono">0831-2495-6150</a>
        </p>
    </footer>

</body>
</html>
