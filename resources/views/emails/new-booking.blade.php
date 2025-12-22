@extends('emails.layout')

@section('title', 'Nouvelle demande de réservation')

@section('content')
    <!-- Alert Icon -->
    <div class="text-center mb-4">
        <div style="font-size: 64px; line-height: 1;">🔔</div>
    </div>

    <!-- Title -->
    <h1 class="email-title text-center">
        Nouvelle Demande de Réservation
    </h1>

    <p class="email-subtitle text-center">
        Un client vient de faire une demande de rendez-vous.
    </p>

    <!-- Alert -->
    <div class="alert alert-warning">
        <strong>⚠️ Action requise</strong><br>
        Veuillez confirmer ou annuler cette réservation depuis votre tableau de bord administrateur.
    </div>

    <!-- Booking Details Card -->
    <div class="info-card">
        <h3 style="margin-bottom: 16px; color: #0F172A; font-size: 18px;">
            👤 Informations du client
        </h3>

        <div class="info-row">
            <span class="info-label">Nom</span>
            <span class="info-value-highlight">{{ $reservation->user->full_name }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Téléphone</span>
            <span class="info-value">{{ $reservation->user->phone }}</span>
        </div>

        @if($reservation->user->email)
        <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value">{{ $reservation->user->email }}</span>
        </div>
        @endif
    </div>

    <!-- Booking Details Card -->
    <div class="info-card">
        <h3 style="margin-bottom: 16px; color: #0F172A; font-size: 18px;">
            📋 Détails du rendez-vous
        </h3>

        <div class="info-row">
            <span class="info-label">📅 Date</span>
            <span class="info-value-highlight">
                {{ $reservation->availability->date->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">🕐 Heure</span>
            <span class="info-value-highlight">
                {{ substr($reservation->availability->start_time, 0, 5) }} - {{ substr($reservation->availability->end_time, 0, 5) }}
            </span>
        </div>

        @if($reservation->note)
        <div class="info-row">
            <span class="info-label">📝 Note du client</span>
            <span class="info-value">{{ $reservation->note }}</span>
        </div>
        @endif

        <div class="info-row">
            <span class="info-label">Statut</span>
            <span class="info-value" style="color: #F59E0B;">⏳ En attente</span>
        </div>
    </div>

    <!-- Action Button -->
    <div class="text-center">
        <a href="{{ config('app.url') }}/admin/reservations" class="btn">
            Voir dans le tableau de bord
        </a>
    </div>

    <div class="divider"></div>

    <!-- Info -->
    <div class="text-center">
        <p class="text-muted text-small">
            Réservation #{{ $reservation->id }} créée le {{ $reservation->created_at->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
        </p>
    </div>
@endsection
