<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Ubah Data Pengguna: {{ $user->name }}</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Perbarui informasi akun, penetapan peran (role), atau atur ulang kata sandi pengguna.
                </p>
            </div>

            <a href="{{ route('users.index') }}"
               class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto">
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-xl">
            <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Nama Lengkap <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('name')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Alamat Email (Username Login) <span class="text-rose-400">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('email')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Peran (Role) -->
                <div>
                    <label for="role" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">
                        Peran (Hak Akses Sistem) <span class="text-rose-400">*</span>
                    </label>
                    <select id="role" name="role" required
                            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staf Konter (Operasional rental, pengembalian, perbaikan)</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator / Pemilik (Akses penuh seluruh fitur & laporan)</option>
                        <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Pelanggan (Portal katalog)</option>
                    </select>
                    @if($user->id === Auth::id())
                        <p class="text-[11px] text-amber-400 mt-1.5">&bull; Anda sedang login pada akun ini. Peran tidak dapat diubah menjadi staf.</p>
                    @endif
                    @error('role')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Ganti Kata Sandi (Opsional) -->
                <div class="pt-2 border-t border-slate-800">
                    <label for="password" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1">
                        Ubah Kata Sandi (Opsional)
                    </label>
                    <p class="text-xs text-slate-400 mb-2">Biarkan kosong jika tidak ingin mengubah kata sandi pengguna saat ini.</p>
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 6 karakter baru"
                           class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('password')
                        <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="pt-4 border-t border-slate-800 flex items-center justify-end space-x-3">
                    <a href="{{ route('users.index') }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-900/30 transition">
                        Perbarui Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
