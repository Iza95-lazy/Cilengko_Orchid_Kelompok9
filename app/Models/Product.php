<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Tentukan kolom mana saja yang boleh diisi (mass assignment)
    protected $fillable = [
        'name',
        'sku',
        'price',
        'stock',
        'status',
        'image',
    ];

    public function catalog()
    {
        return $this->hasOne(Catalog::class, 'nama_produk', 'name');
    }
}