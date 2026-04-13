<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\ProductImage;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    private Product $product;

    protected function setUp(): void
    {
       
        $this->product = new Product();
    }

    public function testConstructorInitializesImagesAsEmptyCollection(): void
    {
        $this->assertCount(0, $this->product->getImages());
    }

    public function testGetIdReturnsNullForNewProduct(): void
    {
        $this->assertNull($this->product->getId());
    }

    public function testSetAndGetName(): void
    {
        $name = 'Rolex Submariner';

        $result = $this->product->setName($name);

        $this->assertSame($this->product, $result);
        $this->assertSame($name, $this->product->getName());
    }

    public function testSetAndGetSlug(): void
    {
        $slug = 'rolex-submariner';

        $result = $this->product->setSlug($slug);

        $this->assertSame($this->product, $result);
        $this->assertSame($slug, $this->product->getSlug());
    }

    public function testSetAndGetDescription(): void
    {
        $description = 'A luxury diving watch';

        $result = $this->product->setDescription($description);

        $this->assertSame($this->product, $result);
        $this->assertSame($description, $this->product->getDescription());
    }

    public function testSetDescriptionWithNull(): void
    {
        $this->product->setDescription('some description');
        $this->product->setDescription(null);

        $this->assertNull($this->product->getDescription());
    }

    public function testSetAndGetPrice(): void
    {
        $price = '9999.99';

        $result = $this->product->setPrice($price);

        $this->assertSame($this->product, $result);
        $this->assertSame($price, $this->product->getPrice());
    }

    public function testSetAndGetDiscountPrice(): void
    {
        $discountPrice = '8499.99';

        $result = $this->product->setDiscountPrice($discountPrice);

        $this->assertSame($this->product, $result);
        $this->assertSame($discountPrice, $this->product->getDiscountPrice());
    }

    public function testSetDiscountPriceWithNull(): void
    {
        $this->product->setDiscountPrice('100.00');
        $this->product->setDiscountPrice(null);

        $this->assertNull($this->product->getDiscountPrice());
    }

    public function testSetAndGetStock(): void
    {
        $stock = 50;

        $result = $this->product->setStock($stock);

        $this->assertSame($this->product, $result);
        $this->assertSame($stock, $this->product->getStock());
    }

    public function testSetAndGetBrand(): void
    {
        $brand = 'Rolex';

        $result = $this->product->setBrand($brand);

        $this->assertSame($this->product, $result);
        $this->assertSame($brand, $this->product->getBrand());
    }

    public function testSetAndGetGender(): void
    {
        $gender = 'Unisex';

        $result = $this->product->setGender($gender);

        $this->assertSame($this->product, $result);
        $this->assertSame($gender, $this->product->getGender());
    }

    public function testSetAndGetMovement(): void
    {
        $movement = 'Automatic';

        $result = $this->product->setMovement($movement);

        $this->assertSame($this->product, $result);
        $this->assertSame($movement, $this->product->getMovement());
    }

    public function testSetAndGetCaseMaterial(): void
    {
        $caseMaterial = 'Stainless Steel';

        $result = $this->product->setCaseMaterial($caseMaterial);

        $this->assertSame($this->product, $result);
        $this->assertSame($caseMaterial, $this->product->getCaseMaterial());
    }

    public function testSetAndGetCaseDiameter(): void
    {
        $caseDiameter = '41.0';

        $result = $this->product->setCaseDiameter($caseDiameter);

        $this->assertSame($this->product, $result);
        $this->assertSame($caseDiameter, $this->product->getCaseDiameter());
    }

    public function testSetAndGetDialColor(): void
    {
        $dialColor = 'Black';

        $result = $this->product->setDialColor($dialColor);

        $this->assertSame($this->product, $result);
        $this->assertSame($dialColor, $this->product->getDialColor());
    }

    public function testSetAndGetStrapMaterial(): void
    {
        $strapMaterial = 'Leather';

        $result = $this->product->setStrapMaterial($strapMaterial);

        $this->assertSame($this->product, $result);
        $this->assertSame($strapMaterial, $this->product->getStrapMaterial());
    }

    public function testSetAndGetWaterResistance(): void
    {
        $waterResistance = 300;

        $result = $this->product->setWaterResistance($waterResistance);

        $this->assertSame($this->product, $result);
        $this->assertSame($waterResistance, $this->product->getWaterResistance());
    }

    public function testSetAndGetReference(): void
    {
        $reference = 'REF-12345';

        $result = $this->product->setReference($reference);

        $this->assertSame($this->product, $result);
        $this->assertSame($reference, $this->product->getReference());
    }

    public function testSetAndGetIsActive(): void
    {
        $result = $this->product->setIsActive(true);

        $this->assertSame($this->product, $result);
        $this->assertTrue($this->product->isActive());

        $this->product->setIsActive(false);
        $this->assertFalse($this->product->isActive());
    }

    public function testSetAndGetIsLuxurious(): void
    {
        $result = $this->product->setIsLuxurious(true);

        $this->assertSame($this->product, $result);
        $this->assertTrue($this->product->isLuxurious());

        $this->product->setIsLuxurious(false);
        $this->assertFalse($this->product->isLuxurious());
    }

    public function testSetAndGetIsPromotion(): void
    {
        $result = $this->product->setIsPromotion(true);

        $this->assertSame($this->product, $result);
        $this->assertTrue($this->product->isPromotion());

        $this->product->setIsPromotion(false);
        $this->assertFalse($this->product->isPromotion());
    }

    public function testSetAndGetPromotionEndAt(): void
    {
        $date = new \DateTimeImmutable('2024-12-31 23:59:59');

        $result = $this->product->setPromotionEndAt($date);

        $this->assertSame($this->product, $result);
        $this->assertSame($date, $this->product->getPromotionEndAt());
    }

    public function testSetAndGetCreatedAt(): void
    {
        $date = new \DateTimeImmutable('2024-01-01 00:00:00');

        $result = $this->product->setCreatedAt($date);

        $this->assertSame($this->product, $result);
        $this->assertSame($date, $this->product->getCreatedAt());
    }

    public function testSetAndGetCategory(): void
    {

        // $category = $this->createMock(Category::class);
        $category = new Category();

        $result = $this->product->setCategory($category);

        $this->assertSame($this->product, $result);
        $this->assertSame($category, $this->product->getCategory());

        
    }

    public function testSetCategoryWithNull(): void
    {
        // Utilise l'objet réel
        $category = new Category();
        $this->product->setCategory($category);

        // On vérifie que le passage à null fonctionne
        $this->product->setCategory(null);

        $this->assertNull($this->product->getCategory());
    }


    public function testAddImage(): void
    {
        $image = new ProductImage(); // Remplace createMock

        $result = $this->product->addImage($image);

        $this->assertSame($this->product, $result);
        $this->assertCount(1, $this->product->getImages());
        $this->assertSame($this->product, $image->getProduct()); // Vérifie la bidirectionnalité
    }

    public function testAddImageDoesNotAddDuplicate(): void
    {
        $image = new ProductImage();

        $this->product->addImage($image);
        $this->product->addImage($image);

        $this->assertCount(1, $this->product->getImages());
    }

    public function testRemoveImage(): void
    {
        $image = new ProductImage();
      
        $this->product->addImage($image);
        $result = $this->product->removeImage($image);

        $this->assertSame($this->product, $result);
        $this->assertCount(0, $this->product->getImages());
        $this->assertNull($image->getProduct());
        }

    public function testToStringReturnsName(): void
    {
        $name = 'Omega Seamaster';
        $this->product->setName($name);

        $this->assertSame($name, (string) $this->product);
    }

    public function testGetDiscountPercentageWithDiscount(): void
    {
        $this->product->setPrice('100.00');
        $this->product->setDiscountPrice('75.00');

        $this->assertSame(25, $this->product->getDiscountPercentage());
    }

    public function testGetDiscountPercentageWithoutDiscount(): void
    {
        $this->product->setPrice('100.00');

        $this->assertNull($this->product->getDiscountPercentage());
    }

    public function testGetDiscountPercentageWithoutPrice(): void
    {
        $this->product->setDiscountPrice('75.00');

        $this->assertNull($this->product->getDiscountPercentage());
    }

    public function testGetDiscountPercentageWith50PercentOff(): void
    {
        $this->product->setPrice('200.00');
        $this->product->setDiscountPrice('100.00');

        $this->assertSame(50, $this->product->getDiscountPercentage());
    }

    public function testGetFinalPriceWithDiscount(): void
    {
        $this->product->setPrice('100.00');
        $this->product->setDiscountPrice('75.00');

        $this->assertEquals(75.00, $this->product->getFinalPrice());
    }

    public function testGetFinalPriceWithoutDiscount(): void
    {
        $this->product->setPrice('100.00');

        $this->assertEquals(100.00, $this->product->getFinalPrice());
    }
}
