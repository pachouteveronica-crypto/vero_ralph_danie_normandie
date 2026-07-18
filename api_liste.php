<?php
/**
 * api_liste.php
 * Retourne la liste complète des rendez-vous au format JSON.
 * Appelé par fetch() dans rechercher.php (et peut être utilisé ailleurs).
 * Utilise la classe RendezVous (OOP) pour traiter les données.
 */

header('Content-Type: application/json');
require_once 'RendezVous.php';

$donnees = json_decode(file_get_contents('Data.json'), true);


if (!is_array($donnees)) {
    echo json_encode([]);
    exit;
}

// Utilisation de la classe Etudiant (OOP) — conversion via fromArray + toArray
$resultat = [];
foreach ($donnees as $item) {
    $rdv = RendezVous::fromArray($item);
    $resultat[] = $rdv->toArray();

}

echo json_encode($resultat, JSON_UNESCAPED_UNICODE);
?>
