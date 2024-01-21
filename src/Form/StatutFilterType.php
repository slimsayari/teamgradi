<?php

namespace App\Form;

use App\Entity\Commande;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\OptionsResolver\OptionsResolver;
class StatutFilterType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'choices' => [
                'Saisie' => Commande::COMMANDE_STATUS_SAISIE,
                'Attribué' => Commande::COMMANDE_STATUS_ATTRIBUER,
                'Edité' => Commande::COMMANDE_STATUS_EDITER,
                'Livré' => Commande::COMMANDE_STATUS_LIVRER
            ],
        ]);
    }

    public function getParent()
    {
        return ChoiceType::class;
    }
}