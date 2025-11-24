<?php

declare(strict_types=1);

namespace App\Dto;

use App\Entity\Product;

class ProductDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $price,
        public ?string $description = null,
        public ?string $createdAt = null,
    ) {
    }

    public static function fromEntity(Product $product): self
    {
        return new self(
            id: $product->getId(),
            name: $product->getName(),
            price: $product->getPrice(),
            description: $product->getDescription(),
            createdAt: $product->getCreatedAt()?->format('Y-m-d H:i:s')
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'description' => $this->description,
            'createdAt' => $this->createdAt,
        ];
    }
}
