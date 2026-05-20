<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'reference',
        'customer_email',
        'customer_name',
        'subtotal_cents',
        'total_cents',
        'currency',
        'status',
        'stripe_session_id',
        'stripe_payment_intent',
        'paid_at',
    ];

    protected $casts = [
        'subtotal_cents' => 'integer',
        'total_cents'    => 'integer',
        'paid_at'        => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotalAttribute(): float
    {
        return $this->total_cents / 100;
    }
}
