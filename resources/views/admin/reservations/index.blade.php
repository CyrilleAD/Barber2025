@extends('layouts.admin')

@section('title', 'Gestion des Réservations')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Gestion des Réservations</h1>
        <p class="mt-2 text-gray-600">Consultez, confirmez ou annulez les réservations</p>
    </div>

    <!-- Filtres -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <form method="GET" action="{{ route('admin.reservations.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Recherche -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rechercher</label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nom, téléphone, email..."
                       class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Filtre par statut -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Tous</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmé</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>

            <!-- Filtre par date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                <input type="date"
                       name="date"
                       value="{{ request('date') }}"
                       class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Boutons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md flex-1">
                    Filtrer
                </button>
                <a href="{{ route('admin.reservations.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Résultat -->
    <div class="mb-4">
        <p class="text-sm text-gray-600">
            <strong>{{ $reservations->total() }}</strong> réservation(s) trouvée(s)
        </p>
    </div>

    <!-- Liste des réservations -->
    @if($reservations->count() > 0)
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Client
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Date & Heure
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Statut
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Note
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($reservations as $reservation)
                <tr class="hover:bg-gray-50">
                    <!-- Client -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">
                            {{ $reservation->user->full_name }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ $reservation->user->phone }}
                        </div>
                        @if($reservation->user->email)
                        <div class="text-xs text-gray-400">
                            {{ $reservation->user->email }}
                        </div>
                        @endif
                    </td>

                    <!-- Date & Heure -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">
                            {{ $reservation->availability->date->format('d/m/Y') }}
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ substr($reservation->availability->start_time, 0, 5) }} - {{ substr($reservation->availability->end_time, 0, 5) }}
                        </div>
                    </td>

                    <!-- Statut -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($reservation->status === 'pending')
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            En attente
                        </span>
                        @elseif($reservation->status === 'confirmed')
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Confirmé
                        </span>
                        @elseif($reservation->status === 'cancelled')
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            Annulé
                        </span>
                        @endif
                    </td>

                    <!-- Note -->
                    <td class="px-6 py-4 text-sm text-gray-500">
                        @if($reservation->note)
                            <div class="max-w-xs truncate" title="{{ $reservation->note }}">
                                {{ $reservation->note }}
                            </div>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end gap-2">
                            <!-- Voir détails -->
                            <a href="{{ route('admin.reservations.show', $reservation) }}"
                               class="text-blue-600 hover:text-blue-900">
                                Détails
                            </a>

                            <!-- Confirmer -->
                            @if($reservation->status === 'pending')
                            <form method="POST" action="{{ route('admin.reservations.confirm', $reservation) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900">
                                    Confirmer
                                </button>
                            </form>
                            @endif

                            <!-- Annuler -->
                            @if($reservation->status !== 'cancelled')
                            <form method="POST"
                                  action="{{ route('admin.reservations.cancel', $reservation) }}"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');"
                                  class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    Annuler
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $reservations->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white shadow rounded-lg p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune réservation</h3>
        <p class="mt-1 text-sm text-gray-500">Aucune réservation ne correspond à vos critères de recherche.</p>
    </div>
    @endif
</div>
@endsection
