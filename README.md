# Money Tracker

Petit projet PHP debutant pour suivre des revenus et des depenses.

## Structure simple

- `*.php` a la racine : les pages visibles du site.
- `config/db.php` : connexion a la base de donnees.
- `includes/auth.php` : verification de connexion.
- `sql/` : scripts de creation de la base.
- `docs/` : documents du projet.
- `compose.yaml` et `dockerfile` : lancement du projet avec Docker.

## Pages principales

- `register.php` : inscription.
- `login.php` : connexion.
- `dashboard.php` : accueil apres connexion.
- `incomes.php` et `expenses.php` : listes.
- `addincome.php` et `addexpense.php` : ajout.
- `edit_income.php` et `edit_expense.php` : modification.
- `delete_income.php` et `delete_expense.php` : suppression.

## Principe important

Chaque page PHP peut contenir :

1. le PHP qui lit ou enregistre les donnees ;
2. le HTML affiche dans la page.

Les fichiers `config/db.php` et `includes/auth.php` sont reutilises par plusieurs pages avec `require_once`.

## Lancer le projet

Depuis la racine du projet :

```powershell
docker compose up --build
```

Puis ouvrir `http://localhost:8080`.
