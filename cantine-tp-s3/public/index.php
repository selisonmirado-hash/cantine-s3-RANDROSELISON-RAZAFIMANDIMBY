<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Affiche la page avec un message (sert à la réussite et aux erreurs)
function afficher($pdo, $message, $type, $saisie, $dateJour)
{
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}


function dateExiste($date)
{
    if (strlen($date) != 10) {
        return false;
    }
    $morceaux = explode('-', $date);
    if (count($morceaux) != 3) {
        return false;
    }
    $annee = $morceaux[0];
    $mois = $morceaux[1];
    $jour = $morceaux[2];

    if (!ctype_digit($annee) || !ctype_digit($mois) || !ctype_digit($jour)) {
        return false;
    }
    return checkdate((int) $mois, (int) $jour, (int) $annee);
}


Flight::route('GET /', function () {
    $pdo = Database::connexion();
    afficher($pdo, null, 'succes', [], '2026-03-02');
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();

    $client = trim($_POST['client']);
    $menu = $_POST['menu'];
    $couverts = trim($_POST['couverts']);
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $dateJour = $_POST['date_jour'];

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $date_debut,
        'date_fin' => $date_fin,
    ];

    $reqMenu = $pdo->prepare('SELECT code FROM menus WHERE code = ?');
    $reqMenu->execute([$menu]);
    $ligneMenu = $reqMenu->fetch();

    $erreur = '';

    if (strlen($client) < 1 || strlen($client) > 40) {
        $erreur = 'R1 : le nom du client doit compter de 1 à 40 caractères.';
    } elseif (!ctype_digit($couverts) || $couverts < 1 || $couverts > 50) {
        $erreur = 'R1 : les couverts par jour doivent être un entier de 1 à 50.';
    } elseif ($ligneMenu == false) {
        $erreur = "R1 : ce menu n'existe pas.";
    } elseif (!dateExiste($date_debut) || !dateExiste($date_fin)) {
        $erreur = 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
    } elseif ($date_fin < $date_debut) {
        $erreur = 'R2 : la date de fin ne peut pas être avant la date de début.';
    } elseif ((strtotime($date_fin) - strtotime($date_debut)) / 86400 + 1 > 5) {
        $erreur = 'R2 : la durée est de 5 jours au plus.';
    }
    if ($erreur != '') {
        afficher($pdo, $erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    $sql = "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)";
    $req = $pdo->prepare($sql);
    $req->execute([$client, $menu, $couverts, $date_debut, $date_fin, $dateJour]);

    afficher($pdo, 'Réservation enregistrée.', 'succes', [], $dateJour);
});

Flight::start();