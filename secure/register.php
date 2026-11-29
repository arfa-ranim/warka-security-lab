<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription sécurisée</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

<?php
require "../db.php";

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $email === '' || $password === '') {
    echo "<p class='error'>Tous les champs sont obligatoires.</p>";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<p class='error'>Adresse email invalide.</p>";

} elseif (strlen($password) < 8) {
    echo "<p class='error'>Le mot de passe doit contenir au moins 8 caractères.</p>";

} else {

    // Hachage du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Requête préparée
    $sql = "INSERT INTO users (username, email, password, role)
            VALUES (?, ?, ?, 'user')";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email, $hashedPassword]);

        echo "<p>Compte créé avec succès !</p>";

    } catch (PDOException $e) {
        echo "<p class='error'>Impossible de créer le compte.</p>";
    }
}
?>

<p><a href="login.html">Aller à la connexion</a></p>

</div>
</body>
</html>