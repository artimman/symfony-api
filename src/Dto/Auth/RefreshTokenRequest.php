<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'RefreshTokenRequest',
    required: ['refresh_token']
)]
class RefreshTokenRequest
{
    #[Assert\NotBlank]
    #[OA\Property(type: 'string', example: 'REFRESH_TOKEN_HERE')]
    public string $refreshToken;
}
