<?php

namespace App\Filter\Commande;

use App\Form\StatutFilterType;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Filter\FilterInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FilterDataDto;
use EasyCorp\Bundle\EasyAdminBundle\Filter\FilterTrait;
class StatutFilter implements FilterInterface
{
    use FilterTrait;

    public static function new(string $propertyName, $label = null): self
    {
        return (new self())
            ->setFilterFqcn(__CLASS__)
            ->setProperty($propertyName)
            ->setLabel($label)
            ->setFormType(StatutFilterType::class);
    }

    public function apply(QueryBuilder $queryBuilder, FilterDataDto $filterDataDto, ?FieldDto $fieldDto, EntityDto $entityDto): void
    {
        if (null === $filterDataDto->getValue()) {
            return;
        }

        $queryBuilder
            ->andWhere(sprintf('%s.%s = :%s', $filterDataDto->getEntityAlias(), $filterDataDto->getProperty(), $filterDataDto->getProperty()))
            ->setParameter($filterDataDto->getProperty(), $filterDataDto->getValue());
    }
}