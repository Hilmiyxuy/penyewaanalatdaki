<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalItem;
use App\Models\RentalStatusLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalService
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    /**
     * Generate kode transaksi sewa unik berformat TRX-YYYYMMDD-XXXX (Bagian 6.5).
     */
    public function generateTransactionCode(string|Carbon|null $date = null): string
    {
        $targetDate = $date ? Carbon::parse($date) : Carbon::now();
        $datePrefix = 'TRX-'.$targetDate->format('Ymd').'-';

        // Hitung urutan transaksi pada hari tersebut
        $latestRental = Rental::where('code', 'like', "{$datePrefix}%")
            ->orderByDesc('code')
            ->first();

        if (! $latestRental) {
            $nextSequence = 1;
        } else {
            $lastCode = $latestRental->code;
            $lastSequence = (int) substr($lastCode, -4);
            $nextSequence = $lastSequence + 1;
        }

        return $datePrefix.str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Hitung durasi lama sewa dalam hari (selisih hari, minimal 1 hari).
     */
    public function calculateDuration(string|Carbon $startDate, string|Carbon $endDate): int
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        if ($end->lt($start)) {
            throw ValidationException::withMessages([
                'end_date' => 'Tanggal selesai sewa tidak boleh lebih awal dari tanggal mulai sewa.',
            ]);
        }

        $days = (int) $start->diffInDays($end);

        return $days > 0 ? $days : 1;
    }

    /**
     * Hitung rincian biaya sewa multi-item sebelum disimpan (Bagian 6.3).
     */
    public function calculateRentalCosts(array $itemsWithQty, string|Carbon $startDate, string|Carbon $endDate): array
    {
        $duration = $this->calculateDuration($startDate, $endDate);
        $itemCalculations = [];
        $totalRental = 0;

        foreach ($itemsWithQty as $entry) {
            $itemId = $entry['item_id'] ?? null;
            $qty = (int) ($entry['quantity'] ?? 0);

            if (! $itemId || $qty <= 0) {
                continue;
            }

            $item = Item::findOrFail($itemId);
            $dailyPrice = (float) $item->daily_price;
            $subtotal = $dailyPrice * $qty * $duration;

            $itemCalculations[] = [
                'item' => $item,
                'item_id' => $item->id,
                'selected_size' => ! empty($entry['selected_size']) ? trim((string) $entry['selected_size']) : null,
                'quantity' => $qty,
                'daily_price' => $dailyPrice,
                'duration' => $duration,
                'subtotal' => $subtotal,
            ];

            $totalRental += $subtotal;
        }

        return [
            'duration' => $duration,
            'items' => $itemCalculations,
            'total_rental' => $totalRental,
        ];
    }

    /**
     * Buat transaksi pemesanan / booking baru (Bagian 6.1 & 6.2).
     */
    public function createRental(array $data, User $creator): Rental
    {
        $startDate = $data['start_date'];
        $endDate = $data['end_date'];
        $itemsWithQty = $data['items'] ?? [];

        if (empty($itemsWithQty)) {
            throw ValidationException::withMessages([
                'items' => 'Minimal pilih satu alat pendakian yang akan disewa.',
            ]);
        }

        $itemIds = collect($itemsWithQty)->pluck('item_id')->filter()->unique();
        $saleOnlyItem = Item::whereIn('id', $itemIds)->where('type', 'sale')->first();
        if ($saleOnlyItem) {
            throw ValidationException::withMessages([
                'items' => "Barang '{$saleOnlyItem->name}' hanya untuk dijual (beli putus), silakan transaksi melalui menu Pembelian Barang.",
            ]);
        }

        // Cek ketersediaan stok berdasarkan rentang tanggal sewa (cegah double-booking)
        $availability = $this->availabilityService->checkAvailability($itemsWithQty, $startDate, $endDate);
        if (! $availability['is_available']) {
            throw ValidationException::withMessages([
                'items' => implode(' ', $availability['errors']),
            ]);
        }

        $costInfo = $this->calculateRentalCosts($itemsWithQty, $startDate, $endDate);

        return DB::transaction(function () use ($data, $creator, $costInfo, $startDate, $endDate) {
            $deposit = (float) ($data['deposit'] ?? 0);
            $initialPayment = (float) ($data['initial_payment'] ?? 0);
            $paymentMethod = $data['payment_method'] ?? 'tunai';
            $initialStatus = $data['status'] ?? ($initialPayment > 0 ? 'dikonfirmasi' : 'menunggu_konfirmasi');

            $code = $this->generateTransactionCode($startDate);

            // Buat record utama Rental
            $rental = Rental::create([
                'code' => $code,
                'customer_id' => $data['customer_id'],
                'created_by' => $creator->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $initialStatus,
                'rental_total' => $costInfo['total_rental'],
                'late_fee' => 0,
                'damage_fee' => 0,
                'deposit' => $deposit,
                'paid_amount' => 0,
                'payment_method' => $paymentMethod,
                'notes' => $data['notes'] ?? null,
            ]);

            // Buat record RentalItem detail (snapshot harga saat booking)
            foreach ($costInfo['items'] as $itemRow) {
                RentalItem::create([
                    'rental_id' => $rental->id,
                    'item_id' => $itemRow['item_id'],
                    'selected_size' => $itemRow['selected_size'] ?? null,
                    'quantity' => $itemRow['quantity'],
                    'daily_price' => $itemRow['daily_price'],
                    'subtotal' => $itemRow['subtotal'],
                    'returned_quantity' => 0,
                ]);
            }

            // Catat log alur status awal
            RentalStatusLog::create([
                'rental_id' => $rental->id,
                'user_id' => $creator->id,
                'from_status' => null,
                'to_status' => $initialStatus,
            ]);

            // Jika ada pembayaran uang muka (DP) atau pelunasan di muka
            if ($initialPayment > 0) {
                $paymentType = ($initialPayment >= $costInfo['total_rental']) ? 'pelunasan' : 'dp';
                $this->recordPayment($rental, $initialPayment, $paymentType, $paymentMethod, $creator);
            }

            return $rental->load(['customer', 'creator', 'items.item', 'payments', 'statusLogs.user']);
        });
    }

    /**
     * Konfirmasi booking yang berstatus menunggu_konfirmasi -> dikonfirmasi.
     */
    public function confirmRental(Rental $rental, User $user, ?float $paymentAmount = null, ?string $paymentMethod = null): Rental
    {
        if ($rental->status !== 'menunggu_konfirmasi') {
            throw ValidationException::withMessages([
                'status' => "Transaksi tidak dapat dikonfirmasi karena berstatus '{$rental->status}'.",
            ]);
        }

        // Validasi kembali ketersediaan stok sebelum dikonfirmasi memblokir stok
        $itemsWithQty = $rental->items->map(fn ($ri) => [
            'item_id' => $ri->item_id,
            'quantity' => $ri->quantity,
        ])->toArray();

        $check = $this->availabilityService->checkAvailability(
            $itemsWithQty,
            $rental->start_date,
            $rental->end_date,
            $rental->id
        );

        if (! $check['is_available']) {
            throw ValidationException::withMessages([
                'status' => 'Konfirmasi gagal: '.implode(' ', $check['errors']),
            ]);
        }

        return DB::transaction(function () use ($rental, $user, $paymentAmount, $paymentMethod) {
            $fromStatus = $rental->status;
            $rental->status = 'dikonfirmasi';
            $rental->save();

            RentalStatusLog::create([
                'rental_id' => $rental->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => 'dikonfirmasi',
            ]);

            if ($paymentAmount && $paymentAmount > 0) {
                $method = $paymentMethod ?? $rental->payment_method;
                $paymentType = ($rental->paid_amount + $paymentAmount >= $rental->rental_total) ? 'pelunasan' : 'dp';
                $this->recordPayment($rental, $paymentAmount, $paymentType, $method, $user);
            }

            return $rental;
        });
    }

    /**
     * Proses pengambilan barang oleh pelanggan: dikonfirmasi -> dipinjam.
     */
    public function processPickup(Rental $rental, User $user, ?float $paymentAmount = null, ?string $paymentMethod = null): Rental
    {
        if ($rental->status !== 'dikonfirmasi') {
            throw ValidationException::withMessages([
                'status' => "Barang hanya dapat diambil jika status transaksi sudah 'dikonfirmasi'.",
            ]);
        }

        return DB::transaction(function () use ($rental, $user, $paymentAmount, $paymentMethod) {
            $fromStatus = $rental->status;
            $rental->status = 'dipinjam';
            $rental->save();

            RentalStatusLog::create([
                'rental_id' => $rental->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => 'dipinjam',
            ]);

            // Jika ada pembayaran sisa sewa saat serah terima barang
            if ($paymentAmount && $paymentAmount > 0) {
                $method = $paymentMethod ?? $rental->payment_method;
                $paymentType = ($rental->paid_amount + $paymentAmount >= $rental->rental_total) ? 'pelunasan' : 'dp';
                $this->recordPayment($rental, $paymentAmount, $paymentType, $method, $user);
            }

            return $rental;
        });
    }

    /**
     * Batalkan booking: menunggu_konfirmasi/dikonfirmasi -> dibatalkan.
     */
    public function cancelRental(Rental $rental, User $user, ?string $reason = null): Rental
    {
        if (in_array($rental->status, ['dipinjam', 'dikembalikan', 'dibatalkan'])) {
            throw ValidationException::withMessages([
                'status' => "Transaksi berstatus '{$rental->status}' tidak dapat dibatalkan.",
            ]);
        }

        return DB::transaction(function () use ($rental, $user, $reason) {
            $fromStatus = $rental->status;
            $rental->status = 'dibatalkan';
            if ($reason) {
                $rental->notes = trim(($rental->notes ?? '')."\n[Batal]: ".$reason);
            }
            $rental->save();

            RentalStatusLog::create([
                'rental_id' => $rental->id,
                'user_id' => $user->id,
                'from_status' => $fromStatus,
                'to_status' => 'dibatalkan',
            ]);

            return $rental;
        });
    }

    /**
     * Catat pembayaran masuk ke tabel payments dan perbarui paid_amount pada Rental.
     */
    public function recordPayment(Rental $rental, float $amount, string $type, string $method, User $user): Payment
    {
        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Nominal pembayaran harus lebih dari Rp 0.',
            ]);
        }

        return DB::transaction(function () use ($rental, $amount, $type, $method) {
            $payment = Payment::create([
                'rental_id' => $rental->id,
                'amount' => $amount,
                'type' => $type,
                'method' => $method,
                'paid_at' => Carbon::now(),
            ]);

            // Jika jenis pengembalian_deposit, mengurangi net pembayaran atau dicatat terpisah
            if ($type === 'pengembalian_deposit') {
                $rental->deposit = max(0, (float) $rental->deposit - $amount);
            } else {
                $rental->paid_amount = (float) $rental->paid_amount + $amount;
            }
            $rental->save();

            return $payment;
        });
    }
}
