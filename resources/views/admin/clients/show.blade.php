@extends('layouts.admin')

@section('title', 'Détails du Client')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.clients.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Retour à la liste
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">
            Fiche Client
        </h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations du client -->
        <div class="lg:col-span-1">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 pb-3 border-b">
                    Informations
                </h2>

                <div class="space-y-4">
                    <!-- Nom -->
                    <div>
                        <div class="text-sm font-medium text-gray-500 mb-1">Nom complet</div>
                        <div class="text-lg font-semibold text-gray-900">
                            {{ $client->full_name }}
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div>
                        <div class="text-sm font-medium text-gray-500 mb-1">Téléphone</div>
                        <div class="text-gray-900">
                            <a href="tel:{{ $client->phone }}" class="hover:text-blue-600">
                                {{ $client->phone }}
                            </a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <div class="text-sm font-medium text-gray-500 mb-1">Email</div>
                        @if($client->email)
                        <div class="text-gray-900">
                            <a href="mailto:{{ $client->email }}" class="hover:text-blue-600">
                                {{ $client->email }}
                            </a>
                        </div>
                        @else
                        <div class="text-gray-400">Non renseigné</div>
                        @endif
                    </div>

                    <!-- Date d'inscription -->
                    <div>
                        <div class="text-sm font-medium text-gray-500 mb-1">Client depuis</div>
                        <div class="text-gray-900">
                            {{ $client->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="pt-4 border-t">
                        <div class="text-sm font-medium text-gray-500 mb-2">Statistiques</div>
                        <div class="bg-blue-50 rounded-lg p-3">
                            <div class="text-2xl font-bold text-blue-600">
                                {{ $reservations->count() }}
                            </div>
                            <div class="text-sm text-blue-800">
                                réservation(s) au total
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 pt-6 border-t">
                    <form method="POST"
                          action="{{ route('admin.clients.destroy', $client) }}"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md font-medium">
                            Supprimer ce client
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Historique des réservations -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6 pb-3 border-b">
                    Historique des Réservations ({{ $reservations->count() }})
                </h2>

                @if($reservations->count() > 0)
                <div class="space-y-4">
                    @foreach($reservations as $reservation)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-3">
                            <!-- Date et heure -->
                            <div>
                                <div class="text-lg font-semibold text-gray-900">
                                    {{ $reservation->availability->date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ substr($reservation->availability->start_time, 0, 5) }} - {{ substr($reservation->availability->end_time, 0, 5) }}
                                </div>
                            </div>

                            <!-- Statut -->
                            <div>
                                @if($reservation->status === 'pending')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    En attente
                                </span>
                                @elseif($reservation->status === 'confirmed')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    Confirmé
                                </span>
                                @elseif($reservation->status === 'cancelled')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    Annulé
                                </span>
                                @endif
                            </div>
                        </div>

                        <!-- Note -->
                        @if($reservation->note)
                        <div class="mb-3">
                            <div class="text-xs font-medium text-gray-500 mb-1">Note:</div>
                            <div class="text-sm text-gray-700 bg-gray-50 rounded p-2">
                                {{ $reservation->note }}
                            </div>
                        </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex gap-2 text-sm">
                            <a href="{{ route('admin.reservations.show', $reservation) }}"
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                Voir détails →
                            </a>

                            @if($reservation->status === 'pending')
                            <form method="POST" action="{{ route('admin.reservations.confirm', $reservation) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800 font-medium">
                                    Confirmer
                                </button>
                            </form>
                            @endif

                            @if($reservation->status !== 'cancelled')
                            <form method="POST"
                                  action="{{ route('admin.reservations.cancel', $reservation) }}"
                                  onsubmit="return confirm('Annuler cette réservation ?');"
                                  class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                    Annuler
                                </button>
                            </form>
                            @endif
                        </div>

                        <!-- Date de création -->
                        <div class="mt-2 text-xs text-gray-400">
                            Réservation créée le {{ $reservation->created_at->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune réservation</h3>
                    <p class="mt-1 text-sm text-gray-500">Ce client n'a pas encore effectué de réservation.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
