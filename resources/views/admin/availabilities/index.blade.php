@extends('layouts.admin')

@section('title', 'Gestion des Disponibilités')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des Disponibilités</h1>
            <p class="mt-2 text-gray-600">Créneaux de 45 minutes pour les rendez-vous</p>
        </div>
        <a href="{{ route('admin.availabilities.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium shadow">
            + Créer des créneaux
        </a>
    </div>

    <!-- Filtres -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <form method="GET" action="{{ route('admin.availabilities.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Filtre rapide par période -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Période rapide</label>
                <select name="period" class="w-full border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                    <option value="">Toutes les dates</option>
                    <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>Aujourd'hui</option>
                    <option value="week" {{ request('period') === 'week' ? 'selected' : '' }}>Cette semaine</option>
                    <option value="month" {{ request('period') === 'month' ? 'selected' : '' }}>Ce mois</option>
                </select>
            </div>

            <!-- Filtre par date spécifique -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date spécifique</label>
                <input type="date"
                       name="date"
                       value="{{ request('date') }}"
                       class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Filtre par statut -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Tous</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Libres seulement</option>
                    <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Réservés seulement</option>
                </select>
            </div>

            <!-- Boutons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md flex-1">
                    Filtrer
                </button>
                <a href="{{ route('admin.availabilities.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Résultat: Nombre total -->
    <div class="mb-4">
        <p class="text-sm text-gray-600">
            <strong>{{ $availabilities->total() }}</strong> créneau(x) trouvé(s)
        </p>
    </div>

    <!-- Liste des disponibilités -->
    @if($availabilities->count() > 0)
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Date
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Heure début
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Heure fin
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Statut
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Client
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($availabilities as $availability)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $availability->date->format('d/m/Y') }}
                        <span class="text-xs text-gray-500">
                            ({{ $availability->date->locale('fr')->isoFormat('dddd') }})
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ substr($availability->start_time, 0, 5) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ substr($availability->end_time, 0, 5) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($availability->is_booked)
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            Réservé
                        </span>
                        @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Libre
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($availability->reservation)
                            {{ $availability->reservation->user->full_name }}
                            <br>
                            <span class="text-xs text-gray-400">{{ $availability->reservation->user->phone }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end gap-2">
                            @if(!$availability->is_booked)
                            <!-- Modifier -->
                            <a href="{{ route('admin.availabilities.edit', $availability) }}"
                               class="text-blue-600 hover:text-blue-900">
                                Modifier
                            </a>

                            <!-- Supprimer -->
                            <form method="POST"
                                  action="{{ route('admin.availabilities.destroy', $availability) }}"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce créneau ?');"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    Supprimer
                                </button>
                            </form>
                            @else
                            <span class="text-gray-400 text-xs">Non modifiable</span>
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
        {{ $availabilities->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white shadow rounded-lg p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune disponibilité</h3>
        <p class="mt-1 text-sm text-gray-500">Commencez par créer des créneaux pour permettre les réservations.</p>
        <div class="mt-6">
            <a href="{{ route('admin.availabilities.create') }}"
               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                + Créer des créneaux
            </a>
        </div>
    </div>
    @endif
</div>
@endsection
