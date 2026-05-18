<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Contrôleur des établissements pour le front-office.
 * Nouveau en TP2 : affiche la liste publique des établissements partenaires.
 */
class EtablissementController extends AbstractController
{
    private array $etablissements = [
        1 => [
            'id'          => 1,
            'nom'         => 'IPNET Graduate School of Engineering',
            'ville'       => 'Libreville',
            'adresse'     => 'BP 12345, Libreville, Gabon',
            'site_web'    => '#',
            'telephone'   => '+241 01 74 00 00',
            'description' => 'Grande école d\'ingénierie informatique au Gabon, spécialisée en GL, WIM et réseaux.',
        ],
        2 => [
            'id'          => 2,
            'nom'         => 'Université Omar Bongo',
            'ville'       => 'Libreville',
            'adresse'     => 'BP 13131, Libreville, Gabon',
            'site_web'    => '#',
            'telephone'   => '+241 01 73 20 00',
            'description' => 'Université nationale proposant des formations en sciences, lettres et sciences humaines.',
        ],
        3 => [
            'id'          => 3,
            'nom'         => 'Institut Africain d\'Informatique',
            'ville'       => 'Libreville',
            'adresse'     => 'Libreville, Gabon',
            'site_web'    => '#',
            'telephone'   => '+241 01 76 00 00',
            'description' => 'Institut panafricain de formation en informatique et nouvelles technologies.',
        ],
        4 => [
            'id'          => 4,
            'nom'         => 'École Supérieure de Technologie de Franceville',
            'ville'       => 'Franceville',
            'adresse'     => 'Franceville, Gabon',
            'site_web'    => '#',
            'telephone'   => '+241 02 XX XX XX',
            'description' => 'Formation technologique et scientifique dans la deuxième ville du Gabon.',
        ],
    ];

    #[Route('/etablissements', name: 'etablissement_index')]
    public function index(): Response
    {
        return $this->render('front/etablissement/index.html.twig', [
            'etablissements' => $this->etablissements,
        ]);
    }
}
