<?php

namespace App\Controller\Admin;

use App\Entity\Attribution;
use App\Entity\Billet;
use App\Entity\Category;
use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\CommandeActions;
use App\Entity\Cour;
use App\Entity\Session;
use App\Entity\Spectateur;
use App\Entity\Tribune;
use Doctrine\ORM\EntityRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use function PHPUnit\Framework\isNull;

class AttributionController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public static function getEntityFqcn(): string
    {
        return Attribution::class;
    }

    public function index(AdminContext $context)
    {
        $request = $context->getRequest();
        $billetRepository = $this->getDoctrine()->getRepository(Billet::class);
        $commandeRepository = $this->getDoctrine()->getRepository(Commande::class);

        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $filterForm = $this->createFilterForm();
        $filterForm->handleRequest($request);

        $filters = [];

        if ($filterForm->isSubmitted() && $filterForm->isValid()) {
            $filters = $filterForm->getData();
            $filters['event'] = $eventId;
            $filters['statutBillet'] = 'Activer';
            $billets = $billetRepository->findFiltered($filters);
            $commandes = $commandeRepository->findFiltered($filters);

            /*$billets = array_filter($billets, function($billet) use ($filters) {
                /** @var Billet $billet
                $nbr = intval(str_replace('Y-', '', $billet->getPlace()));
                return $filters['Places'] === 'Pair' ? $nbr % 2 === 0 : $nbr % 2 !== 0;
            });*/
        } else {
            $filters['event'] = $eventId;
            $filters['statutBillet'] = 'Activer';
            $billets = $billetRepository->findFiltered($filters);
            $commandes = $commandeRepository->findFiltered($filters);
        }

        return $this->render('admin/attribution/index.html.twig', [
            'filterForm' => $filterForm->createView(),
            'billets' => $billets,
            'filters' => $filters,
            'commandes' => $commandes,
        ]);
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPageTitle(Crud::PAGE_INDEX, 'Attribution');
    }

    private function createFilterForm(): FormInterface
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        $form = $this->createFormBuilder(null, ['csrf_protection' => false])
            ->setMethod('GET')
            ->add('Match', EntityType::class, [
                'class' => Session::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.codeSession', 'ASC');
                },
                'choice_label' => 'codeSession',
                'required' => false,
            ])
            ->add('Cour', EntityType::class, [
                'class' => Cour::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'required' => false,
            ])
            ->add('Tribune', EntityType::class, [
                'class' => Tribune::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'required' => false,
            ])
            ->add('Categorie', EntityType::class, [
                'class' => Category::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'choice_label' => 'nom',
                'required' => false,
            ])
            /*->add('Places', ChoiceType::class, [
                'choices' => [
                    'Pair' => 'Pair',
                    'Impair' => 'Impair'
                ],
                'required' => false,
            ])*/
            ->add('Statut', ChoiceType::class, [
                'choices' => [
                    'Saisie' => Commande::COMMANDE_STATUS_SAISIE,
                    'Attribué' => Commande::COMMANDE_STATUS_ATTRIBUER,
                    'Edité' => Commande::COMMANDE_STATUS_EDITER,
                    'Livré' => Commande::COMMANDE_STATUS_LIVRER
                ],
                'required' => false,
            ])
            ->add('Client', EntityType::class, [
                'class' => Client::class,
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId)
                        ->orderBy('a.nom', 'ASC');
                },
                'required' => false,
            ])
            ->add('filter', SubmitType::class, ['label' => 'Filtrer'])
            ->getForm();

        return $form;
    }

    /**
     * @Route("/attribution/attribuer", name="attribution_attribuer", methods={"POST"})
     */
    public function attribuer(Request $request)
    {
        $billetIds = $request->request->get('billets');
        $commandeId = $request->request->get('commande');

        // Find the corresponding entities
        $billets = $this->getDoctrine()->getRepository(Billet::class)->findBy(['id' => $billetIds]);
        /** @var Commande $commande */
        $commande = $this->getDoctrine()->getRepository(Commande::class)->find($commandeId);
        $commande->setStatut(Commande::COMMANDE_STATUS_ATTRIBUER);
        $em = $this->getDoctrine()->getManager();

        // Create a new Attribution for each selected Billet
        foreach ($billets as $billet) {
            /** @var Attribution $attribution */
            $attribution = $commande->getToAttribute();
            if(!is_null($attribution)) {
                $attribution->setBillet($billet);
                $attribution->setStatut(Commande::COMMANDE_STATUS_ATTRIBUER);
            }
        }

        $action = new CommandeActions();
        $action->setCommande($commande)
            ->setAction('Commande attribué')
            ->setDate(new \DateTime());
        $em->persist($action);

        $em->flush();

        return $this->json(['message' => 'Commande attribuée avec succès.']);
    }

    /**
     * @Route("/attribution/desattribuer", name="attribution_desattribuer", methods={"POST"})
     */
    public function desattribuer(Request $request)
    {
        $attributionIds = $request->request->get('attributions');

        // Remove each Attribution
        $em = $this->getDoctrine()->getManager();

        // Find the corresponding Attribution entities
        $attributions = $em->getRepository(Attribution::class)->findBy(['billet' => $attributionIds]);
        $commande = null;

        /** @var Attribution $attribution */
        foreach ($attributions as $attribution) {
            if(isNull($commande)) $commande = $attribution->getCommande();
            $attribution->setStatut(Commande::COMMANDE_STATUS_NOT_DEFINED);
            $attribution->setBillet(null);
        }

        $commande->setStatut(Commande::COMMANDE_STATUS_NOT_DEFINED);

        $action = new CommandeActions();
        $action->setCommande($commande)
            ->setAction('Commande complète désatribuée')
            ->setDate(new \DateTime());
        $em->persist($action);

        $em->flush();

        return $this->json(['message' => 'Billets désattribués avec succès.']);
    }
}
