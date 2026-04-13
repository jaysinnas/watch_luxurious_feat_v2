<?php

namespace App\Controller;

use App\Entity\Order;
use App\Service\StripeService;
use App\Service\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class PaymentController extends AbstractController
{
    public function __construct(
        private StripeService $stripeService,
        private EntityManagerInterface $em,
        private MailerService $mailerService
    ) {}

    #[Route('/commande/{id}/paiement', name: 'payment_checkout')]
    public function checkout(Order $order): Response
    {
        if ($order->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $successUrl = $this->generateUrl('payment_success', [], UrlGeneratorInterface::ABSOLUTE_URL);
        $cancelUrl  = $this->generateUrl('payment_cancel', [], UrlGeneratorInterface::ABSOLUTE_URL);

        $session = $this->stripeService->createCheckoutSession($order, $successUrl, $cancelUrl);

        $order->setStripeSessionId($session->id);
        $order->setStatus('pending_payment');
        $this->em->flush();

        return $this->redirect($session->url, 303);
    }

    #[Route('/paiement/succes', name: 'payment_success')]
    public function success(): Response
    {
        return $this->render('payment/success.html.twig');
    }

    #[Route('/paiement/annule', name: 'payment_cancel')]
    public function cancel(): Response
    {
        return $this->render('payment/cancel.html.twig');
    }

    #[Route('/webhook/stripe', name: 'stripe_webhook', methods: ['POST'])]
    public function webhook(Request $request): Response
    {
        $payload   = $request->getContent();
        $sigHeader = $request->headers->get('Stripe-Signature');

        try {
            $event = $this->stripeService->constructWebhookEvent($payload, $sigHeader);
        } catch (\Exception $e) {
            return new Response('Webhook invalide : ' . $e->getMessage(), 400);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->handlePaymentSuccess($session);
                break;
            case 'payment_intent.payment_failed':
                $session = $event->data->object;
                $this->handlePaymentFailed($session);
                break;
        }

        return new Response('OK', 200);
    }

    private function handlePaymentSuccess(\Stripe\Checkout\Session $session): void
    {
        $orderId = $session->metadata->order_id;
        $order   = $this->em->getRepository(Order::class)->find($orderId);

        if ($order && $order->getStatus() !== 'paid') {
            $order->setStatus('paid');
            $order->setPaidAt(new \DateTimeImmutable());

            // Décrémenter le stock
            foreach ($order->getOrderItems() as $item) {
                $product  = $item->getProduct();
                $newStock = $product->getStock() - $item->getQuantity();
                $product->setStock(max(0, $newStock)); // jamais négatif
            }

            $this->em->flush();
            $this->mailerService->sendOrderConfirmation($order);
            dd('SENT');
        }
    }


    private function handlePaymentFailed(\Stripe\Checkout\Session $session): void
    {
        $orderId = $session->metadata->order_id;
        $order   = $this->em->getRepository(Order::class)->find($orderId);

        if ($order) {
            $order->setStatus('payment_failed');
            $this->em->flush();
        }
    }
}
