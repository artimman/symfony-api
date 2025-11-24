<?php

declare(strict_types=1);

namespace App\Dto\Orders;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'OrderCreateRequest',
    description: 'Dane potrzebne do utworzenia zamówienia'
)]
class OrderCreateRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Email]
        #[OA\Property(example: 'user@example.com')]
        public string $email,
        #[Assert\NotBlank]
        #[Assert\Type('numeric')]
        #[Assert\GreaterThan(0)]
        #[OA\Property(example: '49.99')]
        public string $amount,
    ) {
    }
}
