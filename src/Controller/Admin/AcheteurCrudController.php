<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Billet;
use App\Entity\SerieBillet;
use App\Field\HtmlBlockField;
use App\Filter\RelatedEntityFilter;
use App\Form\SerieBilletFormType;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CountryField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;

class AcheteurCrudController extends AbstractCrudController
{
    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        /** @var Acheteur $entityInstance */
        /** @var SerieBillet $serieBillet */
        foreach ($entityInstance->getSerieBillets() as $serieBillet) {
            $qty = $serieBillet->getNbr();
            $nbmax = 999 - $qty;

            if(is_null($serieBillet->getEscalier())) {
                $randomEscalierNumber = random_int(100, $nbmax);
                $randomEscalier = 'X-' . $randomEscalierNumber;
                $serieBillet->setEscalier($randomEscalier);
            }
            if(is_null($serieBillet->getRang())) {
                $randomRangNumber = random_int(100, $nbmax);
                $randomRang = 'Y-' . $randomRangNumber;
                $serieBillet->setRang($randomRang);
            }
            if(is_null($serieBillet->getPlace())) {
                $randomPlaceNumber = random_int(100, $nbmax);
                $randomPlace = 'Z-' . $randomPlaceNumber;
                $serieBillet->setPlace($randomPlace);
            }

            if(is_null($serieBillet->getId()) || empty($serieBillet->getId())) {
                for($i = 1; $i <= $qty; $i++) {
                    $billet = new Billet();
                    $billet->setSerieBillet($serieBillet)
                        ->setAcheteur($serieBillet->getAcheteur())
                        ->setActive($serieBillet->isActive())
                        ->setCategory($serieBillet->getCategory())
                        ->setCommision($serieBillet->getCommision())
                        ->setCour($serieBillet->getCour())
                        ->setDateAchat($serieBillet->getDateAchat())
                        ->setEscalier('X-' . $randomEscalierNumber+$i)
                        ->setNbr(1)
                        ->setNote($serieBillet->getNote())
                        ->setPapier($serieBillet->isPapier())
                        ->setPlace('Y-' . $randomPlaceNumber+$i)
                        ->setRang('Z-' . $randomRangNumber+$i)
                        ->setSession($serieBillet->getSession())
                        ->setTarif($serieBillet->getTarif())
                        ->setTribune($serieBillet->getTribune())
                    ;
                    $entityManager->persist($billet);
                }
            }
        }
        $entityManager->persist($entityInstance);
        $entityManager->flush();
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->overrideTemplate('crud/edit', 'admin/Acheteur/edit.html.twig')
            ->setDefaultSort(['nom' => 'ASC']);
    }

    public static function getEntityFqcn(): string
    {
        return Acheteur::class;
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(TextFilter::new('prenom', 'Prénom'))
            ->add(TextFilter::new('nom', 'Nom'))
            ->add(EntityFilter::new('couleur', 'Couleur'))
            ->add(EntityFilter::new('qualite', 'Qualité'))
            ->add(EntityFilter::new('paiement', 'Mode de paiement'))
            ;
    }

    public function configureFields(string $pageName): iterable
    {
        if ($pageName == Crud::PAGE_INDEX) {
            yield FormField::addTab('Information acheteur');
            yield TextField::new('prenom', 'Prénom');
            yield TextField::new('nom', 'Nom');
            yield AssociationField::new('qualite', 'Broker');
            yield TextField::new('colorCode', 'Code couleur')
                ->formatValue(function ($value) {
                    return sprintf('<span style="display:inline-block; width:100px; height:20px; background-color:%s;"></span>', $value);
                });
            yield TextareaField::new('note', 'Note');
        } else {
            yield FormField::addTab('Information acheteur');
            yield AssociationField::new('qualite', 'Qualité');
            yield TextField::new('prenom', 'Prénom');
            yield TextField::new('nom', 'Nom');
            yield TextareaField::new('note', 'Note');
            yield AssociationField::new('couleur');
            yield AssociationField::new('modePaiement');
            yield AssociationField::new('paiement');
            yield TextField::new('noteCb', 'Note Carte Bancaire');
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
            yield DateField::new('dob', 'Date de naissance');
            yield TextField::new('addresse',);
            yield TextField::new('cp', 'Code postale :');
            yield TextField::new('ville');
            yield CountryField::new('pays');
            yield FormField::addTab('Ajouter une séries de billets');
            $serieBilletField = CollectionField::new('serieBillets')
                ->setEntryType(SerieBilletFormType::class)
                ->setFormTypeOptions([
                    'by_reference' => false, // Important pour les relations OneToMany
                ])
                ->setRequired(false)
                ->onlyOnForms();
            yield $serieBilletField;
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