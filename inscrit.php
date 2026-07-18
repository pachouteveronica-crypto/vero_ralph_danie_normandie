<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prendre RDV — Salon de beauté</title>

    <link rel="stylesheet" href="style.css">
    
</head>
<body>

    <header>
<div class="logo">
            <img src="image/logo.webp" alt="LoVeHair">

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

    <section class="hero">
        <h2>Votre rendez-vous, en quelques clics</h2>
        <p>Choisissez le service, la date et l’heure. Votre demande est confirmée rapidement — prêt pour votre moment beauté.</p>

    </section>

    <div class="form-card">
        <h3>📝 Vos informations</h3>

        <div class="champ">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" placeholder="Entrez votre nom">

            <span class="erreur-msg" id="err-nom"></span>
        </div>

        <div class="champ">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" placeholder="Entrez votre prénom">

            <span class="erreur-msg" id="err-prenom"></span>
        </div>

        <div class="champ">
            <label for="telephone">Téléphone *</label>
            <input type="text" id="telephone" placeholder="Entrez votre numéro">
            <span class="erreur-msg" id="err-telephone"></span>
        </div>

        <div class="champ">
            <label for="service">Service *</label>
            <select id="service">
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
            <input type="date" id="date">
            <span class="erreur-msg" id="err-date"></span>
        </div>

        <div class="champ">
            <label for="heure">Heure *</label>
            <input type="time" id="heure">
            <span class="erreur-msg" id="err-heure"></span>
        </div>


        <button class="btn-inscrire" id="btn-inscrire">
            Confirmer le RDV
        </button>


        <p id="msg-inscription"></p>
    </div>

    <footer>
        <p>Projet Web 1 — Plateforme d'information sur l'établissement</p>
        <p>© 2026 Tous droits réservés</p>
    </footer>

    <script src="js/inscrit.js"></script>
</body>
</html>
