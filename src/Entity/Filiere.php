<?php

namespace App\Entity;

use App\Repository\FiliereRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: FiliereRepository::class)]
class Filiere
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom de la filière est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    // Exemple : Licence, Master, Doctorat
    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Le niveau est obligatoire.')]
    private ?string $niveau = null;

    // Exemple : "3 ans", "2 ans"
    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'La durée est obligatoire.')]
    private ?string $duree = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $debouches = null;

    // Relation N:N avec Etablissement – Filiere est le côté propriétaire (joinTable ici)
    #[ORM\ManyToMany(targetEntity: Etablissement::class, inversedBy: 'filieres')]
    #[ORM\JoinTable(name: 'filiere_etablissement')]
    private Collection $etablissements;

    // Relation 1:N avec Evenement – un événement appartient à une seule filière
    #[ORM\OneToMany(targetEntity: Evenement::class, mappedBy: 'filiere', cascade: ['persist', 'remove'])]
    private Collection $evenements;

    public function __construct()
    {
        $this->etablissements = new ArrayCollection();
        $this->evenements     = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getNiveau(): ?string { return $this->niveau; }
    public function setNiveau(string $niveau): static { $this->niveau = $niveau; return $this; }

    public function getDuree(): ?string { return $this->duree; }
    public function setDuree(string $duree): static { $this->duree = $duree; return $this; }

    public function getDebouches(): ?string { return $this->debouches; }
    public function setDebouches(?string $debouches): static { $this->debouches = $debouches; return $this; }

    public function getEtablissements(): Collection { return $this->etablissements; }

    public function addEtablissement(Etablissement $etablissement): static
    {
        if (!$this->etablissements->contains($etablissement)) {
            $this->etablissements->add($etablissement);
        }
        return $this;
    }

    public function removeEtablissement(Etablissement $etablissement): static
    {
        $this->etablissements->removeElement($etablissement);
        return $this;
    }

    public function getEvenements(): Collection { return $this->evenements; }

    public function addEvenement(Evenement $evenement): static
    {
        if (!$this->evenements->contains($evenement)) {
            $this->evenements->add($evenement);
            $evenement->setFiliere($this);
        }
        return $this;
    }

    public function removeEvenement(Evenement $evenement): static
    {
        if ($this->evenements->removeElement($evenement)) {
            if ($evenement->getFiliere() === $this) {
                $evenement->setFiliere(null);
            }
        }
        return $this;
    }

    // Utilisé par Twig et les formulaires EntityType pour afficher le nom
    public function __toString(): string { return $this->nom ?? ''; }
}
