<?php

require __DIR__ . '/../layout/header.php';

function truncateText(string $text, int $limit = 200): string
{
    $cleanText = trim(strip_tags($text));

    if (mb_strlen($cleanText) <= $limit) {
        return $cleanText;
    }

    return mb_substr($cleanText, 0, $limit) . '...';
}
?>
<main class="container">
    <section class="panel">
        <h2>Categories</h2>
        <nav class="categories">
            <a class="<?= $categorieId === null ? 'active' : '' ?>" href="index.php?action=liste">Toutes</a>
            <?php foreach ($categories as $categorie): ?>
                <a
                    class="<?= $categorieId === (int) $categorie['id'] ? 'active' : '' ?>"
                    href="index.php?action=liste&categorie=<?= (int) $categorie['id'] ?>"
                >
                    <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </section>

    <section class="panel">
        <div class="section-head">
            <h2>Liste des articles</h2>
            <p><?= count($articles) ?> article(s)</p>
        </div>

        <?php if (empty($articles)): ?>
            <div class="empty-state">Aucun article n'est disponible pour cette categorie.</div>
        <?php else: ?>
            <div class="cards">
                <?php foreach ($articles as $article): ?>
                    <article class="card">
                        <span class="pill">
                            <?= htmlspecialchars($article['categorie_libelle'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <h3><?= htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="meta">
                            Publie le <?= date('d/m/Y H:i', strtotime($article['dateCreation'])) ?>
                        </p>
                        <p><?= htmlspecialchars(truncateText($article['contenu']), ENT_QUOTES, 'UTF-8') ?></p>
                        <a class="link" href="index.php?action=detail&id=<?= (int) $article['id'] ?>">
                            Lire la suite
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
