<?php
require __DIR__ . '/connexion.php';
$sql = 'SELECT titre, places FROM ateliers WHERE places > 0 ORDER BY id';
$lecture = $pdo->query($sql);
$ateliers = $lecture->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Ateliers disponibles</title>
<h1>Ateliers disponibles</h1>
<?php if (!$ateliers) : ?>
    <p>Aucun atelier disponible pour le moment.</p>
<?php else : ?>
    <ul>
    <?php foreach ($ateliers as $atelier) : ?>
        <li><?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?>
            · <?= (int) $atelier['places'] ?> place(s)</li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
</html>
