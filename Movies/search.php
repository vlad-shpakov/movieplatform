<?php
    session_start();
    require_once __DIR__ . '/../classes/movie.php';
    $path = '../';
    include __DIR__ . '/../Includes/header.php';

// Récuperation des films correspondant à la recherche
$movies = [];
    if (isset($_GET['search'])) {
        $searchText = $_GET['search'];

        $movie = new Movie();
        $movies = $movie->search($searchText);
    }

?>
<main>
        <h2>Recherche de films</h2>
        
        <form action="search.php" method="get" class="search-form">
            <label for="search">Rechercher un film :</label>
            <input type="text" id="search" name="search" required>
            <input type="submit" value="Rechercher">
        </form>
    <div class="movies-grid">
    <?php
        // Message si aucun film n'est trouvé
        if (empty($movies) && isset($_GET['search'])) {
            echo '<p>Aucun film trouvé.</p>';
        }
            // Affichage de la liste des films
            foreach ($movies as $row) {
                echo '<article class="movie-card">';
                echo '<a href="movies.php?id=' . (int)$row['id_movies'] . '">';           
                echo '<img src="../' . htmlspecialchars($row['poster']) . '"alt="Image de ' . htmlspecialchars($row['title']) . '">';
                echo '<h2>' . htmlspecialchars($row['title']) . '</h2>' . '</a>';
                echo '<p>' . htmlspecialchars($row['price']) . ' €</p>';
                echo '<form action="../cart.php" method="POST">';
                echo '<input type="hidden" name="movieId" value="' . (int)$row['id_movies'] . '">';
                echo '<button type="submit" class="add-to-cart">Ajouter au panier</button>';
                echo '</form>';       
                echo '</article>';
            }
        ?>
    </div>
</main>

<?php
 include __DIR__ . '/../Includes/footer.php';
?>