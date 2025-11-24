<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'LoginRequest',
    title: 'Login request',
    description: 'Request body for login',
    required: ['email', 'password']
)]
class LoginRequest
{
    #[Assert\NotBlank]
    #[Assert\Email]
    #[OA\Property(type: 'string', example: 'test@example.com')]
    public string $email;

    #[Assert\NotBlank]
    #[Assert\Length(min: 6)]
    #[OA\Property(type: 'string', example: 'test123')]
    public string $password;
}
