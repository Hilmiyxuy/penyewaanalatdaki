<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'identity_number',
        'phone',
        'address',
        'notes',
        'bonus_claimed_count',
        'last_bonus_claimed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bonus_claimed_count' => 'integer',
            'last_bonus_claimed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getNikAttribute(): ?string
    {
        return $this->identity_number;
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Total seluruh riwayat booking sewa pelanggan seumur hidup.
     */
    public function totalBookingsCount(): int
    {
        return $this->rentals_count ?? $this->rentals()->count();
    }

    /**
     * Hitungan progres booking dalam siklus loyalitas saat ini (reset ke 0 setiap bonus diberikan/diklaim).
     */
    public function currentCycleBookings(): int
    {
        $claimed = (int) ($this->bonus_claimed_count ?? 0);
        $total = $this->totalBookingsCount();

        return max(0, $total - ($claimed * 10));
    }

    /**
     * Cek apakah pelanggan saat ini berhak menerima bonus (mencapai 10 kali booking dalam siklus aktif).
     */
    public function isEligibleForBonus(): bool
    {
        return $this->currentCycleBookings() >= 10;
    }

    /**
     * Sisa booking yang diperlukan untuk mencapai bonus loyalitas 10x pada siklus saat ini.
     */
    public function bookingsUntilBonus(): int
    {
        return max(0, 10 - $this->currentCycleBookings());
    }

    /**
     * Catat penyerahan bonus ke pelanggan dan reset penghitung booking kembali ke 0.
     */
    public function claimBonus(): void
    {
        $this->increment('bonus_claimed_count');
        $this->update(['last_bonus_claimed_at' => now()]);
    }
}
