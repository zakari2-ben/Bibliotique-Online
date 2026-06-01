# Bibliotheque Online

Bibliotheque Online est une application web de gestion et de consultation de livres construite avec Laravel. Le projet couvre les besoins principaux d'une bibliotheque numerique: authentification, roles, catalogue public, administration des livres, recherche avancee, tags, API REST, emails de confirmation et tests navigateur avec Laravel Dusk.

## Sommaire

- [Fonctionnalites](#fonctionnalites)
- [Stack technique](#stack-technique)
- [Installation](#installation)
- [Configuration](#configuration)
- [Base de donnees et seeders](#base-de-donnees-et-seeders)
- [Comptes par defaut](#comptes-par-defaut)
- [Utilisation](#utilisation)
- [API REST](#api-rest)
- [Tests](#tests)
- [Structure du projet](#structure-du-projet)
- [Securite](#securite)
- [Depannage](#depannage)

## Fonctionnalites

### Application web

- Authentification complete avec Laravel Breeze: inscription, connexion, deconnexion, mot de passe oublie et gestion du profil.
- Gestion des roles avec un middleware `admin` pour proteger les operations sensibles.
- Catalogue public des livres avec pagination, details, images de couverture et categorie.
- CRUD admin des livres: creation, modification, suppression, validation et upload de couverture.
- Gestion des tags via une relation many-to-many entre `books` et `tags`.
- Recherche avancee par titre, description ou auteur.
- Filtres par categorie, type et tags.
- Tri des livres par date, prix ou titre.
- Pages publiques: accueil, contact et a propos.
- Interface responsive avec Blade, Tailwind CSS, Alpine.js et Vite.
- Localisation basique en francais et anglais via `/lang/{locale}`.

### Fonctionnalites metier ajoutees

- Simulation d'achat d'un livre depuis la fiche detail.
- Envoi d'un email de confirmation d'achat avec numero de commande, prix, date et informations client.
- Ressource JSON dediee pour les livres via `BookResource`.
- API protegee par Laravel Sanctum pour les operations authentifiees.
- Donnees de demo: 40 livres generes avec factory, tags disponibles et compte administrateur.
- Tests navigateur Dusk pour verifier la creation reelle d'un livre depuis l'interface.

## Stack technique

| Couche | Technologie |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Auth web | Laravel Breeze |
| Auth API | Laravel Sanctum |
| Frontend | Blade, Tailwind CSS, Alpine.js, Livewire |
| Build | Vite |
| Base de donnees | SQLite par defaut, compatible MySQL/MariaDB |
| Tests | PHPUnit, Laravel Dusk |
| Outils dev | Laravel Pint, Pail, Tinker |

## Installation

```bash
git clone <url-du-repository>
cd "03 bibliotique-online"
composer install
npm install
```

Copier le fichier d'environnement:

```bash
cp .env.example .env
```

Sur Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Generer la cle de l'application:

```bash
php artisan key:generate
```

Creer le fichier SQLite si necessaire:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Executer les migrations:

```bash
php artisan migrate
```

Installer les donnees de demo principales:

```bash
php artisan db:seed
```

Installer les tags et les associer aux livres:

```bash
php artisan db:seed --class=TagSeeder
```

Compiler les assets:

```bash
npm run build
```

Lancer l'application:

```bash
php artisan serve
```

Application locale:

```text
http://localhost:8000
```

## Configuration

Configuration recommandee pour le developpement avec SQLite:

```env
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite
```

Configuration possible avec MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque_online
DB_USERNAME=root
DB_PASSWORD=
```

Pour l'envoi d'emails, configurer les variables `MAIL_*` dans `.env`. En environnement de test, le mailer peut rester sur `array`.

## Base de donnees et seeders

Les migrations creent notamment:

- `users`: utilisateurs avec role `user` ou `admin`.
- `books`: catalogue des livres avec designation, description, type, langue, editeur, categorie, prix, auteur, annee et couverture.
- `tags`: etiquettes applicables aux livres.
- `book_tag`: table pivot many-to-many entre livres et tags.
- `personal_access_tokens`: tokens Laravel Sanctum pour l'API.

Seeders disponibles:

| Seeder | Role |
| --- | --- |
| `AdminUserSeeder` | Cree le compte administrateur par defaut |
| `BookSeeder` | Cree 40 livres de demo |
| `TagSeeder` | Cree les tags disponibles et les associe aux livres existants |
| `DatabaseSeeder` | Lance le compte admin et les 40 livres de demo |

Commande complete:

```bash
php artisan migrate:fresh --seed
```

Puis, si les tags doivent etre disponibles dans les filtres et formulaires:

```bash
php artisan db:seed --class=TagSeeder
```

## Comptes par defaut

Compte administrateur cree par `AdminUserSeeder`:

| Champ | Valeur |
| --- | --- |
| Email | `admin@biblio.com` |
| Mot de passe | `password123` |
| Role | `admin` |

Important: changer ces identifiants avant toute mise en production.

## Utilisation

### Parcours utilisateur

- Consulter la page d'accueil et les pages publiques.
- Voir la liste des livres sur `/book/index`.
- Ouvrir les details d'un livre via `/books/{id}/details`.
- Rechercher et filtrer les livres par mot-cle, categorie, type ou tags.
- Se connecter pour acceder au profil et simuler un achat.

### Parcours administrateur

- Se connecter avec le compte administrateur.
- Acceder au formulaire de creation via `/book/create`.
- Creer un livre avec titre, auteur, editeur, annee, prix, type, categorie, description, tags et couverture.
- Modifier les informations d'un livre existant.
- Remplacer ou retirer une couverture.
- Supprimer un livre avec confirmation.

### Champs principaux d'un livre

| Champ | Description |
| --- | --- |
| `designation` | Titre du livre, unique |
| `auteur` | Nom de l'auteur |
| `editeur` | Maison d'edition |
| `annee` | Annee ou date associee au livre |
| `prix` | Prix du livre |
| `type` | Texte, Audible, E-book, PDF, Video ou Manga |
| `categorie` | Categorie principale |
| `description` | Resume ou description |
| `cover` | Image de couverture, sinon `default-book.png` |
| `tags` | Tags associes au livre |

## API REST

Les routes API sont declarees dans `routes/api.php`.

### Authentification

| Methode | Endpoint | Protection | Description |
| --- | --- | --- | --- |
| `POST` | `/api/register` | Public | Cree un utilisateur et retourne un token |
| `POST` | `/api/login` | Public | Connecte un utilisateur et retourne un token |
| `POST` | `/api/logout` | Sanctum | Supprime le token courant |

Exemple de login:

```json
{
  "email": "admin@biblio.com",
  "password": "password123",
  "device_name": "postman"
}
```

### Livres

| Methode | Endpoint | Protection | Description |
| --- | --- | --- | --- |
| `GET` | `/api/books` | Public | Liste les livres |
| `GET` | `/api/books/{id}` | Public | Affiche un livre |
| `POST` | `/api/books` | Sanctum | Cree un livre |
| `PUT` | `/api/books/{id}` | Sanctum | Modifie un livre |
| `DELETE` | `/api/books/{id}` | Sanctum | Supprime un livre |

Les reponses utilisent `App\Http\Resources\BookResource` avec une URL complete pour l'image de couverture.

## Tests

### Tests PHPUnit

```bash
php artisan test
```

### Tests navigateur Dusk

Installer ou mettre a jour ChromeDriver si necessaire:

```bash
php artisan dusk:chrome-driver
```

Lancer les tests Dusk:

```bash
php artisan dusk
```

Le test `CreateBookTest` verifie un vrai parcours navigateur:

- creation ou reutilisation d'un administrateur Dusk;
- garantie d'un catalogue de base de 40 livres;
- ouverture du formulaire admin;
- creation d'un nouveau livre depuis l'interface;
- verification du message de succes;
- verification que la base de donnees contient le livre;
- verification que le nombre de livres augmente de 1.

Apres un lancement propre avec les donnees de demo, le catalogue passe de 40 a 41 livres.

## Structure du projet

```text
app/
  Http/
    Controllers/
      Api/
        ApiAuthController.php
        BookApiController.php
      BookController.php
      ProfileController.php
    Middleware/
      IsAdmin.php
    Requests/
      StoreBookRequest.php
      UpdateBookRequest.php
    Resources/
      Bookresource.php
  Livewire/
    BookSearch.php
  Mail/
    BookPurchased.php
  Models/
    Book.php
    Tag.php
    User.php
database/
  factories/
    BookFactory.php
    UserFactory.php
  migrations/
  seeders/
resources/
  lang/
    en/
    fr/
  views/
    auth/
    book/
    emails/
    layouts/
    livewire/
routes/
  api.php
  auth.php
  web.php
tests/
  Browser/
  Feature/
  Unit/
```

## Securite

- Protection CSRF sur les formulaires web.
- Hash des mots de passe via Laravel.
- Validation serveur avec Form Requests pour la creation et la modification des livres.
- Middleware `auth` pour les pages connectees.
- Middleware `admin` pour le CRUD des livres.
- Validation des fichiers de couverture: image uniquement, formats `jpeg`, `png`, `jpg`, `gif`, `svg`, taille maximale 2 Mo.
- API protegee avec tokens Laravel Sanctum.
- Requetes base de donnees via Eloquent ORM.
- Echappement automatique des donnees dans Blade.

## Commandes utiles

```bash
composer run dev
```

Lance en parallele le serveur Laravel, la queue, les logs Pail et Vite.

```bash
npm run dev
```

Lance Vite en mode developpement.

```bash
npm run build
```

Compile les assets pour la production.

```bash
php artisan route:list
```

Affiche toutes les routes web et API.

```bash
php artisan migrate:fresh --seed
```

Reconstruit la base avec les donnees de demonstration.

## Depannage

### Les livres de demo ne sont pas visibles

Executer:

```bash
php artisan migrate:fresh --seed
```

### Les images de couverture ne s'affichent pas

Verifier que le dossier suivant existe:

```text
public/covers
```

Verifier aussi la presence de l'image par defaut:

```text
public/covers/default-book.png
```

### Dusk echoue avec une erreur de connexion

Verifier `APP_URL`:

```env
APP_URL=http://localhost:8000
```

Le fichier `tests/DuskTestCase.php` demarre automatiquement le serveur Laravel sur `127.0.0.1:8000` si aucun serveur n'est deja disponible.

### Erreur de validation lors de la creation d'un livre

Verifier que les champs obligatoires sont presents:

- `designation`
- `auteur`
- `prix`
- `type`
- `categorie`

## Deploiement

Avant un deploiement:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Variables importantes en production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
```

Ne jamais publier le fichier `.env` et changer les identifiants par defaut.

## Licence

Ce projet utilise la licence MIT via le squelette Laravel.
