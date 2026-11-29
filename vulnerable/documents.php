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

$id = $_GET['id'] ?? '1';

$sql = "SELECT * FROM documents WHERE type_id = $id";

$result = $pdo->query($sql);
$rows = $result->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Mes documents par type (version vulnérable)</h2>
<form method="GET">
    ID du type : <input type="text" name="id" value="<?= htmlspecialchars($id) ?>">
    <button type="submit">Filtrer</button>
</form>

<p><strong>Requête exécutée :</strong> <?= htmlspecialchars($sql) ?></p>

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
</div>
</body>
</html>