<?php
require_once __DIR__ . '/../Includes/database.php';
require_once __DIR__ . '/../Includes/account_functions.php';

$path = '../';

// Récupérer la connexion à la base de données
$pdo = getDbConnection();

// Préparer le message
$message = '';

// Vérifier si le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérifier que les champs existent et ne sont pas vides
    if (
        isset($_POST['pseudo'], $_POST['email'], $_POST['password'], $_POST['confirm_password'])
        && !empty($_POST['pseudo'])
        && !empty($_POST['email'])
        && !empty($_POST['password'])
        && !empty($_POST['confirm_password'])
    ) {

        // Récupérer les informations du formulaire
        $pseudo = $_POST['pseudo'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Vérifier que les deux mots de passe correspondent
        if ($password !== $confirm_password) {
            $message = "Les mots de passe ne correspondent pas.";
        } else {

            // Appeler la fonction d'inscription
            $result = registerUser($pdo, $pseudo, $email, $password);

            if ($result === "success") {
                $message = "Votre compte a été créé avec succès !";
            } elseif ($result === "empty_fields") {
                $message = "Veuillez remplir tous les champs.";
            } elseif ($result === "invalid_email") {
                $message = "Veuillez saisir une adresse email valide.";
            } elseif ($result === "already_exists") {
                $message = "Ce pseudo ou cette adresse email est déjà utilisé.";
            } elseif ($result === "weak_password") {
                $message = "Le mot de passe doit contenir au moins 8 caractères, une lettre et un chiffre.";
            } elseif ($result === "pseudo_too_short") {
                $message = "Votre pseudo doit comporter au moins 5 caractères";
            } elseif ($result === "pseudo_invalid") {
                $message = "Votre pseudo doit contenir que des chiffres et des lettres";
            } else {
                $message = "Une erreur est survenue lors de l'inscription.";
            }
        }

    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

include __DIR__ . '/../Includes/header.php';
?>

<!-- Formulaire pour créer un compte -->
 <main>
    
    <form action="register.php" method="POST" class="formulaire">
        <h2>Créer un compte</h2>

        
        <?php if ($message !== ''): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <label for="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" required>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirmer votre mot de passe :</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Créer mon compte</button>

    </form>
</main>

<?php
include __DIR__ . '/../Includes/footer.php';
?>
