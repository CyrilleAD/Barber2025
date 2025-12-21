@extends('layouts.public')

@section('title', 'Accueil')

@section('content')
<!-- Hero Section Premium avec Animations -->
<section class="relative min-h-[85vh] md:min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Gradient Animé -->
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-light to-primary-dark">
        <div class="absolute inset-0 opacity-30">
            <!-- Animated gradient blobs -->
            <div class="blob absolute w-72 h-72 md:w-96 md:h-96 bg-accent/30 top-10 left-10"></div>
            <div class="blob absolute w-96 h-96 md:w-[500px] md:h-[500px] bg-blue-500/20 bottom-10 right-10" style="animation-delay: -10s;"></div>
        </div>

        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center px-4 py-20 max-w-5xl mx-auto">
        <!-- Badge avec statut -->
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full border border-white/20 mb-6 animate-fade-in-up">
            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
            <span class="text-white/90 text-sm font-medium">Créneaux disponibles maintenant</span>
        </div>

        <!-- Titre principal avec animation -->
        <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 animate-fade-in-up animation-delay-200">
            Votre coupe parfaite,<br/>
            <span class="gradient-text-animated">
                en un clic
            </span>
        </h1>

        <!-- Sous-titre -->
        <p class="text-lg md:text-xl text-white/80 max-w-2xl mx-auto mb-10 leading-relaxed animate-fade-in-up animation-delay-400">
            Réservez votre créneau de 45 minutes avec les meilleurs barbiers. Simple, rapide et professionnel.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16 animate-fade-in-up animation-delay-600">
            <a href="{{ route('booking.availabilities') }}"
               class="group relative px-8 py-4 bg-gradient-to-r from-accent to-accent-dark rounded-2xl font-semibold text-white shadow-2xl shadow-accent/50 hover:shadow-accent/70 transform hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    Réserver maintenant
                    <svg class="h-5 w-5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </span>
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition"></div>
            </a>

            <a href="#how-it-works"
               class="px-8 py-4 bg-white/10 backdrop-blur-sm border-2 border-white/30 rounded-2xl font-semibold text-white hover:bg-white/20 transition-all duration-300">
                En savoir plus
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-3 gap-3 md:gap-6 max-w-3xl mx-auto animate-fade-in-up animation-delay-800">
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-4 md:p-6 border border-white/10 hover:bg-white/10 transition group">
                <div class="text-2xl md:text-3xl font-bold text-white group-hover:scale-110 transition">150+</div>
                <div class="text-xs md:text-sm text-white/60 mt-1">Clients satisfaits</div>
            </div>
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-4 md:p-6 border border-white/10 hover:bg-white/10 transition group">
                <div class="text-2xl md:text-3xl font-bold text-white group-hover:scale-110 transition flex items-center justify-center gap-1">
                    4.9
                    <svg class="h-5 w-5 md:h-6 md:w-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                </div>
                <div class="text-xs md:text-sm text-white/60 mt-1">Note moyenne</div>
            </div>
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-4 md:p-6 border border-white/10 hover:bg-white/10 transition group">
                <div class="text-2xl md:text-3xl font-bold text-white group-hover:scale-110 transition">45min</div>
                <div class="text-xs md:text-sm text-white/60 mt-1">Par session</div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce hidden md:block">
        <a href="#how-it-works" class="flex flex-col items-center gap-2 text-white/50 hover:text-white/80 transition">
            <span class="text-xs uppercase tracking-wider">Scroll</span>
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </a>
    </div>
</section>

<!-- Comment ça marche - Redesign Premium -->
<section id="how-it-works" class="py-20 md:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-accent/10 text-accent rounded-full text-sm font-semibold uppercase tracking-wide mb-4">
                Simple & Rapide
            </span>
            <h2 class="font-display text-3xl md:text-5xl font-bold text-primary mb-4">
                Comment ça marche ?
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Réservez votre rendez-vous en 3 étapes simples
            </p>
        </div>

        <!-- Steps Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-6 relative">
            <!-- Connecting Lines (Desktop only) -->
            <div class="hidden md:block absolute top-12 left-0 right-0 h-0.5 bg-gradient-to-r from-accent/20 via-accent to-accent/20"></div>

            <!-- Étape 1 -->
            <div class="relative">
                <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 group hover:-translate-y-2">
                    <!-- Number Badge -->
                    <div class="w-16 h-16 bg-gradient-to-br from-accent to-accent-dark rounded-2xl flex items-center justify-center mx-auto mb-6 text-2xl font-bold text-white shadow-lg shadow-accent/30 group-hover:scale-110 transition relative z-10">
                        1
                    </div>

                    <!-- Icon -->
                    <div class="w-20 h-20 bg-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="h-10 w-10 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>

                    <h3 class="font-semibold text-xl text-gray-900 mb-3 text-center">Choisir une date</h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Sélectionnez la date qui vous convient parmi nos disponibilités
                    </p>
                </div>
            </div>

            <!-- Étape 2 -->
            <div class="relative">
                <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 group hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent to-accent-dark rounded-2xl flex items-center justify-center mx-auto mb-6 text-2xl font-bold text-white shadow-lg shadow-accent/30 group-hover:scale-110 transition relative z-10">
                        2
                    </div>

                    <div class="w-20 h-20 bg-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="h-10 w-10 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>

                    <h3 class="font-semibold text-xl text-gray-900 mb-3 text-center">Choisir l'heure</h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Sélectionnez un créneau de 45 minutes disponible
                    </p>
                </div>
            </div>

            <!-- Étape 3 -->
            <div class="relative">
                <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 group hover:-translate-y-2">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent to-accent-dark rounded-2xl flex items-center justify-center mx-auto mb-6 text-2xl font-bold text-white shadow-lg shadow-accent/30 group-hover:scale-110 transition relative z-10">
                        3
                    </div>

                    <div class="w-20 h-20 bg-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="h-10 w-10 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>

                    <h3 class="font-semibold text-xl text-gray-900 mb-3 text-center">Remplir le formulaire</h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Entrez vos coordonnées (nom, téléphone, email)
                    </p>
                </div>
            </div>

            <!-- Étape 4 - Success -->
            <div class="relative">
                <div class="bg-gradient-to-br from-success to-green-600 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 group hover:-translate-y-2 text-white">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:scale-110 transition relative z-10">
                        <svg class="h-10 w-10 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>

                    <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                        </svg>
                    </div>

                    <h3 class="font-semibold text-xl mb-3 text-center">Confirmation</h3>
                    <p class="text-white/90 text-center leading-relaxed">
                        Recevez votre confirmation et préparez-vous !
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final Section -->
<section class="py-20 md:py-32 bg-gradient-to-br from-primary via-primary-light to-primary-dark relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 30px 30px;"></div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h2 class="font-display text-3xl md:text-5xl font-bold text-white mb-6">
            Prêt à transformer votre style ?
        </h2>
        <p class="text-white/80 text-lg md:text-xl mb-10 max-w-2xl mx-auto">
            Rejoignez plus de 150 clients satisfaits et réservez votre créneau dès maintenant
        </p>

        <a href="{{ route('booking.availabilities') }}"
           class="inline-flex items-center gap-3 px-10 py-5 bg-white text-primary hover:bg-gray-50 font-bold text-lg rounded-2xl shadow-2xl hover:shadow-white/20 transition-all duration-300 hover:-translate-y-1 group">
            Voir les disponibilités
            <svg class="h-6 w-6 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
            </svg>
        </a>
    </div>
</section>

<style>
/* Gradient Text Animé */
.gradient-text-animated {
    background: linear-gradient(135deg, #FCD34D 0%, #F59E0B 50%, #D97706 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradient-shift 3s ease infinite;
}

@keyframes gradient-shift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}
</style>
@endsection
