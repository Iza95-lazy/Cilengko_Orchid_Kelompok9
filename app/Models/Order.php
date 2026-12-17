<?php

namespace App\Models;

use App\Mail\OrderStatusMail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Mail;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_code',
        'business_name',
        'contact_person',
        'whatsapp',
        'address',
        'city',
        'postal_code',
        'payment_method',
        'subtotal',
        'shipping_cost',
        'total',
        'total_pots',
        'payment_status',
        'order_status',
        'cancel_reason', 
        'cancel_requested_at', 
        'refund_status', 
        'cancelled_at',
    ];

    protected $casts = [
        'cancel_requested_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function sendStatusEmail(string $event): void
    {
        $this->loadMissing(['user', 'items']);

        if (! $this->user?->email) {
            return;
        }

        try {
            Mail::to($this->user->email)->send(new OrderStatusMail($this, $event));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}