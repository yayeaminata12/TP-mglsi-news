<?php
require 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $pdo->prepare(
    "SELECT Article.*, Categorie.libelle AS categorie_libelle
     FROM Article
     JOIN Categorie ON Article.categorie = Categorie.id
     WHERE Article.id = ?"
);
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $article ? htmlspecialchars($article['titre']) . ' — MGLSI News' : 'Article introuvable' ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="masthead">
    <div class="wrap">
        <div class="masthead-top">
            <span>Dakar, Sénégal</span>
            <span><?= date('d F Y') ?></span>
        </div>
        <h1><a href="index.php">MGLSI News</a></h1>
        <div class="tagline">L'actualité en une page</div>
    </div>
</header>

<main class="wrap">
<div class="article-page">
    <a href="index.php" class="back-link">← Retour aux articles</a>

    <?php if (!$article): ?>
        <p class="empty">Cet article n'existe pas ou a été supprimé.</p>
    <?php else: ?>
        <span class="tag cat-<?= $article['categorie'] ?>">
            <?= htmlspecialchars($article['categorie_libelle']) ?>
        </span>
        <h1><?= htmlspecialchars($article['titre']) ?></h1>
        <div class="article-meta">
            <span>Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?></span>
            <span>· Modifié le <?= date('d/m/Y à H:i', strtotime($article['dateModification'])) ?></span>
        </div>
        <div class="article-body">
            <?php foreach (explode("\n", trim($article['contenu'])) as $paragraphe): ?>
                <?php if (trim($paragraphe) !== ''): ?>
                    <p><?= htmlspecialchars($paragraphe) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</main>

<footer>
    <div class="wrap">MGLSI News — Projet académique — Version simple (PHP procédural + PDO)</div>
</footer>

</body>
</html>
