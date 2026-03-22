<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjetEtablissementsController extends AbstractController
{
    #[Route('/projets-etablissements', name: 'app_projets_etablissements')]
    public function index(): Response
    {
        return $this->render('projets_etablissements/index.html.twig', [
           
        ]);
    }
}

