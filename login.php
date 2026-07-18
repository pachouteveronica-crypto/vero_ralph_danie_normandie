<?php
session_start();

// Si déjà connecté, rediriger directement vers le panneau admin
if (isset($_SESSION['admin_connecte']) && $_SESSION['admin_connecte'] === true) {
    header('Location: Admins.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utilisateur = trim($_POST['utilisateur'] ?? '');
    $motdepasse  = trim($_POST['motdepasse'] ?? '');

    // Comptes admin (hash de mot de passe)
    $comptes = require 'admin_users.php';

    if (isset($comptes[$utilisateur])) {
        $hash = $comptes[$utilisateur]['hash'] ?? '';
        if ($hash && password_verify($motdepasse, $hash)) {
            $_SESSION['admin_connecte'] = true;
            $_SESSION['admin_nom'] = $comptes[$utilisateur]['nom'] ?? $utilisateur;
            header('Location: Admins.php');
            exit;
        }
    }

    $erreur = 'Nom d\'utilisateur ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin — Gestion des étudiants</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #e74427;
        }
        .login-container form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .login-container input {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            width: 100%;
        }
        .login-container input:focus {
            outline: none;
            border-color: #e74427;
        }
        .login-container button {
            background: #e74427;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .login-container button:hover { opacity: 0.85; }
        .erreur {
            background: #fdecea;
            color: #c0392b;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-size: 0.9rem;
        }
        .retour-lien {
            text-align: center;
            margin-top: 15px;
            font-size: 0.9rem;
        }
        .retour-lien a { color: #e74427; }
    </style>
</head>
<body>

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
            </ul>
        </nav>
    </header>

    <section>
        <div class="login-container">
            <h2>🔒 Connexion Admin</h2>


            <?php if ($erreur): ?>
                <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <input type="text" name="utilisateur" placeholder="Nom d'utilisateur" required autocomplete="username">
                <input type="password" name="motdepasse" placeholder="Mot de passe" required autocomplete="current-password">
                <button type="submit">Se connecter</button>
            </form>

            <div class="retour-lien">
                <a href="index.php">← Retour à l'accueil</a>
            </div>
        </div>
    </section>

    <footer>
        <p>Projet Web 1 — Plateforme d'information sur l'établissement</p>
        <p>© 2026 Tous droits réservés</p>
    </footer>

</body>
</html>
