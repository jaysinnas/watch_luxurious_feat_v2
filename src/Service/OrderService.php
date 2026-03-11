<?php

namespace App\Service;

use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;

class OrderService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function getOrderById(int $id): ?Order
    {
        return $this->em->getRepository(Order::class)->find($id);
    }

    public function updateOrderStatus(Order $order, string $status): void
    {
        $order->setStatus($status);
        $this->em->flush();
    }
}
