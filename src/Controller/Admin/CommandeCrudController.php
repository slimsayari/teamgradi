<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Attribution;
use App\Entity\Billet;
use App\Entity\Category;
use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\Cour;
use App\Entity\Events;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Entity\Spectateur;
use App\Entity\Tribune;
use App\Filter\Commande\StatutFilter;
use App\Filter\Event\EventFilteredEntityFilter;
use App\Filter\SerieBillet\Session\SessionDateFilter;
use App\Filter\SerieBillet\Session\SportFilter;
use App\Form\CommandeEditFormType;
use App\Form\CommandeFormType;
use App\Form\SerieBilletFormType;
use App\Repository\SerieBilletRepository;
use App\Services\CommandeService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\EA;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterCrudActionEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeCrudActionEvent;
use EasyCorp\Bundle\EasyAdminBundle\Exception\ForbiddenActionException;
use EasyCorp\Bundle\EasyAdminBundle\Factory\EntityFactory;
use EasyCorp\Bundle\EasyAdminBundle\Factory\FilterFactory;
use EasyCorp\Bundle\EasyAdminBundle\Factory\PaginatorFactory;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use EasyCorp\Bundle\EasyAdminBundle\Security\Permission;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommandeCrudController extends AbstractCrudController
{
    private $adminUrlGenerator;
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager, AdminUrlGenerator $adminUrlGenerator)
    {
        $this->entityManager = $entityManager;
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    /**
     * @Route("/commande/create-from-client", name="commande_create_from_client")
     */
    public function createCommande(Request $request): Response
    {
        $commande = new Commande();
        $clientId = $request->get('client');
        $client = $this->entityManager->getRepository(Client::class)->find($clientId);
        $commande->setClient($client);
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        $event = $this->entityManager->getRepository(Events::class)->find($eventId);
        $commande->setEvent($event);

        // Créer le formulaire
        $form = $this->createForm(CommandeFormType::class, $commande);

        // Traiter la requête
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Le formulaire est soumis et valide, enregistrer l'instance SerieBillet
            $this->entityManager->persist($commande);

            if(count($commande->getSpectateurs()) < $commande->getNbr()) {
                $nbr = $commande->getNbr() - count($commande->getSpectateurs());
                for ($i=0; $i < $nbr; $i++) {
                    $spectateur = new Spectateur();
                    $spectateur->setCommande($commande)
                        ->setNom(' ')
                        ->setIsActive(true)
                        ->setDate(new \DateTime());
                    $this->entityManager->persist($spectateur);

                    $attribution = new Attribution();
                    $attribution->setCommande($commande);
                    $attribution->setSpectateur($spectateur);
                    $this->entityManager->persist($attribution);
                }
            }
            
            $this->entityManager->flush();
        }

        $url = $this->adminUrlGenerator
            ->setController(ClientCrudController::class)
            ->setAction('edit')
            ->setEntityId($clientId)
            ->generateUrl();
        return $this->redirect($url);
    }

    #[Route(path: '/admin/edit-command/{id}/valider-spectateur', name: 'valider_spectateur_commande', options: ['expose' => true])]
    public function validerSpectateur(Commande $commande, Request $request, CommandeService $service): Response
    {
        $service->updateSpectateurs((array)$request->request->get('valeurs', []), (array)$request->request->get('ids', []), $commande);
        return new JsonResponse(['success' => true]);
    }

    #[Route(path: '/admin/desactiver-command/{id}', name: 'desactiver_commande', options: ['expose' => true])]
    public function desactiverCommande(Commande $commande): Response
    {
        $commande->setStatut(Commande::COMMANDE_STATUS_DESACTIVER);
        $this->getDoctrine()->getManager()->flush();
        return new JsonResponse(['success' => true]);
    }

    #[Route(path: '/admin/activer-command/{id}', name: 'activer_commande', options: ['expose' => true])]
    public function activerCommande(Commande $commande): Response
    {
        $commande->setStatut(Commande::COMMANDE_STATUS_NOT_DEFINED);
        $this->getDoctrine()->getManager()->flush();
        return new JsonResponse(['success' => true]);
    }

    #[Route(path: '/admin/send-pdf-email/{id}', name: 'send_pdf_email_commande', options: ['expose' => true])]
    public function sendEmailPdfCommande(Commande $commande, Request $request, CommandeService $service): Response
    {
        $destinataire = $request->request->get('destinataire');
        $enCopie = $request->request->get('en_copie');
        $langue = $request->request->get('langue');
        $texteSupp = $request->request->get('texte_supp');
        $service->sendEmailPdf($commande, $destinataire, $langue, $enCopie, $texteSupp);
        return new JsonResponse(['success' => true]);
    }

    public function editCommande(Request $request): Response
    {
        /** @var Commande $commande */
        $commande = $this->getDoctrine()->getRepository(Commande::class)->find($request->query->get('entityId'));
        $form = $this->createForm(CommandeEditFormType::class, $commande);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Save the form data to the database
            $entityManager = $this->getDoctrine()->getManager();
            $request = $this->get('request_stack')->getCurrentRequest();
            $eventId = $request->cookies->get('current_event_id');
            $event = $entityManager->getRepository(Events::class)->find($eventId);
            $commande->setEvent($event);
            $entityManager->persist($commande);

            if ($commande->getAttributions()->count() == 0) {
                for ($i = 0; $i < $commande->getNbr(); $i++) {
                    $spectateur = new Spectateur();
                    $spectateur->setCommande($commande)
                        ->setNom(' ')
                        ->setIsActive(true)
                        ->setDate(new \DateTime());
                    $entityManager->persist($spectateur);

                    $attribution = new Attribution();
                    $attribution->setCommande($commande);
                    $attribution->setSpectateur($spectateur);
                    $entityManager->persist($attribution);
                }
            }
            $entityManager->flush();
        }

        return $this->render('admin/Commande/edit_commande.html.twig', [
            'commande' => $commande,
            'edit_form' => $form->createView(),
        ]);
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        // get the 'event_id' from cookies
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        if ($eventId) {
            $qb->innerJoin('entity.session', 's')
                ->andWhere('s.event = :eventId')
                ->setParameter('eventId', $eventId);
        }

        return $qb;
    }

    public function index(AdminContext $context)
    {
        $request = $context->getRequest();
        $billetRepository = $this->getDoctrine()->getRepository(Billet::class);
        $commandeRepository = $this->getDoctrine()->getRepository(Commande::class);

        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $filterForm = $this->createFilterForm();
        $filterForm->handleRequest($request);

        $filters = [];

        if ($filterForm->isSubmitted() && $filterForm->isValid()) {
            $filters = $filterForm->getData();
            $filters['event'] = $eventId;
            $filters['statutBillet'] = 'Activer';
            $billets = $billetRepository->findFiltered($filters);
            $commandes = $commandeRepository->findFiltered($filters);
        } else {
            $filters['event'] = $eventId;
            $filters['statutBillet'] = 'Activer';
            $billets = $billetRepository->findFiltered($filters);
            $commandes = $commandeRepository->findFiltered($filters);
        }

        $sommeTotal = 0;
        $nbBilletCommanderBySession = [];
        $nbBilletBySession = [];
        $billetsManquant = 0;
        $commandesManquant = 0;

        /** @var Billet $billet */
        foreach ($billets as $billet) {
            if (array_key_exists($billet->getSession()->getCodeSession(), $nbBilletBySession))
                $nbBilletBySession[$billet->getSession()->getCodeSession()]++;
            else
                $nbBilletBySession[$billet->getSession()->getCodeSession()] = 1;
        }

        /** @var Commande $commande */
        foreach ($commandes as $commande) {
            $sommeTotal += $commande->getTotal();
            if (array_key_exists($commande->getSession()->getCodeSession(), $nbBilletCommanderBySession))
                $nbBilletCommanderBySession[$commande->getSession()->getCodeSession()] += $commande->getNbr();
            else
                $nbBilletCommanderBySession[$commande->getSession()->getCodeSession()] = $commande->getNbr();
        }

        foreach ($nbBilletCommanderBySession as $key => $value) {
            if(!array_key_exists($key, $nbBilletBySession) || $value > $nbBilletBySession[$key]) {
                $nbBilletBySession[$key] = (!array_key_exists($key, $nbBilletBySession)) ? 0 : $nbBilletBySession[$key];
                $billetsManquant += $nbBilletBySession[$key] - $value;
                $commandesManquant ++;
            }
        }

        return $this->render('admin/Commande/index.html.twig', [
            'filterForm' => $filterForm->createView(),
            'filters' => $filters,
            'commandes' => $commandes,
            'sommeTotal' => $sommeTotal,
            'billetsManquant' => $billetsManquant,
            'commandeManquant' => $commandesManquant
        ]);
    }

    private function createFilterForm(): FormInterface
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $form = $this->createFormBuilder(null, ['csrf_protection' => false])
            ->setMethod('GET')
            ->add('noteCommande', TextType::class, [
                'required' => false
            ])
            ->add('Match', EntityType::class, [
                'class' => Session::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.codeSession', 'ASC');
                },
                'choice_label' => 'codeSession',
                'required' => false,
            ])
            ->add('Cour', EntityType::class, [
                'class' => Cour::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'required' => false,
            ])
            ->add('Tribune', EntityType::class, [
                'class' => Tribune::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'required' => false,
            ])
            ->add('Categorie', EntityType::class, [
                'class' => Category::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'required' => false,
            ])
            /*->add('Places', ChoiceType::class, [
                'choices' => [
                    'Pair' => 'Pair',
                    'Impair' => 'Impair'
                ],
                'required' => false,
            ])*/
            ->add('Statut', ChoiceType::class, [
                'choices' => [
                    'Saisie' => Commande::COMMANDE_STATUS_SAISIE,
                    'Attribué' => Commande::COMMANDE_STATUS_ATTRIBUER,
                    'Edité' => Commande::COMMANDE_STATUS_EDITER,
                    'Livré' => Commande::COMMANDE_STATUS_LIVRER
                ],
                'required' => false,
            ])
            ->add('Client', EntityType::class, [
                'class' => Client::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'required' => false,
            ])
            ->add('filter', SubmitType::class, ['label' => 'Filtrer'])
            ->getForm();

        return $form;
    }

    public function configureFilters(Filters $filters): Filters
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        return $filters
            ->add(EventFilteredEntityFilter::new('client', Client::class, $eventId, 'Client'))
            ->add(SessionDateFilter::new('sessionDateFilter', 'Date'))
            ->add(SportFilter::new('sportFilter', $eventId, 'Sport'))
            ->add(EventFilteredEntityFilter::new('cour', Cour::class, $eventId, 'Stade'))
            ->add(EventFilteredEntityFilter::new('category', Category::class, $eventId, 'Catégorie'))
            ->add(EventFilteredEntityFilter::new('session', Session::class, $eventId, 'Code liste'))
            ->add(StatutFilter::new('statut', 'Statut'));
    }

    public function configureActions(Actions $actions): Actions
    {
        $editCommande = Action::new('editCommande', '')
            ->linkToCrudAction('editCommande')->addCssClass('action-edit')
            ->setIcon('fa fa-pencil');

        return $actions
            ->add(Crud::PAGE_INDEX, $editCommande)
            ->remove(Crud::PAGE_INDEX, Action::EDIT);
    }

    public static function getEntityFqcn(): string
    {
        return Commande::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setDefaultSort(['session.codeSession' => 'DESC'])
            ->setPaginatorPageSize(10000); // Set default page size here
    }

    public function configureFields(string $pageName): iterable
    {
        if ($pageName === Crud::PAGE_INDEX) {
            yield AssociationField::new('client');
            yield DateField::new('session.date', 'Date')->setFormat('dd/MM/Y');
            yield TextField::new('cour.nom', 'Stade');
            yield TextField::new('session.design.name', 'Sport');
            yield TextField::new('session.codeSession', 'Code');
            yield TextField::new('session.description', 'Match');
            yield TextField::new('category.nom', 'Catégorie');
            yield NumberField::new('nbr', 'Quantité');
            yield TextField::new('groupement', 'Groupement');
            yield NumberField::new('prix_unitaire');
            yield TextField::new('noms', 'Noms');
            yield TextField::new('statut', 'Statut');
            yield TextField::new('stock', 'Stock');
            yield TextField::new('note', 'Note CMD')->setTemplatePath('admin/Acheteur/fields/note.html.twig');
        } else {
            yield AssociationField::new('client');
            yield AssociationField::new('cour', 'Stade');
            yield AssociationField::new('session', 'Match');
            yield AssociationField::new('category');
            yield NumberField::new('nbr', 'Quantité');
            yield TextField::new('groupement', 'Groupement');
            yield NumberField::new('prix_unitaire', 'Prix unitaire');
            yield BooleanField::new('option_commande', 'Billets papiers');
        }
    }
}
