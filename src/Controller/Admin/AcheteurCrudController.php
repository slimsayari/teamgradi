<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Billet;
use App\Entity\Category;
use App\Entity\Couleur;
use App\Entity\Cour;
use App\Entity\Paiement;
use App\Entity\Qualite;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Entity\User;
use App\Filter\Event\EventFilteredEntityFilter;
use App\Form\SerieBilletFormType;
use App\Repository\SerieBilletRepository;
use App\Services\FilterFactory;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterCrudActionEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeCrudActionEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Exception\ForbiddenActionException;
use EasyCorp\Bundle\EasyAdminBundle\Exception\InsufficientEntityPermissionException;
use EasyCorp\Bundle\EasyAdminBundle\Factory\EntityFactory;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CountryField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use EasyCorp\Bundle\EasyAdminBundle\Security\Permission;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\Security\Core\Exception\InvalidCsrfTokenException;

class AcheteurCrudController extends AbstractCrudController
{
    private $filterFactory;

    public function __construct(FilterFactory $filterFactory)
    {
        $this->filterFactory = $filterFactory;
    }

    public function acheteurSaisie(Request $request, SerieBilletRepository $serieBilletRepository): Response
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $form = $this->createFormBuilder()
            ->add('Match', EntityType::class, [
                'class' => Session::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.codeSession', 'ASC');
                },
                'choice_label' => 'codeSession',
                'required' => false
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
                'required' => false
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
            ->add('Qualite', EntityType::class, [
                'class' => Qualite::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'required' => false
            ])
            ->add('Acheteur', EntityType::class, [
                'class' => Acheteur::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'required' => false
            ])
            ->add('Paiement', EntityType::class, [
                'class' => Paiement::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'required' => false
            ])
            ->add('User', EntityType::class, [
                'class' => User::class,
                'required' => false
            ])
            ->add('statutBillet', ChoiceType::class, [
                'choices' => [
                    'Activer' => 'Activer',
                    'Desactiver' => 'Desactiver'
                ],
                'required' => false
            ])
            ->add('submit', SubmitType::class, ['label' => 'Filtrer'])
            ->getForm();

        $form->handleRequest($request);

        $data = [
            'event' => $eventId
        ];

        if ($form->isSubmitted() && $form->isValid()) {
            $data = array_merge($form->getData(), $data);

        }

        $series = $serieBilletRepository->findFiltered($data);

        return $this->render('admin/Acheteur/saisie.html.twig', [
            'filterForm' => $form->createView(),
            'series' => $series,
        ]);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        /** @var Acheteur $entityInstance */
        /** @var SerieBillet $serieBillet */
        foreach ($entityInstance->getSerieBillets() as $serieBillet) {
            $qty = $serieBillet->getNbr();
            $nbmax = 999 - $qty;

            if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
                if (is_null($serieBillet->getEscalier())) {
                    $randomEscalierNumber = random_int(100, $nbmax);
                    $randomEscalier = 'X-' . $randomEscalierNumber;
                    $serieBillet->setEscalier($randomEscalier);
                }
                if (is_null($serieBillet->getRang())) {
                    $randomRangNumber = random_int(100, $nbmax);
                    $randomRang = 'Y-' . $randomRangNumber;
                    $serieBillet->setRang($randomRang);
                }
                if (is_null($serieBillet->getPlace())) {
                    $randomPlaceNumber = random_int(100, $nbmax);
                    $randomPlace = 'Z-' . $randomPlaceNumber;
                    $serieBillet->setPlace($randomPlace);
                }
            } else {
                $places = explode(',', $serieBillet->getPlace());
            }

            if (is_null($serieBillet->getId()) || empty($serieBillet->getId())) {
                for ($i = 1; $i <= $qty; $i++) {
                    $billet = new Billet();
                    $billet->setSerieBillet($serieBillet)
                        ->setAcheteur($serieBillet->getAcheteur())
                        ->setActive($serieBillet->isActive())
                        ->setCategory($serieBillet->getCategory())
                        ->setCommision($serieBillet->getCommision())
                        ->setCour($serieBillet->getCour())
                        ->setDateAchat($serieBillet->getDateAchat())
                        ->setNbr(1)
                        ->setNote($serieBillet->getNote())
                        ->setPapier($serieBillet->isPapier())
                        ->setSession($serieBillet->getSession())
                        ->setTarif($serieBillet->getTarif())
                        ->setTribune($serieBillet->getTribune());
                    if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
                        $billet->setEscalier('X-' . $randomEscalierNumber)
                            ->setPlace('Y-' . $randomPlaceNumber + $i)
                            ->setRang('Z-' . $randomRangNumber);
                    } else {
                        $billet->setEscalier($serieBillet->getEscalier())
                            ->setRang($serieBillet->getRang())
                            ->setPlace($serieBillet->getPlace());
                    }
                    $entityManager->persist($billet);
                }
            }
        }
        $entityManager->persist($entityInstance);
        $entityManager->flush();
    }

    public function edit(AdminContext $context)
    {
        $event = new BeforeCrudActionEvent($context);
        $this->container->get('event_dispatcher')->dispatch($event);
        if ($event->isPropagationStopped()) {
            return $event->getResponse();
        }

        if (!$this->isGranted(Permission::EA_EXECUTE_ACTION, ['action' => Action::EDIT, 'entity' => $context->getEntity()])) {
            throw new ForbiddenActionException($context);
        }

        if (!$context->getEntity()->isAccessible()) {
            throw new InsufficientEntityPermissionException($context);
        }

        $this->container->get(EntityFactory::class)->processFields($context->getEntity(), FieldCollection::new($this->configureFields(Crud::PAGE_EDIT)));
        $context->getCrud()->setFieldAssets($this->getFieldAssets($context->getEntity()->getFields()));
        $this->container->get(EntityFactory::class)->processActions($context->getEntity(), $context->getCrud()->getActionsConfig());
        $entityInstance = $context->getEntity()->getInstance();

        if ($context->getRequest()->isXmlHttpRequest()) {
            if ('PATCH' !== $context->getRequest()->getMethod()) {
                throw new MethodNotAllowedHttpException(['PATCH']);
            }

            if (!$this->isCsrfTokenValid(BooleanField::CSRF_TOKEN_NAME, $context->getRequest()->query->get('csrfToken'))) {
                if (class_exists(InvalidCsrfTokenException::class)) {
                    throw new InvalidCsrfTokenException();
                } else {
                    return new Response('Invalid CSRF token.', 400);
                }
            }

            $fieldName = $context->getRequest()->query->get('fieldName');
            $newValue = 'true' === mb_strtolower($context->getRequest()->query->get('newValue'));

            try {
                $event = $this->ajaxEdit($context->getEntity(), $fieldName, $newValue);
            } catch (\Exception) {
                throw new BadRequestHttpException();
            }

            if ($event->isPropagationStopped()) {
                return $event->getResponse();
            }

            return new Response($newValue ? '1' : '0');
        }

        $editForm = $this->createEditForm($context->getEntity(), $context->getCrud()->getEditFormOptions(), $context);
        $editForm->handleRequest($context->getRequest());
        if ($editForm->isSubmitted() && $editForm->isValid()) {
            $this->processUploadedFiles($editForm);

            $event = new BeforeEntityUpdatedEvent($entityInstance);
            $this->container->get('event_dispatcher')->dispatch($event);
            $entityInstance = $event->getEntityInstance();

            $this->updateEntity($this->container->get('doctrine')->getManagerForClass($context->getEntity()->getFqcn()), $entityInstance);

            $this->container->get('event_dispatcher')->dispatch(new AfterEntityUpdatedEvent($entityInstance));

            return $this->getRedirectResponseAfterSave($context, Action::EDIT);
        }

        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $responseParameters = $this->configureResponseParameters(KeyValueStore::new([
            'pageName' => Crud::PAGE_EDIT,
            'templateName' => 'crud/edit',
            'edit_form' => $editForm,
            'entity' => $context->getEntity(),
            'eventId' => $eventId,
            'totalCommandes' => $context->getEntity()->getInstance()->getTotalCommandes($eventId),
            'totalSerieBillet' => $context->getEntity()->getInstance()->getTotalSerieBillet($eventId),
            'totalBillet' => $context->getEntity()->getInstance()->getTotalBillet($eventId),
        ]));

        $event = new AfterCrudActionEvent($context, $responseParameters);
        $this->container->get('event_dispatcher')->dispatch($event);
        if ($event->isPropagationStopped()) {
            return $event->getResponse();
        }

        return $responseParameters;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(10000)
            ->overrideTemplate('crud/edit', 'admin/Acheteur/edit.html.twig')
            ->setDefaultSort(['nom' => 'ASC']);
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        // get the 'event_id' from cookies
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        if ($eventId) {
            $qb->andWhere('entity.event = :eventId')
                ->setParameter('eventId', $eventId);
        }

        return $qb;
    }

    public static function getEntityFqcn(): string
    {
        return Acheteur::class;
    }

    public function configureFilters(Filters $filters): Filters
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        return $filters
            ->add(TextFilter::new('prenom', 'Prénom'))
            ->add(TextFilter::new('nom', 'Nom'))
            ->add(EventFilteredEntityFilter::new('couleur', Couleur::class, $eventId, 'Couleur'))
            ->add(EventFilteredEntityFilter::new('qualite', Qualite::class, $eventId, 'Qualité'))
            ->add(EventFilteredEntityFilter::new('paiement', Paiement::class, $eventId, 'Mode de paiement'));
    }

    public function configureFields(string $pageName): iterable
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        if ($pageName == Crud::PAGE_INDEX) {
            yield FormField::addTab('Information acheteur');
            yield TextField::new('prenom', 'Prénom')->setTemplatePath('admin/field/edit_link.html.twig');
            yield TextField::new('nom', 'Nom')->setTemplatePath('admin/field/edit_link.html.twig');
            yield AssociationField::new('qualite', 'Broker');
            yield TextField::new('colorCode', 'Code couleur')
                ->formatValue(function ($value) {
                    return sprintf('<span style="display:inline-block; width:100px; height:20px; background-color:%s;"></span>', $value);
                });
            yield TextareaField::new('note', 'Note')->setTemplatePath('admin/Acheteur/fields/note.html.twig');
        } else {
            yield FormField::addTab('Information acheteur');
            yield AssociationField::new('qualite', 'Qualité')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('broker', 'Broker')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield TextField::new('prenom', 'Prénom');
            yield TextField::new('nom', 'Nom');
            yield TextareaField::new('note', 'Note');
            yield AssociationField::new('couleur')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('modePaiement')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('paiement')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield TextField::new('noteCb', 'Note Carte Bancaire');
            yield TextField::new('gererPar');
            yield FormField::addTab('Identifiants');
            yield TextField::new('login');
            yield TextField::new('password');
            yield TextField::new('mail')->setColumns('col-md-3');;
            yield TextField::new('mail_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('tel')->setColumns('col-md-3');
            yield TextField::new('note_tel')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('secret')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('tel_securite')->setColumns('col-md-3');
            yield TextField::new('tel_securite_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('mail_securite')->setColumns('col-md-3');
            yield TextField::new('mail_securite_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('mail_transfert')->setColumns('col-md-3');
            yield TextField::new('mail_transfert_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextareaField::new('note_login', 'Notes');
            yield FormField::addTab('Addresse');
            yield DateField::new('dob', 'Date de naissance');
            yield TextField::new('addresse',);
            yield TextField::new('cp', 'Code postale :');
            yield TextField::new('ville');
            yield CountryField::new('pays');
            yield FormField::addTab('Ajouter une séries de billets');
            $serieBilletField = CollectionField::new('serieBillets')
                ->setEntryType(SerieBilletFormType::class)
                ->setFormTypeOptions([
                    'by_reference' => false, // Important pour les relations OneToMany
                ])
                ->setRequired(false)
                ->onlyOnForms();
            yield $serieBilletField;
            yield FormField::addTab('Séries de billets');
            yield FormField::addTab('Téléchargement');
            yield TextField::new('download2322', 'Téléchargement 2322 :');
            yield TextareaField::new('downloadNote2322', 'Note :');
            yield TextField::new('diretctedBy2322', 'Géré par :');
            yield TextField::new('download2323', 'Téléchargement 2323 :');
            yield TextareaField::new('downloadNote2323', 'Note 2323 :');
            yield TextField::new('diretctedBy2323', 'Géré par 2323 :');
            yield FormField::addTab('Commandes IP');
            yield TextField::new('commandIp2023', 'Commande ip 2023 :');
            yield TextareaField::new('commandIpNote2023', 'Commande ip Note :');
            yield TextField::new('commandIp', 'Creation Compte ip :');
            yield TextareaField::new('commandIpNote', 'Creation Compte ip Note :');
            yield TextField::new('commandIp2015', 'Commande ip 2015 :');
            yield TextareaField::new('commandIpNote2015', 'Commande ip Note :');
            yield TextField::new('commandIp2016', 'Commande ip 2016 :');
            yield TextareaField::new('commandIpNote2016', 'Commande ip Note :');
            yield TextField::new('commandIp2017', 'Commande ip 2017 :');
            yield TextareaField::new('commandIpNote2017', 'Commande ip Note :');
            yield TextField::new('commandIp2018', 'Commande ip 2018 :');
            yield TextareaField::new('commandIpNote2018', 'Commande ip Note :');
            yield TextField::new('commandIp2019', 'Commande ip 2019 :');
            yield TextareaField::new('commandIpNote2019', 'Commande ip Note :');
            yield TextField::new('commandIp2020', 'Commande ip 2020 :');
            yield TextareaField::new('commandIpNote2020', 'Commande ip Note :');
            yield TextField::new('commandIp2021', 'Commande ip 2021 :');
            yield TextareaField::new('commandIpNote2021', 'Commande ip Note :');
            yield TextField::new('commandIp2022', 'Commande ip 2022 :');
            yield TextareaField::new('commandIpNote2022', 'Commande ip Note :');
        }
    }
}