<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </span>
                    Direktori Data Pelanggan
                </h2>
                <p class="text-sm text-slate-400 mt-1">Kelola data identitas pendaki, kontak WhatsApp, dan riwayat persewaan.</p>
            </div>
            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-semibold text-sm text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Tambah Pelanggan Baru
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Toolbar & Search -->
        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <form method="GET" action="{{ route('customers.index') }}" class="w-full sm:w-96 flex items-center relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama, NIK/identitas, telepon, atau alamat..."
                       class="w-full pl-10 pr-4 py-2 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                @if($search)
                    <a href="{{ route('customers.index') }}" class="absolute right-3 text-slate-400 hover:text-white text-xs">Reset</a>
                @endif
            </form>

            <span class="text-xs text-slate-400">Total {{ $customers->total() }} pelanggan terdaftar</span>
        </div>

        <!-- Customers Table Container -->
        <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">No. Identitas (NIK)</th>
                            <th class="px-6 py-4">Kontak WhatsApp</th>
                            <th class="px-6 py-4">Alamat Domisili</th>
                            <th class="px-6 py-4 text-center">Riwayat Sewa</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-xs text-emerald-400">
                                            {{ strtoupper(substr($customer->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('customers.show', $customer) }}" class="font-semibold text-white hover:text-emerald-400 transition">
                                                {{ $customer->name }}
                                            </a>
                                            @if($customer->notes)
                                                <p class="text-xs text-slate-400 line-clamp-1 max-w-xs">{{ $customer->notes }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-300">
                                    {{ $customer->identity_number }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-mono text-xs text-slate-300">{{ $customer->phone }}</span>
                                        <a href="{{ \App\Support\Format::waLink($customer->phone, 'Halo ' . $customer->name . ', kami dari Sagara Outdoor:') }}"
                                           target="_blank"
                                           class="p-1 rounded-lg text-emerald-400 hover:text-emerald-300 hover:bg-emerald-500/10 transition"
                                           title="Kirim Pesan WhatsApp">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-300 max-w-xs truncate">
                                    {{ $customer->address ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($customer->isEligibleForBonus())
                                        <a href="{{ route('customers.show', $customer) }}"
                                           class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40 hover:bg-amber-500/30 transition shadow-sm"
                                           title="Pelanggan Loyal: Target 10x booking tercapai (Siap diberi bonus)">
                                            🎁 {{ $customer->currentCycleBookings() }}/10 (Dapat Bonus)
                                        </a>
                                    @else
                                        <a href="{{ route('customers.show', $customer) }}"
                                           class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 hover:bg-emerald-500/25 transition">
                                            {{ $customer->currentCycleBookings() }}/10 Booking
                                        </a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <a href="{{ route('customers.show', $customer) }}"
                                           class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition"
                                           title="Lihat Detail Pelanggan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <a href="{{ route('customers.edit', $customer) }}"
                                           class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition"
                                           title="Edit Pelanggan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        @if(Auth::user()->role === 'admin')
                                            <form method="POST"
                                                  action="{{ route('customers.destroy', $customer) }}"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelanggan \'{{ $customer->name }}\'?');"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 rounded-lg text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 transition"
                                                        title="Hapus Pelanggan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <p class="font-medium text-slate-300">Belum ada pelanggan yang ditemukan</p>
                                    <p class="text-xs text-slate-500 mt-1">Daftarkan pelanggan baru saat proses konter atau booking.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View (optimized for counter staff on phones) -->
            <div class="block md:hidden divide-y divide-slate-800">
                @forelse($customers as $customer)
                    <div class="p-4 space-y-3 hover:bg-slate-800/30 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-xs text-emerald-400 shrink-0">
                                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                                </div>
                                <div>
                                    <a href="{{ route('customers.show', $customer) }}" class="font-bold text-white text-sm hover:text-emerald-400 transition block">
                                        {{ $customer->name }}
                                    </a>
                                    <span class="text-xs text-slate-400 font-mono">NIK: {{ $customer->identity_number }}</span>
                                </div>
                            </div>
                            <a href="{{ route('customers.show', $customer) }}"
                               class="px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $customer->isEligibleForBonus() ? 'bg-amber-500/20 text-amber-300 border-amber-500/40 font-bold' : 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' }}">
                                {{ $customer->isEligibleForBonus() ? '🎁 ' . $customer->currentCycleBookings() . '/10 (Bonus)' : $customer->currentCycleBookings() . '/10 Booking' }}
                            </a>
                        </div>

                        <!-- Phone & Address -->
                        <div class="bg-slate-800/50 rounded-xl p-2.5 text-xs space-y-1 border border-slate-800">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">WhatsApp / HP:</span>
                                <span class="font-mono text-slate-200">{{ $customer->phone }}</span>
                            </div>
                            <div class="flex items-start justify-between">
                                <span class="text-slate-400 shrink-0 mr-2">Alamat:</span>
                                <span class="text-slate-300 text-right truncate">{{ $customer->address ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- Mobile Action Buttons -->
                        <div class="pt-1 flex items-center justify-between gap-2 text-xs">
                            <a href="{{ \App\Support\Format::waLink($customer->phone, 'Halo ' . $customer->name . ', kami dari Sagara Outdoor:') }}"
                               target="_blank"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-medium hover:bg-emerald-500/20 transition">
                                <span class="mr-1.5">💬</span> Chat WhatsApp
                            </a>

                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('customers.show', $customer) }}"
                                   class="px-3 py-1.5 rounded-lg font-medium text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                                    Detail
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="px-3 py-1.5 rounded-lg font-medium text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                                    Edit
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400">
                        <p class="font-medium text-slate-300 text-sm">Belum ada data pelanggan</p>
                        <p class="text-xs text-slate-500 mt-1">Daftarkan pelanggan baru untuk memulai transaksi.</p>
                    </div>
                @endforelse
            </div>

            @if($customers->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
