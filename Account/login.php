<?php
session_start();

require_once __DIR__ . '/../Includes/database.php';
require_once __DIR__ . '/../Includes/account_functions.php';

$path = '../';

// Récupérer la connexion à la base de données
$pdo = getDbConnection();

// Préparer le message d'erreur
$errorMessage = '';

// Vérifier si le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérifier que les champs existent et ne sont pas vides
    if (
        isset($_POST['email'], $_POST['password'])
        && !empty($_POST['email'])
        && !empty($_POST['password'])
    ) {

        // Récupérer les informations du formulaire
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Vérifier les identifiants
        $result = connectUser($pdo, $email, $password);

        if ($result) {

            // Régénérer l'identifiant de session après la connexion
            session_regenerate_id(true);

            // Enregistrer l'identifiant de l'utilisateur dans la session
            $_SESSION['id_users'] = $result['id_users'];

            // Rediriger vers le profil
            header('Location: profile.php');
            exit;
        } else {
            $errorMessage = "L'email ou le mot de passe est incorrect.";
        }

    } else {
        $errorMessage = "Veuillez remplir tous les champs.";
    }
}

include __DIR__ . '/../Includes/header.php';
?>

<!-- Formulaire de connexion -->
<main>
    
    <form action="login.php" method="POST" class="formulaire">
        <h2>Me connecter</h2>

        <?php if ($errorMessage !== ''): ?>
    <p class="message"><?= htmlspecialchars($errorMessage) ?></p>
<?php endif; ?>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>

    </form>
</main>
<?php
include __DIR__ . '/../Includes/footer.php';
?>
