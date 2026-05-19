/**
 * PROFIL CARDS - Gestion des cartes cliquables
 * Version: 1.0
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // === GESTION DES CARTES DÉTAILLÉES ===
    const detailedCards = document.querySelectorAll('.detailed-card');
    
    if (detailedCards.length > 0) {
        detailedCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Vérifier si on clique sur un bouton d'action
                const isActionButton = e.target.closest('.btn-icon') || 
                                       e.target.closest('.card-actions') ||
                                       e.target.closest('a');
                
                if (isActionButton) {
                    e.stopPropagation();
                    return;
                }
                
                // Fermer les autres cartes
                detailedCards.forEach(otherCard => {
                    if (otherCard !== card && otherCard.classList.contains('active')) {
                        otherCard.classList.remove('active');
                    }
                });
                
                // Basculer l'état de la carte actuelle
                this.classList.toggle('active');
            });
        });
    }
    
    // === FERMETURE AVEC TOUCHE ESCAPE ===
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' || e.key === 'Esc') {
            const activeCards = document.querySelectorAll('.detailed-card.active');
            activeCards.forEach(card => {
                card.classList.remove('active');
            });
        }
    });
    
    // === GESTION DES CARTES PRINCIPALES (redirection) ===
    const mainCards = document.querySelectorAll('.main-category-card');
    
    if (mainCards.length > 0) {
        mainCards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Vérifier si on clique sur un lien à l'intérieur
                if (e.target.closest('a')) {
                    return;
                }
                
                // Récupérer l'URL de redirection
                const url = this.getAttribute('data-url') || this.getAttribute('onclick')?.match(/'([^']+)'/)?.[1];
                
                if (url && url !== 'javascript:void(0)') {
                    window.location.href = url;
                }
            });
        });
    }
    
    // === ANIMATION AU SURVOL POUR LES BOUTONS ===
    const actionButtons = document.querySelectorAll('.btn-icon');
    
    actionButtons.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // === CONFIRMATION DE SUPPRESSION PERSONNALISÉE ===
    const deleteButtons = document.querySelectorAll('[onclick*="confirm"]');
    
    deleteButtons.forEach(btn => {
        const originalOnClick = btn.getAttribute('onclick');
        if (originalOnClick && originalOnClick.includes('confirm')) {
            btn.removeAttribute('onclick');
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const message = originalOnClick.match(/confirm\('([^']+)'\)/)?.[1] || 'Voulez-vous vraiment supprimer cet élément ?';
                if (confirm(message)) {
                    const url = this.getAttribute('href');
                    if (url) {
                        window.location.href = url;
                    }
                }
            });
        }
    });
    
    console.log('Profile cards initialized successfully ✓');
});