<?php

namespace App\EventListener;

use App\Entity\Commande;
use App\Entity\CommandeActions;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class PrePersistListener implements EventSubscriber
{
    public function getSubscribedEvents()
    {
        return [
            Events::prePersist,
        ];
    }

    public function prePersist(LifecycleEventArgs $args)
    {
        $entity = $args->getObject();

        if ($entity instanceof Commande) {
            $date = new \DateTime();
            $history = new CommandeActions();
            $history->setAction('Commande enregistrée le '.strftime('%A %d %B %Y', $date->getTimestamp()))
                ->setCommande($entity);
            // Persist the CommandeActions entity
            $entityManager = $args->getObjectManager();
            $entityManager->persist($history);
        }
    }
}
