<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Tableau de bord principal du back-office.
 * Affiche un résumé des entités gérées par l'administrateur.
 */
#[Route('/admin')]
class AdminDashboardController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function index(): Response
    {
        // Résumé statique – sera alimenté par les repositories Doctrine au TP3
        $stats = ['filieres' => 5, 'etablissements' => 4, 'etudiants' => 350];

        // Aperçu des derniers enregistrements affichés dans les widgets du dashboard
        $dernieres_filieres = [
            ['nom' => 'Génie Logiciel',           'niveau' => 'Licence'],
            ['nom' => 'Web & Internet Mobile',     'niveau' => 'Licence'],
            ['nom' => 'Intelligence Artificielle', 'niveau' => 'Master'],
        ];

        $derniers_etablissements = [
            ['nom' => 'IPNET Graduate School',            'ville' => 'Libreville'],
            ['nom' => 'Université Omar Bongo',             'ville' => 'Libreville'],
            ['nom' => 'Institut Africain d\'Informatique', 'ville' => 'Libreville'],
        ];

        return $this->render('admin/dashboard.html.twig', [
            'stats'                  => $stats,
            'dernieres_filieres'     => $dernieres_filieres,
            'derniers_etablissements'=> $derniers_etablissements,
        ]);
    }
}
