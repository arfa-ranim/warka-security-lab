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

$officeId = $_GET['office_id'] ?? 1;
$comment = $_POST['comment'] ?? '';

if ($comment !== '') {
    $sql = "INSERT INTO reviews (office_id, user_id, comment) VALUES ($officeId, 1, '$comment')";
    $pdo->exec($sql);
}

$office = $pdo->query("SELECT name FROM offices WHERE id = $officeId")->fetch(PDO::FETCH_ASSOC);
$reviews = $pdo->query("SELECT comment, created_at FROM reviews WHERE office_id = $officeId ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Avis — <?= $office['name'] ?? 'Guichet' ?> (version vulnérable)</h2>

<form method="POST">
    Votre avis :<br>
    <textarea name="comment" rows="3" style="width:100%;"></textarea><br><br>
    <button type="submit">Publier</button>
</form>

<h3>Avis publiés :</h3>
<?php foreach ($reviews as $r): ?>
    <p><?= $r['comment'] ?> <small>— <?= $r['created_at'] ?></small></p>
<?php endforeach; ?>
</div>
</body>
</html>