<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Service\CartService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/commande')]
class OrderController extends AbstractController
{
    public function __construct(
        private CartService $cartService,
        private EntityManagerInterface $em
    ) {}

    #[Route('/creer', name: 'order_create')]
    public function create(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $cart = $this->cartService->getCart();

        if ($cart->getItems()->isEmpty()) {
            $this->addFlash('error', 'Votre panier est vide !');
            return $this->redirectToRoute('cart_index');
        }

        // Créer la commande
        $order = new Order();
        $order->setUser($this->getUser());
        $order->setStatus('pending_payment');
        $order->setCreatedAt(new \DateTimeImmutable());

        $total = 0;

        foreach ($cart->getItems() as $cartItem) {
            $orderItem = new OrderItem();
            $orderItem->setOrderRef($order);
            $orderItem->setProduct($cartItem->getProduct());
            $orderItem->setQuantity($cartItem->getQuantity());
            $orderItem->setUnitPrice($cartItem->getProduct()->getFinalPrice());
            $this->em->persist($orderItem);

            $total += $cartItem->getProduct()->getFinalPrice() * $cartItem->getQuantity();
        }

        $order->setTotal($total);
        $this->em->persist($order);
        $this->em->flush();

        // Vider le panier
        $this->cartService->clearCart();

        // Rediriger vers le paiement Stripe
        return $this->redirectToRoute('payment_checkout', ['id' => $order->getId()]);
    }

    #[Route('/mes-commandes', name: 'account_orders')]
    public function myOrders(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $orders = $this->em->getRepository(Order::class)->findBy(
            ['user' => $this->getUser()],
            ['createdAt' => 'DESC']
        );

        return $this->render('order/my_orders.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/{id}', name: 'order_show')]
    public function show(int $id): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $order = $this->em->getRepository(Order::class)->find($id);

        if (!$order || $order->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('order/index.html.twig', [
            'order' => $order,
        ]);
    }
}
