<?php

class ArticleController
{
    private Article $articleModel;
    private Categorie $categorieModel;

    public function __construct(Article $articleModel, Categorie $categorieModel)
    {
        $this->articleModel = $articleModel;
        $this->categorieModel = $categorieModel;
    }

    public function liste(): void
    {
        $categorieId = null;

        if (isset($_GET['categorie']) && ctype_digit($_GET['categorie'])) {
            $categorieId = (int) $_GET['categorie'];
        }

        $categories = $this->categorieModel->getAll();
        $articles = $this->articleModel->getAll($categorieId);
        $categorieActive = $categorieId !== null ? $this->categorieModel->getById($categorieId) : null;
        $pageTitle = $categorieActive ? 'Actualites - ' . $categorieActive['libelle'] : 'Actualites MGLSI MVC';

        require __DIR__ . '/../views/articles/liste.php';
    }

    public function detail(): void
    {
        $articleId = 0;

        if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
            $articleId = (int) $_GET['id'];
        }

        $article = $articleId > 0 ? $this->articleModel->getById($articleId) : null;
        $pageTitle = $article ? $article['titre'] : 'Article introuvable';

        require __DIR__ . '/../views/articles/detail.php';
    }
}
