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
            $categorie = strtolower(str_replace('-', '_', $row['categorie']));
            if (!isset($processedData[$sessionId])) {
                $processedData[$sessionId] = ['cat_a' => 0, 'cat_b' => 0, 'cat_c' => 0, 'cat_d' => 0, 'total' => 0, 'first' => 0];
            }
            $processedData[$sessionId][$categorie] += $row['nbr'];
            $processedData[$sessionId]['total'] += $row['nbr'];
            $processedData[$sessionId]['data'] = $row;
        }

        return $processedData;
    }

    public function getSolde(array $serieBilletData, array $commandeData): array
    {
        $result = [];
        foreach ($serieBilletData as $sessionId => $billet) {
            if (array_key_exists($sessionId, $commandeData)) {
                $result[$sessionId]['first'] = $billet['first'] - $commandeData[$sessionId]['first'];
                $result[$sessionId]['cat_a'] = $billet['cat_a'] - $commandeData[$sessionId]['cat_a'];
                $result[$sessionId]['cat_b'] = $billet['cat_b'] - $commandeData[$sessionId]['cat_b'];
                $result[$sessionId]['cat_c'] = $billet['cat_c'] - $commandeData[$sessionId]['cat_c'];
                $result[$sessionId]['cat_d'] = $billet['cat_d'] - $commandeData[$sessionId]['cat_d'];
                $result[$sessionId]['total'] = $billet['total'] - $commandeData[$sessionId]['total'];
                $result[$sessionId]['data'] = $billet['data'];
            } else {
                $result[$sessionId] = $billet;
            }
        }

        return $result;
    }

}
