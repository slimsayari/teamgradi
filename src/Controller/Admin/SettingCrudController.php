<?php

namespace App\Controller\Admin;

use App\Entity\Setting;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

class SettingCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Setting::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(10000); // Set default page size here
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addTab('Paramêtres mail');
        yield TextField::new('expediteur', 'Mail expéditeur');
        yield TextareaField::new('mailFr', 'Mail (FR)')->setFormTypeOption('attr.class', 'editor');
        yield TextareaField::new('MailUk', 'Mail (EN)')->setFormTypeOption('attr.class', 'editor');
        yield TextareaField::new('mailDe', 'Mail (DE)')->setFormTypeOption('attr.class', 'editor');
        yield TextareaField::new('mailEs', 'Mail (ES)')->setFormTypeOption('attr.class', 'editor');
        yield TextareaField::new('mailIt', 'Mail (It)')->setFormTypeOption('attr.class', 'editor');

        yield FormField::addTab('Notes et Echanges');
        yield TextareaField::new('noteEchange', 'Rédigez ci-dessous vos notes d\'echange')->setFormTypeOption('attr.class', 'editor');

        yield FormField::addTab('Téléchargement');
        yield TextareaField::new('note', 'Rédigez ci-dessous vos notes')->setFormTypeOption('attr.class', 'editor');

        yield FormField::addTab('Notes System');
        yield TextareaField::new('noteSystem', 'Rédigez ci-dessous vos notes systme')->setFormTypeOption('attr.class', 'editor');
    }
}
