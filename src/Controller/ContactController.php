<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Annotation\Route;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        $error   = null;
        $success = false;

        if ($request->isMethod('POST')) {
            $name    = $request->request->get('name');
            $email   = $request->request->get('email');
            $subject = $request->request->get('subject');
            $message = $request->request->get('message');

            if ($name && $email && $subject && $message) {
                try {
                    $mail = (new Email())
                        ->from($email)
                        ->to('admin@watch-luxe.com')
                        ->replyTo($email)
                        ->subject('[Contact Watch Luxe] ' . $subject)
                        ->html("
                            <h2>Nouveau message de contact</h2>
                            <p><strong>Nom :</strong> {$name}</p>
                            <p><strong>Email :</strong> {$email}</p>
                            <p><strong>Sujet :</strong> {$subject}</p>
                            <p><strong>Message :</strong></p>
                            <p>{$message}</p>
                        ");

                    $mailer->send($mail);
                    $success = true;
                } catch (\Exception $e) {
                    $error = 'Une erreur est survenue. Veuillez réessayer.';
                }
            } else {
                $error = 'Veuillez remplir tous les champs.';
            }
        }

        return $this->render('contact/index.html.twig', [
            'success' => $success,
            'error'   => $error,
        ]);
    }
}
