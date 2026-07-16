<?php

function getDatabaseConnection(): PDO
{
    $host = '127.0.0.1';
    $dbname = 'mglsi_news';
    $username = 'root';
    $password = '';

    try {
        return new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (PDOException $e) {
        exit('Erreur de connexion a la base de donnees : ' . $e->getMessage());
    }
}
