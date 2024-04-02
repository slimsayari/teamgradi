<?php

namespace App\Controller\Admin;

use App\Entity\Acheteur;
use App\Entity\Billet;
use App\Entity\Category;
use App\Entity\Cour;
use App\Entity\SerieBillet;
use App\Entity\Session;
use App\Filter\Event\EventFilteredEntityFilter;
use App\Filter\SerieBillet\Session\SessionDateFilter;
use App\Filter\SerieBillet\Session\SportFilter;
use App\Form\SerieBilletFormType;
use App\Repository\SerieBilletRepository;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SerieBilletCrudController extends AbstractCrudController
{
    private $serieBilletRepository;
    private $adminUrlGenerator;
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager, SerieBilletRepository $serieBilletRepository, AdminUrlGenerator $adminUrlGenerator)
    {
        $this->entityManager = $entityManager;
        $this->serieBilletRepository = $serieBilletRepository;
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    /**
     * @Route("/serie-billet/create-from-acheteur", name="serie_billet_create_from_acheteur")
     */
    public function createSerieBillet(Request $request): Response
    {
        $serieBillet = new SerieBillet();
        $acheteurId = $request->get('acheteur');
        $acheteur = $this->getDoctrine()->getRepository(Acheteur::class)->find($acheteurId);
        $serieBillet->setAcheteur($acheteur);
        // Créer le formulaire
        $form = $this->createForm(SerieBilletFormType::class, $serieBillet);

        // Traiter la requête
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // placed to service for custom specifiq random conditions
            /** @var SerieBillet $serieBillet */
            $qty = intval($serieBillet->getNbr());
            $nbmax = 999 - $qty;
            $randomEscalierNumber = random_int(100, $nbmax);
            $randomEscalier = 'X-' . $randomEscalierNumber;
            $randomRangNumber = random_int(100, $nbmax);
            $randomRang = 'Y-' . $randomRangNumber;
            $randomPlaceNumber = random_int(100, $nbmax);
            $randomPlace = 'Z-' . $randomPlaceNumber;

            $serieBillet->setEscalier($randomEscalier);
            $serieBillet->setRang($randomRang);
            $serieBillet->setPlace($randomPlace);
            $places = '';
            for ($i = 1; $i <= $qty; $i++) {
                $billet = new Billet();
                $billet->setSerieBillet($serieBillet)
                    ->setAcheteur($serieBillet->getAcheteur())
                    ->setActive($serieBillet->isActive())
                    ->setCategory($serieBillet->getCategory())
                    ->setCommision($serieBillet->getCommision())
                    ->setCour($serieBillet->getCour())
                    ->setDateAchat($serieBillet->getDateAchat())
                    ->setNbr(1)
                    ->setNote($serieBillet->getNote())
                    ->setPapier($serieBillet->isPapier())
                    ->setSession($serieBillet->getSession())
                    ->setTarif($serieBillet->getTarif())
                    ->setTribune($serieBillet->getTribune());
                if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
                    $billet->setEscalier('X-' . $randomEscalierNumber)
                        ->setPlace('Z-' . $randomPlaceNumber + $i)
                        ->setRang('Y-' . $randomRangNumber);
                    if($places == '') $places .= $billet->getPlace();
                    else $places .= ', '.$billet->getPlace();
                } else {
                    $placeExplode = explode(',', $serieBillet->getPlace());
                    $billet->setEscalier($serieBillet->getEscalier())
                        ->setRang($serieBillet->getRang())
                        ->setPlace($placeExplode[$i-1]);
                }
                $this->entityManager->persist($billet);
                $this->entityManager->flush();
            }
            if($serieBillet->getTribune()->getNom() === 'Aléatoire') {
                $serieBillet->setPlace($places);
            }
            // Le formulaire est soumis et valide, enregistrer l'instance SerieBillet
            $this->entityManager->persist($serieBillet);
            $this->entityManager->flush();
        }

        $url = $this->adminUrlGenerator
            ->setController(AcheteurCrudController::class)
            ->setAction('edit')
            ->setEntityId($acheteurId)
            ->generateUrl();
        return $this->redirect($url);
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);

        // get the 'event_id' from cookies
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        if ($eventId) {
            $qb->innerJoin('entity.session', 's')
                ->andWhere('s.event = :eventId')
                ->setParameter('eventId', $eventId);
        }

        return $qb;
    }

    public function configureResponseParameters(KeyValueStore $responseParameters): KeyValueStore
    {
        $filters = (isset($_GET['filters'])) ? $_GET['filters'] : [];
        $total = $this->serieBilletRepository->getTotal($filters);
        $qty = $this->serieBilletRepository->getTotalBillet($filters);
        $responseParameters->set('total', $total);
        $responseParameters->set('qty', $qty);
        return $responseParameters;
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        // placed to service for custom specifiq random conditions
        /** @var SerieBillet $entityInstance */
        $qty = intval($entityInstance->getNbr());
        $nbmax = 999 - $qty;
        $randomEscalierNumber = random_int(100, $nbmax);
        $randomEscalier = 'X-' . $randomEscalierNumber;
        $randomRangNumber = random_int(100, $nbmax);
        $randomRang = 'Y-' . $randomRangNumber;
        $randomPlaceNumber = random_int(100, $nbmax);
        $randomPlace = 'Z-' . $randomPlaceNumber;

        $entityInstance->setEscalier($randomEscalier);
        $entityInstance->setRang($randomRang);
        $entityInstance->setPlace($randomPlace);
        $places = '';
        for ($i = 1; $i <= $qty; $i++) {
            $billet = new Billet();
            $billet->setSerieBillet($entityInstance)
                ->setAcheteur($entityInstance->getAcheteur())
                ->setActive($entityInstance->isActive())
                ->setCategory($entityInstance->getCategory())
                ->setCommision($entityInstance->getCommision())
                ->setCour($entityInstance->getCour())
                ->setDateAchat($entityInstance->getDateAchat())
                ->setNbr(1)
                ->setNote($entityInstance->getNote())
                ->setPapier($entityInstance->isPapier())
                ->setSession($entityInstance->getSession())
                ->setTarif($entityInstance->getTarif())
                ->setTribune($entityInstance->getTribune());
            if($entityInstance->getTribune()->getNom() === 'Aléatoire') {
                $billet->setEscalier('X-' . $randomEscalierNumber)
                    ->setPlace('Z-' . $randomPlaceNumber + $i)
                    ->setRang('Y-' . $randomRangNumber);
                if($places == '') $places .= $billet->getPlace();
                else $places .= ', '.$billet->getPlace();
            } else {
                $placeExplode = explode(',', $entityInstance->getPlace());
                $billet->setEscalier($entityInstance->getEscalier())
                    ->setRang($entityInstance->getRang())
                    ->setPlace($placeExplode[$i-1]);
            }
            $entityManager->persist($billet);
            $entityManager->flush();
        }
        if($entityInstance->getTribune()->getNom() === 'Aléatoire') {
            $entityInstance->setPlace($places);
        }

        $entityManager->persist($entityInstance);
        $entityManager->flush();
    }

    public function configureFilters(Filters $filters): Filters
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        return $filters
            ->add(EventFilteredEntityFilter::new('acheteur', Acheteur::class, $eventId, 'Acheteur'))
            ->add(SessionDateFilter::new('sessionDateFilter', 'Date'))
            ->add(SportFilter::new('sportFilter', $eventId, 'Sport'))
            ->add(EventFilteredEntityFilter::new('cour', Cour::class, $eventId, 'Stade'))
            ->add(EventFilteredEntityFilter::new('category', Category::class, $eventId, 'Catégorie'))
            ->add(EventFilteredEntityFilter::new('session', Session::class, $eventId, 'Code liste'))
            ;
    }

    public static function getEntityFqcn(): string
    {
        return SerieBillet::class;
    }

    public function createEntity(string $entityFqcn)
    {
        $dateImmutable = new \DateTime('@' . strtotime('now'));
        $serie = new SerieBillet();
        $serie->setDateAchat($dateImmutable);
        return $serie;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setPaginatorPageSize(10000)
            ->overrideTemplate('crud/index', 'admin/SerieBillet/index.html.twig');
    }

    public function configureFields(string $pageName): iterable
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');

        if ($pageName === Crud::PAGE_INDEX) {
            yield AssociationField::new('acheteur');
            yield TextField::new('session.localizedDate', 'Date');
            yield TextField::new('cour.nom', 'Stade');
            yield TextField::new('session.design.name', 'Sport');
            yield TextField::new('session.codeSession', 'Code');
            yield TextField::new('session.description', 'Match')->setTemplatePath('admin/SerieBillet/fields/match.html.twig');
            yield TextField::new('category.nom', 'Catégorie');
            yield NumberField::new('nbr', 'Quantité');
            yield TextField::new('tribune.nom', 'Tribune');
            yield TextField::new('escalier');
            yield TextField::new('rang');
            yield TextField::new('place');
            yield NumberField::new('tarif');
        } else {
            yield AssociationField::new('acheteur')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield BooleanField::new('papier', 'Billets papiers');
            yield AssociationField::new('session', 'Match')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('cour', 'Stade')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('tribune')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield AssociationField::new('category')->setFormTypeOptions([
                'query_builder' => function (EntityRepository $er) use ($eventId) {
                    return $er->createQueryBuilder('a')
                        ->where('a.event = :currentEventId')
                        ->setParameter('currentEventId', $eventId);
                },
            ]);
            yield NumberField::new('nbr', 'Quantité');
            yield TextField::new('escalier');
            yield TextField::new('rang');
            yield TextField::new('place');
            yield NumberField::new('tarif', 'Tarif');
            yield TextareaField::new('note', 'Note');
            yield NumberField::new('commision', 'Comission');
            yield DateField::new('dateAchat', "Date d'achat");
        }
    }
}
