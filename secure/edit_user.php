<?php
require "../db.php";
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(403);
    exit("Accès refusé : authentification requise.");
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit("Accès refusé : droits administrateur requis.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$role = $_POST['role'] ?? '';

if (!$id || !in_array($role, ['user', 'admin'], true)) {
    exit("Données invalides.");
}

$sql = "UPDATE users SET role = ? WHERE id = ?";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$role, $id]);
    echo "Modification effectuée.";
} catch (PDOException $e) {
    echo "Modification impossible.";
}
?>