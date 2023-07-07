<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Commande;
use App\Entity\Cour;
use App\Entity\Session;
use App\Repository\CategoryRepository;
use App\Repository\CourRepository;
use App\Repository\SessionRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CommandeEditFormType extends AbstractType
{
    private RequestStack $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('session', EntityType::class, [
                'class' => Session::class,
                'choice_label' => 'codeSession',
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
                'label' => 'Court',
                'class' => Cour::class,
                'choice_label' => 'nom',
                'query_builder' => function (CourRepository $er) {

                    // accéder au service request_stack et obtenir les cookies
                    $request = $this->requestStack->getCurrentRequest();
                    $cookies = $request->cookies;

                    // obtenir l'id de l'événement actuel des cookies
                    $currentEventId = $cookies->get('current_event_id');

                    return $er->createQueryBuilder('p')
                        ->join('p.event', 'e')
                        ->where('e.id = :currentEventId')
                        ->setParameter('currentEventId', $currentEventId)
                        ->orderBy('p.nom', 'ASC');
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

                    return $er->createQueryBuilder('p')
                        ->join('p.event', 'e')
                        ->where('e.id = :currentEventId')
                        ->setParameter('currentEventId', $currentEventId)
                        ->orderBy('p.nom', 'ASC');
                },
                'label' => 'Catégorie',
                'attr' => [
                    'class' => 'select2',
                ]
            ])
            ->add('nbr', null, [
                'label' => 'Nombre de place'
            ])
            ->add('groupement', null, [
                'label' => 'Groupement souhaité'
            ])
            ->add('prix_unitaire')
            ->add('note')
            ->add('option_commande')
            ->add('contactEmail', null, [
                'label' => 'Contact'
            ])
            ->add('noteCommande', null, [
                'label' => 'Note sur la commande'
            ])
            ->add('noteClient', null, [
                'label' => 'Note sur le client'
            ])
            ->add('noteSpectateur', null, [
                'label' => 'Note sur les spectateurs'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Commande::class,
        ]);
    }
}
