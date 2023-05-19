<?php

namespace App\Controller\Admin;

use App\Entity\Client;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ClientCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Client::class;
    }

    public function configureFields(string $pageName): iterable
    {

            yield TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig');
            yield TextField::new('prenom')->setTemplatePath('admin/field/edit_link.html.twig');
            yield TextField::new('tel');
            yield TextField::new('mail');
            yield AssociationField::new('statut');
            yield AssociationField::new('couleur');
            yield AssociationField::new('langue');
            yield BooleanField::new('paye');
            yield AssociationField::new('modePaiement');
            yield TextEditorField::new('note');

    }
}
