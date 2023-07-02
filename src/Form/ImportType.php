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
            ])
            ->add('sourceBrokerEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Broker',
                'required' => false,
            ])
            ->add('destinationBrokerEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Broker',
                'required' => false,
            ])
            ->add('sourceCategoryEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Category',
                'required' => false,
            ])
            ->add('destinationCategoryEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Category',
                'required' => false,
            ])
            ->add('sourceCouleurEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Couleur',
                'required' => false,
            ])
            ->add('destinationCouleurEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Couleur',
                'required' => false,
            ])
            ->add('sourceCourEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Cour',
                'required' => false,
            ])
            ->add('destinationCourEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Cour',
                'required' => false,
            ])
            ->add('sourceModePaiementEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les ModePaiement',
                'required' => false,
            ])
            ->add('destinationModePaiementEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les ModePaiement',
                'required' => false,
            ])
            ->add('sourcePaiementEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Paiement',
                'required' => false,
            ])
            ->add('destinationPaiementEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Paiement',
                'required' => false,
            ])
            ->add('sourceQualiteEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Qualite',
                'required' => false,
            ])
            ->add('destinationQualiteEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Qualite',
                'required' => false,
            ])
            ->add('sourceRegionEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Region',
                'required' => false,
            ])
            ->add('destinationRegionEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Region',
                'required' => false,
            ])
            ->add('sourceSpectateurEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Spectateur',
                'required' => false,
            ])
            ->add('destinationSpectateurEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Spectateur',
                'required' => false,
            ])
            ->add('sourceSportEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Sport',
                'required' => false,
            ])
            ->add('destinationSportEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Sport',
                'required' => false,
            ])
            ->add('sourceStatutEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Statut',
                'required' => false,
            ])
            ->add('destinationStatutEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Statut',
                'required' => false,
            ])
            ->add('sourceTribuneEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les Tribune',
                'required' => false,
            ])
            ->add('destinationTribuneEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les Tribune',
                'required' => false,
            ])
            ->add('sourceTypePrepayeEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement source pour les TypePrepaye',
                'required' => false,
            ])
            ->add('destinationTypePrepayeEvent', EntityType::class, [
                'class' => Events::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisissez un événement de destination pour les TypePrepaye',
                'required' => false,
            ])
        ;
    }
}
