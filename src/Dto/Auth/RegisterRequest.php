<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'RegisterRequest',
    title: 'Register request',
    description: 'Request body for registering a new user',
    required: ['email', 'password']
)]
class RegisterRequest
{
    #[Assert\NotBlank]
    #[Assert\Email]
    #[OA\Property(type: 'string', example: 'user@example.com')]
    public string $email;

    #[Assert\NotBlank]
    #[Assert\Length(min: 6)]
    #[OA\Property(type: 'string', example: 'password123')]
    public string $password;
}
