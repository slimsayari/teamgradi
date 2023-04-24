<?php

namespace App\Controller\Admin;

use App\Entity\Addresse;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\CountryField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class AddresseCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Addresse::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('rue')->setColumns('col-md-12');
        yield TextField::new('ville')->setColumns('col-md-4');
        yield TextField::new('cp')->setColumns('col-md-4');
        yield CountryField::new('pays')->setColumns('col-md-4');

    }
}
