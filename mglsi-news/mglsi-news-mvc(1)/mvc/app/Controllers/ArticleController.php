<?php

namespace App\Controllers;

use App\Models\Article;
use App\Models\Categorie;

class ArticleController
{
    /**
     * Liste des articles, avec filtre optionnel par catégorie.
     */
    public function index(): void
    {
        $categorieFiltre = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;

        $categories = Categorie::findAll();
        $articles = Article::findAll($categorieFiltre);

        $this->render('articles/index', [
            'categories' => $categories,
            'articles' => $articles,
            'categorieFiltre' => $categorieFiltre,
        ]);
    }

    /**
     * Détail d'un article.
     */
    public function show(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $article = Article::find($id);

        if (!$article) {
            http_response_code(404);
        }

        $this->render('articles/show', [
            'article' => $article,
        ]);
    }

    /**
     * Charge une vue en lui injectant des données, entre le header et le footer communs.
     */
    private function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../Views/layout/header.php';
        require __DIR__ . "/../Views/{$view}.php";
        require __DIR__ . '/../Views/layout/footer.php';
    }
}
