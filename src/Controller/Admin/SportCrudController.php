<?php

namespace App\Controller\Admin;

use App\Entity\Sport;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SportCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Sport::class;
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name')->setTemplatePath('admin/field/edit_link.html.twig'),
        ];
    }

}
