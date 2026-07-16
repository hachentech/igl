<?php

class Categorie
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = 'SELECT id, libelle FROM Categorie ORDER BY libelle ASC';
        $statement = $this->pdo->query($sql);

        return $statement->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $sql = 'SELECT id, libelle FROM Categorie WHERE id = :id';
        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        $categorie = $statement->fetch();

        return $categorie ?: null;
    }
}
