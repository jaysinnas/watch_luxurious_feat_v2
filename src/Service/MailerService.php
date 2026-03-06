<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

class MailerService
{
    public function __construct(
        private MailerInterface $mailer,
        private string $senderEmail = 'noreply@watch-luxe.com',
        private string $senderName  = 'Watch Luxe'
    ) {}

    public function sendOrderConfirmation(Order $order): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address($this->senderEmail, $this->senderName))
            ->to(new Address(
                $order->getUser()->getEmail(),
                $order->getUser()->getFirstName()
            ))
            ->subject('✅ Confirmation de votre commande #' . $order->getId())
            ->htmlTemplate('emails/order_confirmation.html.twig')
            ->context([
                'order' => $order,
                'user'  => $order->getUser(),
            ]);

        $this->mailer->send($email);
    }

    public function sendOrderStatusUpdate(Order $order): void
    {
        $subjects = [
            'shipped'   => '📦 Votre commande est expédiée !',
            'delivered' => '🎉 Votre commande a été livrée !',
            'cancelled' => '❌ Votre commande a été annulée',
        ];

        $subject = $subjects[$order->getStatus()] ?? 'Mise à jour de votre commande';

        $email = (new TemplatedEmail())
            ->from(new Address($this->senderEmail, $this->senderName))
            ->to(new Address(
                $order->getUser()->getEmail(),
                $order->getUser()->getFirstName()
            ))
            ->subject($subject)
            ->htmlTemplate('emails/order_status.html.twig')
            ->context([
                'order'  => $order,
                'user'   => $order->getUser(),
                'status' => $order->getStatus(),
            ]);

        $this->mailer->send($email);
    }

    public function sendWelcomeEmail(User $user): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address($this->senderEmail, $this->senderName))
            ->to(new Address($user->getEmail(), $user->getFirstName()))
            ->subject('👋 Bienvenue sur Watch Luxe !')
            ->htmlTemplate('emails/welcome.html.twig')
            ->context(['user' => $user]);

        $this->mailer->send($email);
    }

    public function sendPasswordReset(User $user, string $resetLink): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address($this->senderEmail, $this->senderName))
            ->to(new Address($user->getEmail(), $user->getFirstName()))
            ->subject('🔑 Réinitialisation de votre mot de passe')
            ->htmlTemplate('emails/password_reset.html.twig')
            ->context([
                'user'      => $user,
                'resetLink' => $resetLink,
                'expiresAt' => new \DateTimeImmutable('+1 hour'),
            ]);

        $this->mailer->send($email);
    }
}
