<?php

namespace App\Repository;

use App\Entity\Attribution;
use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Attribution>
 *
 * @method Attribution|null find($id, $lockMode = null, $lockVersion = null)
 * @method Attribution|null findOneBy(array $criteria, array $orderBy = null)
 * @method Attribution[]    findAll()
 * @method Attribution[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AttributionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Attribution::class);
    }

    public function save(Attribution $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Attribution $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findFiltered(array $filters): array
    {
        $qb = $this->createQueryBuilder('a');
        $qb->join('a.commande', 'c');
        $qb->join('a.billet', 'e');
        $qb->join('e.serieBillet', 'sb');
        $qb->join('e.session', 's');
        $qb->join('e.acheteur', 'ac');
        $qb->where('s.event = :eventId')->setParameter('eventId', $filters['event']);
        $qb->andWhere('sb.active IS NULL OR sb.active = false');

        if (isset($filters['Match'])) {
            $qb->andWhere('s.id = :match')
                ->setParameter('match', $filters['Match']->getId());
        }

        if (isset($filters['Cour'])) {
            $qb->andWhere('c.id = :cour')
                ->setParameter('cour', $filters['Cour']->getId());
        }

        if (isset($filters['Categorie'])) {
            $qb->join('e.category', 'cat')
                ->andWhere('cat.id = :categorie')
                ->setParameter('categorie', $filters['Categorie']->getId());
        }

        if (isset($filters['Qualite'])) {
            $qb->andWhere('ac.qualite = :qualite')
                ->setParameter('qualite', $filters['Qualite']);
        }

        if (isset($filters['Acheteur'])) {
            $qb->andWhere('ac.id = :acheteur')
                ->setParameter('acheteur', $filters['Acheteur']->getId());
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
            $qb->andWhere('c.statut != :statut')
                ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
        }

        if (isset($filters['statutBillet']) && $filters['statutBillet'] == 'Desactiver') {
            $qb->andWhere('c.statut = :statut')
                ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
        }

        return $qb->getQuery()->getResult();
    }

}
