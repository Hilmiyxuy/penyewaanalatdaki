<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Katalog Alat Pendakian - {{ config('app.name', 'Sagara Outdoor') }}</title>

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
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">

    <!-- Top Navigation Header -->
    <header class="border-b border-slate-800/80 bg-slate-900/70 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <a href="{{ url('/') }}" class="flex items-center space-x-3">
                    <x-application-logo class="h-10 w-auto drop-shadow-sm" />
                    <div class="flex flex-col">
                        <span class="text-base font-extrabold tracking-tight text-white leading-tight">SAGARA OUTDOOR</span>
                        <span class="text-[10px] uppercase tracking-widest text-emerald-400 font-semibold">Rental & Inventaris Pendakian</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center space-x-2 sm:space-x-3">
                <a href="{{ route('shop.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-amber-300 bg-amber-950/40 border border-amber-500/30 hover:bg-amber-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Barang Dijual ({{ $saleItemsCount ?? 0 }})
                </a>

                <a href="{{ route('catalog.availability') }}"
                   class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-emerald-300 bg-emerald-950/40 border border-emerald-500/30 hover:bg-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Cek Ketersediaan per Tanggal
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
                        <a href="{{ route('my.bookings.index') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                            Riwayat Booking Saya
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                            Dasbor Operasional
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
        @if(session('cart_success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span class="text-xs sm:text-sm font-semibold text-emerald-200">{{ session('cart_success') }}</span>
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow transition whitespace-nowrap">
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
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 mb-4">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse mr-2"></span>
                Katalog Alat Pendakian Siap Pakai
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
                Pilih Perlengkapan Petualangan Terbaikmu
            </h1>
            <p class="mt-3 text-sm sm:text-base text-slate-400 max-w-2xl mx-auto">
                Alat pendakian gunung berkualitas, higienis, dan terawat dengan standar keamanan tinggi. Bebas double-booking berkat sistem verifikasi stok otomatis.
            </p>

            <!-- Switcher Tab: Sewa vs Barang Dijual -->
            <div class="mt-6 inline-flex p-1.5 rounded-2xl bg-slate-900 border border-slate-800 shadow-lg">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold bg-emerald-600 text-white shadow-md shadow-emerald-950/40 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Alat Sewa ({{ $categories->sum('items_count') }})
                </a>
                <a href="{{ route('shop.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-slate-300 hover:text-amber-300 hover:bg-slate-800 transition">
                    <svg class="w-4 h-4 mr-2 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Barang Dijual / Beli Putus ({{ $saleItemsCount ?? 0 }})
                </a>
            </div>
        </div>

        <!-- Sagara Outdoor Official Price List Banner & Syarat Ketentuan -->
        <div class="mb-8 rounded-2xl bg-gradient-to-r from-amber-950/40 via-slate-900 to-slate-900 border border-amber-600/30 p-5 sm:p-6 shadow-xl relative overflow-hidden">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/40">
                            Price List 2026
                        </span>
                        <span class="text-xs text-slate-400">Tarif Resmi Sagara Outdoor / Hari</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-white tracking-wide">
                        SAGARA OUTDOOR 2026
                    </h2>
                    <p class="text-xs text-slate-300 flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Jl. Raya Trunojoyo Telang, Depan Greja Telang Kamal
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full lg:w-auto text-xs">
                    <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-3">
                        <span class="text-[10px] font-bold uppercase text-amber-400 block mb-1">Syarat &amp; Ketentuan</span>
                        <ul class="text-[11px] text-slate-300 space-y-1 list-disc list-inside">
                            <li>Meninggalkan kartu identitas diri</li>
                            <li>Keterlambatan: denda +20% / hari</li>
                            <li>Barang hilang tanggung jawab penyewa</li>
                        </ul>
                    </div>

                    <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-3 flex flex-col justify-between space-y-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-emerald-400 block mb-1">Kontak Resmi</span>
                            <div class="text-[11px] text-slate-300 space-y-1">
                                <a href="https://wa.me/6283124956150" target="_blank" class="flex items-center text-emerald-400 hover:underline font-mono">
                                    WA: 0831-2495-6150
                                </a>
                                <p class="text-slate-400">TikTok: <span class="text-white font-medium">@sagara.outdoor</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="mb-8 bg-slate-900/80 border border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xl">
            <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-col md:flex-row gap-4">
                <!-- Search Input -->
                <div class="flex-1 relative">
                    <svg class="w-4 h-4 absolute left-3.5 top-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari Carrier 50/55L, Tenda K2, Hydropack, Kompor Portable, Matras..."
                           class="w-full pl-10 pr-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <!-- Category Dropdown -->
                <div class="w-full md:w-56">
                    <select name="category"
                            onchange="this.form.submit()"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Semua Kategori ({{ $categories->sum('items_count') }})</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->items_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort Dropdown -->
                <div class="w-full md:w-48">
                    <select name="sort"
                            onchange="this.form.submit()"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="default" {{ $sortBy === 'default' ? 'selected' : '' }}>Urutan Bawaan</option>
                        <option value="price_asc" {{ $sortBy === 'price_asc' ? 'selected' : '' }}>Tarif Terendah</option>
                        <option value="price_desc" {{ $sortBy === 'price_desc' ? 'selected' : '' }}>Tarif Tertinggi</option>
                        <option value="name_asc" {{ $sortBy === 'name_asc' ? 'selected' : '' }}>Nama A - Z</option>
                    </select>
                </div>

                <div class="flex items-center space-x-2">
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-lg shadow-emerald-900/20 whitespace-nowrap">
                        Cari Alat
                    </button>
                    @if($search || $categoryId || $sortBy !== 'default')
                        <a href="{{ route('catalog.index') }}"
                           class="px-3.5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white text-xs transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Category Pills Quick Filter -->
            <div class="flex items-center space-x-2 overflow-x-auto pt-4 mt-3 border-t border-slate-800/80 custom-scrollbar text-xs">
                <span class="text-slate-500 shrink-0 font-medium mr-1">Kategori:</span>
                <a href="{{ route('catalog.index', array_merge(request()->except('category', 'page'), ['category' => ''])) }}"
                   class="px-3 py-1.5 rounded-lg whitespace-nowrap transition {{ empty($categoryId) ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-bold' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('catalog.index', array_merge(request()->except('category', 'page'), ['category' => $cat->id])) }}"
                       class="px-3 py-1.5 rounded-lg whitespace-nowrap transition {{ (string)$categoryId === (string)$cat->id ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-bold' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Catalog Grid -->
        @if($items->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($items as $item)
                    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden hover:border-slate-700 transition flex flex-col shadow-xl group">
                        <!-- Image / Icon Header -->
                        <div class="h-44 bg-slate-950 relative overflow-hidden flex items-center justify-center p-4 border-b border-slate-800/80">
                            @if($item->photo_url)
                                <img src="{{ $item->photo_url }}"
                                     alt="{{ $item->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </div>
                            @endif

                            <!-- Category Badge -->
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-900/90 text-slate-300 border border-slate-700/70 backdrop-blur-sm">
                                {{ $item->category?->name ?? 'Outdoor' }}
                            </span>

                            <!-- Code Badge -->
                            <span class="absolute top-3 right-3 px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-slate-950/80 text-emerald-400 border border-emerald-500/30">
                                {{ $item->code }}
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-white text-base leading-snug group-hover:text-emerald-400 transition">
                                    {{ $item->name }}
                                </h3>

                                @if($item->size)
                                    <div class="mt-1.5">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                            Ukuran: {{ $item->size }}
                                        </span>
                                    </div>
                                @endif

                                <p class="text-xs text-slate-400 mt-2 line-clamp-2 leading-relaxed">
                                    {{ $item->description ?: 'Perlengkapan pendakian gunung berkualitas tinggi dan siap digunakan untuk ekspedisi luar ruangan.' }}
                                </p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-800/80">
                                <div class="flex items-baseline justify-between mb-3">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Tarif Sewa</span>
                                        <div class="text-lg font-extrabold text-emerald-400">
                                            Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                                            <span class="text-xs font-normal text-slate-400">/ hari</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Stok Tersedia</span>
                                        <div class="text-xs font-bold {{ $item->available_stock > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                            @if($item->available_stock > 0)
                                                {{ $item->available_stock }} unit
                                            @else
                                                Habis
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($item->available_stock > 0)
                                    <form method="POST" action="{{ route('cart.add') }}" class="space-y-2">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                        <input type="hidden" name="quantity" value="1">

                                        @if(count($item->available_sizes) > 0)
                                            <select name="selected_size"
                                                    required
                                                    class="w-full px-3 py-1.5 rounded-xl text-xs font-semibold bg-slate-950 border border-indigo-500/50 text-white focus:border-indigo-500">
                                                @foreach($item->available_sizes as $sz)
                                                    <option value="{{ $sz }}">Pilih Ukuran: {{ $sz }}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                        <div class="grid grid-cols-2 gap-2">
                                            <a href="{{ route('catalog.availability', [
                                                   'search' => $item->code,
                                                   'start_date' => now()->format('Y-m-d'),
                                                   'end_date' => now()->addDays(2)->format('Y-m-d'),
                                               ]) }}"
                                               class="px-3 py-2 rounded-xl text-center text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                                                Cek Jadwal
                                            </a>

                                            <button type="submit"
                                                    class="px-3 py-2 rounded-xl text-center text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 shadow-md shadow-emerald-950/40 transition">
                                                + Keranjang
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="{{ route('catalog.availability', [
                                               'search' => $item->code,
                                               'start_date' => now()->format('Y-m-d'),
                                               'end_date' => now()->addDays(2)->format('Y-m-d'),
                                           ]) }}"
                                           class="px-3 py-2 rounded-xl text-center text-xs font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                                            Cek Jadwal
                                        </a>
                                        <button disabled
                                                class="px-3 py-2 rounded-xl text-center text-xs font-bold text-slate-500 bg-slate-800/80 cursor-not-allowed border border-slate-700/50">
                                            Habis
                                        </button>
                                    </div>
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
            <!-- Empty State -->
            <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-12 text-center max-w-md mx-auto">
                <div class="w-12 h-12 rounded-2xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="text-base font-bold text-white">Tidak ada alat yang cocok</h4>
                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian yang lain atau reset filter kategori.</p>
                <div class="mt-4">
                    <a href="{{ route('catalog.index') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 border border-slate-700 transition">
                        Reset Semua Filter
                    </a>
                </div>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="py-6 px-6 border-t border-slate-800 text-center text-xs text-slate-400 bg-slate-900/40 mt-12">
        <p class="font-bold text-slate-300">SAGARA OUTDOOR 2026 &bull; Rental &amp; Inventaris Alat Pendakian</p>
        <p class="text-[11px] text-slate-400 mt-1">
            Jl. Raya Trunojoyo Telang, Depan Greja Telang Kamal &bull; 
            WhatsApp: <a href="https://wa.me/6283124956150" target="_blank" class="text-emerald-400 hover:underline font-mono">0831-2495-6150</a> &bull; 
            TikTok: <span class="text-emerald-400">@sagara.outdoor</span>
        </p>
    </footer>

</body>
</html>
