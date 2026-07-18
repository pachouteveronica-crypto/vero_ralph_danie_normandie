# LoVeHair — Plateforme de prise de rendez-vous (PHP)

Projet web « **LoVeHair** » : un site vitrine + prise de rendez-vous pour clients, avec un **espace admin** pour gérer les rendez-vous (ajout, modification, suppression) et **recherche instantanée**.

---

## Fonctionnalités

- Accueil (`index.php`) : présentation de l’établissement.
- Prendre RDV (`inscrit.php`) : formulaire client.
  - Soumission côté client via `fetch()` (JS) sans rechargement.
  - Enregistrement des RDV dans `Data.json`.
- Espace Admin
  - Connexion (`login.php`) / session (`$_SESSION['admin_connecte']`).
  - Gestion des RDV (`Admins.php`) :
    - Liste de tous les rendez-vous (lecture depuis `Data.json`).
    - Ajout via `ajouter.php`.
    - Modification via `modifier.php`.
    - Suppression via `suprimer.php`.
  - Recherche rapide (`rechercher.php`) :
    - Récupère toutes les données via `api_liste.php`.
    - Filtre côté navigateur (JS) sans recharger.
- Pages informatives
  - À propos (`apropos.php`)
  - Contact (`contact.php`)

---

## Structure du projet

- **Backend (PHP)**
  - `Data.json` : base de données (liste des rendez-vous).
  - `api_liste.php` : renvoie `Data.json` en JSON.
  - `ajouter.php` : ajoute un rendez-vous (retour JSON ou redirection admin).
  - `modifier.php` : modifie un rendez-vous.
  - `suprimer.php` : supprime un rendez-vous.
  - `Admins.php` : interface admin.
  - `login.php` : connexion admin.
  - `rechercher.php` : interface recherche admin.
  - `RendezVous.php` : classe OOP utilisée pour sérialiser/désérialiser les RDV.
  - `admin_users.php` : comptes admin (hash de mots de passe).

- Frontend
  - `style.css` : style global.
  - `js/inscrit.js` : validation + envoi du formulaire RDV (fetch).
  - `js/admins.js` : filtre temps réel côté navigateur (recherche dans le tableau).
  - `js/rechercher.js` : chargement de la liste complète puis filtrage.
  - `js/contact.js` : logique du formulaire contact.

- Ressources
  - `image/` : médias (logo, photos, vidéo).

---

 Règles métier (RDV)

Les règles sont appliquées **côté serveur** dans `ajouter.php` et `modifier.php` :

- Refus si la **date et l’heure** sont dans le **passé**.
- Horaires :
  - ouverture à **07:00** (avant 07:00 refus)
  - fermeture à **20:00** (après 20:00 refus)
- Saturation : limitation à **3 rendez-vous** maximum pour un même couple `(service, date, heure)`.

---

## Identifiants admin (par défaut)

Le fichier `admin_users.php` contient un compte par défaut :

- **username** : `admin`
- **password** : `admin123`

➡️ Recommandation : changer ce mot de passe avant toute mise en production.

---

## Installation / Démarrage (XAMPP)

1. Copier le dossier `projet-final/` dans le dossier web de XAMPP (ex: `htdocs/`).
2. Démarrer **Apache** (et, si nécessaire, MySQL — ici on n’en a pas besoin car `Data.json` sert de stockage).
3. Ouvrir :
   - `http://localhost/projet-final/index.php`
4. Se connecter en admin :
   - `http://localhost/projet-final/login.php`

---

## Notes techniques importantes

- Les données sont stockées dans `Data.json` (pas de base SQL dans ce projet).
- Les pages admin utilisent une **session PHP** pour protéger `Admins.php` et `rechercher.php`.
- La recherche admin charge toutes les données une seule fois (`api_liste.php`) puis filtre côté client.

---

## Fichiers principaux (rappel)

- `index.php` : Accueil
- `inscrit.php` + `js/inscrit.js` : Prendre RDV
- `login.php` : Connexion admin
- `Admins.php` : Gestion admin
- `ajouter.php` / `modifier.php` / `suprimer.php` : CRUD RDV
- `rechercher.php` + `api_liste.php` + `js/rechercher.js` : Recherche instantanée
- `RendezVous.php` : classe OOP RDV




