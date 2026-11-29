<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche de documents</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<?php
require "../db.php";

$q = $_GET['q'] ?? '';

$sql = "SELECT id, title, expiry_date FROM documents WHERE title LIKE '%$q%'";

$result = $pdo->query($sql);
$rows = $result->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Recherche de documents (version vulnérable)</h2>
<form method="GET">
    Titre du document : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
    <button type="submit">Rechercher</button>
</form>

<p><strong>Requête exécutée :</strong> <?= htmlspecialchars($sql) ?></p>

<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Titre</th><th>Expiration</th></tr>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['expiry_date']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>