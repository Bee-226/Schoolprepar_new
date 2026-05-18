<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Gestion des établissements dans le back-office.
 * TP2 : affichage en lecture seule. Les actions CRUD seront ajoutées au TP3.
 */
#[Route('/admin/etablissements')]
class AdminEtablissementController extends AbstractController
{
    private array $etablissements = [
        ['id' => 1, 'nom' => 'IPNET Graduate School of Engineering', 'ville' => 'Libreville', 'telephone' => '+241 01 74 00 00', 'site_web' => '#'],
        ['id' => 2, 'nom' => 'Université Omar Bongo',                'ville' => 'Libreville', 'telephone' => '+241 01 73 20 00', 'site_web' => '#'],
        ['id' => 3, 'nom' => 'Institut Africain d\'Informatique',     'ville' => 'Libreville', 'telephone' => '+241 01 76 00 00', 'site_web' => '#'],
        ['id' => 4, 'nom' => 'École Sup. de Technologie Franceville', 'ville' => 'Franceville','telephone' => '+241 02 XX XX XX', 'site_web' => '#'],
    ];

    #[Route('', name: 'admin_etablissement_index')]
    public function index(): Response
    {
        return $this->render('admin/etablissement/index.html.twig', [
            'etablissements' => $this->etablissements,
        ]);
    }
}
