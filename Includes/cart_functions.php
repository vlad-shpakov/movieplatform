<?php
// Fonction pour ajouter un film au panier 
function addToCart($pdo, $userId, $movieId) {

    // Vérifier que le film n'a pas déjà été acheté
    $sql = "SELECT id_users FROM purchases WHERE id_movies = :id_movies AND id_users = :id_users";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId,
        'id_movies' => $movieId
    ]);

    $existingPurchase = $stmt->fetch();

    if($existingPurchase) {
        return "already_purchased";
    }

    // Vérifier que le film n'est pas déjà dans le panier
    $sql = "SELECT id_users FROM cart_items WHERE id_movies = :id_movies AND id_users = :id_users";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId,
        'id_movies' => $movieId
    ]);

    $existingMovie = $stmt->fetch();

    if($existingMovie) {
        return "already_in_cart";
    }

    // Ajouter le film si les deux autres conditions retourne false
    $sql = "INSERT INTO cart_items (id_users, id_movies) VALUES (:id_users, :id_movies)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId,
        'id_movies' => $movieId
    ]);

    return "added";
}


// Fonction pour afficher les films ajoutés dans le panier
function getCart($pdo, $userId) {

    // Sélectionner les films ajouté dans le panier de l'utilisateur
    $sql = "SELECT poster, title, price, movies.id_movies FROM movies JOIN cart_items ON movies.id_movies = cart_items.id_movies WHERE cart_items.id_users = :id_users";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId
    ]);

    $cart = $stmt->fetchAll();

    return $cart;
}


// Fonction pour confirmer l'achat du panier
function confirmPurchase($pdo, $userId) {

    // Récupérer les films du panier
    $cart = getCart($pdo, $userId);

    // Vérifier que le panier n'est pas vide
    if (empty($cart)) {
        return "empty";
    }

    foreach ($cart as $row) {
        // Insérer le film actuel dans Purchases
        $sql = "INSERT INTO purchases (id_users, id_movies, purchase_price, purchase_date) VALUES (:id_users, :id_movies, :price, NOW())";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'id_users' => $userId,
            'id_movies' => $row['id_movies'],
            'price' => $row['price']
        ]);
    }

    // Supprimer les films du panier après l'ajout dans purchases
    $sql = "DELETE FROM cart_items WHERE id_users = :id_users";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId
    ]);

    $stmt->rowCount();

    return "success";

}


// Fonction pour afficher les films achetés
function getPurchasedMovies($pdo, $userId) {

    // Sélectionner les films acheté par l'utilisateur
    $sql = "SELECT purchases.purchase_price, purchases.purchase_date, movies.poster, movies.title FROM purchases JOIN movies ON purchases.id_movies = movies.id_movies WHERE purchases.id_users = :id_users";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId
    ]);

    $purchases = $stmt->fetchAll();

    return $purchases;
}


// Fonction pour retirer un film du panier 
function removeFromCart($pdo, $userId, $movieId) {

    // Sélectionner le film que l'utilisateur veut supprimer de son panier
    $sql = "DELETE FROM cart_items WHERE id_users = :id_users AND id_movies = :id_movies";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId,
        'id_movies' => $movieId
    ]);

    $remove = $stmt->rowCount();

    if($remove) {
        return "removed";
    }

    else{
        return 'not_found';
    }
}
?>