<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'type',
        'size',
        'code',
        'name',
        'description',
        'photo',
        'daily_price',
        'total_stock',
        'damaged_stock',
        'replacement_value',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'daily_price' => 'decimal:2',
            'replacement_value' => 'decimal:2',
            'is_active' => 'boolean',
            'total_stock' => 'integer',
            'damaged_stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function rentalItems(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class)->latest();
    }

    /**
     * Scope item yang disewakan.
     */
    public function scopeRentable($query)
    {
        return $query->where('type', 'rent');
    }

    /**
     * Scope barang yang dijual (beli putus).
     */
    public function scopeSellable($query)
    {
        return $query->where('type', 'sale');
    }

    /**
     * Cek apakah item bertipe barang dijual.
     */
    public function isForSale(): bool
    {
        return $this->type === 'sale';
    }

    /**
     * Cek apakah item bertipe barang disewa.
     */
    public function isForRent(): bool
    {
        return ($this->type ?? 'rent') === 'rent';
    }

    /**
     * Jumlah unit yang sedang dibooking atau dibawa penyewa (status aktif).
     */
    public function getRentedStockAttribute(): int
    {
        return (int) $this->rentalItems()
            ->whereHas('rental', fn ($query) => $query->whereIn('status', ['dipinjam', 'dikonfirmasi', 'menunggu_konfirmasi']))
            ->sum('quantity');
    }

    /**
     * Stok fisik yang siap dipinjam saat ini.
     */
    public function getAvailableStockAttribute(): int
    {
        return max(0, (int) $this->total_stock - (int) $this->damaged_stock - $this->rented_stock);
    }

    /**
     * Daftar opsi ukuran yang tersedia dari kolom size (contoh: "M, L, XL" atau "39 - 43").
     *
     * @return array<int, string>
     */
    public function getAvailableSizesAttribute(): array
    {
        $raw = trim((string) $this->size);
        if ($raw === '') {
            return [];
        }

        if (preg_match('/^(\d+)\s*-\s*(\d+)$/', $raw, $matches)) {
            $start = (int) $matches[1];
            $end = (int) $matches[2];
            if ($end >= $start && ($end - $start) <= 20) {
                return array_map('strval', range($start, $end));
            }
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw)), fn (string $s) => $s !== ''));
    }

    /**
     * URL Foto barang atau fallback.
     */
    public function getPhotoUrlAttribute(): string
    {
        if (! $this->photo) {
            return '';
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }

        if (file_exists(public_path($this->photo))) {
            return asset($this->photo);
        }

        if (Storage::disk('public')->exists($this->photo)) {
            return asset('storage/'.$this->photo);
        }

        return asset($this->photo);
    }
}
