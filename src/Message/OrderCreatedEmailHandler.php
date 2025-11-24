<?php

declare(strict_types=1);

namespace App\Message;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Mime\Email;

#[AsMessageHandler]
class OrderCreatedEmailHandler
{
    public function __construct(
        private MailerInterface $mailer,
    ) {
    }

    public function __invoke(OrderCreatedEmailMessage $message): void
    {
        $email = (new Email())
            ->from('noreply@example.com')
            ->to($message->getEmail())
            ->subject('Your order #'.$message->getOrderId())
            ->text('Order amount: '.$message->getAmount());

        $this->mailer->send($email);
    }
}
