<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('customers.index') }}" class="hover:text-emerald-400 transition">Data Pelanggan</a>
                    <span>/</span>
                    <span class="text-slate-300">Pendaftaran Baru</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    Registrasi Pelanggan Baru
                </h2>
            </div>
            <a href="{{ route('customers.index') }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                Kembali ke Direktori
            </a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="p-6 sm:p-8 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm">
            <form method="POST" action="{{ route('customers.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Nama Lengkap Pelanggan / Pendaki <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Nama lengkap sesuai kartu identitas"
                               required
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="identity_number" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Nomor Identitas (NIK KTP / SIM) <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="identity_number"
                               name="identity_number"
                               value="{{ old('identity_number') }}"
                               placeholder="350xxxxxxxxxxxxx"
                               required
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm font-mono text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Nomor WhatsApp / HP Aktif <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               required
                               class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm font-mono text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Alamat Tempat Tinggal / Domisili
                        </label>
                        <textarea id="address"
                                  name="address"
                                  rows="3"
                                  placeholder="Alamat lengkap tempat tinggal pelanggan..."
                                  class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ old('address') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="notes" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                            Catatan Khusus (Opsional)
                        </label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="2"
                                  placeholder="Catatan kebiasaan sewa, kontak darurat, dll..."
                                  class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-800">
                    <a href="{{ route('customers.index') }}"
                       class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                        Daftarkan Pelanggan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
