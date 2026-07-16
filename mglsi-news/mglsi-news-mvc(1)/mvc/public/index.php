<?php

// Autoload simple (pas de Composer requis pour ce projet académique)
spl_autoload_register(function (string $class) {
    // App\Models\Article  ->  app/Models/Article.php
    $chemin = __DIR__ . '/../' . str_replace(['App\\', '\\'], ['app/', '/'], $class) . '.php';
    if (file_exists($chemin)) {
        require $chemin;
    }
});

use App\Controllers\ArticleController;

$route = $_GET['route'] ?? 'home';

$controller = new ArticleController();

switch ($route) {
    case 'article':
        $controller->show();
        break;

    case 'home':
    default:
        $controller->index();
        break;
}
