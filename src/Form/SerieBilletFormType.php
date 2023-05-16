<?php

namespace App\Form;

use App\Entity\Cour;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Repository\CourRepository;
use App\Repository\SessionRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SerieBilletFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('papier')
            ->add('session', EntityType::class, [
                'class' => Session::class,
                'choice_label' => 'codeSession',
                'query_builder' => function (SessionRepository $er) {
                    return $er->createQueryBuilder('p')
                        ->orderBy('p.codeSession', 'ASC');
                },
                'attr' => [
                    'class' => 'select2',
                ]
            ])
            ->add('cour', EntityType::class, [
                'class' => Cour::class,
                'choice_label' => 'nom',
                'query_builder' => function (CourRepository $er) {
                    return $er->createQueryBuilder('p')
                        ->orderBy('p.nom', 'ASC');
                },
                'attr' => [
                    'class' => 'select2',
                ]
            ])
            ->add('tribune', null, [
                'attr' => [
                    'class' => 'select2',
                ]
            ])
            ->add('category', null, [
                'attr' => [
                    'class' => 'select2',
                ]
            ])
            ->add('nbr')
            ->add('escalier')
            ->add('rang')
            ->add('place')
            ->add('tarif')
            ->add('note')
            ->add('commision')
            ->add('dateAchat', DateType::class, [
                'widget' => 'single_text',
                'html5' => true,
                'format' => 'yyyy-MM-dd',
                'data' => new \DateTime(),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => SerieBillet::class,
        ]);
    }
}
