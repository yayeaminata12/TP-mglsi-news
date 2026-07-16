<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header class="masthead">
    <div class="wrap">
        <div class="masthead-top">
            <span>Dakar, Sénégal</span>
            <span><?= date('d F Y') ?></span>
        </div>
        <h1><a href="/index.php">MGLSI News</a></h1>
        <div class="tagline">L'actualité en une page</div>
    </div>
</header>

<?php if (isset($categories)): ?>
<nav class="categories">
    <a href="/index.php" class="<?= $categorieFiltre === null ? 'active' : '' ?>">Toutes</a>
    <?php foreach ($categories as $cat): ?>
        <a href="/index.php?categorie=<?= $cat['id'] ?>"
           class="<?= $categorieFiltre === (int)$cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['libelle']) ?>
        </a>
    <?php endforeach; ?>
</nav>
<?php endif; ?>

<main class="wrap">
