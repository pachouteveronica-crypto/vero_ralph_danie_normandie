/**
 * js/rechercher.js
 * Charge tous les rendez-vous via fetch() UNE SEULE FOIS,
 * puis filtre les résultats en JS sans nouvel appel serveur.
 */
let tousLesRendezVous = [];

document.addEventListener('DOMContentLoaded', function () {
    chargerDonnees();

    const barre = document.getElementById('barre-recherche');
    if (!barre) return;

    barre.addEventListener('input', function () {
        const terme = this.value.toLowerCase().trim();

        if (terme === '') {
            afficherResultats(tousLesRendezVous);
            return;
        }

        const filtres = tousLesRendezVous.filter(function (e) {
            return (
                (e.nom || '').toLowerCase().includes(terme) ||
                (e.prenom || '').toLowerCase().includes(terme) ||
                (e.telephone || '').toLowerCase().includes(terme) ||
                (e.service || '').toLowerCase().includes(terme) ||
                (e.date || '').toLowerCase().includes(terme) ||
                (e.heure || '').toLowerCase().includes(terme)
            );
        });

        afficherResultats(filtres);
    });
});

/**
 * Appelle api_liste.php via fetch() et stocke les données en mémoire
 */
function chargerDonnees() {
    fetch('api_liste.php')
        .then(function (reponse) {
            if (!reponse.ok) throw new Error('Erreur réseau : ' + reponse.status);
            return reponse.json();
        })
        .then(function (donnees) {
            tousLesRendezVous = Array.isArray(donnees) ? donnees : [];
            afficherResultats(tousLesRendezVous);

            const barre = document.getElementById('barre-recherche');
            barre.disabled = false;
            barre.focus();

            document.getElementById('chargement').style.display = 'none';
        })
        .catch(function (erreur) {
            console.error('Erreur chargement :', erreur);
            document.getElementById('chargement').textContent = '❌ Impossible de charger les rendez-vous.';
        });
}

/**
 * Construit le tableau HTML et l'injecte dans le DOM via innerHTML
 */
function afficherResultats(liste) {
    const conteneur = document.getElementById('resultats');
    document.getElementById('compteur').textContent = liste.length + ' rendez-vous trouvé(s)';

    if (liste.length === 0) {
        conteneur.innerHTML = '<p style="text-align:center;color:#e74427;">Aucun rendez-vous trouvé.</p>';
        return;
    }

    let html = '<table>';
    html += '<tr>' +
        '<th>Id</th>' +
        '<th>Nom</th>' +
        '<th>Prénom</th>' +
        '<th>Téléphone</th>' +
        '<th>Service</th>' +
        '<th>Date</th>' +
        '<th>Heure</th>' +
        '<th>Actions</th>' +
    '</tr>';

    liste.forEach(function (e) {
        html += '<tr>';
        html += '<td>' + (e.id ?? '') + '</td>';
        html += '<td>' + (e.nom ?? '') + '</td>';
        html += '<td>' + (e.prenom ?? '') + '</td>';
        html += '<td>' + (e.telephone ?? '') + '</td>';
        html += '<td>' + (e.service ?? '') + '</td>';
        html += '<td>' + (e.date ?? '') + '</td>';
        html += '<td>' + (e.heure ?? '') + '</td>';
        html += '<td>';
        html += '<a href="modifier.php?id=' + e.id + '" style="background:#f39c12;color:white;padding:6px 12px;border-radius:8px;text-decoration:none;font-size:0.85rem;">Modifier</a> ';
        html += '<a href="suprimer.php?id=' + e.id + '" onclick="return confirm(\'Supprimer ce rendez-vous ?\')" style="background:linear-gradient(135deg,#e74c3c,#ff6b6b);color:white;padding:6px 12px;border-radius:8px;text-decoration:none;font-size:0.85rem;">Supprimer</a>';
        html += '</td>';
        html += '</tr>';
    });

    html += '</table>';
    conteneur.innerHTML = html;
}

