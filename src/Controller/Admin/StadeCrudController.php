<?php

namespace App\Controller\Admin;

use App\Entity\Stade;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class StadeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Stade::class;
    }

    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */
}
