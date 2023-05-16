<?php

namespace App\Controller\Admin;

use App\Entity\Session;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TimeField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;

class SessionCrudController extends AbstractCrudController
{

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPageTitle('index', 'Matchs')
            ->setPageTitle('new', 'Create Match')
            ->setEntityLabelInSingular('Match');
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            // ...
            ->update(Crud::PAGE_INDEX, Action::NEW, function (Action $action) {
                return $action->setIcon('fa fa-file-new')->setLabel("Add Match");
            })

            // in PHP 7.4 and newer you can use arrow functions
            // ->update(Crud::PAGE_INDEX, Action::NEW,
            //     fn (Action $action) => $action->setIcon('fa fa-file-alt')->setLabel(false))
            ;
    }

    public static function getEntityFqcn(): string
    {
        return Session::class;
    }


    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('design', 'Sport');
        yield DateField::new('date')->setFormat('dd/MM/Y');
        yield TimeField::new('heure_start')->setColumns('col-md-3');
        yield TimeField::new('heure_end')->setColumns('col-md-3');
        yield TextareaField::new('description')->setColumns('col-md-12');
        yield TextField::new('designation_session');
        yield TextField::new('code_session');
        yield TextField::new('type_session');
        yield NumberField::new('cat_a');
        yield NumberField::new('cat_b');
        yield NumberField::new('cat_c');
        yield NumberField::new('cat_d');

    }
}
