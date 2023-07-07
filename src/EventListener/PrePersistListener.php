<?php

namespace App\EventListener;

use App\Entity\Billet;
use App\Entity\Commande;
use App\Entity\CommandeActions;
use App\Entity\SerieBillet;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Component\HttpFoundation\RequestStack;

class PrePersistListener implements EventSubscriber
{
    private $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function getSubscribedEvents()
    {
        return [
            Events::prePersist,
        ];
    }

    public function prePersist(LifecycleEventArgs $args)
    {
        $entity = $args->getObject();
        $entityManager = $args->getObjectManager();

        if ($entity instanceof Commande) {
            $date = new \DateTime();
            $history = new CommandeActions();
            $history->setAction('Commande enregistrée le '.strftime('%A %d %B %Y', $date->getTimestamp()))
                ->setCommande($entity);
            $entityManager->persist($history);
        }

        if (!method_exists($entity, 'setEvent')) {
            return;
        }

        // Récupère 'current_event_id' des cookies
        $request = $this->requestStack->getCurrentRequest();
        $currentEventId = $request->cookies->get('current_event_id');

        if ($currentEventId !== null) {
            $event = $entityManager->getRepository(\App\Entity\Events::class)->find($currentEventId);
            $entity->setEvent($event);
        }
    }
}
