<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Keranjang Belanja &amp; Sewa - {{ config('app.name', 'Sagara Outdoor') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Theme Initialization -->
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
                        <span class="text-[10px] uppercase tracking-widest text-emerald-400 font-semibold">Keranjang &amp; Checkout Terpadu</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center space-x-2 sm:space-x-3">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-xl text-xs font-semibold text-emerald-300 bg-emerald-950/40 border border-emerald-500/30 hover:bg-emerald-900/30 transition">
                    + Alat Sewa
                </a>
                <a href="{{ route('shop.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-xl text-xs font-semibold text-amber-300 bg-amber-950/40 border border-amber-500/30 hover:bg-amber-900/30 transition">
                    + Barang Dijual
                </a>

                <x-theme-toggle variant="button" />

                @auth
                    <a href="{{ Auth::user()->isCustomer() ? route('my.bookings.index') : route('dashboard') }}"
                       class="hidden sm:inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                        {{ Auth::user()->isCustomer() ? 'Riwayat Saya' : 'Dasbor' }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @php
        $rentDailySubtotal = $rentItems->sum(fn ($r) => $r['unit_price'] * $r['quantity']);
        $saleSubtotal = $saleItems->sum(fn ($r) => $r['unit_price'] * $r['quantity']);
    @endphp

    <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full"
          x-data="{
              startDate: @js($defaultStartDate),
              endDate: @js($defaultEndDate),
              paymentMethod: @js(old('payment_method', 'transfer')),
              rentDailySubtotal: {{ (float) $rentDailySubtotal }},
              saleSubtotal: {{ (float) $saleSubtotal }},

              get duration() {
                  if (!this.startDate || !this.endDate) return 1;
                  const s = new Date(this.startDate);
                  const e = new Date(this.endDate);
                  if (e < s) return 0;
                  const diff = Math.round((e - s) / (1000 * 60 * 60 * 24));
                  return diff >= 1 ? diff : 1;
              },

              get rentTotal() {
                  return this.rentDailySubtotal * (this.duration > 0 ? this.duration : 1);
              },

              get grandTotal() {
                  return this.rentTotal + this.saleSubtotal;
              },

              formatRupiah(val) {
                  return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
              }
          }">

        <!-- Title & Clear Button -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Keranjang Saya</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    Gabungkan alat sewa dan barang beli putus dalam satu keranjang, lalu checkout sekaligus dalam satu langkah.
                </p>
            </div>

            @if($rentItems->isNotEmpty() || $saleItems->isNotEmpty())
                <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Kosongkan seluruh isi keranjang?');">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/30 text-xs font-semibold transition">
                        Kosongkan Keranjang
                    </button>
                </form>
            @endif
        </div>

        <!-- Flash & Validation Alerts -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs space-y-1">
                <p class="font-bold">Periksa kembali form checkout:</p>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($rentItems->isEmpty() && $saleItems->isEmpty())
            <!-- Empty Cart State -->
            <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-12 text-center max-w-lg mx-auto my-10">
                <div class="w-16 h-16 rounded-2xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-white">Keranjang Anda Masih Kosong</h2>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                    Pilih perlengkapan gunung dari Katalog Alat Sewa maupun Barang Dijual (Jas Hujan, Hand Warmer, Emergency Blanket, Baterai).
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('catalog.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow transition">
                        Jelajahi Alat Sewa
                    </a>
                    <a href="{{ route('shop.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shadow transition">
                        Lihat Barang Dijual
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left 7 Cols: Cart Items List -->
                <div class="lg:col-span-7 space-y-6">
                    @if($rentItems->isNotEmpty())
                        <!-- Section: Alat Sewa -->
                        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                            <div class="p-4 sm:p-5 border-b border-slate-800 flex items-center justify-between bg-emerald-950/20">
                                <div class="flex items-center space-x-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                                    <h2 class="text-sm font-bold uppercase tracking-wider text-emerald-300">
                                        Alat Disewa ({{ $rentItems->sum('quantity') }} unit)
                                    </h2>
                                </div>
                                <span class="text-[11px] text-slate-400">Tarif dihitung per hari</span>
                            </div>

                            <div class="divide-y divide-slate-800/70">
                                @foreach($rentItems as $row)
                                    @php $item = $row['item']; @endphp
                                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex items-center space-x-3.5 min-w-0">
                                            @if($item->photo_url)
                                                <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-14 h-14 rounded-xl object-cover border border-slate-700 shrink-0">
                                            @else
                                                <div class="w-14 h-14 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-emerald-400 shrink-0 font-mono text-xs">
                                                    {{ $item->code }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <span class="text-[10px] font-mono text-emerald-400 font-bold">{{ $item->code }}</span>
                                                <h3 class="text-sm font-bold text-white truncate">{{ $item->name }}</h3>
                                                <p class="text-xs text-slate-400">
                                                    Rp {{ number_format($row['unit_price'], 0, ',', '.') }} / hari
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
                                            <!-- Update Qty & Size Form -->
                                            <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="key" value="{{ $row['key'] }}">

                                                @if(count($item->available_sizes) > 0)
                                                    <select name="selected_size"
                                                            onchange="this.form.submit()"
                                                            class="bg-slate-950 border border-indigo-500/50 rounded-lg px-2 py-1.5 text-xs text-white font-semibold">
                                                        @foreach($item->available_sizes as $sz)
                                                            <option value="{{ $sz }}" {{ $row['selected_size'] === $sz ? 'selected' : '' }}>
                                                                {{ $sz }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif

                                                <input type="number"
                                                       name="quantity"
                                                       value="{{ $row['quantity'] }}"
                                                       min="1"
                                                       max="50"
                                                       onchange="this.form.submit()"
                                                       class="w-16 bg-slate-950 border border-slate-700 rounded-lg px-2 py-1.5 text-xs text-white text-center font-bold">
                                            </form>

                                            <!-- Remove Button -->
                                            <form method="POST" action="{{ route('cart.remove') }}">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="key" value="{{ $row['key'] }}">
                                                <button type="submit"
                                                        title="Hapus dari keranjang"
                                                        class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($saleItems->isNotEmpty())
                        <!-- Section: Barang Dijual (Beli Putus) -->
                        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
                            <div class="p-4 sm:p-5 border-b border-slate-800 flex items-center justify-between bg-amber-950/20">
                                <div class="flex items-center space-x-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                    <h2 class="text-sm font-bold uppercase tracking-wider text-amber-300">
                                        Barang Dibeli / Beli Putus ({{ $saleItems->sum('quantity') }} pcs)
                                    </h2>
                                </div>
                                <span class="text-[11px] text-slate-400">Hak milik pembeli</span>
                            </div>

                            <div class="divide-y divide-slate-800/70">
                                @foreach($saleItems as $row)
                                    @php
                                        $item = $row['item'];
                                        $readyStock = max(0, (int) $item->total_stock - (int) $item->damaged_stock);
                                    @endphp
                                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex items-center space-x-3.5 min-w-0">
                                            @if($item->photo_url)
                                                <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-14 h-14 rounded-xl object-cover border border-slate-700 shrink-0">
                                            @else
                                                <div class="w-14 h-14 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-amber-400 shrink-0 font-mono text-xs">
                                                    {{ $item->code }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <span class="text-[10px] font-mono text-amber-400 font-bold">{{ $item->code }}</span>
                                                <h3 class="text-sm font-bold text-white truncate">{{ $item->name }}</h3>
                                                <p class="text-xs text-slate-400">
                                                    Rp {{ number_format($row['unit_price'], 0, ',', '.') }} / pcs
                                                    &bull; <span class="font-semibold text-amber-300">Subtotal: Rp {{ number_format($row['unit_price'] * $row['quantity'], 0, ',', '.') }}</span>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
                                            <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="key" value="{{ $row['key'] }}">

                                                @if(count($item->available_sizes) > 0)
                                                    <select name="selected_size"
                                                            onchange="this.form.submit()"
                                                            class="bg-slate-950 border border-indigo-500/50 rounded-lg px-2 py-1.5 text-xs text-white font-semibold">
                                                        @foreach($item->available_sizes as $sz)
                                                            <option value="{{ $sz }}" {{ $row['selected_size'] === $sz ? 'selected' : '' }}>
                                                                {{ $sz }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif

                                                <input type="number"
                                                       name="quantity"
                                                       value="{{ $row['quantity'] }}"
                                                       min="1"
                                                       max="{{ max(1, $readyStock) }}"
                                                       onchange="this.form.submit()"
                                                       class="w-16 bg-slate-950 border border-slate-700 rounded-lg px-2 py-1.5 text-xs text-white text-center font-bold">
                                            </form>

                                            <form method="POST" action="{{ route('cart.remove') }}">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="key" value="{{ $row['key'] }}">
                                                <button type="submit"
                                                        title="Hapus dari keranjang"
                                                        class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right 5 Cols: Unified 1-Click Checkout Form -->
                <div class="lg:col-span-5">
                    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 shadow-xl space-y-5 sticky top-24">
                        <div class="border-b border-slate-800 pb-3">
                            <h2 class="text-base font-bold text-white">Ringkasan &amp; Checkout</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Satu kali checkout untuk semua item di keranjang Anda.</p>
                        </div>

                        @auth
                            <form method="POST" action="{{ route('cart.checkout') }}" class="space-y-4">
                                @csrf

                                @if($rentItems->isNotEmpty())
                                    <div class="p-3.5 rounded-xl bg-slate-950/80 border border-emerald-500/30 space-y-3">
                                        <span class="block text-[11px] font-bold uppercase tracking-wider text-emerald-400">
                                            Jadwal Penyewaan Alat
                                        </span>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label for="start_date" class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Mulai Sewa *</label>
                                                <input type="date" id="start_date" name="start_date" x-model="startDate" required
                                                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-2 text-xs text-white focus:border-emerald-500">
                                            </div>
                                            <div>
                                                <label for="end_date" class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Selesai Sewa *</label>
                                                <input type="date" id="end_date" name="end_date" x-model="endDate" required
                                                       class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-2 text-xs text-white focus:border-emerald-500">
                                            </div>
                                        </div>
                                        <div class="text-xs text-slate-300 flex justify-between">
                                            <span>Durasi Sewa:</span>
                                            <span class="font-bold text-emerald-400" x-text="duration > 0 ? (duration + ' Hari') : 'Tanggal tidak valid'"></span>
                                        </div>
                                    </div>
                                @endif

                                <!-- Data Pemesan -->
                                <div class="space-y-3">
                                    <div>
                                        <label for="name" class="block text-[11px] font-bold uppercase text-slate-300 mb-1">Nama Lengkap *</label>
                                        <input type="text" id="name" name="name" value="{{ old('name', $customer->name ?? Auth::user()->name) }}" required
                                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:border-emerald-500">
                                    </div>

                                    <div>
                                        <label for="phone" class="block text-[11px] font-bold uppercase text-slate-300 mb-1">No. WhatsApp Aktif *</label>
                                        <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone ?? '') }}" required placeholder="08xxxxxxxxxx"
                                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:border-emerald-500">
                                    </div>

                                    @if($rentItems->isNotEmpty())
                                        <div>
                                            <label for="identity_number" class="block text-[11px] font-bold uppercase text-slate-300 mb-1">No. Identitas (KTP / SIM) *</label>
                                            <input type="text" id="identity_number" name="identity_number" value="{{ old('identity_number', $customer->identity_number ?? '') }}" required placeholder="3507xxxxxxxxxxxx"
                                                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:border-emerald-500">
                                        </div>
                                    @endif
                                </div>

                                <!-- Metode Pembayaran (QRIS / Tunai) -->
                                <div>
                                    <label class="block text-[11px] font-bold uppercase text-slate-300 mb-2">Metode Pembayaran *</label>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <label :class="paymentMethod === 'transfer'
                                                    ? 'border-2 border-emerald-500 bg-emerald-500/15 ring-1 ring-emerald-500/30'
                                                    : 'border-2 border-slate-700/80 bg-slate-950/80 hover:border-slate-500'"
                                               class="p-3 rounded-xl cursor-pointer transition flex items-center space-x-2">
                                            <input type="radio" name="payment_method" value="transfer" x-model="paymentMethod" class="sr-only">
                                            <span :class="paymentMethod === 'transfer' ? 'bg-emerald-500 border-emerald-400' : 'border-slate-600'"
                                                  class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"></span>
                                            <div>
                                                <span class="block text-xs font-bold text-white">QRIS</span>
                                                <span class="block text-[10px] text-slate-400">Scan QR</span>
                                            </div>
                                        </label>

                                        <label :class="paymentMethod === 'tunai'
                                                    ? 'border-2 border-emerald-500 bg-emerald-500/15 ring-1 ring-emerald-500/30'
                                                    : 'border-2 border-slate-700/80 bg-slate-950/80 hover:border-slate-500'"
                                               class="p-3 rounded-xl cursor-pointer transition flex items-center space-x-2">
                                            <input type="radio" name="payment_method" value="tunai" x-model="paymentMethod" class="sr-only">
                                            <span :class="paymentMethod === 'tunai' ? 'bg-emerald-500 border-emerald-400' : 'border-slate-600'"
                                                  class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"></span>
                                            <div>
                                                <span class="block text-xs font-bold text-white">Tunai</span>
                                                <span class="block text-[10px] text-slate-400">Di Basecamp</span>
                                            </div>
                                        </label>
                                    </div>

                                    <!-- Foto QRIS Resmi saat metode QRIS dipilih -->
                                    <div x-show="paymentMethod === 'transfer'" x-transition class="mt-3">
                                        <x-qris-payment-box :compact="true" title="Scan QRIS untuk Bayar Langsung" />
                                    </div>
                                </div>

                                <div>
                                    <label for="notes" class="block text-[11px] font-bold uppercase text-slate-300 mb-1">Catatan (Opsional)</label>
                                    <textarea id="notes" name="notes" rows="2" placeholder="Catatan tambahan..."
                                              class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:border-emerald-500">{{ old('notes') }}</textarea>
                                </div>

                                <!-- Total Calculation Breakdown -->
                                <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-2 text-xs">
                                    @if($rentItems->isNotEmpty())
                                        <div class="flex justify-between text-slate-300">
                                            <span>Subtotal Sewa (<span x-text="duration"></span> hari)</span>
                                            <span class="font-mono font-bold text-emerald-400" x-text="formatRupiah(rentTotal)"></span>
                                        </div>
                                    @endif

                                    @if($saleItems->isNotEmpty())
                                        <div class="flex justify-between text-slate-300">
                                            <span>Subtotal Beli Barang</span>
                                            <span class="font-mono font-bold text-amber-400" x-text="formatRupiah(saleSubtotal)"></span>
                                        </div>
                                    @endif

                                    <div class="pt-2 border-t border-slate-800 flex justify-between items-baseline">
                                        <span class="text-sm font-bold text-white">Total Tagihan</span>
                                        <span class="text-xl font-extrabold font-mono text-white" x-text="formatRupiah(grandTotal)"></span>
                                    </div>
                                </div>

                                <button type="submit"
                                        class="w-full py-3.5 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm shadow-xl shadow-emerald-950/40 transition flex items-center justify-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Checkout Sekarang
                                </button>
                            </form>
                        @else
                            <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-2 text-xs">
                                @if($rentItems->isNotEmpty())
                                    <div class="flex justify-between text-slate-300">
                                        <span>Estimasi Sewa (1 hari)</span>
                                        <span class="font-mono font-bold text-emerald-400">Rp {{ number_format($rentDailySubtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                @if($saleItems->isNotEmpty())
                                    <div class="flex justify-between text-slate-300">
                                        <span>Subtotal Beli Barang</span>
                                        <span class="font-mono font-bold text-amber-400">Rp {{ number_format($saleSubtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-xs text-amber-200 space-y-3">
                                <p>Silakan masuk atau daftar akun pelanggan terlebih dahulu untuk menyelesaikan checkout (isi keranjang Anda tetap tersimpan).</p>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('login') }}"
                                       class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-center transition">
                                        Masuk Akun
                                    </a>
                                    <a href="{{ route('register') }}"
                                       class="py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-center border border-slate-700 transition">
                                        Daftar Baru
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        @endif
    </main>

</body>
</html>
