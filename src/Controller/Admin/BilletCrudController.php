<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Billet;
use App\Entity\Broker;
use App\Entity\Category;
use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\CommandeActions;
use App\Entity\Couleur;
use App\Entity\Cour;
use App\Entity\Events;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Entity\Tribune;
use App\Filter\Event\EventFilteredEntityFilter;
use App\Filter\SerieBillet\Session\SessionDateFilter;
use App\Filter\SerieBillet\Session\SportFilter;
use App\Form\BilletEditFormType;
use App\Form\BilletEditNoteFormType;
use App\Form\BrokerType;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\EA;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Annotation\Route;

class BilletCrudController extends AbstractCrudController
{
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

        return $this->render('admin/Billet/index.html.twig', [
            'filterForm' => $filterForm->createView(),
            'billets' => $billets,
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

    public function editBillet(Request $request, KernelInterface $kernel): Response
    {
        /** @var Billet $billet */
        $billet = $this->getDoctrine()->getRepository(Billet::class)->find($request->query->get('entityId'));
        $form = $this->createForm(BilletEditFormType::class, $billet);
        $broker = $this->getDoctrine()->getRepository(Broker::class)->findOneByBillet($billet);
        if (is_null($broker)) $broker = new Broker();
        $brokerForm = $this->createForm(BrokerType::class, $broker, [
            'action' => $this->generateUrl('broker_update'),
            'method' => 'POST',
        ]);
        $noteUpdateForm = $this->createForm(BilletEditNoteFormType::class, $billet, [
            'action' => $this->generateUrl('billet_note_update'),
            'method' => 'POST',
        ]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form['fileUpload']->getData();
            if ($file) {
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = transliterator_transliterate('Any-Latin; Latin-ASCII; [^A-Za-z0-9_] remove;', $originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $file->guessExtension();

                try {
                    $publicPath = $kernel->getProjectDir() . '/public';
                    $uploadDirectory = $publicPath . '/uploads/billets';
                    $file->move(
                        $uploadDirectory,
                        $newFilename
                    );
                    $billet->setFile($newFilename);
                    $billet->getAttribution()->getCommande()->setStatut(Commande::COMMANDE_STATUS_EDITER);
                    $billet->getAttribution()->setStatut(Commande::COMMANDE_STATUS_EDITER);

                    $action = new CommandeActions();
                    $action->setCommande($billet->getAttribution()->getCommande())
                        ->setAction('Commande Edité')
                        ->setDate(new \DateTime());
                    $this->getDoctrine()->getManager()->persist($action);

                } catch (FileException $e) {
                    dd($e->getMessage());
                }
            }

            // Save the form data to the database
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($billet);
            $entityManager->flush();
        }

        return $this->render('admin/Billet/edit_billet.html.twig', [
            'billet' => $billet,
            'broker' => $broker,
            'edit_form' => $form->createView(),
            'brokerForm' => $brokerForm->createView(),
            'billetNoteForm' => $noteUpdateForm->createView(),
        ]);
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        // placed to service for custom specifiq random conditions
        /** @var Billet $entityInstance */
        $newPlaces = explode(',', $entityInstance->getSerieBillet()->getPlace());
        $newPlace = end($newPlaces);
        $newPlace = $newPlace++;
        $entityInstance->setSession($entityInstance->getSerieBillet()->getSession());
        $entityInstance->setNbr(1);
        $entityInstance->setEscalier($entityInstance->getSerieBillet()->getEscalier());
        $entityInstance->setRang($entityInstance->getSerieBillet()->getRang());
        $entityInstance->setPlace($newPlace);
        $entityInstance->getSerieBillet()->setPlace($entityInstance->getSerieBillet()->getPlace() . ', ' . $newPlace);
        $entityInstance->getSerieBillet()->setNbr($entityInstance->getSerieBillet()->getNbr() + 1);
        $entityManager->persist($entityInstance);
        $entityManager->flush();
    }

    #[Route(path: '/admin/billet-note-update', name: 'billet_note_update', options: ['expose' => true])]
    public function billetNoteUpdate(Request $request): Response
    {
        $billet = $this->getDoctrine()->getRepository(Billet::class)->find($request->request->get('billet_id'));
        $form = $this->createForm(BilletEditNoteFormType::class, $billet);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Save the form data to the database
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($billet);
            $entityManager->flush();
        }
        return $this->redirect($request->headers->get('referer'));
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        // get the 'event_id' from cookies
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $qb->innerJoin('entity.serieBillet', 'sb')
            ->andWhere('sb.active IS NULL OR sb.active = false');

        if ($eventId) {
            $qb->innerJoin('entity.session', 's')
                ->andWhere('s.event = :eventId')
                ->setParameter('eventId', $eventId);
        }

        return $qb;
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            // remove the delete action for this CRUD controller
            ->disable('delete');
    }

    public function delete(AdminContext $context)
    {
        /** @var Billet $entityInstance */
        $entityInstance = $context->getEntity()->getInstance();
        $entityManager = $this->getDoctrine()->getManager();
        /** @var SerieBillet $serieBillet */
        $serieBillet = $entityInstance->getSerieBillet();
        $places = $serieBillet->getPlace();
        $explodePlace = explode(',', $places);
        $newPlaces = '';
        $i = 0;
        foreach ($explodePlace as $place) {
            if (trim($place) != $entityInstance->getPlace()) {
                if ($newPlaces == '') $newPlaces .= $place;
                else $newPlaces .= ', ' . trim($place);
                $i++;
            }
        }
        $serieBillet->setPlace($newPlaces);
        $serieBillet->setNbr($i);
        $entityManager->remove($entityInstance);
        $entityManager->flush();
        return $this->redirect($this->container->get(AdminUrlGenerator::class)->setAction(Action::INDEX)->unset(EA::ENTITY_ID)->generateUrl());
    }

    public function configureFilters(Filters $filters): Filters
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        return $filters
            ->add(EventFilteredEntityFilter::new('acheteur', Acheteur::class, $eventId, 'Acheteur'))
            ->add(SessionDateFilter::new('sessionDateFilter', 'Date'))
            ->add(SportFilter::new('sportFilter', $eventId, 'Sport'))
            ->add(EventFilteredEntityFilter::new('cour', Cour::class, $eventId, 'Stade'))
            ->add(EventFilteredEntityFilter::new('category', Category::class, $eventId, 'Catégorie'))
            ->add(EventFilteredEntityFilter::new('session', Session::class, $eventId, 'Code liste'));
    }

    public static function getEntityFqcn(): string
    {
        return Billet::class;
    }

    public function createEntity(string $entityFqcn)
    {
        $dateImmutable = new \DateTime('@' . strtotime('now'));
        $serie = new Billet();
        $serie->setDateAchat($dateImmutable);
        return $serie;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setDefaultSort(['session.codeSession' => 'ASC'])
            ->setPaginatorPageSize(10000); // Set default page size here
    }

    public function configureFields(string $pageName): iterable
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        if ($pageName === Crud::PAGE_INDEX) {
            yield DateField::new('session.date', 'Date')->setFormat('dd/MM/Y');
            yield TextField::new('session.codeSession', 'Code');
            yield TextField::new('session.description', 'Match')->setTemplatePath('admin/SerieBillet/fields/match.html.twig');
            yield TextField::new('category.nom', 'Catégorie');
            yield TextField::new('tribune.nom', 'Tribune');
            yield TextField::new('escalier');
            yield TextField::new('rang');
            yield TextField::new('place');
            yield AssociationField::new('acheteur');
            yield TextField::new('client');
            yield TextField::new('spectateur');
            yield TextField::new('statut');
            yield TextField::new('note', 'Note Série')->setTemplatePath('admin/Acheteur/fields/note.html.twig');
        } else {
            yield AssociationField::new('acheteur');
            yield AssociationField::new('serieBillet')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->join('a.session', 's')
                        ->where('s.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield BooleanField::new('papier', 'Billets papiers');
            yield AssociationField::new('session', 'Match')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('cour', 'Stade')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('tribune')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('category')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield TextField::new('escalier');
            yield TextField::new('rang');
            yield TextField::new('place');
            yield NumberField::new('tarif', 'Tarif');
            yield TextareaField::new('note', 'Note');
            yield NumberField::new('commision', 'Comission');
            yield DateField::new('dateAchat', "Date d'achat");
        }
    }
}
