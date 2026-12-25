<x-app-layout>
    <x-slot name="title">Beli Perlengkapan Pendakian - Sagara Outdoor</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span>Formulir Pembelian Barang (Beli Putus)</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Pesan perlengkapan habis pakai untuk dimiliki langsung (tidak perlu dikembalikan dan tanpa biaya sewa harian).
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('shop.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold transition">
                    &larr; Katalog Barang Dijual
                </a>
                <a href="{{ route('my.purchases.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold transition">
                    Riwayat Pembelian
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6"
         x-data="{
            buyerName: @js(old('buyer_name', $customer->name ?? Auth::user()->name ?? '')),
            buyerPhone: @js(old('buyer_phone', $customer->phone ?? '')),
            paymentMethod: @js(old('payment_method', 'transfer')),
            itemsDatabase: @js($items->map(fn($i) => [
                'id' => $i->id,
                'name' => $i->name,
                'code' => $i->code,
                'size' => $i->size,
                'available_sizes' => $i->available_sizes,
                'price' => (float) $i->daily_price,
                'stock' => max(0, (int) $i->total_stock - (int) $i->damaged_stock),
            ])),
            selectedRows: [
                {
                    item_id: @js($prefillItemId ?? ''),
                    selected_size: '',
                    quantity: 1
                }
            ],

            init() {
                this.selectedRows.forEach((row, index) => {
                    if (row.item_id) {
                        const sizes = this.getItemSizes(row.item_id);
                        if (sizes.length === 1) {
                            this.selectedRows[index].selected_size = sizes[0];
                        }
                    }
                });
            },

            addRow() {
                this.selectedRows.push({ item_id: '', selected_size: '', quantity: 1 });
            },

            onItemChange(index) {
                const sizes = this.getItemSizes(this.selectedRows[index].item_id);
                this.selectedRows[index].selected_size = sizes.length === 1 ? sizes[0] : '';
            },

            getItemSizes(itemId) {
                const found = this.itemsDatabase.find(i => i.id == itemId);
                return found && Array.isArray(found.available_sizes) ? found.available_sizes : [];
            },

            removeRow(index) {
                if (this.selectedRows.length > 1) {
                    this.selectedRows.splice(index, 1);
                }
            },

            getItemPrice(itemId) {
                const found = this.itemsDatabase.find(i => i.id == itemId);
                return found ? found.price : 0;
            },

            getItemSubtotal(row) {
                const price = this.getItemPrice(row.item_id);
                const qty = parseInt(row.quantity) || 0;
                return price * qty;
            },

            get totalAmount() {
                return this.selectedRows.reduce((sum, row) => sum + this.getItemSubtotal(row), 0);
            },

            formatRupiah(number) {
                return 'Rp ' + Number(number).toLocaleString('id-ID');
            }
         }">

        <form method="POST" action="{{ route('my.purchases.store') }}" class="space-y-6">
            @csrf

            <!-- Data Pembeli -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="pb-4 border-b border-slate-800 mb-6">
                    <h3 class="text-base font-bold text-white flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                        <span>Data Pembeli</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Digunakan untuk identifikasi pesanan pembelian Anda saat pengambilan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="buyer_name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nama Lengkap Pembeli <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="buyer_name"
                               name="buyer_name"
                               x-model="buyerName"
                               required
                               placeholder="Nama Anda"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-amber-500 focus:border-amber-500">
                        @error('buyer_name')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="buyer_phone" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nomor WhatsApp Aktif <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="buyer_phone"
                               name="buyer_phone"
                               x-model="buyerPhone"
                               required
                               placeholder="08xxxxxxxxxx"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-amber-500 focus:border-amber-500">
                        @error('buyer_phone')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Pilihan Barang Dijual -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="pb-4 border-b border-slate-800 mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"></span>
                            <span>Pilih Barang yang Dibeli</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Barang yang dibeli menjadi hak milik pembeli dan langsung mengurangi stok.</p>
                    </div>
                </div>

                @error('items')
                    <div class="mb-4 p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-300">
                        {{ $message }}
                    </div>
                @enderror

                <div class="space-y-3">
                    <template x-for="(row, index) in selectedRows" :key="index">
                        <div class="flex flex-col sm:flex-row items-center gap-3 p-3.5 bg-slate-950/80 border border-slate-800 rounded-xl">
                            <div class="flex-1 w-full">
                                <select :name="`items[${index}][item_id]`"
                                        x-model="row.item_id"
                                        @change="onItemChange(index)"
                                        required
                                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:ring-amber-500 focus:border-amber-500">
                                    <option value="">-- Pilih Barang Dijual --</option>
                                    @foreach($items as $it)
                                        @php
                                            $ready = max(0, (int) $it->total_stock - (int) $it->damaged_stock);
                                        @endphp
                                        <option value="{{ $it->id }}" {{ $ready <= 0 ? 'disabled' : '' }}>
                                            [{{ $it->code }}] {{ $it->name }}{{ $it->size ? ' (Ukuran: '.$it->size.')' : '' }} &bull; Rp {{ number_format($it->daily_price, 0, ',', '.') }}/pcs (Stok: {{ $ready }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="w-full sm:w-44" x-show="getItemSizes(row.item_id).length > 0" style="display: none;">
                                <select :name="`items[${index}][selected_size]`"
                                        x-model="row.selected_size"
                                        :required="getItemSizes(row.item_id).length > 0"
                                        class="w-full bg-slate-900 border border-indigo-500/60 rounded-xl px-3 py-2 text-sm text-white font-semibold focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">-- Pilih Ukuran --</option>
                                    <template x-for="sz in getItemSizes(row.item_id)" :key="sz">
                                        <option :value="sz" x-text="'Ukuran: ' + sz"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="w-full sm:w-28 flex items-center space-x-2">
                                <input type="number"
                                       :name="`items[${index}][quantity]`"
                                       x-model.number="row.quantity"
                                       min="1"
                                       max="100"
                                       required
                                       class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white text-center font-bold focus:ring-amber-500 focus:border-amber-500">
                                <span class="text-xs text-slate-400">pcs</span>
                            </div>

                            <div class="w-full sm:w-36 text-right font-mono text-sm font-bold text-amber-400">
                                <span x-text="formatRupiah(getItemSubtotal(row))"></span>
                            </div>

                            <div>
                                <button type="button"
                                        @click="removeRow(index)"
                                        :disabled="selectedRows.length === 1"
                                        class="p-2 text-slate-500 hover:text-rose-400 disabled:opacity-30 disabled:cursor-not-allowed transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>

                    <div class="pt-2">
                        <button type="button"
                                @click="addRow()"
                                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-amber-300 bg-amber-950/40 border border-amber-500/30 hover:bg-amber-900/40 transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Barang Lain
                        </button>
                    </div>
                </div>
            </div>

            <!-- Metode Pembayaran & Ringkasan -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-3">
                                Metode Pembayaran <span class="text-rose-400">*</span>
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <label :class="paymentMethod === 'transfer'
                                            ? 'border-2 border-emerald-500 bg-emerald-500/15 ring-2 ring-emerald-500/30 shadow-lg shadow-emerald-950/30'
                                            : 'border-2 border-slate-700/80 bg-slate-950/80 hover:border-slate-500'"
                                       class="relative flex items-center justify-between p-4 rounded-xl cursor-pointer transition-all duration-150">
                                    <div class="flex items-center space-x-3">
                                        <input type="radio" name="payment_method" value="transfer" x-model="paymentMethod" class="sr-only">
                                        <span :class="paymentMethod === 'transfer' ? 'border-emerald-400 bg-emerald-500 text-white' : 'border-slate-600 bg-slate-900'"
                                              class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition">
                                            <svg x-show="paymentMethod === 'transfer'" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <div>
                                            <span :class="paymentMethod === 'transfer' ? 'text-emerald-300' : 'text-slate-200'"
                                                  class="block text-sm font-bold">QRIS</span>
                                            <span class="block text-[11px] text-slate-400">Scan QR di konter / WA</span>
                                        </div>
                                    </div>
                                    <span x-show="paymentMethod === 'transfer'"
                                          class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-emerald-500 text-white tracking-wider">
                                        Dipilih
                                    </span>
                                </label>

                                <label :class="paymentMethod === 'tunai'
                                            ? 'border-2 border-emerald-500 bg-emerald-500/15 ring-2 ring-emerald-500/30 shadow-lg shadow-emerald-950/30'
                                            : 'border-2 border-slate-700/80 bg-slate-950/80 hover:border-slate-500'"
                                       class="relative flex items-center justify-between p-4 rounded-xl cursor-pointer transition-all duration-150">
                                    <div class="flex items-center space-x-3">
                                        <input type="radio" name="payment_method" value="tunai" x-model="paymentMethod" class="sr-only">
                                        <span :class="paymentMethod === 'tunai' ? 'border-emerald-400 bg-emerald-500 text-white' : 'border-slate-600 bg-slate-900'"
                                              class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition">
                                            <svg x-show="paymentMethod === 'tunai'" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <div>
                                            <span :class="paymentMethod === 'tunai' ? 'text-emerald-300' : 'text-slate-200'"
                                                  class="block text-sm font-bold">Tunai di Basecamp</span>
                                            <span class="block text-[11px] text-slate-400">Bayar cash saat ambil barang</span>
                                        </div>
                                    </div>
                                    <span x-show="paymentMethod === 'tunai'"
                                          class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-emerald-500 text-white tracking-wider">
                                        Dipilih
                                    </span>
                                </label>
                            </div>

                            <!-- Foto QRIS Resmi saat metode QRIS dipilih -->
                            <div x-show="paymentMethod === 'transfer'" x-transition class="mt-3">
                                <x-qris-payment-box :compact="true" title="Scan QRIS Resmi Sagara Outdoor" />
                            </div>
                        </div>

                        <div>
                            <label for="notes" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                                Catatan Pesanan (Opsional)
                            </label>
                            <textarea id="notes"
                                      name="notes"
                                      rows="2"
                                      placeholder="Contoh: Ambil barang sore hari..."
                                      class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-amber-500 focus:border-amber-500">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Summary Box -->
                    <div class="bg-slate-950/90 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between space-y-5">
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ringkasan Pembelian</h4>

                            <div class="flex justify-between text-xs text-slate-300">
                                <span>Jenis Transaksi</span>
                                <span class="font-bold text-amber-400">Beli Putus (Milik Sendiri)</span>
                            </div>

                            <div class="pt-3 border-t border-slate-800 flex justify-between items-baseline">
                                <span class="text-sm font-bold text-white">Total Harga Beli</span>
                                <span class="text-2xl font-extrabold text-amber-400 font-mono" x-text="formatRupiah(totalAmount)"></span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-3.5 px-6 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-sm shadow-xl shadow-amber-950/40 transition flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Buat Pesanan Pembelian
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
