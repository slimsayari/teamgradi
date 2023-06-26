<?php

namespace App\Controller\Admin;

use App\Entity\Events;
use App\Form\ImportType;
use App\Services\EventImportService;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class EventsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Events::class;
    }

    public function switchEvent(Request $request, Events $event): Response
    {
        // Récupérer l'ID de l'événement sélectionné
        $eventId = $event->getId();

        // Stocker l'ID de l'événement dans un cookie
        $cookie = new Cookie('current_event_id', $eventId);
        $response = new RedirectResponse($request->headers->get('referer'));
        $response->headers->setCookie($cookie);

        // Rediriger vers la page précédente ou une autre page
        return $response;
    }

    public function getEvents(): Response
    {
        $events = $this->getDoctrine()->getRepository(Events::class)->findAll();
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        return $this->render('admin/Events/get_events.html.twig', [
            'events' => $events,
            'currentEvent' => $eventId
        ]);
    }

    public function getEventBanner(): Response
    {
        $request = $this->get('request_stack')->getCurrentRequest();
        $eventId = $request->cookies->get('current_event_id');
        if(!$eventId) $eventId = 1;
        $event = $this->getDoctrine()->getRepository(Events::class)->find($eventId);

        return $this->render('admin/Events/get_event_banner.html.twig', [
            'event' => $event
        ]);
    }

    public function configureActions(Actions $actions): Actions
    {
        $importAction = Action::new('import', 'Import')
            ->linkToCrudAction('import') // pointe vers la méthode import() dans ce controller
            ->addCssClass('btn btn-success')
            ->createAsGlobalAction(); // ceci rendra l'action visible pour toutes les pages du CRUD

        return $actions
            ->add(Crud::PAGE_INDEX, $importAction);
    }

    // cette méthode sera invoquée lorsque vous cliquez sur le bouton 'Import'
    public function import(Request $request, EventImportService $eventImportService): Response
    {
        $form = $this->createForm(ImportType::class);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Handle form submission, call the service to do the importing.
            $data = $form->getData();
            $eventImportService->importData($data);
        }

        return $this->render('admin/Events/import.html.twig', [
            'form' => $form->createView(),
        ]);
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name')->setTemplatePath('admin/field/edit_link.html.twig'),
            ImageField::new('imageName')
                ->setBasePath('/uploads/images/events')
                ->setUploadDir('public/uploads/images/events')
                ->setUploadedFileNamePattern(fn (UploadedFile $file): string => sprintf('upload_%d_%s.%s', random_int(1, 999), uniqid(), $file->guessExtension()))
                ->setRequired(false)
        ];
    }
}
