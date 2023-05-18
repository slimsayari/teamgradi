<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Billet;
use App\Entity\Broker;
use App\Entity\Category;
use App\Entity\CategoryBillet;
use App\Entity\Client;
use App\Entity\Couleur;
use App\Entity\Cour;
use App\Entity\Etat;
use App\Entity\Events;
use App\Entity\Gestionnaire;
use App\Entity\Langue;
use App\Entity\ModePaiement;
use App\Entity\Paiement;
use App\Entity\Qualite;
use App\Entity\Region;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Entity\Setting;
use App\Entity\Sport;
use App\Entity\Stade;
use App\Entity\Statut;
use App\Entity\TgCategories;
use App\Entity\TgClients;
use App\Entity\TgCouleurs;
use App\Entity\TgCours;
use App\Entity\TgGestionnaires;
use App\Entity\TgModepaiement;
use App\Entity\TgPaiements;
use App\Entity\TgParam;
use App\Entity\TgQualites;
use App\Entity\TgStatut;
use App\Entity\TgTypeprepaye;
use App\Entity\Tribune;
use App\Entity\TypePrepaye;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

class DashboardController extends AbstractDashboardController
{
    #[Route(path: '/admin', name: 'admin')]
    public function dashboard(EntityManagerInterface $entityManager): Response
    {

        $billets = $entityManager->getRepository(SerieBillet::class)->getDashboard();
        $cat = $entityManager->getRepository(SerieBillet::class)->getCategory();
        $matchs = $entityManager->getRepository(SerieBillet::class)->getMatch();
        $matchsc = $entityManager->getRepository(SerieBillet::class)->getMatchCategory();
  //dd($matchsc);
          return $this->render('admin/dashboard.html.twig', [
              'billets' => $billets,
              'categories' => $cat,
              'matchs' => $matchs,
              'matchCategory' => $matchsc
          ]);
            }
    

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Teamgradi');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        yield MenuItem::linkToCrud('Serie Billet', 'icone menu_1', SerieBillet::class);
        yield MenuItem::linkToCrud('Acheteurs', 'fa fa-user', Acheteur::class);
        yield MenuItem::linkToCrud('Clients', 'fa fa-user', Client::class);
        yield MenuItem::linkToCrud('Brokers', 'fa fa-user', Broker::class);
        yield MenuItem::linkToCrud('Gestionnaires', 'fa fa-user', Gestionnaire::class);
        /*
        yield MenuItem::section('Paramêtres');

        yield MenuItem::linkToCrud('Matchs', 'fa fa-home', Session::class);
        yield MenuItem::linkToCrud('Sports', 'fa fa-home', Sport::class);
        yield MenuItem::linkToCrud('Categories', 'fa fa-home', Category::class);
        yield MenuItem::linkToCrud('Tribunes', 'fa fa-home', Tribune::class);
        yield MenuItem::linkToCrud('Couleurs', 'fa fa-home', Couleur::class);
        yield MenuItem::linkToCrud('Lieu', 'fa fa-home', Cour::class);
        yield MenuItem::linkToCrud('Etat', 'fa fa-home', Etat::class);
        yield MenuItem::linkToCrud('Mode paiement', 'fa fa-home', ModePaiement::class);
        yield MenuItem::linkToCrud('Paiement', 'fa fa-home', Paiement::class);
        yield MenuItem::linkToCrud('Param', 'fa fa-home', Setting::class);
        yield MenuItem::linkToCrud('Qualites', 'fa fa-home', Qualite::class);
        yield MenuItem::linkToCrud('Regions', 'fa fa-home', Region::class);
        yield MenuItem::linkToCrud('Statut', 'fa fa-home', Statut::class);
        yield MenuItem::linkToCrud('Langues', 'fa fa-home', Langue::class);
        yield MenuItem::linkToCrud('Type Prepeyé', 'fa fa-home', TypePrepaye::class);
        */
    }

}
