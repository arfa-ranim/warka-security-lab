<?php
session_start();

$message = "";

function writeSecurityLog($event, $username) {
    $logFile = __DIR__ . "/security.log";

    // Prevent line injection in log files
    $username = str_replace(["\r", "\n"], '', $username);

    $entry = date('Y-m-d H:i:s')
        . " | " . $event
        . " | Username: " . $username
        . PHP_EOL;

    file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');

    writeSecurityLog("LOGIN_ATTEMPT", $username);

    $message = "Tentative enregistrée dans les logs.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Logs sécurisés</title>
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

    <p>La tentative a été enregistrée.</p>
</div>
</body>
</html>