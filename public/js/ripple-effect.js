/**
 * Ripple Effect - Material Design Style
 * Effet d'ondulation premium sur les boutons et éléments cliquables
 */

class RippleEffect {
    constructor() {
        this.init();
    }

    init() {
        // Ajouter l'effet ripple à tous les boutons et éléments cliquables
        this.attachToElements();

        // Observer les nouveaux éléments ajoutés dynamiquement
        this.observeNewElements();
    }

    attachToElements() {
        // Sélecteurs d'éléments qui recevront l'effet ripple
        const selectors = [
            'button',
            '.btn',
            '.btn-primary',
            '.btn-secondary',
            '.btn-primary-submit',
            '.slot-card',
            '.calendar-card',
            '.pagination-dot',
            'a.btn-action'
        ].join(', ');

        document.querySelectorAll(selectors).forEach(element => {
            if (!element.hasAttribute('data-ripple-attached')) {
                this.addRipple(element);
                element.setAttribute('data-ripple-attached', 'true');
            }
        });
    }

    addRipple(element) {
        // S'assurer que l'élément a position relative
        const position = window.getComputedStyle(element).position;
        if (position === 'static') {
            element.style.position = 'relative';
        }

        // Ajouter overflow hidden pour contenir le ripple
        element.style.overflow = 'hidden';

        element.addEventListener('click', (e) => {
            this.createRipple(e, element);
        });
    }

    createRipple(event, element) {
        // Créer l'élément ripple
        const ripple = document.createElement('span');
        ripple.className = 'ripple-effect';

        // Calculer la position et la taille du ripple
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        // Déterminer la couleur du ripple selon le type d'élément
        let rippleColor = 'rgba(255, 255, 255, 0.5)';

        if (element.classList.contains('btn-primary') ||
            element.classList.contains('btn-primary-submit') ||
            element.classList.contains('calendar-card') ||
            element.classList.contains('slot-card')) {
            rippleColor = 'rgba(255, 255, 255, 0.4)';
        } else if (element.classList.contains('btn-secondary')) {
            rippleColor = 'rgba(15, 23, 42, 0.15)';
        } else if (element.tagName === 'BUTTON' &&
                   window.getComputedStyle(element).backgroundColor === 'rgb(255, 255, 255)') {
            rippleColor = 'rgba(245, 158, 11, 0.2)';
        }

        // Appliquer les styles
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: ${rippleColor};
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            pointer-events: none;
            transform: scale(0);
            animation: ripple-animation 0.6s ease-out;
        `;

        // Ajouter le ripple à l'élément
        element.appendChild(ripple);

        // Supprimer le ripple après l'animation
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    observeNewElements() {
        // Observer les mutations du DOM pour ajouter le ripple aux nouveaux éléments
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType === 1) { // Element node
                        // Vérifier si le nœud lui-même est un bouton
                        if (this.shouldHaveRipple(node)) {
                            this.addRipple(node);
                            node.setAttribute('data-ripple-attached', 'true');
                        }
                        // Vérifier les enfants
                        const buttons = node.querySelectorAll?.('button, .btn, .btn-primary, .btn-secondary, .slot-card, .calendar-card');
                        buttons?.forEach(button => {
                            if (!button.hasAttribute('data-ripple-attached')) {
                                this.addRipple(button);
                                button.setAttribute('data-ripple-attached', 'true');
                            }
                        });
                    }
                });
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    shouldHaveRipple(element) {
        return element.tagName === 'BUTTON' ||
               element.classList.contains('btn') ||
               element.classList.contains('btn-primary') ||
               element.classList.contains('btn-secondary') ||
               element.classList.contains('slot-card') ||
               element.classList.contains('calendar-card');
    }
}

// Créer le style pour l'animation
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple-animation {
        from {
            transform: scale(0);
            opacity: 1;
        }
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Initialiser quand le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.rippleEffect = new RippleEffect();
    });
} else {
    window.rippleEffect = new RippleEffect();
}
