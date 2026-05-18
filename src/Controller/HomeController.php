<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur de la page d'accueil du front-office.
 * Passe uniquement un sous-ensemble des filières pour la section "à la une".
 */
class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        // Seulement 3 filières mises en avant sur la home (les autres sont sur /filieres)
        $filieres = [
            ['id' => 1, 'nom' => 'Génie Logiciel',         'niveau' => 'Licence', 'description' => 'Formation en développement logiciel, architecture et qualité de code.'],
            ['id' => 2, 'nom' => 'Web & Internet Mobile',   'niveau' => 'Licence', 'description' => 'Formation axée sur le développement web fullstack et les applications mobiles.'],
            ['id' => 4, 'nom' => 'Intelligence Artificielle','niveau' => 'Master',  'description' => 'Machine learning, traitement du langage naturel et vision par ordinateur.'],
        ];

        $stats = ['filieres' => 12, 'etablissements' => 8, 'etudiants' => 350];

        return $this->render('front/home.html.twig', [
            'filieres' => $filieres,
            'stats'    => $stats,
        ]);
    }
}
