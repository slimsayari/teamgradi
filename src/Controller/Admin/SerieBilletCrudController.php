<?php

namespace App\Controller\Admin;

use App\Entity\SerieBillet;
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

class SerieBilletCrudController extends AbstractCrudController
{

    
    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
           // could add aleatoir by custom fn from entity by tribune to seriebillet Aléatoire should be in db
           if($entityInstance->getTribune()->getNom() === "Aléatoire")
           {
            // placed to service for custom specifiq random conditions
            $randomEscalier = random_int(1, 10);
            $randomRang = random_int(1, 10);
            $randomPlace = random_int(1, 10);

            $entityInstance->setEscalier($randomEscalier);
            $entityInstance->setRang($randomRang);
            $entityInstance->setPlace($randomPlace);
           }
        
            parent::persistEntity($entityManager, $entityInstance);
        
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add(EntityFilter::new('tribune')) ;
    }

    public static function getEntityFqcn(): string
    {
        return SerieBillet::class;
    }

    public function createEntity(string $entityFqcn)
    {   
        $dateImmutable = new \DateTime('@'.strtotime('now'));
        $serie = new SerieBillet();
        $serie->setDateAchat($dateImmutable);
        return $serie;
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('acheteur');

        yield BooleanField::new('papier');
        yield AssociationField::new('session','Match');

        yield AssociationField::new('cour');
        yield AssociationField::new('tribune');
        yield AssociationField::new('category');
        yield TextField::new('escalier');
        yield TextField::new('rang' );
        yield TextField::new('place' );
        yield TextareaField::new('note' );
        yield NumberField::new('commision' );
        yield DateField::new('dateAchat' );
    }
}
