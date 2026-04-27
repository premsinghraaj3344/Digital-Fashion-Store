<?php

namespace App\Core\Modules\Order\Repositories;

use App\Core\Base\BaseRepository;
use App\Models\Order;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function getByUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->where('user_id', $userId)
            ->with(['items.product', 'items.variant', 'payment', 'shop'])
            ->latest()
            ->paginate($perPage);
    }

    public function getByShop(int $shopId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->where('shop_id', $shopId)
            ->with(['items.product', 'user', 'payment'])
            ->latest()
            ->paginate($perPage);
    }

    public function findByOrderNumber(string $orderNumber): ?Order
    {
        return $this->model
            ->where('order_number', $orderNumber)
            ->with(['items.product', 'payment', 'user'])
            ->first();
    }

    public function updateStatus(int $orderId, string $status): void
    {
        $this->model->where('id', $orderId)->update(['status' => $status]);
    }
}
