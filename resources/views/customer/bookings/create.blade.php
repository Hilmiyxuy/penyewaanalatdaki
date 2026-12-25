<x-app-layout>
    <x-slot name="title">Booking Sewa Mandiri - Sagara Outdoor</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Formulir Booking Sewa Mandiri</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Isi jadwal pendakian, pilih peralatan gunung yang dibutuhkan, dan dapatkan konfirmasi booking instan.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold shadow transition">
                    <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Katalog Alat
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $rawItems = $items->map(function ($it) {
            return [
                'id' => $it->id,
                'name' => $it->name,
                'code' => $it->code,
                'daily_price' => (float) $it->daily_price,
                'total_stock' => (int) $it->total_stock,
                'category' => $it->category?->name ?? 'Outdoor',
                'available_sizes' => $it->available_sizes,
            ];
        })->values();
    @endphp

    <div class="py-6 max-w-5xl mx-auto"
         x-data="{
            customerName: '{{ old('name', '') }}',
            customerIdentity: '{{ old('identity_number', '') }}',
            customerPhone: '{{ old('phone', '') }}',
            customerAddress: '{{ old('address', '') }}',
            startDate: '{{ old('start_date', $prefill['start_date'] ?? '') }}',
            endDate: '{{ old('end_date', $prefill['end_date'] ?? '') }}',
            paymentMethod: '{{ old('payment_method', 'transfer') }}',
            itemsDatabase: {{ Js::from($rawItems) }},
            selectedRows: [
                @if($prefill['item_id'])
                    { item_id: '{{ $prefill['item_id'] }}', selected_size: '', quantity: {{ $prefill['quantity'] }} }
                @else
                    { item_id: '', selected_size: '', quantity: 1 }
                @endif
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

            get duration() {
                if (!this.startDate || !this.endDate) return 0;
                const start = new Date(this.startDate);
                const end = new Date(this.endDate);
                if (end < start) return 0;
                const diffTime = Math.abs(end - start);
                const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));
                return diffDays >= 1 ? diffDays : 1;
            },

            getItemPrice(itemId) {
                const found = this.itemsDatabase.find(i => i.id == itemId);
                return found ? found.daily_price : 0;
            },

            getItemSubtotal(row) {
                if (this.duration <= 0) return 0;
                const price = this.getItemPrice(row.item_id);
                const qty = parseInt(row.quantity) || 0;
                return price * qty * this.duration;
            },

            get totalRental() {
                return this.selectedRows.reduce((sum, row) => sum + this.getItemSubtotal(row), 0);
            },

            get recommendedDp() {
                return Math.round(this.totalRental * 0.3);
            },

            formatRupiah(number) {
                return 'Rp ' + Number(number).toLocaleString('id-ID');
            }
         }">

        <form method="POST" action="{{ route('my.bookings.store') }}" class="space-y-6">
            @csrf

            <!-- Section 1: Data Identitas Pemesan -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="pb-4 border-b border-slate-800 mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"></span>
                            <span>Data Diri Penyewa / Penanggung Jawab</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Identitas ini digunakan untuk verifikasi serah terima perlengkapan di basecamp.</p>
                    </div>
                    <span class="text-xs text-slate-500 font-mono">Langkah 1 dari 3</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nama Lengkap (Sesuai KTP) <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               x-model="customerName"
                               required
                               placeholder="Nama lengkap penyewa"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <!-- Nomor Identitas (KTP/SIM/KTM) -->
                    <div>
                        <label for="identity_number" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nomor Identitas (NIK KTP / SIM) <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="identity_number"
                               name="identity_number"
                               x-model="customerIdentity"
                               required
                               placeholder="Contoh: 3507111204950001"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <!-- Nomor WhatsApp Aktif -->
                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nomor WhatsApp Aktif <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               x-model="customerPhone"
                               required
                               placeholder="081234567890"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                        <p class="text-[11px] text-slate-500 mt-1">Digunakan untuk konfirmasi ketersediaan dan notifikasi pengingat jadwal serah terima.</p>
                    </div>

                    <!-- Alamat Domisili -->
                    <div>
                        <label for="address" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Alamat Domisili / Tempat Tinggal
                        </label>
                        <input type="text"
                               id="address"
                               name="address"
                               x-model="customerAddress"
                               placeholder="Kota / Alamat lengkap"
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
            </div>

            <!-- Section 2: Jadwal Sewa & Pilihan Peralatan -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="pb-4 border-b border-slate-800 mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 inline-block"></span>
                            <span>Jadwal Pendakian &amp; Pilihan Alat</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Pilih tanggal sewa dan alat pendakian yang ingin dipesan.</p>
                    </div>
                    <span class="text-xs text-slate-500 font-mono">Langkah 2 dari 3</span>
                </div>

                <!-- Rentang Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8 p-4 bg-slate-950/70 border border-slate-800 rounded-xl">
                    <div>
                        <label for="start_date" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Mulai Sewa (Ambil Alat) <span class="text-rose-400">*</span>
                        </label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               x-model="startDate"
                               required
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Selesai Sewa (Kembali) <span class="text-rose-400">*</span>
                        </label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               x-model="endDate"
                               required
                               class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div class="flex flex-col justify-center">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Durasi Pemakaian</span>
                        <div class="text-2xl font-extrabold text-emerald-400">
                            <span x-text="duration > 0 ? (duration + ' Hari') : '-'"></span>
                        </div>
                    </div>
                </div>

                <!-- Multi-Item Rows -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Peralatan yang Disewa <span class="text-rose-400">*</span>
                    </label>

                    <template x-for="(row, index) in selectedRows" :key="index">
                        <div class="flex flex-col sm:flex-row items-center gap-3 p-3.5 bg-slate-950/80 border border-slate-800 rounded-xl">
                            <!-- Select Alat -->
                            <div class="flex-1 w-full">
                                <select :name="`items[${index}][item_id]`"
                                        x-model="row.item_id"
                                        @change="onItemChange(index)"
                                        required
                                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                                    <option value="">-- Pilih Alat Pendakian --</option>
                                    @foreach($items as $it)
                                        <option value="{{ $it->id }}">
                                            [{{ $it->code }}] {{ $it->name }}{{ $it->size ? ' (Ukuran: '.$it->size.')' : '' }} &bull; Rp {{ number_format($it->daily_price, 0, ',', '.') }}/hari (Stok: {{ $it->total_stock }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Select Ukuran (tampil otomatis untuk Baju, Jaket, Celana, Sepatu) -->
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

                            <!-- Qty Input -->
                            <div class="w-full sm:w-28 flex items-center space-x-2">
                                <input type="number"
                                       :name="`items[${index}][quantity]`"
                                       x-model.number="row.quantity"
                                       min="1"
                                       max="50"
                                       required
                                       class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-sm text-white text-center font-bold focus:ring-emerald-500 focus:border-emerald-500">
                                <span class="text-xs text-slate-400">unit</span>
                            </div>

                            <!-- Subtotal Live Preview -->
                            <div class="w-full sm:w-36 text-right font-mono text-sm font-bold text-emerald-400">
                                <span x-text="formatRupiah(getItemSubtotal(row))"></span>
                            </div>

                            <!-- Remove Button -->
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
                                class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-emerald-300 bg-emerald-950/40 border border-emerald-500/30 hover:bg-emerald-900/40 transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Alat Lain
                        </button>
                    </div>
                </div>
            </div>

            <!-- Section 3: Pembayaran & Konfirmasi -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="pb-4 border-b border-slate-800 mb-6 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center space-x-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                            <span>Metode Pembayaran &amp; Ringkasan Estimasi Biaya</span>
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Pilih cara pembayaran dan cek rincian tagihan sewa.</p>
                    </div>
                    <span class="text-xs text-slate-500 font-mono">Langkah 3 dari 3</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Kolom Kiri: Pilihan Metode & Catatan -->
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2.5">
                                Rencana Metode Pembayaran <span class="text-rose-400">*</span>
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <!-- Pilihan 1: QRIS -->
                                <label class="relative flex flex-col p-4 rounded-2xl cursor-pointer border-2 transition-all duration-200 select-none shadow-sm"
                                       :class="paymentMethod === 'transfer'
                                            ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-500/20 dark:bg-emerald-950/40 dark:border-emerald-500 dark:ring-emerald-500/30 shadow-emerald-500/10'
                                            : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 dark:border-slate-800 dark:bg-slate-950 dark:hover:border-slate-700 dark:hover:bg-slate-900/50'">
                                    <input type="radio"
                                           name="payment_method"
                                           value="transfer"
                                           x-model="paymentMethod"
                                           class="sr-only">

                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center space-x-2.5">
                                            <!-- QRIS Icon -->
                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-colors"
                                                 :class="paymentMethod === 'transfer'
                                                    ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30'
                                                    : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="block text-sm font-bold transition-colors"
                                                      :class="paymentMethod === 'transfer' ? 'text-emerald-950 dark:text-white' : 'text-slate-900 dark:text-slate-200'">
                                                    QRIS
                                                </span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-0.5">
                                                    Scan barcode QRIS instan
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Custom Radio Checkmark Circle -->
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center border-2 transition-all mt-0.5"
                                             :class="paymentMethod === 'transfer'
                                                ? 'border-emerald-500 bg-emerald-500 text-white shadow-sm'
                                                : 'border-slate-300 bg-white dark:border-slate-600 dark:bg-slate-900'">
                                            <svg x-show="paymentMethod === 'transfer'" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Bottom tag -->
                                    <div class="mt-auto pt-2.5 border-t flex items-center justify-between text-[11px]"
                                         :class="paymentMethod === 'transfer' ? 'border-emerald-200/80 dark:border-emerald-500/20' : 'border-slate-100 dark:border-slate-800/80'">
                                        <span class="text-slate-500 dark:text-slate-400">Pembayaran via QRIS</span>
                                        <span x-show="paymentMethod === 'transfer'"
                                              class="font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center space-x-1">
                                            <span>&#10003; Terpilih</span>
                                        </span>
                                    </div>
                                </label>

                                <!-- Pilihan 2: Tunai di Basecamp -->
                                <label class="relative flex flex-col p-4 rounded-2xl cursor-pointer border-2 transition-all duration-200 select-none shadow-sm"
                                       :class="paymentMethod === 'tunai'
                                            ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-500/20 dark:bg-emerald-950/40 dark:border-emerald-500 dark:ring-emerald-500/30 shadow-emerald-500/10'
                                            : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60 dark:border-slate-800 dark:bg-slate-950 dark:hover:border-slate-700 dark:hover:bg-slate-900/50'">
                                    <input type="radio"
                                           name="payment_method"
                                           value="tunai"
                                           x-model="paymentMethod"
                                           class="sr-only">

                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        <div class="flex items-center space-x-2.5">
                                            <!-- Icon -->
                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-colors"
                                                 :class="paymentMethod === 'tunai'
                                                    ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30'
                                                    : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="block text-sm font-bold transition-colors"
                                                      :class="paymentMethod === 'tunai' ? 'text-emerald-950 dark:text-white' : 'text-slate-900 dark:text-slate-200'">
                                                    Tunai di Basecamp
                                                </span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-0.5">
                                                    Bayar langsung saat serah terima
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Custom Radio Checkmark Circle -->
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center border-2 transition-all mt-0.5"
                                             :class="paymentMethod === 'tunai'
                                                ? 'border-emerald-500 bg-emerald-500 text-white shadow-sm'
                                                : 'border-slate-300 bg-white dark:border-slate-600 dark:bg-slate-900'">
                                            <svg x-show="paymentMethod === 'tunai'" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Bottom tag -->
                                    <div class="mt-auto pt-2.5 border-t flex items-center justify-between text-[11px]"
                                         :class="paymentMethod === 'tunai' ? 'border-emerald-200/80 dark:border-emerald-500/20' : 'border-slate-100 dark:border-slate-800/80'">
                                        <span class="text-slate-500 dark:text-slate-400">Bayar di kasir toko</span>
                                        <span x-show="paymentMethod === 'tunai'"
                                              class="font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 flex items-center space-x-1">
                                            <span>&#10003; Terpilih</span>
                                        </span>
                                    </div>
                                </label>
                            </div>

                            <!-- Petunjuk Info Dinamis sesuai Metode Terpilih -->
                            <div class="mt-2.5 p-3 rounded-xl text-xs flex items-start space-x-2 transition-colors border"
                                 :class="paymentMethod === 'transfer'
                                    ? 'bg-blue-50/70 border-blue-200 text-blue-900 dark:bg-blue-950/30 dark:border-blue-500/30 dark:text-blue-300'
                                    : 'bg-amber-50/70 border-amber-200 text-amber-900 dark:bg-amber-950/30 dark:border-amber-500/30 dark:text-amber-300'">
                                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span x-show="paymentMethod === 'transfer'">
                                    Barcode QRIS resmi toko akan tercantum pada detail booking dan bukti booking digital setelah pesanan diajukan.
                                </span>
                                <span x-show="paymentMethod === 'tunai'">
                                    Pembayaran tunai dapat dibayarkan langsung secara tunai/cash kepada petugas kasir saat Anda mengambil peralatan di basecamp.
                                </span>
                            </div>

                            <!-- Foto QRIS Resmi saat metode QRIS dipilih -->
                            <div x-show="paymentMethod === 'transfer'" x-transition class="mt-3">
                                <x-qris-payment-box :compact="true" title="Scan QRIS Resmi Sagara Outdoor" />
                            </div>
                        </div>

                        <div>
                            <label for="notes" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                                Catatan Pendakian / Permintaan Khusus
                            </label>
                            <textarea id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="Contoh: Rencana naik ke Gunung Semeru, butuh tenda warna oranye jika ada..."
                                      class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Ringkasan Total Biaya -->
                    <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                        <div class="space-y-3">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 pb-2 border-b border-slate-800">
                                Estimasi Kalkulasi Sewa
                            </h4>

                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Durasi Sewa:</span>
                                <span class="font-bold text-white" x-text="duration > 0 ? (duration + ' Hari') : '-'"></span>
                            </div>

                            <div class="flex justify-between text-xs text-slate-400">
                                <span>Total Item Sewa:</span>
                                <span class="font-bold text-white" x-text="selectedRows.reduce((sum, r) => sum + (parseInt(r.quantity) || 0), 0) + ' Unit'"></span>
                            </div>

                            <div class="pt-3 border-t border-slate-800 flex justify-between items-baseline">
                                <span class="text-sm font-bold text-white">Total Biaya Sewa:</span>
                                <span class="text-2xl font-extrabold text-emerald-400" x-text="formatRupiah(totalRental)"></span>
                            </div>

                            <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-300 text-xs">
                                <span class="font-bold block mb-0.5">ℹ️ Informasi Verifikasi Booking:</span>
                                Setelah formulir dikirim, status booking adalah <strong>Menunggu Konfirmasi</strong>. Anda dapat mengirimkan DP 30% (<span x-text="formatRupiah(recommendedDp)" class="font-bold"></span>) via transfer untuk memblokir ketersediaan alat.
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-800 flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('catalog.index') }}"
                               class="py-3 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-semibold transition text-center flex items-center justify-center space-x-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span>Batal Booking</span>
                            </a>
                            <button type="submit"
                                    class="flex-1 py-3 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-extrabold shadow-lg shadow-emerald-900/40 transition transform active:scale-95 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Kirim Permintaan Booking</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
