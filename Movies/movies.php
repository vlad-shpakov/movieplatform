<?php
    session_start();
    require_once __DIR__ . '/../classes/movie.php';
    $path = '../';
    include __DIR__ . '/../Includes/header.php';
?>

<main>
    <?php
    // Récupération du film, du réalisateur et des acteurs
        $movie = new Movie();
        $movieDetails = false;

        if(isset($_GET['id']))
            {
            $movieDetails = $movie->getById($_GET['id']);
            $director = $movie->getDirectorByMovieId($_GET['id']);
            $actors = $movie->getActorsByMovieId($_GET['id']);
               
            }

        if (!$movieDetails) {
            echo '<p>Films introuvables.</p>';
        }
        // Affichage des information du film
        else {
            echo '<div class="movie-details">';
            echo '<img class="movie-poster" src="../' . htmlspecialchars($movieDetails['poster']) . '"alt="Image du film">';
            echo '<div class="movie-info">';
            echo '<h2>' . htmlspecialchars($movieDetails['title']) . '</h2>';
            echo '<p>Prix : ' . htmlspecialchars($movieDetails['price']) . ' €</p>';
            echo '<p>Réalisateur : <a href="directors.php?id='
             . (int)$director['id_directors'] . '">' . htmlspecialchars($director['name']) . '</a></p>';
            echo '<p>Acteurs : </p>';
            foreach ($actors as $actor) {
                echo '<p>' .  htmlspecialchars($actor['name']) . '</p>';
            }
            echo '<form action="../cart.php" method="POST">';
            echo '<input type="hidden" name="movieId" value="' . (int)$movieDetails['id_movies'] . '">';
            echo '<button type="submit" class="add-to-cart">Ajouter au panier</button>';
            echo '</form>'; 
            echo '</div>'; 
            echo '</div>';

        }
    ?>

</main>

<?php 
    include __DIR__ . '/../Includes/footer.php';

?>