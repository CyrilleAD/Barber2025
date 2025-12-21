@extends('layouts.public')

@section('title', 'Accueil')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="text-center mb-12">
        <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
            Bienvenue chez Barber Shop
        </h1>
        <p class="text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto mb-8">
            Réservez votre créneau de 45 minutes en quelques clics. Simple, rapide et efficace.
        </p>
        <a href="{{ route('booking.availabilities') }}"
           class="inline-block bg-primary hover:bg-blue-600 text-white font-semibold px-8 py-4 rounded-lg shadow-lg transition transform hover:scale-105">
            Réserver maintenant
        </a>
    </div>

    <!-- Statistiques rapides -->
    @if(isset($stats) && !empty($stats))
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-12">
        <!-- Créneaux disponibles -->
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-3xl font-bold text-primary mb-2">
                {{ $stats['available_slots'] ?? 0 }}
            </div>
            <div class="text-sm text-gray-600">
                Créneaux disponibles
            </div>
        </div>

        <!-- Prochaine date -->
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-lg font-bold text-gray-900 mb-2">
                {{ $stats['next_available_date'] ?? 'Non disponible' }}
            </div>
            <div class="text-sm text-gray-600">
                Prochaine date disponible
            </div>
        </div>

        <!-- Réservations du jour -->
        <div class="bg-white rounded-lg shadow p-6 text-center">
            <div class="text-3xl font-bold text-success mb-2">
                {{ $stats['today_reservations'] ?? 0 }}
            </div>
            <div class="text-sm text-gray-600">
                Réservations aujourd'hui
            </div>
        </div>
    </div>
    @endif

    <!-- Comment ça marche -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
            Comment réserver ?
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Étape 1 -->
            <div class="text-center">
                <div class="bg-primary text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                    1
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Choisir une date</h3>
                <p class="text-sm text-gray-600">
                    Sélectionnez la date qui vous convient parmi les disponibilités
                </p>
            </div>

            <!-- Étape 2 -->
            <div class="text-center">
                <div class="bg-primary text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                    2
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Choisir l'heure</h3>
                <p class="text-sm text-gray-600">
                    Sélectionnez un créneau de 45 minutes disponible
                </p>
            </div>

            <!-- Étape 3 -->
            <div class="text-center">
                <div class="bg-primary text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                    3
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Remplir le formulaire</h3>
                <p class="text-sm text-gray-600">
                    Entrez vos coordonnées (nom, téléphone, email)
                </p>
            </div>

            <!-- Étape 4 -->
            <div class="text-center">
                <div class="bg-success text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 text-xl font-bold">
                    ✓
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Confirmation</h3>
                <p class="text-sm text-gray-600">
                    Recevez la confirmation de votre réservation
                </p>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg p-8 text-center text-white">
        <h2 class="text-2xl font-bold mb-3">
            Prêt à réserver votre rendez-vous ?
        </h2>
        <p class="text-blue-100 mb-6">
            Consultez nos disponibilités et réservez en quelques clics
        </p>
        <a href="{{ route('booking.availabilities') }}"
           class="inline-block bg-white text-primary hover:bg-gray-100 font-semibold px-8 py-3 rounded-lg shadow transition">
            Voir les disponibilités
        </a>
    </div>
</div>
@endsection
