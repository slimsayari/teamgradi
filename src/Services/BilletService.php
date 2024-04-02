<?php

namespace App\Services;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Repository\CommandeRepository;
use App\Repository\SerieBilletRepository;

class BilletService
{
    private $serieBilletRepository;
    private $commandeRepository;
    private $categoryRepository;

    public function __construct(SerieBilletRepository $serieBilletRepository, CommandeRepository $commandeRepository, CategoryRepository $categoryRepository)
    {
        $this->serieBilletRepository = $serieBilletRepository;
        $this->commandeRepository = $commandeRepository;
        $this->categoryRepository = $categoryRepository;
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

    public function getProcessedData(string $type = 'serieBillet', ?array $data = [], int $eventId = 1): array
    {
        $data = $this->getData($type, $data);

        $processedData = [];
        foreach ($data as $row) {
            $sessionId = $row['codeSession'];
            $sessionDate = intval($row['date']->getTimestamp());
            $categorie = $this->slugify($row['categorie']);
            if (!isset($processedData[$sessionDate]) || (isset($processedData[$sessionDate]) && !isset($processedData[$sessionDate][$sessionId]))) {
                /** @var Category $category */
                foreach ($this->getCategories($eventId) as $key => $category) {
                    $processedData[$sessionDate][$sessionId][$key] = 0;
                }
                $processedData[$sessionDate][$sessionId]['total'] = 0;
            }
            $processedData[$sessionDate][$sessionId][$categorie] += $row['nbr'];
            $processedData[$sessionDate][$sessionId]['total'] += $row['nbr'];
            $processedData[$sessionDate][$sessionId]['data'] = $row;
        }

        ksort($processedData);

        foreach($processedData as $date => $element) {
            uksort($element, function($a, $b) {
                $numA = $this->extractNumber($a);
                $numB = $this->extractNumber($b);
                return $numA <=> $numB;
            });

            $processedData[$date] = $element;
        }


        $result = [];

        foreach($processedData as $date => $element) {
            $result = array_merge($result, $element);
        }

        return $result;
    }

    public function getSolde(array $serieBilletData, array $commandeData, int $eventId): array
    {
        $result = [];
        foreach ($serieBilletData as $sessionId => $billet) {
            if (array_key_exists($sessionId, $commandeData))
            {
                /** @var Category $category */
                foreach ($this->getCategories($eventId) as $key => $category) {
                    $result[$sessionId][$key] = $billet[$key] - $commandeData[$sessionId][$key];
                }
                $result[$sessionId]['total'] = $billet['total'] - $commandeData[$sessionId]['total'];
                $result[$sessionId]['data'] = $billet['data'];
            } else {
                $result[$sessionId] = $billet;
            }
        }

        return $result;
    }

    public function getCategories($eventId): array
    {
        $categories = [];
        foreach ($this->categoryRepository->findBy(['event' => $eventId]) as $category) {
            $categories[$this->slugify($category->getNom())] = $category->getNom();
        }
        return $categories;
    }

    public function slugify($text, string $divider = '_')
    {
        // replace non letter or digits by divider
        $text = preg_replace('~[^\pL\d]+~u', $divider, $text);

        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        // trim
        $text = trim($text, $divider);

        // remove duplicate divider
        $text = preg_replace('~-+~', $divider, $text);

        // lowercase
        $text = strtolower($text);

        if (empty($text)) {
            return 'n-a';
        }

        return $text;
    }

    public function extractNumber($string) {
        preg_match('/\d+/', $string, $matches);
        return (isset($matches[0])) ? (int) $matches[0] : 0;
    }

}
