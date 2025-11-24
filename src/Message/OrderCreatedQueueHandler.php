<?php

declare(strict_types=1);

namespace App\Message;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class OrderCreatedQueueHandler
{
    public function __invoke(OrderCreatedQueueMessage $message): void
    {
        // Tutaj możesz wysłać info do PaymentService
        // lub wykonać integrację po stronie sklepu.
    }
}
