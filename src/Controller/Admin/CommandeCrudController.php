<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Attribution;
use App\Entity\Category;
use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\Cour;
use App\Entity\Events;
use App\Entity\Session;
use App\Entity\Spectateur;
use App\Filter\Event\EventFilteredEntityFilter;
use App\Filter\SerieBillet\Session\SessionDateFilter;
use App\Filter\SerieBillet\Session\SportFilter;
use App\Form\CommandeEditFormType;
use App\Services\CommandeService;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommandeCrudController extends AbstractCrudController
{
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
            $qb->andWhere('entity.statut != :statut')
                ->setParameter('statut', Commande::COMMANDE_STATUS_DESACTIVER);
        }

        return $qb;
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
            ->add(EventFilteredEntityFilter::new('session', Session::class, $eventId, 'Code liste'));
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
