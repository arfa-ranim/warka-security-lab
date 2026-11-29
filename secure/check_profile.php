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
$sql = "SELECT id FROM users WHERE username = ?";
$error = "";

if ($username !== '') {
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $found = $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = "Une erreur est survenue. Veuillez réessayer.";
    }
}
?>
<h2>Vérifier un compte citoyen (version sécurisée)</h2>
<form method="GET">
    Nom d'utilisateur : <input type="text" name="username" value="<?= htmlspecialchars($username) ?>">
    <button type="submit">Vérifier</button>
</form>

<?php if ($username !== ''): ?>
<div class="query-box"><?= htmlspecialchars($sql) ?></div>
<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php else: ?>
    <p><?= $found ? "Compte trouvé." : "Compte inconnu." ?></p>
<?php endif; ?>
<?php endif; ?>
</div>
</body>
</html>