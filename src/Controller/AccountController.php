<?php

namespace App\Controller;

use App\Entity\Address;
use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/compte')]
class AccountController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    #[Route('', name: 'app_account')]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $orders = $this->em->getRepository(Order::class)->findBy(
            ['user' => $this->getUser()],
            ['createdAt' => 'DESC'],
            5
        );

        $addresses = $this->em->getRepository(Address::class)->findBy(
            ['user' => $this->getUser()]
        );

        return $this->render('account/index.html.twig', [
            'user'      => $this->getUser(),
            'orders'    => $orders,
            'addresses' => $addresses,
        ]);
    }
}
