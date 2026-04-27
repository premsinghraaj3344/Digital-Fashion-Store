<?php

namespace App\Models;

use App\Core\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes, HasUuid;

    protected $fillable = [
        'uuid', 'shop_id', 'drop_id', 'name', 'slug', 'description',
        'category', 'tags', 'base_price', 'sale_price', 'currency',
        'status', 'is_featured', 'media', 'ai_score', 'view_count',
        'like_count', 'purchase_count', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'tags'        => 'array',
            'media'       => 'array',
            'meta'        => 'array',
            'is_featured' => 'boolean',
            'base_price'  => 'decimal:2',
            'sale_price'  => 'decimal:2',
            'ai_score'    => 'float',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function drop(): BelongsTo
    {
        return $this->belongsTo(Drop::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeTrending($query)
    {
        return $query->orderByDesc('ai_score');
    }
}
