# Projet VIKING - Mini CRUD (XAMPP + Jira + GitHub)

## Installation rapide (XAMPP)
1. Copier le dossier `crud-app` dans `C:\xampp\htdocs\` (Windows) ou `/opt/lampp/htdocs/` (Linux).
2. Démarrer **Apache** et **MySQL** dans le panneau XAMPP.
3. Ouvrir `http://localhost/phpmyadmin`, cliquer sur **Importer**, choisir `database.sql`, valider.
4. Ouvrir `http://localhost/crud-app/` dans le navigateur.

## Structure du projet
```
crud-app/
├── config/db.php    -> connexion à la base
├── index.php        -> READ (liste des produits)
├── create.php        -> CREATE (ajouter un produit)
├── edit.php           -> UPDATE (modifier un produit)
├── delete.php         -> DELETE (supprimer un produit)
└── database.sql       -> script SQL à importer
```
