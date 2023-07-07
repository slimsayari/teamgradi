<?php

namespace App\Controller\Admin;

use App\Entity\Commande;
use App\Entity\Spectateur;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SpectateurCrudController extends AbstractCrudController
{
    #[Route(path: '/admin/delete-spectateur/{id}', name: 'supprimer_spectateur_commande', options: ['expose' => true])]
    public function deleteSpectateur(Spectateur $spectateur): Response
    {
        $this->getDoctrine()->getManager()->remove($spectateur);
        $this->getDoctrine()->getManager()->flush();
        return new JsonResponse(['success' => true]);
    }

    #[Route(path: '/admin/delete-historique-spectateur/{id}', name: 'supprimer_historique_spectateur_commande', options: ['expose' => true])]
    public function deleteHistoriqueSpectateur(Commande $commande): Response
    {
        /** @var Spectateur $spectateur */
        foreach ($commande->getSpectateurs() as $spectateur) {
            if(!$spectateur->isIsActive())
                $this->getDoctrine()->getManager()->remove($spectateur);
        }
        $this->getDoctrine()->getManager()->flush();
        return new JsonResponse(['success' => true]);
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
            $qb->andWhere('entity.nom IS NOT NULL AND entity.nom != :nom')->setParameter('nom', ' ');
        }

        return $qb;
    }

    public static function getEntityFqcn(): string
    {
        return Spectateur::class;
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

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(10000); // Set default page size here
    }

    public function editCommande(AdminContext $context, AdminUrlGenerator $adminUrlGenerator): Response
    {
        $spectateur = $context->getEntity()->getInstance();

        // Utilisez l'ID de l'entité Spectateur pour trouver l'entité Commande correspondante.
        // Remplacez 'getCommandeIdForSpectateur' par votre propre logique pour obtenir l'ID de l'entité Commande.
        $commandeId = $spectateur->getAttribution()->getCommande()->getId();

        $url = $adminUrlGenerator
            ->setController(CommandeCrudController::class)
            ->setAction('editCommande')
            ->setEntityId($commandeId)
            ->generateUrl();

        return $this->redirect($url);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig');
    }
}
