<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

/**
 * Gère la connexion et la déconnexion des utilisateurs.
 * La vérification du mot de passe et la gestion de session sont assurées
 * automatiquement par le firewall défini dans security.yaml.
 */
class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Si l'utilisateur est déjà connecté, on le redirige vers le bon espace
        if ($this->getUser()) {
            if ($this->isGranted('ROLE_ADMIN')) {
                return $this->redirectToRoute('admin_dashboard');
            }
            return $this->redirectToRoute('home');
        }

        // AuthenticationUtils récupère la dernière erreur de connexion (mauvais mdp, utilisateur inconnu, etc.)
        $error = $authenticationUtils->getLastAuthenticationError();
        // Pré-remplit le champ email avec ce que l'utilisateur avait saisi
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error'         => $error,
        ]);
    }

    // Cette route est interceptée par le firewall Symfony avant d'atteindre le contrôleur
    #[Route('/deconnexion', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('Le firewall intercepte cette route – ce code ne doit jamais être exécuté.');
    }
}
