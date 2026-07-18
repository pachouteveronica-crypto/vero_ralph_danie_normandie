<?php
session_start();

// Protection admin
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: login.php');
    exit;
}

$data = json_decode(file_get_contents('Data.json'), true);
if (!is_array($data)) {
    $data = [];
}
$rdvAModifier = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    $nomMod     = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $prenomMod  = htmlspecialchars(trim($_POST['prenom'] ?? ''));
    $telMod     = htmlspecialchars(trim($_POST['telephone'] ?? ''));
    $serviceMod = htmlspecialchars(trim($_POST['service'] ?? ''));
    $dateMod    = htmlspecialchars(trim($_POST['date'] ?? ''));
    $heureMod   = htmlspecialchars(trim($_POST['heure'] ?? ''));

    // Bloquer la modification vers une date/heure passées (sécurité côté serveur)
    $now = new DateTime('now');
    $rdvDateTimeStr = trim($dateMod) . ' ' . trim($heureMod);
    $rdvDateTime = DateTime::createFromFormat('Y-m-d H:i', $rdvDateTimeStr);

    if (!$rdvDateTime) {
        header('Location: Admins.php?erreur=date_invalide');
        exit;
    }

    if ($rdvDateTime < $now) {
        header('Location: Admins.php?erreur=rdv_passe');
        exit;
    }

// Règle demandée : pour AUJOURD'HUI, on accepte tant que l'heure n'est pas encore passée.
// La condition globale "rdvDateTime < now" bloque déjà les rendez-vous dans le passé.
// Donc, on ne bloque pas ici quand rdvDateTime > now.


// Règles horaires :

    // - Avant 07:00 => refus
    // - Après 20:00 (8h00 PM) => refus
    // (07:00 et 20:00 sont autorisés)
    $opening = (clone $rdvDateTime)->setTime(7, 0, 0);
    $closing = (clone $rdvDateTime)->setTime(20, 0, 0);

    if ($rdvDateTime < $opening) {
        header('Location: Admins.php?erreur=ouverture');
        exit;
    }

    if ($rdvDateTime > $closing) {
        header('Location: Admins.php?erreur=ferme');
        exit;
    }

    // Empêcher plus de 3 RDV pour (service + date + heure) lors de la modification
    $nbConflits = 0;
    foreach ($data as $e) {
        $idE = (int)($e['id'] ?? 0);
        if ($idE === $id) {
            continue; // on exclut le RDV en cours de modification
        }

        $itemService = (string)($e['service'] ?? '');
        $itemDate    = (string)($e['date'] ?? '');
        $itemHeure   = (string)($e['heure'] ?? '');

        if ($itemService === $serviceMod && $itemDate === $dateMod && $itemHeure === $heureMod) {
            $nbConflits++;
        }
    }

    if ($nbConflits >= 3) {
        header('Location: Admins.php?erreur=creneau_sature');
        exit;
    }

    foreach ($data as $clef => $e) {
        if ((int)($e['id'] ?? 0) === $id) {
            $data[$clef]['nom'] = $nomMod;
            $data[$clef]['prenom'] = $prenomMod;
            $data[$clef]['telephone'] = $telMod;
            $data[$clef]['service'] = $serviceMod;
            $data[$clef]['date'] = $dateMod;
            $data[$clef]['heure'] = $heureMod;
            break;
        }
    }

    file_put_contents('Data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header('Location: Admins.php?succes=modifie');
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    foreach ($data as $e) {
        if ((int)($e['id'] ?? 0) === $id) {
            $rdvAModifier = $e;
            break;
        }
    }
}

if (!$rdvAModifier) {
    header('Location: Admins.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un rendez-vous</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
<div class="logo">
            <img src="image/logo.webp" alt="Salon de beauté">
            <h1>LoVeHaitr</h1>

        </div>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>

                <li><a href="apropos.php">À propos</a></li>
                <li><a href="contact.php">Contact</a></li>

                <li><a href="Admins.php">Admins</a></li>
                <li><a href="logout.php" style="color:#e74427;">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

  

        <div class="hero">
            <div class="form-card">
                <form method="POST" action="modifier.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($rdvAModifier['id'] ?? '') ?>">

                    <h3>✏️ Modifier le rendez-vous</h3>
                    <p style="text-align:center; color:#444; font-weight:600; margin-top:8px;">
                        Remplissez le formulaire et confirmez la modification.
                    </p>

                    <div class="champ">
                        <label for="nom">Nom *</label>
                        <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" value="<?= htmlspecialchars($rdvAModifier['nom'] ?? '') ?>">
                        <span class="erreur-msg" id="err-nom"></span>
                    </div>

                    <div class="champ">
                        <label for="prenom">Prénom *</label>
                        <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prénom" value="<?= htmlspecialchars($rdvAModifier['prenom'] ?? '') ?>">
                        <span class="erreur-msg" id="err-prenom"></span>
                    </div>

                    <div class="champ">
                        <label for="telephone">Téléphone *</label>
                        <input type="text" name="telephone" id="telephone" placeholder="Entrez votre numéro" value="<?= htmlspecialchars($rdvAModifier['telephone'] ?? '') ?>">
                        <span class="erreur-msg" id="err-telephone"></span>
                    </div>

                    <div class="champ">
                        <label for="service">Service *</label>
                        <select name="service" id="service">
                            <option value="">-- Sélectionnez --</option>
                            <option value="Coiffure" <?= (isset($rdvAModifier['service']) && $rdvAModifier['service'] === 'Coiffure') ? 'selected' : '' ?>>Coiffure</option>
                            <option value="Maquillage" <?= (isset($rdvAModifier['service']) && $rdvAModifier['service'] === 'Maquillage') ? 'selected' : '' ?>>Maquillage</option>
                            <option value="Manucure" <?= (isset($rdvAModifier['service']) && $rdvAModifier['service'] === 'Manucure') ? 'selected' : '' ?>>Manucure</option>
                            <option value="Épilation" <?= (isset($rdvAModifier['service']) && $rdvAModifier['service'] === 'Épilation') ? 'selected' : '' ?>>Épilation</option>
                        </select>
                        <span class="erreur-msg" id="err-service"></span>
                    </div>

                    <div class="champ">
                        <label for="date">Date *</label>
                        <input type="date" name="date" id="date" value="<?= htmlspecialchars($rdvAModifier['date'] ?? '') ?>">
                        <span class="erreur-msg" id="err-date"></span>
                    </div>

                    <div class="champ">
                        <label for="heure">Heure *</label>
                        <input type="time" name="heure" id="heure" value="<?= htmlspecialchars($rdvAModifier['heure'] ?? '') ?>">
                        <span class="erreur-msg" id="err-heure"></span>
                    </div>

                    <button type="submit" class="btn-inscrire" id="btn-inscrire">Enregistrer</button>
                    <p id="msg-inscription"></p>
                </form>
            </div>
    </div>


    <footer>
        <p>Projet Web 1 — Plateforme d'information sur l'établissement</p>
        <p>© 2026 Tous droits réservés</p>
    </footer>

</body>
</html>

