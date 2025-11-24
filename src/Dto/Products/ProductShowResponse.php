<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductShowResponse')]
class ProductShowResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string', example: 'Szczegóły produktu')]
    public string $message;

    #[OA\Property(ref: '#/components/schemas/Product')]
    public object $data;
}
