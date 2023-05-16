<?php

namespace App\Controller\Admin;

use App\Entity\Billet;
use App\Filter\RelatedEntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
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

class BilletCrudController extends AbstractCrudController
{
    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(RelatedEntityFilter::new('acheteur', 'Acheteur'))
            ->add(RelatedEntityFilter::new('session', 'Date')->setRelatedProperty('date'))
            ->add(EntityFilter::new('cour', 'Stade'))
            ->add(EntityFilter::new('category', 'Catégorie'));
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

    public function configureFields(string $pageName): iterable
    {
        if ($pageName === Crud::PAGE_INDEX) {
            yield AssociationField::new('acheteur');
            yield DateField::new('session.date', 'Date')->setFormat('dd/MM/Y');
            yield TextField::new('cour.nom', 'Stade');
            yield TextField::new('session.design.name', 'Sport');
            yield TextField::new('session.codeSession', 'Code');
            yield TextField::new('session.description', 'Match');
            yield TextField::new('category.nom', 'Catégorie');
            yield NumberField::new('nbr', 'Quantité');
            yield TextField::new('tribune.nom', 'Tribune');
            yield TextField::new('escalier');
            yield TextField::new('rang');
            yield TextField::new('place');
            yield NumberField::new('tarif');
        } else {
            yield AssociationField::new('acheteur');
            yield AssociationField::new('serieBillet');
            yield BooleanField::new('papier', 'Billets papiers');
            yield AssociationField::new('session', 'Match');
            yield AssociationField::new('cour', 'Stade');
            yield AssociationField::new('tribune');
            yield AssociationField::new('category');
            yield NumberField::new('nbr', 'Quantité');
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
