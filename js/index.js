/**
 * js/index.js
 * Charge les statistiques des rendez-vous via fetch() et les affiche dans le DOM.

 * Aucun rechargement de page.
 */
document.addEventListener('DOMContentLoaded', function () {
    fetch('api_liste.php')
        .then(function (reponse) {
            if (!reponse.ok) throw new Error('Erreur réseau');
            return reponse.json();
        })
        .then(function (rdvList) {
            const total = rdvList.length;
            document.getElementById('stat-total').textContent = total;

            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            const todayStr = `${yyyy}-${mm}-${dd}`;

            const aujourdHui = rdvList.filter(function (e) {
                return String(e.date) === todayStr;
            }).length;
            const elAujourdHui = document.getElementById('stat-aujourdhui');
            if (elAujourdHui) elAujourdHui.textContent = aujourdHui;

            // Service le plus demandé
            const counts = {};
            rdvList.forEach(function (e) {
                const s = String(e.service || '').trim();
                if (!s) return;
                counts[s] = (counts[s] || 0) + 1;
            });

            let servicePop = '—';
            let max = 0;
            Object.keys(counts).forEach(function (k) {
                if (counts[k] > max) {
                    max = counts[k];
                    servicePop = k;
                }
            });

            const elServicePop = document.getElementById('stat-service-pop');
            if (elServicePop) elServicePop.textContent = servicePop;

        })
        .catch(function (erreur) {
            console.error('Erreur chargement stats :', erreur);
            document.getElementById('stat-total').textContent = '?';
            const elAu = document.getElementById('stat-aujourdhui');
            if (elAu) elAu.textContent = '?';
            const elPop = document.getElementById('stat-service-pop');
            if (elPop) elPop.textContent = '?';

        });
});
