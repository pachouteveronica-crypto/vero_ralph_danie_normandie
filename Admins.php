<?php
session_start();

// Protection : sèlman admin ki konekte ka wè paj sa a
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: login.php');
    exit;
}

$etudiants = json_decode(file_get_contents('Data.json'), true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panneau Admin-Gestion des RDV</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-bar {
            background: #111312;
            color: white;
            padding: 8px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }
        .admin-bar a.logout-btn {
            background: #e74427;
            color: white;
            padding: 5px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }
        .admin-bar a.logout-btn:hover { opacity: 0.85; }
        table { width: 95%; margin: 20px auto; border-collapse: collapse; }
        table th, table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        table th { background: #e74427; color: white; }
        table tr:nth-child(even) { background: #f9f9f9; }
        .btn-action { padding: 5px 12px; border-radius: 6px; text-decoration: none; font-size: 0.85rem; }
        .btn-modifier { background: #f39c12; color: white; }
        .btn-supprimer { background: #e74c3c; color: white; }
        .succes-msg { color: #27ae60; text-align: center; padding: 10px; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Barre d'état admin -->
        <div class="admin-bar">
        <span>👤 Connecté en tant qu'admin</span>
        <a href="logout.php" class="logout-btn">Se déconnecter</a>
    </div>


    <header>
<div class="logo">
            <img src="image/logo.webp" alt="Salon de beauté">
            <h1>LoVeHair</h1>

        </div>
        <nav>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="apropos.php">À propos</a></li>
                <li><a href="inscrit.php">Prendre RDV</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="Admins.php">Admins</a></li>
            </ul>
        </nav>


    </header>

    <?php if (isset($_GET['succes'])): ?>
        <p class="succes-msg">
            <?php
            $msg = $_GET['succes'];
            if ($msg === 'supprime') echo '✅ client supprimé avec succès.';
            elseif ($msg === 'ajoute') echo '✅ client ajouté avec succès.';
            elseif ($msg === 'modifie') echo '✅ client modifié avec succès.';
            else echo '✅ Action effectuée avec succès.';
            ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['erreur'])): ?>
        <p class="erreur-msg-admin" style="color:#e74c3c; text-align:center; padding:10px; font-weight:bold;">
            <?php
            $err = $_GET['erreur'];
            $map = [
                'date_invalide'     => '❌ Date/heure invalide.',
                'rdv_passe'         => '❌ Vous ne pouvez pas prendre un rendez-vous dans le passé .',
                'ouverture'        => '⏰ On ouvrira à 7h00 AM.',
                'ferme'            => '⛔ C’est déjà fermé.',
                'champs_manquants' => '❌ Champs requis manquants.',
                'creneau_sature'    => '❌ Il y a déjà plusieurs rendez-vous à cette heure. Je vous en prie Réessayez.',
                ''                 => '❌ Erreur inconnue.',
            ];

            echo $map[$err] ?? '❌ Erreur inconnue.';
            ?>
        </p>
    <?php endif; ?>


    <!-- Formulaire d'ajout (seulement admin voit ça) -->
    <section class="formulaire">
        <div class="form-card">
            <h3>➕ Ajouter un rendez-vous</h3>
            <p style="text-align:center; color:#444; font-weight:600; margin-top:8px;">
                Remplissez le formulaire et confirmez l'ajout.
            </p>

            <form method="POST" action="ajouter.php">
                <input type="hidden" name="mode" value="ajout">

                <div class="champ">
                    <label for="nom">Nom *</label>
                    <input type="text" name="nom" id="nom" placeholder="Entrez votre nom" required>
                    <span class="erreur-msg" id="err-nom"></span>
                </div>

                <div class="champ">
                    <label for="prenom">Prénom *</label>
                    <input type="text" name="prenom" id="prenom" placeholder="Entrez votre prénom" required>
                    <span class="erreur-msg" id="err-prenom"></span>
                </div>

                <div class="champ">
                    <label for="telephone">Téléphone *</label>
                    <input type="text" name="telephone" id="telephone" placeholder="Entrez votre numéro" required>
                    <span class="erreur-msg" id="err-telephone"></span>
                </div>

                <div class="champ">
                    <label for="service">Service *</label>
                    <select name="service" id="service" required>
                        <option value="">-- Sélectionnez --</option>
                        <option value="Coiffure">Coiffure</option>
                        <option value="Maquillage">Maquillage</option>
                        <option value="Manucure">Manucure</option>
                        <option value="Épilation">Épilation</option>
                    </select>
                    <span class="erreur-msg" id="err-service"></span>
                </div>

                <div class="champ">
                    <label for="date">Date *</label>
                    <input type="date" name="date" id="date" required>
                    <span class="erreur-msg" id="err-date"></span>
                </div>

                <div class="champ">
                    <label for="heure">Heure *</label>
                    <input type="time" name="heure" id="heure" required>
                    <span class="erreur-msg" id="err-heure"></span>
                </div>

                <button type="submit" class="btn-inscrire" id="btn-inscrire">Ajouter</button>
                <p id="msg-inscription"></p>
            </form>
        </div>
    </section>


    <!-- Barre de recherche JS (filtre en temps réel, sans recharger) -->
    <div style="width:95%; margin:15px auto;">
        <input type="text" id="recherche" placeholder="🔍 Rechercher par nom, prénom ou sexe..."
               style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; font-size:1rem;">
    </div>

    <table id="tableau-etudiants">
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Service</th>
            <th>Date & Heure</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($etudiants as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['id']) ?></td>
                <td><?= htmlspecialchars($e['nom']) ?></td>
                <td><?= htmlspecialchars($e['prenom']) ?></td>
                <td><?= htmlspecialchars($e['telephone'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['service'] ?? '') ?></td>
                <td><?= htmlspecialchars($e['date'] ?? '') ?> <?= htmlspecialchars($e['heure'] ?? '') ?></td>

                <td>
                    <a href="modifier.php?id=<?= $e['id'] ?>" class="btn-action btn-modifier">Modifier</a>
                    <a href="suprimer.php?id=<?= $e['id'] ?>"
                       class="btn-action btn-supprimer"
                       onclick="return confirm('Supprimer ce rendez-vous ?')">anuller</a>

                </td>
            </tr>
        <?php endforeach ?>
    </table>

    <footer>
        <p>Projet Web 1 — Plateforme d'information sur l'établissement</p>
        <p>© 2026 Tous droits réservés</p>
    </footer>

    <script src="js/admins.js"></script>
</body>
</html>
