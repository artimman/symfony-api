<?php

declare(strict_types=1);

namespace App\Dto\Cart;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'CartAddResponse')]
class CartAddResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string')]
    public string $message;

    /**
     * @var array<string,mixed>
     */
    #[OA\Property(type: 'object')]
    public array $data;
}
