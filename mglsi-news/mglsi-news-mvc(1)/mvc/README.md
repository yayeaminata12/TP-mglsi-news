# MGLSI News — Version MVC

## Structure
```
mvc/
├── config/database.php              → paramètres de connexion
├── app/
│   ├── Core/Database.php            → connexion PDO (singleton)
│   ├── Models/Article.php           → accès aux données Article
│   ├── Models/Categorie.php         → accès aux données Categorie
│   ├── Controllers/ArticleController.php
│   └── Views/
│       ├── layout/header.php & footer.php
│       └── articles/index.php & show.php
├── public/
│   ├── index.php                    → contrôleur frontal (routeur)
│   └── assets/style.css
└── mglsi_news.sql
```

## Principe MVC
- **Modèle** (`app/Models`) : interroge la base via PDO, ne connaît rien du HTML.
- **Vue** (`app/Views`) : affiche les données reçues, ne contient aucune requête SQL.
- **Contrôleur** (`app/Controllers`) : reçoit la requête, appelle le modèle, transmet les données à la vue.
- `public/index.php` est le **point d'entrée unique** (front controller) : il route les requêtes vers la bonne action du contrôleur selon le paramètre `?route=`.

## Installation
1. Importer `mglsi_news.sql` dans MySQL/MariaDB.
2. Ouvrir `config/database.php` et vérifier `user` / `pass`.
3. Le **document root** du serveur doit pointer vers le dossier `public/` (c'est lui qui contient `index.php` et `assets/`). Depuis le dossier `mvc/` :
   ```
   php -S localhost:8000 -t public
   ```
4. Ouvrir http://localhost:8000

## Routes
| URL                                   | Action                          |
|----------------------------------------|----------------------------------|
| `/index.php`                          | Liste de tous les articles      |
| `/index.php?categorie=2`              | Liste filtrée par catégorie     |
| `/index.php?route=article&id=3`       | Détail de l'article n°3         |
