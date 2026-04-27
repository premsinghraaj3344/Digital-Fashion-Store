<?php

namespace App\Core\Modules\Order\DTOs;

class OrderDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly int $shopId,
        public readonly array $items,
        public readonly array $shippingAddress,
        public readonly ?array $billingAddress = null,
        public readonly ?string $notes = null,
        public readonly float $discount = 0,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId:          $data['user_id'],
            shopId:          $data['shop_id'],
            items:           $data['items'],
            shippingAddress: $data['shipping_address'],
            billingAddress:  $data['billing_address'] ?? null,
            notes:           $data['notes'] ?? null,
            discount:        (float) ($data['discount'] ?? 0),
        );
    }
}
