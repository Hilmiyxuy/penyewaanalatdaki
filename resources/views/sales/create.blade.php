<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('sales.index') }}" class="hover:text-amber-400 transition">Penjualan Barang</a>
                    <span>/</span>
                    <span class="text-slate-300">Catat Penjualan</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white">
                    Kasir Penjualan Barang (Beli Putus)
                </h2>
            </div>
            <a href="{{ route('sales.index') }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-4"
         x-data="{
            customerId: '{{ old('customer_id', '') }}',
            buyerName: @js(old('buyer_name', '')),
            buyerPhone: @js(old('buyer_phone', '')),
            paymentMethod: @js(old('payment_method', 'tunai')),
            customers: @js($customers->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'phone' => $c->phone])),
            itemList: @js($items->map(fn($i) => [
                'id' => $i->id,
                'name' => $i->name,
                'code' => $i->code,
                'size' => $i->size,
                'available_sizes' => $i->available_sizes,
                'price' => (float) $i->daily_price,
                'stock' => max(0, (int) $i->total_stock - (int) $i->damaged_stock),
            ])),
            rows: [
                { item_id: @js($prefillItemId ?? ''), selected_size: '', quantity: 1 }
            ],

            init() {
                this.rows.forEach((r, idx) => {
                    if (r.item_id) {
                        const sizes = this.getItemSizes(r.item_id);
                        if (sizes.length === 1) {
                            this.rows[idx].selected_size = sizes[0];
                        }
                    }
                });
            },

            onCustomerSelect() {
                const found = this.customers.find(c => c.id == this.customerId);
                if (found) {
                    this.buyerName = found.name;
                    this.buyerPhone = found.phone || '';
                }
            },

            addRow() {
                this.rows.push({ item_id: '', selected_size: '', quantity: 1 });
            },

            onItemChange(idx) {
                const sizes = this.getItemSizes(this.rows[idx].item_id);
                this.rows[idx].selected_size = sizes.length === 1 ? sizes[0] : '';
            },

            getItemSizes(itemId) {
                const found = this.itemList.find(i => i.id == itemId);
                return found && Array.isArray(found.available_sizes) ? found.available_sizes : [];
            },

            removeRow(idx) {
                if (this.rows.length > 1) {
                    this.rows.splice(idx, 1);
                }
            },

            getSubtotal(row) {
                const item = this.itemList.find(i => i.id == row.item_id);
                if (!item) return 0;
                return item.price * (parseInt(row.quantity) || 0);
            },

            get totalAmount() {
                return this.rows.reduce((sum, r) => sum + this.getSubtotal(r), 0);
            },

            formatRupiah(val) {
                return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
            }
         }">

        <form method="POST" action="{{ route('sales.store') }}" class="space-y-6">
            @csrf

            <!-- Data Pembeli -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400 border-b border-slate-800 pb-2">
                    Informasi Pembeli
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">
                            Pelanggan Terdaftar (Opsional)
                        </label>
                        <select name="customer_id"
                                x-model="customerId"
                                @change="onCustomerSelect()"
                                class="w-full px-3 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:border-amber-500">
                            <option value="">-- Pembeli Umum / Walk-in --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">
                            Nama Pembeli <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               name="buyer_name"
                               x-model="buyerName"
                               required
                               placeholder="Nama pembeli..."
                               class="w-full px-3 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:border-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase text-slate-300 mb-1.5">
                            No. WhatsApp (Opsional)
                        </label>
                        <input type="text"
                               name="buyer_phone"
                               x-model="buyerPhone"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-3 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:border-amber-500">
                    </div>
                </div>
            </div>

            <!-- Daftar Barang -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-800 pb-2">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400">
                        Barang Dijual
                    </h3>
                    <button type="button"
                            @click="addRow()"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold text-amber-300 bg-amber-500/10 border border-amber-500/30 hover:bg-amber-500/20 transition">
                        + Tambah Baris
                    </button>
                </div>

                @error('items')
                    <p class="text-xs text-rose-400">{{ $message }}</p>
                @enderror

                <div class="space-y-3">
                    <template x-for="(row, idx) in rows" :key="idx">
                        <div class="p-4 rounded-xl bg-slate-800/70 border border-slate-700 flex flex-col sm:flex-row items-center gap-3">
                            <div class="w-full sm:flex-1">
                                <select :name="`items[${idx}][item_id]`"
                                        x-model="row.item_id"
                                        @change="onItemChange(idx)"
                                        required
                                        class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-sm text-white focus:border-amber-500">
                                    <option value="">-- Pilih Barang Dijual --</option>
                                    @foreach($items as $it)
                                        @php $ready = max(0, (int)$it->total_stock - (int)$it->damaged_stock); @endphp
                                        <option value="{{ $it->id }}">
                                            [{{ $it->code }}] {{ $it->name }}{{ $it->size ? ' (Ukuran: '.$it->size.')' : '' }} - Rp {{ number_format($it->daily_price, 0, ',', '.') }}/pcs (Stok: {{ $ready }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="w-full sm:w-40" x-show="getItemSizes(row.item_id).length > 0" style="display: none;">
                                <select :name="`items[${idx}][selected_size]`"
                                        x-model="row.selected_size"
                                        :required="getItemSizes(row.item_id).length > 0"
                                        class="w-full px-3 py-2 bg-slate-900 border border-indigo-500/60 rounded-lg text-sm text-white font-semibold focus:border-indigo-500">
                                    <option value="">-- Pilih Ukuran --</option>
                                    <template x-for="sz in getItemSizes(row.item_id)" :key="sz">
                                        <option :value="sz" x-text="'Ukuran: ' + sz"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="w-full sm:w-28 flex items-center space-x-2">
                                <input type="number"
                                       :name="`items[${idx}][quantity]`"
                                       x-model.number="row.quantity"
                                       min="1"
                                       required
                                       class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-sm text-white text-center font-bold">
                                <span class="text-xs text-slate-400">pcs</span>
                            </div>

                            <div class="w-full sm:w-32 text-right font-mono font-bold text-amber-400 text-sm" x-text="formatRupiah(getSubtotal(row))"></div>

                            <button type="button"
                                    @click="removeRow(idx)"
                                    :disabled="rows.length === 1"
                                    class="p-1.5 text-slate-400 hover:text-rose-400 disabled:opacity-30">
                                &times;
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Pembayaran -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center space-x-2 text-sm text-slate-200 cursor-pointer">
                            <input type="radio" name="payment_method" value="tunai" x-model="paymentMethod" class="text-amber-500">
                            <span>Tunai</span>
                        </label>
                        <label class="flex items-center space-x-2 text-sm text-slate-200 cursor-pointer">
                            <input type="radio" name="payment_method" value="transfer" x-model="paymentMethod" class="text-amber-500">
                            <span>QRIS</span>
                        </label>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <span class="text-xs text-slate-400 block">Total Bayar (Lunas)</span>
                            <span class="text-2xl font-extrabold font-mono text-amber-400" x-text="formatRupiah(totalAmount)"></span>
                        </div>

                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-sm font-bold shadow-lg shadow-amber-900/30 transition">
                            Simpan &amp; Selesaikan Penjualan
                        </button>
                    </div>
                </div>

                <div x-show="paymentMethod === 'transfer'" x-transition style="display: none;">
                    <x-qris-payment-box :compact="true" title="Scan QRIS untuk Pembayaran Pembeli" />
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
