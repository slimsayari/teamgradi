<?php

namespace App\EventListener;

use App\Entity\Billet;
use App\Entity\SerieBillet;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class PreUpdateListener implements EventSubscriber
{
    public function getSubscribedEvents()
    {
        return [
            Events::postUpdate,
        ];
    }

    public function postUpdate(LifecycleEventArgs $args)
    {
        $entity = $args->getObject();
        $entityManager = $args->getObjectManager();

        // Vérifier si l'entité est une instance de SerieBillet
        if ($entity instanceof SerieBillet) {
            $changeset = $args->getEntityManager()->getUnitOfWork()->getEntityChangeSet($entity);
            $billets = $entity->getBillets();
            $oldNbr = count($billets);

            // Vérifier si la valeur de $nbr a changé
            if (isset($changeset['nbr'])) {
                $newNbr = $changeset['nbr'][1];
                // Vérifier si $nbr a été décrémenté
                if ($newNbr < $oldNbr) {
                    $nbrToRemove = $oldNbr - $newNbr;
                    for ($i=0; $i < $nbrToRemove; $i++) {
                        $billet = $billets[$i];
                        $billet->setSerieBillet(null);
                        $entityManager->remove($billets[$i]);
                    }
                    $entityManager->flush();
                } elseif ($newNbr > $oldNbr) {
                    $nbrToAdd = $newNbr - $oldNbr;
                    $nbmax = 999 - $nbrToAdd;
                    $randomEscalierNumber = random_int(100, $nbmax);
                    $randomRangNumber = random_int(100, $nbmax);
                    $randomPlaceNumber = random_int(100, $nbmax);
                    for ($i=0; $i < $nbrToAdd; $i++) {
                        $billet = new Billet();
                        $billet->setSerieBillet($entity)
                            ->setAcheteur($entity->getAcheteur())
                            ->setActive($entity->isActive())
                            ->setCategory($entity->getCategory())
                            ->setCommision($entity->getCommision())
                            ->setCour($entity->getCour())
                            ->setDateAchat($entity->getDateAchat())
                            ->setEscalier('X-' . $randomEscalierNumber + $i)
                            ->setNbr(1)
                            ->setNote($entity->getNote())
                            ->setPapier($entity->isPapier())
                            ->setPlace('Y-' . $randomPlaceNumber + $i)
                            ->setRang('Z-' . $randomRangNumber + $i)
                            ->setSession($entity->getSession())
                            ->setTarif($entity->getTarif())
                            ->setTribune($entity->getTribune());
                        $entityManager->persist($billet);
                        $entityManager->flush();
                    }
                    $entityManager->flush();
                }
            }
        }
    }
}
