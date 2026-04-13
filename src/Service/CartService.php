<?php

namespace App\Service;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class CartService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RequestStack $requestStack,
        private TokenStorageInterface $tokenStorage
    ) {}

    public function getCart(): Cart
    {
        $user = $this->getUser();

        if ($user) {
            $cart = $this->em->getRepository(Cart::class)
                ->findOneBy(['user' => $user]);
        } else {
            $cart = $this->em->getRepository(Cart::class)
                ->findOneBy(['sessionId' => $this->getSessionId()]);
        }

        if (!$cart) {
            $cart = new Cart();

            if ($user) {
                $cart->setUser($user);
            } else {
                $cart->setSessionId($this->getSessionId());
            }

            $this->em->persist($cart);
            $this->em->flush();
        }

        return $cart;
    }

    public function addProduct(Product $product, int $quantity = 1): void
    {
        $cart = $this->getCart();

        $cartItem = $this->findCartItem($cart, $product);

        if ($cartItem) {
            $cartItem->setQuantity($cartItem->getQuantity() + $quantity);
        } else {
            $cartItem = new CartItem();
            // $cartItem->setCart($cart);
            $cart->addItem($cartItem);
            $cartItem->setProduct($product);
            $cartItem->setQuantity($quantity);

            $this->em->persist($cartItem);
        }

        $this->em->flush();
    }

    public function removeProduct(Product $product): void
    {
        $cart = $this->getCart();

        $cartItem = $this->findCartItem($cart, $product);

        // if ($cartItem) {
        //     $this->em->remove($cartItem);
        //     $this->em->flush();
        // }
        if ($cartItem) {
            $cartItem->getCart()->removeItem($cartItem);
            $this->em->remove($cartItem);
            $this->em->flush();
        }
    }

    public function updateQuantity(Product $product, int $quantity): void
    {
        $cart = $this->getCart();

        $cartItem = $this->findCartItem($cart, $product);

        if (!$cartItem) {
            return;
        }

        if ($quantity <= 0) {
            $this->em->remove($cartItem);
        } else {
            $cartItem->setQuantity($quantity);
        }

        $this->em->flush();
    }

    public function clearCart(): void
    {
        $cart = $this->getCart();

        foreach ($cart->getItems() as $item) {
            $this->em->remove($item);
        }

        $this->em->flush();
    }

    public function mergeSessionCartToUser(User $user): void
    {
        $sessionId = $this->getSessionId();

        $sessionCart = $this->em->getRepository(Cart::class)
            ->findOneBy(['sessionId' => $sessionId]);

        $userCart = $this->em->getRepository(Cart::class)
            ->findOneBy(['user' => $user]);

        if (!$sessionCart) {
            return;
        }

        if (!$userCart) {
            $sessionCart->setUser($user);
            $sessionCart->setSessionId(null);

            $this->em->flush();
            return;
        }

        foreach ($sessionCart->getItems() as $item) {
            $existingItem = $this->findCartItem($userCart, $item->getProduct());

            if ($existingItem) {
                $existingItem->setQuantity(
                    $existingItem->getQuantity() + $item->getQuantity()
                );
            } else {
                $newItem = new CartItem();
                $newItem->setCart($userCart);
                $newItem->setProduct($item->getProduct());
                $newItem->setQuantity($item->getQuantity());

                $this->em->persist($newItem);
            }

            $this->em->remove($item);
        }

        $this->em->remove($sessionCart);
        $this->em->flush();
    }

    private function findCartItem(Cart $cart, Product $product): ?CartItem
    {
        foreach ($cart->getItems() as $item) {
            if ($item->getProduct()->getId() === $product->getId()) {
                return $item;
            }
        }

        return null;
    }

    private function getUser(): ?User
    {
        $token = $this->tokenStorage->getToken();

        $user = $token?->getUser();

        return $user instanceof User ? $user : null;
    }

    private function getSessionId(): string
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request || !$request->hasSession()) {
            // fallback safe (évite crash PHPUnit / CLI)
            return 'anonymous_cart';
        }

        $session = $request->getSession();

        if (!$session->has('cart_session_id')) {
            $session->set('cart_session_id', uniqid('cart_', true));
        }

        return (string) $session->get('cart_session_id');
    }
}
