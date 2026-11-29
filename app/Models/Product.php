<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'brand',
        'model_series',
        'image',
        'daily_price',
        'deposit_price',
        'stock',
        'status',
        'sensor',
        'video_resolution',
        'mount',
        'description',
        'includes',
        'is_featured',
        'rating',
    ];

    protected $casts = [
        'includes' => 'array',
        'daily_price' => 'integer',
        'deposit_price' => 'integer',
        'stock' => 'integer',
        'is_featured' => 'boolean',
        'rating' => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function rents(): HasMany
    {
        return $this->hasMany(Rent::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->daily_price, 0, ',', '.');
    }

    public function getFormattedDepositAttribute(): string
    {
        return 'Rp ' . number_format($this->deposit_price, 0, ',', '.');
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->status === 'available' && $this->stock > 0;
    }
}
