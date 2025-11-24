<?php

declare(strict_types=1);

namespace App\Event;

use App\Message\OrderCreatedQueueMessage;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class QueueOrderCreatedListener implements EventSubscriberInterface
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [OrderCreatedEvent::class => 'onOrderCreated'];
    }

    public function onOrderCreated(OrderCreatedEvent $event): void
    {
        $order = $event->getOrder();

        $this->bus->dispatch(
            new OrderCreatedQueueMessage(
                $order->getId(),
                $order->getAmount()
            )
        );
    }
}
