<?php
session_start();

if (isset($_POST['username'])) {

    // Regenerate session ID
    session_regenerate_id(true);

    $_SESSION['username'] = $_POST['username'];
    $_SESSION['logged_in'] = true;
}

if (isset($_GET['logout'])) {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
    header("Location: session_demo.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Session sécurisée</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Session sécurisée</h2>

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
</div>
</body>
</html>