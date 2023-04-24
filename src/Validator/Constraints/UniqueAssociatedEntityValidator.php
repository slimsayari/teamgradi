<?php
namespace App\Validator\Constraints;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniqueAssociatedEntityValidator extends ConstraintValidator
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function validate($value, Constraint $constraint)
    {
        $entityClass = $constraint->entityClass;
        $fieldMapping = $constraint->fieldMapping;

        $repository = $this->entityManager->getRepository($entityClass);
        $existingEntity = $repository->findOneBy([$fieldMapping['fieldName'] => $value]);

        if ($existingEntity) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}