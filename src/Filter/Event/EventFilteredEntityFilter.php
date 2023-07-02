<?php

namespace App\Filter\Event;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\EntityRepository;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Filter\FilterInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FilterDataDto;
use EasyCorp\Bundle\EasyAdminBundle\Filter\FilterTrait;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class EventFilteredEntityFilter implements FilterInterface
{
    use FilterTrait;

    public static function new(string $propertyName, string $entityClass, int $eventId, ?string $label = null): FilterInterface
    {
        $filter = (new self())
            ->setProperty($propertyName)
            ->setLabel($label)
            ->setFormType(EntityType::class)
            ->setFormTypeOption('class', $entityClass)
            ->setFormTypeOption('query_builder', function (EntityRepository $er) use($eventId) {
                return $er->createQueryBuilder('a')
                    ->where('a.event = :currentEventId')
                    ->setParameter('currentEventId', $eventId);
            });

        return $filter;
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
