<?php
session_start();

// Sèlman admin ki konekte ka accede paj recherche a
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rechercher — Rendez-vous</title>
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
        .search-box {
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
            display: block;
            padding: 14px;
            border: 2px solid #e74427;
            border-radius: 10px;
            font-size: 1.1rem;
        }
        .search-box:focus { outline: none; }
        #resultats { width: 95%; margin: 10px auto; }
        #resultats table { width: 100%; border-collapse: collapse; }
        #resultats th, #resultats td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        #resultats th { background: #e74427; color: white; }
        #resultats tr:nth-child(even) { background: #f9f9f9; }
        #compteur { text-align: center; color: #666; margin-bottom: 10px; }
        #chargement { text-align: center; padding: 20px; color: #999; }
    </style>
</head>
<body>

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
                <li><a href="contact.php">Contact</a></li>
                <li><a href="Admins.php">Admins</a></li>
                <li><a href="rechercher.php">Rechercher</a></li>
                <li><a href="logout.php" style="color:#e74427;">Déconnexion</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <h2 style="text-align:center; padding-top:20px;">🔎 Retrouvez le bon rendez-vous, instantanément</h2>
        <p style="text-align:center; color:#666;">Filtre en temps réel — sans recharger la page. Identifiez une réservation en quelques secondes.</p>

        <input type="text" id="barre-recherche" class="search-box"
               placeholder="Tapez nom, prénom, téléphone, service, date ou heure..." disabled>


        <p id="compteur"></p>
        <div id="resultats">
            <p id="chargement">⏳ Chargement des données...</p>
        </div>

    </section>

    <footer>
        <p>Projet Web 1 — Plateforme d'information sur l'établissement</p>
        <p>© 2026 Tous droits réservés</p>
    </footer>

    <script src="js/rechercher.js"></script>
</body>
</html>
