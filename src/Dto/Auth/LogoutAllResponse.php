<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'LogoutAllResponse')]
class LogoutAllResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string', example: 'Wylogowano z wszystkich sesji')]
    public string $message;
}
