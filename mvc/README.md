# TP PHP - Version 2 MVC

Cette deuxieme version organise le projet selon le modele MVC.

## Structure

- `index.php` : front controller
- `config/database.php` : connexion PDO
- `models/` : acces aux donnees
- `controllers/` : logique applicative
- `views/` : affichage HTML
- `assets/style.css` : styles

## Lancer avec XAMPP

1. Copier le dossier `mvc` dans `C:\xampp\htdocs\igl\mvc`
2. Demarrer `Apache` et `MySQL`
3. Ouvrir :

```text
http://localhost/igl/mvc/index.php
```

## Routes utilisees

- Liste des articles : `index.php?action=liste`
- Detail d'un article : `index.php?action=detail&id=1`
- Filtre par categorie : `index.php?action=liste&categorie=1`
