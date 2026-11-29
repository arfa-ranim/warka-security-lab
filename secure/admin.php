<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(403);
    exit("Accès refusé : authentification requise.");
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit("Accès refusé : droits administrateur requis.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration sécurisée</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <h2>Espace administrateur sécurisé</h2>
    <p>Bienvenue dans la zone d'administration.</p>
</div>
</body>
</html>