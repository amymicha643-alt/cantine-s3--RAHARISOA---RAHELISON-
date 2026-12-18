<?php

function controlerR3(string $dateJour, string $debut): ?string
{
    if (!dateValide($dateJour)) {
        return 'R3 : la date du jour est invalide.';
    }
    $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($debut))->format('%r%a');
    if ($ecart < 2) {
        return 'R3 : la réservation doit commencer au moins 2 jours après la date du jour.';
    }
    return null;
}

function controlerR4(PDO $pdo, string $debut, string $fin, int $couverts): ?string
{
    $stmt = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0) FROM reservations
         WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour2"
    );
    $jour = new DateTime($debut);
    $last = new DateTime($fin);
    while ($jour <= $last) {
        $stmt->execute([':jour' => $jour->format('Y-m-d'), ':jour2' => $jour->format('Y-m-d')]);
        if ((int) $stmt->fetchColumn() + $couverts > 120) {
            return 'R4 : plus assez de places le ' . $jour->format('Y-m-d') . '.';
        }
        $jour->modify('+1 day');
    }
    return null;
}