<?php

namespace App\Core\Modules\Product\Repositories;

use App\Core\Base\BaseRepository;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function getByShop(int $shopId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->where('shop_id', $shopId)
            ->with(['variants', 'shop'])
            ->latest()
            ->paginate($perPage);
    }

    public function getActiveWithFilters(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->active()->with(['shop', 'variants']);

        if (!empty($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('description', 'like', "%{$filters['search']}%");
            });
        }

        if (!empty($filters['min_price'])) {
            $query->where('base_price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('base_price', '<=', $filters['max_price']);
        }

        $sort = $filters['sort'] ?? 'latest';
        match ($sort) {
            'price_asc'  => $query->orderBy('base_price'),
            'price_desc' => $query->orderByDesc('base_price'),
            'trending'   => $query->orderByDesc('ai_score'),
            'popular'    => $query->orderByDesc('view_count'),
            default      => $query->latest(),
        };

        return $query->paginate($perPage);
    }

    public function getTrending(int $limit = 20): mixed
    {
        return $this->model->active()
            ->with(['shop'])
            ->orderByDesc('ai_score')
            ->limit($limit)
            ->get();
    }

    public function incrementViewCount(int $productId): void
    {
        $this->model->where('id', $productId)->increment('view_count');
    }

    public function incrementLikeCount(int $productId): void
    {
        $this->model->where('id', $productId)->increment('like_count');
    }

    public function updateAiScore(int $productId, float $score): void
    {
        $this->model->where('id', $productId)->update(['ai_score' => $score]);
    }

    public function getByIds(array $ids): mixed
    {
        return $this->model->whereIn('id', $ids)
            ->with(['shop', 'variants'])
            ->get();
    }
}
