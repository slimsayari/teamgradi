<?php

namespace App\Controller\Admin;

use App\Entity\TypePrepaye;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class TypePrepayeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return TypePrepaye::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig'),
        ];
    }
}
