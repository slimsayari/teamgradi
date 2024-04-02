<?php

namespace App\Controller\Admin;

use App\Entity\Attribution;
use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\Couleur;
use App\Filter\Client\ReferenceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use App\Entity\ModePaiement;
use App\Entity\Spectateur;
use App\Entity\Statut;
use App\Filter\Event\EventFilteredEntityFilter;
use App\Form\CommandeFormType;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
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
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use EasyCorp\Bundle\EasyAdminBundle\Security\Permission;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\Security\Core\Exception\InvalidCsrfTokenException;

class ClientCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Client::class;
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
        $couleurRepository = $this->getDoctrine()->getRepository(Couleur::class);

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
            $commandes = $entityInstance->getCommandes();
            $entityManager = $this->getDoctrine()->getManager();
            /** @var Commande $commande */
            foreach ($commandes as $commande) {
                if(count($commande->getSpectateurs()) < $commande->getNbr()) {
                    $nbr = $commande->getNbr() - count($commande->getSpectateurs());
                    for ($i=0; $i < $nbr; $i++) {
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
            }

            $entityManager->flush();

            return $this->getRedirectResponseAfterSave($context, Action::EDIT);
        }

        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $commandeForm = $this->createForm(CommandeFormType::class, new Commande(), [
            'action' => $this->generateUrl('commande_create_from_client'),
        ]);

        $responseParameters = $this->configureResponseParameters(KeyValueStore::new([
            'pageName' => Crud::PAGE_EDIT,
            'templateName' => 'crud/edit',
            'edit_form' => $editForm,
            'commandeForm' => $commandeForm,
            'entity' => $context->getEntity(),
            'eventId' => $eventId,
            'totalCommandes' => $context->getEntity()->getInstance()->getTotalCommandes($eventId),
            'totalSerieBillet' => $context->getEntity()->getInstance()->getTotalSerieBillet($eventId),
            'totalBillet' => $context->getEntity()->getInstance()->getTotalBillet($eventId),
            'totalCommandesLivrer' => $context->getEntity()->getInstance()->getTotalCommandes($eventId, Commande::COMMANDE_STATUS_LIVRER),
            'totalSerieBilletLivrer' => $context->getEntity()->getInstance()->getTotalSerieBillet($eventId, Commande::COMMANDE_STATUS_LIVRER),
            'totalBilletLivrer' => $context->getEntity()->getInstance()->getTotalBillet($eventId, Commande::COMMANDE_STATUS_LIVRER),
            'totalCommandesAnnuler' => $context->getEntity()->getInstance()->getTotalCommandes($eventId, Commande::COMMANDE_STATUS_DESACTIVER),
            'totalSerieBilletAnnuler' => $context->getEntity()->getInstance()->getTotalSerieBillet($eventId, Commande::COMMANDE_STATUS_DESACTIVER),
            'totalBilletAnnuler' => $context->getEntity()->getInstance()->getTotalBillet($eventId, Commande::COMMANDE_STATUS_DESACTIVER),
            'couleursList' => $couleurRepository->findAll()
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
            ->overrideTemplate('crud/edit', 'admin/Client/edit.html.twig')
            ->setDefaultSort(['nom' => 'ASC']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        return $filters
            ->add(ReferenceFilter::new('noteCommande', 'Référence'))
            ->add(TextFilter::new('prenom', 'Prénom'))
            ->add(TextFilter::new('nom', 'Nom'))
            ->add(EventFilteredEntityFilter::new('couleur', Couleur::class, $eventId, 'Couleur'))
            ->add(EventFilteredEntityFilter::new('statut', Statut::class, $eventId, 'Statut'))
            ->add(EventFilteredEntityFilter::new('modePaiement', ModePaiement::class, $eventId, 'Mode de paiement'));
    }

    public function configureFields(string $pageName): iterable
    {
        if ($pageName == Crud::PAGE_INDEX) {
            yield TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig');
            yield TextField::new('prenom')->setTemplatePath('admin/field/edit_link.html.twig');
            yield AssociationField::new('statut');
            yield TextField::new('colorCode', 'Code couleur')
                ->formatValue(function ($value) {
                    return sprintf('<span style="display:inline-block; width:100px; height:20px; background-color:%s;"></span>', $value);
                });
            yield TextEditorField::new('note')->setTemplatePath('admin/Client/fields/note.html.twig');
        } else {
            yield FormField::addTab('Information client');
            yield TextField::new('prenom', 'Prénom');
            yield TextField::new('nom', 'Nom');
            yield TextField::new('mail', 'Mail');
            yield TextField::new('tel', 'Téléphone');
            yield AssociationField::new('statut')->setColumns('col-md-3');
            yield TextField::new('societe')->setColumns('col-md-3');
            yield FormField::addRow();
            yield AssociationField::new('couleur');
            yield AssociationField::new('langue');
            yield BooleanField::new('paye', 'Payé');
            yield AssociationField::new('modePaiement', 'Mode de paiement');
            yield TextEditorField::new('note');
            yield FormField::addTab('Ajouter une commandes');
            $commandeField = CollectionField::new('commandes')
                ->setEntryType(CommandeFormType::class)
                ->setFormTypeOptions([
                    'by_reference' => false, // Important pour les relations OneToMany
                ])
                ->setRequired(false)
                ->onlyOnForms();
            yield $commandeField;
            yield FormField::addTab('Commandes Saisies');
            yield FormField::addTab('Commandes livrées');
            yield FormField::addTab('Commandes désactivées');
        }
    }
}
