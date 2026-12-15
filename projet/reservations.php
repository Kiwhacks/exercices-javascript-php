<?php

function reserver(PDO $pdo, int $atelier, string $visiteur, string $prenom): string
{
    // Sérialiser les demandes pour le même atelier, y compris pour la dernière place.
    $pdo->beginTransaction();
    try {
        $lecture = $pdo->prepare('SELECT capacite FROM projet_ateliers WHERE id = ? FOR UPDATE');
        $lecture->execute([$atelier]);
        $capacite = $lecture->fetchColumn();
        if ($capacite === false) {
            throw new DomainException('Cet atelier est introuvable.');
        }

        $lecture = $pdo->prepare('SELECT visiteur FROM projet_reservations WHERE atelier_id = ?');
        $lecture->execute([$atelier]);
        $inscrits = $lecture->fetchAll(PDO::FETCH_COLUMN);
        if (in_array($visiteur, $inscrits, true)) {
            throw new DomainException('Vous avez déjà réservé cet atelier.');
        }
        if (count($inscrits) >= (int) $capacite) {
            throw new DomainException('Cet atelier est désormais complet.');
        }

        $ajout = $pdo->prepare('INSERT INTO projet_reservations (atelier_id, visiteur, prenom) VALUES (?, ?, ?)');
        $ajout->execute([$atelier, $visiteur, $prenom]);
        $pdo->commit();
        return 'Votre place est réservée.';
    } catch (Throwable $erreur) {
        $pdo->rollBack();
        throw $erreur;
    }
}

function annuler(PDO $pdo, int $atelier, string $visiteur): string
{
    $suppression = $pdo->prepare('DELETE FROM projet_reservations WHERE atelier_id = ? AND visiteur = ?');
    $suppression->execute([$atelier, $visiteur]);
    return $suppression->rowCount() ? 'Réservation annulée. La place est libre.' : 'Aucune réservation à annuler.';
}
