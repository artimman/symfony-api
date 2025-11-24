<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'LogoutResponse')]
class LogoutResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string', example: 'Wylogowano, refresh token usunięty')]
    public string $message;
}
