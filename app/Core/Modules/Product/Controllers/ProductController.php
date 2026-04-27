<?php

namespace App\Core\Modules\Product\Controllers;

use App\Core\Base\BaseController;
use App\Core\Modules\Product\DTOs\ProductDTO;
use App\Core\Modules\Product\Requests\StoreProductRequest;
use App\Core\Modules\Product\Requests\UpdateProductRequest;
use App\Core\Modules\Product\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseController
{
    public function __construct(private ProductService $productService) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['category', 'search', 'min_price', 'max_price', 'sort']);
        $perPage = (int) $request->get('per_page', 15);

        $products = $this->productService->getAll($filters, $perPage);
        return $this->paginated($products);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $product = $this->productService->getById($id);

        if ($request->user()) {
            $this->productService->recordView($id, $request->user()->id);
        }

        return $this->success($product->load(['shop', 'variants', 'drop']));
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $shopId = $request->user()->shop->id;
        $dto    = ProductDTO::fromArray($request->validated());

        $product = $this->productService->create($shopId, $dto);
        return $this->created($product->load(['variants']), 'Product created');
    }

    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $dto     = ProductDTO::fromArray($request->validated());
        $product = $this->productService->update($id, $dto);

        return $this->success($product->load(['variants']), 'Product updated');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->productService->delete($id);
        return $this->success(null, 'Product deleted');
    }

    public function trending(): JsonResponse
    {
        $products = $this->productService->getTrending();
        return $this->success($products, 'Trending products');
    }

    public function like(int $id, Request $request): JsonResponse
    {
        $this->productService->recordLike($id, $request->user()->id);
        return $this->success(null, 'Product liked');
    }

    public function byShop(int $shopId, Request $request): JsonResponse
    {
        $perPage  = (int) $request->get('per_page', 15);
        $products = $this->productService->getByShop($shopId, $perPage);
        return $this->paginated($products);
    }
}
