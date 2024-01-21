<?php

namespace App\Filter\Client;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Filter\FilterInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FilterDataDto;
use EasyCorp\Bundle\EasyAdminBundle\Filter\FilterTrait;
class ReferenceFilter implements FilterInterface
{
    use FilterTrait;

    public static function new(string $propertyName, $label = null): self
    {
        return (new self())
            ->setFilterFqcn(__CLASS__)
            ->setProperty($propertyName)
            ->setLabel($label)
            ->setFormType(TextType::class);
    }

    public function apply(QueryBuilder $queryBuilder, FilterDataDto $filterDataDto, ?FieldDto $fieldDto, EntityDto $entityDto): void
    {
        if (null === $filterDataDto->getValue()) {
            return;
        }

        $queryBuilder->innerJoin(sprintf('%s.commandes', $filterDataDto->getEntityAlias()), 'commande');
        $queryBuilder
            ->andWhere("commande.noteCommande LIKE '%".$filterDataDto->getValue()."%' OR commande.note LIKE '%".$filterDataDto->getValue()."%' OR commande.noteSpectateur LIKE '%".$filterDataDto->getValue()."%'");
    }
}