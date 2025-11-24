<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'LoginResponse')]
class LoginResponse
{
    #[OA\Property(type: 'string')]
    public string $token;

    #[OA\Property(type: 'string')]
    public string $refresh_token;
}
