<?php

namespace App\Controller\Admin;

use App\Entity\Gestionnaire;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class GestionnaireCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Gestionnaire::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(10000); // Set default page size here
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig'),
            TextField::new('prenom')->setTemplatePath('admin/field/edit_link.html.twig'),
        ];
    }
}
