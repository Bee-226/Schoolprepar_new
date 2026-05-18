<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur gérant l'affichage des filières côté visiteur.
 *
 * Les données sont statiques en TP1. Le TP3 remplacera ce tableau
 * par une injection du FiliereRepository Doctrine.
 */
class FiliereController extends AbstractController
{
    // Données centralisées ici pour ne pas les dupliquer entre index() et show()
    private array $filieres = [
        1 => [
            'id'          => 1,
            'nom'         => 'Génie Logiciel',
            'description' => 'Formation en développement logiciel, architecture et qualité de code.',
            'niveau'      => 'Licence',
            'duree'       => '3 ans',
            'debouches'   => 'Développeur, architecte logiciel, chef de projet',
        ],
        2 => [
            'id'          => 2,
            'nom'         => 'Web & Internet Mobile',
            'description' => 'Formation axée sur le développement web fullstack et les applications mobiles.',
            'niveau'      => 'Licence',
            'duree'       => '3 ans',
            'debouches'   => 'Développeur web, développeur mobile, UX/UI designer',
        ],
        3 => [
            'id'          => 3,
            'nom'         => 'Réseaux et Télécommunications',
            'description' => 'Administration des réseaux, sécurité informatique et infrastructure.',
            'niveau'      => 'Licence',
            'duree'       => '3 ans',
            'debouches'   => 'Administrateur réseau, ingénieur sécurité',
        ],
        4 => [
            'id'          => 4,
            'nom'         => 'Intelligence Artificielle',
            'description' => 'Machine learning, traitement du langage naturel et vision par ordinateur.',
            'niveau'      => 'Master',
            'duree'       => '2 ans',
            'debouches'   => 'Data scientist, ingénieur IA, chercheur',
        ],
        5 => [
            'id'          => 5,
            'nom'         => 'Systèmes Embarqués',
            'description' => 'Programmation de microcontrôleurs, IoT et systèmes temps réel.',
            'niveau'      => 'Licence',
            'duree'       => '3 ans',
            'debouches'   => 'Ingénieur embarqué, développeur IoT',
        ],
    ];

    #[Route('/filieres', name: 'filiere_index')]
    public function index(): Response
    {
        return $this->render('filiere/index.html.twig', [
            'filieres' => $this->filieres,
        ]);
    }

    // L'accolade {id} dans la route est automatiquement mappée sur le paramètre $id
    #[Route('/filieres/{id}', name: 'filiere_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        // En TP3, ce sera remplacé par $filiereRepository->find($id)
        if (!isset($this->filieres[$id])) {
            throw $this->createNotFoundException("La filière n°$id n'existe pas.");
        }

        return $this->render('filiere/show.html.twig', [
            'filiere' => $this->filieres[$id],
        ]);
    }
}
