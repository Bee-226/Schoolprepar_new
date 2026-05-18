# Livrable TP1 – Mise en place du projet & Architecture MVC

**Cours** : IT 232 – Développement Web II  
**TP** : TP1 – Mise en place du projet & Architecture MVC  
**Filière** : GL  
**Année universitaire** : 2025/2026

---

## 1. Mise en place technique

### Technologies installées
- PHP 8.5.5
- Symfony 7.4
- Twig 3.x (moteur de templates)
- Symfony CLI 5.17.1

### Création du projet
```bash
composer create-project symfony/skeleton:"^7.3" schoolprepar
cd schoolprepar
composer require twig
```

### Initialisation Git
```bash
git init
git add .
git commit -m "Initialisation du projet Symfony - base SchoolPrepar"
git checkout -b dev_1
```

### Structure des branches
- `main` → base du projet Symfony vide
- `dev_1` → résultat du TP1

---

## 2. Architecture MVC mise en place

### Modèle (M)
En TP1, les données sont simulées dans les contrôleurs sous forme de tableaux PHP.  
Le modèle Doctrine sera introduit en TP3.

### Vue (V) – Templates Twig
| Fichier | Rôle |
|---|---|
| `templates/base.html.twig` | Layout principal avec navbar et footer |
| `templates/home/index.html.twig` | Page d'accueil avec statistiques et filières |
| `templates/filiere/index.html.twig` | Liste de toutes les filières |
| `templates/filiere/show.html.twig` | Détail d'une filière |

### Contrôleur (C)
| Contrôleur | Route | Description |
|---|---|---|
| `HomeController` | `/` | Page d'accueil |
| `FiliereController` | `/filieres` | Liste des filières |
| `FiliereController` | `/filieres/{id}` | Détail d'une filière |

---

## 3. Résumé des livrables

| Livrable | Statut | Emplacement |
|---|---|---|
| Projet Symfony exécutable | ✅ | Racine du projet |
| Dépôt Git fonctionnel | ✅ | `.git/` |
| README structuré | ✅ | `README.md` |
| Diagramme cas d'utilisation | ✅ | `TP_1/diagramme_cas_utilisation.md` |
| Diagramme Entité-Relation | ✅ | `TP_1/diagramme_entite_relation.md` |

---

## 4. Comment lancer le projet

```bash
# Depuis la racine du projet
symfony server:start --port=8002

# Accéder à l'application
# http://localhost:8002
```

---

## 5. Critères d'évaluation

| Critère | Réalisé |
|---|---|
| Installation correcte de Symfony | ✅ |
| Respect de l'architecture MVC | ✅ |
| Qualité de structuration du projet | ✅ |
| Clarté de la modélisation (diagrammes) | ✅ |
