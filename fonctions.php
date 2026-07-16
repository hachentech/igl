<?php

require_once __DIR__ . '/connexion.php';

function recupererCategories(PDO $pdo): array
{
    $sql = 'SELECT id, libelle FROM Categorie ORDER BY libelle ASC';
    $statement = $pdo->query($sql);

    return $statement->fetchAll();
}

function recupererArticles(PDO $pdo, ?int $categorieId = null): array
{
    $sql = '
        SELECT
            Article.id,
            Article.titre,
            Article.contenu,
            Article.dateCreation,
            Categorie.libelle AS categorie_libelle,
            Categorie.id AS categorie_id
        FROM Article
        INNER JOIN Categorie ON Categorie.id = Article.categorie
    ';

    if ($categorieId !== null) {
        $sql .= ' WHERE Categorie.id = :categorieId';
    }

    $sql .= ' ORDER BY Article.dateCreation DESC, Article.id DESC';

    $statement = $pdo->prepare($sql);

    if ($categorieId !== null) {
        $statement->bindValue(':categorieId', $categorieId, PDO::PARAM_INT);
    }

    $statement->execute();

    return $statement->fetchAll();
}

function recupererArticleParId(PDO $pdo, int $articleId): ?array
{
    $sql = '
        SELECT
            Article.id,
            Article.titre,
            Article.contenu,
            Article.dateCreation,
            Article.dateModification,
            Categorie.libelle AS categorie_libelle
        FROM Article
        INNER JOIN Categorie ON Categorie.id = Article.categorie
        WHERE Article.id = :articleId
    ';

    $statement = $pdo->prepare($sql);
    $statement->bindValue(':articleId', $articleId, PDO::PARAM_INT);
    $statement->execute();

    $article = $statement->fetch();

    return $article ?: null;
}

function tronquerTexte(string $texte, int $limite = 200): string
{
    $texteNettoye = trim(strip_tags($texte));

    if (mb_strlen($texteNettoye) <= $limite) {
        return $texteNettoye;
    }

    return mb_substr($texteNettoye, 0, $limite) . '...';
}
