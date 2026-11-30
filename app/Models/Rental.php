<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'customer_id',
        'created_by',
        'start_date',
        'end_date',
        'returned_at',
        'status',
        'rental_total',
        'late_fee',
        'damage_fee',
        'deposit',
        'paid_amount',
        'payment_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'returned_at' => 'datetime',
            'rental_total' => 'decimal:2',
            'late_fee' => 'decimal:2',
            'damage_fee' => 'decimal:2',
            'deposit' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    public function rentalItems(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(RentalStatusLog::class);
    }

    public function totalBill(): float
    {
        return (float) ($this->rental_total + $this->late_fee + $this->damage_fee);
    }

    public function remainingPayment(): float
    {
        return (float) ($this->totalBill() - $this->paid_amount);
    }

    public function duration(): int
    {
        $start = Carbon::parse($this->start_date)->startOfDay();
        $end = Carbon::parse($this->end_date)->startOfDay();
        $days = (int) $start->diffInDays($end);

        return $days > 0 ? $days : 1;
    }
}
