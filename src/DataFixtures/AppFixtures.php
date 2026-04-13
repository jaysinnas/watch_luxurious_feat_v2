<?php


namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\ProductImage; // Import de l'entité image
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

        // Scanne le dossier et récupère tous les fichiers .jpg et .png
        // $imagePath = __DIR__ . '/../../public/uploads/products';
        // $files = glob($imagePath . '/*.{jpg,jpeg,png}', GLOB_BRACE);

        // $imagePool = [];
        // foreach ($files as $file) {
        //     $imagePool[] = basename($file); // Récupère juste 'nom-unique.jpg'
        // }

        // ── CRÉER ADMIN ──
        // $admin = new User();
        // $admin->setEmail('admin@watch-luxe.com');
        // $admin->setFirstName('Admin');
        // $admin->setLastName('Watch');
        // $admin->setRoles(['ROLE_ADMIN']);
        // $admin->setIsVerified(true);
        // $admin->setCreatedAt(new \DateTimeImmutable());
        // $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        // $manager->persist($admin);

        // ── CRÉER CATÉGORIES ──
        // $categories = [];
        // $cats = [
        //     ['name' => 'Homme',     'slug' => 'homme'],
        //     ['name' => 'Femme',     'slug' => 'femme'],
        //     ['name' => 'Luxurious', 'slug' => 'luxurious'],
        //     ['name' => 'Promotion', 'slug' => 'promotion'],
        // ];

        // foreach ($cats as $cat) {
        //     $category = new Category();
        //     $category->setName($cat['name']);
        //     $category->setSlug($cat['slug']);
        //     $category->setIsActive(true);
        //     $manager->persist($category);
        //     $categories[$cat['slug']] = $category;
        // }

        // ── LISTE DES PRODUITS ──
        // $productsData = [
        //     ['name' => 'Royal Oak 15400', 'brand' => 'Audemars Piguet', 'gender' => 'homme', 'price' => 500.00, 'category' => 'homme', 'slug' => 'royal-oak-15400', 'ref' => 'AP-15400', 'lux' => true],
        //     ['name' => 'Submariner Date', 'brand' => 'Rolex', 'gender' => 'homme', 'price' => 300.00, 'category' => 'homme', 'slug' => 'submariner-date', 'ref' => 'RX-116610', 'lux' => false],
        //     ['name' => 'Panthère de Cartier', 'brand' => 'Cartier', 'gender' => 'femme', 'price' => 800.00, 'category' => 'femme', 'slug' => 'panthere-de-cartier', 'ref' => 'CT-WGPN0007', 'lux' => true],
        //     ['name' => 'Speedmaster Moonwatch', 'brand' => 'Omega', 'gender' => 'homme', 'price' => 600.00, 'category' => 'homme', 'slug' => 'speedmaster-moonwatch', 'ref' => 'OM-310.30', 'lux' => false],
        //     ['name' => 'Calatrava 5196', 'brand' => 'Patek Philippe', 'gender' => 'homme', 'price' => 3000.00, 'category' => 'luxurious', 'slug' => 'calatrava-5196', 'ref' => 'PP-5196G', 'lux' => true],
        //     ['name' => 'Ballon Bleu 33mm', 'brand' => 'Cartier', 'gender' => 'femme', 'price' => 550.00, 'category' => 'femme', 'slug' => 'ballon-bleu-33mm', 'ref' => 'CT-WE902075', 'lux' => false],
        //     ['name' => 'RM 011', 'brand' => 'Richard Mille', 'gender' => 'homme', 'price' => 1200.00, 'category' => 'luxurious', 'slug' => 'rm-011', 'ref' => 'RM-011-FM', 'lux' => true],
        //     ['name' => 'Constellation 35mm', 'brand' => 'Omega', 'gender' => 'femme', 'price' => 400.00, 'category' => 'femme', 'slug' => 'constellation-35mm', 'ref' => 'OM-123.10', 'lux' => false],
        // ];

        // foreach ($productsData as $data) {
        //     $product = new Product();
        //     $product->setName($data['name']);
        //     $product->setBrand($data['brand']);
        //     $product->setGender($data['gender']);
        //     $product->setPrice($data['price']);
        //     $product->setStock(rand(2, 15));
        //     $product->setIsLuxurious($data['lux']);
        //     $product->setIsPromotion(false);
        //     $product->setIsActive(true);
        //     $product->setSlug($data['slug']);
        //     $product->setReference($data['ref']);
        //     $product->setCreatedAt(new \DateTimeImmutable());
        //     $product->setCategory($categories[$data['category']]);

        //     $manager->persist($product);

        // ── AJOUT DE L'IMAGE (PARTIE PRODUCTIMAGE) ──
        // $productImage = new ProductImage();

        // On pioche une image au hasard dans la liste
        // $randomImage = $imagePool[array_rand($imagePool)];

        //             $productImage->setFilename($randomImage);
        //             $productImage->setIsMain(true);
        //             $productImage->setAlt("Montre " . $data['name']);
        //             $productImage->setUpdatedAt(new \DateTimeImmutable()); // Nécessaire pour VichUploader
        //             $productImage->setProduct($product);

        //             $manager->persist($productImage);
        //         }

        //         $manager->flush();

        // ── ADMIN ──
        $admin = new User();
        $admin->setEmail('admin@watch-luxe.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('Watch');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setIsVerified(true);
        $admin->setCreatedAt(new \DateTimeImmutable());
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // ── CATEGORIES ──
        $categories = [];
        foreach (
            [
                ['name' => 'Homme',     'slug' => 'homme'],
                ['name' => 'Femme',     'slug' => 'femme'],
                ['name' => 'Luxurious', 'slug' => 'luxurious'],
                ['name' => 'Promotion', 'slug' => 'promotion'],
            ] as $cat
        ) {
            $category = new Category();
            $category->setName($cat['name']);
            $category->setSlug($cat['slug']);
            $category->setIsActive(true);
            $manager->persist($category);
            $categories[$cat['slug']] = $category;
        }

        // ── PRODUITS avec images associées ──
        $productsData = [
            [
                'name'     => 'Royal Oak 15400',
                'brand'    => 'Audemars Piguet',
                'gender'   => 'homme',
                'price'    => 28000.00,
                'stock'    => 5,
                'category' => 'luxurious',
                'slug'     => 'royal-oak-15400',
                'ref'      => 'AP-15400',
                'lux'      => true,
                'promo'    => false,
                'desc'     => 'Icône de l\'horlogerie moderne, le Royal Oak révolutionne le luxe sportif.',
                'images'   => ['dw-69d505d78e9b5983342778.jpg'],
            ],
            [
                'name'     => 'Submariner Date',
                'brand'    => 'Rolex',
                'gender'   => 'homme',
                'price'    => 12000.00,
                'stock'    => 3,
                'category' => 'homme',
                'slug'     => 'submariner-date',
                'ref'      => 'RX-116610',
                'lux'      => false,
                'promo'    => false,
                'desc'     => 'La référence absolue des montres de plongée, étanche à 300 mètres.',
                'images'   => [
                    'rolexsubmarinerdate-69aec36e32fe9796371171.jpg',
                    'rolexsubmarinerdate-69aec3a6dad97185904041.jpg',
                    'rolexsubmarinerdate-69aec4c80a48b059098515.jpg',
                    'rolexsubmarinerdate-69aec7e09ab4a245182476.jpg',
                    'rolex-69d510eb3e4d4729014378.jpg',
                ],
            ],
            [
                'name'     => 'Panthère de Cartier',
                'brand'    => 'Cartier',
                'gender'   => 'femme',
                'price'    => 7200.00,
                'stock'    => 4,
                'category' => 'femme',
                'slug'     => 'panthere-de-cartier',
                'ref'      => 'CT-WGPN0007',
                'lux'      => true,
                'promo'    => false,
                'desc'     => 'La féminité incarnée, un chef-d\'œuvre joaillier signé Cartier.',
                'images'   => ['pantherefemmemontre-69adeae729a41333940296.jpg'],
            ],
            [
                'name'     => 'Speedmaster Moonwatch',
                'brand'    => 'Omega',
                'gender'   => 'homme',
                'price'    => 6500.00,
                'stock'    => 6,
                'category' => 'homme',
                'slug'     => 'speedmaster-moonwatch',
                'ref'      => 'OM-310.30',
                'lux'      => false,
                'promo'    => true,
                'discount' => 5800.00,
                'desc'     => 'La montre qui a accompagné les astronautes sur la Lune en 1969.',
                'images'   => [
                    'omega-69d50bc4104e9896453586.jpg',
                    'omega-69d6ae9e37a2c011938060.jpg',
                    'omega-69d6aebf48a44760297876.jpg',
                    'omega-69d6afc81217a535636657.jpg',
                    'omega-69d6b0309891b044997090.jpg',
                ],
            ],
            [
                'name'     => 'Calatrava 5196',
                'brand'    => 'Patek Philippe',
                'gender'   => 'homme',
                'price'    => 25000.00,
                'stock'    => 2,
                'category' => 'luxurious',
                'slug'     => 'calatrava-5196',
                'ref'      => 'PP-5196G',
                'lux'      => true,
                'promo'    => false,
                'desc'     => 'L\'élégance pure de la haute horlogerie genevoise dans sa forme la plus aboutie.',
                'images'   => ['mk-pierre-69d509637424d404133315.jpg'],
            ],
            [
                'name'     => 'Ballon Bleu 33mm',
                'brand'    => 'Cartier',
                'gender'   => 'femme',
                'price'    => 5800.00,
                'stock'    => 7,
                'category' => 'femme',
                'slug'     => 'ballon-bleu-33mm',
                'ref'      => 'CT-WE902075',
                'lux'      => false,
                'promo'    => true,
                'discount' => 5200.00,
                'desc'     => 'La douceur et l\'élégance Cartier dans un boîtier rond signature.',
                'images'   => ['michaelkfemme-69aebd4145294141549827.jpg'],
            ],
            [
                'name'     => 'RM 011',
                'brand'    => 'Richard Mille',
                'gender'   => 'homme',
                'price'    => 85000.00,
                'stock'    => 2,
                'category' => 'luxurious',
                'slug'     => 'rm-011',
                'ref'      => 'RM-011-FM',
                'lux'      => true,
                'promo'    => false,
                'desc'     => 'Une prouesse technique exceptionnelle, la Formule 1 de l\'horlogerie.',
                'images'   => ['richardmillehomme-69aeac5acd010162227241.jpg'],
            ],
            [
                'name'     => 'Constellation 35mm',
                'brand'    => 'Omega',
                'gender'   => 'femme',
                'price'    => 3200.00,
                'stock'    => 8,
                'category' => 'femme',
                'slug'     => 'constellation-35mm',
                'ref'      => 'OM-123.10',
                'lux'      => false,
                'promo'    => false,
                'desc'     => 'L\'élégance intemporelle d\'Omega pour la femme moderne.',
                'images'   => ['omegaconstellationfemme-69adf1c822800682897051.jpg'],
            ],
            [
                'name'     => 'Hamilton Khaki',
                'brand'    => 'Hamilton',
                'gender'   => 'homme',
                'price'    => 850.00,
                'stock'    => 10,
                'category' => 'homme',
                'slug'     => 'hamilton-khaki',
                'ref'      => 'HM-H70605963',
                'lux'      => false,
                'promo'    => false,
                'desc'     => 'L\'esprit aventurier américain au poignet, robuste et fiable.',
                'images'   => ['hamilton-69d503757d7ae114446250.jpg'],
            ],
            [
                'name'     => 'Michael Kors Femme',
                'brand'    => 'Michael Kors',
                'gender'   => 'femme',
                'price'    => 320.00,
                'stock'    => 12,
                'category' => 'promotion',
                'slug'     => 'michael-kors-femme',
                'ref'      => 'MK-MK3190',
                'lux'      => false,
                'promo'    => true,
                'discount' => 250.00,
                'desc'     => 'Style new-yorkais glamour pour la femme tendance.',
                'images'   => ['michelkors-69dbf5e1b9ed1775338545.jpg'],
            ],
            [
                'name'     => 'Tissot PRX',
                'brand'    => 'Tissot',
                'gender'   => 'homme',
                'price'    => 450.00,
                'stock'    => 9,
                'category' => 'homme',
                'slug'     => 'tissot-prx',
                'ref'      => 'TI-T137.407',
                'lux'      => false,
                'promo'    => false,
                'desc'     => 'Le design iconique suisse à prix accessible, un best-seller Tissot.',
                'images'   => ['tissot-69d50162d5a10804465139.jpg'],
            ],
            [
                'name'     => 'MK Pierre Edition',
                'brand'    => 'Michael Kors',
                'gender'   => 'homme',
                'price'    => 380.00,
                'stock'    => 6,
                'category' => 'promotion',
                'slug'     => 'mk-pierre-edition',
                'ref'      => 'MK-PIERRE-01',
                'lux'      => false,
                'promo'    => true,
                'discount' => 299.00,
                'desc'     => 'Edition spéciale Pierre, alliant style urbain et élégance décontractée.',
                'images'   => ['mk-pierre-69d6b1ea5a7c9839803896.jpg'],
            ],
        ];

        foreach ($productsData as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setBrand($data['brand']);
            $product->setGender($data['gender']);
            $product->setPrice($data['price']);
            $product->setStock($data['stock']);
            $product->setIsLuxurious($data['lux']);
            $product->setIsPromotion($data['promo']);
            $product->setIsActive(true);
            $product->setSlug($data['slug']);
            $product->setReference($data['ref']);
            $product->setDescription($data['desc']);
            $product->setCreatedAt(new \DateTimeImmutable());
            $product->setCategory($categories[$data['category']]);

            if (!empty($data['discount'])) {
                $product->setDiscountPrice($data['discount']);
            }

            $manager->persist($product);

            // Images associées
            foreach ($data['images'] as $index => $filename) {
                $productImage = new ProductImage();
                $productImage->setFilename($filename);
                $productImage->setIsMain($index === 0); // Première image = principale
                $productImage->setAlt('Montre ' . $data['name']);
                $productImage->setPosition($index);
                $productImage->setUpdatedAt(new \DateTimeImmutable());
                $productImage->setProduct($product);
                $manager->persist($productImage);
            }
        }

        $manager->flush();

    }
}
