<?php

namespace App\Controller\Admin;

use App\Entity\Broker;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BrokerCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Broker::class;
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig'),
            TextField::new('prenom')->setTemplatePath('admin/field/edit_link.html.twig'),
        ];
    }
}
