<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Modul Perbaikan & Servis Alat</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Kelola antrean reparasi alat rusak dan penghapusan (afkir) alat yang tidak dapat diperbaiki lagi.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <div class="px-4 py-2 rounded-xl bg-amber-500/10 border border-amber-500/30 flex items-center space-x-2">
                    <span class="text-xs text-slate-300 font-medium">Total Stok Rusak:</span>
                    <span class="text-sm font-bold text-amber-400 font-mono">{{ $totalDamagedStock }} unit</span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-6" x-data="{
        completeModalOpen: false,
        afkirModalOpen: false,
        selectedItem: null,
        qty: 1,
        note: '',

        openComplete(item) {
            this.selectedItem = item;
            this.qty = item.damaged_stock;
            this.note = 'Pembersihan / perbaikan ringan selesai';
            this.completeModalOpen = true;
        },

        openAfkir(item) {
            this.selectedItem = item;
            this.qty = 1;
            this.note = '';
            this.afkirModalOpen = true;
        }
    }">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm space-y-1">
                <div class="font-bold flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Terjadi kesalahan:</span>
                </div>
                <ul class="list-disc list-inside text-xs pl-2 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card: Daftar Alat Butuh Perbaikan / Rusak -->
        <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <h3 class="text-base font-bold text-white flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                    <span>Alat yang Membutuhkan Perbaikan (Stok Rusak)</span>
                </h3>
                <span class="text-xs text-slate-400">
                    {{ $damagedItems->count() }} jenis alat terdata dalam antrean
                </span>
            </div>

            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-800">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/80 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Nama Alat & Kode</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3 text-center">Total Stok Fisik</th>
                            <th class="px-4 py-3 text-center">Stok Rusak</th>
                            <th class="px-4 py-3 text-right">Nilai Penggantian</th>
                            <th class="px-4 py-3 text-right">Aksi Penanganan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 bg-slate-900/50">
                        @forelse($damagedItems as $item)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-4 py-3">
                                    <div class="font-bold text-white">{{ $item->name }}</div>
                                    <div class="text-xs font-mono text-slate-400">{{ $item->code }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-300">
                                    {{ $item->category->name ?? 'Outdoor' }}
                                </td>
                                <td class="px-4 py-3 text-center font-mono">
                                    {{ $item->total_stock }} unit
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                        {{ $item->damaged_stock }} unit
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-mono text-slate-400 text-xs">
                                    Rp {{ number_format($item->replacement_value, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <!-- Tombol Selesai Servis -->
                                    <button @click="openComplete({{ $item }})"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-sm">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Selesai Servis
                                    </button>

                                    <!-- Tombol Afkir -->
                                    <button @click="openAfkir({{ $item }})"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-slate-700 hover:border-rose-500/30 transition">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Afkir (Hapus Aset)
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto text-emerald-400/60 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="font-medium text-white">Tidak ada alat yang sedang rusak!</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Seluruh unit alat dalam inventaris siap untuk disewakan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View for Damaged Items -->
            <div class="block md:hidden divide-y divide-slate-800 rounded-xl border border-slate-800 bg-slate-900/50">
                @forelse($damagedItems as $item)
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between">
                            <div>
                                <h4 class="font-bold text-white text-sm">{{ $item->name }}</h4>
                                <span class="text-xs font-mono text-emerald-400">{{ $item->code }}</span>
                                <span class="text-xs text-slate-400 ml-2">({{ $item->category->name ?? 'Outdoor' }})</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                {{ $item->damaged_stock }} Rusak
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-400 bg-slate-800/60 p-2.5 rounded-lg border border-slate-700/50">
                            <span>Total Stok Fisik: <strong class="text-slate-200">{{ $item->total_stock }} unit</strong></span>
                            <span>Nilai Penggantian: <strong class="text-slate-200">@rupiah($item->replacement_value)</strong></span>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <button @click="openComplete({{ $item }})"
                                    class="flex-1 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 text-center transition shadow-sm">
                                Selesai Servis
                            </button>
                            <button @click="openAfkir({{ $item }})"
                                    class="flex-1 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-slate-700 text-center transition">
                                Afkir Alat
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400">
                        <p class="font-medium text-white text-sm">Tidak ada alat yang sedang rusak!</p>
                        <p class="text-xs text-slate-500 mt-0.5">Seluruh unit alat dalam inventaris siap untuk disewakan.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Card: Riwayat Pengembalian Rusak / Hilang Terbaru -->
        <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 space-y-4">
            <h3 class="text-base font-bold text-white flex items-center space-x-2">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Catatan Insiden Pengembalian Rusak / Hilang Terbaru</span>
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-800">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/80 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Kode Rental</th>
                            <th class="px-4 py-3">Penyewa</th>
                            <th class="px-4 py-3">Alat & Jumlah</th>
                            <th class="px-4 py-3">Kondisi Pengembalian</th>
                            <th class="px-4 py-3 text-right">Denda Dikenakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 bg-slate-900/50">
                        @forelse($recentDamagedReturns as $damagedLog)
                            <tr class="hover:bg-slate-800/30 transition text-xs">
                                <td class="px-4 py-3 text-slate-400">
                                    {{ $damagedLog->updated_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3 font-mono">
                                    <a href="{{ route('rentals.show', $damagedLog->rental_id) }}" class="text-emerald-400 hover:underline">
                                        {{ $damagedLog->rental->code ?? '-' }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 font-medium text-white">
                                    {{ $damagedLog->rental->customer->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-bold text-white">{{ $damagedLog->item->name ?? '-' }}</span>
                                    <span class="text-slate-400">({{ $damagedLog->returned_quantity ?? $damagedLog->quantity }} unit)</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($damagedLog->return_condition === 'rusak_ringan')
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            Rusak Ringan
                                        </span>
                                    @elseif($damagedLog->return_condition === 'rusak_berat')
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                            Rusak Berat
                                        </span>
                                    @elseif($damagedLog->return_condition === 'hilang')
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-red-600/30 text-red-200 border border-red-500/40">
                                            Hilang
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-rose-400">
                                    Rp {{ number_format($damagedLog->damage_fee, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-500 italic">
                                    Belum ada riwayat pengembalian alat dalam kondisi rusak atau hilang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $recentDamagedReturns->links() }}
            </div>
        </div>

        <!-- Modal Selesai Servis -->
        <div x-show="completeModalOpen"
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;"
             x-cloak>
            <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"
                 @click="completeModalOpen = false"></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-md rounded-2xl bg-slate-900 border border-slate-800 p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <h4 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="text-emerald-400">&#10003;</span>
                            <span>Konfirmasi Selesai Servis</span>
                        </h4>
                        <button @click="completeModalOpen = false" class="text-slate-400 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form :action="'/repairs/' + (selectedItem ? selectedItem.id : '') + '/complete'" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <p class="text-xs text-slate-400 mb-1">Nama Alat:</p>
                            <p class="text-sm font-bold text-white" x-text="selectedItem ? selectedItem.name : ''"></p>
                            <p class="text-xs text-amber-400 mt-0.5" x-text="'Stok Rusak: ' + (selectedItem ? selectedItem.damaged_stock : 0) + ' unit'"></p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Jumlah Unit Selesai Diservis</label>
                            <input type="number"
                                   name="quantity"
                                   x-model.number="qty"
                                   min="1"
                                   :max="selectedItem ? selectedItem.damaged_stock : 1"
                                   required
                                   class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-white font-mono text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                            <p class="text-xs text-slate-400 mt-1">Unit ini akan dipindahkan dari stok rusak kembali ke stok siap sewa.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Catatan Servis / Perbaikan</label>
                            <textarea name="note"
                                      x-model="note"
                                      rows="2"
                                      placeholder="Contoh: Jahitan tenda diperbaiki, frame diganti, telah dicuci bersih"
                                      class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"></textarea>
                        </div>

                        <div class="flex justify-end space-x-2 pt-2 border-t border-slate-800">
                            <button type="button" @click="completeModalOpen = false"
                                    class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-500 transition shadow-sm">
                                Simpan Selesai Servis
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Afkir Alat -->
        <div x-show="afkirModalOpen"
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;"
             x-cloak>
            <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity"
                 @click="afkirModalOpen = false"></div>

            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative w-full max-w-md rounded-2xl bg-slate-900 border border-slate-800 p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                        <h4 class="text-base font-bold text-rose-400 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>Afkir Alat (Hapus dari Aset)</span>
                        </h4>
                        <button @click="afkirModalOpen = false" class="text-slate-400 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form :action="'/repairs/' + (selectedItem ? selectedItem.id : '') + '/afkir'" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <p class="text-xs text-slate-400 mb-1">Nama Alat:</p>
                            <p class="text-sm font-bold text-white" x-text="selectedItem ? selectedItem.name : ''"></p>
                            <p class="text-xs text-rose-400 mt-0.5" x-text="'Stok Rusak: ' + (selectedItem ? selectedItem.damaged_stock : 0) + ' unit'"></p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Jumlah Unit yang Di-afkir</label>
                            <input type="number"
                                   name="quantity"
                                   x-model.number="qty"
                                   min="1"
                                   :max="selectedItem ? selectedItem.damaged_stock : 1"
                                   required
                                   class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-white font-mono text-sm focus:border-rose-500 focus:ring-1 focus:ring-rose-500">
                            <p class="text-xs text-rose-400/80 mt-1">Perhatian: Total stok fisik akan dikurangi secara permanen dari sistem.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">Alasan Pengafkiran (Wajib)</label>
                            <textarea name="note"
                                      x-model="note"
                                      rows="2"
                                      required
                                      placeholder="Contoh: Robek parah dan bahan lapuk tidak bisa dijahit ulang"
                                      class="w-full px-3 py-2 rounded-xl bg-slate-800 border border-slate-700 text-white text-xs focus:border-rose-500 focus:ring-1 focus:ring-rose-500"></textarea>
                        </div>

                        <div class="flex justify-end space-x-2 pt-2 border-t border-slate-800">
                            <button type="button" @click="afkirModalOpen = false"
                                    class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-500 transition shadow-sm">
                                Ya, Afkir Unit Ini
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
