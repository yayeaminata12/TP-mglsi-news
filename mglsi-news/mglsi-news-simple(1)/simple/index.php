<?php
require 'config.php';

// Récupération des catégories pour le menu de filtre
$categories = $pdo->query("SELECT * FROM Categorie ORDER BY libelle")->fetchAll();

// Filtre optionnel par catégorie via ?categorie=ID
$categorieFiltre = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;

if ($categorieFiltre) {
    $stmt = $pdo->prepare(
        "SELECT Article.*, Categorie.libelle AS categorie_libelle
         FROM Article
         JOIN Categorie ON Article.categorie = Categorie.id
         WHERE Categorie.id = ?
         ORDER BY dateCreation DESC"
    );
    $stmt->execute([$categorieFiltre]);
} else {
    $stmt = $pdo->query(
        "SELECT Article.*, Categorie.libelle AS categorie_libelle
         FROM Article
         JOIN Categorie ON Article.categorie = Categorie.id
         ORDER BY dateCreation DESC"
    );
}
$articles = $stmt->fetchAll();

function extrait(string $texte, int $longueur = 140): string {
    $texte = strip_tags($texte);
    return mb_strlen($texte) > $longueur ? mb_substr($texte, 0, $longueur) . '…' : $texte;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="masthead">
    <div class="wrap">
        <div class="masthead-top">
            <span>Dakar, Sénégal</span>
            <span><?= date('d F Y') ?></span>
        </div>
        <h1>MGLSI News</h1>
        <div class="tagline">L'actualité en une page</div>
    </div>
</header>

<nav class="categories">
    <a href="index.php" class="<?= $categorieFiltre === null ? 'active' : '' ?>">Toutes</a>
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?categorie=<?= $cat['id'] ?>"
           class="<?= $categorieFiltre === (int)$cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['libelle']) ?>
        </a>
    <?php endforeach; ?>
</nav>

<main class="wrap">
    <?php if (empty($articles)): ?>
        <p class="empty">Aucun article dans cette catégorie pour le moment.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($articles as $article): ?>
                <article class="card">
                    <span class="tag cat-<?= $article['categorie'] ?>">
                        <?= htmlspecialchars($article['categorie_libelle']) ?>
                    </span>
                    <h2><a href="article.php?id=<?= $article['id'] ?>"><?= htmlspecialchars($article['titre']) ?></a></h2>
                    <p class="excerpt"><?= htmlspecialchars(extrait($article['contenu'])) ?></p>
                    <div class="meta"><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    <div class="wrap">MGLSI News — Projet académique — Version simple (PHP procédural + PDO)</div>
</footer>

</body>
</html>
