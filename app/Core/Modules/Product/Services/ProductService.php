<?php

namespace App\Core\Modules\Product\Services;

use App\Core\Modules\Product\DTOs\ProductDTO;
use App\Core\Modules\Product\Repositories\ProductRepository;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(private ProductRepository $productRepository) {}

    public function getAll(array $filters = [], int $perPage = 15): mixed
    {
        return $this->productRepository->getActiveWithFilters($filters, $perPage);
    }

    public function getById(int $id): Product
    {
        return $this->productRepository->findOrFail($id);
    }

    public function getByShop(int $shopId, int $perPage = 15): mixed
    {
        return $this->productRepository->getByShop($shopId, $perPage);
    }

    public function create(int $shopId, ProductDTO $dto): Product
    {
        $data = $dto->toArray();
        $data['shop_id'] = $shopId;
        $data['slug']    = Str::slug($dto->name) . '-' . Str::random(6);

        return $this->productRepository->create($data);
    }

    public function update(int $productId, ProductDTO $dto): Product
    {
        $data = $dto->toArray();

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(6);
        }

        return $this->productRepository->update($productId, $data);
    }

    public function delete(int $productId): bool
    {
        return $this->productRepository->delete($productId);
    }

    public function getTrending(int $limit = 20): mixed
    {
        return $this->productRepository->getTrending($limit);
    }

    public function recordView(int $productId, int $userId): void
    {
        $this->productRepository->incrementViewCount($productId);

        // Dispatch activity for AI scoring
        \App\Models\Activity::create([
            'user_id'      => $userId,
            'subject_type' => Product::class,
            'subject_id'   => $productId,
            'action'       => 'view',
            'weight'       => \App\Models\Activity::$weights['view'],
            'created_at'   => now(),
        ]);
    }

    public function recordLike(int $productId, int $userId): void
    {
        $this->productRepository->incrementLikeCount($productId);

        \App\Models\Activity::create([
            'user_id'      => $userId,
            'subject_type' => Product::class,
            'subject_id'   => $productId,
            'action'       => 'like',
            'weight'       => \App\Models\Activity::$weights['like'],
            'created_at'   => now(),
        ]);

        // Dispatch AI rescoring job
        \App\Jobs\ScoreProductJob::dispatch($productId);
    }
}
