<?php

namespace App\Controller\Admin;

use App\Entity\Billet;
use App\Entity\Commande;
use App\Filter\SerieBillet\Session\SessionDateFilter;
use App\Filter\SerieBillet\Session\SportFilter;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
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
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Doctrine\ORM\EntityManagerInterface;

class CommandeCrudController extends AbstractCrudController
{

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

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(EntityFilter::new('client', 'Client'))
            ->add(SessionDateFilter::new('sessionDateFilter', 'Date'))
            ->add(SportFilter::new('sportFilter', 'Sport'))
            ->add(EntityFilter::new('cour', 'Stade'))
            ->add(EntityFilter::new('category', 'Catégorie'))
            ->add(EntityFilter::new('session', 'Code liste'))
            ;
    }

    public static function getEntityFqcn(): string
    {
        return Commande::class;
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
