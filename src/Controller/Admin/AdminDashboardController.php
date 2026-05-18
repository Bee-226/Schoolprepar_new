<?php

namespace App\Controller\Admin;

use App\Repository\EtablissementRepository;
use App\Repository\EvenementRepository;
use App\Repository\FiliereRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminDashboardController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(
        FiliereRepository       $filiereRepo,
        EtablissementRepository $etablissementRepo,
        UtilisateurRepository   $utilisateurRepo,
        EvenementRepository     $evenementRepo,
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'stats' => [
                'filieres'       => $filiereRepo->count([]),
                'etablissements' => $etablissementRepo->count([]),
                'etudiants'      => $utilisateurRepo->count([]),
                'evenements'     => $evenementRepo->count([]),
            ],
            'dernieres_filieres'      => $filiereRepo->findBy([], ['id' => 'DESC'], 3),
            'derniers_etablissements' => $etablissementRepo->findBy([], ['id' => 'DESC'], 3),
        ]);
    }
}
