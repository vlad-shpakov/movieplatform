<?php
session_start();

require_once __DIR__ . '/../Includes/database.php';
require_once __DIR__ . '/../Includes/account_functions.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id_users'])) {
    header('Location: login.php');
    exit;
}

// Récupérer son identifiant
$userId = $_SESSION['id_users'];

// Récupérer la connexion à la base de données
$pdo = getDbConnection();

// Vérifier que le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérifier que les champs existent et ne sont pas vides
    if (
        isset($_POST['currentPassword'], $_POST['newPassword'], $_POST['confirmNewPassword'])
        && !empty($_POST['currentPassword'])
        && !empty($_POST['newPassword'])
        && !empty($_POST['confirmNewPassword'])
    ) {

        // Récupérer les informations du formulaire
        $currentPassword = $_POST['currentPassword'];
        $newPassword = $_POST['newPassword'];
        $confirmNewPassword = $_POST['confirmNewPassword'];

        // Vérifier que les deux nouveaux mots de passe correspondent
        if ($newPassword !== $confirmNewPassword) {

            $_SESSION['message'] = "Les mots de passe ne correspondent pas.";

        } elseif (
            strlen($newPassword) < 8 ||
            !preg_match('/[A-Za-z]/', $newPassword) ||
            !preg_match('/[0-9]/', $newPassword)
        ) {

            $_SESSION['message'] = "Le nouveau mot de passe doit contenir au moins 8 caractères, une lettre et un chiffre.";

        } else {

            // Appeler la fonction de changement de mot de passe
            $result = changePassword($pdo, $userId, $currentPassword, $newPassword);

            if ($result) {
                $_SESSION['message'] = "Votre mot de passe a bien été modifié.";
            } else {
                $_SESSION['message'] = "Votre mot de passe actuel ne correspond pas.";
            }
        }

    } else {
        $_SESSION['message'] = "Veuillez remplir tous les champs.";
    }

    // Rediriger vers le profil après le traitement
    header('Location: profile.php');
    exit;

} else {
    // Rediriger vers le profil si le formulaire n'a pas été envoyé
    header('Location: profile.php');
    exit;
}
