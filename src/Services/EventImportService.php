<?php

namespace App\Services;

use App\Entity\Acheteur;
use App\Entity\Broker;
use App\Entity\Category;
use App\Entity\Client;
use App\Entity\Couleur;
use App\Entity\Cour;
use App\Entity\Events;
use App\Entity\ModePaiement;
use App\Entity\Paiement;
use App\Entity\Qualite;
use App\Entity\Region;
use App\Entity\Spectateur;
use App\Entity\Sport;
use App\Entity\Statut;
use App\Entity\Tribune;
use App\Entity\TypePrepaye;
use App\Repository\AcheteurRepository;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;

class EventImportService
{
    private $em;

    public function __construct(
        EntityManagerInterface $em
    ) {
        $this->em = $em;
    }

    public function importData($data)
    {
        $sourceBuyerEvent = $data['sourceBuyerEvent'];
        $destinationBuyerEvent = $data['destinationBuyerEvent'];
        $sourceClientEvent = $data['sourceClientEvent'];
        $destinationClientEvent = $data['destinationClientEvent'];
        $sourceBrokerEvent = $data['sourceBrokerEvent'];
        $destinationBrokerEvent = $data['destinationBrokerEvent'];
        $sourceCategoryEvent = $data['sourceCategoryEvent'];
        $destinationCategoryEvent = $data['destinationCategoryEvent'];
        $sourceCourEvent = $data['sourceCourEvent'];
        $destinationCourEvent = $data['destinationCourEvent'];
        $sourceModePaiementEvent = $data['sourceModePaiementEvent'];
        $destinationModePaiementEvent = $data['destinationModePaiementEvent'];
        $sourcePaiementEvent = $data['sourcePaiementEvent'];
        $destinationPaiementEvent = $data['destinationPaiementEvent'];
        $sourceQualiteEvent = $data['sourceQualiteEvent'];
        $destinationQualiteEvent = $data['destinationQualiteEvent'];
        $sourceRegionEvent = $data['sourceRegionEvent'];
        $destinationRegionEvent = $data['destinationRegionEvent'];
        $sourceSpectateurEvent = $data['sourceSpectateurEvent'];
        $destinationSpectateurEvent = $data['destinationSpectateurEvent'];
        $sourceSportEvent = $data['sourceSportEvent'];
        $destinationSportEvent = $data['destinationSportEvent'];
        $sourceStatutEvent = $data['sourceStatutEvent'];
        $destinationStatutEvent = $data['destinationStatutEvent'];
        $sourceTribuneEvent = $data['sourceTribuneEvent'];
        $destinationTribuneEvent = $data['destinationTribuneEvent'];
        $sourceTypePrepayeEvent = $data['sourceTypePrepayeEvent'];
        $destinationTypePrepayeEvent = $data['destinationTypePrepayeEvent'];

        if ($sourceBuyerEvent && $destinationBuyerEvent) {
            $this->copyEntries($sourceBuyerEvent, $destinationBuyerEvent, Couleur::class);
            $this->copyEntries($sourceBuyerEvent, $destinationBuyerEvent, Acheteur::class);
        }

        if ($sourceClientEvent && $destinationClientEvent) {
            $this->copyEntries($sourceClientEvent, $destinationClientEvent, Client::class);
        }

        if ($sourceBrokerEvent && $destinationBrokerEvent) {
            $this->copyEntries($sourceBrokerEvent, $destinationBrokerEvent, Broker::class);
        }

        if ($sourceCategoryEvent && $destinationCategoryEvent) {
            $this->copyEntries($sourceCategoryEvent, $destinationCategoryEvent, Category::class);
        }

        if ($sourceCourEvent && $destinationCourEvent) {
            $this->copyEntries($sourceCourEvent, $destinationCourEvent, Cour::class);
        }

        if ($sourceModePaiementEvent && $destinationModePaiementEvent) {
            $this->copyEntries($sourceModePaiementEvent, $destinationModePaiementEvent, ModePaiement::class);
        }

        if ($sourcePaiementEvent && $destinationPaiementEvent) {
            $this->copyEntries($sourcePaiementEvent, $destinationPaiementEvent, Paiement::class);
        }

        if ($sourceQualiteEvent && $destinationQualiteEvent) {
            $this->copyEntries($sourceQualiteEvent, $destinationQualiteEvent, Qualite::class);
        }

        if ($sourceRegionEvent && $destinationRegionEvent) {
            $this->copyEntries($sourceRegionEvent, $destinationRegionEvent, Region::class);
        }

        if ($sourceSpectateurEvent && $destinationSpectateurEvent) {
            $this->copyEntries($sourceSpectateurEvent, $destinationSpectateurEvent, Spectateur::class);
        }

        if ($sourceSportEvent && $destinationSportEvent) {
            $this->copyEntries($sourceSportEvent, $destinationSportEvent, Sport::class);
        }

        if ($sourceStatutEvent && $destinationStatutEvent) {
            $this->copyEntries($sourceStatutEvent, $destinationStatutEvent, Statut::class);
        }

        if ($sourceTribuneEvent && $destinationTribuneEvent) {
            $this->copyEntries($sourceTribuneEvent, $destinationTribuneEvent, Tribune::class);
        }

        if ($sourceTypePrepayeEvent && $destinationTypePrepayeEvent) {
            $this->copyEntries($sourceTypePrepayeEvent, $destinationTypePrepayeEvent, TypePrepaye::class);
        }
    }

    private function copyEntries(Events $source, Events $destination, string $className)
    {
        // Fetch all clients from source event
        $repo = $this->em->getRepository($className);
        $entries = $repo->findBy(['event' => $source]);

        // Copy clients to destination event
        foreach ($entries as $entry) {
            // Here you would need to clone the client and associate it with the destination event.
            // Exact implementation would depend on your Client entity and relations.
            $destinationEntry = clone $entry;
            if($className == Acheteur::class) {
                $colorName = $entry->getCouleur()->getNom();
                $color = $this->em->getRepository(Couleur::class)->findOneBy([
                    'event' => $destination,
                    'nom'   => $colorName
                ]);
                $destinationEntry->setCouleur($color);
            }
            $destinationEntry->setEvent($destination);
            $this->em->persist($destinationEntry);
        }

        $this->em->flush();
    }

}
