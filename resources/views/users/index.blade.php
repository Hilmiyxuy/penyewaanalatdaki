<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center space-x-2">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Manajemen Pengguna Sistem</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Kelola akun petugas konter (Staf) dan Administrator pemilik usaha mitra.
                </p>
            </div>

            <div>
                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-900/30 transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Tambah Pengguna
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        <!-- Filter & Search Toolbar -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5">
            <form method="GET" action="{{ route('users.index') }}" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex-1 flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ $search }}"
                               placeholder="Cari berdasarkan nama atau alamat email..."
                               class="pl-9 w-full bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white placeholder-slate-500 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <select name="role"
                            class="bg-slate-950 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Semua Peran</option>
                        <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin ({{ $adminCount }})</option>
                        <option value="staff" {{ $role === 'staff' ? 'selected' : '' }}>Staf Konter ({{ $staffCount }})</option>
                    </select>

                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-950/70 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-4">Nama Pengguna</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Peran (Role)</th>
                            <th class="py-3 px-4">Terdaftar Pada</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="py-3.5 px-4 font-semibold text-white">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-xs text-white {{ $user->role === 'admin' ? 'bg-emerald-600' : 'bg-cyan-600' }}">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <span>{{ $user->name }}</span>
                                            @if($user->id === Auth::id())
                                                <span class="ml-1.5 px-1.5 py-0.5 rounded text-[10px] bg-slate-800 text-slate-400 border border-slate-700 font-mono">(Akun Anda)</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-slate-300">
                                    {{ $user->email }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($user->role === 'admin')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Administrator / Owner
                                        </span>
                                    @elseif($user->role === 'staff')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                                            Staf Konter Rental
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-500/20 text-slate-300 border border-slate-500/30">
                                            Pelanggan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-slate-400">
                                    {{ $user->created_at ? $user->created_at->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('users.edit', $user) }}"
                                           class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-[11px] font-medium border border-slate-700 transition">
                                            Ubah
                                        </a>

                                        @if($user->id !== Auth::id())
                                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pengguna {{ addslashes($user->name) }}?');"
                                                  class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 text-[11px] font-medium border border-rose-500/30 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500">
                                    Tidak ada data pengguna yang sesuai kriteria pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
