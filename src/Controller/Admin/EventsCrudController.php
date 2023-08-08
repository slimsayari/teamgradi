<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Billet;
use App\Entity\Broker;
use App\Entity\Category;
use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\Couleur;
use App\Entity\Cour;
use App\Entity\Etat;
use App\Entity\Events;
use App\Entity\ModePaiement;
use App\Entity\Paiement;
use App\Entity\Qualite;
use App\Entity\Region;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Entity\Spectateur;
use App\Entity\Sport;
use App\Entity\Statut;
use App\Entity\Tribune;
use App\Entity\TypePrepaye;
use App\Form\ImportType;
use App\Services\EventImportService;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\EA;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class EventsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Events::class;
    }

    public function delete(AdminContext $context)
    {
        /** @var Events $entity */
        $entityInstance = $context->getEntity()->getInstance();
        $entityManager = $this->getDoctrine()->getManager();

        $acheteurs = $entityManager->getRepository(Acheteur::class)->findByEvent($entityInstance);
        /** @var Acheteur $acheteur */
        foreach ($acheteurs as $acheteur) {
            /** @var SerieBillet $serieBillet */
            foreach ($acheteur->getSerieBillets() as $serieBillet) {
                /** @var Billet $billet */
                foreach ($serieBillet->getBillets() as $billet) {
                    $attribution = $billet->getAttribution();
                    $billet->setSerieBillet(null);
                    if(!is_null($attribution))
                        $entityManager->remove($attribution);
                    $entityManager->remove($billet);
                    $entityManager->flush();
                }
                $entityManager->remove($serieBillet);
                $serieBillet->setAcheteur(null);
                $entityManager->flush();
            }
            $acheteur->setBroker(null);
            $entityManager->flush();
            $entityManager->remove($acheteur);
        }
        $brokers = $entityManager->getRepository(Broker::class)->findByEvent($entityInstance);
        foreach ($brokers as $broker) {
            $entityManager->remove($broker);
        }
        $categories = $entityManager->getRepository(Category::class)->findByEvent($entityInstance);
        foreach ($categories as $categorie) {
            $entityManager->remove($categorie);
        }
        $clients = $entityManager->getRepository(Client::class)->findByEvent($entityInstance);
        foreach ($clients as $client) {
            $entityManager->remove($client);
        }
        $commandes = $entityManager->getRepository(Commande::class)->findByEvent($entityInstance);
        foreach ($commandes as $commande) {
            $entityManager->remove($commande);
        }
        $couleurs = $entityManager->getRepository(Couleur::class)->findByEvent($entityInstance);
        foreach ($couleurs as $couleur) {
            $entityManager->remove($couleur);
        }
        $cours = $entityManager->getRepository(Cour::class)->findByEvent($entityInstance);
        foreach ($cours as $cour) {
            $entityManager->remove($cour);
        }
        $etats = $entityManager->getRepository(Etat::class)->findByEvent($entityInstance);
        foreach ($etats as $etat) {
            $entityManager->remove($etat);
        }
        $modePaiements = $entityManager->getRepository(ModePaiement::class)->findByEvent($entityInstance);
        foreach ($modePaiements as $modePaiement) {
            $entityManager->remove($modePaiement);
        }
        $paiements = $entityManager->getRepository(Paiement::class)->findByEvent($entityInstance);
        foreach ($paiements as $paiement) {
            $entityManager->remove($paiement);
        }
        $qualites = $entityManager->getRepository(Qualite::class)->findByEvent($entityInstance);
        foreach ($qualites as $qualite) {
            $entityManager->remove($qualite);
        }
        $regions = $entityManager->getRepository(Region::class)->findByEvent($entityInstance);
        foreach ($regions as $region) {
            $entityManager->remove($region);
        }
        $sessions = $entityManager->getRepository(Session::class)->findByEvent($entityInstance);
        foreach ($sessions as $session) {
            $entityManager->remove($session);
        }
        $spectateurs = $entityManager->getRepository(Spectateur::class)->findByEvent($entityInstance);
        foreach ($spectateurs as $spectateur) {
            $entityManager->remove($spectateur);
        }
        $sports = $entityManager->getRepository(Sport::class)->findByEvent($entityInstance);
        foreach ($sports as $sport) {
            $entityManager->remove($sport);
        }
        $statuts = $entityManager->getRepository(Statut::class)->findByEvent($entityInstance);
        foreach ($statuts as $statut) {
            $entityManager->remove($statut);
        }
        $tribunes = $entityManager->getRepository(Tribune::class)->findByEvent($entityInstance);
        foreach ($tribunes as $tribune) {
            $entityManager->remove($tribune);
        }
        $typePrepayes = $entityManager->getRepository(TypePrepaye::class)->findByEvent($entityInstance);
        foreach ($typePrepayes as $typePrepaye) {
            $entityManager->remove($typePrepaye);
        }
        $entityManager->remove($entityInstance);
        $entityManager->flush();
        return $this->redirect($this->container->get(AdminUrlGenerator::class)->setAction(Action::INDEX)->unset(EA::ENTITY_ID)->generateUrl());
    }

    public function switchEvent(Request $request, Events $event): Response
    {
        // Récupérer l'ID de l'événement sélectionné
        $eventId = $event->getId();

        // Stocker l'ID de l'événement dans un cookie
        $cookie = new Cookie('current_event_id', $eventId);
        $response = new RedirectResponse($request->headers->get('referer'));
        $response->headers->setCookie($cookie);

        // Rediriger vers la page précédente ou une autre page
        return $response;
    }

    public function getEvents(): Response
    {
        $events = $this->getDoctrine()->getRepository(Events::class)->findAll();
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        return $this->render('admin/Events/get_events.html.twig', [
            'events' => $events,
            'currentEvent' => $eventId
        ]);
    }

    public function getEventBanner(): Response
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        if(!$eventId) $eventId = 1;
        $event = $this->getDoctrine()->getRepository(Events::class)->find($eventId);

        return $this->render('admin/Events/get_event_banner.html.twig', [
            'event' => $event
        ]);
    }

    public function configureActions(Actions $actions): Actions
    {
        $importAction = Action::new('import', 'Import')
            ->linkToCrudAction('import') // pointe vers la méthode import() dans ce controller
            ->addCssClass('btn btn-success')
            ->createAsGlobalAction(); // ceci rendra l'action visible pour toutes les pages du CRUD

        return $actions
            ->add(Crud::PAGE_INDEX, $importAction);
    }

    // cette méthode sera invoquée lorsque vous cliquez sur le bouton 'Import'
    public function import(Request $request, EventImportService $eventImportService): Response
    {
        $form = $this->createForm(ImportType::class);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Handle form submission, call the service to do the importing.
            $data = $form->getData();
            $eventImportService->importData($data);
        }

        return $this->render('admin/Events/import.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(10000); // Set default page size here
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name')->setTemplatePath('admin/field/edit_link.html.twig'),
            ImageField::new('imageName')
                ->setBasePath('/uploads/images/events')
                ->setUploadDir('public/uploads/images/events')
                ->setUploadedFileNamePattern(fn (UploadedFile $file): string => sprintf('upload_%d_%s.%s', random_int(1, 999), uniqid(), $file->guessExtension()))
                ->setRequired(false)
        ];
    }
}
