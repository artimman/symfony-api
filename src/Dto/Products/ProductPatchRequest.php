<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductPatchRequest')]
class ProductPatchRequest
{
    public function __construct(
        #[OA\Property(nullable: true, example: 'Nowa nazwa')]
        public ?string $name = null,
        #[OA\Property(nullable: true, example: '99.99')]
        public ?string $price = null,
        #[OA\Property(nullable: true, example: 'Nowy opis')]
        public ?string $description = null,
    ) {
    }
}
