@extends('layouts.public')

@section('title', 'Choisir un créneau')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('booking.availabilities') }}" class="text-primary hover:text-blue-600 mb-4 inline-flex items-center">
            <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Retour aux dates
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">
            {{ $formatted_date }}
        </h1>
        <p class="mt-2 text-gray-600">
            Sélectionnez un créneau de 45 minutes
        </p>
    </div>

    <!-- Créneaux disponibles -->
    @if($slots->isNotEmpty())
    <div class="space-y-8">
        @foreach($slots as $period => $periodSlots)
        <div class="bg-white rounded-lg shadow-lg p-6">
            <!-- Titre de la période -->
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                @if($period === 'morning')
                    Matin
                @elseif($period === 'afternoon')
                    Après-midi
                @else
                    {{ ucfirst($period) }}
                @endif
            </h2>

            <!-- Grille de créneaux -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                @foreach($periodSlots as $slot)
                <button type="button"
                        onclick="selectSlot({{ $slot['id'] }}, '{{ $slot['start_time'] }}', '{{ $slot['end_time'] }}')"
                        class="slot-button border-2 border-gray-300 hover:border-primary bg-white hover:bg-blue-50 rounded-lg p-4 text-center transition group">
                    <div class="text-lg font-bold text-gray-900 group-hover:text-primary">
                        {{ $slot['start_time'] }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        → {{ $slot['end_time'] }}
                    </div>
                </button>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

    <!-- Formulaire de réservation (caché par défaut) -->
    <div id="reservationForm" class="hidden mt-8 bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-1">
            Confirmer votre réservation
        </h2>
        <p class="text-sm text-gray-600 mb-6">
            Créneau sélectionné: <strong id="selectedSlotDisplay"></strong>
        </p>

        <form method="POST" action="{{ route('booking.store') }}">
            @csrf
            <input type="hidden" name="availability_id" id="availability_id" value="">

            <!-- Nom complet -->
            <div class="mb-4">
                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nom complet <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="full_name"
                       id="full_name"
                       value="{{ old('full_name') }}"
                       required
                       placeholder="Ex: Jean Dupont"
                       class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary @error('full_name') border-red-500 @enderror">
                @error('full_name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Téléphone -->
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Téléphone <span class="text-red-500">*</span>
                </label>
                <input type="tel"
                       name="phone"
                       id="phone"
                       value="{{ old('phone') }}"
                       required
                       placeholder="Ex: 0612345678"
                       class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary @error('phone') border-red-500 @enderror">
                @error('phone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email (optionnel) -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email (optionnel)
                </label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="Ex: jean.dupont@email.com"
                       class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary @error('email') border-red-500 @enderror">
                @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Note (optionnel) -->
            <div class="mb-6">
                <label for="note" class="block text-sm font-medium text-gray-700 mb-2">
                    Note ou demande spéciale (optionnel)
                </label>
                <textarea name="note"
                          id="note"
                          rows="3"
                          placeholder="Ex: Coupe + barbe"
                          class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary @error('note') border-red-500 @enderror">{{ old('note') }}</textarea>
                @error('note')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Boutons -->
            <div class="flex items-center justify-between">
                <button type="button"
                        onclick="cancelSelection()"
                        class="text-gray-600 hover:text-gray-800">
                    Annuler
                </button>
                <button type="submit"
                        class="bg-primary hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium shadow">
                    Confirmer la réservation
                </button>
            </div>
        </form>
    </div>

    @else
    <!-- Aucun créneau disponible -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
        <svg class="mx-auto h-12 w-12 text-yellow-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-yellow-900 mb-2">
            Aucun créneau disponible
        </h3>
        <p class="text-yellow-800 mb-6">
            Malheureusement, tous les créneaux de cette date sont déjà réservés.
        </p>
        <a href="{{ route('booking.availabilities') }}"
           class="inline-block bg-primary hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium">
            Choisir une autre date
        </a>
    </div>
    @endif

    <!-- Info -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div class="flex-1">
                <h3 class="text-sm font-semibold text-blue-900 mb-1">
                    Comment réserver ?
                </h3>
                <p class="text-sm text-blue-800">
                    Cliquez sur un créneau pour afficher le formulaire de réservation. Remplissez vos coordonnées et confirmez. Un SMS/email de confirmation vous sera envoyé.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let selectedSlotId = null;

    function selectSlot(slotId, startTime, endTime) {
        // Désélectionner tous les créneaux
        document.querySelectorAll('.slot-button').forEach(btn => {
            btn.classList.remove('border-primary', 'bg-blue-50', 'ring-2', 'ring-primary');
            btn.classList.add('border-gray-300');
        });

        // Sélectionner le créneau cliqué
        event.target.closest('.slot-button').classList.remove('border-gray-300');
        event.target.closest('.slot-button').classList.add('border-primary', 'bg-blue-50', 'ring-2', 'ring-primary');

        // Mettre à jour le formulaire
        selectedSlotId = slotId;
        document.getElementById('availability_id').value = slotId;
        document.getElementById('selectedSlotDisplay').textContent = startTime + ' - ' + endTime;

        // Afficher le formulaire
        document.getElementById('reservationForm').classList.remove('hidden');

        // Scroll vers le formulaire
        document.getElementById('reservationForm').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function cancelSelection() {
        // Désélectionner tous les créneaux
        document.querySelectorAll('.slot-button').forEach(btn => {
            btn.classList.remove('border-primary', 'bg-blue-50', 'ring-2', 'ring-primary');
            btn.classList.add('border-gray-300');
        });

        // Cacher le formulaire
        document.getElementById('reservationForm').classList.add('hidden');
        selectedSlotId = null;
    }

    // Si des erreurs de validation existent, réafficher le formulaire avec le créneau sélectionné
    @if($errors->any() && old('availability_id'))
        document.addEventListener('DOMContentLoaded', function() {
            const oldAvailabilityId = {{ old('availability_id') }};
            // Rechercher et sélectionner automatiquement le créneau
            const buttons = document.querySelectorAll('.slot-button');
            buttons.forEach(btn => {
                const onclick = btn.getAttribute('onclick');
                if (onclick && onclick.includes(oldAvailabilityId)) {
                    btn.click();
                }
            });
        });
    @endif
</script>
@endpush
@endsection
