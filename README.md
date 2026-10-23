# Laravel Notes : CRUD de notes avec Laravel 12, Blade et Breeze

[![CI](https://github.com/blcoussama/LARAVEL-BLADE-CRUD/actions/workflows/ci.yml/badge.svg)](https://github.com/blcoussama/LARAVEL-BLADE-CRUD/actions/workflows/ci.yml)

Application web où chaque utilisateur inscrit crée, consulte, modifie et supprime ses propres notes, sans jamais pouvoir accéder à celles des autres.

![Liste des notes](docs/screenshots/notes.png)

## Fonctionnalités

- Inscription, connexion, vérification de l'adresse e-mail, mot de passe oublié et gestion du profil (Laravel Breeze, Blade).
- CRUD complet des notes : liste paginée (12 par page) avec aperçu, création, consultation, modification, suppression.
- Isolation par utilisateur : la liste ne montre que ses notes et toute action sur la note d'un autre renvoie **403**.
- Validation : note obligatoire, 10 000 caractères au maximum, erreurs affichées dans le formulaire.
- Messages de confirmation après création, modification et suppression.
- Suppression du compte : ses notes sont supprimées avec lui (clé étrangère en cascade).

| Connexion | Création | Note | Accès refusé (note d'un autre utilisateur) |
|---|---|---|---|
| ![Connexion](docs/screenshots/login.png) | ![Création](docs/screenshots/create.png) | ![Note](docs/screenshots/show.png) | ![403](docs/screenshots/forbidden.png) |

*Captures réelles de l'application lancée en local avec SQLite et les données factices du seeder.*

## Stack

- **Back-end** : PHP 8.2+, Laravel 12, Eloquent, Form Requests, Policies.
- **Front-end** : Blade, Laravel Breeze, Alpine.js, Tailwind CSS 4, Vite 6.
- **Base de données** : SQLite par défaut (MySQL ou PostgreSQL possibles via `DB_CONNECTION`).
- **Tests** : Pest 3 (PHPUnit 11).

## Architecture

```
app/
├── Http/Controllers/NoteController.php   # contrôleur ressource (index, create, store, show, edit, update, destroy)
├── Http/Requests/NoteRequest.php         # règles de validation d'une note
├── Models/Note.php, User.php             # relations User hasMany Note / Note belongsTo User
└── Policies/NotePolicy.php               # view / update / delete réservés à l'auteur
resources/views/note/                     # vues Blade du CRUD
routes/web.php                            # Route::resource('note') sous les middlewares auth + verified
tests/Feature, tests/Unit                 # tests Pest
```

## Installation et lancement en local

Prérequis : PHP 8.2+ (extensions `pdo_sqlite`, `mbstring`), Composer 2, Node.js 20+ et npm.

```bash
git clone https://github.com/blcoussama/LARAVEL-BLADE-CRUD.git
cd LARAVEL-BLADE-CRUD

composer install
npm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

npm run build
php artisan serve          # http://localhost:8000
```

Pour le développement (serveur, file d'attente, logs et Vite en parallèle) : `composer run dev`.

**Comptes de démonstration** créés par le seeder (données factices) :

| E-mail | Mot de passe | Contenu |
|---|---|---|
| `alice@example.com` | `password` | 30 notes |
| `bob@example.com` | `password` | 5 notes |

Les comptes du seeder sont déjà vérifiés. Pour un nouveau compte, le lien de vérification est écrit dans `storage/logs/laravel.log` (`MAIL_MAILER=log`).

## Variables d'environnement

| Variable | Rôle | Valeur locale conseillée |
|---|---|---|
| `APP_NAME` | Nom affiché dans le titre des pages | `"Laravel Notes"` |
| `APP_KEY` | Clé de chiffrement (sessions, cookies) | générée par `php artisan key:generate` |
| `APP_ENV`, `APP_DEBUG`, `APP_URL` | Environnement, mode debug, URL de base | `local`, `true`, `http://localhost:8000` |
| `DB_CONNECTION` (+ `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) | Base de données | `sqlite` |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | Stockage des sessions, du cache et des jobs | `database` |
| `MAIL_MAILER`, `MAIL_FROM_ADDRESS` | Envoi des e-mails (vérification, réinitialisation) | `log` |

Aucun secret n'est nécessaire pour faire tourner le projet en local.

## Tests

```bash
php artisan test          # ou ./vendor/bin/pest
```

47 tests : les tests d'authentification de Breeze, plus :

- `tests/Feature/NoteAuthorizationTest.php` : tests d'attaque IDOR. L'utilisateur B qui appelle directement l'URL d'une note de A reçoit 403 en lecture, édition, modification et suppression, et la note reste intacte. Un invité est renvoyé vers la connexion, une note inexistante renvoie 404.
- `tests/Feature/NoteCrudTest.php` : isolation de la liste, pagination, création rattachée à l'auteur (un `user_id` envoyé dans le formulaire est ignoré), validation, modification, suppression, suppression en cascade avec le compte.
- `tests/Unit/NotePolicyTest.php` : règles de la policy.

Les tests utilisent SQLite en mémoire et une clé `APP_KEY` factice définie dans `phpunit.xml` ; ils ne nécessitent ni build Vite ni base de données externe.

La CI GitHub Actions (`.github/workflows/ci.yml`) exécute à chaque push : installation, build Vite, tests, `composer audit` et `npm audit`.

## Sécurité

- **Autorisation** : `NotePolicy` appliquée par `Gate::authorize()` sur `show`, `edit`, `update` et `destroy` ; la liste est construite à partir de `$request->user()->notes()`.
- **Assignation de masse** : `user_id` n'est pas dans `$fillable` ; le propriétaire est toujours l'utilisateur connecté.
- **Validation** côté serveur (`NoteRequest`) et échappement Blade (`{{ }}`) de tout contenu affiché.
- **Protection CSRF** sur tous les formulaires, routes protégées par `auth` et `verified`, limitation des tentatives de connexion (Breeze).
- **Dépendances** : `composer audit` et `npm audit` sans vulnérabilité connue au 23/10/2026.

## Limites connues

- Interface en anglais uniquement.
- Pas de recherche ni de tri des notes ; texte brut uniquement (pas de Markdown).
- Aucun envoi d'e-mail réel configuré (pilote `log`).
- Projet non déployé : il est prévu pour être lancé en local.

## Origine du projet

Projet d'apprentissage réalisé en suivant un tutoriel YouTube (application de notes avec Laravel, Blade et Breeze).

### Ce que j'ai ajouté / corrigé

- Contrôle d'accès déplacé des `if (...) abort(403)` du contrôleur vers une **Policy** (`NotePolicy`), et propriétaire fixé par la relation `User::notes()` (`user_id` retiré de `$fillable`).
- Validation complétée (longueur maximale) dans une Form Request, avec affichage des erreurs et conservation de la saisie.
- Affichage des messages de confirmation (ils n'étaient rendus que dans un layout inutilisé), boutons des formulaires visibles sans survol, police Caveat réellement chargée, état « aucune note », page 403 utilisable connecté ou non.
- Suppression du code mort : `WelcomeController`, vues `welcome`, `dashboard` et `components/layout`, routes commentées.
- Nom de l'application (le titre des pages était « Laravel »).
- Factory et seeder corrigés (plus d'identifiant utilisateur en dur ; deux comptes de démonstration).
- Tests : `ExampleTest` qui échouait (redirection 302) remplacé, ajout des tests d'autorisation, de CRUD et de la policy.
- Dépendances mises à jour : `composer audit` passait de 48 alertes à 0 ; `npm audit` à 0 après migration vers Tailwind CSS 4.
- CI GitHub Actions et ce README.
