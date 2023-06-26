<?php

namespace App\Form;

use App\Entity\Events;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

class ImportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('sourceBuyerEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name', // suppose que votre entité Event a un champ 'name'
                'placeholder' => 'Choisissez un événement source pour les acheteurs',
                'required' => false,
            ])
            ->add('destinationBuyerEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les acheteurs',
                'required' => false,
            ])
            ->add('sourceClientEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les clients',
                'required' => false,
            ])
            ->add('destinationClientEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les clients',
                'required' => false,
            ]);
    }
}
