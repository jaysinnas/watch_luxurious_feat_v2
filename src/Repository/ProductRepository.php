<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    //    /**
    //     * @return Product[] Returns an array of Product objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Product
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findByFilters(array $filters): array
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.isActive = true');

        if (!empty($filters['gender'])) {
            $qb->andWhere('p.gender = :gender')
                ->setParameter('gender', $filters['gender']);
        }

        if (!empty($filters['promotion'])) {
            $qb->andWhere('p.isPromotion = true');
        }

        if (!empty($filters['luxurious'])) {
            $qb->andWhere('p.isLuxurious = true');
        }

        if (!empty($filters['brand'])) {
            $qb->andWhere('p.brand = :brand')
                ->setParameter('brand', $filters['brand']);
        }

        if (!empty($filters['price_min'])) {
            $qb->andWhere('p.price >= :priceMin')
                ->setParameter('priceMin', $filters['price_min']);
        }

        if (!empty($filters['price_max'])) {
            $qb->andWhere('p.price <= :priceMax')
                ->setParameter('priceMax', $filters['price_max']);
        }

        $sort  = $filters['sort'] ?? 'createdAt';
        $order = $filters['order'] ?? 'DESC';
        $qb->orderBy("p.$sort", $order);

        return $qb->getQuery()->getResult();
    }

    public function findPromotions(): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.isPromotion = true')
            ->andWhere('p.isActive = true')
            ->orderBy('p.discountPrice', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findLuxurious(): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.isLuxurious = true')
            ->andWhere('p.isActive = true')
            ->orderBy('p.price', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findLowStock(int $threshold = 5): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.stock <= :threshold')
            ->setParameter('threshold', $threshold)
            ->orderBy('p.stock', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function search(string $query): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.isActive = true')
            ->andWhere(
                'p.name LIKE :query OR 
             p.brand LIKE :query OR 
             p.description LIKE :query OR
             p.reference LIKE :query'
            )
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
