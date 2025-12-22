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
        Bonjour {{ $reservation->user->full_name }},<br>
        Votre rendez-vous a été confirmé avec succès.
    </p>

    <!-- Success Alert -->
    <div class="alert alert-success">
        <strong>✓ Confirmation immédiate</strong><br>
        Nous avons bien reçu votre demande et elle a été confirmée par notre barbier.
    </div>

    <!-- Booking Details Card -->
    <div class="info-card">
        <h3 style="margin-bottom: 16px; color: #0F172A; font-size: 18px;">
            📋 Détails de votre rendez-vous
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
            <span class="info-label">📝 Note</span>
            <span class="info-value">{{ $reservation->note }}</span>
        </div>
        @endif
    </div>

    <div class="divider"></div>

    <!-- Important Information -->
    <div class="alert alert-info">
        <strong>ℹ️ Informations importantes</strong><br>
        <ul style="margin: 12px 0; padding-left: 20px;">
            <li>Merci d'arriver 5 minutes avant votre rendez-vous</li>
            <li>En cas d'empêchement, prévenez-nous au moins 24h à l'avance</li>
        </ul>
    </div>

    <div class="divider"></div>

    <!-- Thank You Message -->
    <div class="text-center">
        <p style="font-size: 18px; color: #0F172A; margin-bottom: 8px;">
            <strong>Merci de votre confiance !</strong> 🙏
        </p>
        <p class="text-muted">
            Nous avons hâte de vous accueillir chez Barber2025.
        </p>
    </div>
@endsection
