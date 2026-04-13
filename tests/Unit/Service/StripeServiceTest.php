<?php

namespace App\Tests\Unit\Service;

use App\Service\StripeService;
use PHPUnit\Framework\TestCase;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;

class StripeServiceTest extends TestCase
{
    public function testOrderItemsStructureForStripe(): void
    {
        // 1. ARRANGE
        // On n'a même pas besoin du service pour ce test précis d'entité
        $service = new StripeService('sk_test_xxx', 'whsec_xxx');

        $product = new Product(); // ✅ Objet réel au lieu de Mock
        $product->setName('Rolex');

        $item = new OrderItem();
        $item->setProduct($product);
        $item->setQuantity(2);
        $item->setUnitPrice('100.00'); // Utilise une string si c'est un type decimal

        $order = new Order();
        $order->addOrderItem($item);

        // 2. ACT
        $items = $order->getOrderItems();

        // 3. ASSERT
        $this->assertCount(1, $items);
        $this->assertEquals(2, $items->first()->getQuantity());
        $this->assertEquals('Rolex', $items->first()->getProduct()->getName());

        // ✅ On a supprimé addToAssertionCount(1) car inutile ici
    }
}
