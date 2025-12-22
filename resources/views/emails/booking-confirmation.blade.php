@extends('emails.layout')

@section('title', 'Confirmation de réservation')

@section('content')
    <!-- Success Icon -->
    <div class="text-center mb-4">
        <div style="font-size: 64px; line-height: 1;">✅</div>
    </div>

    <!-- Title -->
    <h1 class="email-title text-center">
        Réservation Confirmée !
    </h1>

    <p class="email-subtitle text-center">
        Bonjour {{ $customerName }},<br>
        Votre rendez-vous a été confirmé avec succès.
    </p>

    <!-- Success Alert -->
    <div class="alert alert-success">
        <strong>✓ Confirmation immédiate</strong><br>
        Nous avons bien reçu votre réservation. Vous recevrez un rappel 24h avant votre rendez-vous.
    </div>

    <!-- Booking Details Card -->
    <div class="info-card">
        <h3 style="margin-bottom: 16px; color: #0F172A; font-size: 18px;">
            📋 Détails de votre rendez-vous
        </h3>

        <div class="info-row">
            <span class="info-label">📅 Date</span>
            <span class="info-value-highlight">
                {{ \Carbon\Carbon::parse($bookingDate)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">🕐 Heure</span>
            <span class="info-value-highlight">
                {{ \Carbon\Carbon::parse($startTime)->format('H:i') }} - {{ \Carbon\Carbon::parse($endTime)->format('H:i') }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">✂️ Service</span>
            <span class="info-value">{{ $serviceName }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">👤 Barbier</span>
            <span class="info-value">{{ $barberName }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">⏱️ Durée</span>
            <span class="info-value">{{ $duration }} minutes</span>
        </div>

        <div class="info-row">
            <span class="info-label">💰 Prix</span>
            <span class="info-value-highlight" style="font-size: 20px;">{{ number_format($price, 2) }}€</span>
        </div>
    </div>

    <!-- Add to Calendar Button -->
    <div class="text-center">
        <a href="{{ config('app.url') }}/booking/{{ $booking->id }}/calendar" class="btn">
            📅 Ajouter à mon calendrier
        </a>
    </div>

    <div class="divider"></div>

    <!-- Important Information -->
    <div class="alert alert-info">
        <strong>ℹ️ Informations importantes</strong><br>
        <ul style="margin: 12px 0; padding-left: 20px;">
            <li>Merci d'arriver 5 minutes avant votre rendez-vous</li>
            <li>En cas d'empêchement, prévenez-nous au moins 24h à l'avance</li>
            <li>Un rappel vous sera envoyé la veille de votre rendez-vous</li>
        </ul>
    </div>

    <!-- Contact Section -->
    <div class="text-center mt-4">
        <p class="text-muted text-small">
            Besoin de modifier ou annuler votre rendez-vous ?
        </p>
        <a href="{{ config('app.url') }}/booking/{{ $booking->id }}/manage" class="btn btn-secondary" style="margin-top: 12px;">
            Gérer ma réservation
        </a>
    </div>

    <div class="divider"></div>

    <!-- Thank You Message -->
    <div class="text-center">
        <p style="font-size: 18px; color: #0F172A; margin-bottom: 8px;">
            <strong>Merci de votre confiance ! </strong>🙏
        </p>
        <p class="text-muted">
            Nous avons hâte de vous accueillir chez Barber Shop.
        </p>
    </div>
@endsection
