# TP PHP - Version 1

Cette premiere version du projet utilise uniquement des fichiers PHP, HTML et CSS a la racine du projet.

## Fichiers

- `connexion.php` : connexion a la base MySQL avec PDO
- `fonctions.php` : requetes SQL et fonctions utilitaires
- `index.php` : page d'accueil avec liste des articles et filtre par categorie
- `article.php` : detail d'un article
- `style.css` : mise en forme

## Base de donnees

1. Creer la base a partir du fichier `mglsi_news.sql`
2. Verifier que MySQL contient :
   - base : `mglsi_news`
   - utilisateur : `mglsi_user`
   - mot de passe : `passer`

## Lancer le projet

Depuis la racine du projet :

```bash
php -S localhost:8000
```

Puis ouvrir :

`http://localhost:8000/index.php`
