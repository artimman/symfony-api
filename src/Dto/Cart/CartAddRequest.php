<?php

declare(strict_types=1);

namespace App\Dto\Cart;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'CartAddRequest',
    required: ['product_id', 'quantity']
)]
class CartAddRequest
{
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[OA\Property(type: 'integer', example: 1)]
    public int $product_id;

    #[Assert\NotBlank]
    #[OA\Property(type: 'integer', example: 1)]
    public int $quantity;
}
