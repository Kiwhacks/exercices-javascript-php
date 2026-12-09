<?php
require __DIR__ . '/connexion.php';
$id = filter_var($argv[1] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    exit("Indiquez un identifiant positif en argument.\n");
}
$modif = $pdo->prepare('UPDATE ateliers SET places = ? WHERE id = ?');
$modif->execute([2, $id]);
echo "Nombre de lignes modifiées : " . $modif->rowCount() . PHP_EOL;
