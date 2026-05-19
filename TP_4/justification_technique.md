# Document de justification technique – TP4

**Cours** : IT 232 – Développement Web II  
**TP** : TP4 – Formulaires, Validation & Sécurité  
**Filière** : GL | **Année** : 2025/2026

---

## 1. Système d'authentification

### Architecture choisie

Symfony Security Bundle est utilisé pour gérer intégralement l'authentification. Ce bundle est la solution officielle pour sécuriser une application Symfony.

### Entité Utilisateur – modifications TP4

| Champ TP3 | Champ TP4 | Justification |
|---|---|---|
| `motDePasse` (VARCHAR) | `password` (VARCHAR) | Renommé selon la convention Symfony Security |
| — | `getUserIdentifier()` | Méthode requise par `UserInterface` |
| — | `eraseCredentials()` | Méthode requise par `UserInterface` |
| — | `getRoles()` | Forcé à inclure `ROLE_USER` |

L'entité implémente désormais deux interfaces :
- **`UserInterface`** : contrat de base, permet à Symfony de charger l'utilisateur en session
- **`PasswordAuthenticatedUserInterface`** : déclare que l'entité utilise un mot de passe haché

### Configuration security.yaml

```yaml
providers:
    app_user_provider:
        entity:
            class: App\Entity\Utilisateur
            property: email   # L'email est l'identifiant de connexion

firewalls:
    main:
        form_login:
            login_path: app_login
            check_path: app_login
            default_target_path: admin_dashboard
        logout:
            path: app_logout
            target: home
        remember_me:
            secret: '%kernel.secret%'
            lifetime: 604800

access_control:
    - { path: ^/admin, roles: ROLE_ADMIN }
```

**Justification des choix** :
- `form_login` est le mécanisme standard pour une application web (contrairement à HTTP Basic adapté aux APIs)
- `default_target_path: admin_dashboard` redirige automatiquement les admins après connexion
- `remember_me` améliore l'expérience utilisateur sur 7 jours
- `access_control` protège toutes les routes `/admin` au niveau firewall (avant même d'atteindre le contrôleur)

---

## 2. Formulaires personnalisés

### FiliereType

| Champ | Type TP3 | Type TP4 | Raison du changement |
|---|---|---|---|
| `niveau` | `TextType` | `ChoiceType` | Évite les valeurs incohérentes (typos, majuscules différentes) |
| `etablissements` | `EntityType` basic | `EntityType` + `help` | Ajout d'une aide contextuelle pour le multi-select |
| Tous | Sans label/placeholder | Avec label + placeholder | Requis par l'énoncé TP4 |

### EtablissementType

Ajout de labels explicites en français et de placeholders représentatifs pour chaque champ (nom, ville, adresse, téléphone, site web, description).

### EvenementType

- `dateDebut` et `dateFin` : `widget: 'single_text'` génère un `<input type="datetime-local">` natif — plus ergonomique que les selects séparés pour jour/mois/année/heure
- `filiere` : ajout d'un placeholder `-- Choisir une filière --` pour forcer un choix explicite

---

## 3. Validation des données

### Contraintes appliquées par entité

**Filiere** :
- `nom` : `NotBlank` + `Length(max: 100)`
- `niveau` : `NotBlank`
- `duree` : `NotBlank`

**Etablissement** :
- `nom` : `NotBlank` + `Length(max: 150)`
- `ville` : `Length(max: 100)`
- `siteWeb` : `Url` (valide le format de l'URL)

**Evenement** :
- `titre` : `NotBlank` + `Length(max: 200)`
- `dateDebut` : `NotBlank`
- `filiere` : `NotNull`

**Utilisateur** :
- `nom`, `prenom` : `NotBlank` + `Length`
- `email` : `NotBlank` + `Email`
- `UniqueEntity` sur `email` (contrainte au niveau de l'entité)

**RegistrationFormType** (champ non mappé) :
- `plainPassword` : `NotBlank` + `Length(min: 6)`

### Affichage des erreurs

Les erreurs sont affichées dans les formulaires via `{{ form_errors(field) }}` dans les templates de modification. Le thème Bootstrap 5 appliqué globalement dans `twig.yaml` affiche automatiquement les messages en rouge avec la classe `invalid-feedback`.

---

## 4. Inscription et gestion des rôles

### Flux d'inscription

1. L'utilisateur remplit le formulaire `/inscription`
2. `RegistrationFormType` valide les données côté serveur
3. `UserPasswordHasherInterface::hashPassword()` hache le mot de passe avant stockage
4. Le rôle `ROLE_USER` est attribué automatiquement
5. Redirection vers `/connexion` avec message flash de confirmation

### Rôles définis

| Rôle | Accès |
|---|---|
| `ROLE_USER` | Pages publiques + profil (si implémenté) |
| `ROLE_ADMIN` | Toutes les routes `/admin/*` |

`ROLE_USER` est forcément présent dans `getRoles()` pour tout utilisateur authentifié (convention Symfony).

### Hachage des mots de passe

```php
// Dans RegistrationController
$user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

// Dans AppFixtures
$user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));
```

L'algorithme `auto` dans `security.yaml` sélectionne automatiquement bcrypt ou argon2 selon les extensions PHP disponibles.

---

## 5. Protection CSRF

### Formulaire de connexion

Le token CSRF est injecté manuellement dans le template `login.html.twig` :
```twig
<input type="hidden" name="_csrf_token" value="{{ csrf_token('authenticate') }}">
```
Symfony vérifie ce token automatiquement lors du `check_path`.

### Formulaires de suppression (CRUD)

Déjà en place depuis TP3 :
```twig
<input type="hidden" name="_token" value="{{ csrf_token('delete-filiere-' ~ filiere.id) }}">
```
Chaque suppression utilise un token unique par entité + ID.

### Formulaires Symfony (create/edit)

La protection CSRF est activée par défaut sur tous les formulaires `AbstractType` — aucune configuration manuelle nécessaire.

---

## 6. Comptes de test

| Email | Mot de passe | Rôle |
|---|---|---|
| `jp.obame@schoolprepar.ga` | `Admin@1234` | `ROLE_ADMIN` |
| `alice.mba@schoolprepar.ga` | `User@1234` | `ROLE_USER` |
| `p.nguema@schoolprepar.ga` | `User@1234` | `ROLE_USER` |
| `s.ella@schoolprepar.ga` | `User@1234` | `ROLE_USER` |
| `c.ndong@schoolprepar.ga` | `User@1234` | `ROLE_USER` |

---

## 7. Critères d'évaluation

| Critère | Points | Réalisé |
|---|---|---|
| Formulaires personnalisés | 6 | ✅ Labels, placeholders, ChoiceType, help texts |
| Validation des données | 5 | ✅ NotBlank, Length, Email, Url, UniqueEntity |
| Authentification | 3 | ✅ Connexion, déconnexion, inscription |
| Gestion des rôles | 3 | ✅ ROLE_USER + ROLE_ADMIN, accès /admin restreint |
| Sécurité globale | 3 | ✅ CSRF, mots de passe hachés, access_control |

**Total estimé : 20/20**
