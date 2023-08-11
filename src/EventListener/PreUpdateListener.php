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
        /*if ($entity instanceof SerieBillet) {
            $changeset = $args->getEntityManager()->getUnitOfWork()->getEntityChangeSet($entity);
            $billets = $entity->getBillets();
            $oldNbr = count($billets);

            // Vérifier si la valeur de $nbr a changé
            if (isset($changeset['nbr'])) {
                $newPlaces = explode(',', $entity->getPlace());
                $newNbr = count($newPlaces);
                // Vérifier si $nbr a été décrémenté
                if ($newNbr < $oldNbr) {
                    foreach ($entity->getBillets() as $billet) {
                        if(!in_array($billet->getPlace(), $newPlaces)) {
                            $billet->setSerieBillet(null);
                            $entityManager->remove($billet);
                        }
                    }
                    $entityManager->flush();
                } elseif ($newNbr > $oldNbr) {
                    $lastPLace = intval(end($newPlaces));
                    foreach ($newPlaces as $place) {
                        $billet = $entityManager->getRepository(Billet::class)->findOneBy([
                            'serieBillet' => $entity->getId(),
                            'place' => $place
                        ]);
                        if(is_null($billet)) {
                            $lastPLace++;
                            $billet = new Billet();
                            $billet->setSerieBillet($entity)
                                ->setAcheteur($entity->getAcheteur())
                                ->setActive($entity->isActive())
                                ->setCategory($entity->getCategory())
                                ->setCommision($entity->getCommision())
                                ->setCour($entity->getCour())
                                ->setDateAchat($entity->getDateAchat())
                                ->setNbr(1)
                                ->setNote($entity->getNote())
                                ->setPapier($entity->isPapier())
                                ->setSession($entity->getSession())
                                ->setTarif($entity->getTarif())
                                ->setTribune($entity->getTribune())
                                ->setEscalier($entity->getEscalier())
                                ->setRang($entity->getRang())
                                ->setPlace($lastPLace)
                            ;
                            $entityManager->persist($billet);
                            $entity->setPlace($entity->getPlace().', '.$lastPLace);
                        }
                    }
                    $entity->setNbr(count($newPlaces));
                    $entityManager->flush();
                }
            }
        }*/
    }
}
