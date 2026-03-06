<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // ── Créer Admin ──
        $admin = new User();
        $admin->setEmail('admin@watch-luxe.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('Watch');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setIsVerified(true);
        $admin->setCreatedAt(new \DateTimeImmutable());
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // ── Créer Catégories ──
        $categories = [];
        $cats = [
            ['name' => 'Homme',     'slug' => 'homme'],
            ['name' => 'Femme',     'slug' => 'femme'],
            ['name' => 'Luxurious', 'slug' => 'luxurious'],
            ['name' => 'Promotion', 'slug' => 'promotion'],
        ];

        foreach ($cats as $cat) {
            $category = new Category();
            $category->setName($cat['name']);
            $category->setSlug($cat['slug']);
            $category->setIsActive(true);
            $manager->persist($category);
            $categories[$cat['slug']] = $category;
        }

        // ── Créer Produits ──
        $products = [
            [
                'name'         => 'Royal Oak 15400',
                'brand'        => 'Audemars Piguet',
                'gender'       => 'homme',
                'price'        => 25000.00,
                'stock'        => 5,
                'movement'     => 'Automatique',
                'caseMaterial' => 'Acier inoxydable',
                'dialColor'    => 'Bleu',
                'strapMaterial' => 'Bracelet acier',
                'reference'    => 'AP-15400',
                'isLuxurious'  => true,
                'isPromotion'  => false,
                'category'     => 'homme',
                'slug'         => 'royal-oak-15400',
            ],
            [
                'name'         => 'Submariner Date',
                'brand'        => 'Rolex',
                'gender'       => 'homme',
                'price'        => 12000.00,
                'stock'        => 8,
                'movement'     => 'Automatique',
                'caseMaterial' => 'Oyster acier',
                'dialColor'    => 'Noir',
                'strapMaterial' => 'Bracelet Oyster',
                'reference'    => 'RX-116610',
                'isLuxurious'  => false,
                'isPromotion'  => false,
                'category'     => 'homme',
                'slug'         => 'submariner-date',
            ],
            [
                'name'         => 'Panthère de Cartier',
                'brand'        => 'Cartier',
                'gender'       => 'femme',
                'price'        => 8500.00,
                'discountPrice' => 7200.00,
                'stock'        => 6,
                'movement'     => 'Quartz',
                'caseMaterial' => 'Or rose',
                'dialColor'    => 'Blanc',
                'strapMaterial' => 'Bracelet cuir',
                'reference'    => 'CT-WGPN0007',
                'isLuxurious'  => true,
                'isPromotion'  => true,
                'category'     => 'femme',
                'slug'         => 'panthere-de-cartier',
            ],
            [
                'name'         => 'Speedmaster Moonwatch',
                'brand'        => 'Omega',
                'gender'       => 'homme',
                'price'        => 6500.00,
                'discountPrice' => 5800.00,
                'stock'        => 10,
                'movement'     => 'Manuel',
                'caseMaterial' => 'Acier inoxydable',
                'dialColor'    => 'Noir',
                'strapMaterial' => 'Bracelet cuir',
                'reference'    => 'OM-310.30',
                'isLuxurious'  => false,
                'isPromotion'  => true,
                'category'     => 'homme',
                'slug'         => 'speedmaster-moonwatch',
            ],
            [
                'name'         => 'Calatrava 5196',
                'brand'        => 'Patek Philippe',
                'gender'       => 'homme',
                'price'        => 35000.00,
                'stock'        => 3,
                'movement'     => 'Manuel',
                'caseMaterial' => 'Or blanc',
                'dialColor'    => 'Argent',
                'strapMaterial' => 'Bracelet cuir alligator',
                'reference'    => 'PP-5196G',
                'isLuxurious'  => true,
                'isPromotion'  => false,
                'category'     => 'luxurious',
                'slug'         => 'calatrava-5196',
            ],
            [
                'name'         => 'Ballon Bleu 33mm',
                'brand'        => 'Cartier',
                'gender'       => 'femme',
                'price'        => 5500.00,
                'stock'        => 7,
                'movement'     => 'Automatique',
                'caseMaterial' => 'Acier inoxydable',
                'dialColor'    => 'Rose',
                'strapMaterial' => 'Bracelet cuir',
                'reference'    => 'CT-WE902075',
                'isLuxurious'  => false,
                'isPromotion'  => false,
                'category'     => 'femme',
                'slug'         => 'ballon-bleu-33mm',
            ],
            [
                'name'         => 'RM 011',
                'brand'        => 'Richard Mille',
                'gender'       => 'homme',
                'price'        => 120000.00,
                'stock'        => 2,
                'movement'     => 'Automatique',
                'caseMaterial' => 'Titane',
                'dialColor'    => 'Squelette',
                'strapMaterial' => 'Bracelet caoutchouc',
                'reference'    => 'RM-011-FM',
                'isLuxurious'  => true,
                'isPromotion'  => false,
                'category'     => 'luxurious',
                'slug'         => 'rm-011',
            ],
            [
                'name'         => 'Constellation 35mm',
                'brand'        => 'Omega',
                'gender'       => 'femme',
                'price'        => 4200.00,
                'discountPrice' => 3500.00,
                'stock'        => 12,
                'movement'     => 'Quartz',
                'caseMaterial' => 'Acier inoxydable',
                'dialColor'    => 'Champagne',
                'strapMaterial' => 'Bracelet acier',
                'reference'    => 'OM-123.10',
                'isLuxurious'  => false,
                'isPromotion'  => true,
                'category'     => 'femme',
                'slug'         => 'constellation-35mm',
            ],
        ];

        foreach ($products as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setBrand($data['brand']);
            $product->setGender($data['gender']);
            $product->setPrice($data['price']);
            $product->setStock($data['stock']);
            $product->setMovement($data['movement'] ?? null);
            $product->setCaseMaterial($data['caseMaterial'] ?? null);
            $product->setDialColor($data['dialColor'] ?? null);
            $product->setStrapMaterial($data['strapMaterial'] ?? null);
            $product->setReference($data['reference'] ?? null);
            $product->setIsLuxurious($data['isLuxurious']);
            $product->setIsPromotion($data['isPromotion']);
            $product->setIsActive(true);
            $product->setSlug($data['slug']);
            $product->setCreatedAt(new \DateTimeImmutable());
            $product->setCategory($categories[$data['category']]);

            if (isset($data['discountPrice'])) {
                $product->setDiscountPrice($data['discountPrice']);
            }

            $manager->persist($product);
        }

        $manager->flush();
    }
}
