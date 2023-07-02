<?php

namespace App\Services;

use Doctrine\ORM\EntityRepository;
use EasyCorp\Bundle\EasyAdminBundle\Filter\EntityFilter;

class FilterFactory
{
    public function createEventFilteredEntityFilter(string $propertyName, string $event)
    {
        return EntityFilter::new($propertyName)
            ->setFormTypeOption('query_builder', function (EntityRepository $er) use ($event) {
                return $er->createQueryBuilder('u')
                    ->where('u.event = :event')
                    ->setParameter('event', $event);
            });
    }
}
