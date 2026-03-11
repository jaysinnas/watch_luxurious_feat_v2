<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SearchController extends AbstractController
{
    #[Route('/recherche', name: 'app_search')]
    public function index(Request $request, ProductRepository $productRepo): Response
    {
        $query    = $request->query->get('q', '');
        $products = [];

        if (strlen($query) >= 2) {
            $products = $productRepo->search($query);
        }

        return $this->render('search/index.html.twig', [
            'products' => $products,
            'query'    => $query,
        ]);
    }
}
