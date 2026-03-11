<?php

namespace App\Twig;

use App\Service\CartService;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class CartExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function getGlobals(): array
    {
        try {
            $cart  = $this->cartService->getCart();
            $count = 0;
            foreach ($cart->getItems() as $item) {
                $count += $item->getQuantity();
            }
            return ['cartItemCount' => $count];
        } catch (\Exception $e) {
            return ['cartItemCount' => 0];
        }
    }
}
