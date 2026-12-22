<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Cek Ketersediaan Alat - {{ config('app.name', 'Sagara Outdoor') }}</title>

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
                    Barang Dijual
                </a>

                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Katalog
                </a>

                @php $cartCount = \App\Support\Cart::count(); @endphp
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-500 transition shadow-lg shadow-indigo-900/30">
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
                            Riwayat Booking
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                            Dasbor Operasional
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-lg shadow-emerald-900/30">
                        Masuk Sistem
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
        <!-- Hero Section -->
        <div class="mb-8 text-center">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 mb-3">
                <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Verifikasi Stok Real-Time Bebas Double-Booking (Aturan 6.2)
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                Cek Ketersediaan Alat per Rentang Tanggal
            </h1>
            <p class="mt-2 text-sm text-slate-400 max-w-xl mx-auto">
                Pilih tanggal mulai dan selesai rencana pendakian Anda untuk melihat sisa unit alat yang siap disewa.
            </p>
        </div>

        <!-- Date Range Filter Box -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-2xl mb-8">
            <form method="GET" action="{{ route('catalog.availability') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <!-- Tanggal Mulai -->
                <div>
                    <label for="start_date" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Tanggal Mulai Sewa <span class="text-rose-400">*</span>
                    </label>
                    <input type="date"
                           id="start_date"
                           name="start_date"
                           value="{{ $startDate ?? \Carbon\Carbon::now()->format('Y-m-d') }}"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label for="end_date" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Tanggal Selesai Sewa <span class="text-rose-400">*</span>
                    </label>
                    <input type="date"
                           id="end_date"
                           name="end_date"
                           value="{{ $endDate ?? \Carbon\Carbon::now()->addDays(2)->format('Y-m-d') }}"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <!-- Filter Kategori -->
                <div>
                    <label for="category" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Kategori Alat
                    </label>
                    <select id="category"
                            name="category"
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-slate-200 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string)$categoryId === (string)$cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Nama / Kata Kunci -->
                <div>
                    <label for="search" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Pencarian Kata Kunci
                    </label>
                    <input type="text"
                           id="search"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Nama / kode alat..."
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:ring-emerald-500 focus:border-emerald-500">
                </div>

                <!-- Tombol Submit -->
                <div>
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-900/30 transition flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Cek Ketersediaan</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Hasil Pengecekan Ketersediaan -->
        @if($isValidDateRange)
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-900/50 border border-slate-800 p-4 rounded-xl">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"></span>
                        <span>Rentang Tanggal Pengujian:</span>
                        <span class="text-emerald-400 font-mono">
                            {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                        </span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Durasi sewa: <strong class="text-slate-200">{{ $duration }} hari</strong> (perhitungan tarif berlaku untuk {{ $duration }} hari pemakaian).
                    </p>
                </div>

                <div class="flex items-center space-x-3 text-xs">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5"></span>
                        {{ $itemsWithStock->where('is_available', true)->count() }} Alat Siap Sewa
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400 mr-1.5"></span>
                        {{ $itemsWithStock->where('is_available', false)->count() }} Alat Habis / Diblokir
                    </span>
                </div>
            </div>

            <!-- Table of Items with Availability -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/80 border-b border-slate-800">
                            <tr>
                                <th class="py-3.5 px-4 font-bold">Kode</th>
                                <th class="py-3.5 px-4 font-bold">Nama Alat Pendakian</th>
                                <th class="py-3.5 px-4 font-bold">Kategori</th>
                                <th class="py-3.5 px-4 text-right font-bold">Tarif / Hari</th>
                                <th class="py-3.5 px-4 text-right font-bold">Estimasi ({{ $duration }} Hari)</th>
                                <th class="py-3.5 px-4 text-center font-bold">Stok Fisik</th>
                                <th class="py-3.5 px-4 text-center font-bold">Status Ketersediaan</th>
                                <th class="py-3.5 px-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @forelse($itemsWithStock as $item)
                                <tr class="hover:bg-slate-800/40 transition {{ $item->is_available ? '' : 'opacity-60 bg-slate-950/40' }}">
                                    <td class="py-3.5 px-4 font-mono font-bold text-white text-xs whitespace-nowrap">
                                        {{ $item->code }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-white">{{ $item->name }}</div>
                                        @if($item->size)
                                            <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                                Ukuran: {{ $item->size }}
                                            </span>
                                        @endif
                                        <div class="text-[11px] text-slate-400 truncate max-w-xs mt-0.5">{{ $item->description }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                                            {{ $item->category?->name ?? 'Outdoor' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-mono font-medium text-slate-300 whitespace-nowrap">
                                        Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-400 whitespace-nowrap">
                                        Rp {{ number_format($item->daily_price * $duration, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center text-xs font-semibold text-slate-400 whitespace-nowrap">
                                        {{ $item->total_stock }} unit
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if($item->is_available)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Tersedia {{ $item->available_stock }} unit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Habis pada Tanggal Ini
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if($item->is_available)
                                            <form method="POST" action="{{ route('cart.add') }}" class="inline-flex items-center gap-1.5">
                                                @csrf
                                                <input type="hidden" name="item_id" value="{{ $item->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                @if(count($item->available_sizes) > 0)
                                                    <select name="selected_size"
                                                            class="bg-slate-950 border border-indigo-500/50 rounded-lg px-2 py-1 text-[11px] text-white font-semibold">
                                                        @foreach($item->available_sizes as $sz)
                                                            <option value="{{ $sz }}">{{ $sz }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-md shadow-emerald-950/30">
                                                    + Keranjang
                                                </button>
                                            </form>
                                        @else
                                            <button disabled
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-800 text-slate-500 text-xs font-semibold cursor-not-allowed">
                                                Tidak Tersedia
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-slate-500 text-xs">
                                        Tidak ada alat pendakian yang cocok dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- Instruction Prompt when dates not selected -->
            <div class="bg-slate-900/60 border border-slate-800 rounded-2xl p-12 text-center max-w-lg mx-auto">
                <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 mx-auto mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white">Tentukan Jadwal Petualanganmu</h3>
                <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                    Masukkan tanggal rencana mulai dan selesai sewa di atas, lalu klik tombol <strong>"Cek Ketersediaan"</strong> untuk melihat daftar alat yang siap dibawa mendaki tanpa khawatir bentrok jadwal dengan pendaki lain.
                </p>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="py-6 px-6 border-t border-slate-800 text-center text-xs text-slate-400 bg-slate-900/40 mt-12">
        <p>Sistem Informasi Manajemen Penyewaan & Inventaris Alat Pendakian Gunung &bull; Sagara Outdoor</p>
    </footer>

</body>
</html>
