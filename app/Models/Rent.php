<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    protected $fillable = [
        'product_id',
        'customer_name',
        'customer_phone',
        'customer_address',
        'start_date',
        'duration_days',
        'total_price',
        'status'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
