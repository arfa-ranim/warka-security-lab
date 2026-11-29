
<?php
require "../db.php";

$id = $_POST['id'] ?? '';
$role = $_POST['role'] ?? '';

$sql = "UPDATE users SET role = '$role' WHERE id = $id";

echo "<div class='container'>";
echo "<p>Requête exécutée : " . htmlspecialchars($sql) . "</p>";

try {
    $pdo->exec($sql);
    echo "<p>Modification effectuée.</p>";
} catch (PDOException $e) {
    echo "<p>Erreur SQL : " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
</div>
