<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderTrackingEvent extends Model
{
    public const STATUSES = [
        'dikemas' => 'Pesanan dikemas',
        'diserahkan_kurir' => 'Diserahkan ke kurir',
        'dalam_perjalanan' => 'Dalam perjalanan',
        'tiba_di_kota_tujuan' => 'Tiba di kota tujuan',
        'terkirim' => 'Terkirim',
    ];

    protected $fillable = [
        'order_id',
        'status',
        'location',
        'note',
        'occurred_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function label(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}