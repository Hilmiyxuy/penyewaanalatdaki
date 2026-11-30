<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('rentals.index') }}" class="hover:text-emerald-400 transition">Transaksi Sewa</a>
                    <span>/</span>
                    <a href="{{ route('rentals.show', $rental) }}" class="hover:text-emerald-400 transition font-mono">{{ $rental->code }}</a>
                    <span>/</span>
                    <span class="text-slate-300">Pengembalian Alat</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span>Pemeriksaan & Pengembalian Alat</span>
                    <span class="font-mono text-emerald-400 text-lg">({{ $rental->code }})</span>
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

    @php
        $duration = $rental->duration();
        $unpaidRental = max(0, (float) $rental->rental_total - (float) $rental->paid_amount);
        $lateFee = (float) $lateFeeInfo['late_fee'];
        $deposit = (float) $rental->deposit;

        // Siapkan initial items json untuk Alpine.js reactive calculator
        $itemsData = $rental->items->map(function($i) use ($settings) {
            return [
                'id' => $i->item_id,
                'name' => $i->item->name,
                'quantity' => (int) $i->quantity,
                'replacement_value' => (float) $i->item->replacement_value,
                'condition' => 'baik',
                'damage_rate' => 0,
            ];
        })->values()->toArray();
    @endphp

    <div class="py-6 space-y-6"
         x-data="{
             rates: {
                 baik: 0,
                 rusak_ringan: {{ $settings['damage_light_percent'] }},
                 rusak_berat: {{ $settings['damage_heavy_percent'] }},
                 hilang: {{ $settings['lost_percent'] }}
             },
             items: {{ json_encode($itemsData) }},
             lateFee: {{ $lateFee }},
             unpaidRental: {{ $unpaidRental }},
             deposit: {{ $deposit }},
             settlementAmount: 0,
             refundDepositAmount: {{ $deposit }},
             paymentMethod: 'tunai',

             getItemDamageFee(item) {
                 const rate = this.rates[item.condition] || 0;
                 return (rate / 100) * item.replacement_value * item.quantity;
             },

             get totalDamageFee() {
                 return this.items.reduce((sum, item) => sum + this.getItemDamageFee(item), 0);
             },

             get totalExtraCharges() {
                 return this.lateFee + this.totalDamageFee;
             },

             get totalOutstanding() {
                 return this.unpaidRental + this.totalExtraCharges;
             },

             recalculateAmounts() {
                 const outstanding = this.totalOutstanding;
                 if (this.deposit >= outstanding) {
                     // Deposit mencukupi untuk menutup denda & sisa tagihan
                     this.settlementAmount = 0;
                     this.refundDepositAmount = this.deposit - outstanding;
                 } else {
                     // Deposit tidak mencukupi, ada sisa yang harus dibayar tunai/transfer oleh penyewa
                     this.settlementAmount = outstanding - this.deposit;
                     this.refundDepositAmount = 0;
                 }
             },

             init() {
                 this.recalculateAmounts();
             }
         }">

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm space-y-1">
                <div class="font-bold flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Terjadi kesalahan saat memproses pengembalian:</span>
                </div>
                <ul class="list-disc list-inside text-xs pl-2 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('rentals.return.process', $rental) }}" class="space-y-6">
            @csrf

            <!-- Ringkasan Transaksi & Keterlambatan -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Data Penyewa -->
                <div class="p-5 rounded-2xl bg-slate-900/90 border border-slate-800">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Penyewa</p>
                    <p class="text-base font-bold text-white">{{ $rental->customer->name }}</p>
                    <p class="text-xs text-slate-400 font-mono mt-0.5">NIK: {{ $rental->customer->identity_number }}</p>
                    <p class="text-xs text-emerald-400 font-mono mt-0.5">WA: {{ $rental->customer->phone }}</p>
                </div>

                <!-- Durasi & Waktu Kembali -->
                <div class="p-5 rounded-2xl bg-slate-900/90 border border-slate-800">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Jadwal Sewa & Pengembalian</p>
                    <div class="text-xs space-y-1 text-slate-300">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Jadwal Selesai:</span>
                            <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Waktu Pengembalian:</span>
                            <span class="font-semibold text-cyan-400">{{ \Carbon\Carbon::now()->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Durasi Terjadwal:</span>
                            <span class="font-mono">{{ $duration }} Hari</span>
                        </div>
                    </div>
                </div>

                <!-- Status Keterlambatan -->
                <div class="p-5 rounded-2xl {{ $lateFeeInfo['days_late'] > 0 ? 'bg-amber-500/10 border-amber-500/30' : 'bg-slate-900/90 border-slate-800' }} border">
                    <p class="text-xs font-bold uppercase tracking-wider {{ $lateFeeInfo['days_late'] > 0 ? 'text-amber-400' : 'text-slate-400' }} mb-3">
                        Status Keterlambatan
                    </p>
                    @if($lateFeeInfo['days_late'] > 0)
                        <div class="space-y-1">
                            <div class="flex items-center space-x-2 text-amber-300 font-bold text-base">
                                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Terlambat {{ $lateFeeInfo['days_late'] }} Hari</span>
                            </div>
                            <p class="text-xs text-slate-300">
                                Tarif denda harian: Rp {{ number_format($lateFeeInfo['daily_rate'], 0, ',', '.') }} &bull; Pengali: {{ $lateFeeInfo['multiplier'] }}x
                            </p>
                            <p class="text-sm font-bold text-amber-400 font-mono pt-1">
                                Denda Telat: Rp {{ number_format($lateFeeInfo['late_fee'], 0, ',', '.') }}
                            </p>
                        </div>
                    @else
                        <div class="flex items-center space-x-2 text-emerald-400 font-semibold text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Tepat Waktu (Tidak Ada Denda Keterlambatan)</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tabel Pemeriksaan Kondisi Fisik Alat -->
            <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            <span>Pemeriksaan Kondisi Fisik Setiap Alat</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Aturan denda kerusakan: Rusak Ringan ({{ $settings['damage_light_percent'] }}%), Rusak Berat ({{ $settings['damage_heavy_percent'] }}%), Hilang ({{ $settings['lost_percent'] }}% dari Nilai Penggantian)
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-800">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-800/80 text-xs font-semibold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Nama Alat & Spesifikasi</th>
                                <th class="px-4 py-3 text-center">Qty Disewa</th>
                                <th class="px-4 py-3 text-right">Nilai Penggantian</th>
                                <th class="px-4 py-3 text-center">Qty Kembali</th>
                                <th class="px-4 py-3">Kondisi Alat Saat Kembali</th>
                                <th class="px-4 py-3 text-right">Denda Kerusakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 bg-slate-900/50">
                            @foreach($rental->items as $idx => $rentalItem)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-white">{{ $rentalItem->item->name }}</div>
                                        <div class="text-xs text-slate-400 font-mono">{{ $rentalItem->item->code }} &bull; {{ $rentalItem->item->category->name ?? 'Outdoor' }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-slate-200">
                                        {{ $rentalItem->quantity }} unit
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono text-slate-400 text-xs">
                                        Rp {{ number_format($rentalItem->item->replacement_value, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center w-28">
                                        <input type="number"
                                               name="items[{{ $rentalItem->item_id }}][returned_quantity]"
                                               x-model.number="items[{{ $idx }}].quantity"
                                               @change="recalculateAmounts()"
                                               min="1"
                                               max="{{ $rentalItem->quantity }}"
                                               class="w-20 px-2.5 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-white font-mono text-center text-xs focus:ring-1 focus:ring-emerald-500">
                                    </td>
                                    <td class="px-4 py-3 w-56">
                                        <select name="items[{{ $rentalItem->item_id }}][condition]"
                                                x-model="items[{{ $idx }}].condition"
                                                @change="recalculateAmounts()"
                                                class="w-full px-3 py-1.5 rounded-lg bg-slate-800 border border-slate-700 text-white text-xs focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                            <option value="baik">Kondisi Baik (0%)</option>
                                            <option value="rusak_ringan">Rusak Ringan ({{ $settings['damage_light_percent'] }}%)</option>
                                            <option value="rusak_berat">Rusak Berat ({{ $settings['damage_heavy_percent'] }}%)</option>
                                            <option value="hilang">Hilang ({{ $settings['lost_percent'] }}%)</option>
                                        </select>
                                    </td>
                                    <td class="px-4 py-3 text-right font-mono font-medium text-xs">
                                        <span :class="getItemDamageFee(items[{{ $idx }}]) > 0 ? 'text-rose-400 font-bold' : 'text-slate-400'"
                                              x-text="'Rp ' + getItemDamageFee(items[{{ $idx }}]).toLocaleString('id-ID')">
                                            Rp 0
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-800/60 font-semibold text-xs text-slate-300 border-t border-slate-800">
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-right uppercase tracking-wider text-slate-400">Total Denda Kerusakan:</td>
                                <td class="px-4 py-3 text-right font-mono text-sm text-rose-400"
                                    x-text="'Rp ' + totalDamageFee.toLocaleString('id-ID')">
                                    Rp 0
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Rekapitulasi Keuangan & Settlement Kasir -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Rincian Kalkulasi Akhir -->
                <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 space-y-3">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-300 border-b border-slate-800 pb-2">
                        Rincian Tagihan & Deposit
                    </h3>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between py-1 text-slate-300">
                            <span>Sisa Biaya Sewa Pokok Belum Lunas</span>
                            <span class="font-mono">Rp {{ number_format($unpaidRental, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between py-1 text-slate-300">
                            <span>Denda Keterlambatan</span>
                            <span class="font-mono {{ $lateFee > 0 ? 'text-amber-400 font-bold' : 'text-slate-400' }}">
                                Rp {{ number_format($lateFee, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between py-1 text-slate-300">
                            <span>Denda Kerusakan / Hilang</span>
                            <span class="font-mono text-rose-400 font-bold" x-text="'Rp ' + totalDamageFee.toLocaleString('id-ID')">Rp 0</span>
                        </div>
                        <div class="flex justify-between py-1 text-amber-400 font-medium border-t border-slate-800/80 pt-2">
                            <span>Deposit / Uang Jaminan Tersimpan</span>
                            <span class="font-mono">Rp {{ number_format($deposit, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700/80 mt-4">
                        <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                            <span>Status Neraca Akhir:</span>
                            <span class="font-bold text-white" x-text="deposit >= totalOutstanding ? 'Deposit Menutup Tagihan' : 'Penyewa Masih Perlu Bayar'"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-white">Total Kewajiban Denda & Tunggakan:</span>
                            <span class="text-base font-extrabold text-white font-mono" x-text="'Rp ' + totalOutstanding.toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>

                <!-- Input Pembayaran Pelunasan / Pengembalian Deposit -->
                <div class="p-6 rounded-2xl bg-slate-900/90 border border-slate-800 space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 border-b border-slate-800 pb-2">
                        Penyelesaian Kasir (Settlement)
                    </h3>

                    <div class="space-y-4">
                        <!-- Jika ada kekurangan yang harus dibayarkan penyewa -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">
                                Pelunasan / Denda Diterima Dari Penyewa (Rp)
                            </label>
                            <input type="number"
                                   name="settlement_amount"
                                   x-model.number="settlementAmount"
                                   min="0"
                                   step="500"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white font-mono text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                            <p class="text-xs text-slate-400 mt-1">
                                Nominal kas yang diterima dari penyewa untuk menutup sisa sewa dan denda (setelah memperhitungkan deposit).
                            </p>
                        </div>

                        <!-- Jika ada sisa deposit yang dikembalikan ke penyewa -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">
                                Deposit Dikembalikan ke Penyewa (Rp)
                            </label>
                            <input type="number"
                                   name="refund_deposit_amount"
                                   x-model.number="refundDepositAmount"
                                   min="0"
                                   max="{{ $deposit }}"
                                   step="500"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-amber-300 font-mono text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                            <p class="text-xs text-slate-400 mt-1">
                                Sisa deposit yang dikembalikan ke penyewa (jika tidak ada pemotongan atau ada sisa).
                            </p>
                        </div>

                        <!-- Metode Bayar -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1">
                                Metode Pembayaran
                            </label>
                            <select name="method"
                                    x-model="paymentMethod"
                                    class="w-full px-4 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                <option value="tunai">Tunai di Basecamp</option>
                                <option value="transfer">QRIS</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Submit Pengembalian -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-800">
                <a href="{{ route('rentals.show', $rental) }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-900/30 transition transform active:scale-95">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Selesaikan Pengembalian & Perbarui Stok
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
