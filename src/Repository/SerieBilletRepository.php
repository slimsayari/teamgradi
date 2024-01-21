<?php

namespace App\Repository;

use App\Entity\Commande;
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

        $queryBuilder->where('b.active IS NULL OR b.active = false');

        // Ajouter les conditions de filtrage si les filtres sont définis
        if (isset($filters['acheteur'])) {
            $queryBuilder->innerJoin('b.acheteur', 'a')
                ->andWhere('a.id = :value')
                ->setParameter('value', $filters['acheteur']);
        }

        if (isset($filters['session'])) {
            $queryBuilder->innerJoin('b.session', 's');
            $queryBuilder->andWhere('s.id = :value')
                ->setParameter('value', $filters['session']);
        }

        if (isset($filters['cour'])) {
            $queryBuilder->innerJoin('b.cour', 'c');
            $queryBuilder->andWhere('c.id = :cour')
                ->setParameter('cour', $filters['cour']);
        }

        if (isset($filters['sportFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->innerJoin('s.design', 'd')
                ->andWhere('d.id = :value')
                ->setParameter('value', $filters['sportFilter']);
        }

        if (isset($filters['sessionDateFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->andWhere('s.date = :value')
                ->setParameter('value', $filters['sessionDateFilter']);
        }

        if (isset($filters['category'])) {
            $queryBuilder->innerJoin('b.category', 'cat');
            $queryBuilder->andWhere('cat.id = :category')
                ->setParameter('category', $filters['category']);
        }

        $queryBuilder->select('SUM((b.tarif )+b.commision) as total');

        return $queryBuilder->getQuery()->getSingleScalarResult();
    }


    public function getTotalBillet($filters)
    {
        $queryBuilder = $this->createQueryBuilder('b'); // 'b' est un alias pour 'billet'
        $queryBuilder->where('b.active IS NULL OR b.active = false');

        // Ajouter les conditions de filtrage si les filtres sont définis
        if (isset($filters['acheteur'])) {
            $queryBuilder->innerJoin('b.acheteur', 'a')
                ->andWhere('a.id = :value')
                ->setParameter('value', $filters['acheteur']);
        }

        if (isset($filters['session'])) {
            $queryBuilder->innerJoin('b.session', 's');
            $queryBuilder->andWhere('s.id = :value')
                ->setParameter('value', $filters['session']);
        }

        if (isset($filters['cour'])) {
            $queryBuilder->innerJoin('b.cour', 'c');
            $queryBuilder->andWhere('c.id =:cour')
                ->setParameter('cour', $filters['cour']);
        }

        if (isset($filters['sportFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->innerJoin('s.design', 'd')
                ->andWhere('d.id = :value')
                ->setParameter('value', $filters['sportFilter']);
        }

        if (isset($filters['sessionDateFilter'])) {
            if (!isset($filters['session'])) {
                $queryBuilder->innerJoin('b.session', 's');
            }
            $queryBuilder->andWhere('s.date = :value')
                ->setParameter('value', $filters['sessionDateFilter']);
        }

        if (isset($filters['category'])) {
            $queryBuilder->innerJoin('b.category', 'cat');
            $queryBuilder->andWhere('cat.id = :category')
                ->setParameter('category', $filters['category']);
        }

        $queryBuilder->select('SUM(b.nbr) as total');

        return $queryBuilder->getQuery()->getSingleScalarResult();
    }

    public function getSerieBilletsWithExtraInfo($data)
    {
        $qb = $this->createQueryBuilder('sb');

        $qb->select('s.codeSession', 's.designationSession', 's.date', 's.heure_start', 's.heure_end', 'sb.nbr', 'cat.nom as categorie', 's.id as session_id', 'c.id as cour_id', 'c.nom AS courName')
            ->join('sb.session', 's')
            ->join('s.cour', 'c')
            ->join('s.design', 'sp')
            ->join('sb.category', 'cat');

        $event = (isset($data['event'])) ? $data['event'] : null;
        $session = (isset($data['session'])) ? $data['session'] : null;
        $cour = (isset($data['cour'])) ? $data['cour'] : null;
        $sport = (isset($data['sport'])) ? $data['sport'] : null;
        $categorie = (isset($data['categorie'])) ? $data['categorie'] : null;
        $dateFrom = (isset($data['dateFrom'])) ? $data['dateFrom'] : null;
        $dateTo = (isset($data['dateTo'])) ? $data['dateTo'] : null;
        $sessionDate = (isset($data['sessionDate'])) ? $data['sessionDate'] : null;

        $qb->where('sb.active IS NULL OR sb.active = false');

        if ($session) {
            $qb->andWhere('s.id = :session')
                ->setParameter('session', $session->getId());
        }

        if ($event) {
            $qb->andWhere('s.event = :eventId')
                ->setParameter('eventId', $event);
        }

        if ($sport) {
            $qb->andWhere('sp.id = :sport')
                ->setParameter('sport', $sport);
        }

        if ($cour) {
            $qb->andWhere('c.id = :cour')
                ->setParameter('cour', $cour);
        }

        if ($categorie) {
            $qb->andWhere('cat.nom = :categorie')
                ->setParameter('categorie', $categorie->getNom());
        }

        if ($dateFrom) {
            $qb->andWhere('s.date >= :dateFrom')
                ->setParameter('dateFrom', $dateFrom);
        }

        if ($dateTo) {
            $qb->andWhere('s.date <= :dateTo')
                ->setParameter('dateTo', $dateTo);
        }

        if ($sessionDate) {
            $qb->andWhere('s.date = :sessionDate')
                ->setParameter('sessionDate', $sessionDate->getDate());
        }

        $qb->orderby('s.codeSession');

        return $qb->getQuery()
            ->getResult();
    }

    public function findFiltered(array $filters): array
    {
        $qb = $this->createQueryBuilder('sb');
        $qb->innerJoin('sb.session', 's')->addSelect('s');
        $qb->innerJoin('sb.acheteur', 'a')->addSelect('a');
        $qb->where('s.event = :eventId')->setParameter('eventId', $filters['event']);
        $qb->andWhere('sb.active IS NULL OR sb.active = false');

        if (isset($filters['Match'])) {
            $qb->andWhere('s.id = :match')
                ->setParameter('match', $filters['Match']);
        }

        if (isset($filters['Cour'])) {
            $qb->andWhere('s.cour = :cour')
                ->setParameter('cour', $filters['Cour']);
        }

        if (isset($filters['Categorie'])) {
            $qb->andWhere('sb.category = :categorie')
                ->setParameter('categorie', $filters['Categorie']);
        }

        if (isset($filters['Qualite'])) {
            $qb->andWhere('a.qualite = :qualite')
                ->setParameter('qualite', $filters['Qualite']);
        }

        if (isset($filters['Acheteur'])) {
            $qb->andWhere('a.id = :acheteur')
                ->setParameter('acheteur', $filters['Acheteur']->getId());
        }

        if (isset($filters['Paiement'])) {
            $qb->andWhere('a.paiement = :paiement')
                ->setParameter('paiement', $filters['Paiement']);
        }

        if (isset($filters['User'])) {
            $qb->andWhere('LOWER(a.gererPar) LIKE :nom OR LOWER(a.gererPar) LIKE :prenom')
                ->setParameter('nom', '%' . strtolower($filters['User']->getNom()) . '%')
                ->setParameter('prenom', '%' . strtolower($filters['User']->getPrenom()) . '%');
        }

        /*if (isset($filters['statutBillet']) && $filters['statutBillet'] == 'Activer') {
            $qb->andWhere('c.statut != :statut')
                ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
        }

        if (isset($filters['statutBillet']) && $filters['statutBillet'] == 'Desactiver') {
            $qb->andWhere('c.statut = :statut')
                ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
        }*/

        return $qb->getQuery()->getResult();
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
            ->select('SUM(b.nbr) as total')
            ->where('b.active IS NULL OR b.active = false')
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
