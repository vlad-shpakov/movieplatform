<?php
// Récuperer la session existante
session_start();

// Supprimer les variables et la session
session_unset();
session_destroy();

// Rediriger vers la page de connexion
header('Location: login.php');
exit;
?>