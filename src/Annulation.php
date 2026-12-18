<?php
function annulerReservation(PDO $pdo, string $id, string $dateJour): array
{
    if (!ctype_digit($id)) {
        return ['R8 : réservation inconnue.', 'erreur'];
    }
    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => (int) $id]);
    $resa = $stmt->fetch();

    if ($resa === false) {
        return ['R8 : réservation inconnue.', 'erreur'];
    }
    if ($resa['statut'] === 'annulee') {
        return ['R8 : cette réservation est déjà annulée.', 'erreur'];
    }
    if (!dateValide($dateJour)) {
        return ['R8 : la date du jour est invalide.', 'erreur'];
    }

    $ecart = (int) (new DateTime($dateJour))
        ->diff(new DateTime($resa['date_debut']))->format('%r%a');

    if ($ecart < 0) {
        return ['R8 : la réservation a déjà commencé, annulation impossible.', 'erreur'];
    }
    $pourcent = $ecart >= 7 ? 100 : ($ecart >= 3 ? 50 : 0);
    $remboursement = intdiv((int) $resa['montant'] * $pourcent, 100);

    $upd = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = :jour, remboursement = :remb
         WHERE id = :id"
    );
    $upd->execute([':jour' => $dateJour, ':remb' => $remboursement, ':id' => (int) $id]);

    return ["Réservation $id annulée. Remboursement : $remboursement Ar ($pourcent %).", 'succes'];
}