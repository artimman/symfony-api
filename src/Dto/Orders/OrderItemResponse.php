<?php

declare(strict_types=1);

namespace App\Dto\Orders;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'OrderItemResponse')]
class OrderItemResponse
{
    public function __construct(
        #[OA\Property(example: 55)]
        public int $id,
        #[OA\Property(example: 2)]
        public int $quantity,
        #[OA\Property(example: '49.99')]
        public string $price,
        #[OA\Property(example: '99.98')]
        public string $lineTotal,

        /** @var array<string,mixed> */
        #[OA\Property(ref: '#/components/schemas/ProductResponse')]
        public array $product,
    ) {
    }
}
