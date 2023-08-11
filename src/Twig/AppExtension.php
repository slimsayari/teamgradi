<?php 

namespace App\Twig;

use App\Entity\Billet;
use App\Entity\Commande;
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

    public function calculateBillet(int $session)
    {
       $billets = $this->entityManager->getRepository(Billet::class)->findByBilletField($session);
       $somme = $this->entityManager->getRepository(Commande::class)->findSumByBilletField($session);
       $dispo = 0;
       /** @var Billet $billet */
        foreach ($billets as $billet) {
           if(is_null($billet->getAttribution())) $dispo++;
       }
        return [
            'dispo' => $dispo,
            'total' => is_null($somme) ? 0 : $somme
        ];
    }
}