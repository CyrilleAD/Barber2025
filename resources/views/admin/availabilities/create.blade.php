@extends('layouts.admin')

@section('title', 'Créer des Créneaux')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Créer des Créneaux Horaires</h1>
        <p class="mt-2 text-gray-600">Générez automatiquement plusieurs créneaux de 45 minutes</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('admin.availabilities.store') }}">
            @csrf

            <!-- Section Période -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">1. Période</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Date de début -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de début <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               name="start_date"
                               id="start_date"
                               value="{{ old('start_date', now()->toDateString()) }}"
                               min="{{ now()->toDateString() }}"
                               required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('start_date') border-red-500 @enderror">
                        @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date de fin -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Date de fin <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               name="end_date"
                               id="end_date"
                               value="{{ old('end_date', now()->addDays(7)->toDateString()) }}"
                               min="{{ now()->toDateString() }}"
                               required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('end_date') border-red-500 @enderror">
                        @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section Horaires -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">2. Horaires de Travail</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Heure de début -->
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">
                            Heure de début <span class="text-red-500">*</span>
                        </label>
                        <input type="time"
                               name="start_time"
                               id="start_time"
                               value="{{ old('start_time', '09:00') }}"
                               required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('start_time') border-red-500 @enderror">
                        @error('start_time')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Heure de fin -->
                    <div>
                        <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">
                            Heure de fin <span class="text-red-500">*</span>
                        </label>
                        <input type="time"
                               name="end_time"
                               id="end_time"
                               value="{{ old('end_time', '18:00') }}"
                               required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('end_time') border-red-500 @enderror">
                        @error('end_time')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Les créneaux de 45 minutes seront générés automatiquement entre ces heures.
                </p>
            </div>

            <!-- Section Jours de la Semaine -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">3. Jours de la Semaine <span class="text-red-500">*</span></h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @php
                    $days = [
                        1 => 'Lundi',
                        2 => 'Mardi',
                        3 => 'Mercredi',
                        4 => 'Jeudi',
                        5 => 'Vendredi',
                        6 => 'Samedi',
                        0 => 'Dimanche',
                    ];
                    @endphp

                    @foreach($days as $value => $label)
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox"
                               name="days_of_week[]"
                               value="{{ $value }}"
                               {{ in_array($value, old('days_of_week', [1,2,3,4,5,6])) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>
                @error('days_of_week')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Section Pause Déjeuner (Optionnel) -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">4. Pause Déjeuner (Optionnel)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Début pause -->
                    <div>
                        <label for="break_start" class="block text-sm font-medium text-gray-700 mb-2">
                            Début de la pause
                        </label>
                        <input type="time"
                               name="break_start"
                               id="break_start"
                               value="{{ old('break_start') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('break_start') border-red-500 @enderror">
                        @error('break_start')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fin pause -->
                    <div>
                        <label for="break_end" class="block text-sm font-medium text-gray-700 mb-2">
                            Fin de la pause
                        </label>
                        <input type="time"
                               name="break_end"
                               id="break_end"
                               value="{{ old('break_end') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 @error('break_end') border-red-500 @enderror">
                        @error('break_end')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500">
                    Si vous définissez une pause, aucun créneau ne sera créé pendant cette période.
                    Exemple: 12:00 - 14:00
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
                    Générer les créneaux
                </button>
            </div>
        </form>
    </div>

    <!-- Aide -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-blue-900 mb-2">Exemple d'utilisation</h3>
        <p class="text-sm text-blue-800">
            <strong>Période:</strong> Du 23/12/2025 au 30/12/2025<br>
            <strong>Horaires:</strong> 09:00 - 18:00<br>
            <strong>Jours:</strong> Lundi à Samedi<br>
            <strong>Pause:</strong> 12:00 - 14:00<br>
            <strong>Résultat:</strong> Environ 32 créneaux créés automatiquement (4 créneaux matin + 4 créneaux après-midi × 6 jours × 1 semaine)
        </p>
    </div>
</div>
@endsection
