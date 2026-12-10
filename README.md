# Community Library — sf7pack.07.12.2026

Application fil rouge de la formation Symfony : le catalogue d'une bibliothèque de quartier (livres, auteurs, genres) avec une petite partie admin pour créer et modifier des livres.

Symfony 7.4 · PHP ≥ 8.2 · Doctrine ORM · Twig · AssetMapper · Foundry (fixtures) · SQLite

---

## 1. Prérequis

| Outil | Vérifier avec |
|---|---|
| PHP 8.2 ou plus, avec l'extension `pdo_sqlite` | `php -v` et `php -m \| grep -i sqlite` |
| Composer | `composer -V` |
| Symfony CLI (recommandé) | `symfony version` |
| Git | `git --version` |

> Pas besoin de Docker ni de PostgreSQL : en local, on travaille avec **SQLite** (un simple fichier dans `var/`).

---

## 2. Installation (≈ 5 minutes)

```bash
# 1. Récupérer le projet
git clone https://github.com/samanheeralall/sf7pack.07.12.2026.git
cd sf7pack.07.12.2026

# 2. Installer les dépendances PHP (et les assets JS via importmap)
composer install

# 3. Configurer la base SQLite (fichier .env.local, non versionné)
echo 'DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db"' > .env.local

# 4. Créer les tables
php bin/console doctrine:migrations:migrate -n

# 5. Charger les données de démo (30 livres, 15 auteurs, 5 genres)
php bin/console foundry:load-fixtures catalog -n

# 6. Lancer le serveur
symfony serve -d          # ou : php -S 127.0.0.1:8000 -t public
```

Ouvrir ensuite l'URL affichée (en général <https://127.0.0.1:8000>).

### ⚠️ Pièges à éviter

- **Ne saute pas l'étape 3.** Le fichier `.env` versionné pointe vers PostgreSQL, alors que les migrations sont écrites pour SQLite. Sans `.env.local`, les migrations échouent.
- **N'exécute pas `doctrine:database:create`** : avec SQLite, cette commande renvoie l'erreur *« not supported by platform »*. C'est normal, car le fichier de base est créé automatiquement par la migration.
- **`foundry:load-fixtures` vide la base avant de la remplir.** Les livres que tu as créés à la main via l'admin disparaissent. Pour ajouter les fixtures sans rien effacer, utilise `--append`.

---

## 3. Les pages de l'application

| URL | Route | Ce qu'on y trouve |
|---|---|---|
| `/` | `app_main_index` | Accueil |
| `/about` | `app_main_about` | À propos |
| `/contact` | `app_main_contact` | Contact |
| `/books` | `app_book_index` | Liste des livres (lus en base) |
| `/books/{id}` | `app_book_show` | Détail d'un livre (404 si l'id n'existe pas) |
| `/authors` | `app_author_index` | Liste des auteurs avec leur nombre de livres |
| `/authors/{id}` | `app_author_show` | Détail d'un auteur et ses livres |
| `/admin/books/new` | `app_admin_book_new` | Formulaire de création d'un livre |
| `/admin/books/{id}/edit` | `app_admin_book_edit` | Formulaire de modification (aussi accessible via le bouton *Edit* sur la page d'un livre) |

Pour retrouver cette liste à tout moment : `php bin/console debug:router`.

> L'admin n'est **pas encore protégée**. La règle `access_control` de `config/packages/security.yaml` est commentée, et la sécurité sera traitée plus tard dans la formation.

---

## 4. Le modèle de données

```
Author  ◄── ManyToMany ──►  Book  ◄── ManyToMany ──►  Genre
(name, biography)            (title, isbn, summary,        (name)
                              publicationDate, available,
                              language, coverUrl)
```

- `Book` est le côté propriétaire des deux relations (`inversedBy`), donc les tables de jointure s'appellent `book_author` et `book_genre`.
- Le genre *Cookbooks* n'a volontairement aucun livre : il sert à observer une relation vide.

---

## 5. Où trouver quoi

```
src/
├── Controller/
│   ├── MainController.php          pages statiques
│   ├── BookController.php          catalogue public (index, show)
│   ├── AuthorController.php        auteurs (index, show)
│   └── Admin/BookController.php    admin : new et edit, une action chacune
├── Entity/                          Book, Author, Genre
├── Repository/                      requêtes personnalisées (jointures anti N+1)
├── Form/BookType.php                formulaire de livre
├── Factory/                         factories Foundry
└── Story/LibraryCatalogStory.php    fixture « catalog »
fixtures/book_fixtures.php           données brutes des 30 livres
migrations/                          historique du schéma
templates/                           vues Twig (base, main/, book/, author/, admin/book/)
assets/styles/app.css                styles (servis par AssetMapper, pas de build)
```

---

## 6. Rattraper ce qu'on a déjà fait

Chaque exercice correspond à un commit. Pour suivre la progression :

```bash
git log --oneline --reverse
```

Dans l'ordre : création du `MainController` → templates et styles → pages dynamiques → entité `Book` → migrations → fixtures avec Foundry → relation Genre–Book → relation Author–Book → correction du N+1 → formulaire `BookType` avec new et edit → refacto du `BookController` (lecture en base).

Pour voir le détail d'un exercice : `git show <hash>`.

---

## 7. Commandes utiles

```bash
php bin/console debug:router                     # liste des routes
php bin/console doctrine:migrations:status       # état des migrations
php bin/console dbal:run-sql "SELECT * FROM book LIMIT 5"
php bin/console make:entity / make:form / make:controller   # générateurs (MakerBundle)
php bin/console lint:twig templates              # vérifier la syntaxe des templates
php bin/console cache:clear
```

En mode dev, la **Web Debug Toolbar** s'affiche en bas de chaque page. L'onglet *Doctrine* indique le nombre de requêtes SQL exécutées, ce qui est pratique pour repérer un N+1.

---

## 8. En cas de souci

| Symptôme | Solution |
|---|---|
| `could not find driver` | Installer ou activer l'extension `pdo_sqlite` dans le `php.ini` |
| `Connection refused` / erreur PostgreSQL | Le `.env.local` manque (voir étape 3) |
| `no such table: book` | Lancer les migrations (étape 4) |
| La page `/books` est vide | Charger les fixtures (étape 5) |
| Le CSS ne s'applique pas | `php bin/console importmap:install` puis `cache:clear` |
