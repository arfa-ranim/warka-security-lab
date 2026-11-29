<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Warka</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

<?php
require "../db.php";

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "INSERT INTO users (username, email, password, role)
        VALUES ('$username', '$email', '$password', 'user')";

echo "<p><strong>Requête exécutée :</strong> "
    . htmlspecialchars($sql) . "</p>";

try {
    $pdo->exec($sql);

    echo "<p>Compte créé ! Mot de passe stocké en clair :
    <strong>" . htmlspecialchars($password) . "</strong></p>";

} catch (PDOException $e) {
    echo "<p class='error'>Erreur :
    " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<p><a href="login.html">Aller à la connexion</a></p>

</div>
</body>
</html>