# MoviePlatform

Projet PHP réalisé par Kylian Tocqueville et Vlad Shpakov dans le cadre de la formation SUPINFO.

MoviePlatform permet de découvrir, rechercher et acheter des films.

## Technologies utilisées

- PHP 8
- MariaDB / MySQL
- HTML et CSS

## Installation

1. Exécuter le script `Database/movieplatform.sql` sur un serveur MariaDB/MySQL.
2. Adapter si nécessaire les paramètres de connexion dans `Includes/database.php`.
   Par défaut, le projet utilise la configuration locale de XAMPP :  
   $user = 'root';
   $pass = '';
   Cette configuration est prévue pour les tests en local. Pour un environnement de production, il est recommandé d'utiliser un utilisateur dédié avec des droits limités.
3. Lancer le serveur PHP depuis le dossier du projet :

   php -S localhost:8000

4. Ouvrir `http://localhost:8000` dans un navigateur.

Le script SQL crée la base de données, les tables et les données nécessaires au fonctionnement du site.

## Organisation du projet avec Git et GitHub

Nous avons utilisé Git et GitHub pour travailler en équipe.

Le développement a été organisé avec plusieurs branches
(account, movies, develop), puis les modifications ont été
fusionnées dans la branche main.

Dépôt GitHub : https://github.com/kylian-supinfo/movies-shop