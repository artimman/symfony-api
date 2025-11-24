<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductResponse')]
class ProductResponse
{
    public function __construct(
        #[OA\Property(example: 1)]
        public int $id,
        #[OA\Property(example: 'Laptop XYZ')]
        public string $name,
        #[OA\Property(example: '4999.99')]
        public string $price,
        #[OA\Property(example: 'Mocny laptop...', nullable: true)]
        public ?string $description,
    ) {
    }
}
