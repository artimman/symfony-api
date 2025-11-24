<?php

declare(strict_types=1);

namespace App\Dto\Orders;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'OrderUpdateRequest')]
class OrderUpdateRequest
{
    public function __construct(
        #[OA\Property(example: 'user@example.com')]
        public string $email,
        #[OA\Property(example: '49.99')]
        public string $amount,
        #[OA\Property(example: '190.00')]
        public string $totalPrice,
    ) {
    }
}
