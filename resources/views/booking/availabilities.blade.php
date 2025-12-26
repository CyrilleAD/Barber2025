@extends('layouts.public')

@section('title', 'Choisir votre date')

@section('content')

<!-- Hero Header -->
<section class="bg-linear-to-br from-gray-900 via-gray-800 to-amber-900 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white mb-6 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span class="font-medium">Retour à l'accueil</span>
            </a>

            <h1 class="font-serif text-4xl lg:text-5xl font-bold text-white mb-4">
                Choisissez votre <span class="text-amber-400">date</span>
            </h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                Sélectionnez le jour qui vous convient parmi nos disponibilités
            </p>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-12 lg:py-20 bg-gray-50 min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(isset($message) && !empty($message))
        <!-- No Availability Message -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg border-l-4 border-yellow-500 p-8">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Aucune disponibilité</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $message }}</p>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-linear-to-r from-amber-600 to-amber-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
        @endif

        @if(isset($dates) && !empty($dates))
        <!-- Available Dates Counter -->
        <div class="text-center mb-12">
            <div class="inline-flex items-baseline gap-3 bg-white rounded-2xl px-8 py-4 shadow-md">
                <span class="text-5xl font-bold text-amber-600">{{ count($dates) }}</span>
                <span class="text-lg text-gray-600 font-medium">date{{ count($dates) > 1 ? 's' : '' }} disponible{{ count($dates) > 1 ? 's' : '' }}</span>
            </div>
        </div>

        <!-- Dates Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @foreach($dates as $index => $dateInfo)
            @php
                $carbon = \Carbon\Carbon::parse($dateInfo['date']);
                $isToday = $carbon->isToday();
                $isTomorrow = $carbon->isTomorrow();
            @endphp

            <a href="{{ route('booking.select-date', $dateInfo['date']) }}"
               class="group bg-white rounded-2xl p-6 shadow-md hover:shadow-2xl border-2 border-transparent hover:border-amber-500 transition-all duration-300 hover:-translate-y-1">

                <!-- Header with Month Badge -->
                <div class="flex items-start justify-between mb-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-linear-to-r from-gray-800 to-gray-700 text-white text-xs font-bold uppercase tracking-wider rounded-lg">
                        {{ $carbon->locale('fr')->isoFormat('MMM') }}
                    </div>

                    @if($isToday || $isTomorrow)
                    <div class="px-3 py-1.5 bg-linear-to-r from-green-500 to-green-600 text-white text-xs font-bold uppercase tracking-wider rounded-lg">
                        {{ $isToday ? 'Aujourd\'hui' : 'Demain' }}
                    </div>
                    @endif
                </div>

                <!-- Day Number -->
                <div class="mb-4">
                    <div class="text-7xl font-bold bg-linear-to-br from-gray-900 to-amber-700 bg-clip-text text-transparent leading-none">
                        {{ $carbon->format('d') }}
                    </div>
                </div>

                <!-- Day Name & Year -->
                <div class="mb-6">
                    <div class="text-2xl font-semibold text-gray-900 capitalize mb-1">
                        {{ $dateInfo['day_name'] }}
                    </div>
                    <div class="text-sm text-gray-500 font-medium">
                        {{ $carbon->format('Y') }}
                    </div>
                </div>

                <!-- Availability Info -->
                <div class="flex items-center justify-between p-4 bg-linear-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <span class="flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                            </span>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-green-700">{{ $dateInfo['available_slots'] }}</div>
                            <div class="text-xs text-gray-600 font-medium">créneau{{ $dateInfo['available_slots'] > 1 ? 'x' : '' }} libre{{ $dateInfo['available_slots'] > 1 ? 's' : '' }}</div>
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-amber-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Info Card -->
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Informations pratiques</h3>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Chaque rendez-vous dure <strong class="text-amber-700">45 minutes</strong></span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Confirmation <strong class="text-amber-700">immédiate</strong> par email</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Sélectionnez une date pour voir les <strong class="text-amber-700">horaires disponibles</strong></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</section>

@endsection
