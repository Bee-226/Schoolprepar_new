# SchoolPrepar

Plateforme web de préparation scolaire développée avec **Symfony 7.4**.

## Présentation du projet

SchoolPrepar est une application web qui permet aux étudiants de consulter des informations sur les filières et établissements disponibles, et aux administrateurs de gérer ces contenus.

## Technologies utilisées

| Technologie | Version |
|---|---|
| PHP | 8.5+ |
| Symfony | 7.4 |
| Twig | 3.x |
| PostgreSQL | 15+ (à partir du TP3) |

## Structure des branches

| Branche | Contenu |
|---|---|
| `main` | Base du projet Symfony |
| `dev_1` | TP1 – Architecture MVC minimale |
| `dev_2` | TP2 – Routage, vues dynamiques et templates |
| `dev_3` | TP3 – Base de données, Doctrine ORM et CRUD |
| `dev_4` | TP4 – Formulaires, validation et sécurité |

## Installation

```bash
# Cloner le dépôt
git clone <url-du-depot>
cd Schoolprepar_new

# Installer les dépendances
composer install

# Lancer le serveur de développement (port 8002)
symfony server:start --port=8002
```

## Acteurs du système

- **Visiteur** : consultation publique des filières et établissements
- **Étudiant (ROLE_USER)** : accès aux fonctionnalités utilisateur
- **Administrateur (ROLE_ADMIN)** : gestion complète via le back-office

## Fonctionnalités principales

- Consultation des filières disponibles
- Consultation des établissements partenaires
- Back-office d'administration
- Système d'authentification et de rôles (TP4)

## Démarrage rapide

```bash
# Accéder à l'application
http://localhost:8002

# Accéder au back-office (admin)
http://localhost:8002/admin
```

## Organisation du projet

```
Schoolprepar_new/
├── src/
│   └── Controller/     # Contrôleurs Symfony
├── templates/          # Vues Twig
├── config/             # Configuration Symfony
├── public/             # Point d'entrée web
├── TP_1/               # Livrables du TP1
├── TP_2/               # Livrables du TP2
├── TP_3/               # Livrables du TP3
└── TP_4/               # Livrables du TP4
```

## Auteur

Étudiant en Licence GL/WIM – IPNET  
UE : IT 232 – Développement Web II  
Semestre IV – 2025/2026
