<?php

namespace App\Controller;

use App\Repository\EtablissementRepository;
use App\Repository\EvenementRepository;
use App\Repository\FiliereRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(
        FiliereRepository      $filiereRepo,
        EtablissementRepository $etablissementRepo,
        UtilisateurRepository  $utilisateurRepo,
    ): Response {
        // 3 premières filières pour la section "à la une"
        $filieres = $filiereRepo->findBy([], ['nom' => 'ASC'], 3);

        $stats = [
            'filieres'       => $filiereRepo->count([]),
            'etablissements' => $etablissementRepo->count([]),
            'etudiants'      => $utilisateurRepo->count([]),
        ];

        return $this->render('front/home.html.twig', [
            'filieres' => $filieres,
            'stats'    => $stats,
        ]);
    }
}
