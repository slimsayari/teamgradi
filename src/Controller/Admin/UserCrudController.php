<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Validator\UniqueAssociatedEntity;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Unique;
use Symfony\Component\Validator\Exception\ValidatorException;

class UserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('nom')->setColumns('col-md-6');
        yield TextField::new('prenom')->setColumns('col-md-6');
        yield EmailField::new('email')
            ->setFormTypeOptions([
                'constraints' => [
                    new UniqueAssociatedEntity([
                        'entityClass' => User::class,
                        'fieldMapping' => ['fieldName' => 'email'],
                        'message' => 'The email address is already associated with another user.',
                    ]),
                ],
            ]);
        ;

        yield Field::new('password')
            ->setFormType(RepeatedType::class)
            ->setFormTypeOptions([
                'type' => PasswordType::class,
                'invalid_message' => 'The password fields must match.',
                'required' => true,
                'first_options'  => ['label' => 'Password'],
                'second_options' => ['label' => 'Repeat Password'],
            ])
            ->setRequired(false);
        ;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            BeforeEntityPersistedEvent::class => 'onBeforeEntityUpdated',
            // BeforeEntityUpdatedEvent::class => 'onBeforeEntityUpdated',
        ];
    }
    public function onBeforeEntityUpdated(BeforeEntityPersistedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        // Check for duplicate email on entity persist
        if ($this->hasDuplicateEmail($entity->getUser())) {
            $this->flashBag->add('error', 'Duplicate email detected.');
            return;
            // You can customize the error message or take other appropriate action
            throw new ValidatorException('Duplicate email detected.');
            // You can also display an error message or take other appropriate action
        }
    }

    private function hasDuplicateEmail(User $user): bool
    {
        // Query the database to check for duplicate email
        $duplicateUsers = $this->managerRegistry->getRepository(User::class)
            ->findBy(['email' => $user->getEmail()]);
        // If there are more than one User entities with the same email, return true

        return count($duplicateUsers) > 0;
    }

}
