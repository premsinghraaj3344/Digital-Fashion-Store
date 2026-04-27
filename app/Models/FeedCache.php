<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedCache extends Model
{
    use HasFactory;

    protected $table = 'feed_cache';

    protected $fillable = [
        'user_id', 'product_id', 'score', 'position', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'score'      => 'float',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
