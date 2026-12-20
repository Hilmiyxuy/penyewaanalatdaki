<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('items.index') }}" class="hover:text-emerald-400 transition">Inventaris Alat</a>
                    <span>/</span>
                    <span class="text-slate-300">Tambah Alat Baru</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    Tambah Alat Pendakian Baru
                </h2>
            </div>
            <a href="{{ route('items.index') }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                Kembali ke Inventaris
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="p-6 sm:p-8 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm">
            <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Basic Information Section -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-4 pb-2 border-b border-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Informasi Utama Alat
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="category_id" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Kategori Alat <span class="text-rose-400">*</span>
                            </label>
                            <select id="category_id"
                                    name="category_id"
                                    required
                                    class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="code" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Kode Inventaris <span class="text-rose-400">*</span>
                            </label>
                            <input type="text"
                                   id="code"
                                   name="code"
                                   value="{{ old('code') }}"
                                   placeholder="Contoh: TND-005, CRR-009"
                                   required
                                   class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm uppercase font-mono text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>

                        <div class="md:col-span-2">
                            <label for="name" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Nama Lengkap Alat <span class="text-rose-400">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Tenda Dome Kapasitas 4 Orang Waterproof"
                                   required
                                   class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label for="type" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Tipe Transaksi <span class="text-rose-400">*</span>
                            </label>
                            <select id="type"
                                    name="type"
                                    class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                                <option value="rent" {{ old('type', 'rent') === 'rent' ? 'selected' : '' }}>Disewakan (Rental Harian)</option>
                                <option value="sale" {{ old('type') === 'sale' ? 'selected' : '' }}>Dijual / Beli Putus (Habis Pakai)</option>
                            </select>
                        </div>

                        <div>
                            <label for="size" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Ukuran (Untuk Baju / Jaket / Sepatu)
                            </label>
                            <input type="text"
                                   id="size"
                                   name="size"
                                   value="{{ old('size') }}"
                                   placeholder="Contoh: M, L, XL atau 39 - 43"
                                   class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Deskripsi & Spesifikasi Singkat
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="3"
                                      placeholder="Spesifikasi bahan, kelengkapan item, tips pemakaian..."
                                      class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Stock Inventory Section -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-4 pb-2 border-b border-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Tarif Sewa, Denda, dan Stok
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="daily_price" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Harga Sewa / Hari (Rp) <span class="text-rose-400">*</span>
                            </label>
                            <input type="number"
                                   id="daily_price"
                                   name="daily_price"
                                   value="{{ old('daily_price', 0) }}"
                                   min="0"
                                   step="1000"
                                   required
                                   class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label for="replacement_value" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Nilai Penggantian / Denda (Rp) <span class="text-rose-400">*</span>
                            </label>
                            <input type="number"
                                   id="replacement_value"
                                   name="replacement_value"
                                   value="{{ old('replacement_value', 0) }}"
                                   min="0"
                                   step="5000"
                                   required
                                   class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                            <span class="text-[11px] text-slate-500 mt-1 block">Dasar perhitungan denda kehilangan/rusak</span>
                        </div>

                        <div>
                            <label for="total_stock" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Jumlah Stok Awal (Unit) <span class="text-rose-400">*</span>
                            </label>
                            <input type="number"
                                   id="total_stock"
                                   name="total_stock"
                                   value="{{ old('total_stock', 1) }}"
                                   min="0"
                                   required
                                   class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                            <span class="text-[11px] text-slate-500 mt-1 block">Otomatis dicatat ke log penyesuaian stok</span>
                        </div>
                    </div>
                </div>

                <!-- Media & Status Section -->
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-4 pb-2 border-b border-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Foto & Status Ketersediaan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                        <div>
                            <label class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                                Unggah Foto Alat
                            </label>
                            <input type="file"
                                   name="photo"
                                   accept="image/*"
                                   class="block w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500 file:cursor-pointer border border-slate-700 rounded-xl bg-slate-800">
                            <span class="text-[11px] text-slate-500 mt-1 block">Maksimal 2 MB (JPG, PNG, WebP)</span>
                        </div>

                        <div class="pt-6">
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="checkbox"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', true) ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-slate-700 bg-slate-800 text-emerald-600 focus:ring-emerald-500 focus:ring-offset-slate-900">
                                <div>
                                    <span class="text-sm font-semibold text-white">Status Alat Aktif</span>
                                    <p class="text-xs text-slate-400">Jika dinonaktifkan, alat tidak akan muncul di opsi transaksi booking baru.</p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Form Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-800">
                    <a href="{{ route('items.index') }}"
                       class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                        Simpan Alat Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
