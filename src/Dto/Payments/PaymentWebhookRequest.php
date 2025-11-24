<?php

declare(strict_types=1);

namespace App\Dto\Payments;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(
    schema: 'PaymentWebhookRequest',
    description: 'Request payload for payment webhook'
)]
class PaymentWebhookRequest
{
    #[Assert\NotBlank]
    #[Assert\Positive]
    #[OA\Property(type: 'integer', example: 123)]
    public int $order_id;

    #[Assert\NotBlank]
    #[Assert\Choice(['pending', 'paid', 'failed', 'refunded'])]
    #[OA\Property(type: 'string')]
    public string $status;
}
