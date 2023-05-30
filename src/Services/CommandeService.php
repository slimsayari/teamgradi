<?php

namespace App\Services;

use App\Entity\Commande;
use App\Entity\CommandeActions;
use App\Entity\Spectateur;
use Doctrine\ORM\EntityManagerInterface;

class CommandeService
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function updateSpectateurs(array $spectateurs, Commande $commande): void
    {
        /** @var Spectateur $spectateur */
        foreach ($commande->getSpectateurs() as $spectateur) {
            $spectateur->setIsActive(false);
        }

        foreach ($spectateurs as $newSpectateur) {
            if(!empty($newSpectateur)) {
                $spectateur = new Spectateur();
                $spectateur->setIsActive(true)
                    ->setCommande($commande)
                    ->setNom($newSpectateur);
                $this->em->persist($spectateur);
            }
        }

        if($commande->getStatut() == Commande::COMMANDE_STATUS_NOT_DEFINED) $commande->setStatut(Commande::COMMANDE_STATUS_SAISIE);

        $action = new CommandeActions();
        $action->setCommande($commande)
            ->setAction('Saisie des Spectateurs')
            ->setDate(new \DateTime());

        $this->em->persist($action);

        $this->em->flush();
    }
}