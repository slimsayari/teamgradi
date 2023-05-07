<?php

namespace App\Controller\Admin;

use App\Entity\SerieBillet;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SerieBilletCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return SerieBillet::class;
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
        yield TextField::new('commision' );
        yield DateField::new('dateAchat' );
    }
}
