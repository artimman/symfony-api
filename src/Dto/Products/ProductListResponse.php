<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductListResponse')]
class ProductListResponse
{
    public function __construct(
        #[OA\Property(example: true)]
        public bool $success,
        #[OA\Property(example: 'Lista produktów')]
        public string $message,

        /** @var array<string,mixed> */
        #[OA\Property(
            type: 'object',
            properties: [
                new OA\Property(
                    property: 'products',
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/ProductResponse')
                ),
            ]
        )]
        public array $data = [],
    ) {
    }
}
