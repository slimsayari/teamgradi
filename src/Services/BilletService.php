<?php

namespace App\Services;

use App\Repository\SerieBilletRepository;

class BilletService
{
    private $serieBilletRepository;

    public function __construct(SerieBilletRepository $serieBilletRepository)
    {
        $this->serieBilletRepository = $serieBilletRepository;
    }

    public function getProcessedData(?array $data = [])
    {
        $data = $this->serieBilletRepository->getSerieBilletsWithExtraInfo($data);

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

}
