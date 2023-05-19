<?php

namespace App\Controller\Admin;

use App\Entity\Tribune;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Doctrine\ORM\EntityManagerInterface;

class TribuneCrudController extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return Tribune::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('nom')->setTemplatePath('admin/field/edit_link.html.twig');
    }
    
}
