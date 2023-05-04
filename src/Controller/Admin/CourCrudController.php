<?php

namespace App\Controller\Admin;

use App\Entity\Cour;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class CourCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Cour::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom'),
        ];
    }
}
