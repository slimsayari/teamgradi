<?php

namespace App\Repository;

use App\Entity\SerieBillet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SerieBillet>
 *
 * @method SerieBillet|null find($id, $lockMode = null, $lockVersion = null)
 * @method SerieBillet|null findOneBy(array $criteria, array $orderBy = null)
 * @method SerieBillet[]    findAll()
 * @method SerieBillet[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SerieBilletRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SerieBillet::class);
    }

    public function save(SerieBillet $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(SerieBillet $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getTotal($filters)
    {
        $queryBuilder = $this->createQueryBuilder('b'); // 'b' est un alias pour 'billet'

        // Ajouter les conditions de filtrage si les filtres sont définis
        if (isset($filters['acheteur'])) {
            $queryBuilder->innerJoin('b.acheteur', 'a')
                ->andWhere('a.id '.$filters['acheteur']['comparison'].' :value')
                ->setParameter('value', $filters['acheteur']['value']);
        }

        if (isset($filters['session'])) {
            $queryBuilder->innerJoin('b.session', 's');
            $queryBuilder->andWhere('s.id = :value')
                ->setParameter('value', $filters['session']['value']);
        }

        if (isset($filters['cour'])) {
            $queryBuilder->innerJoin('b.cour', 'c');
            $queryBuilder->andWhere('c.id '.$filters['cour']['comparison'].' :cour')
                ->setParameter('cour', $filters['cour']['value']);
        }

        if (isset($filters['sportFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->innerJoin('s.design', 'd')
                ->andWhere('d.id = :value')
                ->setParameter('value', $filters['sportFilter']['sport']);
        }

        if (isset($filters['sessionDateFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->andWhere('s.date '.$filters['sessionDateFilter']['comparison'].' :value')
                ->setParameter('value', $filters['sessionDateFilter']['value']);
        }

        if (isset($filters['category'])) {
            $queryBuilder->innerJoin('b.category', 'cat');
            $queryBuilder->andWhere('cat.id '.$filters['category']['comparison'].' :category')
                ->setParameter('category', $filters['category']['value']);
        }

        $queryBuilder->select('SUM((b.tarif * b.nbr)) as total');

        return $queryBuilder->getQuery()->getSingleScalarResult();
    }


    public function getTotalBillet($filters)
    {
        $queryBuilder = $this->createQueryBuilder('b'); // 'b' est un alias pour 'billet'

        // Ajouter les conditions de filtrage si les filtres sont définis
        if (isset($filters['acheteur'])) {
            $queryBuilder->innerJoin('b.acheteur', 'a')
                ->andWhere('a.id '.$filters['acheteur']['comparison'].' :value')
                ->setParameter('value', $filters['acheteur']['value']);
        }

        if (isset($filters['session'])) {
            $queryBuilder->innerJoin('b.session', 's');
            $queryBuilder->andWhere('s.id = :value')
                ->setParameter('value', $filters['session']['value']);
        }

        if (isset($filters['cour'])) {
            $queryBuilder->innerJoin('b.cour', 'c');
            $queryBuilder->andWhere('c.id '.$filters['cour']['comparison'].' :cour')
                ->setParameter('cour', $filters['cour']['value']);
        }

        if (isset($filters['sportFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->innerJoin('s.design', 'd')
                ->andWhere('d.id = :value')
                ->setParameter('value', $filters['sportFilter']['sport']);
        }

        if (isset($filters['sessionDateFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->andWhere('s.date '.$filters['sessionDateFilter']['comparison'].' :value')
                ->setParameter('value', $filters['sessionDateFilter']['value']);
        }

        if (isset($filters['category'])) {
            $queryBuilder->innerJoin('b.category', 'cat');
            $queryBuilder->andWhere('cat.id '.$filters['category']['comparison'].' :category')
                ->setParameter('category', $filters['category']['value']);
        }

        $queryBuilder->select('SUM(b.nbr) as total');

        return $queryBuilder->getQuery()->getSingleScalarResult();
    }
}
