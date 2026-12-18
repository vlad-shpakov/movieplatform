<?php
    session_start();
    require_once __DIR__ . '/../classes/movie.php';
    $path = '../';
    include __DIR__ . '/../Includes/header.php';
?>
<main>
    <?php
    // Récupération des films de la category selectionnée
        $movie = new Movie();
        $movies = [];

        if(isset($_GET['id']))
            {
            $movies = $movie->getByCategory($_GET['id']);
            
            }

            $categoryTitles = [
            1 => "Films dramatiques",
            2 => "Films d'action"
            
        ];

  

    ?>

    <h2><?php echo $categoryTitles[$_GET['id']]; ?></h2>

    <div class="movies-grid">

        <?php

          
            // Affichage des films de categorie
             foreach ($movies as $row) {
                echo '<article class="movie-card">';
                echo '<a href="movies.php?id=' . (int)$row['id_movies'] . '">';
                echo '<img src="../' . htmlspecialchars($row['poster']) . '" alt="Image de ' .  htmlspecialchars($row['title']) . '">';
                echo '<h2>' . htmlspecialchars($row['title']) . '</h2>';
                echo '</a>';
                echo '<p>Prix : ' . htmlspecialchars($row['price']) . ' €</p>';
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