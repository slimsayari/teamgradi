<?php

namespace App\Services;

use App\Entity\Events;
use Doctrine\ORM\EntityManagerInterface;

class Utils
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function getEvents(): array
    {
        return $this->entityManager->getRepository(Events::class)->findAll();
    }
}