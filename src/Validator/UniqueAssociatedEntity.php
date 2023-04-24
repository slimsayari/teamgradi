<?php


namespace App\Validator;
use App\Validator\Constraints\UniqueAssociatedEntityValidator;
use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class UniqueAssociatedEntity extends Constraint
{
    public $entityClass;
    public $fieldMapping;
    public $message = 'This value is already associated with another entity.';

    public function getTargets()
    {
        return self::PROPERTY_CONSTRAINT;
    }

    public function validatedBy()
    {
        return UniqueAssociatedEntityValidator::class;
    }
}