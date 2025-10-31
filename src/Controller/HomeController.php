<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $message = "Bienvenue sur ce site de recherche d'informations sur les villes françaises";
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'message' => $message,
        ]);
    }
}
