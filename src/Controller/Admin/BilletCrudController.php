<?php

namespace App\Controller\Admin;

use App\Entity\Billet;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BilletCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Billet::class;
    }


    public function configureFields(string $pageName): iterable
    {
        yield DateField::new('date')->setColumns('col-md-12');
        yield AssociationField::new('stade')->setColumns('col-md-6');
        yield AssociationField::new('category', "Catégorie")->setColumns('col-md-6');;

        yield TextField::new('tribune')->setColumns('col-md-3');
        yield TextField::new('escalier')->setColumns('col-md-3');
        yield TextField::new('rang')->setColumns('col-md-3');
        yield TextField::new('siege', 'Numéro de siège')->setColumns('col-md-3');
    }
}
