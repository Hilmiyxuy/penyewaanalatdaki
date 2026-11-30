<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('items.index') }}" class="hover:text-emerald-400 transition">Inventaris Alat</a>
                    <span>/</span>
                    <a href="{{ route('items.show', $item) }}" class="hover:text-emerald-400 transition">{{ $item->name }}</a>
                    <span>/</span>
                    <span class="text-slate-300">Penyesuaian Stok</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    Penyesuaian Stok: {{ $item->name }} ({{ $item->code }})
                </h2>
            </div>
            <a href="{{ route('items.show', $item) }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                Kembali ke Detail Alat
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Live Stock Counters -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 text-center">
                <p class="text-xs uppercase font-bold text-slate-400">Total Stok Fisik</p>
                <p class="text-3xl font-extrabold text-white mt-1">{{ $item->total_stock }}</p>
                <span class="text-[11px] text-slate-500 mt-1 block">Aset inventaris</span>
            </div>

            <div class="p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-center">
                <p class="text-xs uppercase font-bold text-emerald-400">Stok Ready</p>
                <p class="text-3xl font-extrabold text-emerald-400 mt-1">{{ $item->available_stock }}</p>
                <span class="text-[11px] text-emerald-300/80 mt-1 block">Siap disewakan</span>
            </div>

            <div class="p-5 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 text-center">
                <p class="text-xs uppercase font-bold text-cyan-400">Sedang Disewa</p>
                <p class="text-3xl font-extrabold text-cyan-400 mt-1">{{ $item->rented_stock }}</p>
                <span class="text-[11px] text-cyan-300/80 mt-1 block">Dibawa penyewa</span>
            </div>

            <div class="p-5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-center">
                <p class="text-xs uppercase font-bold text-rose-400">Rusak / Servis</p>
                <p class="text-3xl font-extrabold text-rose-400 mt-1">{{ $item->damaged_stock }}</p>
                <span class="text-[11px] text-rose-300/80 mt-1 block">Dalam perbaikan</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Input Penyesuaian -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm">
                <h3 class="text-base font-bold text-white mb-4 flex items-center gap-2 pb-3 border-b border-slate-800">
                    <span class="p-1.5 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </span>
                    Form Catat Penyesuaian Stok
                </h3>

                <form method="POST" action="{{ route('items.stock.store', $item) }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-2">
                            Pilih Jenis Penyesuaian <span class="text-rose-400">*</span>
                        </label>
                        <div class="space-y-2">
                            <label class="flex items-start p-3 rounded-xl bg-slate-800/80 border border-slate-700 cursor-pointer hover:border-emerald-500/50 transition">
                                <input type="radio" name="type" value="tambah" class="mt-0.5 text-emerald-600 focus:ring-emerald-500" {{ old('type', 'tambah') === 'tambah' ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="text-sm font-semibold text-white">Tambah Stok Baru</span>
                                    <p class="text-xs text-slate-400">Pengadaan unit baru / penambahan aset fisik.</p>
                                </div>
                            </label>

                            <label class="flex items-start p-3 rounded-xl bg-slate-800/80 border border-slate-700 cursor-pointer hover:border-emerald-500/50 transition">
                                <input type="radio" name="type" value="kurang" class="mt-0.5 text-rose-600 focus:ring-rose-500" {{ old('type') === 'kurang' ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="text-sm font-semibold text-white">Kurangi Stok Fisik</span>
                                    <p class="text-xs text-slate-400">Koreksi audit fisik atau kehilangan di luar rental.</p>
                                </div>
                            </label>

                            <label class="flex items-start p-3 rounded-xl bg-slate-800/80 border border-slate-700 cursor-pointer hover:border-emerald-500/50 transition">
                                <input type="radio" name="type" value="afkir" class="mt-0.5 text-red-600 focus:ring-red-500" {{ old('type') === 'afkir' ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="text-sm font-semibold text-white">Afkir Alat Rusak Berat</span>
                                    <p class="text-xs text-slate-400">Hapus unit rusak berat dari inventaris (maks. {{ $item->damaged_stock }} unit).</p>
                                </div>
                            </label>

                            <label class="flex items-start p-3 rounded-xl bg-slate-800/80 border border-slate-700 cursor-pointer hover:border-emerald-500/50 transition">
                                <input type="radio" name="type" value="perbaikan_selesai" class="mt-0.5 text-teal-600 focus:ring-teal-500" {{ old('type') === 'perbaikan_selesai' ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="text-sm font-semibold text-white">Perbaikan Selesai</span>
                                    <p class="text-xs text-slate-400">Alat rusak telah diservis & siap kembali ke stok ready (maks. {{ $item->damaged_stock }} unit).</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="quantity" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Jumlah Unit <span class="text-rose-400">*</span>
                        </label>
                        <input type="number"
                               id="quantity"
                               name="quantity"
                               value="{{ old('quantity', 1) }}"
                               min="1"
                               required
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="note" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Keterangan / Alasan
                        </label>
                        <textarea id="note"
                                  name="note"
                                  rows="3"
                                  placeholder="Contoh: Pengadaan 2 unit tambahan untuk antisipasi libur nasional..."
                                  class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ old('note') }}</textarea>
                    </div>

                    <div class="pt-3">
                        <button type="submit"
                                class="w-full py-2.5 rounded-xl font-semibold text-sm text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                            Simpan Perubahan Stok
                        </button>
                    </div>
                </form>
            </div>

            <!-- Audit Log Riwayat Penyesuaian -->
            <div class="lg:col-span-2 rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
                <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="font-bold text-white text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Riwayat Log Pergerakan Stok
                    </h3>
                    <span class="text-xs text-slate-400">Total {{ $adjustments->total() }} catatan audit</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="bg-slate-800/60 font-semibold text-slate-400 border-b border-slate-800 uppercase">
                            <tr>
                                <th class="px-5 py-3.5">Waktu Pencatatan</th>
                                <th class="px-5 py-3.5">Petugas</th>
                                <th class="px-5 py-3.5">Jenis Operasi</th>
                                <th class="px-5 py-3.5 text-center">Jumlah</th>
                                <th class="px-5 py-3.5">Catatan / Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @forelse($adjustments as $adj)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-4 font-mono text-slate-300">
                                        @indoDate($adj->created_at, true)
                                    </td>
                                    <td class="px-5 py-4 font-semibold text-white">
                                        {{ $adj->user->name ?? 'Sistem' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($adj->type === 'tambah')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                                Tambah Stok
                                            </span>
                                        @elseif($adj->type === 'kurang')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                                Kurang Stok
                                            </span>
                                        @elseif($adj->type === 'afkir')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-red-500/20 text-red-300 border border-red-500/30">
                                                Afkir Rusak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-teal-500/20 text-teal-300 border border-teal-500/30">
                                                Perbaikan Selesai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center font-bold">
                                        @if($adj->type === 'tambah')
                                            <span class="text-emerald-400">+{{ $adj->quantity }}</span>
                                        @elseif($adj->type === 'kurang' || $adj->type === 'afkir')
                                            <span class="text-rose-400">-{{ $adj->quantity }}</span>
                                        @else
                                            <span class="text-teal-400">{{ $adj->quantity }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-slate-300 max-w-xs">
                                        {{ $adj->note ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                                        Belum ada riwayat penyesuaian stok untuk alat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($adjustments->hasPages())
                    <div class="p-4 border-t border-slate-800">
                        {{ $adjustments->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
