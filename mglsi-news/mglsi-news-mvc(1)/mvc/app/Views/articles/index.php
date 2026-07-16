<?php
function extrait(string $texte, int $longueur = 140): string {
    $texte = strip_tags($texte);
    return mb_strlen($texte) > $longueur ? mb_substr($texte, 0, $longueur) . '…' : $texte;
}
?>

<?php if (empty($articles)): ?>
    <p class="empty">Aucun article dans cette catégorie pour le moment.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($articles as $article): ?>
            <article class="card">
                <span class="tag cat-<?= $article['categorie'] ?>">
                    <?= htmlspecialchars($article['categorie_libelle']) ?>
                </span>
                <h2><a href="/index.php?route=article&id=<?= $article['id'] ?>"><?= htmlspecialchars($article['titre']) ?></a></h2>
                <p class="excerpt"><?= htmlspecialchars(extrait($article['contenu'])) ?></p>
                <div class="meta"><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
