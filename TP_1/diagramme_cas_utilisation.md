# Diagramme des cas d'utilisation – SchoolPrepar

## Acteurs identifiés

| Acteur | Rôle |
|---|---|
| **Visiteur** | Utilisateur non connecté qui navigue sur la plateforme |
| **Étudiant** | Utilisateur inscrit (ROLE_USER) avec accès à des fonctionnalités personnalisées |
| **Administrateur** | Gestionnaire de contenu (ROLE_ADMIN) avec accès au back-office |

---

## Représentation textuelle du diagramme

```
┌──────────────────────────────────────────────────────────────────────────┐
│                        SYSTÈME SCHOOLPREPAR                              │
│                                                                          │
│  ┌──────────────────────────────────────────────────────────────────┐    │
│  │  Cas d'utilisation – Visiteur / Étudiant                         │    │
│  │                                                                  │    │
│  │  (UC1) Consulter la page d'accueil                               │    │
│  │  (UC2) Consulter la liste des filières                           │    │
│  │  (UC3) Voir le détail d'une filière                              │    │
│  │  (UC4) Consulter la liste des établissements                     │    │
│  │  (UC5) Voir le détail d'un établissement                         │    │
│  │  (UC6) Créer un compte (s'inscrire)                              │    │
│  │  (UC7) Se connecter                                              │    │
│  │  (UC8) Se déconnecter                                            │    │
│  └──────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌──────────────────────────────────────────────────────────────────┐    │
│  │  Cas d'utilisation – Administrateur (hérite du Visiteur)         │    │
│  │                                                                  │    │
│  │  (UC9)  Accéder au tableau de bord (dashboard)                   │    │
│  │  (UC10) Gérer les filières (lister, créer, modifier, supprimer)  │    │
│  │  (UC11) Gérer les établissements (CRUD complet)                  │    │
│  │  (UC12) Gérer les utilisateurs                                   │    │
│  │  (UC13) Gérer les événements / rendez-vous                       │    │
│  └──────────────────────────────────────────────────────────────────┘    │
└──────────────────────────────────────────────────────────────────────────┘

     [Visiteur]────────────────── UC1 à UC5
         │
         └──────────────────────── UC6, UC7, UC8
     [Étudiant] (hérite du Visiteur)
     [Administrateur] (hérite de Étudiant) ── UC9 à UC13
```

---

## Description des cas d'utilisation principaux

### UC1 – Consulter la page d'accueil
- **Acteur** : Visiteur
- **Précondition** : aucune
- **Scénario** : le visiteur accède à l'URL `/` et voit la présentation de la plateforme, les statistiques et les filières mises en avant.

### UC2 – Consulter la liste des filières
- **Acteur** : Visiteur
- **Précondition** : aucune
- **Scénario** : le visiteur navigue sur `/filieres` et voit toutes les filières disponibles sous forme de cartes.

### UC3 – Voir le détail d'une filière
- **Acteur** : Visiteur
- **Précondition** : la filière existe
- **Scénario** : depuis la liste, le visiteur clique sur une filière et est redirigé vers `/filieres/{id}`.

### UC9 – Accéder au tableau de bord
- **Acteur** : Administrateur
- **Précondition** : être connecté avec ROLE_ADMIN
- **Scénario** : l'admin navigue sur `/admin` et voit le résumé des contenus gérés.

### UC10 – Gérer les filières
- **Acteur** : Administrateur
- **Précondition** : être connecté avec ROLE_ADMIN
- **Scénario** : l'admin accède à `/admin/filieres` pour lister, créer, modifier ou supprimer des filières.

---

> **Note** : ce document doit être converti en PDF (ex : via navigateur → Imprimer → Enregistrer en PDF).
> Le diagramme UML graphique sera produit avec un outil comme draw.io ou PlantUML.
