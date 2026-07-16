<?php

require_once __DIR__ . '/fonctions.php';

$categorieSelectionnee = null;

if (isset($_GET['categorie']) && ctype_digit($_GET['categorie'])) {
    $categorieSelectionnee = (int) $_GET['categorie'];
}

$categories = recupererCategories($pdo);
$articles = recupererArticles($pdo, $categorieSelectionnee);

$titrePage = 'Actualites MGLSI';

if ($categorieSelectionnee !== null) {
    foreach ($categories as $categorie) {
        if ((int) $categorie['id'] === $categorieSelectionnee) {
            $titrePage = 'Actualites - ' . $categorie['libelle'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="hero">
        <div class="conteneur">
            <p class="sur-titre">TP Ingenierie Logicielle</p>
            <h1>Site d'actualites en PHP simple</h1>
            <p class="intro">
                Premiere version du projet sans architecture MVC, uniquement avec des fichiers PHP,
                HTML et CSS a la racine.
            </p>
        </div>
    </header>

    <main class="conteneur">
        <section class="bloc">
            <h2>Categories</h2>
            <nav class="categories">
                <a class="<?= $categorieSelectionnee === null ? 'actif' : '' ?>" href="index.php">Toutes</a>
                <?php foreach ($categories as $categorie): ?>
                    <a
                        class="<?= $categorieSelectionnee === (int) $categorie['id'] ? 'actif' : '' ?>"
                        href="index.php?categorie=<?= (int) $categorie['id'] ?>"
                    >
                        <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </section>

        <section class="bloc">
            <div class="entete-section">
                <h2>Liste des articles</h2>
                <p><?= count($articles) ?> article(s) trouve(s)</p>
            </div>

            <?php if (empty($articles)): ?>
                <div class="message-vide">
                    Aucun article n'est disponible pour cette categorie.
                </div>
            <?php else: ?>
                <div class="grille-articles">
                    <?php foreach ($articles as $article): ?>
                        <article class="carte-article">
                            <span class="badge">
                                <?= htmlspecialchars($article['categorie_libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <h3><?= htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="date">
                                Publie le <?= date('d/m/Y H:i', strtotime($article['dateCreation'])) ?>
                            </p>
                            <p>
                                <?= htmlspecialchars(tronquerTexte($article['contenu']), ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <a class="lien" href="article.php?id=<?= (int) $article['id'] ?>">Lire la suite</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
