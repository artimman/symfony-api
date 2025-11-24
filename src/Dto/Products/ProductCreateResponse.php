<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'ProductCreateResponse')]
class ProductCreateResponse
{
    #[OA\Property(type: 'boolean')]
    public bool $success;

    #[OA\Property(type: 'string')]
    public string $message;

    #[OA\Property(ref: '#/components/schemas/Product')]
    public object $data;
}
