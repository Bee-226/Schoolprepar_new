<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Entité utilisateur en version TP3.
 * Au TP4, cette classe implémentera UserInterface et PasswordAuthenticatedUserInterface
 * pour s'intégrer au système d'authentification Symfony.
 */
#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    // Email unique car il servira d'identifiant de connexion au TP4
    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    // Tableau de rôles sérialisé en JSON : ['ROLE_USER'] ou ['ROLE_ADMIN']
    #[ORM\Column]
    private array $roles = [];

    // Mot de passe déjà hashé (le hashage sera géré par Symfony Security au TP4)
    #[ORM\Column]
    private ?string $motDePasse = null;

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getRoles(): array { return $this->roles; }
    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }

    public function getMotDePasse(): ?string { return $this->motDePasse; }
    public function setMotDePasse(string $motDePasse): static { $this->motDePasse = $motDePasse; return $this; }

    public function __toString(): string
    {
        return ($this->prenom ?? '') . ' ' . ($this->nom ?? '');
    }
}
