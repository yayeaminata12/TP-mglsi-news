<div class="article-page">
    <a href="/index.php" class="back-link">← Retour aux articles</a>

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
