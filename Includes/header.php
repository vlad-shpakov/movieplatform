<?php
// Vérifier que aucune session n'est active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoviePlatform</title>
    <link rel="stylesheet" href="<?= $path ?>style.css">
</head>

<body>

<header id="top">
    <h1>MoviePlatform</h1>

    <nav>
        <a href="<?= $path ?>index.php">Accueil</a>
        <a href="<?= $path ?>Movies/search.php">Recherche</a>
        <a href="<?= $path ?>Movies/category.php?id=2">Action</a>
        <a href="<?= $path ?>Movies/category.php?id=1">Drame</a>

        <!-- Vérifier qu'un utilisateur est connecté et récupérer son identifiant -->
        <?php if (isset($_SESSION['id_users'])): ?>

            <!-- Afficher les liens quand l'utilisateur est connecté -->
            <a href="<?= $path ?>cart.php">Panier</a>
            <a href="<?= $path ?>Account/profile.php">Mon profil</a>
            <a href="<?= $path ?>Account/logout.php">Déconnexion</a>

        <?php else: ?>

            <!-- Afficher les liens quand l'utilisateur n'est pas connecté -->
            <a href="<?= $path ?>Account/login.php">Connexion</a>
            <a href="<?= $path ?>Account/register.php">Inscription</a>

        <?php endif; ?>
    </nav>
</header>
