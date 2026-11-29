<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Avis sur les guichets</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
<?php
require "../db.php";

$rawOfficeId = $_GET['office_id'] ?? '1';
$officeId = filter_var($rawOfficeId, FILTER_VALIDATE_INT);
$comment = trim($_POST['comment'] ?? '');
$error = "";

if ($officeId === false) {
    $officeId = 1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($comment === '') {
        $error = "Le commentaire ne peut pas être vide.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO reviews (office_id, user_id, comment) VALUES (?, ?, ?)");
            $stmt->execute([$officeId, 1, $comment]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}

$stmt = $pdo->prepare("SELECT name FROM offices WHERE id = ?");
$stmt->execute([$officeId]);
$office = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT comment, created_at FROM reviews WHERE office_id = ? ORDER BY created_at DESC");
$stmt->execute([$officeId]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Avis — <?= htmlspecialchars($office['name'] ?? 'Guichet') ?> (version sécurisée)</h2>

<form method="POST">
    Votre avis :<br>
    <textarea name="comment" rows="3" style="width:100%;"></textarea><br><br>
    <button type="submit">Publier</button>
</form>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<h3>Avis publiés :</h3>
<?php foreach ($reviews as $r): ?>
    <p><?= htmlspecialchars($r['comment']) ?> <small>— <?= htmlspecialchars($r['created_at']) ?></small></p>
<?php endforeach; ?>
</div>
</body>
</html>