<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Article.php';
require_once __DIR__ . '/models/Categorie.php';
require_once __DIR__ . '/controllers/ArticleController.php';

$pdo = getDatabaseConnection();
$articleModel = new Article($pdo);
$categorieModel = new Categorie($pdo);
$controller = new ArticleController($articleModel, $categorieModel);

$action = $_GET['action'] ?? 'liste';

if ($action === 'detail') {
    $controller->detail();
    exit;
}

$controller->liste();
