<?php
// T2 - R1 : vérifie le nom (1 à 40 caractères), les couverts (entier de 1 à 50) et le menu.
function controlerR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
{
    $longueur = mb_strlen($client);
    if ($longueur < 1 || $longueur > 40) {
        return 'R1 : le nom doit faire de 1 à 40 caractères.';
    }
    if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        return 'R1 : les couverts doivent être un entier de 1 à 50.';
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    if ((int) $stmt->fetchColumn() === 0) {
        return 'R1 : menu inconnu.';
    }
    return null;
}

function dateValide(string $texte): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $texte);
    return $d !== false && $d->format('Y-m-d') === $texte;
}

function controlerR2(string $debut, string $fin): ?string
{
    if (!dateValide($debut) || !dateValide($fin)) {
        return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
    }
    $ecart = (int) (new DateTime($debut))->diff(new DateTime($fin))->format('%r%a');
    if ($ecart < 0) {
        return 'R2 : la date de fin est avant la date de début.';
    }
    if ($ecart + 1 > 5) {
        return 'R2 : la durée maximale est de 5 jours.';
    }
    return null;
}