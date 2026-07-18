<?php
/**
 * ajouter.php
 * Aksepte soumisyon de DEUX sours :
 *   1. inscrit.php (piblik) — pa bezwen session
 *   2. Admins.php (admin) — bezwen session
 *
 * Diferans : si admin ki ajoute, li redirije sou Admins.php
 *            si yon etidyan ki enskri, nou reponn ak JSON pou fetch()
 */
session_start();

function wantsJson(): bool {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $xrw = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';

    // In our case: ajout depuis fetch avec Content-Type application/x-www-form-urlencoded
    // On détecte aussi l'Accept json.
    return (
        stripos($accept, 'application/json') !== false ||
        (strtolower($xrw) === 'fetch') ||
        stripos($contentType, 'application/x-www-form-urlencoded') !== false
    );
}


$isJsonRequest = wantsJson();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isJsonRequest) {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => 'Méthode invalide.']);
    } else {
        header('Location: index.php');
    }
    exit;
}


$nom        = htmlspecialchars(trim($_POST['nom'] ?? ''));
$prenom     = htmlspecialchars(trim($_POST['prenom'] ?? ''));
$telephone  = htmlspecialchars(trim($_POST['telephone'] ?? ''));
$service    = htmlspecialchars(trim($_POST['service'] ?? ''));
$date        = htmlspecialchars(trim($_POST['date'] ?? ''));
$heure       = htmlspecialchars(trim($_POST['heure'] ?? ''));

// Bloquer les rendez-vous avec date ET heure passées (sécurité côté serveur)
$now = new DateTime('now');
$rdvDateTimeStr = trim($date) . ' ' . trim($heure);
$rdvDateTime = DateTime::createFromFormat('Y-m-d H:i', $rdvDateTimeStr);

if (!$rdvDateTime) {
    $msg = '❌ Date/heure invalide.';
    if ($isJsonRequest) {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => $msg]);
    } else {
        if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
            header('Location: Admins.php?erreur=date_invalide');
        } else {
            header('Content-Type: application/json');
            echo json_encode(['erreur' => $msg]);
        }
    }
    exit;
}

// Interdiction : si la date/heure est dans le passé
if ($rdvDateTime < $now) {
    $msg = '❌ Vous ne pouvez pas prendre un rendez-vous dans le passé (date et heure).';

    if ($isJsonRequest) {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => $msg]);
    } else {
        if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
            header('Location: Admins.php?erreur=rdv_passe');
        } else {
            header('Content-Type: application/json');
            echo json_encode(['erreur' => $msg]);
        }
    }
    exit;
}

// Règle demandée : pour AUJOURD'HUI, on accepte tant que l'heure n'est pas encore passée.
// La condition globale "rdvDateTime < now" bloque déjà les rendez-vous dans le passé.
// Donc, on ne bloque pas ici quand rdvDateTime > now.


// Règles horaires :
// - Avant 07:00 => "On ouvrira a 7h00 AM"
// - Après 20:00 (8h00 PM) => "c'est deja fermer"
$opening = (clone $rdvDateTime)->setTime(7, 0, 0);
$closing = (clone $rdvDateTime)->setTime(20, 0, 0);

if ($rdvDateTime < $opening) {
    $msg = 'On ouvrira a 7h00 AM';
    if ($isJsonRequest) {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => $msg]);
    } else {
        if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
            header('Location: Admins.php?erreur=ouverture');
        } else {
            header('Content-Type: application/json');
            echo json_encode(['erreur' => $msg]);
        }
    }
    exit;
}

if ($rdvDateTime > $closing) {
    $msg = 'c\'est deja fermer';
    if ($isJsonRequest) {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => $msg]);
    } else {
        if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
            header('Location: Admins.php?erreur=ferme');
        } else {
            header('Content-Type: application/json');
            echo json_encode(['erreur' => $msg]);
        }
    }
    exit;
}


if ($nom === '' || $prenom === '' || $telephone === '' || $service === '' || $date === '' || $heure === '') {


    // Si l'utilisateur envoie via fetch, on répond JSON (zéro redirection)
    if ($isJsonRequest) {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => 'Champs requis manquants.']);
        exit;
    }

    // Sinon (navigation normale), si admin on redirige
    if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
        header('Location: Admins.php?erreur=champs_manquants');
    } else {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => 'Champs requis manquants.']);
    }
    exit;
}



$data = json_decode(file_get_contents('Data.json'), true);
if (!is_array($data)) {
    $data = [];
}

// Empêcher plus de 3 RDV pour (service + date + heure)
$nbConflits = 0;
foreach ($data as $item) {
    $itemService = (string)($item['service'] ?? '');
    $itemDate    = (string)($item['date'] ?? '');
    $itemHeure   = (string)($item['heure'] ?? '');

    if ($itemService === $service && $itemDate === $date && $itemHeure === $heure) {
        $nbConflits++;
    }
}

if ($nbConflits >= 3) {
    $msg = '❌ Il y a déjà plusieurs rendez-vous à cette heure. Je vous en prie Réessayez.';

    // Si l'utilisateur envoie via fetch, on répond JSON (zéro redirection)
    if ($isJsonRequest) {
        header('Content-Type: application/json');
        echo json_encode(['erreur' => $msg]);
    } else {
        if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
            header('Location: Admins.php?erreur=creneau_sature');
        } else {
            header('Content-Type: application/json');
            echo json_encode(['erreur' => $msg]);
        }
    }
    exit;
}



// Génère un id unique
$maxId = 0;
foreach ($data as $item) {
    if ((int)($item['id'] ?? 0) > $maxId) $maxId = (int)$item['id'];
}

$data[] = [
    'id' => $maxId + 1,
    'nom' => $nom,
    'prenom' => $prenom,
    'telephone' => $telephone,
    'service' => $service,
    'date' => $date,
    'heure' => $heure
];



file_put_contents('Data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Si admin (soumission via formulaire admin) → redirige; sinon → réponse pour fetch()
if (!$isJsonRequest && (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true)) {
    header('Location: Admins.php?succes=ajoute');
    exit;
}

header('Content-Type: application/json');
echo json_encode(['succes' => true]);
exit;
?>

