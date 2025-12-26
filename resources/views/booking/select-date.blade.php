@extends('layouts.public')

@section('title', 'Choisir un créneau')

@section('content')

<!-- Hero Header -->
<section class="bg-linear-to-br from-gray-900 via-gray-800 to-amber-900 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <a href="{{ route('booking.availabilities') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white mb-6 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span class="font-medium">Retour aux dates</span>
            </a>

            <h1 class="font-serif text-4xl lg:text-5xl font-bold text-white mb-4">
                {{ $formatted_date }}
            </h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                Sélectionnez votre <span class="text-amber-400 font-semibold">créneau de 45 minutes</span>
            </p>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-12 lg:py-20 bg-gray-50 min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($slots->isEmpty())
        <!-- No Slots Available -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg border-l-4 border-yellow-500 p-8">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Aucun créneau disponible</h3>
                        <p class="text-gray-600 leading-relaxed">Malheureusement, tous les créneaux de cette date sont déjà réservés.</p>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('booking.availabilities') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-linear-to-r from-amber-600 to-amber-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Choisir une autre date
                    </a>
                </div>
            </div>
        </div>
        @else

        <!-- Time Slots by Period -->
        @foreach($slots as $period => $periodSlots)
        <div class="mb-12">
            <!-- Period Header -->
            <div class="flex items-center gap-4 mb-6 bg-white rounded-2xl p-6 shadow-md">
                <div class="shrink-0 w-14 h-14 bg-linear-to-br from-amber-600 to-amber-700 rounded-xl flex items-center justify-center">
                    @if($period === 'morning')
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    @else
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    @endif
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900">
                        {{ $period === 'morning' ? 'Matin' : ($period === 'afternoon' ? 'Après-midi' : ucfirst($period)) }}
                    </h2>
                    <p class="text-sm text-gray-600">{{ count($periodSlots) }} créneau{{ count($periodSlots) > 1 ? 'x' : '' }} disponible{{ count($periodSlots) > 1 ? 's' : '' }}</p>
                </div>
            </div>

            <!-- Slots Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($periodSlots as $slot)
                <button type="button"
                        onclick="selectSlot({{ $slot['id'] }}, '{{ $slot['start_time'] }}', '{{ $slot['end_time'] }}')"
                        class="slot-card group relative bg-white rounded-xl p-5 border-2 border-gray-200 hover:border-amber-500 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                    <!-- Check Icon -->
                    <div class="absolute top-2 right-2 w-6 h-6 bg-amber-600 rounded-full flex items-center justify-center opacity-0 scale-0 transition-all duration-300 group-[.selected]:opacity-100 group-[.selected]:scale-100">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <!-- Time Display -->
                    <div class="text-center mb-3">
                        <div class="text-2xl font-bold text-gray-900 group-[.selected]:text-white mb-1">{{ $slot['start_time'] }}</div>
                        <div class="flex items-center justify-center gap-1 mb-1">
                            <svg class="w-3 h-3 text-gray-400 group-[.selected]:text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </div>
                        <div class="text-sm font-semibold text-gray-600 group-[.selected]:text-white/90">{{ $slot['end_time'] }}</div>
                    </div>

                    <!-- Duration Badge -->
                    <div class="text-center">
                        <span class="inline-block px-3 py-1 bg-gray-100 group-[.selected]:bg-white/20 text-xs font-medium text-gray-600 group-[.selected]:text-white rounded-full">45 min</span>
                    </div>

                    <!-- Selected Background -->
                    <div class="absolute inset-0 bg-linear-to-br from-amber-600 to-amber-700 rounded-xl opacity-0 group-[.selected]:opacity-100 transition-opacity -z-10"></div>
                </button>
                @endforeach
            </div>
        </div>
        @endforeach

        <!-- Booking Form (Hidden by default) -->
        <div id="reservationForm" class="hidden mt-12">
            <div class="bg-white rounded-2xl shadow-2xl p-8 border-2 border-amber-500">
                <!-- Form Header -->
                <div class="flex items-start gap-4 mb-8 pb-6 border-b-2 border-gray-100">
                    <div class="shrink-0 w-14 h-14 bg-linear-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Confirmer votre réservation</h2>
                        <p class="text-gray-600">
                            Créneau sélectionné: <strong id="selectedSlotDisplay" class="text-amber-700"></strong>
                        </p>
                    </div>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('booking.store') }}">
                    @csrf
                    <input type="hidden" name="availability_id" id="availability_id" value="">

                    <div class="space-y-6">
                        <!-- Full Name -->
                        <div>
                            <label for="full_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nom complet <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="full_name"
                                   id="full_name"
                                   value="{{ old('full_name') }}"
                                   required
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-amber-500 focus:ring-4 focus:ring-amber-500/20 transition-all @error('full_name') border-red-500 @enderror">
                            @error('full_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                Téléphone <span class="text-red-500">*</span>
                            </label>
                            <input type="tel"
                                   name="phone"
                                   id="phone"
                                   value="{{ old('phone') }}"
                                   required
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-amber-500 focus:ring-4 focus:ring-amber-500/20 transition-all @error('phone') border-red-500 @enderror">
                            @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email <span class="text-gray-400 text-xs">(optionnel)</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-amber-500 focus:ring-4 focus:ring-amber-500/20 transition-all @error('email') border-red-500 @enderror">
                            @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Note -->
                        <div>
                            <label for="note" class="block text-sm font-semibold text-gray-700 mb-2">
                                Note ou demande spéciale <span class="text-gray-400 text-xs">(optionnel)</span>
                            </label>
                            <textarea name="note"
                                      id="note"
                                      rows="3"
                                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-amber-500 focus:ring-4 focus:ring-amber-500/20 transition-all resize-none @error('note') border-red-500 @enderror">{{ old('note') }}</textarea>
                            @error('note')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-4 mt-8">
                        <button type="button"
                                onclick="cancelSelection()"
                                class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-all">
                            Annuler
                        </button>
                        <button type="submit"
                                class="flex-[2] flex items-center justify-center gap-2 px-6 py-3 bg-linear-to-r from-amber-600 to-amber-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Confirmer la réservation
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="mt-8 bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-start gap-4">
                <div class="shrink-0 w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Comment réserver ?</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Cliquez sur un créneau horaire pour afficher le formulaire de réservation. Remplissez vos coordonnées et confirmez. Un email de confirmation vous sera envoyé.
                    </p>
                </div>
            </div>
        </div>

        @endif
    </div>
</section>

@push('scripts')
<script>
    let selectedSlotId = null;

    function selectSlot(slotId, startTime, endTime) {
        // Deselect all slots
        document.querySelectorAll('.slot-card').forEach(btn => {
            btn.classList.remove('selected');
        });

        // Select clicked slot
        event.target.closest('.slot-card').classList.add('selected');

        // Update form
        selectedSlotId = slotId;
        document.getElementById('availability_id').value = slotId;
        document.getElementById('selectedSlotDisplay').textContent = startTime + ' - ' + endTime;

        // Show form
        const form = document.getElementById('reservationForm');
        form.classList.remove('hidden');

        // Scroll to form
        setTimeout(() => {
            form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 100);
    }

    function cancelSelection() {
        // Deselect all slots
        document.querySelectorAll('.slot-card').forEach(btn => {
            btn.classList.remove('selected');
        });

        // Hide form
        document.getElementById('reservationForm').classList.add('hidden');
        selectedSlotId = null;
    }

    // Auto-select slot if returning with errors
    @if($errors->any() && old('availability_id'))
        document.addEventListener('DOMContentLoaded', function() {
            const oldAvailabilityId = {{ old('availability_id') }};
            const buttons = document.querySelectorAll('.slot-card');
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
