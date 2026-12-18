<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Affiche la page avec un message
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
// Vérifie si une date existe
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

    return checkdate((int)$mois, (int)$jour, (int)$annee);
}

// T5 
function calculerMontant($couverts, $date_debut, $date_fin, $dateJour, $prix)
{
    $jours = (strtotime($date_fin) - strtotime($date_debut)) / 86400 + 1;
    $repas = $couverts * $jours;
    // R5 
    $montant = $repas * $prix;
    $ecart = (strtotime($date_debut) - strtotime($dateJour)) / 86400;
    // 10 %
    if ($ecart >= 2 && $ecart <= 4) {
        $montant = $montant + intdiv($montant * 10, 100);
    }
    // R6 
    if ($repas >= 100) {
        $montant = $montant - intdiv($montant * 10, 100);
    }
    // R7 
    $montant = intdiv($montant + 99, 100) * 100;
    return $montant;
}


Flight::route('GET /', function () {
    $pdo = Database::connexion();

    afficher($pdo, null, 'succes', [], '2026-03-02');
});

// Réservation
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

    // R1
    if (strlen($client) < 1 || strlen($client) > 40) {
        $erreur = 'R1 : le nom doit compter de 1 à 40 caractères.';
    }
    elseif (!ctype_digit($couverts) || (int)$couverts < 1 || (int)$couverts > 50) {
        $erreur = 'R1 : les couverts doivent être entre 1 et 50.';
    }
    elseif ($ligneMenu == false) {
        $erreur = 'R1 : ce menu n existe pas.';
    }

    // R2
    elseif (!dateExiste($date_debut) || !dateExiste($date_fin)) {
        $erreur = 'R2 : les dates sont invalides.';
    }
    elseif ($date_fin < $date_debut) {
        $erreur = 'R2 : la date de fin doit être après la date de début.';
    }
    elseif ((strtotime($date_fin) - strtotime($date_debut)) / 86400 + 1 > 5) {
        $erreur = 'R2 : la durée maximale est de 5 jours.';
    }

    // R3
    elseif ((strtotime($date_debut) - strtotime($dateJour)) / 86400 < 2) {
        $erreur = 'R3 : la réservation doit commencer au moins 2 jours après.';
    }

    // R4
    else {

        $jour = $date_debut;

        while ($jour <= $date_fin) {

            $req = $pdo->prepare("
                SELECT COALESCE(SUM(couverts), 0)
                FROM reservations
                WHERE statut = 'confirmee'
                AND date_debut <= ?
                AND date_fin >= ?
            ");
            $req->execute([$jour, $jour]);

            $total = (int)$req->fetchColumn();

            if ($total + (int)$couverts > 120) {
                $erreur = 'R4 : capacité maximale de 120 couverts dépassée le ' . $jour;
                break;
            }
            $jour = (new DateTimeImmutable($jour))
                ->modify('+1 day')
                ->format('Y-m-d');
        }
    }

    if ($erreur != '') {
        afficher($pdo, $erreur, 'erreur', $saisie, $dateJour);
        return;
    }
    // prix du menu
    $req = $pdo->prepare('SELECT prix FROM menus WHERE code = ?');
    $req->execute([$menu]);
    $prix = (int)$req->fetchColumn();

    // Calcul  R5, R6 et R7
    $montant = calculerMontant(
        (int)$couverts,
        $date_debut,
        $date_fin,
        $dateJour,
        $prix
    );

    $sql = "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES (?, ?, ?, ?, ?, ?, 'confirmee', ?)";

    $req = $pdo->prepare($sql);

    $req->execute([
        $client,
        $menu,
        $couverts,
        $date_debut,
        $date_fin,
        $montant,
        $dateJour
    ]);

    afficher(
        $pdo,
        'Réservation enregistrée. Montant : ' . $montant . ' Ar',
        'succes',
        [],
        $dateJour
    );
});

Flight::route('POST /annuler/@id', function ($id) {
    $pdo = Database::connexion();
    $dateJour = $_POST['date_jour'];

    $req = $pdo->prepare('SELECT * FROM reservations WHERE id = ?');
    $req->execute([$id]);
    $reservation = $req->fetch();

    $erreur = '';
    $pourcentage = 0;

    if ($reservation == false) {
        $erreur = 'R8 : réservation inconnue.';
    }
    elseif ($reservation['statut'] == 'annulee') {
        $erreur = 'R8 : cette réservation est déjà annulée.';
    }
    elseif (!dateExiste($dateJour)) {
        $erreur = 'R8 : la date du jour est invalide.';
    }
    else {
        $ecart = (strtotime($reservation['date_debut']) - strtotime($dateJour)) / 86400;

        if ($ecart < 0) {
            $erreur = 'R8 : la réservation a déjà commencé.';
        }
        elseif ($ecart >= 7) {
            $pourcentage = 100;
        }
        elseif ($ecart >= 3) {
            $pourcentage = 50;
        }
    }

    if ($erreur != '') {
        afficher($pdo, $erreur, 'erreur', [], $dateJour);
        return;
    }

    $remboursement = intdiv((int)$reservation['montant'] * $pourcentage, 100);

    $req = $pdo->prepare("
        UPDATE reservations
        SET statut = 'annulee', date_annulation = ?, remboursement = ?
        WHERE id = ?
    ");
    $req->execute([$dateJour, $remboursement, $id]);

    afficher(
        $pdo,
        'Réservation n° ' . $id . ' annulée. Remboursement : ' . $remboursement . ' Ar (' . $pourcentage . ' %)',
        'succes',
        [],
        $dateJour
    );
});

Flight::start();
