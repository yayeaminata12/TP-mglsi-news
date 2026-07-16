# MGLSI News — Version simple (PHP procédural)

## Structure
```
simple/
├── config.php        → connexion PDO à la base
├── index.php          → liste des articles + filtre par catégorie
├── article.php        → détail d'un article
├── assets/style.css
└── mglsi_news.sql
```

## Installation
1. Importer `mglsi_news.sql` dans MySQL/MariaDB (phpMyAdmin ou `mysql -u root -p < mglsi_news.sql`).
2. Ouvrir `config.php` et vérifier `$db_user` / `$db_pass` (par défaut `root` / vide).
3. Lancer un serveur PHP depuis le dossier `simple/` :
   ```
   php -S localhost:8000
   ```
4. Ouvrir http://localhost:8000

## Fonctionnement
- `index.php` liste tous les articles (les plus récents en premier) et permet de filtrer par catégorie via le menu.
- `article.php?id=X` affiche le détail d'un article.
- Toutes les requêtes SQL utilisent PDO avec des requêtes préparées.
