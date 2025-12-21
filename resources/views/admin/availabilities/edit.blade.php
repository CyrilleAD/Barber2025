@extends('layouts.admin')

@section('title', 'Modifier un Créneau')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier le Créneau</h1>
        <p class="mt-2 text-gray-600">L'heure de fin ({{ substr($availability->end_time, 0, 5) }}) sera recalculée automatiquement (+45min)</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('admin.availabilities.update', $availability) }}">
            @csrf
            @method('PUT')

            <!-- Date -->
            <div class="mb-6">
                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                    Date <span class="text-red-500">*</span>
                </label>
                <input type="date"
                       name="date"
                       id="date"
                       value="{{ old('date', $availability->date->toDateString()) }}"
                       min="{{ now()->toDateString() }}"
                       required
                       class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('date') border-red-500 @enderror">
                @error('date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Heure de début -->
            <div class="mb-6">
                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">
                    Heure de début <span class="text-red-500">*</span>
                </label>
                <input type="time"
                       name="start_time"
                       id="start_time"
                       value="{{ old('start_time', substr($availability->start_time, 0, 5)) }}"
                       required
                       class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('start_time') border-red-500 @enderror">
                @error('start_time')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    L'heure de fin sera automatiquement calculée (heure de début + 45 minutes)
                </p>
            </div>

            <!-- Info: Heure de fin calculée -->
            <div class="mb-6 bg-blue-50 border border-blue-200 rounded-md p-4">
                <p class="text-sm text-blue-800">
                    <strong>Heure de fin actuelle:</strong> {{ substr($availability->end_time, 0, 5) }}<br>
                    <small class="text-blue-600">Cette valeur sera recalculée automatiquement après la modification</small>
                </p>
            </div>

            <!-- Boutons -->
            <div class="flex items-center justify-between pt-6 border-t">
                <a href="{{ route('admin.availabilities.index') }}"
                   class="text-gray-600 hover:text-gray-800">
                    ← Annuler
                </a>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md font-medium shadow">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

    <!-- Warning -->
    <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-yellow-900 mb-1">⚠️ Attention</h3>
        <p class="text-sm text-yellow-800">
            Vous ne pouvez modifier que les créneaux <strong>non réservés</strong>.
            Les créneaux déjà réservés ne peuvent pas être modifiés pour éviter de perturber les clients.
        </p>
    </div>
</div>
@endsection
