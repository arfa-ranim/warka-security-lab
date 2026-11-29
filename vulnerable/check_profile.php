<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vérifier un compte citoyen</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<?php
require "../db.php";

$username = $_GET['username'] ?? '';
$found = false;
$sql = "";

if ($username !== '') {
    $sql = "SELECT id FROM users WHERE username = '$username'";
    $result = $pdo->query($sql);
    $found = $result->fetch(PDO::FETCH_ASSOC) !== false;
}
?>
<h2>Vérifier un compte citoyen (version vulnérable)</h2>
<form method="GET">
    Nom d'utilisateur : <input type="text" name="username" value="<?= htmlspecialchars($username) ?>">
    <button type="submit">Vérifier</button>
</form>

<?php if ($sql): ?>
<div class="query-box"><?= htmlspecialchars($sql) ?></div>
<p><?= $found ? "Compte trouvé." : "Compte inconnu." ?></p>
<?php endif; ?>
</div>
</body>
</html>