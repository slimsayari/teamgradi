<?php 

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\SerieBillet;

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
            new TwigFunction('billet', [$this, 'calculateBillet']),
        ];
    }

    public function calculateBillet(int $category, int $session, int $cour)
    {
       $query = $this->entityManager->getRepository(SerieBillet::class)->findByBilletField($category,$session,$cour);
        return $query['total'];
    }
}