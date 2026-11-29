<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Rent extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_code',
        'product_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_nik',
        'customer_address',
        'guarantee_type',
        'start_date',
        'end_date',
        'duration_days',
        'price_per_day',
        'total_price',
        'payment_method',
        'payment_status',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'duration_days' => 'integer',
        'price_per_day' => 'integer',
        'total_price' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($rent) {
            if (empty($rent->rental_code)) {
                $rent->rental_code = 'LR-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getFormattedPricePerDayAttribute(): string
    {
        return 'Rp ' . number_format($this->price_per_day, 0, ',', '.');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'confirmed' => ['bg' => 'bg-blue-100 text-blue-800 border-blue-200', 'label' => 'Terkonfirmasi'],
            'active' => ['bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200', 'label' => 'Sedang Disewa'],
            'completed' => ['bg' => 'bg-purple-100 text-purple-800 border-purple-200', 'label' => 'Selesai'],
            'cancelled' => ['bg' => 'bg-rose-100 text-rose-800 border-rose-200', 'label' => 'Dibatalkan'],
            default => ['bg' => 'bg-amber-100 text-amber-800 border-amber-200', 'label' => 'Menunggu Konfirmasi'],
        };
    }
}
