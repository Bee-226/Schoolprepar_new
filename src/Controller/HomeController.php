<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de la page d'accueil.
 *
 * Pour l'instant (TP1), les données sont statiques.
 * À partir du TP3, elles proviendront de la base de données via Doctrine.
 */
class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        // Données statiques simulant ce que retournera la BDD au TP3
        $filieres = [
            [
                'id'          => 1,
                'nom'         => 'Génie Logiciel',
                'description' => 'Formation en développement logiciel, architecture et qualité de code.',
                'niveau'      => 'Licence',
                'duree'       => '3 ans',
                'debouches'   => 'Développeur, architecte logiciel, chef de projet',
            ],
            [
                'id'          => 2,
                'nom'         => 'Web & Internet Mobile',
                'description' => 'Formation axée sur le développement web fullstack et les applications mobiles.',
                'niveau'      => 'Licence',
                'duree'       => '3 ans',
                'debouches'   => 'Développeur web, développeur mobile, UX/UI designer',
            ],
            [
                'id'          => 3,
                'nom'         => 'Réseaux et Télécommunications',
                'description' => 'Administration des réseaux, sécurité informatique et infrastructure.',
                'niveau'      => 'Licence',
                'duree'       => '3 ans',
                'debouches'   => 'Administrateur réseau, ingénieur sécurité',
            ],
        ];

        // Statistiques fictives affichées sur la page d'accueil
        $stats = [
            'filieres'      => 12,
            'etablissements' => 8,
            'etudiants'     => 350,
        ];

        return $this->render('home/index.html.twig', [
            'filieres' => $filieres,
            'stats'    => $stats,
        ]);
    }
}
