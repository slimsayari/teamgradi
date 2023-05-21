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

        if ($filters['Match']) {
            $qb->join('e.session', 's')
                ->andWhere('s.id = :match')
                ->setParameter('match', $filters['Match']->getId());
        }

        if ($filters['Cour']) {
            $qb->join('e.cour', 'c')
                ->andWhere('c.id = :cour')
                ->setParameter('cour', $filters['Cour']->getId());
        }

        if ($filters['Categorie']) {
            $qb->join('e.category', 'cat')
                ->andWhere('cat.id = :categorie')
                ->setParameter('categorie', $filters['Categorie']->getId());
        }

        if ($filters['Statut']) {
            $qb->join('e.attribution', 'a') // supposons que la relation vers Attribution s'appelle 'attribution' dans l'entité Billet
            ->andWhere('a.statut = :statut')
                ->setParameter('statut', $filters['Statut']);
        }

        return $qb->getQuery()->getResult();
    }
}
