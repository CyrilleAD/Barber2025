@extends('emails.layout')

@section('title', 'Rappel de rendez-vous')

@section('content')
    <!-- Reminder Icon -->
    <div class="text-center mb-4">
        <div style="font-size: 64px; line-height: 1;">⏰</div>
    </div>

    <!-- Title -->
    <h1 class="email-title text-center">
        Rappel: Rendez-vous Demain !
    </h1>

    <p class="email-subtitle text-center">
        Bonjour {{ $customerName }},<br>
        Nous vous rappelons votre rendez-vous prévu <strong>demain</strong>.
    </p>

    <!-- Warning Alert -->
    <div class="alert alert-warning">
        <strong>⏰ Rendez-vous dans moins de 24h</strong><br>
        N'oubliez pas votre rendez-vous demain. Nous vous attendons avec impatience!
    </div>

    <!-- Booking Details Card -->
    <div class="info-card">
        <h3 style="margin-bottom: 16px; color: #0F172A; font-size: 18px;">
            📋 Récapitulatif de votre rendez-vous
        </h3>

        <div class="info-row">
            <span class="info-label">📅 Demain</span>
            <span class="info-value-highlight" style="font-size: 18px;">
                {{ \Carbon\Carbon::parse($bookingDate)->locale('fr')->isoFormat('dddd D MMMM') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">🕐 Heure</span>
            <span class="info-value-highlight" style="font-size: 20px; font-weight: 700;">
                {{ \Carbon\Carbon::parse($startTime)->format('H:i') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">✂️ Service</span>
            <span class="info-value">{{ $serviceName }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">👤 Votre barbier</span>
            <span class="info-value">{{ $barberName }}</span>
        </div>
    </div>

    <!-- Map/Directions -->
    <div class="text-center">
        <a href="https://maps.google.com/?q=Barber+Shop+Paris" class="btn">
            📍 Obtenir l'itinéraire
        </a>
    </div>

    <div class="divider"></div>

    <!-- Important Reminders -->
    <div style="background-color: #FEF3C7; padding: 20px; border-radius: 12px; border-left: 4px solid #F59E0B;">
        <h4 style="color: #92400E; margin-bottom: 12px; font-size: 16px;">
            ⚠️ Rappels importants
        </h4>
        <ul style="margin: 0; padding-left: 20px; color: #92400E;">
            <li><strong>Arrivez 5 minutes en avance</strong> pour remplir votre fiche client (si première visite)</li>
            <li><strong>Portez un masque</strong> si vous avez des symptômes</li>
            <li><strong>Parking disponible</strong> à proximité</li>
        </ul>
    </div>

    <!-- Cancellation -->
    <div class="text-center mt-4">
        <p class="text-muted text-small">
            Un empêchement de dernière minute ?
        </p>
        <a href="{{ config('app.url') }}/booking/{{ $booking->id }}/manage" class="btn btn-secondary" style="margin-top: 12px;">
            Annuler ou Modifier
        </a>
        <p class="text-muted text-small" style="margin-top: 8px;">
            (Merci de nous prévenir au moins 2h avant)
        </p>
    </div>

    <div class="divider"></div>

    <!-- Contact Info -->
    <div class="text-center">
        <p style="font-size: 16px; color: #0F172A; margin-bottom: 12px;">
            <strong>📍 Barber Shop</strong><br>
            123 Rue de la Coiffure, 75001 Paris
        </p>
        <p style="font-size: 18px; color: #F59E0B; font-weight: 700;">
            ☎️ 01 23 45 67 89
        </p>
    </div>

    <div class="divider"></div>

    <!-- See You Message -->
    <div class="text-center">
        <p style="font-size: 18px; color: #0F172A; margin-bottom: 8px;">
            <strong>À demain ! </strong>👋
        </p>
        <p class="text-muted">
            L'équipe de Barber Shop vous attend avec impatience.
        </p>
    </div>
@endsection
