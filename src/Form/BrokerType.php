<?php

namespace App\Form;

use App\Entity\Broker;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BrokerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('prenom')
            ->add('identifiant')
            ->add('password')
            ->add('mail')
            ->add('phone')
            ->add('nomBroker')
            ->add('prenomBroker')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Broker::class,
        ]);
    }
}
