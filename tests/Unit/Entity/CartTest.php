<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\User;
use PHPUnit\Framework\TestCase;
use Doctrine\Common\Collections\Collection;

class CartTest extends TestCase
{
    private Cart $cart;

    protected function setUp(): void
    {
        $this->cart = new Cart();
    }

    public function testConstructorInitializesItemsAsEmptyCollection(): void
    {
        // $this->assertCount(0, $this->cart->getItems());
        $this->assertTrue($this->cart->getItems()->isEmpty());
        $this->assertCount(0, $this->cart->getItems());
        }

    public function testConstructorSetsCreatedAt(): void
    {
        $this->assertInstanceOf(\DateTimeImmutable::class, $this->cart->getCreatedAt());
    }

    public function testGetIdReturnsNullForNewCart(): void
    {
        $this->assertNull($this->cart->getId());
    }

    public function testSetAndGetSessionId(): void
    {
        $sessionId = 'session_12345';

        $result = $this->cart->setSessionId($sessionId);

        $this->assertSame($this->cart, $result);
        $this->assertSame($sessionId, $this->cart->getSessionId());
    }

    public function testSetSessionIdWithNull(): void
    {
        $this->cart->setSessionId('some_session');
        $this->cart->setSessionId(null);

        $this->assertNull($this->cart->getSessionId());
    }

    public function testSetAndGetCreatedAt(): void
    {
        $date = new \DateTimeImmutable('2024-01-15 10:30:00');

        $result = $this->cart->setCreatedAt($date);

        $this->assertSame($this->cart, $result);
        $this->assertSame($date, $this->cart->getCreatedAt());
    }

    public function testSetAndGetUser(): void
    {
        $user = new User();
    
        $result = $this->cart->setUser($user);

        $this->assertSame($this->cart, $result);
        $this->assertSame($user, $this->cart->getUser());
    }

    public function testSetUserWithNull(): void
    {
    
        $this->cart->setUser(new User());

        $this->cart->setUser(null);

        $this->assertNull($this->cart->getUser());
    }

    public function testAddItem(): void
    {
        $cartItem = new CartItem();

        $result = $this->cart->addItem($cartItem);

        $this->assertSame($this->cart, $result);
        $this->assertCount(1, $this->cart->getItems());

        $this->assertSame($this->cart, $cartItem->getCart());// $this->assertTrue($this->cart->getItems()->contains($cartItem));
    }


    public function testAddItemDoesNotAddDuplicate(): void
    {
        $cartItem = new CartItem();


        $this->cart->addItem($cartItem);
        $this->cart->addItem($cartItem);

        $this->assertCount(1, $this->cart->getItems());
    }

    public function testAddMultipleItems(): void
    {
        $item1 = new CartItem();
        $item2 = new CartItem();

        // $cartItem1 = $this->createMock(CartItem::class);
        // $cartItem1->method('setCart');

        // $cartItem2 = $this->createMock(CartItem::class);
        // $cartItem2->method('setCart');

        $this->cart->addItem($item1);
        $this->cart->addItem($item2);

        $this->assertCount(2, $this->cart->getItems());
        $this->assertSame($this->cart, $item1->getCart());
        $this->assertSame($this->cart, $item2->getCart());
        }

    public function testRemoveItem(): void
    {
        $cartItem = new CartItem();
        // $cartItem = $this->createMock(CartItem::class);
        // $cartItem->method('setCart');
        // $cartItem->method('getCart')->willReturn($this->cart);

        $this->cart->addItem($cartItem);
        $this->assertCount(1, $this->cart->getItems());

        $result = $this->cart->removeItem($cartItem);

        $this->assertSame($this->cart, $result);
        $this->assertCount(0, $this->cart->getItems());
        $this->assertFalse($this->cart->getItems()->contains($cartItem));
    }

    public function testRemoveItemSetsCartToNullWhenOwned(): void
    {
        // Use real CartItem to test the actual behavior
        $cartItem = new CartItem();

        $this->cart->addItem($cartItem);
        $this->assertSame($this->cart, $cartItem->getCart());

        $this->cart->removeItem($cartItem);
        $this->assertNull($cartItem->getCart());
    }

    public function testRemoveNonExistentItem(): void
    {
        // objet réel
        $cartItem = new CartItem(); 
        // $cartItem = $this->createMock(CartItem::class);

        $result = $this->cart->removeItem($cartItem);

        $this->assertSame($this->cart, $result);
        $this->assertCount(0, $this->cart->getItems());
    }


    public function testGetItemsReturnsCollection(): void
    {
        $items = $this->cart->getItems();

        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $items);
    }
}
