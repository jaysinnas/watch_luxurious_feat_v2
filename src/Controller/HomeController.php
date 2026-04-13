<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProductRepository $productRepo): Response
    {
        return $this->render('home/index.html.twig', [
            'featured'   => $productRepo->findBy(['isActive' => true], ['createdAt' => 'DESC'], 8),
            'promotions' => $productRepo->findPromotions(),
            'luxurious'  => $productRepo->findLuxurious(),
            'homme'      => $productRepo->findByFilters(['gender' => 'homme']),
            'femme'      => $productRepo->findByFilters(['gender' => 'femme']),
        ]);
    }
}
