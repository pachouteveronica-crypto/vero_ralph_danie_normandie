/**
 * js/inscrit.js
 * Valide le formulaire d'inscription côté client,
 * puis envoie les données via fetch() sans recharger la page.
 */
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('btn-inscrire').addEventListener('click', function () {
        const nom        = document.getElementById('nom').value.trim();
        const prenom     = document.getElementById('prenom').value.trim();
        const telephone  = document.getElementById('telephone').value.trim();
        const service    = document.getElementById('service').value;
        const date       = document.getElementById('date').value;
        const heure      = document.getElementById('heure').value;
        const msgEl      = document.getElementById('msg-inscription');


        // Réinitialise les erreurs
        document.querySelectorAll('.erreur-msg').forEach(function (el) {
            el.textContent = '';
        });
        msgEl.textContent = '';

        // Validation côté client
        let valide = true;
        if (!nom)       { document.getElementById('err-nom').textContent        = 'Le nom est requis.'; valide = false; }
        if (!prenom)    { document.getElementById('err-prenom').textContent     = 'Le prénom est requis.'; valide = false; }
        if (!telephone) { document.getElementById('err-telephone').textContent = 'Le téléphone est requis.'; valide = false; }
        if (!service)   { document.getElementById('err-service').textContent   = 'Choisissez un service.'; valide = false; }
        if (!date)      { document.getElementById('err-date').textContent      = 'La date est requise.'; valide = false; }
        if (!heure)     { document.getElementById('err-heure').textContent     = 'L\'heure est requise.'; valide = false; }


        if (!valide) return;

        // Bloquer date ET heure passées côté client
        const rdvISO = date + 'T' + heure; // ex: 2026-07-17T14:30
        const rdvDateObj = new Date(rdvISO);
        const nowObj = new Date();
        if (isNaN(rdvDateObj.getTime()) || rdvDateObj < nowObj) {
            document.getElementById('err-date').textContent = '❌ Choisissez une date/heure future.';
            document.getElementById('err-heure').textContent = '❌ Choisissez une date/heure future.';
            msgEl.textContent = '❌ Rendez-vous non autorisé : aujourd’hui seulement si l’heure n’est pas encore passée.';
            msgEl.className = 'msg-erreur-global';
            return;
        }


        // Envoi via fetch()
        const donnees = new URLSearchParams();
        donnees.append('nom', nom);
        donnees.append('prenom', prenom);
        donnees.append('telephone', telephone);
        donnees.append('service', service);
        donnees.append('date', date);
        donnees.append('heure', heure);


        fetch('ajouter.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: donnees
        })
        .then(function (reponse) {
            return reponse.json();
        })
        .then(function (resultat) {
            if (resultat.succes) {
                msgEl.textContent = '✅ Rendez-vous confirmé ! ' + prenom + ' ' + nom + '' + 'on vous attend avec impatience';

                msgEl.className = 'msg-succes';
                document.getElementById('nom').value = '';
                document.getElementById('prenom').value = '';
                document.getElementById('telephone').value = '';
                document.getElementById('service').value = '';
                document.getElementById('date').value = '';
                document.getElementById('heure').value = '';

            } else {
                msgEl.textContent = '❌ ' + (resultat.erreur || 'Erreur lors de l\'inscription.');
                msgEl.className = 'msg-erreur-global';
            }
        })
        .catch(function (erreur) {
            console.error('Erreur :', erreur);
            msgEl.textContent = '❌ yl ya deja plusieur rendez-vous a cette heure la. je vous en prie Réessayez.';
            msgEl.className = 'msg-erreur-global';
        });
    });

});
