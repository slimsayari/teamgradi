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

        if (isset($filters['Client'])) {
            $qb->join('e.client', 'cl')
                ->andWhere('cl.id = :client')
                ->setParameter('client', $filters['Client']->getId());
        }

        if (isset($filters['Categorie'])) {
            $qb->join('e.category', 'cat')
                ->andWhere('cat.id = :categorie')
                ->setParameter('categorie', $filters['Categorie']->getId());
        }

        if (isset($filters['Statut'])) {
            $qb->andWhere('e.statut = :statut')
                ->setParameter('statut', $filters['Statut']);
        }

        /*if (isset($filters['statutBillet']) && $filters['statutBillet'] == 'Activer') {
            $qb->andWhere('e.statut != :statut')
                ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
        }*/

        if (isset($filters['statutBillet']) && $filters['statutBillet'] == 'Desactiver') {
            $qb->andWhere('e.statut = :statut')
                ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
        }

        if (isset($filters['noteCommande']) && $filters['noteCommande'] != '') {
            $qb->andWhere("e.noteCommande LIKE '%".$filters['noteCommande']."%' OR e.note LIKE '%".$filters['noteCommande']."%' OR e.noteSpectateur LIKE '%".$filters['noteCommande']."%'");
        }

        $qb->addOrderBy('e.session', 'DESC');

        return $qb->getQuery()->getResult();
    }

    public function getCommandesWithExtraInfo($data)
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
        $categorie = (isset($data['categorie'])) ? $data['categorie'] : null;
        $sport = (isset($data['sport'])) ? $data['sport'] : null;
        $dateFrom = (isset($data['dateFrom'])) ? $data['dateFrom'] : null;
        $dateTo = (isset($data['dateTo'])) ? $data['dateTo'] : null;
        $sessionDate = (isset($data['sessionDate'])) ? $data['sessionDate'] : null;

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

        if ($sport) {
            $qb->andWhere('sp.id = :sport')
                ->setParameter('sport', $sport);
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


    public function findSumByBilletField(Commande $commande, $filters)
    {
        $qb = $this->createQueryBuilder('e');
        $qb->select('SUM(e.nbr) as total');
        $qb->join('e.session', 's');
        $qb->where('s.event = :eventId')->setParameter('eventId', $filters['event']);

        $qb->andWhere('e.session = :session')
        ->andWhere('e.statut != :statut')
        ->setParameter('session', $commande->getSession()->getId())
        ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);

        if (isset($filters['Match'])) {
            $qb->andWhere('s.id = :match')
                ->setParameter('match', $filters['Match']->getId());
        }

        $qb->join('e.cour', 'c')
            ->andWhere('c.id = :cour')
            ->setParameter('cour', $commande->getCour()->getId());

        if (isset($filters['Client'])) {
            $qb->join('e.client', 'cl')
                ->andWhere('cl.id = :client')
                ->setParameter('client', $filters['Client']->getId());
        }

        $qb->join('e.category', 'cat')
            ->andWhere('cat.id = :categorie')
            ->setParameter('categorie', $commande->getCategory()->getId());

        if (isset($filters['Statut'])) {
            $qb->andWhere('e.statut = :statut')
                ->setParameter('statut', $filters['Statut']);
        }

        return $qb->getQuery()
            ->getSingleScalarResult();
    }

    public function getByReference($reference)
    {
        return $this->createQueryBuilder('c')
            ->where('c.noteCommande LIKE %'.$reference.'%')
            ->getQuery()->getResult();
    }

}
