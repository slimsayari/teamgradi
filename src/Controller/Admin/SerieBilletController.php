<?php


namespace App\Controller\Admin;


use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SerieBilletController extends AbstractController
{
    #[Route(path: '/admin/serie_billet', name: 'admin_serie_billet')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {

        $form = $this->createFormBuilder();
        $form->getRequestHandler($request);
        return $this->render('admin/serie-billet/index.html.twig', [
        ]);
    }

}