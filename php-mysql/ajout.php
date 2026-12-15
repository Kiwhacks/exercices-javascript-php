<?php
require __DIR__ . '/connexion.php';
$ajout = $pdo->prepare('INSERT INTO ateliers (titre, places) VALUES (?, ?)');
$ajout->execute(['Python', 3]);
$id = (int) $pdo->lastInsertId();
echo "Atelier ajouté. Son identifiant est " . $id . PHP_EOL;
