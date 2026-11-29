<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Warka</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<?php
require "../db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

echo "<p><strong>Requête exécutée :</strong> " . htmlspecialchars($sql) . "</p>";

$result = $pdo->query($sql);
$user = $result->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "<p>Accès accordé ! Bienvenue " . htmlspecialchars($user['username']) . ".</p>";
} else {
    echo "<p>Échec de connexion : identifiants incorrects.</p>";
}
?>
</div>
</body>
</html>