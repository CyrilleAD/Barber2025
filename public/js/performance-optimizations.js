/**
 * Performance Optimizations
 * Optimisations pour améliorer les performances et l'expérience utilisateur
 */

class PerformanceOptimizer {
    constructor() {
        this.init();
    }

    init() {
        // Lazy loading des images
        this.setupLazyLoading();

        // Prefetch des ressources importantes
        this.setupPrefetching();

        // Optimisation des fonts
        this.optimizeFonts();

        // Détection de la connexion
        this.monitorConnection();

        // Observer les performances
        this.monitorPerformance();

        // Preload des pages critiques
        this.preloadCriticalPages();
    }

    /**
     * Lazy Loading des images
     */
    setupLazyLoading() {
        // Utiliser l'Intersection Observer pour le lazy loading
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;

                        // Charger l'image
                        if (img.dataset.src) {
                            img.src = img.dataset.src;
                            img.removeAttribute('data-src');
                        }

                        if (img.dataset.srcset) {
                            img.srcset = img.dataset.srcset;
                            img.removeAttribute('data-srcset');
                        }

                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px' // Charger 50px avant que l'image soit visible
            });

            // Observer toutes les images avec data-src
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });

            // Observer les nouvelles images ajoutées dynamiquement
            const domObserver = new MutationObserver(mutations => {
                mutations.forEach(mutation => {
                    mutation.addedNodes.forEach(node => {
                        if (node.nodeType === 1) {
                            if (node.tagName === 'IMG' && node.dataset.src) {
                                imageObserver.observe(node);
                            }
                            node.querySelectorAll?.('img[data-src]').forEach(img => {
                                imageObserver.observe(img);
                            });
                        }
                    });
                });
            });

            domObserver.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    }

    /**
     * Prefetch des ressources importantes
     */
    setupPrefetching() {
        // Prefetch des pages de réservation si on est sur la page d'accueil
        const currentPath = window.location.pathname;

        if (currentPath === '/' || currentPath === '/home') {
            this.prefetchResource('/booking/select-service');
        }

        // Prefetch au hover des liens
        document.querySelectorAll('a[href^="/"]').forEach(link => {
            link.addEventListener('mouseenter', () => {
                const href = link.getAttribute('href');
                if (href && !link.dataset.prefetched) {
                    this.prefetchResource(href);
                    link.dataset.prefetched = 'true';
                }
            }, { once: true });
        });
    }

    /**
     * Prefetch une ressource
     */
    prefetchResource(url) {
        const link = document.createElement('link');
        link.rel = 'prefetch';
        link.href = url;
        document.head.appendChild(link);
    }

    /**
     * Optimisation du chargement des fonts
     */
    optimizeFonts() {
        // Utiliser font-display: swap pour éviter le FOIT (Flash of Invisible Text)
        const style = document.createElement('style');
        style.textContent = `
            @font-face {
                font-family: 'Inter';
                font-display: swap;
            }

            @font-face {
                font-family: 'Playfair Display';
                font-display: swap;
            }
        `;
        document.head.appendChild(style);

        // Preload des fonts critiques
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => {
                console.log('✅ Fonts chargées');
            });
        }
    }

    /**
     * Monitoring de la connexion réseau
     */
    monitorConnection() {
        if ('connection' in navigator) {
            const connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;

            const updateConnectionStatus = () => {
                const effectiveType = connection.effectiveType;
                const saveData = connection.saveData;

                // Si connexion lente ou mode économie de données
                if (effectiveType === 'slow-2g' || effectiveType === '2g' || saveData) {
                    console.log('⚠️  Connexion lente détectée, mode économie activé');
                    document.documentElement.classList.add('slow-connection');

                    // Désactiver les animations non essentielles
                    if (window.pageTransitions) {
                        document.documentElement.classList.add('reduce-motion');
                    }

                    // Afficher un toast
                    if (window.toast && !sessionStorage.getItem('slow-connection-notified')) {
                        toast.info('Connexion lente détectée. Expérience optimisée.', 4000);
                        sessionStorage.setItem('slow-connection-notified', 'true');
                    }
                } else {
                    document.documentElement.classList.remove('slow-connection');
                }
            };

            // Vérifier au chargement
            updateConnectionStatus();

            // Écouter les changements
            connection.addEventListener('change', updateConnectionStatus);
        }

        // Écouter les changements online/offline
        window.addEventListener('online', () => {
            if (window.toast) {
                toast.success('Connexion rétablie', 3000);
            }
        });

        window.addEventListener('offline', () => {
            if (window.toast) {
                toast.warning('Vous êtes hors ligne. Certaines fonctionnalités peuvent être limitées.', 5000);
            }
        });
    }

    /**
     * Monitoring des performances
     */
    monitorPerformance() {
        if ('PerformanceObserver' in window) {
            try {
                // Observer les métriques de peinture
                const paintObserver = new PerformanceObserver(list => {
                    for (const entry of list.getEntries()) {
                        console.log(`⚡ ${entry.name}: ${Math.round(entry.startTime)}ms`);
                    }
                });
                paintObserver.observe({ entryTypes: ['paint'] });

                // Observer le Largest Contentful Paint (LCP)
                const lcpObserver = new PerformanceObserver(list => {
                    const entries = list.getEntries();
                    const lastEntry = entries[entries.length - 1];
                    console.log(`📊 LCP: ${Math.round(lastEntry.renderTime || lastEntry.loadTime)}ms`);
                });
                lcpObserver.observe({ entryTypes: ['largest-contentful-paint'] });

                // Observer le First Input Delay (FID)
                const fidObserver = new PerformanceObserver(list => {
                    for (const entry of list.getEntries()) {
                        console.log(`⌨️  FID: ${Math.round(entry.processingStart - entry.startTime)}ms`);
                    }
                });
                fidObserver.observe({ entryTypes: ['first-input'] });

            } catch (e) {
                console.warn('Performance monitoring not fully supported:', e);
            }
        }

        // Mesurer le temps de chargement total
        window.addEventListener('load', () => {
            if (window.performance && window.performance.timing) {
                const loadTime = window.performance.timing.loadEventEnd - window.performance.timing.navigationStart;
                console.log(`⏱️  Page chargée en: ${Math.round(loadTime)}ms`);

                // Si le chargement est lent, notifier
                if (loadTime > 3000 && window.toast && !sessionStorage.getItem('slow-load-notified')) {
                    toast.info('Chargement initial plus lent que prévu. Les prochaines pages seront plus rapides.', 4000);
                    sessionStorage.setItem('slow-load-notified', 'true');
                }
            }
        });
    }

    /**
     * Preload des pages critiques
     */
    preloadCriticalPages() {
        // Après 2 secondes, preload les pages importantes
        setTimeout(() => {
            const criticalPages = [
                '/booking/select-service',
                '/booking/select-barber'
            ];

            criticalPages.forEach(page => {
                this.prefetchResource(page);
            });

            console.log('🚀 Preload des pages critiques effectué');
        }, 2000);
    }

    /**
     * Optimisation du scroll
     */
    static optimizeScroll() {
        let ticking = false;

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    // Ici, on peut ajouter des optimisations liées au scroll
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
    }

    /**
     * Débounce pour optimiser les événements fréquents
     */
    static debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Throttle pour limiter la fréquence d'exécution
     */
    static throttle(func, limit) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
}

// Styles pour le lazy loading
const style = document.createElement('style');
style.textContent = `
    /* Lazy loading images */
    img[data-src] {
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }

    img.loaded {
        opacity: 1;
    }

    @keyframes shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Mode connexion lente */
    .slow-connection * {
        animation-duration: 0.01ms !important;
        transition-duration: 0.1s !important;
    }

    /* Optimisation du rendu */
    .gpu-accelerated {
        transform: translateZ(0);
        will-change: transform;
    }

    /* Conteneur optimisé pour le scroll */
    .scroll-optimized {
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        will-change: scroll-position;
    }
`;
document.head.appendChild(style);

// Initialiser quand le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.performanceOptimizer = new PerformanceOptimizer();
        PerformanceOptimizer.optimizeScroll();
    });
} else {
    window.performanceOptimizer = new PerformanceOptimizer();
    PerformanceOptimizer.optimizeScroll();
}

// Exposer les utilitaires globalement
window.debounce = PerformanceOptimizer.debounce;
window.throttle = PerformanceOptimizer.throttle;
