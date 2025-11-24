<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'ProductCreateRequest',
    title: 'Product create request',
    description: 'Request body to create a product'
)]
final class ProductCreateRequest
{
    #[Assert\NotBlank]
    #[OA\Property(type: 'string', example: 'Laptop Pro X', description: 'Product name')]
    public string $name;

    #[Assert\NotBlank]
    #[Assert\Type('numeric')]
    #[OA\Property(type: 'string', example: '5999.99', description: 'Product price')]
    public string $price;

    #[OA\Property(type: 'string', nullable: true, example: 'Nice laptop', description: 'Product description')]
    public ?string $description = null;
}
