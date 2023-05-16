<?php

namespace App\Controller\Admin;

use App\Entity\Events;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class EventsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Events::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name'),
            ImageField::new('imageName')
                ->setBasePath('/uploads/images/events')
                ->setUploadDir('public/uploads/images/events')
                ->setUploadedFileNamePattern(fn (UploadedFile $file): string => sprintf('upload_%d_%s.%s', random_int(1, 999), uniqid(), $file->guessExtension()))
                ->setRequired(false)
        ];
    }
}
