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
                ->andWhere('a.id ' . $filters['acheteur']['comparison'] . ' :value')
                ->setParameter('value', $filters['acheteur']['value']);
        }

        if (isset($filters['session'])) {
            $queryBuilder->innerJoin('b.session', 's');
            $queryBuilder->andWhere('s.id = :value')
                ->setParameter('value', $filters['session']['value']);
        }

        if (isset($filters['cour'])) {
            $queryBuilder->innerJoin('b.cour', 'c');
            $queryBuilder->andWhere('c.id ' . $filters['cour']['comparison'] . ' :cour')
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
            $queryBuilder->andWhere('s.date ' . $filters['sessionDateFilter']['comparison'] . ' :value')
                ->setParameter('value', $filters['sessionDateFilter']['value']);
        }

        if (isset($filters['category'])) {
            $queryBuilder->innerJoin('b.category', 'cat');
            $queryBuilder->andWhere('cat.id ' . $filters['category']['comparison'] . ' :category')
                ->setParameter('category', $filters['category']['value']);
        }

        $queryBuilder->select('SUM((b.tarif )+b.commision) as total');

        return $queryBuilder->getQuery()->getSingleScalarResult();
    }


    public function getTotalBillet($filters)
    {
        $queryBuilder = $this->createQueryBuilder('b'); // 'b' est un alias pour 'billet'

        // Ajouter les conditions de filtrage si les filtres sont définis
        if (isset($filters['acheteur'])) {
            $queryBuilder->innerJoin('b.acheteur', 'a')
                ->andWhere('a.id ' . $filters['acheteur']['comparison'] . ' :value')
                ->setParameter('value', $filters['acheteur']['value']);
        }

        if (isset($filters['session'])) {
            $queryBuilder->innerJoin('b.session', 's');
            $queryBuilder->andWhere('s.id = :value')
                ->setParameter('value', $filters['session']['value']);
        }

        if (isset($filters['cour'])) {
            $queryBuilder->innerJoin('b.cour', 'c');
            $queryBuilder->andWhere('c.id ' . $filters['cour']['comparison'] . ' :cour')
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
            $queryBuilder->andWhere('s.date ' . $filters['sessionDateFilter']['comparison'] . ' :value')
                ->setParameter('value', $filters['sessionDateFilter']['value']);
        }

        if (isset($filters['category'])) {
            $queryBuilder->innerJoin('b.category', 'cat');
            $queryBuilder->andWhere('cat.id ' . $filters['category']['comparison'] . ' :category')
                ->setParameter('category', $filters['category']['value']);
        }

        $queryBuilder->select('SUM(b.nbr) as total');

        return $queryBuilder->getQuery()->getSingleScalarResult();
    }

    public function getSerieBilletsWithExtraInfo($data)
    {
        $qb = $this->createQueryBuilder('sb');

        $qb->select('s.codeSession', 'sb.nbr', 'cat.nom as categorie', 's.id as session_id', 'c.id as cour_id')
            ->join('sb.session', 's')
            ->join('s.cour', 'c')
            ->join('sb.category', 'cat');

        $event = (isset($data['event'])) ? $data['event'] : null;
        $session = (isset($data['session'])) ? $data['session'] : null;
        $cour = (isset($data['cour'])) ? $data['cour'] : null;
        $categorie = (isset($data['categorie'])) ? $data['categorie'] : null;
        $dateFrom = (isset($data['dateFrom'])) ? $data['dateFrom'] : null;
        $dateTo = (isset($data['dateTo'])) ? $data['dateTo'] : null;

        if ($session) {
            $qb->andWhere('s.id = :session')
                ->setParameter('session', $session->getId());
        }

        if ($event) {
            $qb->andWhere('s.event = :eventId')
                ->setParameter('eventId', $event);
        }

        if ($cour) {
            $qb->andWhere('c.id = :cour')
                ->setParameter('cour', $cour);
        }

        if ($categorie) {
            $qb->andWhere('cat.nom = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($dateFrom) {
            $qb->andWhere('s.date >= :dateFrom')
                ->setParameter('dateFrom', $dateFrom);
        }

        if ($dateTo) {
            $qb->andWhere('s.date <= :dateTo')
                ->setParameter('dateTo', $dateTo);
        }

        return $qb->getQuery()
            ->getResult();
    }

    public function getDashboard()
    {
        $query = $this->createQueryBuilder('b')
            ->groupBy("b.cour")
            ->getQuery()
            ->getResult();

        return $query;
    }

    public function getCategory()
    {
        $query = $this->createQueryBuilder('b')
            ->groupBy("b.cour", "b.category")
            ->getQuery()
            ->getResult();

        return $query;
    }

    public function getMatch()
    {
        $query = $this->createQueryBuilder('b')
            ->groupBy("b.session")
            ->addGroupBy('b.cour')
            ->getQuery()
            ->getResult();

        return $query;
    }

    public function getMatchCategory()
    {
        $query = $this->createQueryBuilder('b')
            ->getQuery()
            ->getResult();

        return $query;
    }


    public function findByBilletField($category, $session, $cour)
    {
        return $this->createQueryBuilder('b')
            ->select('count(b.id) as total')
            ->andWhere('b.session = :session')
            ->andWhere('b.cour = :cour')
            ->andWhere('b.category = :category')
            ->setParameter('session', $session)
            ->setParameter('category', $category)
            ->setParameter('cour', $cour)
            ->getQuery()
            ->getSingleResult();
    }

}
