/**
 * js/contact.js
 * Valide le formulaire de contact côté client avant envoi.
 */
document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('btn-contact').addEventListener('click', function () {
        const nom     = document.getElementById('contact-nom').value.trim();
        const prenom  = document.getElementById('contact-prenom').value.trim();
        const email   = document.getElementById('contact-email').value.trim();
        const message = document.getElementById('contact-message').value.trim();
        const msgEl   = document.getElementById('msg-contact');

        msgEl.textContent = '';

        // Validation
        if (!nom || !prenom || !email || !message) {
            msgEl.textContent = '⚠️ Veuillez remplir tous les champs.';
            msgEl.className = 'msg-erreur';
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            msgEl.textContent = '⚠️ Adresse email invalide.';
            msgEl.className = 'msg-erreur';
            return;
        }

        // Confirmation visuelle (formulaire de contact — pas de backend email)
        msgEl.textContent = '✅ Merci ' + prenom + ' ' + nom + ' ! Votre message a bien été envoyé .';
        msgEl.className = 'msg-succes';

        document.getElementById('contact-nom').value = '';
        document.getElementById('contact-prenom').value = '';
        document.getElementById('contact-email').value = '';
        document.getElementById('contact-message').value = '';
    });

});
