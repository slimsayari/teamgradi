<?php

namespace App\Controller\Admin;

use App\Entity\Qualite;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class QualiteCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Qualite::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig'),
        ];
    }
}
