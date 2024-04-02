<?php

namespace App\Repository;

use App\Entity\Billet;
use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Billet>
 *
 * @method Billet|null find($id, $lockMode = null, $lockVersion = null)
 * @method Billet|null findOneBy(array $criteria, array $orderBy = null)
 * @method Billet[]    findAll()
 * @method Billet[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BilletRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Billet::class);
    }

    public function save(Billet $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Billet $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findFiltered(array $filters): array
    {
        $qb = $this->createQueryBuilder('e');
        $qb->join('e.session', 's');
        $qb->join('e.serieBillet', 'sb');
        $qb->where('s.event = :eventId')->setParameter('eventId', $filters['event']);
        $qb->andWhere('sb.active IS NULL OR sb.active = false');

        if (isset($filters['Match'])) {
            $qb->andWhere('s.id = :match')
                ->setParameter('match', $filters['Match']->getId());
        }

        if (isset($filters['Cour'])) {
            $qb->join('e.cour', 'c')
                ->andWhere('c.id = :cour')
                ->setParameter('cour', $filters['Cour']->getId());
        }

        if (isset($filters['Tribune'])) {
            $qb->join('e.tribune', 't')
                ->andWhere('t.id = :tribune')
                ->setParameter('tribune', $filters['Tribune']->getId());
        }

        if (isset($filters['Categorie'])) {
            $qb->join('e.category', 'cat')
                ->andWhere('cat.id = :categorie')
                ->setParameter('categorie', $filters['Categorie']->getId());
        }

        if (isset($filters['Statut'])) {
            if($filters['Statut'] == Commande::COMMANDE_STATUS_SAISIE) {
                $qb->leftJoin('e.attribution', 'a') // supposons que la relation vers Attribution s'appelle 'attribution' dans l'entité Billet
                    ->andWhere('a.id IS NULL');
            } else {
                $qb->join('e.attribution', 'a') // supposons que la relation vers Attribution s'appelle 'attribution' dans l'entité Billet
                ->andWhere('a.statut = :statut')
                    ->setParameter('statut', $filters['Statut']);
            }
        }

        if (isset($filters['Client'])) {
            $qb->join('e.attribution', 'att')
                ->join('att.commande', 'o')
                ->join('o.client', 'cl')
                ->andWhere('cl.id = :client')
                ->setParameter('client', $filters['Client']->getId());
        }

        $qb->orderBy('s.date', 'ASC');
        $qb->addOrderBy('e.acheteur', 'ASC');

        return $qb->getQuery()->getResult();
    }


    public function findByBilletField(Commande $commande, $filters)
    {
        $qb = $this->createQueryBuilder('e');
        $qb->join('e.session', 's');
        $qb->join('e.serieBillet', 'sb');
        $qb->where('s.event = :eventId')->setParameter('eventId', $filters['event']);
        $qb->andWhere('e.session = :session')
        ->andWhere('e.active != :statut')
        ->setParameter('session', $commande->getSession()->getId())
        ->setParameter('statut', true);
        $qb->andWhere('sb.active IS NULL OR sb.active = false');

        if (isset($filters['Match'])) {
            $qb->andWhere('s.id = :match')
                ->setParameter('match', $filters['Match']->getId());
        }

        $qb->join('e.cour', 'c')
            ->andWhere('c.id = :cour')
            ->setParameter('cour', $commande->getCour()->getId());

        if (isset($filters['Tribune'])) {
            $qb->join('e.tribune', 't')
                ->andWhere('t.id = :tribune')
                ->setParameter('tribune', $filters['Tribune']->getId());
        }

        $qb->join('e.category', 'cat')
            ->andWhere('cat.id = :categorie')
            ->setParameter('categorie', $commande->getCategory()->getId());

        if (isset($filters['Statut'])) {
            if($filters['Statut'] == Commande::COMMANDE_STATUS_SAISIE) {
                $qb->leftJoin('e.attribution', 'a') // supposons que la relation vers Attribution s'appelle 'attribution' dans l'entité Billet
                ->andWhere('a.id IS NULL');
            } else {
                $qb->join('e.attribution', 'a') // supposons que la relation vers Attribution s'appelle 'attribution' dans l'entité Billet
                ->andWhere('a.statut = :statut')
                    ->setParameter('statut', $filters['Statut']);
            }
        }

        if (isset($filters['Client'])) {
            $qb->join('e.attribution', 'att')
                ->join('att.commande', 'o')
                ->join('o.client', 'cl')
                ->andWhere('cl.id = :client')
                ->setParameter('client', $filters['Client']->getId());
        }
        return $qb->getQuery()->getResult();
    }

}
