<?php
session_start();

require_once __DIR__ . '/Includes/database.php';
require_once __DIR__ . '/Includes/cart_functions.php';
$path = '';

// Préparer le message 
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// Récupérer la connexion à la base de données
$pdo = getDbConnection();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_users'])) {
    header('Location: Account/login.php');
    exit;
}

// Récupérer son identifiant
$userId = $_SESSION['id_users'];

// Récupérer l'identifiant du film
if (isset($_POST['movieId'])) {

    $movieId = (int) $_POST['movieId'];

    // Ajouter le film au panier
    $result = addToCart($pdo, $userId, $movieId);

    if ($result === "added") {
        $message = "Film ajouté au panier !";

    } elseif ($result === "already_in_cart") {
        $message = "Ce film est déjà dans votre panier.";

    } elseif ($result === "already_purchased") {
        $message = "Vous avez déjà acheté ce film.";
    }

} 

// Vérifier si l'utilisateur veut supprimer un film
if (isset($_POST['removeMovieId'])) {

    $movieId = (int) $_POST['removeMovieId'];

    // Supprimer le film du panier
    $result = removeFromCart($pdo, $userId, $movieId);

    if ($result === "removed") {
        $message = "Film retiré du panier !";

    } elseif ($result === "not_found") {
        $message = "Ce film n'est pas dans votre panier.";
    }
}

// Vérifier que l'utilisateur veut confirmer son panier 
if (isset($_POST['confirmPurchase'])) {

    $result = confirmPurchase($pdo, $userId);

    if ($result === "success") {
        $message = "Achat confirmé !";
    } elseif ($result === "empty") {
        $message = "Votre panier est vide.";
    }
}
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['message'] = $message;
        header('Location: cart.php');
        exit;
    }

// Récupérer les films du panier
$cart = getCart($pdo, $userId);

// Initialiser le prix total du panier
$total = 0;

// Parcourir les films
foreach ($cart as $row) {
    $total += $row['price'];
}

include __DIR__ . '/Includes/header.php';
?>
<main>

<!-- Afficher le message concernant l'ajout ou le retrait d'un film -->
<?php if (!empty($message)): ?>
    <p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>


<h2>Mon panier</h2>

<?php if (empty($cart)): ?>

    <p>Votre panier est vide.</p>

<?php else: ?>
    <!-- Afficher les films du panier -->
    <?php foreach ($cart as $row): ?>

        <div class="achat-card">
            <h3><?= htmlspecialchars($row['title']) ?></h3>

            <img src="<?= htmlspecialchars($row['poster']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">

            <p><?= htmlspecialchars($row['price']) ?> €</p>

            <form action="cart.php" method="POST">
                <!-- Envoyer la requête pour supprimer un film -->
                <input type="hidden" name="removeMovieId"
                    value="<?= (int)$row['id_movies'] ?>">

                <button type="submit">Supprimer</button>

            </form>
        </div>

    <?php endforeach; ?>
    <!-- Afficher le prix total du panier -->
    <p>Total : <?= number_format($total, 2, ',', ' ') ?> €</p>

    <!-- Envoyer la requête pour confirmer le panier -->
    <form action="cart.php" method="POST">
        <button type="submit" name="confirmPurchase" class="confirm-cart">Confirmer mon panier</button>
    </form>

<?php endif; ?>
</main>

<?php
 include __DIR__ . '/Includes/footer.php';
?>