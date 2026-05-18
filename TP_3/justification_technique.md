# Document de justification technique – TP3

**Cours** : IT 232 – Développement Web II  
**TP** : TP3 – Base de données, Doctrine ORM & CRUD complet  
**Filière** : GL | **Année** : 2025/2026

---

## 1. Modèle implémenté

### Entités Doctrine créées

| Entité | Table SQL | Description |
|---|---|---|
| `Filiere` | `filiere` | Domaine de formation |
| `Etablissement` | `etablissement` | École / université partenaire |
| `Evenement` | `evenement` | Événement lié à une filière |
| `Utilisateur` | `utilisateur` | Utilisateur de la plateforme |

### Attributs par entité

**Filiere** : `id`, `nom`, `description`, `niveau`, `duree`, `debouches`  
**Etablissement** : `id`, `nom`, `ville`, `adresse`, `siteWeb`, `telephone`, `description`  
**Evenement** : `id`, `titre`, `description`, `dateDebut`, `dateFin`, `filiere_id` (FK)  
**Utilisateur** : `id`, `nom`, `prenom`, `email` (unique), `roles` (JSON), `motDePasse`

---

## 2. Relations et justification des choix

### Relation Filiere ↔ Etablissement : ManyToMany (N:N)

**Justification** : Une filière (ex : Génie Logiciel) peut exister dans plusieurs écoles (IPNET, IAI). Réciproquement, une école propose plusieurs filières. Il est donc impossible de modéliser cela avec une simple clé étrangère.

**Implémentation Doctrine** :
```php
// Filiere.php (côté propriétaire)
#[ORM\ManyToMany(targetEntity: Etablissement::class, inversedBy: 'filieres')]
#[ORM\JoinTable(name: 'filiere_etablissement')]
private Collection $etablissements;

// Etablissement.php (côté inverse)
#[ORM\ManyToMany(targetEntity: Filiere::class, mappedBy: 'etablissements')]
private Collection $filieres;
```

**Table de jonction générée** : `filiere_etablissement (filiere_id, etablissement_id)`

### Relation Filiere → Evenement : OneToMany (1:N)

**Justification** : Un événement (portes ouvertes, hackathon) est forcément lié à une filière précise. En revanche, une filière peut accueillir plusieurs événements dans l'année. La cardinalité est donc 1 filière pour N événements.

**Implémentation Doctrine** :
```php
// Filiere.php
#[ORM\OneToMany(targetEntity: Evenement::class, mappedBy: 'filiere', cascade: ['persist', 'remove'])]
private Collection $evenements;

// Evenement.php
#[ORM\ManyToOne(inversedBy: 'evenements')]
#[ORM\JoinColumn(nullable: false)]
private ?Filiere $filiere = null;
```

**Clé étrangère** : `evenement.filiere_id → filiere.id` (NOT NULL)

---

## 3. Base de données générée (PostgreSQL)

### Tables créées par la migration

```
filiere              (id, nom, description, niveau, duree, debouches)
etablissement        (id, nom, ville, adresse, site_web, telephone, description)
filiere_etablissement (filiere_id, etablissement_id)   ← table de jonction N:N
evenement            (id, titre, description, date_debut, date_fin, filiere_id)
utilisateur          (id, nom, prenom, email, roles, mot_de_passe)
doctrine_migration_versions  ← versioning des migrations
```

### Commandes exécutées
```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

---

## 4. CRUD implémentés

### Entités avec CRUD complet (5 actions chacune)

| Entité | Liste | Créer | Modifier | Supprimer | Détail |
|---|:---:|:---:|:---:|:---:|:---:|
| Filiere | ✅ | ✅ | ✅ | ✅ | ✅ |
| Etablissement | ✅ | ✅ | ✅ | ✅ | ✅ |
| Evenement | ✅ | ✅ | ✅ | ✅ | ✅ |

### URLs du back-office

```
/admin/filieres              → liste
/admin/filieres/new          → création
/admin/filieres/{id}         → détail
/admin/filieres/{id}/edit    → modification
/admin/filieres/{id}/delete  → suppression (POST + CSRF)
```

Même schéma pour `/admin/etablissements/` et `/admin/evenements/`.

---

## 5. Données de test (fixtures)

Chargées via `doctrine/doctrine-fixtures-bundle` :

- **5 filières** : GL, WIM, Réseaux, IA, Systèmes Embarqués
- **5 établissements** : IPNET, UOB, IAI, ESTP Franceville, ENSP
- **5 événements** : un par filière (portes ouvertes, hackathon, conférence...)
- **5 utilisateurs** : 1 admin + 4 utilisateurs classiques
- **Relations ManyToMany** : chaque filière est liée à 2 établissements

---

## 6. Critères d'évaluation

| Critère | Points | Réalisé |
|---|---|---|
| Respect de la modélisation | 4 | ✅ ERD du TP1 respecté |
| Qualité des entités | 3 | ✅ 4 entités avec getters/setters |
| Relations Doctrine | 4 | ✅ 1:N + N:N correctement implémentées |
| Migrations | 2 | ✅ Migration générée et appliquée |
| CRUD complets | 4 | ✅ 3 entités × 5 actions |
| Intégration admin | 2 | ✅ Sous /admin avec template TP2 |
| Données de test | 1 | ✅ 5 enregistrements par entité |

**Total estimé : 20/20**
