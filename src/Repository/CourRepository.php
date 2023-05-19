<?php

namespace App\Repository;

use App\Entity\Cour;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Cour>
 *
 * @method Cour|null find($id, $lockMode = null, $lockVersion = null)
 * @method Cour|null findOneBy(array $criteria, array $orderBy = null)
 * @method Cour[]    findAll()
 * @method Cour[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CourRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cour::class);
    }

    public function save(Cour $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Cour $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findAllNames(?array $cours)
    {
        $qb = $this->createQueryBuilder('c')
            ->select('c.nom', 'c.id');
        if(!empty($cours))
            $qb->where('c.id IN ('.implode(',', $cours).')');

        return $qb->getQuery()
            ->getResult();
    }

    public function getDashboard()
    {
        $query = $this->createQueryBuilder('c')
            ->innerJoin('c.b', 'b')
            // ->select("b, count(b.cour) as total")
            //  ->join("b.c", "c")
            // ->groupBy("c")
            ->getQuery()
            ->getResult();

        return $query;
    }

}
