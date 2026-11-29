<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des comptes citoyens</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<?php
require "../db.php";

$id = $_POST['id'] ?? '';
$username = $_POST['username'] ?? '';
$message = "";
$sql = "";

if ($id !== '') {
    $sql = "UPDATE users SET username = '$username' WHERE id = $id";
    $n = $pdo->exec($sql);
    $message = "$n ligne(s) modifiée(s).";
}

$users = $pdo->query("SELECT id, username, role FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Gestion des comptes citoyens (version vulnérable)</h2>
<form method="POST">
    ID du citoyen : <input type="text" name="id" value="<?= htmlspecialchars($id) ?>"><br><br>
    Nouveau nom : <input type="text" name="username" value="<?= htmlspecialchars($username) ?>"><br><br>
    <button type="submit">Modifier</button>
</form>

<?php if ($sql): ?>
<p><strong>Requête exécutée :</strong> <?= htmlspecialchars($sql) ?></p>
<p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nom</th><th>Rôle</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= htmlspecialchars($u['id']) ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>