<?php
// Fonction pour créer un compte
function registerUser($pdo, $pseudo, $email, $password) {

    // Nettoyer les informations
    $pseudo = trim($pseudo);
    $email = trim($email);

    // Vérifier que les champs sont remplis
    if(empty($pseudo) || empty($email) || empty($password)) {
        return "empty_fields";
    }

    // Vérifier les conditions du mot de passe
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        return "weak_password";
    }

    // Vérifier une longueur minimale de pseudo
    if (strlen($pseudo) < 5) {
        return "pseudo_too_short";
    }

    // Vérifier que le pseudo utilise que des chiffres et des lettres
    if (!preg_match('/^[a-zA-Z0-9]+$/', $pseudo)) {
        return "pseudo_invalid";
    }

    // Vérifier le format de l'email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "invalid_email";
    }

    // Vérifier si l'email ou le pseudo existe déjà
    $sql = "SELECT id_users FROM users WHERE email = :email OR pseudo = :pseudo";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'email' => $email,
        'pseudo' => $pseudo
    ]);

    if ($stmt->fetch()) {
        return "already_exists";
    }

    // Hasher le mot de passe
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Enregistrer le nouvel utilisateur
    $sql = "INSERT INTO users (pseudo, email, password_hash)
            VALUES (:pseudo, :email, :password_hash)";

    $stmt = $pdo->prepare($sql);

    $success = $stmt->execute([
        'pseudo' => $pseudo,
        'email' => $email,
        'password_hash' => $passwordHash
    ]);

    // Confirmer la réussite
    if($success) {
        return "success";
    }

    return "database_error";
}
?>

<?php
// Fonction pour se connecter à son compte
function connectUser($pdo, $email, $password) {

    $sql = "SELECT id_users, email, password_hash FROM users WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'email' => $email
    ]);

    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }

    else{
        return false;
    }
}
?>

<?php
// Fonction pour récupérer les informations de l'utilisateur
function getUserProfile($pdo, $userId) {

    $sql = "SELECT pseudo, email FROM users WHERE id_users = :id_users";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId
    ]);

    $userInfo = $stmt->fetch();

    if($userInfo) {
        return $userInfo;
    }

    else{
        return false;
    }
}
?>

<?php
// Fonction qui permet de changer de mot de passe
function changePassword($pdo, $userId, $currentPassword, $newPassword) {

    // Récupérer le hash actuel
    $sql = "SELECT password_hash FROM users WHERE id_users = :id_users";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'id_users' => $userId
    ]);

    $result = $stmt->fetch();

    // Vérifier l'ancien mot de passe
    if ($result && password_verify($currentPassword, $result['password_hash'])) {

        // Hasher le nouveau mot de passe
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        // Modifier le mot de passe dans la base de données
        $sql = "UPDATE users SET password_hash = :password_hash WHERE id_users = :id_users";

        $stmt = $pdo->prepare($sql);

        // Récupérer le résultat de l'exécution
        $success = $stmt->execute([
            'id_users' => $userId,
            'password_hash' => $passwordHash
        ]);

        // Vérifier si la requête a réussi
        if ($success) {
            return true;
        }

        return false;
    }

    else {
        return false;
    }
}