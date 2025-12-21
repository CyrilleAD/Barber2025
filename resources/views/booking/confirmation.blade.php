@extends('layouts.public')

@section('title', 'Confirmation de réservation')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Icône de succès -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-success rounded-full mb-4">
            <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            Réservation confirmée !
        </h1>
        <p class="text-gray-600">
            Votre rendez-vous a été enregistré avec succès
        </p>
    </div>

    <!-- Détails de la réservation -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 pb-3 border-b">
            Détails de votre réservation
        </h2>

        <div class="space-y-4">
            <!-- Date -->
            <div class="flex items-start">
                <svg class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Date</div>
                    <div class="text-lg font-semibold text-gray-900">
                        {{ $reservation->availability->date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                    </div>
                </div>
            </div>

            <!-- Heure -->
            <div class="flex items-start">
                <svg class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Heure</div>
                    <div class="text-lg font-semibold text-gray-900">
                        {{ substr($reservation->availability->start_time, 0, 5) }} - {{ substr($reservation->availability->end_time, 0, 5) }}
                        <span class="text-sm text-gray-500">(45 minutes)</span>
                    </div>
                </div>
            </div>

            <!-- Client -->
            <div class="flex items-start">
                <svg class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Client</div>
                    <div class="text-lg font-semibold text-gray-900">
                        {{ $reservation->user->full_name }}
                    </div>
                </div>
            </div>

            <!-- Téléphone -->
            <div class="flex items-start">
                <svg class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Téléphone</div>
                    <div class="text-lg font-semibold text-gray-900">
                        {{ $reservation->user->phone }}
                    </div>
                </div>
            </div>

            <!-- Email (si renseigné) -->
            @if($reservation->user->email)
            <div class="flex items-start">
                <svg class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Email</div>
                    <div class="text-lg font-semibold text-gray-900">
                        {{ $reservation->user->email }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Note (si renseignée) -->
            @if($reservation->note)
            <div class="flex items-start">
                <svg class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                </svg>
                <div class="flex-1">
                    <div class="text-sm font-medium text-gray-500">Note</div>
                    <div class="text-gray-900">
                        {{ $reservation->note }}
                    </div>
                </div>
            </div>
            @endif

            <!-- Statut -->
            <div class="flex items-start">
                <svg class="h-5 w-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Statut</div>
                    <div>
                        @if($reservation->status === 'pending')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            En attente de confirmation
                        </span>
                        @elseif($reservation->status === 'confirmed')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            Confirmé
                        </span>
                        @elseif($reservation->status === 'cancelled')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            Annulé
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations importantes -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        <h3 class="text-sm font-semibold text-blue-900 mb-3 flex items-center">
            <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            Informations importantes
        </h3>
        <ul class="text-sm text-blue-800 space-y-2">
            <li class="flex items-start">
                <svg class="h-4 w-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Merci de vous présenter 5 minutes avant l'heure de votre rendez-vous
            </li>
            <li class="flex items-start">
                <svg class="h-4 w-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                En cas d'empêchement, merci de nous prévenir au moins 24h à l'avance
            </li>
            <li class="flex items-start">
                <svg class="h-4 w-4 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                Votre réservation sera confirmée par l'administrateur sous peu
            </li>
        </ul>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('home') }}"
           class="flex-1 text-center bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-3 rounded-lg font-medium shadow">
            Retour à l'accueil
        </a>
        <a href="{{ route('booking.availabilities') }}"
           class="flex-1 text-center bg-primary hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium shadow">
            Nouvelle réservation
        </a>
    </div>

    <!-- Numéro de réservation -->
    <div class="mt-8 text-center">
        <p class="text-xs text-gray-500">
            Numéro de réservation: <span class="font-mono font-semibold">#{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}</span>
        </p>
    </div>
</div>
@endsection
