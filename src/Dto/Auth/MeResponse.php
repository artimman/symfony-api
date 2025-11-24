<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'MeResponse')]
class MeResponse
{
    #[OA\Property(type: 'integer', example: 1)]
    public int $id;

    #[OA\Property(type: 'string', example: 'test@example.com')]
    public string $email;

    /**
     * @var list<string>
     */
    #[OA\Property(
        type: 'array',
        items: new OA\Items(type: 'string', example: 'ROLE_USER')
    )]
    public array $roles;
}
