<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CountryField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class AcheteurCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Acheteur::class;
    }


    public function configureFields(string $pageName): iterable
    {
        yield FormField::addTab('Information acheteur');
        yield TextField::new('nom');
        yield TextField::new('prenom');
        yield TextareaField::new('note');
        yield AssociationField::new('couleur');
        if ($pageName != "index") {
            yield AssociationField::new('modePaiement');
            yield AssociationField::new('paiement');
            yield TextField::new('gererPar');
            yield FormField::addTab('Identifiants');
            yield TextField::new('login');
            yield TextField::new('password');
            yield TextField::new('mail')->setColumns('col-md-3');;
            yield TextField::new('mail_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('tel')->setColumns('col-md-3');
            yield TextField::new('note_tel')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('secret')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('tel_securite')->setColumns('col-md-3');
            yield TextField::new('tel_securite_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('mail_securite')->setColumns('col-md-3');
            yield TextField::new('mail_securite_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextField::new('mail_transfert')->setColumns('col-md-3');
            yield TextField::new('mail_transfert_sec')->setColumns('col-md-3');
            yield FormField::addRow();
            yield TextareaField::new('note_login', 'Notes');
            yield FormField::addTab('Addresse');
            yield TextField::new('dob', 'Date de naissance');
            yield TextField::new('addresse',);
            yield TextField::new('cp', 'Code postale :');
            yield TextField::new('ville');
            yield CountryField::new('pays');
        }
    }

}
