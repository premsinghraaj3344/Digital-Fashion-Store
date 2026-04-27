<?php

namespace App\Core\Modules\Order\Services;

use App\Core\Modules\Order\DTOs\OrderDTO;
use App\Core\Modules\Order\Repositories\OrderRepository;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private OrderRepository $orderRepository) {}

    public function getByUser(int $userId, int $perPage = 15): mixed
    {
        return $this->orderRepository->getByUser($userId, $perPage);
    }

    public function getByShop(int $shopId, int $perPage = 15): mixed
    {
        return $this->orderRepository->getByShop($shopId, $perPage);
    }

    public function getById(int $id): Order
    {
        return $this->orderRepository->findOrFail($id);
    }

    public function create(OrderDTO $dto): Order
    {
        return DB::transaction(function () use ($dto) {
            $subtotal = 0;
            $itemsData = [];

            foreach ($dto->items as $item) {
                $variant = ProductVariant::with('product')
                    ->findOrFail($item['variant_id']);

                if ($variant->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["Insufficient stock for: {$variant->product->name} ({$variant->name})"],
                    ]);
                }

                $lineTotal = $variant->price * $item['quantity'];
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product_id'         => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name'       => $variant->product->name,
                    'variant_name'       => $variant->name,
                    'quantity'           => $item['quantity'],
                    'unit_price'         => $variant->price,
                    'total_price'        => $lineTotal,
                ];

                // Decrement stock
                $variant->decrement('stock_quantity', $item['quantity']);
            }

            $tax      = round($subtotal * 0.13, 2); // 13% VAT
            $total    = $subtotal - $dto->discount + $tax;

            $order = $this->orderRepository->create([
                'user_id'          => $dto->userId,
                'shop_id'          => $dto->shopId,
                'status'           => 'pending',
                'subtotal'         => $subtotal,
                'discount'         => $dto->discount,
                'tax'              => $tax,
                'shipping_fee'     => 0,
                'total'            => $total,
                'currency'         => 'NPR',
                'shipping_address' => $dto->shippingAddress,
                'billing_address'  => $dto->billingAddress ?? $dto->shippingAddress,
                'notes'            => $dto->notes,
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }

            return $order->load(['items.product', 'items.variant']);
        });
    }

    public function cancel(int $orderId, int $userId): Order
    {
        $order = $this->orderRepository->findOrFail($orderId);

        if ($order->user_id !== $userId) {
            throw new \Exception('Unauthorized', 403);
        }

        if (!in_array($order->status, ['pending', 'confirmed'])) {
            throw ValidationException::withMessages([
                'status' => ['Order cannot be cancelled at this stage.'],
            ]);
        }

        // Restore stock
        foreach ($order->items as $item) {
            if ($item->product_variant_id) {
                ProductVariant::where('id', $item->product_variant_id)
                    ->increment('stock_quantity', $item->quantity);
            }
        }

        $this->orderRepository->updateStatus($orderId, 'cancelled');

        return $order->fresh();
    }

    public function updateStatus(int $orderId, string $status): Order
    {
        $this->orderRepository->updateStatus($orderId, $status);
        return $this->orderRepository->findOrFail($orderId);
    }
}
