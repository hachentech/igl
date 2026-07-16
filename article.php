<?php

require_once __DIR__ . '/fonctions.php';

$articleId = 0;

if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $articleId = (int) $_GET['id'];
}

$article = $articleId > 0 ? recupererArticleParId($pdo, $articleId) : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $article ? htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') : 'Article introuvable' ?>
    </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="conteneur page-detail">
        <p><a class="retour" href="index.php">← Retour a la liste des articles</a></p>

        <?php if (!$article): ?>
            <section class="bloc">
                <h1>Article introuvable</h1>
                <p>L'article demande n'existe pas ou l'identifiant est invalide.</p>
            </section>
        <?php else: ?>
            <article class="bloc article-detail">
                <span class="badge">
                    <?= htmlspecialchars($article['categorie_libelle'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                <h1><?= htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="date">
                    Cree le <?= date('d/m/Y H:i', strtotime($article['dateCreation'])) ?>
                    |
                    Modifie le <?= date('d/m/Y H:i', strtotime($article['dateModification'])) ?>
                </p>
                <div class="contenu-article">
                    <?= nl2br(htmlspecialchars($article['contenu'], ENT_QUOTES, 'UTF-8')) ?>
                </div>
            </article>
        <?php endif; ?>
    </main>
</body>
</html>
