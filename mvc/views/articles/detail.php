<?php require __DIR__ . '/../layout/header.php'; ?>
<main class="container detail-page">
    <p><a class="back-link" href="index.php?action=liste">← Retour a la liste</a></p>

    <?php if (!$article): ?>
        <section class="panel">
            <h2>Article introuvable</h2>
            <p>L'article demande n'existe pas ou l'identifiant est invalide.</p>
        </section>
    <?php else: ?>
        <article class="panel detail-article">
            <span class="pill">
                <?= htmlspecialchars($article['categorie_libelle'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <h2><?= htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="meta">
                Cree le <?= date('d/m/Y H:i', strtotime($article['dateCreation'])) ?>
                |
                Modifie le <?= date('d/m/Y H:i', strtotime($article['dateModification'])) ?>
            </p>
            <div class="content">
                <?= nl2br(htmlspecialchars($article['contenu'], ENT_QUOTES, 'UTF-8')) ?>
            </div>
        </article>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../layout/footer.php'; ?>
