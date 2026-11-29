<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes documents par type</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<?php
require "../db.php";

$raw = $_GET['id'] ?? '1';
$id = filter_var($raw, FILTER_VALIDATE_INT);

$sql = "SELECT * FROM documents WHERE type_id = ?";
$rows = [];
$error = "";

if ($id === false) {
    $error = "ID invalide : un nombre entier est attendu.";
} else {
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $id, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<h2>Mes documents par type (version sécurisée)</h2>
<form method="GET">
    ID du type : <input type="text" name="id" value="<?= htmlspecialchars($raw) ?>">
    <button type="submit">Filtrer</button>
</form>

<p><strong>Requête préparée :</strong> <?= htmlspecialchars($sql) ?></p>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if (count($rows) > 0): ?>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Titre</th><th>Expiration</th><th>Type</th></tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['expiry_date']) ?></td>
        <td><?= htmlspecialchars($row['type_id']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</body>
</html>