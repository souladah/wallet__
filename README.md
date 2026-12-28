# Money Tracker

Application web en PHP et MySQL pour gérer ses revenus et ses dépenses.

## Fonctionnalités

- Inscription, connexion et déconnexion
- Ajout, modification, suppression et liste des revenus et des dépenses
- Gestion des catégories
- Tableau de bord : totaux, solde et mois en cours
- Filtre par catégorie et par période, tri par date ou montant

## Technologies

PHP 8.2 (PDO), MySQL 8, Apache, HTML et Docker Compose.

## Installation

Il faut avoir Docker Desktop installé et démarré.

**1.** Créer un fichier `.env` à la racine du projet :

```env
APP_PORT=8080
MYSQL_ROOT_PASSWORD=root
MYSQL_DATABASE=money_tracker
DB_HOST=db
DB_USER=root
```

**2.** Lancer les conteneurs :

```bash
docker compose up -d --build
```

**3.** Attendre environ 30 secondes, puis créer les tables (une seule fois) :

```bash
docker compose cp sql/schema.sql db:/schema.sql
docker compose exec db mysql -uroot -proot --default-character-set=utf8mb4 -e "source /schema.sql"
```

**4.** (Facultatif) Ajouter les données de test :

```bash
docker compose cp sql/data.sql db:/data.sql
docker compose exec db mysql -uroot -proot --default-character-set=utf8mb4 -e "source /data.sql"
```

**5.** Ouvrir http://localhost:8080

## Comptes de test

| Email | Mot de passe |
|---|---|
| salma@test.ma | password |
| youssef@test.ma | password |

## Structure

| Fichier ou dossier | Rôle |
|---|---|
| `register.php`, `login.php`, `logout.php` | Authentification |
| `dashboard.php` | Statistiques |
| `incomes.php`, `expenses.php` | Listes, filtres et tri |
| `addincome.php`, `addexpense.php` | Ajout |
| `edit_*.php`, `delete_*.php` | Modification et suppression |
| `categories.php`, `add_category.php` | Catégories |
| `config/db.php` | Connexion à la base |
| `includes/auth.php` | Protection des pages |
| `sql/` | Tables et données de test |
| `docs/` | ERD et diagramme de cas d'utilisation |

## Arrêter le projet

```bash
docker compose down
```