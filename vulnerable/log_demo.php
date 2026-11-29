<?php
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';

    // Aucune journalisation des tentatives
    $message = "Tentative de connexion effectuée.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Logs vulnérables</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Simulation de connexion</h2>

    <form method="POST">
        <label>Nom d'utilisateur :</label>
        <input type="text" name="username" required>
        <button type="submit">Tester</button>
    </form>

    <?php if ($message): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <p>Aucun fichier de journalisation n'est généré.</p>
</div>
</body>
</html>