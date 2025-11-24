<?php

declare(strict_types=1);

namespace App\Message;

class OrderCreatedEmailMessage
{
    public function __construct(
        public int $orderId,
        public string $email,
        public string $amount,
    ) {
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }
}
