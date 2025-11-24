<?php

declare(strict_types=1);

namespace App\Dto\Cart;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'CartRemoveResponse')]
class CartRemoveResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string', example: 'Produkt usunięty z koszyka')]
    public string $message;

    /**
     * @var array<string,mixed>
     */
    #[OA\Property(type: 'object')]
    public array $data = [];
}
