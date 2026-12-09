<?php
require __DIR__ . '/connexion.php';
$id = filter_var($argv[1] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    exit("Indiquez un identifiant positif en argument.\n");
}
$suppr = $pdo->prepare('DELETE FROM ateliers WHERE id = ?');
$suppr->execute([$id]);
echo "Nombre de lignes supprimées : " . $suppr->rowCount() . PHP_EOL;
