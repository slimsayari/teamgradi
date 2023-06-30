<?php

namespace App\Services;

use App\Entity\Events;
use App\Repository\AcheteurRepository;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;

class EventImportService
{
    private $em;
    private $buyerRepo;
    private $clientRepo;

    public function __construct(
        EntityManagerInterface $em,
        AcheteurRepository $buyerRepo,
        ClientRepository $clientRepo
    ) {
        $this->em = $em;
        $this->buyerRepo = $buyerRepo;
        $this->clientRepo = $clientRepo;
    }

    public function importData($data)
    {
        $sourceBuyerEvent = $data['sourceBuyerEvent'];
        $destinationBuyerEvent = $data['destinationBuyerEvent'];
        $sourceClientEvent = $data['sourceClientEvent'];
        $destinationClientEvent = $data['destinationClientEvent'];

        if ($sourceBuyerEvent && $destinationBuyerEvent) {
            $this->copyBuyers($sourceBuyerEvent, $destinationBuyerEvent);
        }

        if ($sourceClientEvent && $destinationClientEvent) {
            $this->copyClients($sourceClientEvent, $destinationClientEvent);
        }
    }

    private function copyBuyers(Events $source, Events $destination)
    {
        // Fetch all buyers from source event
        $buyers = $this->buyerRepo->findBy(['event' => $source]);

        // Copy buyers to destination event
        foreach ($buyers as $buyer) {
            // Here you would need to clone the buyer and associate it with the destination event.
            // Exact implementation would depend on your Buyer entity and relations.
            $destinationBuyer = clone $buyer;
            $destinationBuyer->setEvent($destination);
            $this->em->persist($destinationBuyer);
        }

        $this->em->flush();
    }

    private function copyClients(Events $source, Events $destination)
    {
        // Fetch all clients from source event
        $clients = $this->clientRepo->findBy(['event' => $source]);

        // Copy clients to destination event
        foreach ($clients as $client) {
            // Here you would need to clone the client and associate it with the destination event.
            // Exact implementation would depend on your Client entity and relations.
            $destinationClient = clone $client;
            $destinationClient->setEvent($destination);
            $this->em->persist($destinationClient);
        }

        $this->em->flush();
    }

    private function copyBrokers(Events $source, Events $destination)
    {
        // Fetch all clients from source event
        $clients = $this->clientRepo->findBy(['event' => $source]);

        // Copy clients to destination event
        foreach ($clients as $client) {
            // Here you would need to clone the client and associate it with the destination event.
            // Exact implementation would depend on your Client entity and relations.
            $destinationClient = clone $client;
            $destinationClient->setEvent($destination);
            $this->em->persist($destinationClient);
        }

        $this->em->flush();
    }
}
