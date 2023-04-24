<?php

namespace App\Form\Setting;

use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('mail_expediteur', TextType::class, ['label'=>'Mail expéditeur'])
            ->add('mail_fr', CKEditorType::class, ['label'=>'Mail (FR)'])
            ->add('mail_en', CKEditorType::class, ['label'=>'Mail (EN)'])
            ->add('mail_de', CKEditorType::class, ['label'=>'Mail (DE)'])
            ->add('mail_es', CKEditorType::class, ['label'=>'Mail (ES)'])
            ->add('mail_it', CKEditorType::class, ['label'=>'Mail (IT)'])
            ->add('submit', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
