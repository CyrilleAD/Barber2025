@extends('layouts.admin')

@section('title', 'Liste des Clients')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Liste des Clients</h1>
        <p class="mt-2 text-gray-600">Gérez vos clients et consultez leur historique de réservations</p>
    </div>

    <!-- Barre de recherche et filtres -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <form method="GET" action="{{ route('admin.clients.index') }}" class="flex gap-4">
            <!-- Recherche -->
            <div class="flex-1">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Rechercher par nom, téléphone ou email..."
                       class="w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Boutons -->
            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-md">
                Rechercher
            </button>
            @if(request('search'))
            <a href="{{ route('admin.clients.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md">
                Réinitialiser
            </a>
            @endif
        </form>
    </div>

    <!-- Résultat -->
    <div class="mb-4">
        <p class="text-sm text-gray-600">
            <strong>{{ $clients->total() }}</strong> client(s) trouvé(s)
        </p>
    </div>

    <!-- Liste des clients -->
    @if($clients->count() > 0)
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ route('admin.clients.index', ['sort' => 'full_name', 'dir' => request('dir') === 'asc' ? 'desc' : 'asc'] + request()->except(['sort', 'dir'])) }}"
                           class="hover:text-gray-700">
                            Client
                            @if(request('sort') === 'full_name')
                                @if(request('dir') === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ route('admin.clients.index', ['sort' => 'phone', 'dir' => request('dir') === 'asc' ? 'desc' : 'asc'] + request()->except(['sort', 'dir'])) }}"
                           class="hover:text-gray-700">
                            Téléphone
                            @if(request('sort') === 'phone')
                                @if(request('dir') === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ route('admin.clients.index', ['sort' => 'email', 'dir' => request('dir') === 'asc' ? 'desc' : 'asc'] + request()->except(['sort', 'dir'])) }}"
                           class="hover:text-gray-700">
                            Email
                            @if(request('sort') === 'email')
                                @if(request('dir') === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Réservations
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ route('admin.clients.index', ['sort' => 'created_at', 'dir' => request('dir') === 'asc' ? 'desc' : 'asc'] + request()->except(['sort', 'dir'])) }}"
                           class="hover:text-gray-700">
                            Inscrit le
                            @if(request('sort') === 'created_at' || !request('sort'))
                                @if(request('dir') === 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($clients as $client)
                <tr class="hover:bg-gray-50">
                    <!-- Client -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">
                            {{ $client->full_name }}
                        </div>
                    </td>

                    <!-- Téléphone -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">
                            <a href="tel:{{ $client->phone }}" class="hover:text-blue-600">
                                {{ $client->phone }}
                            </a>
                        </div>
                    </td>

                    <!-- Email -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($client->email)
                        <div class="text-sm text-gray-900">
                            <a href="mailto:{{ $client->email }}" class="hover:text-blue-600">
                                {{ $client->email }}
                            </a>
                        </div>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>

                    <!-- Nombre de réservations -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $client->reservations_count }} réservation(s)
                        </span>
                    </td>

                    <!-- Date d'inscription -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $client->created_at->format('d/m/Y') }}
                    </td>

                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex justify-end gap-2">
                            <!-- Voir détails -->
                            <a href="{{ route('admin.clients.show', $client) }}"
                               class="text-blue-600 hover:text-blue-900">
                                Voir
                            </a>

                            <!-- Supprimer -->
                            <form method="POST"
                                  action="{{ route('admin.clients.destroy', $client) }}"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $clients->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white shadow rounded-lg p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Aucun client</h3>
        <p class="mt-1 text-sm text-gray-500">Aucun client ne correspond à vos critères de recherche.</p>
    </div>
    @endif
</div>
@endsection
