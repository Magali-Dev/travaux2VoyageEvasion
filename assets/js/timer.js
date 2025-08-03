
// Fonction pour l'horloge
function updateClock() {
    const now = new Date();
    const clock = document.getElementById('clock');
    
    if (clock) {
        // Formatage de l'heure
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const timeString = `${hours}:${minutes}`;
        
        // Formatage de la date
        const options = { weekday: 'short', day: 'numeric', month: 'short' };
        const dateString = now.toLocaleDateString('fr-FR', options);
        
        // Affichage combiné
        clock.innerHTML = `
            <span class="clock-date">${dateString}</span>
            <span class="clock-time">${timeString}</span>
        `;
    }
}


function setupBurgerMenu() {
    const burgerBtn = document.getElementById('burgerBtn');
    const mobileNav = document.getElementById('mobileNav');
    const body = document.body;
    
    if (!burgerBtn || !mobileNav) return;
    
    // Création de l'overlay
    const overlay = document.createElement('div');
    overlay.className = 'mobile-overlay';
    document.body.appendChild(overlay);
    
    // Gestion du clic sur le burger
    burgerBtn.addEventListener('click', function() {
        this.classList.toggle('active');
        mobileNav.classList.toggle('active');
        overlay.classList.toggle('active');
        body.classList.toggle('no-scroll');
    });
    
    // Fermer le menu en cliquant sur l'overlay
    overlay.addEventListener('click', function() {
        burgerBtn.classList.remove('active');
        mobileNav.classList.remove('active');
        this.classList.remove('active');
        body.classList.remove('no-scroll');
    });
    
    // Fermer le menu après clic sur un lien
    document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', function() {
            burgerBtn.classList.remove('active');
            mobileNav.classList.remove('active');
            overlay.classList.remove('active');
            body.classList.remove('no-scroll');
        });
    });
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    updateClock(); // Premier appel
    setInterval(updateClock, 1000); // Mise à jour toutes les secondes
    
    setupBurgerMenu(); // Configuration du menu burger
});
