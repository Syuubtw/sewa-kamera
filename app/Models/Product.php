<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'harga', 'gambar',
        'tipe', 'resolusi', 'sensor', 'lensa', 'fitur'
    ];

    protected $casts = [
        'specs' => 'array',
    ];

    public function rents()
    {
        return $this->hasMany(Rent::class);
    }
}
