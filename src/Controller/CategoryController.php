<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/categorie')]
class CategoryController extends AbstractController
{
    #[Route('', name: 'category_index')]
    public function index(CategoryRepository $categoryRepo): Response
    {
        $categories = $categoryRepo->findBy(['isActive' => true]);

        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/{slug}', name: 'category_show')]
    public function show(
        string $slug,
        CategoryRepository $categoryRepo,
        ProductRepository $productRepo,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        $category = $categoryRepo->findOneBy(['slug' => $slug]);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable');
        }

        $query = $productRepo->findByFilters([
            'category' => $category->getId(),
        ]);

        $products = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            12
        );

        return $this->render('category/index.html.twig', [
            'category'   => $category,
            'categories' => $categoryRepo->findBy(['isActive' => true]),
            'products'   => $products,
            'filters'    => [],
        ]);
    }
}
