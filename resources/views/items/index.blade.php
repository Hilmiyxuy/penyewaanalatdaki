<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                    Inventaris Alat Pendakian
                </h2>
                <p class="text-sm text-slate-400 mt-1">Daftar seluruh perlengkapan outdoor, pantau ketersediaan stok fisik, unit tersewa, dan unit rusak.</p>
            </div>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('items.create') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-semibold text-sm text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Alat Baru
                </a>
            @endif
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stock Summary Metrics -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase font-bold tracking-wider text-slate-400">Total Jenis Alat</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $totalItemsCount }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase font-bold tracking-wider text-emerald-400">Total Stok Fisik</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-1">{{ $totalPhysicalStock }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase font-bold tracking-wider text-cyan-400">Sedang Disewa</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-cyan-400 mt-1">{{ $totalRentedStock }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase font-bold tracking-wider text-amber-400">Rusak / Perbaikan</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-400 mt-1">{{ $totalDamagedStock }}</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('items.index') }}" class="w-full flex flex-col sm:flex-row items-center gap-3">
                <div class="relative w-full sm:w-72">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari kode atau nama alat..."
                           class="w-full pl-10 pr-4 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>

                <div class="w-full sm:w-56">
                    <select name="category_id"
                            onchange="this.form.submit()"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full sm:w-44">
                    <select name="type"
                            onchange="this.form.submit()"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua Tipe</option>
                        <option value="rent" {{ ($type ?? '') === 'rent' ? 'selected' : '' }}>Alat Sewa</option>
                        <option value="sale" {{ ($type ?? '') === 'sale' ? 'selected' : '' }}>Barang Dijual</option>
                    </select>
                </div>

                <div class="w-full sm:w-48">
                    <select name="status"
                            onchange="this.form.submit()"
                            class="w-full px-3 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua Status</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Non-aktif</option>
                        <option value="damaged" {{ $status === 'damaged' ? 'selected' : '' }}>Ada Stok Rusak</option>
                    </select>
                </div>

                @if($search || $categoryId || $status || ($type ?? ''))
                    <a href="{{ route('items.index') }}"
                       class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 transition">
                        Reset Filter
                    </a>
                @endif
            </form>

            <span class="text-xs text-slate-400 shrink-0">Menampilkan {{ $items->total() }} item alat</span>
        </div>

        <!-- Items Table Container -->
        <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Alat Pendakian</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Harga / Hari</th>
                            <th class="px-6 py-4 text-center">Rincian Stok</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($items as $item)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3.5">
                                        @if($item->photo_url)
                                            <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-12 h-12 rounded-xl object-cover bg-slate-800 border border-slate-700 shrink-0">
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700/80 flex items-center justify-center text-slate-400 shrink-0">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-slate-800 text-emerald-400 border border-slate-700">
                                                    {{ $item->code }}
                                                </span>
                                                @if($item->isForSale())
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                                        DIJUAL
                                                    </span>
                                                @endif
                                                @if($item->size)
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30">
                                                        {{ $item->size }}
                                                    </span>
                                                @endif
                                                <a href="{{ route('items.show', $item) }}" class="font-semibold text-white hover:text-emerald-400 transition">
                                                    {{ $item->name }}
                                                </a>
                                            </div>
                                            <p class="text-xs text-slate-400 mt-1 line-clamp-1 max-w-xs">
                                                {{ $item->description ?? 'Tidak ada catatan deskripsi tambahan.' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-800 text-slate-300 border border-slate-700">
                                        {{ $item->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold {{ $item->isForSale() ? 'text-amber-400' : 'text-emerald-400' }}">
                                        @rupiah($item->daily_price)
                                        <span class="text-[11px] font-normal text-slate-400">{{ $item->isForSale() ? '/ pcs' : '/ hari' }}</span>
                                    </p>
                                    @if(!$item->isForSale())
                                        <p class="text-[11px] text-slate-400 mt-0.5">Denda: @rupiah($item->replacement_value)</p>
                                    @else
                                        <p class="text-[11px] text-amber-400/80 mt-0.5">Harga Beli Putus</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-1.5 text-xs font-medium">
                                        <span class="px-2 py-1 rounded-lg bg-emerald-500/15 text-emerald-300 border border-emerald-500/30" title="Stok Tersedia Saat Ini">
                                            {{ $item->available_stock }} Ready
                                        </span>
                                        <span class="px-2 py-1 rounded-lg bg-cyan-500/15 text-cyan-300 border border-cyan-500/30" title="Sedang Disewa Pelanggan">
                                            {{ $item->rented_stock }} Sewa
                                        </span>
                                        @if($item->damaged_stock > 0)
                                            <span class="px-2 py-1 rounded-lg bg-rose-500/15 text-rose-300 border border-rose-500/30" title="Stok Rusak / Dalam Perbaikan">
                                                {{ $item->damaged_stock }} Rusak
                                            </span>
                                        @endif
                                        <span class="px-2 py-1 rounded-lg bg-slate-800 text-slate-400 border border-slate-700" title="Total Fisik Dimiliki">
                                            {{ $item->total_stock }} Total
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($item->is_active)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-700 text-slate-400">
                                            Non-aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <a href="{{ route('items.show', $item) }}"
                                           class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition"
                                           title="Lihat Detail Alat">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        @if(Auth::user()->role === 'admin')
                                            <a href="{{ route('items.stock.index', $item) }}"
                                               class="p-1.5 rounded-lg text-emerald-400 hover:text-emerald-300 hover:bg-emerald-500/10 transition"
                                               title="Penyesuaian Stok">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10l8 4 8-4V7M4 7l8 4m0 0l8-4M12 11v10" />
                                                </svg>
                                            </a>

                                            <a href="{{ route('items.edit', $item) }}"
                                               class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition"
                                               title="Edit Alat">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('items.destroy', $item) }}"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus alat \'{{ $item->name }}\'?');"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 rounded-lg text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition"
                                                        title="Hapus Alat">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <p class="font-medium text-slate-300">Tidak ada alat yang cocok dengan kriteria pencarian</p>
                                    <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci atau filter kategori yang dipilih.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (optimized for counter staff on phone) -->
            <div class="block md:hidden divide-y divide-slate-800">
                @forelse($items as $item)
                    <div class="p-4 space-y-3 hover:bg-slate-800/30 transition">
                        <div class="flex items-start space-x-3">
                            @if($item->photo_url)
                                <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="w-14 h-14 rounded-xl object-cover bg-slate-800 border border-slate-700 shrink-0">
                            @else
                                <div class="w-14 h-14 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 shrink-0">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-slate-800 text-emerald-400 border border-slate-700">
                                        {{ $item->code }}
                                    </span>
                                    @if($item->is_active)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/20 text-emerald-300">Aktif</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-700 text-slate-400">Non-aktif</span>
                                    @endif
                                </div>
                                <a href="{{ route('items.show', $item) }}" class="font-bold text-white text-sm hover:text-emerald-400 transition block mt-0.5 truncate">
                                    {{ $item->name }}
                                </a>
                                <div class="flex items-center gap-2 mt-0.5 text-xs flex-wrap">
                                    <span class="text-slate-400">{{ $item->category->name }}</span>
                                    @if($item->isForSale())
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300">DIJUAL</span>
                                    @endif
                                    @if($item->size)
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/15 text-indigo-300">{{ $item->size }}</span>
                                    @endif
                                    <span class="text-slate-600">&bull;</span>
                                    <span class="font-bold {{ $item->isForSale() ? 'text-amber-400' : 'text-emerald-400' }}">@rupiah($item->daily_price)<span class="text-[10px] text-slate-400 font-normal">{{ $item->isForSale() ? '/pcs' : '/hari' }}</span></span>
                                </div>
                            </div>
                        </div>

                        <!-- Stock Pills for Counter Staff -->
                        <div class="grid grid-cols-4 gap-1.5 text-center text-xs">
                            <div class="p-1.5 rounded-lg bg-emerald-500/10 border border-emerald-500/20">
                                <span class="block text-[10px] text-emerald-400 uppercase font-semibold">Ready</span>
                                <span class="font-extrabold text-white text-sm">{{ $item->available_stock }}</span>
                            </div>
                            <div class="p-1.5 rounded-lg bg-cyan-500/10 border border-cyan-500/20">
                                <span class="block text-[10px] text-cyan-400 uppercase font-semibold">Sewa</span>
                                <span class="font-extrabold text-white text-sm">{{ $item->rented_stock }}</span>
                            </div>
                            <div class="p-1.5 rounded-lg bg-amber-500/10 border border-amber-500/20">
                                <span class="block text-[10px] text-amber-400 uppercase font-semibold">Rusak</span>
                                <span class="font-extrabold text-white text-sm">{{ $item->damaged_stock }}</span>
                            </div>
                            <div class="p-1.5 rounded-lg bg-slate-800 border border-slate-700">
                                <span class="block text-[10px] text-slate-400 uppercase font-semibold">Total</span>
                                <span class="font-extrabold text-white text-sm">{{ $item->total_stock }}</span>
                            </div>
                        </div>

                        <!-- Mobile Action Buttons -->
                        <div class="pt-1 flex items-center justify-end gap-2 text-xs">
                            <a href="{{ route('items.show', $item) }}"
                               class="px-3 py-1.5 rounded-lg font-medium text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                                Detail
                            </a>
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('items.stock.index', $item) }}"
                                   class="px-3 py-1.5 rounded-lg font-medium text-emerald-400 bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/20 transition">
                                    Stok
                                </a>
                                <a href="{{ route('items.edit', $item) }}"
                                   class="px-3 py-1.5 rounded-lg font-medium text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                                    Edit
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400">
                        <p class="font-medium text-slate-300 text-sm">Tidak ada alat yang cocok</p>
                        <p class="text-xs text-slate-500 mt-1">Sesuaikan filter atau tambah alat baru.</p>
                    </div>
                @endforelse
            </div>

            @if($items->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
