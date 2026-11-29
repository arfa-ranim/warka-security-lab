<?php
session_start();

if (isset($_POST['username'])) {
    $_SESSION['username'] = $_POST['username'];
    $_SESSION['logged_in'] = true;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Session vulnérable</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Session vulnérable</h2>

    <form method="POST">
        <label>Nom d'utilisateur :</label>
        <input type="text" name="username" required>
        <button type="submit">Connexion simulée</button>
    </form>

    <?php if (!empty($_SESSION['logged_in'])): ?>
        <p>Bienvenue <?= htmlspecialchars($_SESSION['username']) ?> !</p>
        <p>Session ID : <?= htmlspecialchars(session_id()) ?></p>
        <a href="session_demo.php?logout=1">Déconnexion</a>
    <?php endif; ?>

    <?php
    if (isset($_GET['logout'])) {
        session_destroy();
        echo "<p>Session supprimée.</p>";
    }
    ?>
</div>
</body>
</html>