<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('rentals.index') }}" class="hover:text-emerald-400 transition">Transaksi Sewa</a>
                    <span>/</span>
                    <a href="{{ route('rentals.show', $rental) }}" class="hover:text-emerald-400 transition font-mono">{{ $rental->code }}</a>
                    <span>/</span>
                    <span class="text-slate-300">Serah Terima Barang</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span>Serah Terima & Pengambilan Alat</span>
                    <span class="font-mono text-cyan-400 text-lg">({{ $rental->code }})</span>
                </h2>
            </div>
            <a href="{{ route('rentals.show', $rental) }}"
               class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        @if(session('error'))
            <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('rentals.pickup.process', $rental) }}" class="space-y-6">
            @csrf

            <!-- Grid: Info Pelanggan & Durasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Info Pelanggan -->
                <div class="p-5 rounded-2xl bg-slate-900/90 border border-slate-800">
                    <div class="flex items-center space-x-2 text-cyan-400 text-xs font-bold uppercase tracking-wider mb-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Informasi Penyewa / Pelanggan</span>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between py-1 border-b border-slate-800/80">
                            <span class="text-slate-400">Nama Lengkap</span>
                            <span class="font-semibold text-white">{{ $rental->customer->name }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/80">
                            <span class="text-slate-400">Nomor Induk Kependudukan (NIK)</span>
                            <span class="font-mono text-slate-200">{{ $rental->customer->identity_number }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/80">
                            <span class="text-slate-400">WhatsApp / HP</span>
                            <span class="font-mono text-emerald-400">{{ $rental->customer->phone }}</span>
                        </div>
                        <div class="flex justify-between py-1">
                            <span class="text-slate-400">Alamat</span>
                            <span class="text-slate-300 text-right max-w-[60%] truncate">{{ $rental->customer->address ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Periode & Keuangan -->
                <div class="p-5 rounded-2xl bg-slate-900/90 border border-slate-800">
                    <div class="flex items-center space-x-2 text-amber-400 text-xs font-bold uppercase tracking-wider mb-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Jadwal & Ringkasan Biaya</span>
                    </div>
                    @php
                        $duration = $rental->duration();
                        $remaining = max(0, (float) $rental->rental_total - (float) $rental->paid_amount);
                    @endphp
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between py-1 border-b border-slate-800/80">
                            <span class="text-slate-400">Periode Sewa</span>
                            <span class="font-medium text-slate-200">
                                {{ \Carbon\Carbon::parse($rental->start_date)->translatedFormat('d M Y') }} -
                                {{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('d M Y') }}
                                <span class="text-xs text-emerald-400 ml-1">({{ $duration }} hari)</span>
                            </span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/80">
                            <span class="text-slate-400">Total Biaya Sewa</span>
                            <span class="font-semibold text-white">Rp {{ number_format($rental->rental_total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/80">
                            <span class="text-slate-400">Uang Jaminan (Deposit)</span>
                            <span class="font-medium text-amber-400">Rp {{ number_format($rental->deposit, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-1 border-b border-slate-800/80">
                            <span class="text-slate-400">Sudah Dibayar (DP)</span>
                            <span class="font-medium text-emerald-400">Rp {{ number_format($rental->paid_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-1 font-bold">
                            <span class="text-slate-300">Sisa Tagihan yang Harus Dilunasi</span>
                            <span class="text-base {{ $remaining > 0 ? 'text-rose-400' : 'text-emerald-400' }}">
                                Rp {{ number_format($remaining, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Alat yang Diserahterimakan -->
            <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <h3 class="text-base font-bold text-white">Checklist Alat Serah Terima</h3>
                    </div>
                    <span class="text-xs text-slate-400">Pastikan seluruh fisik alat dicek dalam kondisi baik dan lengkap sebelum diserahkan</span>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-800/80 text-xs font-semibold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Kode & Nama Alat</th>
                                <th class="px-4 py-3 text-center">Jumlah Disewa</th>
                                <th class="px-4 py-3 text-right">Tarif / Hari</th>
                                <th class="px-4 py-3 text-right">Subtotal Sewa</th>
                                <th class="px-4 py-3 text-center">Kondisi Awal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 bg-slate-900/50">
                            @foreach($rental->items as $idx => $item)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-4 py-3 text-slate-500 font-mono">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-white">{{ $item->item->name }}</div>
                                        <div class="text-xs text-slate-400 font-mono">{{ $item->item->code }} &bull; {{ $item->item->category->name ?? 'Outdoor' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                                            {{ $item->quantity }} unit
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono text-slate-300">
                                        Rp {{ number_format($item->daily_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-medium text-emerald-400">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Baik & Lengkap
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Opsi Pembayaran Pelunasan Saat Serah Terima -->
            <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="text-base font-bold text-white">Pembayaran Saat Serah Terima</h3>
                    </div>
                    @if($remaining > 0)
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30">
                            Ada sisa tagihan Rp {{ number_format($remaining, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            Biaya Sewa Sudah Lunas
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="payment_amount" class="block text-xs font-semibold text-slate-300 mb-1">
                            Nominal Pembayaran Diterima Sekarang (Rp)
                        </label>
                        <input type="number"
                               name="payment_amount"
                               id="payment_amount"
                               min="0"
                               step="1000"
                               value="{{ old('payment_amount', $remaining > 0 ? $remaining : 0) }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white font-mono focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-sm">
                        <p class="text-xs text-slate-400 mt-1">Kosongkan atau isi 0 jika penyewa belum melunasi saat serah terima.</p>
                    </div>

                    <div>
                        <label for="payment_method" class="block text-xs font-semibold text-slate-300 mb-1">
                            Metode Pembayaran
                        </label>
                        <select name="payment_method"
                                id="payment_method"
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-sm">
                            <option value="tunai" {{ old('payment_method') === 'tunai' ? 'selected' : '' }}>Tunai di Basecamp</option>
                            <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Konfirmasi Serah Terima -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-800">
                <a href="{{ route('rentals.show', $rental) }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 shadow-lg shadow-cyan-900/30 transition transform active:scale-95">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Konfirmasi Serah Terima Alat (Status: Dipinjam)
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
