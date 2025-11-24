<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductSingleResponse')]
class ProductSingleResponse
{
    public function __construct(
        #[OA\Property(example: true)]
        public bool $success,
        #[OA\Property(example: 'Szczegóły produktu')]
        public string $message,

        /** @var array<string,mixed> */
        #[OA\Property(
            type: 'object',
            properties: [
                new OA\Property(property: 'product', ref: '#/components/schemas/ProductResponse'),
            ]
        )]
        public array $data,
    ) {
    }
}
