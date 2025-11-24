<?php

declare(strict_types=1);

namespace App\Dto\Auth;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'RefreshTokenResponse')]
class RefreshTokenResponse
{
    #[OA\Property(type: 'boolean', example: true)]
    public bool $success;

    #[OA\Property(type: 'string', example: 'Token odnowiony')]
    public string $message;

    /**
     * @var array<string,string>
     */
    #[OA\Property(
        type: 'object',
        properties: [
            new OA\Property(property: 'token', type: 'string'),
            new OA\Property(property: 'refresh_token', type: 'string'),
        ]
    )]
    public array $data;
}
