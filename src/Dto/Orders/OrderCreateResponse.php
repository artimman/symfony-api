<?php

declare(strict_types=1);

namespace App\Dto\Orders;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'OrderCreateResponse')]
class OrderCreateResponse
{
    public function __construct(
        #[OA\Property(example: true)]
        public bool $success,
        #[OA\Property(example: 'Zamówienie utworzone')]
        public string $message,

        /** @var array<string,mixed> */
        #[OA\Property(ref: '#/components/schemas/OrderResponse')]
        public array $data,
    ) {
    }
}
