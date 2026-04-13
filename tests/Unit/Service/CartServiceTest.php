<?php

namespace App\Tests\Unit\Service;

use App\Service\CartService;
use PHPUnit\Framework\TestCase;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class CartServiceTest extends TestCase
{
    private $em;
    private $requestStack;
    private $tokenStorage;
    private $cartService;

    protected function setUp(): void
    {
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->requestStack = $this->createMock(RequestStack::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);

        $this->cartService = new CartService(
            $this->em,
            $this->requestStack,
            $this->tokenStorage
        );
    }

    public function testAddProductOnExistingCart(): void
    {
        // 1. ARRANGE
        $user = new User();
        $cart = new Cart();
        $product = new Product();
        $product->setName('Montre de Luxe');

        // MOCK AUTHENTICATION
        $token = $this->createMock(TokenInterface::class);
        $token->method('getUser')->willReturn($user);
        $this->tokenStorage->method('getToken')->willReturn($token);

        // MOCK SESSION
        $session = $this->createMock(SessionInterface::class);
        $this->requestStack->method('getSession')->willReturn($session);

        // MOCK REPOSITORY
        $repo = $this->createMock(EntityRepository::class);
        $repo->method('findOneBy')->willReturn($cart);
        $this->em->method('getRepository')->willReturn($repo);

        // On attend que Doctrine flush les changements
        $this->em->expects($this->once())->method('flush');

        // 2. ACT
        $this->cartService->addProduct($product, 5);

        // 3. ASSERT
        $this->assertCount(1, $cart->getItems());

        $firstItem = $cart->getItems()->first();
        $this->assertInstanceOf(CartItem::class, $firstItem);
        $this->assertEquals(5, $firstItem->getQuantity());
        $this->assertSame($product, $firstItem->getProduct());
    }

    public function testRemoveProduct(): void
    {
        // 1. ARRANGE
        $product = new Product();
        $cart = new Cart();

        $item = new CartItem();
        $item->setProduct($product);
        $item->setQuantity(2);
        $cart->addItem($item);

        $repo = $this->createMock(EntityRepository::class);
        $repo->method('findOneBy')->willReturn($cart);
        $this->em->method('getRepository')->willReturn($repo);

        // On vérifie que le service appelle bien remove et flush
        $this->em->expects($this->once())->method('remove');
        $this->em->expects($this->once())->method('flush');

        // 2. ACT
        $this->cartService->removeProduct($product);

        // 3. ASSERT
        $this->assertCount(0, $cart->getItems());
    }
}
