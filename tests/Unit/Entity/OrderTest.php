<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Order;
use App\Entity\OrderItem;
use PHPUnit\Framework\TestCase;

class OrderTest extends TestCase

{

    public function testOrderTotalCalculation(): void

    {

        $order = new Order();


        $item1 = new OrderItem();
        $item1->setUnitPrice('100.00');
        $item1->setQuantity(2);


        $item2 = new OrderItem();
        $item2->setUnitPrice('50.00');
        $item2->setQuantity(1);


        $order->addOrderItem($item1);
        $order->addOrderItem($item2);


        $this->assertSame(250.0, $order->getTotal());
    }
}
