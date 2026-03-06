<?php

namespace App\EventSubscriber;

use App\Entity\Order;
use App\Service\MailerService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Events;
use Doctrine\ORM\Event\PreUpdateEventArgs;

#[AsDoctrineListener(event: Events::preUpdate)]
class OrderSubscriber
{
    public function __construct(private MailerService $mailerService) {}

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof Order) return;
        if (!$args->hasChangedField('status')) return;

        $newStatus = $args->getNewValue('status');

        match ($newStatus) {
            'shipped', 'delivered', 'cancelled' => $this->mailerService->sendOrderStatusUpdate($entity),
            default => null
        };
    }
}
