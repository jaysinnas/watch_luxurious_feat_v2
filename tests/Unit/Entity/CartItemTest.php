<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Product;
use PHPUnit\Framework\TestCase;

class CartItemTest extends TestCase
{
    private CartItem $cartItem;

    protected function setUp(): void
    {
        $this->cartItem = new CartItem();
    }

    public function testGetIdReturnsNullForNewCartItem(): void
    {
        $this->assertNull($this->cartItem->getId());
    }

    public function testSetAndGetQuantity(): void
    {
        $quantity = 5;
        $result = $this->cartItem->setQuantity($quantity);

        $this->assertSame($this->cartItem, $result);
        $this->assertSame($quantity, $this->cartItem->getQuantity());
    }

    public function testSetAndGetCart(): void
    {
        $cart = new Cart(); // ✅ Objet réel
        $result = $this->cartItem->setCart($cart);

        $this->assertSame($this->cartItem, $result);
        $this->assertSame($cart, $this->cartItem->getCart());
    }

    public function testSetCartWithNull(): void
    {
        $this->cartItem->setCart(new Cart()); // ✅ Objet réel
        $this->cartItem->setCart(null);

        $this->assertNull($this->cartItem->getCart());
    }

    public function testSetAndGetProduct(): void
    {
        $product = new Product(); // ✅ Objet réel
        $result = $this->cartItem->setProduct($product);

        $this->assertSame($this->cartItem, $result);
        $this->assertSame($product, $this->cartItem->getProduct());
    }

    public function testSetProductWithNull(): void
    {
        $this->cartItem->setProduct(new Product()); // ✅ Objet réel
        $this->cartItem->setProduct(null);

        $this->assertNull($this->cartItem->getProduct());
    }

    public function testFluentInterface(): void
    {
        $cart = new Cart(); // ✅ Objet réel
        $product = new Product(); // ✅ Objet réel

        $result = $this->cartItem
            ->setCart($cart)
            ->setProduct($product)
            ->setQuantity(3);

        $this->assertSame($this->cartItem, $result);
        $this->assertSame($cart, $this->cartItem->getCart());
        $this->assertSame($product, $this->cartItem->getProduct());
        $this->assertSame(3, $this->cartItem->getQuantity());
    }
}
