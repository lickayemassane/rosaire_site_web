<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ClasseController extends AbstractController
{
    #[Route('/classes', name: 'app_classe')]
    public function index(): Response
    {
        return $this->render('classe/index.html.twig');
    }

    #[Route('/primaire', name: 'app_classe_primaire')]
    public function primaire(): Response
    {
        return $this->render('classe/primaire.html.twig');
    }

    #[Route('/college', name: 'app_classe_college')]
    public function college(): Response
    {
        return $this->render('classe/college.html.twig');
    }

    #[Route('/lycee', name: 'app_classe_lycee')]
    public function lycee(): Response
    {
        return $this->render('classe/lycee.html.twig');
    }
}

