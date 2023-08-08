<?php 

namespace App\Twig;

use App\Entity\Billet;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Doctrine\ORM\EntityManagerInterface;

class AppExtension extends AbstractExtension
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    public function getFunctions()
    {
        return [
            new TwigFunction('stock', [$this, 'calculateBillet']),
        ];
    }

    public function calculateBillet(int $category, int $session, int $cour)
    {
       $billets = $this->entityManager->getRepository(Billet::class)->findByBilletField($category,$session,$cour);
       $dispo = 0;
       /** @var Billet $billet */
        foreach ($billets as $billet) {
           if(is_null($billet->getAttribution())) $dispo++;
       }
        return [
            'dispo' => $dispo,
            'total' => count($billets)
        ];
    }
}