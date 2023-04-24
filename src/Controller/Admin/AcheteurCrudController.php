<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\User;
use App\Form\UserType;
use Doctrine\Persistence\ManagerRegistry;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ColorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\Validator\Exception\ValidatorException;

class AcheteurCrudController extends AbstractCrudController implements  EventSubscriberInterface
{
    private $managerRegistry;
    private $flashBag;

    public function __construct(ManagerRegistry $managerRegistry, FlashBagInterface $flashBag)
    {
        $this->managerRegistry = $managerRegistry;
        $this->flashBag = $flashBag;
    }

    public static function getEntityFqcn(): string
    {
        return Acheteur::class;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            BeforeEntityPersistedEvent::class => 'onBeforeEntityUpdated',
            BeforeEntityUpdatedEvent::class => 'BeforeEntityUpdated',
        ];
    }
    public function BeforeEntityUpdated(BeforeEntityUpdatedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Acheteur && $entity->getUser()->getPassword() == null){
            dd($entity );
        }
    }
    public function onBeforeEntityUpdated(BeforeEntityPersistedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Acheteur){
            $entity->getUser()->setRoles(['ROLE_ACHETEUR']);
        }
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addTab('Details');
        //yield FormField::addPanel('User Details');

        yield AssociationField::new('qualite', 'Qualité')->setRequired(false)->setColumns('col-md-6');
        yield ColorField::new('couleur')->setColumns('col-md-6');
        yield AssociationField::new('user')->renderAsEmbeddedForm(UserCrudController::class);
        yield FormField::addTab('Addresse');
        yield AssociationField::new('addresse')->renderAsEmbeddedForm();
        yield FormField::addTab('Mode de Paiement');
        yield AssociationField::new('modePaiement', 'Mode de Paiement')->setColumns('col-md-6')->setRequired(false);;
        yield TextField::new('noteCB', 'Note CB')->setColumns('col-md-6');

    }

}
