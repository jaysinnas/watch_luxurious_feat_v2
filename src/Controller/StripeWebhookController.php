<?php

namespace App\Controller;

use App\Service\StripeService;
use App\Service\OrderService;
use App\Service\MailerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StripeWebhookController extends AbstractController
{
    #[Route('/stripe/webhook', name: 'stripe_webhook', methods: ['POST'])]
    public function index(
        Request $request,
        StripeService $stripeService,
        OrderService $orderService,
        MailerService $mailerService
    ): Response {

        // 🔥 Récupération des données Stripe
        $payload = $request->getContent();
        $sigHeader = $request->headers->get('Stripe-Signature') ?? '';

        // ❌ Sécurité : vérifier signature Stripe
        try {
            $event = $stripeService->constructWebhookEvent($payload, $sigHeader);
        } catch (\Throwable $e) {
            return new Response('Invalid webhook signature', 400);
        }

        // 🎯 On traite uniquement le paiement réussi
        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;

            $orderId = $session->metadata->order_id ?? null;

            if (!$orderId) {
                return new Response('Missing order ID', 400);
            }
          
            $order = $orderService->getOrderById($orderId);

            if (!$order) {
                return new Response('Order not found', 404);
            }

            // 💾 Mise à jour commande
            $order->setStatus('paid');
            $order->setPaidAt(new \DateTimeImmutable());

            $orderService->updateOrderStatus($order, 'paid');

            // 📧 Envoi email confirmation
            $mailerService->sendOrderConfirmation($order);
        }

        return new Response('OK', 200);
    }
}
