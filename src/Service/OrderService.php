<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\Cart;
use App\Entity\OrderItem;
use Doctrine\ORM\EntityManagerInterface;

class OrderService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    // Créer une commande depuis le panier 
    public function createOrderFromCart(Cart $cart): Order
    {
        $order = new Order();
        $order->setUser($cart->getUser());
        $order->setStatus('pending');

        foreach ($cart->getItems() as $cartItem) {
            $orderItem = new OrderItem();

            $orderItem->setProduct($cartItem->getProduct());
            $orderItem->setQuantity($cartItem->getQuantity());
            $orderItem->setUnitPrice($cartItem->getProduct()->getPrice());

            $order->addOrderItem($orderItem);
        }

        $this->em->persist($order);
        $this->em->flush();

        return $order;
    }


    // Trouver une commande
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
