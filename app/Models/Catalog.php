<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Catalog extends Model
{
    protected $table = 'catalog';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'product_id',
        'nama_produk',
        'deskripsi',
        'gambar',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}