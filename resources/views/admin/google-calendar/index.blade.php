@extends('layouts.admin')

@section('title', 'Google Calendar')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Google Calendar</h1>
        <p class="mt-2 text-gray-600">Synchronisez vos réservations avec Google Calendar</p>
    </div>

    <!-- Messages de succès/erreur -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Card principale -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="p-6">
            @if($isConnected)
                <!-- État connecté -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="bg-green-100 rounded-full p-3">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-xl font-semibold text-gray-900">Connecté à Google Calendar</h2>
                            <p class="text-sm text-gray-600">Vos réservations sont automatiquement synchronisées</p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-blue-900 mb-2">Comment ça fonctionne ?</h3>
                    <ul class="text-sm text-blue-800 space-y-1 ml-4 list-disc">
                        <li>Quand vous confirmez une réservation, un événement est créé dans votre Google Calendar</li>
                        <li>L'événement contient les informations du client (nom, téléphone, notes) et un lien vers la réservation</li>
                        <li>Si vous annulez ou supprimez une réservation, l'événement est automatiquement supprimé</li>
                    </ul>
                </div>

                <!-- Bouton de déconnexion -->
                <form action="{{ route('admin.google-calendar.disconnect') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir déconnecter Google Calendar ?');">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150">
                        Déconnecter Google Calendar
                    </button>
                </form>

            @else
                <!-- État non connecté -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="bg-gray-100 rounded-full p-3">
                            <svg class="h-8 w-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-xl font-semibold text-gray-900">Google Calendar non connecté</h2>
                            <p class="text-sm text-gray-600">Connectez votre compte Google pour synchroniser les réservations</p>
                        </div>
                    </div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-yellow-900 mb-2">Pourquoi connecter Google Calendar ?</h3>
                    <ul class="text-sm text-yellow-800 space-y-1 ml-4 list-disc">
                        <li>Visualisez toutes vos réservations directement dans votre calendrier Google</li>
                        <li>Recevez des rappels automatiques avant chaque rendez-vous</li>
                        <li>Accédez aux informations des clients depuis votre téléphone</li>
                        <li>Synchronisation automatique - aucune action manuelle requise</li>
                    </ul>
                </div>

                <!-- Bouton de connexion -->
                <a href="{{ route('admin.google-calendar.connect') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition duration-150">
                    <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Connecter Google Calendar
                </a>

                <p class="mt-4 text-xs text-gray-500">
                    En vous connectant, vous autorisez Barber2025 à créer et gérer des événements dans votre Google Calendar. Vous pouvez révoquer cet accès à tout moment.
                </p>
            @endif
        </div>
    </div>

    <!-- Retour au dashboard -->
    <div class="mt-6">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium">
            ← Retour au tableau de bord
        </a>
    </div>
</div>
@endsection
