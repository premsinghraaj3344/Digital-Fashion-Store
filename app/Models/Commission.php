<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'shop_id', 'order_total', 'commission_rate',
        'commission_amount', 'seller_amount', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'order_total'       => 'decimal:2',
            'commission_rate'   => 'decimal:4',
            'commission_amount' => 'decimal:2',
            'seller_amount'     => 'decimal:2',
            'paid_at'           => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}
