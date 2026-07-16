<?php

class Article
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(?int $categorieId = null): array
    {
        $sql = '
            SELECT
                Article.id,
                Article.titre,
                Article.contenu,
                Article.dateCreation,
                Article.dateModification,
                Categorie.id AS categorie_id,
                Categorie.libelle AS categorie_libelle
            FROM Article
            INNER JOIN Categorie ON Categorie.id = Article.categorie
        ';

        if ($categorieId !== null) {
            $sql .= ' WHERE Categorie.id = :categorieId';
        }

        $sql .= ' ORDER BY Article.dateCreation DESC, Article.id DESC';

        $statement = $this->pdo->prepare($sql);

        if ($categorieId !== null) {
            $statement->bindValue(':categorieId', $categorieId, PDO::PARAM_INT);
        }

        $statement->execute();

        return $statement->fetchAll();
    }

    public function getById(int $id): ?array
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
            WHERE Article.id = :id
        ';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        $article = $statement->fetch();

        return $article ?: null;
    }
}
