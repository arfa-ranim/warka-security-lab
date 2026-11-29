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

$rawId = $_POST['id'] ?? '';
$username = trim($_POST['username'] ?? '');
$sql = "UPDATE users SET username = ? WHERE id = ?";
$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($rawId, FILTER_VALIDATE_INT);
    if ($id === false || $username === '') {
        $error = "ID invalide : un nombre entier est attendu, et le nom ne doit pas être vide.";
    } else {
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $id]);
            $message = $stmt->rowCount() . " ligne(s) modifiée(s).";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

$users = $pdo->query("SELECT id, username, role FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Gestion des comptes citoyens (version sécurisée)</h2>
<form method="POST">
    ID du citoyen : <input type="text" name="id" value="<?= htmlspecialchars($rawId) ?>"><br><br>
    Nouveau nom : <input type="text" name="username" value="<?= htmlspecialchars($username) ?>"><br><br>
    <button type="submit">Modifier</button>
</form>

<p><strong>Requête préparée :</strong> <?= htmlspecialchars($sql) ?></p>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif ($message): ?>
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