<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Billet;
use App\Entity\CategoryBillet;
use App\Entity\ModePaiement;
use App\Entity\Qualite;
use App\Entity\Session;
use App\Entity\Stade;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route(path: '/admin', name: 'admin')]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Teamgradi');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToCrud('Acheteurs', 'fa fa-users', Acheteur::class);
        yield MenuItem::linkToCrud('Billets', 'fa fa-ticket', Billet::class);

        yield MenuItem::section('Paramêtres');
        yield MenuItem::linkToCrud('Stades', 'fa fa-location', Stade::class);
        yield MenuItem::linkToCrud('Sessions', 'fa fa-calendar', Session::class);
        yield MenuItem::linkToCrud('Categorie Billet', 'fa fa-ticket', CategoryBillet::class);
        yield MenuItem::linkToCrud('Admins', 'fa fa-users', User::class);
        yield MenuItem::linkToCrud('Qualite', 'fa fa-user-secret', Qualite::class);
        yield MenuItem::linkToCrud('Mode de Paiement', 'fa fa-money-check', ModePaiement::class);
        yield MenuItem::linkToRoute('Paramêtres', 'fa fa-gear', 'admin_setting');

        // yield MenuItem::linkToCrud('The Label', 'fas fa-list', EntityClass::class);
    }
}
