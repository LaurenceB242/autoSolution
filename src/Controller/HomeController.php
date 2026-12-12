<?php

namespace App\Controller;

use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{  
    #[Route('/', name: 'homepage')]
    public function index(VoitureRepository $repo): Response
    {
        return $this->render('home.html.twig', [
            'voitures' => $repo->findBy([], ['id' => 'DESC'], 4),
        ]);
    }
}