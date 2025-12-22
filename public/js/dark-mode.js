/**
 * Dark Mode Toggle - Premium
 * Système de mode sombre avec persistance et transition fluide
 */

class DarkMode {
    constructor() {
        this.isDark = false;
        this.toggle = null;
        this.init();
    }

    init() {
        // Vérifier la préférence système
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        // Vérifier la préférence sauvegardée
        const savedTheme = localStorage.getItem('barber-theme');

        // Déterminer le thème initial
        if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {
            this.isDark = true;
            document.documentElement.classList.add('dark-mode');
        }

        // Créer le bouton toggle
        this.createToggle();

        // Écouter les changements de préférence système
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('barber-theme')) {
                this.setTheme(e.matches ? 'dark' : 'light', false);
            }
        });
    }

    createToggle() {
        // Créer le conteneur du toggle
        const toggleContainer = document.createElement('div');
        toggleContainer.className = 'dark-mode-toggle-container';
        toggleContainer.innerHTML = `
            <button class="dark-mode-toggle" aria-label="Toggle dark mode" type="button">
                <svg class="sun-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg class="moon-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>
        `;

        // Ajouter au body
        document.body.appendChild(toggleContainer);

        // Récupérer le bouton
        this.toggle = toggleContainer.querySelector('.dark-mode-toggle');

        // Ajouter l'événement de clic
        this.toggle.addEventListener('click', () => {
            this.toggleTheme();
        });

        // Mettre à jour l'icône initiale
        this.updateToggleIcon();
    }

    toggleTheme() {
        const newTheme = this.isDark ? 'light' : 'dark';
        this.setTheme(newTheme);

        // Haptic feedback
        if (navigator.vibrate) {
            navigator.vibrate(10);
        }

        // Toast notification
        if (window.toast) {
            const message = this.isDark
                ? 'Mode sombre activé'
                : 'Mode clair activé';
            toast.info(message, 2000);
        }
    }

    setTheme(theme, save = true) {
        this.isDark = theme === 'dark';

        if (this.isDark) {
            document.documentElement.classList.add('dark-mode');
        } else {
            document.documentElement.classList.remove('dark-mode');
        }

        // Sauvegarder la préférence
        if (save) {
            localStorage.setItem('barber-theme', theme);
        }

        // Mettre à jour l'icône
        this.updateToggleIcon();

        // Mettre à jour la meta theme-color
        const metaThemeColor = document.querySelector('meta[name="theme-color"]');
        if (metaThemeColor) {
            metaThemeColor.setAttribute('content', this.isDark ? '#0F172A' : '#F59E0B');
        }
    }

    updateToggleIcon() {
        if (!this.toggle) return;

        if (this.isDark) {
            this.toggle.classList.add('dark');
        } else {
            this.toggle.classList.remove('dark');
        }
    }
}

// Créer les styles pour le dark mode
const style = document.createElement('style');
style.textContent = `
    /* ===== DARK MODE TOGGLE ===== */

    .dark-mode-toggle-container {
        position: fixed;
        bottom: var(--space-6, 1.5rem);
        right: var(--space-6, 1.5rem);
        z-index: 9998;
    }

    .dark-mode-toggle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--color-accent, #F59E0B) 0%, #D97706 100%);
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.4);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .dark-mode-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 30px rgba(245, 158, 11, 0.5);
    }

    .dark-mode-toggle:active {
        transform: scale(0.95);
    }

    .dark-mode-toggle svg {
        width: 28px;
        height: 28px;
        color: white;
        position: absolute;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .dark-mode-toggle .sun-icon {
        opacity: 1;
        transform: rotate(0deg) scale(1);
    }

    .dark-mode-toggle .moon-icon {
        opacity: 0;
        transform: rotate(180deg) scale(0);
    }

    .dark-mode-toggle.dark .sun-icon {
        opacity: 0;
        transform: rotate(-180deg) scale(0);
    }

    .dark-mode-toggle.dark .moon-icon {
        opacity: 1;
        transform: rotate(0deg) scale(1);
    }

    /* Animation de pulse */
    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.4);
        }
        50% {
            box-shadow: 0 4px 30px rgba(245, 158, 11, 0.6);
        }
    }

    .dark-mode-toggle:focus {
        outline: none;
        animation: pulse-glow 2s ease-in-out infinite;
    }

    /* ===== DARK MODE STYLES ===== */

    :root {
        --bg-primary: #FFFFFF;
        --bg-secondary: #F8FAFC;
        --text-primary: #0F172A;
        --text-secondary: #64748B;
        --border-color: #E2E8F0;
        --card-bg: #FFFFFF;
        --input-bg: #FFFFFF;
        --shadow-color: rgba(15, 23, 42, 0.1);
    }

    .dark-mode {
        --bg-primary: #0F172A;
        --bg-secondary: #1E293B;
        --text-primary: #F8FAFC;
        --text-secondary: #94A3B8;
        --border-color: #334155;
        --card-bg: #1E293B;
        --input-bg: #334155;
        --shadow-color: rgba(0, 0, 0, 0.3);
    }

    /* Transition fluide pour tous les éléments */
    html,
    body,
    .premium-page,
    .premium-card,
    .calendar-card,
    .slot-card,
    input,
    textarea,
    select,
    button {
        transition: background-color 0.3s ease,
                    color 0.3s ease,
                    border-color 0.3s ease,
                    box-shadow 0.3s ease;
    }

    /* Application des couleurs dark mode */
    .dark-mode body {
        background-color: var(--bg-primary);
        color: var(--text-primary);
    }

    .dark-mode .premium-page {
        background-color: var(--bg-primary);
    }

    .dark-mode .premium-card {
        background-color: var(--card-bg);
        border-color: var(--border-color);
        box-shadow: 0 4px 20px var(--shadow-color);
    }

    .dark-mode .calendar-card {
        background-color: var(--card-bg);
        border-color: var(--border-color);
    }

    .dark-mode .calendar-card:hover {
        background-color: #334155;
        border-color: var(--color-accent, #F59E0B);
    }

    .dark-mode .calendar-card.selected {
        background-color: var(--color-accent, #F59E0B);
        border-color: var(--color-accent, #F59E0B);
    }

    .dark-mode .slot-card {
        background-color: var(--card-bg);
        border-color: var(--border-color);
    }

    .dark-mode .slot-card:hover {
        background-color: #334155;
        border-color: var(--color-accent, #F59E0B);
    }

    .dark-mode .slot-card.selected {
        background-color: var(--color-accent, #F59E0B);
        border-color: var(--color-accent, #F59E0B);
    }

    /* Inputs en dark mode */
    .dark-mode input,
    .dark-mode textarea,
    .dark-mode select {
        background-color: var(--input-bg);
        color: var(--text-primary);
        border-color: var(--border-color);
    }

    .dark-mode input::placeholder,
    .dark-mode textarea::placeholder {
        color: var(--text-secondary);
    }

    .dark-mode input:focus,
    .dark-mode textarea:focus,
    .dark-mode select:focus {
        border-color: var(--color-accent, #F59E0B);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
    }

    /* Labels en dark mode */
    .dark-mode label {
        color: var(--text-primary);
    }

    /* Texte secondaire */
    .dark-mode .text-gray-600,
    .dark-mode .text-slate-600 {
        color: var(--text-secondary) !important;
    }

    /* Headers et titres */
    .dark-mode h1,
    .dark-mode h2,
    .dark-mode h3,
    .dark-mode h4,
    .dark-mode h5,
    .dark-mode h6 {
        color: var(--text-primary);
    }

    /* Bouton secondaire en dark mode */
    .dark-mode .btn-secondary {
        background-color: var(--card-bg);
        color: var(--text-primary);
        border-color: var(--border-color);
    }

    .dark-mode .btn-secondary:hover {
        background-color: #334155;
        border-color: var(--color-accent, #F59E0B);
    }

    /* Navigation steps en dark mode */
    .dark-mode .step {
        background-color: var(--card-bg);
        color: var(--text-secondary);
    }

    .dark-mode .step.active {
        background-color: var(--color-accent, #F59E0B);
        color: white;
    }

    .dark-mode .step.completed {
        background-color: var(--color-success, #10B981);
        color: white;
    }

    /* Mobile: déplacer le toggle en haut à droite sur petit écran */
    @media (max-width: 640px) {
        .dark-mode-toggle-container {
            bottom: auto;
            top: var(--space-4, 1rem);
            right: var(--space-4, 1rem);
        }

        .dark-mode-toggle {
            width: 48px;
            height: 48px;
        }

        .dark-mode-toggle svg {
            width: 24px;
            height: 24px;
        }
    }

    /* Préférence utilisateur pour le motion réduit */
    @media (prefers-reduced-motion: reduce) {
        .dark-mode-toggle,
        .dark-mode-toggle svg,
        html,
        body,
        * {
            transition-duration: 0.01ms !important;
        }
    }
`;
document.head.appendChild(style);

// Initialiser quand le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.darkMode = new DarkMode();
    });
} else {
    window.darkMode = new DarkMode();
}
