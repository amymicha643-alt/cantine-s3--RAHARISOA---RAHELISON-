<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Validation.php';
require_once __DIR__ . '/../src/Disponibilite.php';
require_once __DIR__ . '/../src/Calcul.php';
require_once __DIR__ . '/../src/Annulation.php';

use App\Database;

Flight::route('POST /annuler/@id', function (string $id) {
    $donnees  = Flight::request()->data->getData();
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));

    $pdo = Database::connexion();
    [$message, $type] = annulerReservation($pdo, $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour !== '' ? $dateJour : '2026-03-02',
    ]);
});

Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => '2026-03-02',
    ]);
});


Flight::route('POST /reserver', function () {
    $donnees  = Flight::request()->data->getData();
    $client   = trim((string) ($donnees['client'] ?? ''));
    $menu     = (string) ($donnees['menu'] ?? '');
    $couverts = trim((string) ($donnees['couverts'] ?? ''));
    $debut    = trim((string) ($donnees['date_debut'] ?? ''));
    $fin      = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour = trim((string) ($donnees['date_jour'] ?? ''));

    $pdo = Database::connexion();

    $erreur = controlerR1($pdo, $client, $couverts, $menu)
        ?? controlerR2($debut, $fin)
        ?? controlerR3($dateJour, $debut)
        ?? controlerR4($pdo, $debut, $fin, (int) $couverts);

    if ($erreur === null) {
        $stmtPrix = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmtPrix->execute([':code' => $menu]);
        $prix = (int) $stmtPrix->fetchColumn();

        $jours = (int) (new DateTime($debut))->diff(new DateTime($fin))->days + 1;
        $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($debut))->format('%r%a');

        $montant = calculerMontant((int) $couverts, $jours, $prix, $ecart);

        $stmt = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :jour)"
        );
        $stmt->execute([
            ':client'   => $client,
            ':menu'     => $menu,
            ':couverts' => (int) $couverts,
            ':debut'    => $debut,
            ':fin'      => $fin,
            ':jour'     => $dateJour,
            ':montant'  => $montant,
        ]);
        $message = 'Réservation enregistrée. Montant : ' . number_format($montant, 0, ',', ' ') . ' Ar.';
        $type = 'succes';
        $saisie = [];            // formulaire vidé après un succès
    } else {
        $message = $erreur;
        $type = 'erreur';
        $saisie = $donnees;      // on garde ce qui a été tapé
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour !== '' ? $dateJour : '2026-03-02',
    ]);
});

Flight::start();