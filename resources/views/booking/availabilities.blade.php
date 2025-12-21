@extends('layouts.public')

@section('title', 'Choisir une date')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('home') }}" class="text-primary hover:text-blue-600 mb-4 inline-flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Retour à l'accueil
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">
            Choisir une date
        </h1>
        <p class="mt-2 text-gray-600">
            Sélectionnez la date qui vous convient pour voir les créneaux disponibles
        </p>
    </div>

    <!-- Message si aucune disponibilité -->
    @if(isset($message) && !empty($message))
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
        <svg class="mx-auto h-12 w-12 text-yellow-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-yellow-900 mb-2">
            Aucune disponibilité
        </h3>
        <p class="text-yellow-800">
            {{ $message }}
        </p>
        <div class="mt-6">
            <a href="{{ route('home') }}"
               class="inline-block bg-primary hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium">
                Retour à l'accueil
            </a>
        </div>
    </div>
    @endif

    <!-- Liste des dates disponibles -->
    @if(isset($dates) && !empty($dates))
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">
            Dates disponibles ({{ count($dates) }})
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($dates as $dateInfo)
            <a href="{{ route('booking.select-date', $dateInfo['date']) }}"
               class="block border border-gray-200 rounded-lg p-5 hover:border-primary hover:shadow-md transition group">
                <!-- Jour de la semaine -->
                <div class="text-sm font-medium text-primary uppercase mb-1">
                    {{ $dateInfo['day_name'] }}
                </div>

                <!-- Date formatée -->
                <div class="text-xl font-bold text-gray-900 mb-2">
                    {{ $dateInfo['formatted_date'] }}
                </div>

                <!-- Nombre de créneaux -->
                <div class="flex items-center text-sm text-gray-600">
                    <svg class="h-4 w-4 mr-1 text-success" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ $dateInfo['available_slots'] }} créneau(x) disponible(s)
                </div>

                <!-- Flèche -->
                <div class="mt-3 flex items-center text-primary text-sm font-medium group-hover:translate-x-1 transition-transform">
                    Voir les créneaux
                    <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Aide -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div class="flex-1">
                <h3 class="text-sm font-semibold text-blue-900 mb-1">
                    Information
                </h3>
                <p class="text-sm text-blue-800">
                    Chaque rendez-vous dure 45 minutes. Sélectionnez d'abord une date, puis choisissez l'heure qui vous convient.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
