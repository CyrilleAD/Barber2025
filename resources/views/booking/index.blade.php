@extends('layouts.public')

@section('title', 'Accueil')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden bg-linear-to-br from-gray-900 via-gray-800 to-amber-900">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full border border-white/20 mb-8 animate-fade-in">
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
            </span>
            <span class="text-white/90 text-sm font-medium">Disponible maintenant</span>
        </div>

        <!-- Main Title -->
        <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
            L'excellence de la<br/>
            <span class="bg-linear-to-r from-amber-400 via-amber-500 to-amber-600 bg-clip-text text-transparent">coupe masculine</span>
        </h1>

        <!-- Subtitle -->
        <p class="text-xl sm:text-2xl text-gray-300 max-w-3xl mx-auto mb-12 leading-relaxed">
            Réservez votre créneau en ligne et profitez d'un service professionnel de qualité supérieure
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-16">
            <a href="{{ route('booking.availabilities') }}" class="group relative px-8 py-4 bg-linear-to-r from-amber-600 to-amber-700 text-white font-semibold rounded-xl shadow-xl hover:shadow-2xl hover:shadow-amber-600/50 transition-all duration-300 hover:-translate-y-1 w-full sm:w-auto">
                <span class="flex items-center justify-center gap-2">
                    Réserver maintenant
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </span>
            </a>
            <a href="#services" class="px-8 py-4 bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white font-semibold rounded-xl hover:bg-white/20 transition-all duration-300 w-full sm:w-auto">
                Découvrir nos services
            </a>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-6 max-w-3xl mx-auto">
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/10 transition-all group">
                <div class="text-3xl lg:text-4xl font-bold text-white mb-2 group-hover:scale-110 transition-transform">200+</div>
                <div class="text-sm text-gray-400">Clients satisfaits</div>
            </div>
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/10 transition-all group">
                <div class="flex items-center justify-center gap-1 text-3xl lg:text-4xl font-bold text-white mb-2 group-hover:scale-110 transition-transform">
                    4.9
                    <svg class="w-6 h-6 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <div class="text-sm text-gray-400">Note moyenne</div>
            </div>
            <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/10 transition-all group">
                <div class="text-3xl lg:text-4xl font-bold text-white mb-2 group-hover:scale-110 transition-transform">45min</div>
                <div class="text-sm text-gray-400">Par session</div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 hidden lg:block">
        <a href="#services" class="flex flex-col items-center gap-2 text-white/50 hover:text-white/80 transition-colors animate-bounce">
            <span class="text-xs uppercase tracking-wider">Défiler</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </a>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-amber-100 text-amber-700 rounded-full text-sm font-semibold uppercase tracking-wide mb-4">
                Nos Services
            </span>
            <h2 class="font-serif text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Un service d'exception
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Découvrez une expérience de coiffure unique alliant tradition et modernité
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="group bg-white rounded-2xl p-8 border border-gray-200 hover:border-amber-600 hover:shadow-xl transition-all duration-300">
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-600 transition-colors">
                    <svg class="w-8 h-8 text-amber-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Coupe Classique</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Une coupe traditionnelle réalisée avec précision et expertise par nos barbiers professionnels
                </p>
                <div class="flex items-center text-amber-600 font-semibold">
                    <span>45 minutes</span>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="group bg-white rounded-2xl p-8 border border-gray-200 hover:border-amber-600 hover:shadow-xl transition-all duration-300">
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-600 transition-colors">
                    <svg class="w-8 h-8 text-amber-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Barbe & Taille</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Soins complets de la barbe avec taille, modelage et produits haut de gamme pour un look impeccable
                </p>
                <div class="flex items-center text-amber-600 font-semibold">
                    <span>45 minutes</span>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="group bg-white rounded-2xl p-8 border border-gray-200 hover:border-amber-600 hover:shadow-xl transition-all duration-300">
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-600 transition-colors">
                    <svg class="w-8 h-8 text-amber-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Réservation Facile</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Système de réservation en ligne simple et rapide, disponible 24/7 avec confirmation immédiate
                </p>
                <div class="flex items-center text-amber-600 font-semibold">
                    <span>En quelques clics</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How it Works Section -->
<section id="how-it-works" class="py-20 lg:py-32 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-amber-100 text-amber-700 rounded-full text-sm font-semibold uppercase tracking-wide mb-4">
                Simple & Rapide
            </span>
            <h2 class="font-serif text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Comment ça fonctionne ?
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Réservez votre rendez-vous en 3 étapes simples
            </p>
        </div>

        <!-- Steps -->
        <div class="relative">
            <!-- Connection Line (Desktop) -->
            <div class="hidden lg:block absolute top-20 left-0 right-0 h-1 bg-linear-to-r from-amber-200 via-amber-400 to-amber-600" style="margin: 0 15%;"></div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-8">
                <!-- Step 1 -->
                <div class="relative text-center">
                    <div class="relative inline-flex items-center justify-center w-20 h-20 bg-linear-to-br from-amber-600 to-amber-700 rounded-full text-white text-3xl font-bold mb-6 shadow-lg z-10">
                        1
                    </div>
                    <div class="bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Choisissez votre date</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Sélectionnez le jour qui vous convient parmi nos disponibilités
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative text-center">
                    <div class="relative inline-flex items-center justify-center w-20 h-20 bg-linear-to-br from-amber-600 to-amber-700 rounded-full text-white text-3xl font-bold mb-6 shadow-lg z-10">
                        2
                    </div>
                    <div class="bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Sélectionnez l'heure</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Choisissez votre créneau de 45 minutes parmi les horaires disponibles
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative text-center">
                    <div class="relative inline-flex items-center justify-center w-20 h-20 bg-linear-to-br from-amber-600 to-amber-700 rounded-full text-white text-3xl font-bold mb-6 shadow-lg z-10">
                        3
                    </div>
                    <div class="bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-shadow">
                        <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Confirmez votre réservation</h3>
                        <p class="text-gray-600 leading-relaxed">
                            Renseignez vos coordonnées et recevez votre confirmation par email
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 lg:py-32 bg-linear-to-br from-gray-900 via-gray-800 to-amber-900 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 30px 30px;"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-serif text-4xl lg:text-5xl font-bold text-white mb-6">
            Prêt pour votre nouvelle coupe ?
        </h2>
        <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
            Rejoignez nos centaines de clients satisfaits et réservez votre créneau dès maintenant
        </p>
        <a href="{{ route('booking.availabilities') }}" class="inline-flex items-center gap-3 px-10 py-5 bg-white text-gray-900 hover:bg-gray-100 font-bold text-lg rounded-xl shadow-2xl hover:shadow-white/20 transition-all duration-300 hover:-translate-y-1 group">
            Voir les disponibilités
            <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </a>
    </div>
</section>

@push('scripts')
<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 1s ease-out;
    }

    @keyframes slide-down {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-slide-down {
        animation: slide-down 0.5s ease-out;
    }
</style>
@endpush

@endsection
