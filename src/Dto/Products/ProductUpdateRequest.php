<?php

declare(strict_types=1);

namespace App\Dto\Products;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'ProductUpdateRequest',
    title: 'Product update request',
    description: 'Full object required for PUT update'
)]
final class ProductUpdateRequest
{
    #[Assert\NotBlank]
    #[OA\Property(type: 'string', example: 'Nowa nazwa produktu')]
    public string $name;

    #[Assert\NotBlank]
    #[Assert\Type('numeric')]
    #[OA\Property(type: 'string', example: '5999.99')]
    public string $price;

    #[Assert\NotNull]
    #[OA\Property(type: 'string', example: 'Nowy opis produktu')]
    public string $description;
}
