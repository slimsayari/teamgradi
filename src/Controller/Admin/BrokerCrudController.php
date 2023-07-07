<?php

namespace App\Controller\Admin;

use App\Entity\Billet;
use App\Entity\Broker;
use App\Entity\Commande;
use App\Form\BrokerType;
use App\Form\CommandeEditFormType;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BrokerCrudController extends AbstractCrudController
{
    #[Route(path: '/admin/broker-update', name: 'broker_update', options: ['expose' => true])]
    public function brokerUpdate(Request $request): Response
    {
        $brokerId = $request->query->get('broker_id', null);
        if(is_null($brokerId) || $brokerId == '') {
            $broker = new Broker();
            $billet = $this->getDoctrine()->getRepository(Billet::class)->find($request->request->get('billet_id'));
            $broker->setBillet($billet);
        } else $broker = $this->getDoctrine()->getRepository(Broker::class)->find($request->request->get('broker_id'));

        $form = $this->createForm(BrokerType::class, $broker);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Save the form data to the database
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($broker);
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

        if ($eventId) {
            $qb->andWhere('entity.event = :eventId')
                ->setParameter('eventId', $eventId);
        }

        return $qb;
    }

    public static function getEntityFqcn(): string
    {
        return Broker::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(10000); // Set default page size here
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig'),
            TextField::new('prenom')->setTemplatePath('admin/field/edit_link.html.twig'),
        ];
    }
}
