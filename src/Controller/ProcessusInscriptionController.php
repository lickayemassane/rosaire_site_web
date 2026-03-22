<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProcessusInscriptionController extends AbstractController
{
    #[Route('/processus-inscription', name: 'app_processus_inscription')]
    public function index(): Response
    {
        return $this->render('processus_inscription/index.html.twig');
    }
}

