/**
 * Page Transitions - Premium
 * Animations fluides entre les pages pour une expérience premium
 */

class PageTransitions {
    constructor() {
        this.isTransitioning = false;
        this.init();
    }

    init() {
        // Animation d'entrée au chargement de la page
        this.animatePageEntry();

        // Intercepter les clics sur les liens pour ajouter des transitions
        this.attachLinkTransitions();
    }

    animatePageEntry() {
        // Ajouter une classe au body pour l'animation d'entrée
        document.body.classList.add('page-entering');

        // Retirer la classe après l'animation
        setTimeout(() => {
            document.body.classList.remove('page-entering');
            document.body.classList.add('page-entered');
        }, 600);
    }

    attachLinkTransitions() {
        // Sélectionner les liens de navigation principaux
        const links = document.querySelectorAll('a[href^="/"], a[href^="' + window.location.origin + '"]');

        links.forEach(link => {
            // Ignorer les liens avec target="_blank" ou data-no-transition
            if (link.target === '_blank' || link.hasAttribute('data-no-transition')) {
                return;
            }

            link.addEventListener('click', (e) => {
                // Ignorer si c'est un lien vers un anchor sur la même page
                const href = link.getAttribute('href');
                if (href?.startsWith('#')) {
                    return;
                }

                // Ignorer si déjà en transition
                if (this.isTransitioning) {
                    e.preventDefault();
                    return;
                }

                // Lancer la transition
                this.isTransitioning = true;
                e.preventDefault();

                this.transitionToPage(href);
            });
        });
    }

    transitionToPage(url) {
        // Animation de sortie
        document.body.classList.add('page-exiting');

        // Feedback haptique
        if (navigator.vibrate) {
            navigator.vibrate(15);
        }

        // Naviguer après l'animation
        setTimeout(() => {
            window.location.href = url;
        }, 400);
    }

    // Méthode pour ajouter une transition custom
    static customTransition(callback, duration = 400) {
        document.body.classList.add('page-exiting');

        if (navigator.vibrate) {
            navigator.vibrate(10);
        }

        setTimeout(() => {
            callback();
            document.body.classList.remove('page-exiting');
        }, duration);
    }
}

// Créer les styles pour les animations
const style = document.createElement('style');
style.textContent = `
    /* ===== PAGE TRANSITIONS ===== */

    /* État initial du body */
    body {
        transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                    transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Page entering (chargement) */
    body.page-entering {
        opacity: 0;
        transform: translateY(20px);
    }

    body.page-entering * {
        animation-play-state: paused;
    }

    /* Page entered (complètement chargée) */
    body.page-entered {
        opacity: 1;
        transform: translateY(0);
    }

    /* Page exiting (sortie) */
    body.page-exiting {
        opacity: 0;
        transform: translateY(-10px);
        pointer-events: none;
    }

    /* Animation de fade pour le contenu principal */
    main {
        animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Animation en cascade pour les éléments */
    .premium-page > * {
        animation: slideInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1) backwards;
    }

    .premium-page > *:nth-child(1) { animation-delay: 0.05s; }
    .premium-page > *:nth-child(2) { animation-delay: 0.1s; }
    .premium-page > *:nth-child(3) { animation-delay: 0.15s; }
    .premium-page > *:nth-child(4) { animation-delay: 0.2s; }
    .premium-page > *:nth-child(5) { animation-delay: 0.25s; }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Loader de transition */
    .page-transition-loader {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg,
            transparent 0%,
            var(--color-accent, #F59E0B) 50%,
            transparent 100%);
        background-size: 200% 100%;
        animation: loadingBar 1.5s ease-in-out infinite;
        z-index: 99999;
        opacity: 0;
        pointer-events: none;
    }

    body.page-exiting .page-transition-loader {
        opacity: 1;
    }

    @keyframes loadingBar {
        0% {
            background-position: 200% 0;
        }
        100% {
            background-position: -200% 0;
        }
    }

    /* Smooth scroll pour tous les éléments */
    * {
        scroll-behavior: smooth;
    }

    /* Réduire le motion pour les utilisateurs qui le préfèrent */
    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
            scroll-behavior: auto !important;
        }

        body.page-entering,
        body.page-exiting {
            transition: none;
        }
    }
`;
document.head.appendChild(style);

// Ajouter le loader de transition au body
const loader = document.createElement('div');
loader.className = 'page-transition-loader';
document.body.appendChild(loader);

// Initialiser quand le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.pageTransitions = new PageTransitions();
    });
} else {
    window.pageTransitions = new PageTransitions();
}
