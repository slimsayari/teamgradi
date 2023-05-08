<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CountryField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
class AcheteurCrudController extends AbstractCrudController
{

 
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setDefaultSort(['nom' => 'ASC'])

        ;
    }

    public static function getEntityFqcn(): string
    {
        return Acheteur::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addTab('Information acheteur');
        yield AssociationField::new('qualite');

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
           // yield TextField::new('dob', 'Date de naissance');
           yield DateField::new('dob', 'Date de naissance');
            yield TextField::new('addresse',);
            yield TextField::new('cp', 'Code postale :');
            yield TextField::new('ville');
            yield CountryField::new('pays');
            yield FormField::addTab('Ajouter une séries de billets');
            
            /*yield BooleanField::new('papier');
        yield AssociationField::new('cour');
        yield AssociationField::new('tribune');
        yield AssociationField::new('category');
        yield TextField::new('escalier');
        yield TextField::new('rang' );
        yield TextField::new('place' );
        yield TextareaField::new('note' );
        yield TextField::new('commision' );
        yield DateField::new('dateAchat' );*/

            yield FormField::addTab('Séries de billets');
            yield FormField::addTab('Téléchargement');
            yield TextField::new('download2322', 'Téléchargement 2322 :');
            yield TextareaField::new('downloadNote2322', 'Note :');
            yield TextField::new('diretctedBy2322', 'Géré par :');
            yield TextField::new('download2323', 'Téléchargement 2323 :');
            yield TextareaField::new('downloadNote2323', 'Note 2323 :');
            yield TextField::new('diretctedBy2323', 'Géré par 2323 :');
            

            yield FormField::addTab('Commandes IP');
            yield TextField::new('commandIp2023', 'Commande ip 2023 :');
            yield TextareaField::new('commandIpNote2023', 'Commande ip Note :');
            yield TextField::new('commandIp', 'Creation Compte ip :');
            yield TextareaField::new('commandIpNote', 'Creation Compte ip Note :');
            yield TextField::new('commandIp2015', 'Commande ip 2015 :');
            yield TextareaField::new('commandIpNote2015', 'Commande ip Note :');
            yield TextField::new('commandIp2016', 'Commande ip 2016 :');
            yield TextareaField::new('commandIpNote2016', 'Commande ip Note :');
            yield TextField::new('commandIp2017', 'Commande ip 2017 :');
            yield TextareaField::new('commandIpNote2017', 'Commande ip Note :');
            yield TextField::new('commandIp2018', 'Commande ip 2018 :');
            yield TextareaField::new('commandIpNote2018', 'Commande ip Note :');
            yield TextField::new('commandIp2019', 'Commande ip 2019 :');
            yield TextareaField::new('commandIpNote2019', 'Commande ip Note :');
            yield TextField::new('commandIp2020', 'Commande ip 2020 :');
            yield TextareaField::new('commandIpNote2020', 'Commande ip Note :');
            yield TextField::new('commandIp2021', 'Commande ip 2021 :');
            yield TextareaField::new('commandIpNote2021', 'Commande ip Note :');
            yield TextField::new('commandIp2022', 'Commande ip 2022 :');
            yield TextareaField::new('commandIpNote2022', 'Commande ip Note :');
           
        }
    }
    

}