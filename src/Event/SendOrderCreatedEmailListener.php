<?php

declare(strict_types=1);

namespace App\Event;

use App\Message\OrderCreatedEmailMessage;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class SendOrderCreatedEmailListener implements EventSubscriberInterface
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

        // push do kolejki async
        $this->bus->dispatch(
            new OrderCreatedEmailMessage(
                $order->getId(),
                $order->getEmail(),
                $order->getAmount()
            )
        );
    }
}
