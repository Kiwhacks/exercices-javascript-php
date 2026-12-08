<?php
require __DIR__ . '/fonctions.php';
session_start();

$titre = "Atelier HTML";
$capacite = 3;
if (!isset($_SESSION['inscrits'])) {
    $_SESSION['inscrits'] = ["Lina"];
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    if ($nom === '') {
        $message = "Veuillez saisir votre prénom.";
    } elseif (count($_SESSION['inscrits']) >= $capacite) {
        $message = "L'atelier est complet.";
    } else {
        $_SESSION['inscrits'][] = $nom;
        $message = "Inscription enregistrée pour cette session.";
    }
}

$inscrits = $_SESSION['inscrits'];
$places = $capacite - count($inscrits);
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Fiche de l'atelier</title>
<?php require __DIR__ . '/entete.php'; ?>
<h1><?= htmlspecialchars($titre, ENT_QUOTES, 'UTF-8') ?></h1>
<p>Places libres : <?= $places ?></p>
<p><?= statut($places) ?></p>
<h2>Inscrits :</h2>
<ul>
<?php foreach ($inscrits as $nom) : ?>
    <li><?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></li>
<?php endforeach; ?>
</ul>
<?php if ($message !== '') : ?>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form method="post">
    <label for="nom">Prénom</label>
    <input id="nom" name="nom" required>
    <button type="submit">S'inscrire</button>
</form>
</html>
