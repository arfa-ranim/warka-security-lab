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

session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM users WHERE username = ?";

echo "<p><strong>Requête préparée :</strong> " . htmlspecialchars($sql) . "</p>";

$stmt = $pdo->prepare($sql);
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {

    // Sécurisation de la session
    session_regenerate_id(true);

    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    echo "<p>Accès accordé ! Bienvenue " . htmlspecialchars($user['username']) . ".</p>";

} else {
    echo "<p>Échec de connexion : identifiants incorrects.</p>";
}
?>

</div>
</body>
</html>