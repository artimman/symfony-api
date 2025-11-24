<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'RegisterResponse')]
class RegisterResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string', example: 'Rejestracja zakończona pomyślnie')]
    public string $message;
}
