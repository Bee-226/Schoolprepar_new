# Diagramme Entité–Relation préliminaire – SchoolPrepar

## Entités identifiées

D'après le cahier de charges de la plateforme SchoolPrepar, les entités suivantes ont été identifiées :

| Entité | Description |
|---|---|
| **Utilisateur** | Personne inscrite sur la plateforme (étudiant ou admin) |
| **Filiere** | Domaine de formation disponible (ex : Génie Logiciel, WIM) |
| **Etablissement** | École ou université partenaire de la plateforme |
| **Evenement** | Journée portes ouvertes, conférence, ou tout événement lié à une filière |

---

## Schéma ERD textuel

```
┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│  Utilisateur │         │   Filiere    │         │ Etablissement│
│──────────────│         │──────────────│         │──────────────│
│ id (PK)      │    N    │ id (PK)      │    N    │ id (PK)      │
│ nom          │─────────│ nom          │─────────│ nom          │
│ prenom       │         │ description  │    M    │ ville        │
│ email        │         │ niveau       │         │ adresse      │
│ mot_de_passe │         │ duree        │         │ site_web     │
│ role         │         │ debouches    │         │              │
└──────────────┘         └──────┬───────┘         └──────────────┘
                                │
                               1│N
                                │
                         ┌──────┴───────┐
                         │  Evenement   │
                         │──────────────│
                         │ id (PK)      │
                         │ titre        │
                         │ description  │
                         │ date_debut   │
                         │ date_fin     │
                         │ filiere_id(FK)│
                         └──────────────┘
```

---

## Détail des relations

### Relation Filiere ↔ Etablissement (N:N)
- Une filière peut être proposée par **plusieurs établissements**
- Un établissement peut offrir **plusieurs filières**
- **Table de jonction** : `filiere_etablissement (filiere_id, etablissement_id)`

### Relation Filiere → Evenement (1:N)
- Une filière peut avoir **plusieurs événements** (portes ouvertes, séminaires...)
- Un événement appartient à **une seule filière**
- **Clé étrangère** : `Evenement.filiere_id` → `Filiere.id`

---

## Justification des choix

| Relation | Cardinalité | Justification |
|---|---|---|
| Filiere ↔ Etablissement | N:N | Une même filière (ex : GL) peut exister dans plusieurs écoles, et une école propose plusieurs filières |
| Filiere → Evenement | 1:N | Un événement est toujours associé à une filière précise, mais une filière peut accueillir plusieurs événements dans l'année |
| Utilisateur → (système) | Indépendant | L'utilisateur interagit avec le système mais n'est pas lié directement à une entité spécifique en TP1 |

---

## Dictionnaire de données

### Table `filiere`
| Champ | Type | Contrainte |
|---|---|---|
| id | INTEGER | PK, AUTO_INCREMENT |
| nom | VARCHAR(100) | NOT NULL |
| description | TEXT | |
| niveau | VARCHAR(50) | NOT NULL (ex : Licence, Master) |
| duree | VARCHAR(30) | NOT NULL (ex : 3 ans) |
| debouches | TEXT | |

### Table `etablissement`
| Champ | Type | Contrainte |
|---|---|---|
| id | INTEGER | PK, AUTO_INCREMENT |
| nom | VARCHAR(150) | NOT NULL |
| ville | VARCHAR(100) | |
| adresse | VARCHAR(255) | |
| site_web | VARCHAR(255) | |

### Table `utilisateur`
| Champ | Type | Contrainte |
|---|---|---|
| id | INTEGER | PK, AUTO_INCREMENT |
| nom | VARCHAR(100) | NOT NULL |
| prenom | VARCHAR(100) | NOT NULL |
| email | VARCHAR(180) | NOT NULL, UNIQUE |
| mot_de_passe | VARCHAR(255) | NOT NULL (hashé) |
| roles | JSON | NOT NULL |

### Table `evenement`
| Champ | Type | Contrainte |
|---|---|---|
| id | INTEGER | PK, AUTO_INCREMENT |
| titre | VARCHAR(200) | NOT NULL |
| description | TEXT | |
| date_debut | DATETIME | NOT NULL |
| date_fin | DATETIME | |
| filiere_id | INTEGER | FK → filiere.id |

---

> **Note** : ce document doit être converti en PDF.
> Le diagramme ERD graphique sera produit avec draw.io ou un outil équivalent.
