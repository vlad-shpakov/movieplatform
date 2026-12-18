<?php
session_start();

require_once __DIR__ . '/../Includes/database.php';
require_once __DIR__ . '/../Includes/account_functions.php';
require_once __DIR__ . '/../Includes/cart_functions.php';

$path = '../';

// Récupérer la connexion à la base de données
$pdo = getDbConnection();

// Préparer les messages
$errorMessage = '';

// Vérifier que l'utilisateur est connecté
if (isset($_SESSION['id_users'])) {

    // Récupérer son identifiant
    $userId = $_SESSION['id_users'];

    // Récupérer ses informations
    $userInfo = getUserProfile($pdo, $userId);

    // Vérifier que les informations ont été trouvées
    if (!$userInfo) {
        $errorMessage = "Impossible de retrouver les informations de votre profil.";
    } else {
        // Récupérer les films achetés
        $purchases = getPurchasedMovies($pdo, $userId);
    }

} else {
    // Rediriger vers la connexion si l'utilisateur n'est pas connecté
    header('Location: login.php');
    exit;
}

include __DIR__ . '/../Includes/header.php';
?>
<main>
<h2>Mon Profil</h2>

<?php if ($errorMessage !== ''): ?>

    <p class="message"><?= htmlspecialchars($errorMessage) ?></p>

<?php else: ?>
    <!-- Afficher les informations de l'utilisateur -->
    <section class="profil-infos">
        <p>Mon pseudo : <?= htmlspecialchars($userInfo['pseudo']) ?></p>
        <p>Mon adresse email : <?= htmlspecialchars($userInfo['email']) ?></p>
    </section>

    <h2>Mes achats</h2>

    <?php if (empty($purchases)): ?>

        <p>Vous n'avez pas encore acheté de films.</p>

    <?php else: ?>
        <!-- Afficher les achats sur le profil -->
        <?php foreach ($purchases as $row): ?>

            <div class="achat-card">
                <h3><?= htmlspecialchars($row['title']) ?></h3>

                <img
                    src="../<?= htmlspecialchars($row['poster']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">

                <p>Prix payé :<?= number_format((float) $row['purchase_price'], 2, ',', ' ') ?> €</p>

                <p>Date d'achat :<?= htmlspecialchars($row['purchase_date']) ?></p>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <br><br>

    <!-- Formulaire de changement de mot de passe -->
   
    <form action="modify_password.php" method="POST" class="formulaire profile-form">

        <h2>Changer mon mot de passe</h2>

        <label for="currentPassword">Mot de passe actuel</label>
        <input type="password" id="currentPassword" name="currentPassword" required>

        <label for="newPassword">Nouveau mot de passe</label>
        <input type="password" id="newPassword" name="newPassword" required>

        <label for="confirmNewPassword">Confirmer le nouveau mot de passe</label>
        <input type="password" id="confirmNewPassword" name="confirmNewPassword" required>

        <button type="submit">Confirmer</button>

    </form>

<?php endif; ?>

<!-- Afficher les messages concernant la modification du mot de passe -->
<?php if (isset($_SESSION['message'])): ?>

    <p class="message"><?= htmlspecialchars($_SESSION['message']) ?></p>

    <?php unset($_SESSION['message']); ?>

<?php endif; ?>
</main>
<?php
include __DIR__ . '/../Includes/footer.php';
?>
