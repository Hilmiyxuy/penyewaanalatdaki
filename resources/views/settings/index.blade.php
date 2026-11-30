<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Pengaturan Usaha &amp; Formula Denda</span>
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Kelola profil usaha mitra toko outdoor serta parameter perhitungan denda otomatis (Bagian 6.3 & 7).
            </p>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl">
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Bagian 1: Identitas & Profil Toko -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="pb-4 border-b border-slate-800 mb-6">
                    <h3 class="text-base font-bold text-white flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"></span>
                        <span>Identitas Usaha Mitra (Toko Outdoor)</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Informasi ini akan tertera pada nota/invoice sewa dan kop laporan resmi.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Nama Toko -->
                    <div class="sm:col-span-2">
                        <label for="business_name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nama Usaha Mitra <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" id="business_name" name="business_name"
                               value="{{ old('business_name', $settings['business_name']) }}" required
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                        @error('business_name')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Telepon / WhatsApp -->
                    <div>
                        <label for="business_phone" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Nomor Telepon / WhatsApp <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" id="business_phone" name="business_phone"
                               value="{{ old('business_phone', $settings['business_phone']) }}" required
                               class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                        @error('business_phone')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="sm:col-span-2">
                        <label for="business_address" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                            Alamat Fisik Toko / Basecamp <span class="text-rose-400">*</span>
                        </label>
                        <textarea id="business_address" name="business_address" rows="3" required
                                  class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">{{ old('business_address', $settings['business_address']) }}</textarea>
                        @error('business_address')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Parameter Perhitungan Denda (Bagian 6.3) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
                <div class="pb-4 border-b border-slate-800 mb-6">
                    <h3 class="text-base font-bold text-white flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                        <span>Aturan Bisnis & Persentase Denda Otomatis</span>
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Digunakan oleh modul pengembalian untuk menghitung denda keterlambatan dan kerusakan alat.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Faktor Pengali Denda Terlambat -->
                    <div>
                        <label for="late_fee_multiplier" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            Faktor Pengali Denda Terlambat <span class="text-rose-400">*</span>
                        </label>
                        <p class="text-[11px] text-slate-400 mb-2">
                            Rumus: <code>tarif/hari &times; qty &times; hari_terlambat &times; faktor</code>. Default: <code>1</code>.
                        </p>
                        <div class="relative">
                            <input type="number" step="0.1" min="0" max="10" id="late_fee_multiplier" name="late_fee_multiplier"
                                   value="{{ old('late_fee_multiplier', $settings['late_fee_multiplier']) }}" required
                                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                            <span class="absolute right-3.5 top-2.5 text-xs text-slate-500 font-bold">&times; lipat</span>
                        </div>
                        @error('late_fee_multiplier')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Persentase Denda Rusak Ringan -->
                    <div>
                        <label for="damage_light_percent" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            Denda Kerusakan Ringan <span class="text-rose-400">*</span>
                        </label>
                        <p class="text-[11px] text-slate-400 mb-2">
                            Dihitung dari nilai penggantian barang (replacement_value). Default: <code>25%</code>.
                        </p>
                        <div class="relative">
                            <input type="number" step="1" min="0" max="100" id="damage_light_percent" name="damage_light_percent"
                                   value="{{ old('damage_light_percent', $settings['damage_light_percent']) }}" required
                                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                            <span class="absolute right-3.5 top-2.5 text-xs text-slate-500 font-bold">%</span>
                        </div>
                        @error('damage_light_percent')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Persentase Denda Rusak Berat -->
                    <div>
                        <label for="damage_heavy_percent" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            Denda Kerusakan Berat <span class="text-rose-400">*</span>
                        </label>
                        <p class="text-[11px] text-slate-400 mb-2">
                            Kerusakan komponen utama atau patah struktur. Default: <code>75%</code>.
                        </p>
                        <div class="relative">
                            <input type="number" step="1" min="0" max="100" id="damage_heavy_percent" name="damage_heavy_percent"
                                   value="{{ old('damage_heavy_percent', $settings['damage_heavy_percent']) }}" required
                                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                            <span class="absolute right-3.5 top-2.5 text-xs text-slate-500 font-bold">%</span>
                        </div>
                        @error('damage_heavy_percent')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Persentase Denda Hilang -->
                    <div>
                        <label for="lost_percent" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                            Denda Kehilangan Alat <span class="text-rose-400">*</span>
                        </label>
                        <p class="text-[11px] text-slate-400 mb-2">
                            Alat tidak kembali / hilang saat pendakian. Default: <code>100%</code>.
                        </p>
                        <div class="relative">
                            <input type="number" step="1" min="0" max="100" id="lost_percent" name="lost_percent"
                                   value="{{ old('lost_percent', $settings['lost_percent']) }}" required
                                   class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                            <span class="absolute right-3.5 top-2.5 text-xs text-slate-500 font-bold">%</span>
                        </div>
                        @error('lost_percent')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-3">
                <button type="submit"
                        class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-900/30 transition transform active:scale-95">
                    Simpan Seluruh Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
