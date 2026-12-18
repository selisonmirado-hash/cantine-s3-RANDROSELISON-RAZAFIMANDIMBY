<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
// T1 : réservation (lecture du formulaire, enregistrement avec montant 0)
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();

    // Étape 1 : lire le formulaire
    $client = $_POST['client'];
    $menu = $_POST['menu'];
    $couverts = $_POST['couverts'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $dateJour = $_POST['date_jour'];

    // Étape 2 : enregistrer avec montant 0
    $sql = "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)";
    $req = $pdo->prepare($sql);
    $req->execute([$client, $menu, $couverts, $date_debut, $date_fin, $dateJour]);

    // Étape 3 : réafficher la page avec le message
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation enregistrée.',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();
