<?php
session_start();
require __DIR__ . '/connexion.php';
require __DIR__ . '/reservations.php';

$_SESSION['visiteur'] ??= bin2hex(random_bytes(32));
$_SESSION['jeton'] ??= bin2hex(random_bytes(32));
$visiteur = $_SESSION['visiteur'];
function texte(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $jeton = $_POST['jeton'] ?? null;
        if (!is_string($jeton) || !hash_equals($_SESSION['jeton'], $jeton)) {
            throw new DomainException('Le formulaire a expiré. Réessayez.');
        }
        $atelier = filter_input(INPUT_POST, 'atelier', FILTER_VALIDATE_INT);
        if (!$atelier || $atelier < 1) {
            throw new DomainException('Choisissez un atelier valide.');
        }
        switch ($_POST['action'] ?? '') {
            case 'reserver':
            case 'modifier':
                $prenom = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
                if (!preg_match('/\A[^\p{C}]{1,60}\z/u', $prenom) || !preg_match('/\S/u', $prenom)) {
                    throw new DomainException('Saisissez un prénom de 1 à 60 caractères.');
                }
                if ($_POST['action'] === 'modifier') {
                    $modif = $pdo->prepare('UPDATE projet_reservations SET prenom = ? WHERE atelier_id = ? AND visiteur = ?');
                    $modif->execute([$prenom, $atelier, $visiteur]);
                    $message = $modif->rowCount() ? 'Prénom modifié.' : 'Aucune modification.';
                } else {
                    $message = reserver($pdo, $atelier, $visiteur, $prenom);
                }
                break;
            case 'annuler':
                $message = annuler($pdo, $atelier, $visiteur);
                break;
            default:
                throw new DomainException('Action inconnue.');
        }
    } catch (DomainException $erreur) {
        $message = $erreur->getMessage();
    } catch (PDOException $erreur) {
        error_log($erreur->getMessage());
        $message = 'La demande a échoué. Réessayez dans un instant.';
    }
    $_SESSION['message'] = $message;
    header('Location: index.php', true, 303);
    exit;
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
$lecture = $pdo->prepare('SELECT a.id, a.titre, a.capacite - COUNT(r.id) AS places,
    MAX(CASE WHEN r.visiteur = ? THEN r.prenom END) AS mon_prenom
    FROM projet_ateliers a LEFT JOIN projet_reservations r ON r.atelier_id = a.id
    GROUP BY a.id, a.titre, a.capacite ORDER BY a.id');
$lecture->execute([$visiteur]);
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Réserver un atelier</title>
<link rel="stylesheet" href="style.css">
<script src="app.js" defer></script>
</head>
<body><main>
<h1>Réserver un atelier</h1>
<p>Choisissez votre langage et réservez une place à votre prénom.</p>
<?php if ($message !== ''): ?><p role="status"><?= texte($message) ?></p><?php endif ?>
<?php foreach ($lecture as $ligne):
    $id = (int) $ligne['id'];
    $places = (int) $ligne['places'];
?>
<section>
<h2><?= texte($ligne['titre']) ?></h2>
<p><?= $places === 0 ? 'Complet' : $places . ($places === 1 ? ' place libre' : ' places libres') ?></p>
<?php if ($ligne['mon_prenom'] !== null || $places > 0): ?>
<form method="post">
<input type="hidden" name="atelier" value="<?= $id ?>">
<input type="hidden" name="jeton" value="<?= texte($_SESSION['jeton']) ?>">
<?php if ($ligne['mon_prenom'] !== null): ?>
<p>Réservation au nom de <strong><?= texte($ligne['mon_prenom']) ?></strong>.</p>
<label>Prénom de réservation <input name="prenom" required maxlength="60" value="<?= texte($ligne['mon_prenom']) ?>"></label>
<button name="action" value="modifier">Modifier le prénom</button>
<button name="action" value="annuler" formnovalidate>Annuler ma réservation</button>
<?php else: ?>
<label>Votre prénom <input name="prenom" required maxlength="60" autocomplete="given-name"></label>
<button name="action" value="reserver">Réserver</button>
<?php endif ?>
<span class="apercu" aria-live="polite"></span>
</form>
<?php endif ?>
</section>
<?php endforeach ?>
</main></body></html>
