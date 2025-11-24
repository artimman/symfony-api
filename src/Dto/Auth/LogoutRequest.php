<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'LogoutRequest',
    required: ['refresh_token']
)]
class LogoutRequest
{
    #[Assert\NotBlank]
    #[OA\Property(type: 'string', example: 'REFRESH_TOKEN_HERE')]
    public string $refresh_token;
}
