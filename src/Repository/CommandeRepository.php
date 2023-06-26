<?php

namespace App\Repository;

use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Commande>
 *
 * @method Commande|null find($id, $lockMode = null, $lockVersion = null)
 * @method Commande|null findOneBy(array $criteria, array $orderBy = null)
 * @method Commande[]    findAll()
 * @method Commande[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    public function save(Commande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Commande $entity, bool $flush = false): void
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
        $qb->where('s.event = :eventId')->setParameter('eventId', $filters['event']);

        if (isset($filters['Match'])) {
            $qb->andWhere('s.id = :match')
                ->setParameter('match', $filters['Match']->getId());
        }

        if (isset($filters['Cour'])) {
            $qb->join('e.cour', 'c')
                ->andWhere('c.id = :cour')
                ->setParameter('cour', $filters['Cour']->getId());
        }

        if (isset($filters['Categorie'])) {
            $qb->join('e.category', 'cat')
                ->andWhere('cat.id = :categorie')
                ->setParameter('categorie', $filters['Categorie']->getId());
        }

        if (isset($filters['Statut'])) {
            $qb->join('e.attribution', 'a') // supposons que la relation vers Attribution s'appelle 'attribution' dans l'entité Billet
            ->andWhere('a.statut = :statut')
                ->setParameter('statut', $filters['Statut']);
        }

        if(isset($filters['Qualite']) || isset($filters['Acheteur']) || isset($filters['Paiement']) || isset($filters['User'])) {
            $qb->join('e.attributions', 'a')  // 'a' est un alias pour 'attribution'
            ->join('a.billet', 'b')        // 'b' est un alias pour 'billet'
            ->join('b.acheteur', 'ac');

            if (isset($filters['Qualite'])) {
                $qb->andWhere('ac.qualite = :qualite')
                    ->setParameter('qualite', $filters['Qualite']);
            }

            if (isset($filters['Acheteur'])) {
                $qb->andWhere('ac.id = :acheteur')
                    ->setParameter('acheteur', $filters['Acheteur']);
            }

            if (isset($filters['Paiement'])) {
                $qb->andWhere('ac.paiement = :paiement')
                    ->setParameter('paiement', $filters['Paiement']);
            }

            if (isset($filters['User'])) {
                $qb->andWhere('LOWER(ac.gererPar) LIKE :nom OR LOWER(ac.gererPar) LIKE :prenom')
                    ->setParameter('nom', '%' . strtolower($filters['User']->getNom()) . '%')
                    ->setParameter('prenom', '%' . strtolower($filters['User']->getPrenom()) . '%');
            }

            if (isset($filters['statutBillet']) && $filters['statutBillet'] == 'Activer') {
                $qb->andWhere('a.statut = :statut')
                    ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
            }

            if (isset($filters['statutBillet']) && $filters['statutBillet'] == 'Desactiver') {
                $qb->andWhere('a.statut != :statut')
                    ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
            }
        }

        return $qb->getQuery()->getResult();
    }

    public function getCommandesWithExtraInfo($data)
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
}
