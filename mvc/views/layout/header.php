<?php

if (!isset($pageTitle)) {
    $pageTitle = 'Site MVC';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="hero">
        <div class="container">
            <p class="eyebrow">TP Ingenierie Logicielle</p>
            <h1>Version MVC du site d'actualites</h1>
            <p class="subtitle">
                Cette version separe les modeles, les vues et le controleur
                pour organiser le code plus proprement.
            </p>
        </div>
    </header>
