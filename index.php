<?php
    session_start();
    require_once 'classes/movie.php';
    $path = '';
    include 'Includes/header.php';
   // Récupération des films
    $movie = new Movie();

    // Récupération de 4 films d'action et 4 films dramatiques
    $actionMovies = array_slice($movie->getByCategory(2), 0, 4);
    $dramaMovies = array_slice($movie->getByCategory(1), 0, 4);
?>

<main>
    <section class="hero">
    <div class="hero-content">
        <h1>Ce soir, on regarde quoi ?</h1>
        <p>Des classiques cultes, des histoires inoubliables
        et des films à découvrir.</p>
        <a href="#films">Découvrir les films</a>
    </div>

   
</section>

    <section class="presentation">
        <h2>Bienvenue sur MoviePlatform</h2>

        <p>
            Découvrez un catalogue de films pour tous les goûts.
            Des grands classiques aux films incontournables,
            parcourez différentes catégories et découvrez de nouvelles histoires.
        </p>

        <p>
            Avec MoviePlatform, choisissez vos films et ajoutez-les
            à votre panier pour les retrouver dans votre espace personnel.
        </p>
    </section>
   <h2 id="films">Nos films</h2>

<!-- Films d'action -->
<section class="category-section">
    <h2>Films d'action</h2>

    <div class="movies-grid">
        <?php
        foreach ($actionMovies as $row) {
            echo '<article class="movie-card">';
            echo '<a href="Movies/movies.php?id=' . (int)$row['id_movies'] . '">';
            echo '<img src="' . htmlspecialchars($row['poster']) . '" alt="Image de ' . htmlspecialchars($row['title']) . '">';
            echo '<h2>' . htmlspecialchars($row['title']) . '</h2></a>';
            echo '<p>' . htmlspecialchars($row['price']) . ' €</p>';
            echo '<form action="cart.php" method="POST">';
            echo '<input type="hidden" name="movieId" value="' . (int)$row['id_movies'] . '">';
            echo '<button type="submit" class="add-to-cart">Ajouter au panier</button>';
            echo '</form>';
            echo '</article>';
        }
        ?>
    </div>

    <a href="Movies/category.php?id=2" class="voir-plus">
        Voir plus de films d'action
    </a>
</section>

<!-- Films dramatiques -->
<section class="category-section">
    <h2>Films dramatiques</h2>

    <div class="movies-grid">
        <?php
        foreach ($dramaMovies as $row) {
            echo '<article class="movie-card">';
            echo '<a href="Movies/movies.php?id=' . (int)$row['id_movies'] . '">';
            echo '<img src="' . htmlspecialchars($row['poster']) . '" alt="Image de ' . htmlspecialchars($row['title']) . '">';
            echo '<h2>' . htmlspecialchars($row['title']) . '</h2></a>';
            echo '<p>' . htmlspecialchars($row['price']) . ' €</p>';
            echo '<form action="cart.php" method="POST">';
            echo '<input type="hidden" name="movieId" value="' . (int)$row['id_movies'] . '">';
            echo '<button type="submit" class="add-to-cart">Ajouter au panier</button>';
            echo '</form>';
            echo '</article>';
        }
        ?>
    </div>

    <a href="Movies/category.php?id=1" class="voir-plus">
        Voir plus de films dramatiques
    </a>
</section>

</main>

<?php include 'Includes/footer.php'; ?>