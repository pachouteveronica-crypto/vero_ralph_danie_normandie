/**
 * js/admins.js
 * Filtre le tableau des étudiants en temps réel sans rechargement.
 * Les données sont déjà dans le DOM (générées par PHP) —
 * le JS filtre les lignes côté client, sans nouvel appel serveur.
 */
document.addEventListener('DOMContentLoaded', function () {
    const champRecherche = document.getElementById('recherche');
    if (!champRecherche) return;

    champRecherche.addEventListener('input', function () {
        const terme = this.value.toLowerCase().trim();
        const lignes = document.querySelectorAll('#tableau-etudiants tr');

        lignes.forEach(function (ligne, index) {
            if (index === 0) return; // sauter l'entête
            const texte = ligne.textContent.toLowerCase();
            const match = texte.includes(terme);
            ligne.style.display = match ? '' : 'none';
            if (match) {
                ligne.style.backgroundImage = 'linear-gradient(135deg, rgba(231,68,39,0.10), rgba(0,184,148,0.10))';
            } else {
                ligne.style.backgroundImage = '';
            }
        });
    });
});
