<?php

declare(strict_types=1);

namespace App\Event;

use App\Entity\PaymentLog;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class CreatePaymentLogListener implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [OrderCreatedEvent::class => 'onOrderCreated'];
    }

    public function onOrderCreated(OrderCreatedEvent $event): void
    {
        $order = $event->getOrder();

        $log = new PaymentLog();
        $log->setOrder($order);
        $log->setMessage('Order created – payment awaiting');
        $log->setCreatedAt(new \DateTimeImmutable());

        $this->em->persist($log);
        $this->em->flush();
    }
}
