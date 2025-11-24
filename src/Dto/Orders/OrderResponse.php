<?php

declare(strict_types=1);

namespace App\Dto\Orders;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'OrderResponse')]
class OrderResponse
{
    public function __construct(
        #[OA\Property(type: 'integer', example: 10)]
        public int $id,
        #[OA\Property(type: 'string', example: '2025-11-12 00:00:00')]
        public string $createdAt,
        #[OA\Property(type: 'string', example: '99.99')]
        public string $total,

        /** @var array<string,mixed> */
        #[OA\Property(
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/OrderItemResponse')
        )]
        public array $items,
    ) {
    }
}
