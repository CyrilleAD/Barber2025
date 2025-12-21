@extends('layouts.admin')

@section('title', 'Détails de la Réservation')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.reservations.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Retour à la liste
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">
            Détails de la Réservation #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}
        </h1>
    </div>

    <!-- Statut Badge -->
    <div class="mb-6">
        @if($reservation->status === 'pending')
        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
            En attente de confirmation
        </span>
        @elseif($reservation->status === 'confirmed')
        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
            Confirmé
        </span>
        @elseif($reservation->status === 'cancelled')
        <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
            Annulé
        </span>
        @endif
    </div>

    <!-- Détails de la réservation -->
    <div class="bg-white shadow rounded-lg p-8 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 pb-3 border-b">
            Informations du rendez-vous
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Date -->
            <div>
                <div class="text-sm font-medium text-gray-500 mb-1">Date</div>
                <div class="text-lg font-semibold text-gray-900">
                    {{ $reservation->availability->date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                </div>
            </div>

            <!-- Heure -->
            <div>
                <div class="text-sm font-medium text-gray-500 mb-1">Heure</div>
                <div class="text-lg font-semibold text-gray-900">
                    {{ substr($reservation->availability->start_time, 0, 5) }} - {{ substr($reservation->availability->end_time, 0, 5) }}
                    <span class="text-sm text-gray-500">(45 min)</span>
                </div>
            </div>

            <!-- Créé le -->
            <div>
                <div class="text-sm font-medium text-gray-500 mb-1">Réservation créée le</div>
                <div class="text-gray-900">
                    {{ $reservation->created_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
                </div>
            </div>

            <!-- Mis à jour le -->
            <div>
                <div class="text-sm font-medium text-gray-500 mb-1">Dernière modification</div>
                <div class="text-gray-900">
                    {{ $reservation->updated_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
                </div>
            </div>
        </div>

        <!-- Note du client -->
        @if($reservation->note)
        <div class="mt-6 pt-6 border-t">
            <div class="text-sm font-medium text-gray-500 mb-2">Note du client</div>
            <div class="bg-gray-50 rounded-lg p-4 text-gray-900">
                {{ $reservation->note }}
            </div>
        </div>
        @endif
    </div>

    <!-- Informations du client -->
    <div class="bg-white shadow rounded-lg p-8 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6 pb-3 border-b">
            Informations du client
        </h2>

        <div class="space-y-4">
            <!-- Nom -->
            <div class="flex items-start">
                <svg class="h-5 w-5 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Nom complet</div>
                    <div class="text-lg font-semibold text-gray-900">
                        {{ $reservation->user->full_name }}
                    </div>
                </div>
            </div>

            <!-- Téléphone -->
            <div class="flex items-start">
                <svg class="h-5 w-5 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Téléphone</div>
                    <div class="text-lg font-semibold text-gray-900">
                        <a href="tel:{{ $reservation->user->phone }}" class="hover:text-blue-600">
                            {{ $reservation->user->phone }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Email -->
            @if($reservation->user->email)
            <div class="flex items-start">
                <svg class="h-5 w-5 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <div>
                    <div class="text-sm font-medium text-gray-500">Email</div>
                    <div class="text-lg font-semibold text-gray-900">
                        <a href="mailto:{{ $reservation->user->email }}" class="hover:text-blue-600">
                            {{ $reservation->user->email }}
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Lien vers la fiche client -->
            <div class="pt-4 border-t">
                <a href="{{ route('admin.clients.show', $reservation->user) }}"
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Voir toutes les réservations de ce client →
                </a>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white shadow rounded-lg p-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Actions</h2>

        <div class="flex flex-col sm:flex-row gap-4">
            <!-- Confirmer -->
            @if($reservation->status === 'pending')
            <form method="POST" action="{{ route('admin.reservations.confirm', $reservation) }}" class="flex-1">
                @csrf
                <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium shadow">
                    Confirmer la réservation
                </button>
            </form>
            @endif

            <!-- Annuler -->
            @if($reservation->status !== 'cancelled')
            <form method="POST"
                  action="{{ route('admin.reservations.cancel', $reservation) }}"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ? Le créneau sera libéré.');"
                  class="flex-1">
                @csrf
                <button type="submit"
                        class="w-full bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-medium shadow">
                    Annuler la réservation
                </button>
            </form>
            @endif

            <!-- Supprimer -->
            <form method="POST"
                  action="{{ route('admin.reservations.destroy', $reservation) }}"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir SUPPRIMER définitivement cette réservation ?');"
                  class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium shadow">
                    Supprimer définitivement
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
