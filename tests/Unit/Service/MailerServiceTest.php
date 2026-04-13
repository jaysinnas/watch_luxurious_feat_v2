<?php

namespace App\Tests\Unit\Service;

use App\Entity\Order;
use App\Entity\User;
use App\Service\MailerService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class MailerServiceTest extends TestCase
{
    public function testSendOrderConfirmation(): void
    {
        // ==========================================
        // 1. ARRANGE
        // ==========================================
        // 🔥 Garde le Mock pour le SERVICE (on ne veut pas envoyer de vrais mails)
        $mailerMock = $this->createMock(MailerInterface::class);

        $mailerMock->expects($this->once())
            ->method('send')
            ->with($this->callback(function (Email $email) {
                return $email->getSubject() !== null &&
                    $email->getTo()[0]->getAddress() === 'test@test.com';
            }));

        $service = new MailerService(
            $mailerMock,
            'noreply@test.com',
            'Test Shop'
        );

        // ✅ Utilise des objets RÉELS pour les ENTITÉS
        $user = new User();
        $user->setEmail('test@test.com');
        $user->setFirstName('John');

        $order = new Order();
        // Si ton entité n'a pas de setId (géré par Doctrine), le service doit 
        // utiliser des propriétés que tu peux définir (comme le numéro de commande)
        $order->setUser($user);
        $order->setStatus('paid');

        // ==========================================
        // 2. ACT
        // ==========================================
        $service->sendOrderConfirmation($order);

        // ==========================================
        // 3. ASSERT
        // ==========================================
        // Plus besoin de addToAssertionCount(1) car expects($this->once()) 
        // est déjà considéré comme une assertion de comportement par PHPUnit.
    }
}
