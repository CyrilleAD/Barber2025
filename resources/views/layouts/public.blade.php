<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#F59E0B">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- PWA Manifest -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <!-- iOS Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/icons/icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/icons/icon-128x128.png') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/icon-72x72.png') }}">

    <title>@yield('title', 'Réservation') - Barber Shop</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Premium Design System CSS -->
    <link rel="stylesheet" href="{{ asset('css/premium-design.css') }}">
    <link rel="stylesheet" href="{{ asset('css/toast-notifications.css') }}">

    <!-- Configuration Tailwind personnalisée -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#0F172A',
                            light: '#334155',
                            dark: '#020617',
                        },
                        accent: {
                            DEFAULT: '#F59E0B',
                            light: '#FCD34D',
                            dark: '#D97706',
                        },
                        success: '#10B981',
                        danger: '#EF4444',
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        body: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #F1F5F9;
        }

        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col font-body pb-20 md:pb-0">
    <!-- Header Desktop Only -->
    <header class="hidden md:block bg-white/80 backdrop-blur-lg border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo / Titre -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-accent to-accent-dark rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-accent transition">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="font-display text-2xl font-bold text-primary group-hover:text-accent transition">
                            Barber Shop
                        </span>
                    </a>
                </div>

                <!-- Navigation Desktop -->
                <nav class="flex items-center gap-2">
                    <a href="{{ route('home') }}"
                       class="px-6 py-3 rounded-xl font-semibold transition {{ request()->routeIs('home') ? 'bg-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        Accueil
                    </a>
                    <a href="{{ route('booking.availabilities') }}"
                       class="px-6 py-3 rounded-xl font-semibold transition {{ request()->routeIs('booking.*') ? 'bg-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        Réserver
                    </a>

                    <!-- Bouton Admin (discret) -->
                    <a href="{{ route('admin.login') }}"
                       class="ml-2 px-4 py-3 rounded-xl font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition flex items-center gap-2 group"
                       title="Accès administrateur">
                        <svg class="h-5 w-5 transition group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span class="text-sm">Admin</span>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Mobile Header (Simple Logo) -->
    <header class="md:hidden bg-white/80 backdrop-blur-lg border-b border-gray-200 sticky top-0 z-40">
        <div class="px-4 py-4">
            <a href="{{ route('home') }}" class="flex items-center justify-center gap-2">
                <div class="w-8 h-8 bg-gradient-to-br from-accent to-accent-dark rounded-lg flex items-center justify-center">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="font-display text-xl font-bold text-primary">
                    Barber Shop
                </span>
            </a>
        </div>
    </header>

    <!-- Flash Messages Premium -->
    @if(session('success') || session('error') || session('warning'))
    <div class="fixed top-24 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4 animate-slide-in-bottom">
        @if(session('success'))
        <div class="flash-message bg-white shadow-2xl rounded-2xl p-4 border-l-4 border-success flex items-start gap-3 mb-3">
            <div class="flex-shrink-0 w-10 h-10 bg-success/10 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-gray-900">Succès</p>
                <p class="text-sm text-gray-600 mt-1">{{ session('success') }}</p>
            </div>
            <button onclick="this.closest('.flash-message').remove()" class="text-gray-400 hover:text-gray-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="flash-message bg-white shadow-2xl rounded-2xl p-4 border-l-4 border-danger flex items-start gap-3 mb-3">
            <div class="flex-shrink-0 w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-danger" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-gray-900">Erreur</p>
                <p class="text-sm text-gray-600 mt-1">{{ session('error') }}</p>
            </div>
            <button onclick="this.closest('.flash-message').remove()" class="text-gray-400 hover:text-gray-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        @endif

        @if(session('warning'))
        <div class="flash-message bg-white shadow-2xl rounded-2xl p-4 border-l-4 border-yellow-500 flex items-start gap-3 mb-3">
            <div class="flex-shrink-0 w-10 h-10 bg-yellow-50 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="font-semibold text-gray-900">Attention</p>
                <p class="text-sm text-gray-600 mt-1">{{ session('warning') }}</p>
            </div>
            <button onclick="this.closest('.flash-message').remove()" class="text-gray-400 hover:text-gray-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        @endif
    </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Desktop -->
    <footer class="hidden md:block bg-white border-t border-gray-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <!-- Logo & Description -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-accent to-accent-dark rounded-xl flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="font-display text-xl font-bold text-primary">Barber Shop</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        Votre salon de coiffure professionnel. Réservez en ligne en quelques clics.
                    </p>
                </div>

                <!-- Navigation -->
                <div>
                    <h3 class="font-semibold text-gray-900 mb-4">Navigation</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-accent transition">Accueil</a></li>
                        <li><a href="{{ route('booking.availabilities') }}" class="text-sm text-gray-600 hover:text-accent transition">Réserver</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="font-semibold text-gray-900 mb-4">Contact</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li>Créneaux de 45 minutes</li>
                        <li>Réservation en ligne 24/7</li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-200 text-center text-sm text-gray-600">
                <p>&copy; {{ date('Y') }} Barber Shop. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Bottom Navigation Mobile (Fixe) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-lg border-t border-gray-200 safe-area-inset-bottom z-50">
        <div class="flex justify-around items-center h-16 px-4">
            <!-- Home -->
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center flex-1 space-y-1 group {{ request()->routeIs('home') ? 'active' : '' }}">
                <div class="p-2 rounded-xl {{ request()->routeIs('home') ? 'bg-accent/10' : '' }} transition">
                    <svg class="h-6 w-6 {{ request()->routeIs('home') ? 'text-accent' : 'text-gray-500' }} group-hover:text-accent transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium {{ request()->routeIs('home') ? 'text-accent' : 'text-gray-600' }}">Accueil</span>
            </a>

            <!-- Réserver (CTA Principal - Surélevé) -->
            <a href="{{ route('booking.availabilities') }}" class="flex flex-col items-center justify-center flex-1 -mt-8">
                <div class="bg-gradient-to-tr from-accent to-accent-dark rounded-2xl p-4 shadow-2xl shadow-accent/50 hover:shadow-accent/70 transition hover:scale-105 active:scale-95">
                    <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-xs font-semibold text-accent mt-2">Réserver</span>
            </a>

            <!-- Admin -->
            <a href="{{ route('admin.login') }}" class="flex flex-col items-center justify-center flex-1 space-y-1 group">
                <div class="p-2 rounded-xl transition">
                    <svg class="h-6 w-6 text-gray-500 group-hover:text-accent transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium text-gray-600 group-hover:text-accent">Admin</span>
            </a>
        </div>
    </nav>

    <!-- Scripts -->
    <script>
        // Auto-hide flash messages after 5 seconds
        setTimeout(() => {
            const messages = document.querySelectorAll('.flash-message');
            messages.forEach(msg => {
                msg.style.transition = 'opacity 0.5s, transform 0.5s';
                msg.style.opacity = '0';
                msg.style.transform = 'translateY(-20px)';
                setTimeout(() => msg.remove(), 500);
            });
        }, 5000);

        // Haptic feedback on mobile buttons (if supported)
        if ('vibrate' in navigator) {
            document.querySelectorAll('button, a.btn, .btn-primary, .btn-secondary, nav a').forEach(el => {
                el.addEventListener('click', () => {
                    navigator.vibrate(10); // Subtle 10ms vibration
                });
            });
        }

        // Smooth scroll polyfill for older browsers
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    </script>

    <!-- Toast Notifications System -->
    <script src="{{ asset('js/toast-notifications.js') }}"></script>

    <!-- Ripple Effect -->
    <script src="{{ asset('js/ripple-effect.js') }}"></script>

    <!-- Page Transitions -->
    <script src="{{ asset('js/page-transitions.js') }}"></script>

    <!-- Dark Mode Toggle -->
    <script src="{{ asset('js/dark-mode.js') }}"></script>

    <!-- Performance Optimizations -->
    <script src="{{ asset('js/performance-optimizations.js') }}"></script>

    <!-- Convertir les flash messages en toasts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                toast.success('{{ session('success') }}', 5000);
            @endif

            @if(session('error'))
                toast.error('{{ session('error') }}', 6000);
            @endif

            @if(session('warning'))
                toast.warning('{{ session('warning') }}', 5000);
            @endif

            @if(session('info'))
                toast.info('{{ session('info') }}', 4000);
            @endif
        });
    </script>

    <!-- PWA Service Worker Registration -->
    <script>
        // Enregistrer le Service Worker pour le mode PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(registration => {
                        console.log('✅ Service Worker enregistré avec succès:', registration.scope);

                        // Vérifier les mises à jour toutes les heures
                        setInterval(() => {
                            registration.update();
                        }, 3600000);

                        // Écouter les mises à jour du SW
                        registration.addEventListener('updatefound', () => {
                            const newWorker = registration.installing;

                            newWorker.addEventListener('statechange', () => {
                                if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                                    // Nouvelle version disponible
                                    if (window.toast) {
                                        const notification = toast.info(
                                            'Une nouvelle version est disponible. Rafraîchir pour mettre à jour.',
                                            0 // Pas d'auto-dismiss
                                        );

                                        // Ajouter un bouton de rafraîchissement
                                        if (notification) {
                                            setTimeout(() => {
                                                const refreshBtn = document.createElement('button');
                                                refreshBtn.textContent = 'Rafraîchir';
                                                refreshBtn.style.cssText = `
                                                    margin-top: 0.5rem;
                                                    padding: 0.5rem 1rem;
                                                    background: white;
                                                    color: #0F172A;
                                                    border: none;
                                                    border-radius: 8px;
                                                    font-weight: 600;
                                                    cursor: pointer;
                                                `;
                                                refreshBtn.onclick = () => {
                                                    newWorker.postMessage({ type: 'SKIP_WAITING' });
                                                    window.location.reload();
                                                };
                                                notification.querySelector('.toast-message').appendChild(refreshBtn);
                                            }, 100);
                                        }
                                    }
                                }
                            });
                        });
                    })
                    .catch(error => {
                        console.warn('❌ Erreur lors de l\'enregistrement du Service Worker:', error);
                    });

                // Écouter le controller change pour recharger la page
                let refreshing = false;
                navigator.serviceWorker.addEventListener('controllerchange', () => {
                    if (!refreshing) {
                        refreshing = true;
                        window.location.reload();
                    }
                });
            });
        }

        // Détection de l'installation PWA
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            // Empêcher la mini-infobar Chrome 76+ sur mobile
            e.preventDefault();
            // Stocker l'événement pour l'utiliser plus tard
            deferredPrompt = e;

            // Afficher un toast invitant à installer l'application
            if (window.toast) {
                const installToast = toast.info(
                    'Installez Barber Shop sur votre appareil pour un accès rapide!',
                    0
                );

                // Ajouter un bouton d'installation
                if (installToast) {
                    setTimeout(() => {
                        const installBtn = document.createElement('button');
                        installBtn.textContent = 'Installer';
                        installBtn.style.cssText = `
                            margin-top: 0.5rem;
                            padding: 0.5rem 1rem;
                            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
                            color: white;
                            border: none;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                        `;
                        installBtn.onclick = async () => {
                            // Afficher la prompt d'installation
                            deferredPrompt.prompt();
                            // Attendre le choix de l'utilisateur
                            const { outcome } = await deferredPrompt.userChoice;

                            if (outcome === 'accepted') {
                                console.log('✅ PWA installée');
                                if (window.toast) {
                                    toast.success('Application installée avec succès!');
                                }
                            }

                            deferredPrompt = null;
                            installToast.remove();
                        };
                        installToast.querySelector('.toast-message').appendChild(installBtn);
                    }, 100);
                }
            }
        });

        // Détection quand l'app est installée
        window.addEventListener('appinstalled', () => {
            console.log('✅ PWA installée avec succès');
            if (window.toast) {
                toast.success('Barber Shop a été ajouté à votre écran d\'accueil!');
            }
        });

        // Détection du mode standalone (app installée et ouverte)
        if (window.matchMedia('(display-mode: standalone)').matches) {
            console.log('🚀 Application lancée en mode PWA');
        }
    </script>

    @stack('scripts')
</body>
</html>
