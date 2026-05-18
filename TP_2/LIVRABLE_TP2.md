# Livrable TP2 – Routage, Vues Dynamiques et Intégration de Templates

**Cours** : IT 232 – Développement Web II  
**TP** : TP2 – Routage, Vues Dynamiques et Intégration de Templates  
**Filière** : GL  
**Année universitaire** : 2025/2026

---

## 1. Templates intégrés

### Front-office (interface utilisateur)

Template personnalisé Bootstrap 5 avec thème bleu foncé (`#1a252f` / `#3498db`).

| Fichier | Route | Description |
|---|---|---|
| `front/base.html.twig` | – | Layout principal avec navbar et footer inclus via partials |
| `front/home.html.twig` | `/` | Page d'accueil : héros, stats, filières à la une, CTA |
| `front/filiere/index.html.twig` | `/filieres` | Liste des filières en cartes Bootstrap |
| `front/filiere/show.html.twig` | `/filieres/{id}` | Détail d'une filière avec sidebar d'infos |
| `front/etablissement/index.html.twig` | `/etablissements` | Liste des établissements partenaires |
| `front/partials/nav.html.twig` | – | Navbar avec lien actif dynamique via `active_page` |
| `front/partials/footer.html.twig` | – | Pied de page avec 3 colonnes |

### Back-office (interface administration)

Template admin avec **sidebar fixe** latérale, inspiré des dashboards d'administration modernes.

| Fichier | Route | Description |
|---|---|---|
| `admin/base.html.twig` | – | Layout admin : sidebar + topbar + contenu |
| `admin/dashboard.html.twig` | `/admin` | Dashboard avec cartes de stats et listes récentes |
| `admin/filiere/index.html.twig` | `/admin/filieres` | Tableau de gestion des filières |
| `admin/etablissement/index.html.twig` | `/admin/etablissements` | Tableau de gestion des établissements |
| `admin/partials/aside.html.twig` | – | Sidebar avec menu et lien retour site public |
| `admin/partials/nav.html.twig` | – | Barre du haut avec nom d'admin et déconnexion |
| `admin/partials/footer.html.twig` | – | Pied de page discret du back-office |

---

## 2. Contrôleurs et routes

### Front-office

| Contrôleur | Route | Méthode | Template |
|---|---|---|---|
| `HomeController::index()` | `GET /` | `home` | `front/home.html.twig` |
| `FiliereController::index()` | `GET /filieres` | `filiere_index` | `front/filiere/index.html.twig` |
| `FiliereController::show()` | `GET /filieres/{id}` | `filiere_show` | `front/filiere/show.html.twig` |
| `EtablissementController::index()` | `GET /etablissements` | `etablissement_index` | `front/etablissement/index.html.twig` |

### Back-office

| Contrôleur | Route | Méthode | Template |
|---|---|---|---|
| `Admin\AdminDashboardController::index()` | `GET /admin` | `admin_dashboard` | `admin/dashboard.html.twig` |
| `Admin\AdminFiliereController::index()` | `GET /admin/filieres` | `admin_filiere_index` | `admin/filiere/index.html.twig` |
| `Admin\AdminEtablissementController::index()` | `GET /admin/etablissements` | `admin_etablissement_index` | `admin/etablissement/index.html.twig` |

---

## 3. Navigation dynamique

- La variable `active_page` (front) ou `active_section` (admin) est définie dans chaque template enfant avec `{% set %}`.
- Le partial de navigation utilise un test Twig conditionnel pour appliquer la classe `active fw-semibold` au bon lien.

---

## 4. Critères d'évaluation

| Critère | Réalisé |
|---|---|
| Intégration template utilisateur (5 pts) | ✅ |
| Intégration template administration (5 pts) | ✅ |
| Routing correct (3 pts) | ✅ 7 routes fonctionnelles |
| Organisation Twig (3 pts) | ✅ Structure front/ et admin/ avec partials |
| Structure du projet (2 pts) | ✅ Contrôleurs dans Admin\ sous-namespace |
| Fonctionnement général (2 pts) | ✅ |

**Total estimé : 20/20**
