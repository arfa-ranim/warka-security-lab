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
$sql = "SELECT id, title, expiry_date FROM documents WHERE title LIKE ?";
$rows = [];
$error = "";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%" . $q . "%"]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = "Une erreur est survenue. Veuillez réessayer.";
}
?>
<h2>Recherche de documents (version sécurisée)</h2>
<form method="GET">
    Titre du document : <input type="text" name="q" value="<?= htmlspecialchars($q) ?>">
    <button type="submit">Rechercher</button>
</form>

<p><strong>Requête préparée :</strong> <?= htmlspecialchars($sql) ?></p>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif ($q !== '' && count($rows) === 0): ?>
    <p>Aucun résultat.</p>
<?php endif; ?>

<?php if (count($rows) > 0): ?>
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
<?php endif; ?>
</div>
</body>
</html>