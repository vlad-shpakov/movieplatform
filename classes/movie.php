<?php

// Inclure le fichier de connexion a la base de donnees
require_once __DIR__ . '/../Includes/database.php';

// Classe qui permet de gérer les films dans la BD
class Movie {
    private $pdo;
// Connexion a la base de donneés pendant de la création de l'objet
    public function __construct()
    {
        $this->pdo = getDbConnection();
     }
// Récuperé les films depuis de la BD
    public function getAll() {
        $stmt = $this->pdo->prepare("SELECT * FROM movies ORDER BY id_movies DESC");
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Récupere un film a partir de son ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM movies WHERE id_movies = :id");
        $stmt->bindParam(':id' , $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

      // Récupere un realisateur d'un film
    public function getDirectorByMovieId($id) {
        $stmt = $this->pdo->prepare
        ("SELECT directors.id_directors, directors.name FROM directors JOIN movie_directors 
          ON directors.id_directors = movie_directors.id_directors
          WHERE movie_directors.id_movies = :id");
        $stmt->bindParam(':id' , $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

      // Récupere les films par réalisateur
    public function getByDirector($id) {
        $stmt = $this->pdo->prepare
        ("SELECT movies.* FROM movies JOIN movie_directors 
          ON movies.id_movies = movie_directors.id_movies
          WHERE movie_directors.id_directors = :id");
        $stmt->bindParam(':id' , $id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    // Récupere les acteurs d'un film
    public function getActorsByMovieId($id) {
        $stmt = $this->pdo->prepare
        ("SELECT actors.name FROM actors JOIN movie_actors 
          ON actors.id_actors = movie_actors.id_actors
          WHERE movie_actors.id_movies = :id");
        $stmt->bindParam(':id' , $id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Récupere les films d'une catégorie
    public function getByCategory($id) {
        $stmt = $this->pdo->prepare
        ("SELECT movies.* FROM movies JOIN movie_categories 
          ON movies.id_movies = movie_categories.id_movies
          WHERE movie_categories.id_categories = :id");
        $stmt->bindParam(':id' , $id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Recherche des films par titre ou par réalisateur
     public function search($searchText) {
        $typing = '%' . $searchText . '%';
        $stmt = $this->pdo->prepare("SELECT movies.* FROM movies 
        JOIN movie_directors ON movies.id_movies = movie_directors.id_movies
        JOIN directors ON movie_directors.id_directors = directors.id_directors
        WHERE movies.title LIKE :title
        OR directors.name LIKE :director");
        $stmt->bindParam(':title', $typing);
        $stmt->bindParam(':director', $typing);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}
