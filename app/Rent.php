<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'product_id',
        'days',
        'total_price'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
