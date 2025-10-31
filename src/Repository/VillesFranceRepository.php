<?php

namespace App\Repository;

use App\Entity\VillesFrance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VillesFrance>
 */
class VillesFranceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VillesFrance::class);
    }

     /**
     * @return VillesFrance[] Returns an array of VillesFrance objects
     */
       public function findLike($field, $value): array
       {
           return $this->createQueryBuilder('v')
               ->andWhere('v.' . $field . ' LIKE = :val')
               ->setParameter('val', '%' . $value . '%')
               ->orderBy('v.' . $field, 'ASC')
               ->getQuery()
               ->getResult()
           ;
       }

       public function findLikeRight($field, $value): array
       {
           return $this->createQueryBuilder('v')
               ->andWhere('v.' . $field . ' LIKE = :val')
               ->setParameter('val', $value . '%')
               ->orderBy('v.' . $field, 'ASC')              
               ->getQuery()
               ->getResult()
           ;
       }

    //    /**
    //     * @return VillesFrance[] Returns an array of VillesFrance objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('v.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?VillesFrance
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
