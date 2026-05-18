<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Gestion des filières dans le back-office.
 * TP2 : affichage en lecture seule. Les actions CRUD seront ajoutées au TP3.
 */
#[Route('/admin/filieres')]
class AdminFiliereController extends AbstractController
{
    private array $filieres = [
        ['id' => 1, 'nom' => 'Génie Logiciel',              'niveau' => 'Licence', 'duree' => '3 ans', 'debouches' => 'Développeur, architecte logiciel, chef de projet'],
        ['id' => 2, 'nom' => 'Web & Internet Mobile',        'niveau' => 'Licence', 'duree' => '3 ans', 'debouches' => 'Développeur web, développeur mobile, UX/UI designer'],
        ['id' => 3, 'nom' => 'Réseaux et Télécommunications','niveau' => 'Licence', 'duree' => '3 ans', 'debouches' => 'Administrateur réseau, ingénieur sécurité'],
        ['id' => 4, 'nom' => 'Intelligence Artificielle',    'niveau' => 'Master',  'duree' => '2 ans', 'debouches' => 'Data scientist, ingénieur IA, chercheur'],
        ['id' => 5, 'nom' => 'Systèmes Embarqués',           'niveau' => 'Licence', 'duree' => '3 ans', 'debouches' => 'Ingénieur embarqué, développeur IoT'],
    ];

    #[Route('', name: 'admin_filiere_index')]
    public function index(): Response
    {
        return $this->render('admin/filiere/index.html.twig', [
            'filieres' => $this->filieres,
        ]);
    }
}
