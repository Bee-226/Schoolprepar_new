<?php

namespace App\Controller;

use App\Repository\FiliereRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FiliereController extends AbstractController
{
    #[Route('/filieres', name: 'filiere_index')]
    public function index(FiliereRepository $repo): Response
    {
        return $this->render('front/filiere/index.html.twig', [
            'filieres' => $repo->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/filieres/{id}', name: 'filiere_show', requirements: ['id' => '\d+'])]
    public function show(int $id, FiliereRepository $repo): Response
    {
        // findOrFail équivalent : retourne 404 automatiquement si introuvable
        $filiere = $repo->find($id);
        if (!$filiere) {
            throw $this->createNotFoundException("La filière n°$id n'existe pas.");
        }

        return $this->render('front/filiere/show.html.twig', [
            'filiere' => $filiere,
        ]);
    }
}
