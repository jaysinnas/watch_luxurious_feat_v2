<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/panier')]
class CartController extends AbstractController
{
    public function __construct(private CartService $cartService) {}


    #[Route('', name: 'cart_index')]
    public function index(): Response
    {
        $cart = $this->cartService->getCart();
        return $this->render('cart/index.html.twig', ['cart' => $cart]);
    }

    #[Route('/ajouter/{id}', name: 'cart_add', methods: ['POST'])]
    public function add(int $id, Request $request, ProductRepository $repo): Response
    {
        $product  = $repo->find($id);
        $quantity = (int) $request->request->get('quantity', 1);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        $this->cartService->addProduct($product, $quantity);
        $this->addFlash('success', '✅ Montre ajoutée au panier !');

        return $this->redirectToRoute('cart_index');
    }

    #[Route('/modifier/{id}', name: 'cart_update', methods: ['POST'])]
    public function update(int $id, Request $request, ProductRepository $repo): Response
    {
        $product  = $repo->find($id);
        $quantity = (int) $request->request->get('quantity', 1);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        $this->cartService->updateQuantity($product, $quantity);

        return $this->redirectToRoute('cart_index');
    }

    #[Route('/supprimer/{id}', name: 'cart_remove')]
    public function remove(int $id, ProductRepository $repo): Response
    {
        $product = $repo->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        $this->cartService->removeProduct($product);
        $this->addFlash('info', 'Montre retirée du panier.');

        return $this->redirectToRoute('cart_index');
    }

    #[Route('/vider', name: 'cart_clear')]
    public function clear(): Response
    {
        $this->cartService->clearCart();
        return $this->redirectToRoute('cart_index');
    }
}
