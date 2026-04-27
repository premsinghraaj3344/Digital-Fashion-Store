<?php

namespace App\Core\Modules\Product\DTOs;

class ProductDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly string $category,
        public readonly float $basePrice,
        public readonly ?float $salePrice = null,
        public readonly ?int $dropId = null,
        public readonly array $tags = [],
        public readonly array $media = [],
        public readonly string $status = 'draft',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name:        $data['name'],
            description: $data['description'],
            category:    $data['category'],
            basePrice:   (float) $data['base_price'],
            salePrice:   isset($data['sale_price']) ? (float) $data['sale_price'] : null,
            dropId:      $data['drop_id'] ?? null,
            tags:        $data['tags'] ?? [],
            media:       $data['media'] ?? [],
            status:      $data['status'] ?? 'draft',
        );
    }

    public function toArray(): array
    {
        return [
            'name'        => $this->name,
            'description' => $this->description,
            'category'    => $this->category,
            'base_price'  => $this->basePrice,
            'sale_price'  => $this->salePrice,
            'drop_id'     => $this->dropId,
            'tags'        => $this->tags,
            'media'       => $this->media,
            'status'      => $this->status,
        ];
    }
}
