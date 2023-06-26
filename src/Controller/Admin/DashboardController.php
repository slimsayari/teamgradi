<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Broker;
use App\Entity\Client;
use App\Entity\Cour;
use App\Entity\Events;
use App\Entity\Gestionnaire;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Repository\SessionRepository;
use App\Services\BilletService;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route(path: '/admin', name: 'admin')]
    public function dashboard(Request $request, BilletService $billetService): Response
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $form = $this->createFormBuilder()
            ->add('session', EntityType::class, [
                'class' => Session::class,
                'query_builder' => function (SessionRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.codeSession', 'ASC');
                },
                'choice_label' => 'codeSession',
                'required' => false
            ])
            ->add('cour', EntityType::class, [
                'class' => Cour::class,
                'choice_label' => 'nom',
                'required' => false
            ])
            ->add('categorie', ChoiceType::class, [
                'choices' => [
                    'Cat-A' => 'Cat-A',
                    'Cat-B' => 'Cat-B',
                    'Cat-C' => 'Cat-C',
                    'Cat-D' => 'Cat-D'
                ],
                'required' => false
            ])
            ->add('dateFrom', DateType::class, [
                'widget' => 'single_text',
                // this is the format the HTML5 date input expects
                'format' => 'yyyy-MM-dd',
                'required' => false
            ])
            ->add('dateTo', DateType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'required' => false
            ])
            ->add('submit', SubmitType::class, ['label' => 'Filtrer'])
            ->getForm();

        $form->handleRequest($request);

        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        $data = [];

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $data['event'] = $eventId;
            $processedDataSerieBillet = $billetService->getProcessedData('serieBillet', $data);
            $processedDataCommandes = $billetService->getProcessedData('commande', $data);
        } else {
            $data['event'] = $eventId;
            $processedDataSerieBillet = $billetService->getProcessedData('serieBillet', $data);
            $processedDataCommandes = $billetService->getProcessedData('commande', $data);
        }

        $cours = [];
        foreach ($processedDataSerieBillet as $sessions) {
            foreach ($sessions as $cour_id => $session) {
                $cours[] = $cour_id;
            }
        }
        $courSerieBilletNames = $this->getDoctrine()->getRepository(Cour::class)->findAllNames($cours);

        $cours = [];
        foreach ($processedDataCommandes as $sessions) {
            foreach ($sessions as $cour_id => $session) {
                $cours[] = $cour_id;
            }
        }
        $courCommandeNames = $this->getDoctrine()->getRepository(Cour::class)->findAllNames($cours);

        $soldes = $billetService->getSolde($processedDataSerieBillet, $processedDataCommandes);

        return $this->render('admin/dashboard.html.twig', [
            'form' => $form->createView(),
            'processedDataSerieBillet' => $processedDataSerieBillet,
            'processedDataSerieCommande' => $processedDataCommandes,
            'soldes' => $soldes,
            'courSerieBilletNames' => $courSerieBilletNames,
            'courCommandeNames' => $courCommandeNames,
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

        yield MenuItem::linkToCrud('Evénements', 'fa fa-home', Events::class);
        yield MenuItem::linkToCrud('Serie Billet', 'icone menu_1', SerieBillet::class);
        yield MenuItem::linkToCrud('Acheteurs', 'fa fa-user', Acheteur::class);
        yield MenuItem::linkToCrud('Clients', 'fa fa-user', Client::class);
        yield MenuItem::linkToCrud('Brokers', 'fa fa-user', Broker::class);
        yield MenuItem::linkToCrud('Gestionnaires', 'fa fa-user', Gestionnaire::class);
    }
}
