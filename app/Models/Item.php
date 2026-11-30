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

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class)->latest();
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
