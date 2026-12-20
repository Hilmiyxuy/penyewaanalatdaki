<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalStatusLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $staff = User::where('role', 'staff')->first();
        $staffList = [$admin->id, $staff->id];

        $customers = Customer::all();
        $items = Item::rentable()->get();

        if ($customers->isEmpty() || $items->isEmpty()) {
            return;
        }

        // Generate exactly 62 transactions across the last 6 months (May 2026 - Oct 2026)
        $statuses = [];
        // 48 dikembalikan (historical completed)
        for ($i = 0; $i < 48; $i++) {
            $statuses[] = 'dikembalikan';
        }
        // 6 dipinjam (active ongoing)
        for ($i = 0; $i < 6; $i++) {
            $statuses[] = 'dipinjam';
        }
        // 4 dikonfirmasi (upcoming confirmed)
        for ($i = 0; $i < 4; $i++) {
            $statuses[] = 'dikonfirmasi';
        }
        // 2 menunggu_konfirmasi (pending)
        for ($i = 0; $i < 2; $i++) {
            $statuses[] = 'menunggu_konfirmasi';
        }
        // 2 dibatalkan (cancelled)
        for ($i = 0; $i < 2; $i++) {
            $statuses[] = 'dibatalkan';
        }

        DB::transaction(function () use ($statuses, $customers, $items, $staffList) {
            $baseDate = Carbon::parse('2026-10-05');
            $counter = 1001;

            foreach ($statuses as $index => $status) {
                $customer = $customers[$index % $customers->count()];
                $userId = $staffList[$index % count($staffList)];

                // Calculate dates
                if ($status === 'dikembalikan') {
                    // Spread across 180 days prior
                    $daysAgo = (int) (($index / 48) * 170) + 5;
                    $duration = ($index % 3) + 2; // 2 to 4 days
                    $startDate = $baseDate->copy()->subDays($daysAgo);
                    $endDate = $startDate->copy()->addDays($duration - 1);

                    // Some orders have late return (approx 1 in 6)
                    $isLate = ($index % 6 === 0);
                    $lateDays = $isLate ? 1 : 0;
                    $returnedAt = $endDate->copy()->addDays($lateDays)->setTime(16, 0);
                } elseif ($status === 'dipinjam') {
                    // Ongoing right now
                    $startDate = $baseDate->copy()->subDays($index % 2 + 1);
                    $duration = 3;
                    $endDate = $startDate->copy()->addDays($duration - 1);
                    $returnedAt = null;
                } elseif ($status === 'dikonfirmasi' || $status === 'menunggu_konfirmasi') {
                    // Future bookings
                    $startDate = $baseDate->copy()->addDays(($index % 4) + 1);
                    $duration = 2;
                    $endDate = $startDate->copy()->addDays($duration - 1);
                    $returnedAt = null;
                } else { // dibatalkan
                    $startDate = $baseDate->copy()->subDays($index * 10 + 10);
                    $duration = 2;
                    $endDate = $startDate->copy()->addDays($duration - 1);
                    $returnedAt = null;
                }

                $code = 'TRX-'.$startDate->format('Ymd').'-'.str_pad($counter++, 4, '0', STR_PAD_LEFT);
                $paymentMethod = ($index % 2 === 0) ? 'transfer' : 'tunai';

                // Pick 1 to 3 items
                $numItems = ($index % 3) + 1;
                $selectedItems = $items->shuffle()->take($numItems);

                $rentalTotal = 0;
                $damageFeeTotal = 0;
                $lateFeeTotal = 0;
                $itemsData = [];

                $durationDays = max(1, (int) $startDate->diffInDays($endDate));

                foreach ($selectedItems as $itemIndex => $item) {
                    $qty = min($item->total_stock, ($itemIndex % 2) + 1);
                    $itemDailyPrice = $item->daily_price;
                    $itemSubtotal = $itemDailyPrice * $qty * $durationDays;
                    $rentalTotal += $itemSubtotal;

                    $condition = 'baik';
                    $itemDamageFee = 0;

                    if ($status === 'dikembalikan') {
                        // Rare damage cases
                        if ($index === 5) {
                            $condition = 'rusak_ringan';
                            $itemDamageFee = $item->replacement_value * 0.25;
                        } elseif ($index === 17) {
                            $condition = 'rusak_berat';
                            $itemDamageFee = $item->replacement_value * 0.75;
                        } elseif ($index === 29) {
                            $condition = 'hilang';
                            $itemDamageFee = $item->replacement_value * 1.00;
                        }
                    }

                    $damageFeeTotal += $itemDamageFee;

                    $itemsData[] = [
                        'item_id' => $item->id,
                        'quantity' => $qty,
                        'daily_price' => $itemDailyPrice,
                        'subtotal' => $itemSubtotal,
                        'return_condition' => ($status === 'dikembalikan') ? $condition : null,
                        'returned_quantity' => ($status === 'dikembalikan') ? $qty : 0,
                        'damage_fee' => $itemDamageFee,
                    ];
                }

                if ($status === 'dikembalikan' && isset($isLate) && $isLate) {
                    // Late fee = daily_price * qty * 1 day
                    $lateFeeTotal = ($rentalTotal / $durationDays) * 1;
                }

                $deposit = 50000;
                $totalTagihan = $rentalTotal + $lateFeeTotal + $damageFeeTotal;

                if ($status === 'dikembalikan') {
                    $paidAmount = $totalTagihan;
                } elseif ($status === 'dipinjam') {
                    $paidAmount = $deposit + ($rentalTotal * 0.5); // DP + deposit
                } elseif ($status === 'dikonfirmasi') {
                    $paidAmount = $deposit;
                } else {
                    $paidAmount = 0;
                }

                $rental = Rental::create([
                    'code' => $code,
                    'customer_id' => $customer->id,
                    'created_by' => $userId,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'returned_at' => $returnedAt,
                    'status' => $status,
                    'rental_total' => $rentalTotal,
                    'late_fee' => $lateFeeTotal,
                    'damage_fee' => $damageFeeTotal,
                    'deposit' => $deposit,
                    'paid_amount' => $paidAmount,
                    'payment_method' => $paymentMethod,
                    'notes' => 'Tujuan pendakian: '.['Gunung Semeru', 'Gunung Rinjani', 'Gunung Arjuno', 'Gunung Prau', 'Gunung Lawu'][$index % 5],
                    'created_at' => $startDate->copy()->subDays(2),
                    'updated_at' => $returnedAt ?? $startDate,
                ]);

                foreach ($itemsData as $iData) {
                    $rental->items()->create($iData);
                }

                // Add Payments
                if ($paidAmount > 0) {
                    if ($status === 'dikembalikan') {
                        // DP
                        Payment::create([
                            'rental_id' => $rental->id,
                            'amount' => $deposit,
                            'type' => 'dp',
                            'method' => $paymentMethod,
                            'paid_at' => $startDate->copy()->subDays(2),
                        ]);

                        // Pelunasan sewa
                        Payment::create([
                            'rental_id' => $rental->id,
                            'amount' => max(0, $rentalTotal - $deposit),
                            'type' => 'pelunasan',
                            'method' => $paymentMethod,
                            'paid_at' => $startDate,
                        ]);

                        // Denda jika ada
                        if ($lateFeeTotal + $damageFeeTotal > 0) {
                            Payment::create([
                                'rental_id' => $rental->id,
                                'amount' => $lateFeeTotal + $damageFeeTotal,
                                'type' => 'denda',
                                'method' => $paymentMethod,
                                'paid_at' => $returnedAt,
                            ]);
                        }
                    } else {
                        // DP
                        Payment::create([
                            'rental_id' => $rental->id,
                            'amount' => $paidAmount,
                            'type' => 'dp',
                            'method' => $paymentMethod,
                            'paid_at' => $startDate->copy()->subDays(1),
                        ]);
                    }
                }

                // Add Status Logs
                RentalStatusLog::create([
                    'rental_id' => $rental->id,
                    'user_id' => $userId,
                    'from_status' => null,
                    'to_status' => 'menunggu_konfirmasi',
                    'created_at' => $startDate->copy()->subDays(2),
                ]);

                if ($status !== 'menunggu_konfirmasi') {
                    if ($status === 'dibatalkan') {
                        RentalStatusLog::create([
                            'rental_id' => $rental->id,
                            'user_id' => $userId,
                            'from_status' => 'menunggu_konfirmasi',
                            'to_status' => 'dibatalkan',
                            'created_at' => $startDate->copy()->subDays(1),
                        ]);
                    } else {
                        RentalStatusLog::create([
                            'rental_id' => $rental->id,
                            'user_id' => $userId,
                            'from_status' => 'menunggu_konfirmasi',
                            'to_status' => 'dikonfirmasi',
                            'created_at' => $startDate->copy()->subDays(1),
                        ]);

                        if (in_array($status, ['dipinjam', 'dikembalikan'])) {
                            RentalStatusLog::create([
                                'rental_id' => $rental->id,
                                'user_id' => $userId,
                                'from_status' => 'dikonfirmasi',
                                'to_status' => 'dipinjam',
                                'created_at' => $startDate,
                            ]);
                        }

                        if ($status === 'dikembalikan') {
                            RentalStatusLog::create([
                                'rental_id' => $rental->id,
                                'user_id' => $userId,
                                'from_status' => 'dipinjam',
                                'to_status' => 'dikembalikan',
                                'created_at' => $returnedAt,
                            ]);
                        }
                    }
                }
            }
        });
    }
}
