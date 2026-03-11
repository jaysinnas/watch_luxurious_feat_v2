<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/montres')]
class ProductController extends AbstractController
{
    #[Route('', name: 'product_index')]
    public function index(
        Request $request,
        ProductRepository $productRepo,
        PaginatorInterface $paginator
    ): Response {
        $filters = [
            'gender'    => $request->query->get('gender'),
            'brand'     => $request->query->get('brand'),
            'price_min' => $request->query->get('price_min'),
            'price_max' => $request->query->get('price_max'),
            'sort'      => $request->query->get('sort', 'createdAt'),
            'order'     => $request->query->get('order', 'DESC'),
        ];

        $query = $productRepo->findByFilters($filters);

        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            12
        );

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'filters'  => $filters,
        ]);
    }

    #[Route('/homme', name: 'product_homme')]
    public function homme(
        Request $request,
        ProductRepository $productRepo,
        PaginatorInterface $paginator
    ): Response {
        $filters = ['gender' => 'homme'];
        $query   = $productRepo->findByFilters($filters);
        // $query = $productRepo->findByFilters(['gender' => 'homme']);

        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            12
        );

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'title'    => 'Collection Homme',
            'filters' =>$filters,
        ]);
    }

    #[Route('/femme', name: 'product_femme')]
    public function femme(
        Request $request,
        ProductRepository $productRepo,
        PaginatorInterface $paginator
    ): Response {
        // $query = $productRepo->findByFilters(['gender' => 'femme']);
        $filters =['gender' => 'femme'];
        $query = $productRepo->findByFilters($filters);
        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            12
        );

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'title'    => 'Collection Femme',
            'filters' => $filters,
        ]);
    }

    #[Route('/promotion', name: 'product_promotion')]
    public function promotion(
        Request $request,
        ProductRepository $productRepo,
        PaginatorInterface $paginator
    ): Response {
        $filters = ['promotion' => true];
        $query = $productRepo->findPromotions();

        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            12
        );

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'title'    => 'Promotions',
            'filters' => $filters,
        ]);
    }

    #[Route('/luxurious', name: 'product_luxurious')]
    public function luxurious(
        Request $request,
        ProductRepository $productRepo,
        PaginatorInterface $paginator
    ): Response {
        $filters = ['luxurious' => true];
        $query = $productRepo->findLuxurious();

        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            12
        );

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'title'    => 'Collection Luxurious',
            'filters' => $filters,
        ]);
    }

    #[Route('/{slug}', name: 'product_show')]
    public function show(string $slug, ProductRepository $productRepo): Response
    {
        $product = $productRepo->findOneBy(['slug' => $slug]);

        if (!$product) {
            throw $this->createNotFoundException('Montre introuvable');
        }

        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }
}
