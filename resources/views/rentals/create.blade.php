<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('rentals.index') }}" class="hover:text-emerald-400 transition">Transaksi Sewa</a>
                    <span>/</span>
                    <span class="text-slate-300">Buat Booking Baru</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    Form Booking Persewaan Alat
                </h2>
            </div>
            <a href="{{ route('rentals.index') }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    @php
        $itemsForJs = $items->map(function ($it) {
            return [
                'id' => $it->id,
                'name' => $it->name,
                'code' => $it->code,
                'size' => $it->size,
                'available_sizes' => $it->available_sizes,
                'daily_price' => (float) $it->daily_price,
                'total_stock' => (int) $it->total_stock,
                'damaged_stock' => (int) $it->damaged_stock,
            ];
        })->values();
    @endphp

    <div class="max-w-5xl mx-auto"
         x-data="{
             startDate: '{{ old('start_date', date('Y-m-d')) }}',
             endDate: '{{ old('end_date', date('Y-m-d', strtotime('+2 days'))) }}',
             items: [
                 { item_id: '', selected_size: '', quantity: 1, daily_price: 0, stock: 0 }
             ],
             itemList: {{ Js::from($itemsForJs) }},
             deposit: {{ old('deposit', 0) }},
             initialPayment: {{ old('initial_payment', 0) }},
             paymentMethod: '{{ old('payment_method', 'tunai') }}',
             availabilityNotice: '',
             isChecking: false,

             get duration() {
                 if (!this.startDate || !this.endDate) return 1;
                 const start = new Date(this.startDate);
                 const end = new Date(this.endDate);
                 const diffTime = end - start;
                 const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));
                 return diffDays >= 1 ? diffDays : 1;
             },

             addItem() {
                 this.items.push({ item_id: '', selected_size: '', quantity: 1, daily_price: 0, stock: 0 });
             },

             removeItem(index) {
                 if (this.items.length > 1) {
                     this.items.splice(index, 1);
                 }
             },

             getItemSizes(itemId) {
                 const selected = this.itemList.find(i => i.id == itemId);
                 return selected && Array.isArray(selected.available_sizes) ? selected.available_sizes : [];
             },

             onItemChange(index) {
                 const id = this.items[index].item_id;
                 const selected = this.itemList.find(i => i.id == id);
                 if (selected) {
                     this.items[index].daily_price = parseFloat(selected.daily_price);
                     this.items[index].stock = selected.total_stock - selected.damaged_stock;
                     const sizes = Array.isArray(selected.available_sizes) ? selected.available_sizes : [];
                     this.items[index].selected_size = sizes.length === 1 ? sizes[0] : '';
                 } else {
                     this.items[index].daily_price = 0;
                     this.items[index].stock = 0;
                     this.items[index].selected_size = '';
                 }
             },

             get totalRental() {
                 let total = 0;
                 const days = this.duration;
                 this.items.forEach(row => {
                     const price = parseFloat(row.daily_price) || 0;
                     const qty = parseInt(row.quantity) || 0;
                     total += (price * qty * days);
                 });
                 return total;
             },

             formatRupiah(val) {
                 return 'Rp ' + (new Intl.NumberFormat('id-ID').format(val || 0));
             },

             async checkStockOnline() {
                 const validItems = this.items.filter(i => i.item_id && i.quantity > 0);
                 if (validItems.length === 0 || !this.startDate || !this.endDate) return;

                 this.isChecking = true;
                 this.availabilityNotice = '';

                 try {
                     const res = await fetch('{{ route('rentals.check-availability') }}', {
                         method: 'POST',
                         headers: {
                             'Content-Type': 'application/json',
                             'X-CSRF-TOKEN': '{{ csrf_token() }}'
                         },
                         body: JSON.stringify({
                             start_date: this.startDate,
                             end_date: this.endDate,
                             items: validItems
                         })
                     });
                     const data = await res.json();
                     if (!data.is_available) {
                         this.availabilityNotice = data.errors.join(' ');
                     } else {
                         this.availabilityNotice = 'Seluruh alat yang dipilih tersedia untuk rentang tanggal ini.';
                     }
                 } catch (e) {
                     console.error(e);
                 } finally {
                     this.isChecking = false;
                 }
             }
         }">

        <form method="POST" action="{{ route('rentals.store') }}" class="space-y-6">
            @csrf

            <!-- Section 1: Customer & Date Range -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm space-y-5">
                <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 pb-2 border-b border-slate-800 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Data Penyewa & Jadwal Sewa
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-1">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="customer_id" class="block text-xs uppercase font-semibold tracking-wider text-slate-300">
                                Pilih Pelanggan <span class="text-rose-400">*</span>
                            </label>
                            <a href="{{ route('customers.create') }}" target="_blank" class="text-[11px] text-emerald-400 hover:underline">
                                + Daftar Baru
                            </a>
                        </div>
                        <select id="customer_id"
                                name="customer_id"
                                required
                                class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                            <option value="">-- Pilih Penyewa --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }} ({{ $c->phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="start_date" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Tanggal Mulai Sewa <span class="text-rose-400">*</span>
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               x-model="startDate"
                               @change="checkStockOnline()"
                               required
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Tanggal Selesai Sewa <span class="text-rose-400">*</span>
                        </label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               x-model="endDate"
                               @change="checkStockOnline()"
                               required
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="flex items-center space-x-3 p-3 rounded-xl bg-slate-800/60 border border-slate-700/60 text-xs text-slate-300">
                    <span class="font-semibold text-white">Lama Sewa:</span>
                    <span class="px-2.5 py-0.5 rounded-lg bg-emerald-500/20 text-emerald-300 font-bold" x-text="duration + ' Hari'"></span>
                    <span class="text-slate-500 text-[11px]">&bull; Tarif dihitung: Tarif Harian &times; Qty &times; Lama Sewa</span>
                </div>
            </div>

            <!-- Section 2: Multi-Item Selection -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Daftar Alat Pendakian yang Disewa
                    </h3>
                    <button type="button"
                            @click="addItem()"
                            class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold text-emerald-300 bg-emerald-500/10 border border-emerald-500/30 hover:bg-emerald-500/20 transition">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Baris Alat
                    </button>
                </div>

                <!-- Availability Notice Banner -->
                <div x-show="availabilityNotice"
                     :class="availabilityNotice.includes('tidak mencukupi') ? 'p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs' : 'p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs'"
                     style="display: none;">
                    <div class="flex items-center space-x-2">
                        <span x-text="availabilityNotice"></span>
                    </div>
                </div>

                <!-- Dynamic Item Rows -->
                <div class="space-y-3">
                    <template x-for="(row, index) in items" :key="index">
                        <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700/80 flex flex-col md:flex-row items-center gap-3">
                            <div class="w-full md:flex-1">
                                <label class="block text-[11px] uppercase font-semibold text-slate-400 mb-1">
                                    Pilih Alat Pendakian
                                </label>
                                <select :name="'items[' + index + '][item_id]'"
                                        x-model="row.item_id"
                                        @change="onItemChange(index); checkStockOnline();"
                                        required
                                        class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-sm text-white focus:outline-none focus:border-emerald-500">
                                    <option value="">-- Pilih Item Alat --</option>
                                    <template x-for="item in itemList" :key="item.id">
                                        <option :value="item.id" x-text="item.name + (item.size ? ' [Ukuran: ' + item.size + ']' : '') + ' (' + item.code + ') - ' + formatRupiah(item.daily_price) + '/hari'"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="w-full md:w-40" x-show="getItemSizes(row.item_id).length > 0" style="display: none;">
                                <label class="block text-[11px] uppercase font-semibold text-indigo-300 mb-1">
                                    Pilih Ukuran *
                                </label>
                                <select :name="'items[' + index + '][selected_size]'"
                                        x-model="row.selected_size"
                                        :required="getItemSizes(row.item_id).length > 0"
                                        class="w-full px-3 py-2 bg-slate-900 border border-indigo-500/60 rounded-lg text-sm text-white font-semibold focus:outline-none focus:border-indigo-500">
                                    <option value="">-- Ukuran --</option>
                                    <template x-for="sz in getItemSizes(row.item_id)" :key="sz">
                                        <option :value="sz" x-text="sz"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="w-full md:w-32">
                                <label class="block text-[11px] uppercase font-semibold text-slate-400 mb-1">
                                    Jumlah (Unit)
                                </label>
                                <input type="number"
                                       :name="'items[' + index + '][quantity]'"
                                       x-model.number="row.quantity"
                                       @input="checkStockOnline()"
                                       min="1"
                                       required
                                       class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-sm text-white focus:outline-none focus:border-emerald-500">
                            </div>

                            <div class="w-full md:w-44 text-right">
                                <span class="block text-[11px] uppercase font-semibold text-slate-400 mb-1">Subtotal</span>
                                <span class="text-sm font-bold text-emerald-400"
                                      x-text="formatRupiah((row.daily_price || 0) * (row.quantity || 0) * duration)">
                                </span>
                            </div>

                            <div class="w-full md:w-auto pt-2 md:pt-4 flex justify-end">
                                <button type="button"
                                        @click="removeItem(index)"
                                        :disabled="items.length === 1"
                                        :class="items.length === 1 ? 'opacity-30 cursor-not-allowed' : 'text-rose-400 hover:text-rose-300 hover:bg-rose-500/10'"
                                        class="p-2 rounded-lg transition"
                                        title="Hapus baris alat">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Grand Total Calculation Card -->
                <div class="p-4 rounded-xl bg-slate-800 border border-slate-700 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div>
                        <span class="text-xs uppercase font-bold text-slate-400">Total Biaya Sewa:</span>
                        <p class="text-xs text-slate-500">Dihitung otomatis untuk <span x-text="duration"></span> hari sewa</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-black text-emerald-400" x-text="formatRupiah(totalRental)"></span>
                    </div>
                </div>
            </div>

            <!-- Section 3: Payment & Deposit -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 pb-2 border-b border-slate-800 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Uang Muka (DP), Deposit, & Metode Pembayaran
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="initial_payment" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Uang Muka / Bayar Awal (Rp)
                        </label>
                        <input type="number"
                               id="initial_payment"
                               name="initial_payment"
                               x-model.number="initialPayment"
                               min="0"
                               step="1000"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <span class="text-[11px] text-slate-500 mt-1 block">Jika ada DP, otomatis berstatus dikonfirmasi</span>
                    </div>

                    <div>
                        <label for="deposit" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Uang Deposit / Jaminan (Rp)
                        </label>
                        <input type="number"
                               id="deposit"
                               name="deposit"
                               x-model.number="deposit"
                               min="0"
                               step="5000"
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        <span class="text-[11px] text-slate-500 mt-1 block">Jaminan uang fisik (dikembalikan saat selesai)</span>
                    </div>

                    <div>
                        <label for="payment_method" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Metode Pembayaran <span class="text-rose-400">*</span>
                        </label>
                        <select id="payment_method"
                                name="payment_method"
                                x-model="paymentMethod"
                                required
                                class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                            <option value="tunai" {{ old('payment_method') === 'tunai' ? 'selected' : '' }}>Tunai di Basecamp</option>
                            <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <div class="md:col-span-3" x-show="paymentMethod === 'transfer'" x-transition style="display: none;">
                        <x-qris-payment-box :compact="true" title="Scan QRIS Sagara Outdoor" />
                    </div>

                    <div class="md:col-span-3">
                        <label for="notes" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Catatan Sewa (Opsional)
                        </label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="2"
                                  placeholder="Contoh: Rencana pendakian Gunung Butak via Sirah Kencong..."
                                  class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-800">
                <a href="{{ route('rentals.index') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                    Simpan Transaksi Sewa
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
