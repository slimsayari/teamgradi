<?php

namespace App\Services;

use App\Repository\CommandeRepository;
use App\Repository\SerieBilletRepository;

class BilletService
{
    private $serieBilletRepository;
    private $commandeRepository;

    public function __construct(SerieBilletRepository $serieBilletRepository, CommandeRepository $commandeRepository)
    {
        $this->serieBilletRepository = $serieBilletRepository;
        $this->commandeRepository = $commandeRepository;
    }

    public function getData(string $type = 'serieBillet', ?array $data = []): array
    {
        $data = [];

        switch ($type) {
            case 'commande':
                $data = $this->commandeRepository->getCommandesWithExtraInfo($data);
                break;

            default:
                $data = $this->serieBilletRepository->getSerieBilletsWithExtraInfo($data);
                break;
        }

        return $data;
    }

    public function getProcessedData(string $type = 'serieBillet', ?array $data = []): array
    {
        $data = $this->getData($type, $data);

        $processedData = [];
        foreach ($data as $row) {
            $sessionId = $row['codeSession'];
            $courId = $row['cour_id'];
            $categorie = strtolower(str_replace('-', '_', $row['categorie']));
            if (!isset($processedData[$sessionId])) {
                $processedData[$sessionId] = [];
            }
            if (!isset($processedData[$sessionId][$courId])) {
                $processedData[$sessionId][$courId] = ['cat_a' => 0, 'cat_b' => 0, 'cat_c' => 0, 'cat_d' => 0, 'total' => 0];
            }
            $processedData[$sessionId][$courId][$categorie] += $row['nbr'];
            $processedData[$sessionId][$courId]['total'] += $row['nbr'];
        }

        return $processedData;
    }

    public function getSolde(array $serieBilletData, array $commandeData): array
    {
        $result = [];
        foreach ($serieBilletData as $sessionId => $billets) {
            if(array_key_exists($sessionId, $commandeData))
            {
                foreach ($billets as $courId => $billet) {
                    if(array_key_exists($courId, $commandeData[$sessionId])) {
                        $result[$sessionId][$courId]['cat_a'] = $billet['cat_a'] - $commandeData[$sessionId][$courId]['cat_a'];
                        $result[$sessionId][$courId]['cat_b'] = $billet['cat_b'] - $commandeData[$sessionId][$courId]['cat_b'];
                        $result[$sessionId][$courId]['cat_c'] = $billet['cat_c'] - $commandeData[$sessionId][$courId]['cat_c'];
                        $result[$sessionId][$courId]['cat_d'] = $billet['cat_d'] - $commandeData[$sessionId][$courId]['cat_d'];
                        $result[$sessionId][$courId]['total'] = $billet['total'] - $commandeData[$sessionId][$courId]['total'];
                    } else {
                        $result[$sessionId][$courId] = $billet;
                    }
                }
            } else {
                $result[$sessionId] = $billets;
            }
        }

        return $result;
    }

}
