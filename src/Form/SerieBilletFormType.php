<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Cour;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Entity\Tribune;
use App\Repository\CategoryRepository;
use App\Repository\CourRepository;
use App\Repository\SessionRepository;
use App\Repository\TribuneRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SerieBilletFormType extends AbstractType
{
    private RequestStack $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('papier')
            ->add('session', EntityType::class, [
                'class' => Session::class,
                'choice_label' => 'codeSession',
                'required' => 'false',
                'query_builder' => function (SessionRepository $er) {
                    // accéder au service request_stack et obtenir les cookies
                    $request = $this->requestStack->getCurrentRequest();
                    $cookies = $request->cookies;

                    // obtenir l'id de l'événement actuel des cookies
                    $currentEventId = $cookies->get('current_event_id');

                    // construire la requête pour obtenir seulement les sessions pour l'événement actuel
                    return $er->createQueryBuilder('s')
                        ->join('s.event', 'e')
                        ->where('e.id = :currentEventId')
                        ->setParameter('currentEventId', $currentEventId)
                        ->orderBy('s.codeSession', 'ASC');
                },
                'attr' => [
                    'class' => 'select2 session',
                ]
            ])
            ->add('cour', EntityType::class, [
                'class' => Cour::class,
                'choice_label' => 'nom',
                'query_builder' => function (CourRepository $er) {
                    // accéder au service request_stack et obtenir les cookies
                    $request = $this->requestStack->getCurrentRequest();
                    $cookies = $request->cookies;

                    // obtenir l'id de l'événement actuel des cookies
                    $currentEventId = $cookies->get('current_event_id');

                    // construire la requête pour obtenir seulement les sessions pour l'événement actuel
                    return $er->createQueryBuilder('s')
                        ->join('s.event', 'e')
                        ->where('e.id = :currentEventId')
                        ->setParameter('currentEventId', $currentEventId)
                        ->orderBy('s.nom', 'ASC');
                },
                'attr' => [
                    'class' => 'select2',
                ]
            ])
            ->add('tribune', EntityType::class, [
                'class' => Tribune::class,
                'choice_label' => 'nom',
                'query_builder' => function (TribuneRepository $er) {
                    // accéder au service request_stack et obtenir les cookies
                    $request = $this->requestStack->getCurrentRequest();
                    $cookies = $request->cookies;

                    // obtenir l'id de l'événement actuel des cookies
                    $currentEventId = $cookies->get('current_event_id');

                    // construire la requête pour obtenir seulement les sessions pour l'événement actuel
                    return $er->createQueryBuilder('s')
                        ->join('s.event', 'e')
                        ->where('e.id = :currentEventId')
                        ->setParameter('currentEventId', $currentEventId)
                        ->orderBy('s.nom', 'ASC');
                },
                'attr' => [
                    'class' => 'select2',
                ]
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'nom',
                'query_builder' => function (CategoryRepository $er) {
                    // accéder au service request_stack et obtenir les cookies
                    $request = $this->requestStack->getCurrentRequest();
                    $cookies = $request->cookies;

                    // obtenir l'id de l'événement actuel des cookies
                    $currentEventId = $cookies->get('current_event_id');

                    // construire la requête pour obtenir seulement les sessions pour l'événement actuel
                    return $er->createQueryBuilder('s')
                        ->join('s.event', 'e')
                        ->where('e.id = :currentEventId')
                        ->setParameter('currentEventId', $currentEventId)
                        ->orderBy('s.nom', 'ASC');
                },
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
                'attr' => [
                    'class' => 'dateAchat'
                ]
            ])
            ->add('active', null, [
                'label' => 'Annuler la serie de billet',
                'attr' => [
                    'class' => 'is_active'
                ]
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
