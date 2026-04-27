<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Activity extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'subject_type', 'subject_id',
        'action', 'weight', 'meta', 'created_at',
    ];

    protected function casts(): array
    {
        return [
            'meta'       => 'array',
            'weight'     => 'float',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    // Action weights for AI scoring
    public static array $weights = [
        'view'     => 1.0,
        'like'     => 2.0,
        'share'    => 3.0,
        'cart'     => 4.0,
        'purchase' => 10.0,
    ];
}
