<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('rentals.index') }}" class="hover:text-emerald-400 transition">Transaksi Sewa</a>
                    <span>/</span>
                    <span class="text-slate-300 font-mono">{{ $rental->code }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <h2 class="text-2xl font-bold tracking-tight text-white font-mono">
                        {{ $rental->code }}
                    </h2>
                    @if($rental->status === 'menunggu_konfirmasi')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            Menunggu Konfirmasi
                        </span>
                    @elseif($rental->status === 'dikonfirmasi')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                            Dikonfirmasi
                        </span>
                    @elseif($rental->status === 'dipinjam')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                            Sedang Dipinjam
                        </span>
                    @elseif($rental->status === 'dikembalikan')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            Dikembalikan
                        </span>
                    @elseif($rental->status === 'dibatalkan')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                            Dibatalkan
                        </span>
                    @endif
                </div>
            </div>

            <!-- Action Toolbar based on status -->
            <div class="flex flex-wrap items-center gap-2">
                @if($rental->status === 'menunggu_konfirmasi')
                    <form method="POST" action="{{ route('rentals.confirm', $rental) }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-sm transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Konfirmasi Booking
                        </button>
                    </form>
                @elseif($rental->status === 'dikonfirmasi')
                    <a href="{{ route('rentals.pickup', $rental) }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-cyan-600 hover:bg-cyan-500 shadow-sm transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        Serah Terima / Ambil Barang
                    </a>
                @elseif($rental->status === 'dipinjam')
                    <a href="{{ route('rentals.return', $rental) }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Proses Pengembalian Barang
                    </a>
                @endif

                @if(in_array($rental->status, ['menunggu_konfirmasi', 'dikonfirmasi']))
                    <form method="POST" action="{{ route('rentals.cancel', $rental) }}"
                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan transaksi sewa ini? Stok yang diblokir akan dilepas.');"
                          class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-3 py-2 rounded-xl text-sm font-semibold text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 border border-slate-700 hover:border-rose-500/30 transition">
                            Batalkan
                        </button>
                    </form>
                @endif

                <!-- Payment Modal Trigger -->
                @if($rental->status !== 'dibatalkan')
                    <button @click="$dispatch('open-modal', 'add-payment-modal')"
                            class="inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-200 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition">
                        <svg class="w-4 h-4 mr-1.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Catat Pembayaran
                    </button>
                @endif

                <!-- Invoice Actions -->
                <div class="inline-flex items-center rounded-xl bg-slate-800 border border-slate-700 p-0.5">
                    <a href="{{ route('rentals.invoice', $rental) }}"
                       target="_blank"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-700 transition"
                       title="Lihat Nota & Cetak">
                        Lihat Nota
                    </a>
                    <a href="{{ route('rentals.invoice', ['rental' => $rental, 'pdf' => 1]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-400 hover:text-emerald-300 hover:bg-slate-700 transition"
                       title="Unduh PDF Nota">
                        Unduh PDF
                    </a>
                </div>

                @if(isset($whatsappUrls))
                    <!-- WhatsApp Reminder Actions Dropdown -->
                    <div x-data="{ openWa: false }" class="relative inline-block text-left">
                        <button @click="openWa = !openWa"
                                @click.away="openWa = false"
                                type="button"
                                class="inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-semibold text-emerald-300 bg-emerald-950/40 hover:bg-emerald-900/50 border border-emerald-500/30 transition shadow-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                            <span>WhatsApp Pengingat</span>
                            <svg class="w-4 h-4 ml-1 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="openWa"
                             x-transition
                             class="absolute right-0 mt-2 w-64 rounded-xl bg-slate-900 border border-slate-800 shadow-2xl py-2 z-50 text-xs"
                             style="display: none;">
                            <div class="px-3 py-1.5 border-b border-slate-800 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                Notifikasi WhatsApp (wa.me)
                            </div>
                            <a href="{{ $whatsappUrls['confirmation'] }}" target="_blank"
                               class="flex items-center px-3.5 py-2 text-slate-200 hover:bg-slate-800 hover:text-emerald-400 transition">
                                <span class="mr-2">💬</span> Konfirmasi Booking &amp; DP
                            </a>
                            <a href="{{ $whatsappUrls['pickup'] }}" target="_blank"
                               class="flex items-center px-3.5 py-2 text-slate-200 hover:bg-slate-800 hover:text-cyan-400 transition">
                                <span class="mr-2">🎒</span> Pengingat Ambil Barang
                            </a>
                            <a href="{{ $whatsappUrls['return'] }}" target="_blank"
                               class="flex items-center px-3.5 py-2 text-slate-200 hover:bg-slate-800 hover:text-amber-400 transition">
                                <span class="mr-2">⏰</span> Pengingat Pengembalian
                            </a>
                            <a href="{{ $whatsappUrls['invoice'] }}" target="_blank"
                               class="flex items-center px-3.5 py-2 text-slate-200 hover:bg-slate-800 hover:text-emerald-400 transition">
                                <span class="mr-2">🧾</span> Ringkasan Nota Transaksi
                            </a>
                            <div class="border-t border-slate-800 my-1"></div>
                            <a href="{{ $whatsappUrls['direct'] }}" target="_blank"
                               class="flex items-center px-3.5 py-2 text-emerald-400 hover:bg-slate-800 transition font-semibold">
                                <span class="mr-2">📱</span> Chat Langsung Pelanggan
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Overview Grid: Customer Info & Financial Summary -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left: Customer & Schedule Card -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                    <h3 class="text-xs uppercase font-bold tracking-wider text-slate-400">Identitas Penyewa</h3>
                    <a href="{{ \App\Support\Format::waLink($rental->customer->phone, 'Halo Kak ' . $rental->customer->name . ', mengenai transaksi ' . $rental->code . ':') }}"
                       target="_blank"
                       class="inline-flex items-center text-xs font-semibold text-emerald-400 hover:underline">
                        Chat WhatsApp &rarr;
                    </a>
                </div>

                <div class="space-y-3 text-sm">
                    @php
                        $cCycleBookings = $rental->customer?->currentCycleBookings() ?? 0;
                        $cTotalBookings = $rental->customer?->totalBookingsCount() ?? 0;
                        $isBonusEligible = $rental->customer?->isEligibleForBonus() ?? false;
                    @endphp

                    <div>
                        <span class="text-xs text-slate-400 block">Nama Lengkap</span>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('customers.show', $rental->customer) }}" class="font-bold text-white hover:text-emerald-400 transition">
                                {{ $rental->customer->name }}
                            </a>
                            @if($isBonusEligible)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40 shadow-sm">
                                    🎁 Bonus 10x Siap
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <span class="text-xs text-slate-400 block">No. Identitas (NIK)</span>
                            <span class="font-mono text-xs text-slate-300">{{ $rental->customer->identity_number }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">No. WhatsApp</span>
                            <span class="font-mono text-xs text-slate-300">{{ $rental->customer->phone }}</span>
                        </div>
                    </div>

                    <!-- Riwayat Booking & Status Bonus Pelanggan -->
                    <div class="p-3.5 rounded-xl border {{ $isBonusEligible ? 'bg-amber-500/15 border-amber-500/40 shadow-sm' : 'bg-slate-800/60 border-slate-800' }} space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold flex items-center space-x-1.5 {{ $isBonusEligible ? 'text-amber-300' : 'text-slate-300' }}">
                                <span>{{ $isBonusEligible ? '🎁' : '📋' }}</span>
                                <span>Progres Loyalitas: {{ $cCycleBookings }}/10 Booking</span>
                            </span>
                            @if($rental->customer)
                                <a href="{{ route('customers.show', $rental->customer) }}"
                                   class="text-[11px] text-emerald-400 hover:underline">
                                    Lihat Profil &rarr;
                                </a>
                            @endif
                        </div>
                        @if($isBonusEligible)
                            <div class="text-[11px] text-amber-200 leading-relaxed font-medium">
                                &#9733; <strong>Pelanggan Berhak Dapat Bonus!</strong> Target 10x booking pada siklus ini tercapai (Total riwayat: {{ $cTotalBookings }}x). Berikan reward bonus saat serah terima alat.
                            </div>
                            <form method="POST"
                                  action="{{ route('customers.claim-bonus', $rental->customer) }}"
                                  onsubmit="return confirm('Konfirmasi penyerahan bonus ke {{ $rental->customer->name }}?\n\nSetelah dikonfirmasi, progres booking akan di-reset kembali ke 0.');">
                                @csrf
                                <button type="submit"
                                        class="w-full py-1.5 px-3 rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-xs shadow transition flex items-center justify-center space-x-1.5">
                                    <span>🎁</span>
                                    <span>Tandai Bonus Diberikan &amp; Reset ke 0</span>
                                </button>
                            </form>
                        @else
                            <p class="text-[11px] text-slate-400">
                                Sudah {{ $cCycleBookings }}/10 sewa (kurang {{ max(0, 10 - $cCycleBookings) }}x lagi untuk bonus 10x). Total seumur hidup: {{ $cTotalBookings }}x.
                            </p>
                        @endif
                    </div>

                    <div>
                        <span class="text-xs text-slate-400 block">Jadwal Sewa (Rentang Tanggal)</span>
                        <span class="font-semibold text-white">@indoDate($rental->start_date) &ndash; @indoDate($rental->end_date)</span>
                        <span class="text-xs text-emerald-400 block mt-0.5">
                            ({{ $rental->duration() }} hari sewa)
                        </span>
                    </div>

                    @if($rental->returned_at)
                        <div class="pt-2 border-t border-slate-800">
                            <span class="text-xs text-slate-400 block">Waktu Pengembalian Aktual</span>
                            <span class="font-mono text-xs text-slate-200">@indoDate($rental->returned_at, true)</span>
                        </div>
                    @endif

                    @if($rental->notes)
                        <div class="pt-2 border-t border-slate-800">
                            <span class="text-xs text-slate-400 block">Catatan Transaksi</span>
                            <p class="text-xs text-slate-300 whitespace-pre-line">{{ $rental->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right: Financial Breakdown Card -->
            <div class="lg:col-span-2 p-6 rounded-2xl bg-slate-900 border border-slate-800 flex flex-col justify-between">
                <div>
                    <h3 class="text-xs uppercase font-bold tracking-wider text-slate-400 pb-3 border-b border-slate-800">
                        Rincian Tagihan & Status Pembayaran
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 my-5">
                        <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                            <span class="text-[11px] uppercase font-bold text-slate-400 block">Total Sewa</span>
                            <span class="text-lg font-extrabold text-white mt-1 block">@rupiah($rental->rental_total)</span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                            <span class="text-[11px] uppercase font-bold text-slate-400 block">Denda Terlambat</span>
                            <span class="text-lg font-extrabold {{ $rental->late_fee > 0 ? 'text-amber-400' : 'text-slate-400' }} mt-1 block">
                                @rupiah($rental->late_fee)
                            </span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                            <span class="text-[11px] uppercase font-bold text-slate-400 block">Denda Kerusakan</span>
                            <span class="text-lg font-extrabold {{ $rental->damage_fee > 0 ? 'text-rose-400' : 'text-slate-400' }} mt-1 block">
                                @rupiah($rental->damage_fee)
                            </span>
                        </div>

                        <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                            <span class="text-[11px] uppercase font-bold text-slate-400 block">Uang Deposit</span>
                            <span class="text-lg font-extrabold text-teal-400 mt-1 block">@rupiah($rental->deposit)</span>
                        </div>
                    </div>
                </div>

                @php
                    $grandTotal = (float)$rental->rental_total + (float)$rental->late_fee + (float)$rental->damage_fee;
                    $remainingBalance = $grandTotal - (float)$rental->paid_amount;
                @endphp

                <div class="pt-4 border-t border-slate-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs uppercase font-semibold text-slate-400 block">Total Tagihan Final:</span>
                        <span class="text-2xl font-black text-white">@rupiah($grandTotal)</span>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <span class="text-xs uppercase font-semibold text-slate-400 block">Telah Dibayar:</span>
                            <span class="text-lg font-bold text-emerald-400">@rupiah($rental->paid_amount)</span>
                        </div>

                        <div class="text-right pl-4 border-l border-slate-800">
                            <span class="text-xs uppercase font-semibold text-slate-400 block">Sisa Tagihan:</span>
                            @if($remainingBalance <= 0)
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                    LUNAS
                                </span>
                            @else
                                <span class="text-xl font-black text-amber-400">
                                    @rupiah($remainingBalance)
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-800">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Daftar Alat yang Disewa
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/60 font-semibold text-slate-400 border-b border-slate-800 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">Item Alat</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4 text-center">Jumlah Disewa</th>
                            <th class="px-6 py-4">Tarif Sewa Harian</th>
                            <th class="px-6 py-4">Subtotal</th>
                            <th class="px-6 py-4 text-center">Kondisi Pengembalian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($rental->items as $ri)
                            <tr class="hover:bg-slate-800/40">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-slate-800 text-emerald-400 border border-slate-700">
                                            {{ $ri->item->code ?? 'ALAT' }}
                                        </span>
                                        <a href="{{ route('items.show', $ri->item_id) }}" class="font-semibold text-white hover:text-emerald-400 transition">
                                            {{ $ri->item->name ?? 'Item Alat' }}
                                        </a>
                                        @if($ri->selected_size)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                                                Ukuran: {{ $ri->selected_size }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ $ri->item->category->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-white">
                                    {{ $ri->quantity }} Unit
                                </td>
                                <td class="px-6 py-4 text-slate-300">
                                    @rupiah($ri->daily_price) / hari
                                </td>
                                <td class="px-6 py-4 font-bold text-emerald-400">
                                    @rupiah($ri->subtotal)
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($ri->return_condition === 'baik')
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Baik
                                        </span>
                                    @elseif($ri->return_condition === 'rusak_ringan')
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            Rusak Ringan
                                        </span>
                                    @elseif($ri->return_condition === 'rusak_berat')
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                            Rusak Berat
                                        </span>
                                    @elseif($ri->return_condition === 'hilang')
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-red-600 text-white">
                                            Hilang
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-500">Belum dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments & Status Logs Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Payment History -->
            <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
                <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="font-bold text-white text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Riwayat Pembayaran
                    </h3>
                </div>

                <div class="divide-y divide-slate-800 text-xs">
                    @forelse($rental->payments as $payment)
                        <div class="p-4 flex items-center justify-between hover:bg-slate-800/40">
                            <div>
                                <span class="font-bold text-white text-sm">@rupiah($payment->amount)</span>
                                <div class="flex items-center space-x-2 mt-0.5">
                                    <span class="uppercase font-semibold text-[10px] text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded border border-emerald-500/20">
                                        {{ str_replace('_', ' ', $payment->type) }}
                                    </span>
                                    <span class="text-slate-400">Metode: {{ ucfirst($payment->method) }}</span>
                                </div>
                            </div>
                            <span class="text-slate-400 font-mono text-[11px]">
                                @indoDate($payment->paid_at, true)
                            </span>
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-500">
                            Belum ada riwayat pembayaran tercatat.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Status Logs Timeline -->
            <div class="rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shadow-sm">
                <div class="p-5 border-b border-slate-800">
                    <h3 class="font-bold text-white text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Jejak Audit Alur Status Transaksi (Section 6.5)
                    </h3>
                </div>

                <div class="p-5 space-y-4">
                    @forelse($rental->statusLogs as $log)
                        <div class="flex items-start space-x-3 text-xs">
                            <div class="w-2 h-2 rounded-full bg-emerald-400 mt-1.5 shrink-0"></div>
                            <div class="flex-1">
                                <p class="text-white font-medium">
                                    Status diubah menjadi <span class="font-bold uppercase text-emerald-300">{{ str_replace('_', ' ', $log->to_status) }}</span>
                                    @if($log->from_status)
                                        (sebelumnya: {{ str_replace('_', ' ', $log->from_status) }})
                                    @endif
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    Oleh: <span class="text-slate-300 font-semibold">{{ $log->user->name ?? 'Sistem' }}</span> &bull;
                                    <span class="font-mono">@indoDate($log->created_at, true)</span>
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-4">Belum ada log status tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Catat Pembayaran -->
    <x-modal name="add-payment-modal" focusable>
        <form method="POST" action="{{ route('rentals.payment', $rental) }}"
              x-data="{ modalMethod: '{{ old('method', $rental->payment_method ?? 'tunai') }}' }"
              class="p-6 bg-slate-900 text-white rounded-2xl border border-slate-800">
            @csrf
            <h3 class="text-base font-bold mb-4 pb-3 border-b border-slate-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Catat Pembayaran Transaksi {{ $rental->code }}
            </h3>

            <div class="space-y-4">
                <div>
                    <label for="amount" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                        Nominal Pembayaran (Rp) <span class="text-rose-400">*</span>
                    </label>
                    <input type="number"
                           id="amount"
                           name="amount"
                           min="1000"
                           step="1000"
                           value="{{ old('amount', max(0, $remainingBalance)) }}"
                           required
                           class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div>
                    <label for="type" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                        Jenis Pembayaran <span class="text-rose-400">*</span>
                    </label>
                    <select id="type"
                            name="type"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500">
                        <option value="pelunasan">Pelunasan Tagihan Sewa</option>
                        <option value="dp">Uang Muka (DP)</option>
                        <option value="denda">Pembayaran Denda (Keterlambatan / Kerusakan)</option>
                        <option value="pengembalian_deposit">Pengembalian Uang Deposit ke Penyewa</option>
                    </select>
                </div>

                <div>
                    <label for="method" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                        Metode Pembayaran <span class="text-rose-400">*</span>
                    </label>
                    <select id="method"
                            name="method"
                            x-model="modalMethod"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-emerald-500">
                        <option value="tunai">Tunai di Basecamp</option>
                        <option value="transfer">QRIS</option>
                    </select>
                </div>

                <div x-show="modalMethod === 'transfer'" x-transition style="display: none;">
                    <x-qris-payment-box :compact="true" title="Scan QRIS Sagara Outdoor" />
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end space-x-3 pt-4 border-t border-slate-800">
                <button type="button" @click="$dispatch('close')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 hover:bg-slate-800 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 transition">
                    Simpan Pembayaran
                </button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
