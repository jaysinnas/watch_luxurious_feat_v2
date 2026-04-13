<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CookieController extends AbstractController
{
    #[Route('/cookies/accepter', name: 'cookies_accept')]
    public function accept(Request $request): Response
    {
        $request->getSession()->set('cookies_accepted', true);
        $referer = $request->headers->get('referer', '/');
        return $this->redirect($referer);
    }

    #[Route('/cookies/refuser', name: 'cookies_refuse')]
    public function refuse(Request $request): Response
    {
        $request->getSession()->set('cookies_accepted', false);
        $referer = $request->headers->get('referer', '/');
        return $this->redirect($referer);
    }

    #[Route('/politique-cookies', name: 'app_politique_cookies')]
    public function politique(): Response
    {
        return $this->render('legal/cookies.html.twig');
    }
}
