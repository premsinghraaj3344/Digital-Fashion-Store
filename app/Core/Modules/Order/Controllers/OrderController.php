<?php

namespace App\Core\Modules\Order\Controllers;

use App\Core\Base\BaseController;
use App\Core\Modules\Order\DTOs\OrderDTO;
use App\Core\Modules\Order\Requests\StoreOrderRequest;
use App\Core\Modules\Order\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseController
{
    public function __construct(private OrderService $orderService) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 15);
        $orders  = $this->orderService->getByUser($request->user()->id, $perPage);
        return $this->paginated($orders);
    }

    public function show(int $id): JsonResponse
    {
        $order = $this->orderService->getById($id);
        return $this->success($order->load(['items.product', 'items.variant', 'payment', 'shop']));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $data           = $request->validated();
        $data['user_id'] = $request->user()->id;

        $dto   = OrderDTO::fromArray($data);
        $order = $this->orderService->create($dto);

        return $this->created($order, 'Order placed successfully');
    }

    public function cancel(int $id, Request $request): JsonResponse
    {
        $order = $this->orderService->cancel($id, $request->user()->id);
        return $this->success($order, 'Order cancelled');
    }

    public function shopOrders(Request $request): JsonResponse
    {
        $shopId  = $request->user()->shop->id;
        $perPage = (int) $request->get('per_page', 15);
        $orders  = $this->orderService->getByShop($shopId, $perPage);
        return $this->paginated($orders);
    }

    public function updateStatus(int $id, Request $request): JsonResponse
    {
        $request->validate(['status' => 'required|in:confirmed,shipped,delivered,cancelled']);
        $order = $this->orderService->updateStatus($id, $request->status);
        return $this->success($order, 'Order status updated');
    }
}
