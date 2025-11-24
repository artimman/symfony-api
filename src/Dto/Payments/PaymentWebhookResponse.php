<?php

declare(strict_types=1);

namespace App\Dto\Payments;

use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'PaymentWebhookResponse')]
class PaymentWebhookResponse
{
    #[OA\Property(type: 'boolean')]
    public bool $success;

    #[OA\Property(type: 'string', example: 'TODO! Payments')]
    public string $message;

    /**
     * @var array<string,mixed>
     */
    #[OA\Property(type: 'object')]
    public array $data;
}
